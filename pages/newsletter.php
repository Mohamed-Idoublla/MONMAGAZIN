<?php
$pageTitle = 'Newsletter';

$email = '';
$errors = [];
$successMessage = '';
$newsletterFile = __DIR__ . '/../data/newsletter.txt';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if ($email === '') {
        $errors[] = "L'adresse email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Le format de l'email est invalide.";
    } else {
        $line = strtolower($email) . ' -- ' . date('d/m/Y H:i') . PHP_EOL;
        file_put_contents($newsletterFile, $line, FILE_APPEND | LOCK_EX);

        $successMessage = "Votre inscription a bien ete enregistree.";
        $email = '';
    }
}

$inscriptions = [];
if (file_exists($newsletterFile)) {
    $inscriptions = file($newsletterFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}

$nombreInscrits = count($inscriptions);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-9">
        <div class="page-section">
          <h1 class="h3">S'inscrire a la newsletter</h1>
          <p class="text-secondary">
            Recevez les nouveautes de notre magasin directement par email.
          </p>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                  <li><?= e($error) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <?php if ($successMessage !== ''): ?>
            <div class="alert alert-success">
              <?= e($successMessage) ?>
            </div>
          <?php endif; ?>

          <form class="row g-2" method="post" action="" novalidate>
            <div class="col-sm-8">
              <label class="visually-hidden" for="email">Email</label>
              <input
                class="form-control <?= !empty($errors) ? 'is-invalid' : '' ?>"
                id="email"
                name="email"
                type="email"
                value="<?= e($email) ?>"
                placeholder="Entrer votre email"
              >
            </div>
            <div class="col-sm-4">
              <button class="btn btn-primary w-100" type="submit">S'inscrire</button>
            </div>
          </form>

          <p class="small text-secondary mt-3 mb-0">
            <?= $nombreInscrits ?> personne<?= $nombreInscrits > 1 ? 's' : '' ?> inscrite<?= $nombreInscrits > 1 ? 's' : '' ?>.
          </p>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="page-section">
          <h2 class="h5">Navigation</h2>
          <ul class="list-unstyled mb-0">
            <?php foreach (getNavLinks() as $page => $link): ?>
              <?php if (in_array($page, ['accueil', 'menu', 'newsletter', 'contact'], true)): ?>
                <li><a href="<?= e($link['url']) ?>"><?= e($link['label']) ?></a></li>
              <?php endif; ?>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
