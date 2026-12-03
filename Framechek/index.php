<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';
require_once 'includes/functions.php';

$pageTitle = 'Framechek — Comparador de Componentes de PC';
$assetBase = '';
$isAdm = false;

$categories = getCategories($pdo);
$allComponents = getComponents($pdo);

$compareId1 = isset($_GET['c1']) ? (int)$_GET['c1'] : null;
$compareId2 = isset($_GET['c2']) ? (int)$_GET['c2'] : null;
$isCompare = false;
$comp1 = null;
$comp2 = null;
$compareError = null;

if ($compareId1 && $compareId2) {
    $comp1 = getComponent($pdo, $compareId1);
    $comp2 = getComponent($pdo, $compareId2);
    if (!$comp1 || !$comp2) {
        $compareError = 'Componentes não encontrados para comparação.';
    } elseif ($comp1['category'] !== $comp2['category']) {
        $compareError = 'Só é possível comparar componentes da mesma categoria.';
    } else {
        $isCompare = true;
    }
}

$detailId = isset($_GET['detail']) ? (int)$_GET['detail'] : null;
$detailComp = $detailId ? getComponent($pdo, $detailId) : null;

$activeCategory = isset($_GET['category']) ? trim($_GET['category']) : 'GPU';
$validCategories = array_column($categories, 'name');
if (!in_array($activeCategory, $validCategories, true)) {
    $activeCategory = 'GPU';
}

$jsComponents = [];
foreach ($allComponents as $c) {
    $specs = getSpecs($pdo, (int)$c['id']);
    $tests = getTests($pdo, (int)$c['id']);
    $jsComponents[] = [
        'id'            => (string)$c['id'],
        'name'          => $c['name'],
        'brand'         => $c['brand'],
        'model'         => $c['model'],
        'category'      => $c['category'],
        'category_name' => getCategoryLabel($c['category']),
        'price'         => (float)$c['price'],
        'description'   => $c['description'] ?? '',
        'specs'         => $specs,
        'tests'         => $tests
    ];
}

