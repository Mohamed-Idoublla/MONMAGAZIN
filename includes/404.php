<?php
$pageTitle = 'Page introuvable';
require_once __DIR__ . '/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="alert alert-warning">
      <h1 class="h4">Page introuvable</h1>
      <p class="mb-0">La page demandee n'existe pas.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(baseUrl('index.php')) ?>">Retour a l'accueil</a>
  </div>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>

