<?php
session_start();

$pageTitle = 'Gagner';
$errors = [];
$message = '';
$coupon = null;
$guess = '';

$rewards = [
    1 => ['reduction' => '-30%', 'code' => 'BEST30'],
    2 => ['reduction' => '-25%', 'code' => 'CODE25'],
    3 => ['reduction' => '-20%', 'code' => 'WIN20'],
    4 => ['reduction' => '-15%', 'code' => 'TRY15'],
    5 => ['reduction' => '-10%', 'code' => 'LAST10'],
];

if (!isset($_SESSION['coupon_secret'], $_SESSION['coupon_attempts'])) {
    $_SESSION['coupon_secret'] = rand(1, 10);
    $_SESSION['coupon_attempts'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_game'])) {
    $_SESSION['coupon_secret'] = rand(1, 10);
    $_SESSION['coupon_attempts'] = 0;
    $message = 'Nouvelle partie commencee. Essayez de deviner le nombre.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guess'])) {
    $guess = trim($_POST['guess']);

    if ($guess === '') {
        $errors[] = 'Veuillez entrer une proposition.';
    } elseif (!filter_var($guess, FILTER_VALIDATE_INT)) {
        $errors[] = 'La proposition doit etre un nombre entier.';
    } elseif ((int) $guess < 1 || (int) $guess > 10) {
        $errors[] = 'La proposition doit etre entre 1 et 10.';
    } else {
        $_SESSION['coupon_attempts']++;
        $guessNumber = (int) $guess;
        $secretNumber = (int) $_SESSION['coupon_secret'];

        if ($guessNumber === $secretNumber) {
            $attempts = (int) $_SESSION['coupon_attempts'];
            $rewardKey = min($attempts, 5);
            $coupon = $rewards[$rewardKey];
            $message = 'Bravo ! Vous avez gagne un coupon de reduction.';
            $_SESSION['coupon_secret'] = rand(1, 10);
            $_SESSION['coupon_attempts'] = 0;
            $guess = '';
        } elseif ($guessNumber < $secretNumber) {
            $message = 'Le nombre secret est plus grand.';
        } else {
            $message = 'Le nombre secret est plus petit.';
        }
    }
}

$attempts = (int) $_SESSION['coupon_attempts'];

require_once __DIR__ . '/../includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-lg-4">
        <div class="page-section">
          <h2 class="h5 mb-3">Tableau des recompenses</h2>
          <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
              <thead>
                <tr>
                  <th>Tentatives</th>
                  <th>Reduction</th>
                  <th>Code coupon</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($rewards as $try => $reward): ?>
                  <tr>
                    <td><?= $try === 5 ? '5+ tentatives' : e((string) $try . ' tentative' . ($try > 1 ? 's' : '')) ?></td>
                    <td><span class="badge text-bg-primary"><?= e($reward['reduction']) ?></span></td>
                    <td><code><?= e($reward['code']) ?></code></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="page-section text-center">
          <div class="mb-3 display-6">Coupon</div>
          <h1 class="h3">Gagnez un coupon de reduction !</h1>
          <p class="text-secondary">
            Devinez le nombre secret entre 1 et 10. Moins vous avez de tentatives, plus la reduction est grande.
          </p>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger text-start">
              <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                  <li><?= e($error) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <?php if ($message !== ''): ?>
            <div class="alert <?= $coupon !== null ? 'alert-success' : 'alert-info' ?>">
              <?= e($message) ?>
            </div>
          <?php endif; ?>

          <?php if ($coupon !== null): ?>
            <div class="coupon-result mb-4">
              <p class="mb-1">Votre reduction:</p>
              <p class="display-6 fw-bold text-success mb-1"><?= e($coupon['reduction']) ?></p>
              <p class="mb-0">Code coupon: <code><?= e($coupon['code']) ?></code></p>
            </div>
          <?php endif; ?>

          <form method="post" action="" class="mx-auto coupon-form" novalidate>
            <div class="mb-3 text-start">
              <label class="form-label" for="guess">Votre proposition (1 a 10)</label>
              <input
                class="form-control <?= !empty($errors) ? 'is-invalid' : '' ?>"
                id="guess"
                name="guess"
                type="number"
                min="1"
                max="10"
                value="<?= e($guess) ?>"
              >
            </div>
            <button class="btn btn-primary" type="submit">Valider</button>
          </form>

          <p class="small text-secondary mt-3 mb-0">
            Tentatives: <?= e((string) $attempts) ?>
          </p>

          <form method="post" action="" class="mt-3">
            <button class="btn btn-outline-secondary btn-sm" type="submit" name="reset_game" value="1">
              Recommencer
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
