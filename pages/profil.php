<?php
$pageTitle = 'Profil';

$langues = ['fr' => 'Francais', 'en' => 'English', 'ar' => 'العربية'];
$themes  = ['clair' => 'Theme clair', 'sombre' => 'Theme sombre'];

$cookieDuration1an  = 1 * 365 * 24 * 60 * 60;  // 1 an  (prenom + theme)
$cookieDuration30j  = 30 * 24 * 60 * 60;        // 30 jours (langue)

$alerts         = [];   // alertes de confirmation apres sauvegarde
$successDelete  = false;

// --- Suppression ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    setcookie('prenom', '', time() - 3600, '/');
    setcookie('theme',  '', time() - 3600, '/');
    setcookie('langue', '', time() - 3600, '/');
    unset($_COOKIE['prenom'], $_COOKIE['theme'], $_COOKIE['langue']);
    $successDelete = true;
}

// --- Sauvegarde ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sauvegarder'])) {
    $prenom = trim($_POST['prenom'] ?? '');
    $theme  = trim($_POST['theme']  ?? 'clair');
    $langue = trim($_POST['langue'] ?? 'fr');

    if (!array_key_exists($theme, $themes))   { $theme  = 'clair'; }
    if (!array_key_exists($langue, $langues)) { $langue = 'fr'; }

    setcookie('prenom', $prenom, time() + $cookieDuration1an, '/');
    setcookie('theme',  $theme,  time() + $cookieDuration1an, '/');
    setcookie('langue', $langue, time() + $cookieDuration30j, '/');

    $_COOKIE['prenom'] = $prenom;
    $_COOKIE['theme']  = $theme;
    $_COOKIE['langue'] = $langue;

    if ($prenom !== '') {
        $alerts[] = ['type' => 'success', 'icon' => '✅', 'msg' => 'Prenom &laquo; ' . e($prenom) . ' &raquo; enregistre pour 1 an.'];
    }
    $alerts[] = ['type' => 'success', 'icon' => '🎨', 'msg' => 'Theme &laquo; ' . e($theme) . ' &raquo; enregistre.'];
    $alerts[] = ['type' => 'success', 'icon' => '🌐', 'msg' => 'Langue enregistree pour 30 jours.'];
}

// Valeurs actuelles
$currentPrenom = $_COOKIE['prenom'] ?? '';
$currentTheme  = $_COOKIE['theme']  ?? 'clair';
$currentLangue = $_COOKIE['langue'] ?? 'fr';

require_once dirname(__FILE__) . '/../includes/header.php';
?>

