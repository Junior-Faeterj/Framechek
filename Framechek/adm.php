<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';
require_once 'includes/functions.php';

$csrfToken = generateCsrfToken();
$pageTitle = 'Framechek — Área Administrativa';
$assetBase = '';
$isAdm = true;

$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$isNew = isset($_GET['new']);
$isForm = $isNew || $editId;

$editComponent = null;
$editSpecs = [];
$editTests = [];
if ($editId) {
    $editComponent = getComponent($pdo, $editId);
    if ($editComponent) {
        $editSpecs = getSpecs($pdo, $editId);
        $editTests = getTests($pdo, $editId);
    }
}

$categories = getCategories($pdo);

include 'includes/header.php';
?>
<main>
<section class="page admin">
<?php if ($isForm): ?>
  <div class="admin-head">
    <div>
      <div class="eyebrow"><?= $editId ? 'Edição' : 'Cadastro' ?></div>
      <h1><?= $editId ? 'Editar componente' : 'Novo componente' ?></h1>
    </div>
    <div class="admin-actions">
      <button type="button" id="undoBtn" class="btn" disabled style="opacity:0.45" title="Desfazer última alteração">↶ Desfazer</button>
      <a href="adm.php" class="btn">Cancelar</a>
    </div>
  </div>

  <?php if (isset($_GET['error'])): ?>
    <?php
      $errs = [
        'missing_fields'   => 'Preencha todos os campos obrigatórios.',
        'invalid_category' => 'Categoria selecionada inválida.',
        'invalid_id'       => 'Identificador de componente inválido.'
      ];
      $errMsg = $errs[$_GET['error']] ?? 'Ocorreu um erro no processamento.';
    ?>
    <div class="toast" style="position:static;transform:none;margin-bottom:16px;display:block;border-left-color:#d00"><?= htmlspecialchars($errMsg) ?></div>
  <?php endif; ?>

  <form method="POST" action="actions/<?= $editId ? 'update_component' : 'create_component' ?>.php" class="form">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
    <?php if ($editId): ?>
    <input type="hidden" name="id" value="<?= $editId ?>">
    <?php endif; ?>

    <div class="form-grid">
      <div class="field">
        <label for="fcat">Categoria</label>
        <select id="fcat" name="category">
          <?php foreach ($categories as $cat): ?>
          <option value="<?= htmlspecialchars($cat['name']) ?>"<?= ($editComponent['category'] ?? 'GPU') === $cat['name'] ? ' selected' : '' ?>>
            <?= htmlspecialchars(getCategoryLabel($cat['name'])) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="field">
        <label for="fbrand">Marca</label>
        <input id="fbrand" name="brand" required value="<?= htmlspecialchars($editComponent['brand'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="fname">Nome do Produto</label>
        <input id="fname" name="name" required value="<?= htmlspecialchars($editComponent['name'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="fmodel">Modelo / SKU</label>
        <input id="fmodel" name="model" required value="<?= htmlspecialchars($editComponent['model'] ?? '') ?>">
      </div>

      <div class="field">
        <label for="fprice">Preço (R$)</label>
        <input id="fprice" name="price" required type="number" min="0" step="0.01" value="<?= htmlspecialchars((string)($editComponent['price'] ?? '0')) ?>">
      </div>

      <div class="field">
        <label for="fdesc">Descrição</label>
        <textarea id="fdesc" name="description" rows="3"><?= htmlspecialchars($editComponent['description'] ?? '') ?></textarea>
      </div>
    </div>

    <div>
      <div class="section-label" style="margin-bottom:10px">Especificações</div>
      <div id="specFields" class="form" style="gap:10px">
        <?php foreach ($editSpecs as $key => $value): ?>
        <div class="spec-row" style="display:flex;gap:8px;align-items:center">
          <input name="spec_name[]" placeholder="Nome" value="<?= htmlspecialchars($key) ?>" style="flex:1">
          <input name="spec_value[]" placeholder="Valor" value="<?= htmlspecialchars($value) ?>" style="flex:1">
          <button type="button" class="btn btn-remove" style="color:#d00;padding:8px 12px" title="Remover especificação">✕</button>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <button type="button" id="addSpecBtn" class="btn">+ Adicionar especificação</button>

    <div>
      <div class="section-label" style="margin-bottom:10px">Testes de Desempenho</div>
      <div id="testFields" class="form" style="gap:10px">
        <?php foreach ($editTests as $test): ?>
        <div class="test-row" style="display:flex;gap:8px;align-items:center">
          <input name="test_name[]" placeholder="Nome do teste" value="<?= htmlspecialchars($test[0]) ?>" style="flex:1">
          <input name="test_result[]" placeholder="Resultado" value="<?= htmlspecialchars($test[1]) ?>" style="flex:1">
          <button type="button" class="btn btn-remove" style="color:#d00;padding:8px 12px" title="Remover teste">✕</button>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <button type="button" id="addTestBtn" class="btn">+ Adicionar teste</button>

    <div class="admin-actions">
      <button class="btn neon" type="submit"><?= $editId ? 'Salvar alterações' : 'Cadastrar componente' ?></button>
      <button type="button" id="undoBtnBottom" class="btn" disabled style="opacity:0.45" title="Desfazer última alteração">↶ Desfazer</button>
      <a href="adm.php" class="btn">Cancelar</a>
    </div>
  </form>

  <template id="specRowTpl">
    <div class="spec-row" style="display:flex;gap:8px;align-items:center">
      <input name="spec_name[]" placeholder="Nome" style="flex:1">
      <input name="spec_value[]" placeholder="Valor" style="flex:1">
      <button type="button" class="btn btn-remove" style="color:#d00;padding:8px 12px" title="Remover especificação">✕</button>
    </div>
  </template>

  <template id="testRowTpl">
    <div class="test-row" style="display:flex;gap:8px;align-items:center">
      <input name="test_name[]" placeholder="Nome do teste" style="flex:1">
      <input name="test_result[]" placeholder="Resultado" style="flex:1">
      <button type="button" class="btn btn-remove" style="color:#d00;padding:8px 12px" title="Remover teste">✕</button>
    </div>
  </template>
