<footer>
  Framechek © 2026 — Comparação de Componentes de PC ·
  <?php if (!empty($isAdm)): ?>
    <a href="<?= $assetBase ?? '' ?>index.php">Catálogo</a>
  <?php else: ?>
    <a href="<?= $assetBase ?? '' ?>adm.php">Área Administrativa</a>
  <?php endif; ?>
</footer>