include 'includes/header.php';
?>
<main id="app" aria-live="polite">
  <?php if ($compareError): ?>
    <div class="toast" style="position:static;transform:none;margin:24px auto;max-width:1120px;display:block;border-left-color:#d00">
      <?= htmlspecialchars($compareError) ?>
    </div>
  <?php endif; ?>

  <?php if ($isCompare): ?>
    <section id="comparePage" class="page compare-page">
      <div class="compare-title">
        <div class="eyebrow">Análise lado a lado</div>
        <h1><?= htmlspecialchars(getCategoryLabel($comp1['category'])) ?></h1>
        <p style="color:#777">Comparação técnica entre os componentes selecionados.</p>
      </div>

      <div class="compare-products">
        <div class="product-head">
          <div class="chip"><?= $comp1['category'] === 'Motherboard' ? 'MB' : htmlspecialchars($comp1['category']) ?></div>
          <div class="section-label" style="margin-top:12px"><?= htmlspecialchars($comp1['brand']) ?></div>
          <h2><?= htmlspecialchars($comp1['name']) ?></h2>
          <div class="mono"><?= formatMoney((float)$comp1['price']) ?></div>
        </div>
        <div class="product-head">
          <div class="chip"><?= $comp2['category'] === 'Motherboard' ? 'MB' : htmlspecialchars($comp2['category']) ?></div>
          <div class="section-label" style="margin-top:12px"><?= htmlspecialchars($comp2['brand']) ?></div>
          <h2><?= htmlspecialchars($comp2['name']) ?></h2>
          <div class="mono"><?= formatMoney((float)$comp2['price']) ?></div>
        </div>
      </div>

      <div class="compare-table">
        <div class="tr header">
          <div>Especificação</div>
          <div><?= htmlspecialchars($comp1['model']) ?></div>
          <div><?= htmlspecialchars($comp2['model']) ?></div>
        </div>
        <?php
          $allKeys = array_unique(array_merge(array_keys($comp1['specs']), array_keys($comp2['specs'])));
          foreach ($allKeys as $key):
            $val1 = $comp1['specs'][$key] ?? '—';
            $val2 = $comp2['specs'][$key] ?? '—';
            $num1 = extractNumberFromPhp($val1);
            $num2 = extractNumberFromPhp($val2);
            $class1 = '';
            $class2 = '';
            if ($num1 !== null && $num2 !== null && $num1 !== $num2) {
                if ($num1 > $num2) {
                    $class1 = 'better';
                    $class2 = 'worse';
                } else {
                    $class1 = 'worse';
                    $class2 = 'better';
                }
            }
        ?>
        <div class="tr">
          <div><?= htmlspecialchars($key) ?></div>
          <div class="<?= $class1 ?>"><?= htmlspecialchars($val1) ?></div>
          <div class="<?= $class2 ?>"><?= htmlspecialchars($val2) ?></div>
        </div>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($comp1['tests']) || !empty($comp2['tests'])): ?>
      <div style="margin-top:28px">
        <div class="compare-products">
          <div>
            <div class="section-label" style="margin-bottom:10px">Testes de desempenho</div>
            <div class="detail-grid">
              <?php if (empty($comp1['tests'])): ?>
                <p style="color:#777;font-size:13px;padding:12px">Testes não disponíveis para esta peça.</p>
              <?php else: ?>
                <?php foreach ($comp1['tests'] as $t): ?>
                <div class="detail-row">
                  <span><?= htmlspecialchars($t[0]) ?></span>
                  <b class="mono"><?= htmlspecialchars($t[1]) ?></b>
                </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
          <div>
            <div class="section-label" style="margin-bottom:10px">Testes de desempenho</div>
            <div class="detail-grid">
              <?php if (empty($comp2['tests'])): ?>
                <p style="color:#777;font-size:13px;padding:12px">Testes não disponíveis para esta peça.</p>
              <?php else: ?>
                <?php foreach ($comp2['tests'] as $t): ?>
                <div class="detail-row">
                  <span><?= htmlspecialchars($t[0]) ?></span>
                  <b class="mono"><?= htmlspecialchars($t[1]) ?></b>
                </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <a href="index.php" class="btn primary" style="margin-top:18px" data-action="back-catalog">
        ← Voltar ao catálogo
      </a>
    </section>
  <?php else: ?>
    <section id="catalogPage" class="page">
      <section class="hero">
        <div class="eyebrow">Decida com dados</div>
        <h1>Compare peças de PC</h1>
        <p>Pesquise uma peça ou entre em uma categoria. Escolha exatamente dois componentes da mesma categoria para comparar.</p>

        <div class="search-wrap">
          <span class="search-icon">⌕</span>
          <input id="search" type="search" placeholder="Pesquise por nome, marca ou modelo" autocomplete="off">
          <div id="results" class="search-results hidden"></div>
        </div>
      </section>

      <div id="categories" class="categories" aria-label="Categorias de componentes">
        <?php foreach ($categories as $index => $cat): ?>
        <button
          class="cat-btn<?= $cat['name'] === $activeCategory ? ' active' : '' ?>"
          data-action="category"
          data-category="<?= htmlspecialchars($cat['name']) ?>"
        >
          <?= htmlspecialchars(getCategoryLabel($cat['name'])) ?>
        </button>
        <?php endforeach; ?>
      </div>

      <section id="catalogGrid" class="grid" aria-label="Componentes disponíveis">
        <?php foreach ($allComponents as $c): ?>
          <?php
            $specs = getSpecs($pdo, (int)$c['id']);
            $specEntries = array_slice(array_keys($specs), 0, 3);
            $isDefaultCategory = ($c['category'] === $activeCategory);
          ?>
          <article
            class="card"
            data-id="<?= (int)$c['id'] ?>"
            data-category="<?= htmlspecialchars($c['category']) ?>"
            <?= !$isDefaultCategory ? 'style="display:none"' : '' ?>
          >
            <div class="visual">
              <div class="chip"><?= $c['category'] === 'Motherboard' ? 'MB' : htmlspecialchars($c['category']) ?></div>
            </div>

            <div class="card-body">
              <div class="tag"><?= htmlspecialchars($c['category']) ?> · <?= htmlspecialchars($c['brand']) ?></div>
              <h3><?= htmlspecialchars($c['name']) ?></h3>
              <div class="model"><?= htmlspecialchars($c['model']) ?></div>

              <div class="specs">
                <?php foreach ($specEntries as $key): ?>
                <div class="spec">
                  <span><?= htmlspecialchars($key) ?></span>
                  <span><?= htmlspecialchars($specs[$key]) ?></span>
                </div>
                <?php endforeach; ?>
              </div>

              <div class="price"><?= formatMoney((float)$c['price']) ?></div>

              <div class="actions">
                <button class="btn" data-action="detail" data-id="<?= (int)$c['id'] ?>">
                  Ver ficha
                </button>
                <button class="btn primary" data-action="select" data-id="<?= (int)$c['id'] ?>">
                  Comparar
                </button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
        <div id="emptyCategory" class="empty hidden">Nenhum componente cadastrado nesta categoria.</div>
      </section>
    </section>
  <?php endif; ?>
</main>

<template id="searchResultTemplate">
  <button data-action="search-result">
    <div class="chip search-chip"></div>
    <span style="flex:1;min-width:0;text-align:left">
      <strong class="search-name" style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"></strong>
      <small class="search-meta" style="display:block;color:#777;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"></small>
    </span>
    <span class="search-price"></span>
  </button>