<?php else: ?>
  <?php if (isset($_GET['success'])): ?>
    <?php
      $msgs = [
        'created' => 'Componente cadastrado.',
        'updated' => 'Componente atualizado.',
        'deleted' => 'Componente removido.'
      ];
    ?>
    <div class="toast" style="position:static;transform:none;margin-bottom:16px;display:block"><?= htmlspecialchars($msgs[$_GET['success']] ?? '') ?></div>
  <?php endif; ?>

  <div class="admin-head">
    <div>
      <div class="eyebrow">Gerenciamento</div>
      <h1>Área Administrativa</h1>
    </div>
    <div class="admin-actions">
      <a href="index.php" class="btn">← Catálogo</a>
      <a href="adm.php?new=1" class="btn primary">+ Novo componente</a>
    </div>
  </div>

  <div style="display:flex;gap:8px;margin-bottom:16px">
    <input id="adminSearch" placeholder="Pesquisar componente..." style="flex:1;border:1px solid #ccc;border-radius:8px;padding:10px">
  </div>

  <div id="adminList" class="admin-table">
    <div class="admin-row head">
      <span>Componente</span>
      <span>Categoria</span>
      <span>Preço</span>
      <span>Marca</span>
      <span>Ações</span>
    </div>

    <?php $adminComponents = getComponents($pdo); ?>
    <?php if (empty($adminComponents)): ?>
      <div class="empty">Nenhum componente cadastrado.</div>
    <?php else: ?>
      <?php foreach ($adminComponents as $c): ?>
      <div class="admin-row" data-name="<?= strtolower(htmlspecialchars($c['name'].' '.$c['brand'].' '.$c['model'])) ?>">
        <strong><?= htmlspecialchars($c['name']) ?></strong>
        <span><?= htmlspecialchars(getCategoryLabel($c['category'])) ?></span>
        <span><?= formatMoney((float)$c['price']) ?></span>
        <span><?= htmlspecialchars($c['brand']) ?></span>
        <span style="display:flex;gap:6px">
          <a href="adm.php?edit=<?= (int)$c['id'] ?>" class="btn">Editar</a>
          <form method="POST" action="actions/delete_component.php" style="display:inline" onsubmit="return confirm('Remover este componente?')">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <button type="submit" class="btn" style="color:#d00">Excluir</button>
          </form>
        </span>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
<?php endif; ?>
</section>
</main>
<?php include 'includes/footer.php'; ?>
<script src="assets/js/adm.js"></script>
</body>
</html>
