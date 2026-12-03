<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Framechek — Comparador de Componentes de PC') ?></title>
  <link rel="stylesheet" href="<?= $assetBase ?? '' ?>assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="logo" href="<?= $assetBase ?? '' ?>index.php" aria-label="Ir para o catálogo">
    <span class="logo-icon"><i></i><i></i><i></i><i></i><b></b></span>
    <span><strong>Frame</strong><em>chek</em></span>
  </a>
  <nav aria-label="Navegação principal">
    <a href="<?= $assetBase ?? '' ?>index.php">Catálogo</a>
    <a href="<?= $assetBase ?? '' ?>adm.php">Área Administrativa</a>
  </nav>
</header>
