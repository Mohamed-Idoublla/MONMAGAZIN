<?php
$pageTitle    = 'Accueil';
$cookiePrenom = (isset($_COOKIE['prenom']) && $_COOKIE['prenom'] !== '') ? $_COOKIE['prenom'] : '';

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
  <div class="container">

    <!-- Message de bienvenue personnalise si prenom defini -->
    <?php if ($cookiePrenom !== ''): ?>
      <div class="welcome-cookie-banner mb-4">
        <span class="welcome-cookie-icon">👋</span>
        <div>
          <strong>Bonjour, <?= e($cookiePrenom) ?> !</strong> Bienvenue sur Mon site.
          <br>
          <small class="text-secondary">
            Vos preferences sont memorisees grace aux cookies.
            <a href="<?= e(baseUrl('pages/profil.php')) ?>">Gerer mes preferences &rarr;</a>
          </small>
        </div>
      </div>
    <?php endif; ?>

    <div class="welcome-panel">
      <h1 class="mb-3">Bienvenue dans mon magasin !</h1>
      <p class="text-success mb-0">
        Nous sommes ravis de vous accueillir dans notre boutique en ligne.
      </p>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>