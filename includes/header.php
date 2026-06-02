<?php
require_once __DIR__ . '/functions.php';

$pageTitle    = $pageTitle ?? 'Mon magasin';
$cookiePrenom = (isset($_COOKIE['prenom']) && $_COOKIE['prenom'] !== '') ? $_COOKIE['prenom'] : '';
$cookieTheme  = $_COOKIE['theme']  ?? 'clair';
$isDark       = ($cookieTheme === 'sombre');
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> - Mon magasin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(baseUrl('includes/style.php')) ?>">
</head>
<body class="<?= $isDark ? 'theme-dark' : '' ?>">

  <nav class="navbar navbar-expand-lg navbar-dark <?= $isDark ? 'bg-black' : 'bg-dark' ?>">
    <div class="container">
      <a class="navbar-brand fw-bold" href="<?= e(baseUrl('index.php')) ?>">Mon site</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
        aria-controls="mainNavbar" aria-expanded="false" aria-label="Basculer la navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <?php foreach (getNavLinks() as $page => $link): ?>
            <li class="nav-item">
              <a class="nav-link <?= e(activeClass($page)) ?>" href="<?= e($link['url']) ?>">
                <?= e($link['label']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>

        <!-- Bouton profil / bienvenue -->
        <?php if ($cookiePrenom !== ''): ?>
          <a class="navbar-text text-warning text-decoration-none small" href="<?= e(baseUrl('pages/profil.php')) ?>">
            🌟 Bonjour, <?= e($cookiePrenom) ?> ▾
          </a>
        <?php else: ?>
          <a class="navbar-text text-secondary text-decoration-none small" href="<?= e(baseUrl('pages/profil.php')) ?>">
            👤 Me presenter
          </a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <main>