<section class="py-5">
  <div class="container">

    <h1 class="h3 mb-1">⚙️ Mes Preferences</h1>
    <p class="text-secondary mb-4">Vos preferences sont sauvegardees dans des <strong>cookies</strong> sur votre navigateur.</p>

    <?php if ($successDelete): ?>
      <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
        🗑️ Toutes vos preferences ont ete supprimees.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <?php foreach ($alerts as $alert): ?>
      <div class="alert alert-success alert-dismissible fade show mb-2" role="alert">
        <?= $alert['icon'] ?> <?= $alert['msg'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endforeach; ?>

    <div class="row g-4">

      <!-- Formulaire -->
      <div class="col-lg-6">
        <div class="page-section">
          <h2 class="h6 text-uppercase text-secondary mb-4 fw-semibold">📋 Renseigner mes preferences</h2>

          <form method="post" action="" novalidate>

            <!-- Prenom -->
            <div class="mb-4">
              <label class="form-label fw-semibold" for="prenom">👤 Votre prenom</label>
              <input
                class="form-control"
                type="text"
                id="prenom"
                name="prenom"
                value="<?= e($currentPrenom) ?>"
                placeholder="Ex: Mohamed"
                maxlength="50"
              >
              <div class="form-text">Affiche dans la navbar sur toutes les pages. Cookie d'une duree de <strong>1 an</strong>.</div>
            </div>

            <!-- Theme -->
            <div class="mb-4">
              <label class="form-label fw-semibold">🎨 Theme d'affichage</label>
              <div class="d-flex gap-4">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="theme" id="theme_clair" value="clair"
                    <?= $currentTheme === 'clair' ? 'checked' : '' ?>>
                  <label class="form-check-label" for="theme_clair">
                    🌕 Theme clair<br><small class="text-secondary">Fond blanc</small>
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="theme" id="theme_sombre" value="sombre"
                    <?= $currentTheme === 'sombre' ? 'checked' : '' ?>>
                  <label class="form-check-label" for="theme_sombre">
                    🌑 Theme sombre<br><small class="text-secondary">Fond noir</small>
                  </label>
                </div>
              </div>
              <div class="form-text">Cookie d'une duree de <strong>1 an</strong>.</div>
            </div>

            <!-- Langue -->
            <div class="mb-4">
              <label class="form-label fw-semibold" for="langue">🌐 Langue preferee</label>
              <select class="form-select" id="langue" name="langue">
                <?php foreach ($langues as $code => $nom): ?>
                  <option value="<?= e($code) ?>" <?= $currentLangue === $code ? 'selected' : '' ?>>
                    <?= e($code) ?> <?= e($nom) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="form-text">Cookie d'une duree de <strong>30 jours</strong>.</div>
            </div>

            <div class="d-flex gap-2 flex-wrap">
              <button class="btn btn-primary" type="submit" name="sauvegarder" value="1">
                💾 Sauvegarder mes preferences
              </button>
              <button
                class="btn btn-outline-danger"
                type="submit"
                name="supprimer"
                value="1"
                onclick="return confirm('Supprimer toutes vos preferences ?')"
              >
                🗑️ Tout effacer
              </button>
            </div>

          </form>
        </div>
      </div>

      <!-- Colonne droite -->
      <div class="col-lg-6">

        <!-- Cookies stockes -->
        <div class="page-section mb-4">
          <h2 class="h6 text-uppercase text-secondary mb-3 fw-semibold">🍪 Cookies actuellement stockes</h2>
          <table class="table table-sm align-middle mb-0">
            <thead>
              <tr>
                <th>Cookie</th>
                <th>Valeur</th>
                <th>Statut</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $cookiesMeta = [
                  'prenom' => 'Prenom visiteur',
                  'theme'  => 'Theme UI',
                  'langue' => 'Langue',
              ];
              foreach ($cookiesMeta as $key => $desc):
                  $val    = $_COOKIE[$key] ?? '';
                  $actif  = ($val !== '');
              ?>
                <tr>
                  <td>
                    <span class="cookie-key"><?= e($key) ?></span><br>
                    <small class="text-secondary"><?= e($desc) ?></small>
                  </td>
                  <td><?= $actif ? e($val) : '<span class="text-secondary">&mdash;</span>' ?></td>
                  <td>
                    <?php if ($actif): ?>
                      <span class="badge text-bg-success">Actif</span>
                    <?php else: ?>
                      <span class="badge text-bg-secondary">Non defini</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Tous les cookies recus -->
        <div class="page-section mb-4">
          <h2 class="h6 text-uppercase text-secondary mb-3 fw-semibold">
            🔍 Tous les cookies recus
            <code class="ms-1 small">$_COOKIE</code>
          </h2>
          <?php if (!empty($_COOKIE)): ?>
            <table class="table table-sm mb-0">
              <thead>
                <tr><th>Cle</th><th>Valeur</th></tr>
              </thead>
              <tbody>
                <?php foreach ($_COOKIE as $k => $v): ?>
                  <tr>
                    <td><code class="cookie-key"><?= e($k) ?></code></td>
                    <td class="text-truncate" style="max-width:160px"><?= e(is_string($v) ? $v : json_encode($v)) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php else: ?>
            <p class="small text-secondary mb-0">Aucun cookie present.</p>
          <?php endif; ?>
        </div>

        <!-- Durees des cookies -->
        <div class="page-section">
          <h2 class="h6 text-uppercase text-secondary mb-3 fw-semibold">⏱️ Durees des cookies</h2>
          <table class="table table-sm mb-0">
            <thead>
              <tr><th>Constante</th><th>Duree</th><th>Expire le</th></tr>
            </thead>
            <tbody>
              <tr>
                <td><code>prenom</code>, <code>theme</code></td>
                <td>1 an</td>
                <td><?= date('d/m/Y', time() + $cookieDuration1an) ?></td>
              </tr>
              <tr>
                <td><code>langue</code></td>
                <td>30 jours</td>
                <td><?= date('d/m/Y', time() + $cookieDuration30j) ?></td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</section>

<?php require_once dirname(__FILE__) . '/../includes/footer.php'; ?>