</template>

<template id="detailRowTemplate">
  <div class="detail-row">
    <span class="detail-key" style="color:#777"></span>
    <b class="mono detail-val"></b>
  </div>
</template>

<?php include 'includes/footer.php'; ?>

<aside id="compareBar" class="compare-bar hidden" aria-label="Componentes selecionados para comparação">
  <div class="compare-inner">
    <b class="section-label" style="color:#888">Comparar</b>

    <div id="compareSlot0" class="slot">
      <span class="slot-placeholder">Selecione um componente...</span>
      <div class="slot-info hidden">
        <div class="slot-text">
          <small class="slot-brand"></small>
          <strong class="slot-name"></strong>
        </div>
        <button type="button" class="slot-remove" data-action="remove-slot" data-slot="0" title="Remover da comparação" aria-label="Remover da comparação">✕</button>
      </div>
    </div>

    <span class="vs">VS</span>

    <div id="compareSlot1" class="slot">
      <span class="slot-placeholder">Selecione um componente...</span>
      <div class="slot-info hidden">
        <div class="slot-text">
          <small class="slot-brand"></small>
          <strong class="slot-name"></strong>
        </div>
        <button type="button" class="slot-remove" data-action="remove-slot" data-slot="1" title="Remover da comparação" aria-label="Remover da comparação">✕</button>
      </div>
    </div>

    <button id="compareGoBtn" class="compare-go hidden" data-action="compare">
      Comparar Agora →
    </button>
    <span id="compareNotice" style="margin-left:auto;color:#777;font-size:11px">
      Selecione mais 1 da mesma categoria
    </span>
  </div>
</aside>

<dialog id="componentModal" class="modal-dialog"<?= $detailComp ? ' open' : '' ?>>
  <div class="modal-box">
    <div class="modal-head">
      <div>
        <div id="modalChip" class="chip"><?= $detailComp ? ($detailComp['category'] === 'Motherboard' ? 'MB' : htmlspecialchars($detailComp['category'])) : '' ?></div>
        <div style="margin-top:10px">
          <div id="modalCategory" class="section-label"><?= $detailComp ? htmlspecialchars(getCategoryLabel($detailComp['category'])) : '' ?></div>
          <h2 id="modalName"><?= $detailComp ? htmlspecialchars($detailComp['name']) : '' ?></h2>
          <p id="modalBrandModel" style="color:#777;margin:4px 0"><?= $detailComp ? htmlspecialchars($detailComp['brand'] . ' · ' . $detailComp['model']) : '' ?></p>
        </div>
      </div>
      <button class="close" data-action="close-modal" aria-label="Fechar">×</button>
    </div>

    <div class="modal-body">
      <p id="modalDescription" style="color:#555;line-height:1.7"><?= $detailComp ? htmlspecialchars($detailComp['description']) : '' ?></p>

      <div style="margin:24px 0">
        <div class="section-label">Preço de referência</div>
        <div id="modalPrice" style="font:700 36px Rajdhani"><?= $detailComp ? formatMoney((float)$detailComp['price']) : '' ?></div>
      </div>

      <div class="section-label" style="margin-bottom:10px">Especificações técnicas</div>
      <div id="modalSpecs" class="detail-grid">
        <?php if ($detailComp): ?>
          <?php foreach ($detailComp['specs'] as $k => $v): ?>
          <div class="detail-row">
            <span style="color:#777"><?= htmlspecialchars($k) ?></span>
            <b class="mono"><?= htmlspecialchars($v) ?></b>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div style="margin-top:24px">
        <div class="section-label" style="margin-bottom:10px">Testes de desempenho</div>
        <div id="modalTests">
          <?php if ($detailComp): ?>
            <?php if (empty($detailComp['tests'])): ?>
              <p style="color:#777;font-size:13px;padding:12px">Testes não disponíveis para esta peça.</p>
            <?php else: ?>
              <div class="detail-grid">
                <?php foreach ($detailComp['tests'] as $t): ?>
                <div class="detail-row">
                  <span><?= htmlspecialchars($t[0]) ?></span>
                  <b class="mono"><?= htmlspecialchars($t[1]) ?></b>
                </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</dialog>

<div id="toast" class="toast hidden" role="status" aria-live="polite"></div>

<script type="application/json" id="componentData">
<?= json_encode($jsComponents, JSON_UNESCAPED_UNICODE) ?>
</script>
<script type="application/json" id="initialCompare">
<?= json_encode(['c1' => $compareId1 ? (string)$compareId1 : null, 'c2' => $compareId2 ? (string)$compareId2 : null, 'isCompare' => $isCompare]) ?>
</script>
<script src="assets/js/script.js" defer></script>
</body>
</html>
