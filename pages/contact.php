<?php
$pageTitle = 'Contact';

/* =========================================================
   FORMULAIRE
   ========================================================= */
$nom     = '';
$email   = '';
$sujet   = 'Information';
$message = '';
$errors  = [];
$successMessage = '';
$messagesFile   = dirname(__FILE__) . '/../data/messages.txt';
$sujets = ['Information', 'Commande', 'Reclamation', 'Autre'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom']     ?? '');
    $email   = trim($_POST['email']   ?? '');
    $sujet   = trim($_POST['sujet']   ?? 'Information');
    $message = trim($_POST['message'] ?? '');

    if ($nom === '') {
        $errors['nom'] = 'Le nom est obligatoire.';
    }
    if ($email === '') {
        $errors['email'] = "L'adresse email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format d'email invalide.";
    }
    if (!in_array($sujet, $sujets, true)) {
        $errors['sujet'] = 'Le sujet selectionne est invalide.';
    }
    if ($message === '') {
        $errors['message'] = 'Le message est obligatoire.';
    } elseif (strlen($message) < 5) {
        $errors['message'] = 'Le message doit contenir au moins 5 caracteres.';
    }

    if (empty($errors)) {
        $messageLine = str_replace(["\r", "\n", '|'], ' ', $message);
        $line = date('d/m/Y H:i') . ' | ' . $nom . ' | ' . $email . ' | ' . $sujet . ' | ' . $messageLine . PHP_EOL;
        file_put_contents($messagesFile, $line, FILE_APPEND | LOCK_EX);
        $successMessage = 'Votre message a bien ete envoye. Merci !';
        $nom = $email = $message = '';
        $sujet = 'Information';
    }
}

/* =========================================================
   HORAIRES DE BASE (par numero de jour ISO : 1=Lundi ... 7=Dimanche)
   ========================================================= */
$weekHours = [
    1 => ['jour' => 'Lundi',    'matin' => '9h - 13h', 'apresMidi' => '15h - 19h', 'ouvert' => true,  'matinSeulement' => false],
    2 => ['jour' => 'Mardi',    'matin' => '9h - 13h', 'apresMidi' => '15h - 19h', 'ouvert' => true,  'matinSeulement' => false],
    3 => ['jour' => 'Mercredi', 'matin' => '9h - 13h', 'apresMidi' => '15h - 19h', 'ouvert' => true,  'matinSeulement' => false],
    4 => ['jour' => 'Jeudi',    'matin' => '9h - 13h', 'apresMidi' => '15h - 19h', 'ouvert' => true,  'matinSeulement' => false],
    5 => ['jour' => 'Vendredi', 'matin' => '9h - 13h', 'apresMidi' => '15h - 19h', 'ouvert' => true,  'matinSeulement' => false],
    6 => ['jour' => 'Samedi',   'matin' => '9h - 13h', 'apresMidi' => '—',         'ouvert' => true,  'matinSeulement' => true],
    7 => ['jour' => 'Dimanche', 'matin' => '—',         'apresMidi' => '—',         'ouvert' => false, 'matinSeulement' => false],
];

/* =========================================================
   AUJOURD'HUI
   ========================================================= */
$todayNumber  = (int) date('N');           // 1 = Lundi, 7 = Dimanche
$todayDate    = date('d/m/Y');
$currentTime  = date('H:i:s');
$todayHours   = $weekHours[$todayNumber];
$isOpenToday  = $todayHours['ouvert'];

/* =========================================================
   14 PROCHAINS JOURS (a partir d'aujourd'hui inclus)
   ========================================================= */
$upcomingDays = [];
for ($i = 0; $i < 14; $i++) {
    $ts       = strtotime("+{$i} days");
    $dayNum   = (int) date('N', $ts);          // 1-7
    $dayName  = $weekHours[$dayNum]['jour'];
    $dateStr  = date('d/m/Y', $ts);
    $dayLabel = $dayName . ' ' . (int) date('j', $ts) . ' ' . strftime('%B', $ts);

    // Fallback si strftime non dispo (PHP 8.1+)
    $moisFr = [
        1 => 'janvier', 2 => 'fevrier', 3 => 'mars', 4 => 'avril',
        5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'aout',
        9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'decembre',
    ];
    $mois     = $moisFr[(int) date('n', $ts)];
    $dayLabel = $dayName . ' ' . (int) date('j', $ts) . ' ' . $mois;

    $upcomingDays[] = [
        'label'          => $dayLabel,
        'date'           => $dateStr,
        'isToday'        => ($i === 0),
        'dayNum'         => $dayNum,
        'matin'          => $weekHours[$dayNum]['matin'],
        'apresMidi'      => $weekHours[$dayNum]['apresMidi'],
        'ouvert'         => $weekHours[$dayNum]['ouvert'],
        'matinSeulement' => $weekHours[$dayNum]['matinSeulement'],
    ];
}

require_once dirname(__FILE__) . '/../includes/header.php';
?>

<section class="py-5">
  <div class="container">

    <!-- Bandeau statut du jour -->
    <div class="contact-today-banner mb-4">
      <div class="d-flex align-items-center gap-3">
        <span class="contact-today-dot <?= $isOpenToday ? 'dot-open' : 'dot-closed' ?>"></span>
        <div>
          <strong>
            <?= $isOpenToday ? 'Aujourd\'hui ouvert' : 'Aujourd\'hui ferme' ?>
          </strong>
          — <?= e($todayHours['jour']) ?> <?= e($todayDate) ?>
          <?php if ($isOpenToday): ?>
            <br>
            <small class="text-secondary">
              <?php if (!$todayHours['matinSeulement']): ?>
                🕐 <?= e($todayHours['matin']) ?> &nbsp;&nbsp;
                🕐 <?= e($todayHours['apresMidi']) ?>
              <?php else: ?>
                🕐 <?= e($todayHours['matin']) ?> (matin uniquement)
              <?php endif; ?>
            </small>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <?php if ($successMessage !== ''): ?>
      <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        ✅ <?= e($successMessage) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="row g-4">

      <!-- Colonne gauche : formulaire + tableau -->
      <div class="col-lg-8">

        <!-- Formulaire contact -->
        <div class="page-section mb-4">
          <h1 class="h4 mb-1">Contactez-nous</h1>
          <p class="text-secondary small mb-4">Nous vous repondrons dans les plus brefs delais.</p>

          <form method="post" action="" novalidate>

            <div class="mb-3">
              <label class="form-label" for="nom">Nom complet *</label>
              <input
                class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                id="nom" name="nom" type="text"
                value="<?= e($nom) ?>" placeholder="Votre nom"
              >
              <?php if (isset($errors['nom'])): ?>
                <div class="invalid-feedback"><?= e($errors['nom']) ?></div>
              <?php endif; ?>
            </div>

            <div class="mb-3">
              <label class="form-label" for="email">Email *</label>
              <input
                class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                id="email" name="email" type="email"
                value="<?= e($email) ?>" placeholder="votre@email.com"
              >
              <?php if (isset($errors['email'])): ?>
                <div class="invalid-feedback"><?= e($errors['email']) ?></div>
              <?php endif; ?>
            </div>

            <div class="mb-3">
              <label class="form-label" for="sujet">Sujet *</label>
              <select class="form-select <?= isset($errors['sujet']) ? 'is-invalid' : '' ?>" id="sujet" name="sujet">
                <?php foreach ($sujets as $option): ?>
                  <option value="<?= e($option) ?>" <?= $sujet === $option ? 'selected' : '' ?>>
                    <?= e($option) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?php if (isset($errors['sujet'])): ?>
                <div class="invalid-feedback"><?= e($errors['sujet']) ?></div>
              <?php endif; ?>
            </div>

            <div class="mb-3">
              <label class="form-label" for="message">Message *</label>
              <textarea
                class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>"
                id="message" name="message" rows="4"
                placeholder="Votre message..."
              ><?= e($message) ?></textarea>
              <?php if (isset($errors['message'])): ?>
                <div class="invalid-feedback"><?= e($errors['message']) ?></div>
              <?php endif; ?>
            </div>

            <button class="btn btn-primary" type="submit">Envoyer le message</button>
          </form>
        </div>

        <!-- Tableau 14 prochains jours -->
        <div class="page-section">
          <h2 class="h5 mb-3">📅 Jours d'ouverture — 14 prochains jours</h2>
          <div class="table-responsive">
            <table class="table table-sm align-middle mb-0 contact-hours-table">
              <thead>
                <tr>
                  <th>Jour</th>
                  <th>Date</th>
                  <th>Matin</th>
                  <th>Apres-midi</th>
                  <th>Statut</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($upcomingDays as $day): ?>
                  <?php
                  // Couleur de fond de la ligne
                  if ($day['isToday']) {
                      $rowClass = 'row-today';
                  } elseif ($day['dayNum'] === 6) {
                      $rowClass = 'row-saturday';
                  } elseif (!$day['ouvert']) {
                      $rowClass = 'row-closed';
                  } else {
                      $rowClass = '';
                  }
                  ?>
                  <tr class="<?= $rowClass ?>">
                    <td class="fw-semibold">
                      <?= e($day['label']) ?>
                      <?php if ($day['isToday']): ?>
                        <span class="badge text-bg-primary ms-1" style="font-size:0.65rem">Aujourd'hui</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-secondary small"><?= e($day['date']) ?></td>
                    <td>
                      <?php if ($day['ouvert']): ?>
                        <span class="hours-badge hours-open">✅ <?= e($day['matin']) ?></span>
                      <?php else: ?>
                        <span class="text-secondary">—</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($day['ouvert'] && !$day['matinSeulement']): ?>
                        <span class="hours-badge hours-open">✅ <?= e($day['apresMidi']) ?></span>
                      <?php elseif ($day['ouvert'] && $day['matinSeulement']): ?>
                        <span class="hours-badge hours-morning">🕐 Matin seul</span>
                      <?php else: ?>
                        <span class="text-secondary">—</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if (!$day['ouvert']): ?>
                        <span class="badge text-bg-danger">Ferme</span>
                      <?php elseif ($day['matinSeulement']): ?>
                        <span class="badge text-bg-warning text-dark">Matin seul</span>
                      <?php else: ?>
                        <span class="badge text-bg-success">Ouvert</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>

      <!-- Colonne droite -->
      <div class="col-lg-4">

        <!-- Coordonnees -->
        <div class="page-section mb-4">
          <h2 class="h5 mb-3">📍 Nos coordonnees</h2>
          <ul class="list-unstyled mb-0 contact-info-list">
            <li>📍 Rue de Marrakech, Agadir</li>
            <li>📞 0528 23 45 6X</li>
            <li>📧 contact@magazin.ma</li>
          </ul>
        </div>

        <!-- Horaires resumes -->
        <div class="page-section mb-4">
          <h2 class="h5 mb-3">🕐 Nos horaires</h2>
          <table class="table table-sm mb-0">
            <tbody>
              <tr>
                <td>
                  <strong>Lundi – Vendredi</strong>
                  <?php if ($todayNumber >= 1 && $todayNumber <= 5): ?>
                    <br><span class="badge text-bg-success" style="font-size:0.65rem">Aujourd'hui</span>
                  <?php endif; ?>
                </td>
                <td class="small text-secondary">9h00 – 13h00 | 15h00 – 19h00</td>
              </tr>
              <tr>
                <td>
                  <strong>Samedi</strong>
                  <?php if ($todayNumber === 6): ?>
                    <br><span class="badge text-bg-warning text-dark" style="font-size:0.65rem">Aujourd'hui</span>
                  <?php endif; ?>
                </td>
                <td class="small text-secondary">9h00 – 13h00 (matin uniquement)</td>
              </tr>
              <tr>
                <td>
                  <strong>Dimanche</strong>
                  <?php if ($todayNumber === 7): ?>
                    <br><span class="badge text-bg-danger" style="font-size:0.65rem">Aujourd'hui</span>
                  <?php endif; ?>
                </td>
                <td class="small text-danger">Ferme</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Horloge serveur -->
        <div class="page-section text-center">
          <p class="small text-secondary mb-1">🕐 Heure actuelle du serveur</p>
          <div class="contact-clock" id="serverClock"><?= e($currentTime) ?></div>
        </div>

      </div>
    </div>
  </div>
</section>

<script>
// Mise a jour de l'horloge chaque seconde (cote client)
(function () {
  function pad(n) { return String(n).padStart(2, '0'); }
  function tick() {
    var d = new Date();
    document.getElementById('serverClock').textContent =
      pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds());
  }
  setInterval(tick, 1000);
})();
</script>

<?php require_once dirname(__FILE__) . '/../includes/footer.php'; ?>