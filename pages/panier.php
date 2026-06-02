<?php
session_start();

$pageTitle = 'Panier';

require_once dirname(__DIR__) . '/includes/functions.php';

/* =========================================================
   CATALOGUE
   ========================================================= */
$processeurs = [
    'proc_i5' => ['label' => 'Intel Core i5-13600K',  'prix' => 289.99],
    'proc_i7' => ['label' => 'Intel Core i7-13700K',  'prix' => 389.99],
    'proc_i9' => ['label' => 'Intel Core i9-13900K',  'prix' => 589.99],
    'proc_r5' => ['label' => 'AMD Ryzen 5 7600X',     'prix' => 249.99],
    'proc_r7' => ['label' => 'AMD Ryzen 7 7700X',     'prix' => 349.99],
];

$memoires = [
    'ram_16'  => ['label' => 'RAM DDR5 16 Go',   'categorie' => 'RAM',      'prix' => 69.99],
    'ram_32'  => ['label' => 'RAM DDR5 32 Go',   'categorie' => 'RAM',      'prix' => 119.99],
    'ssd_512' => ['label' => 'SSD NVMe 512 Go',  'categorie' => 'Stockage', 'prix' => 49.99],
    'ssd_1to' => ['label' => 'SSD NVMe 1 To',    'categorie' => 'Stockage', 'prix' => 89.99],
    'ssd_2to' => ['label' => 'SSD NVMe 2 To',    'categorie' => 'Stockage', 'prix' => 149.99],
];

$peripheriques = [
    'souris'  => ['label' => 'Clavier mecanique RGB', 'prix' => 79.99],
    'clavier' => ['label' => 'Souris gaming 16000 DPI','prix' => 49.99],
    'ecran'   => ['label' => 'Ecran 27" 144Hz',        'prix' => 349.99],
    'casque'  => ['label' => 'Casque Audio Pro',        'prix' => 129.99],
    'webcam'  => ['label' => 'Webcam Full HD',          'prix' => 79.99],
];

$garanties = [
    'gar_0' => ['label' => 'Garantie 1 an (incluse)', 'prix' => 0.00],
    'gar_1' => ['label' => 'Garantie 2 ans',           'prix' => 49.99],
    'gar_2' => ['label' => 'Garantie 3 ans',           'prix' => 89.99],
];

$coupons = [
    'BEST30' => 30,
    'CODE25' => 25,
    'WIN20'  => 20,
    'TRY15'  => 15,
    'LAST10' => 10,
];

/* =========================================================
   TRAITEMENT POST
   ========================================================= */
$errors       = [];
$recap        = null;
$couponPct    = 0;
$couponMessage = '';

$selectedProc = $_POST['processeur'] ?? ($_SESSION['panier_proc'] ?? '');
$selectedMem  = $_POST['memoire']    ?? ($_SESSION['panier_mem']  ?? []);
$selectedPeri = $_POST['peripherique'] ?? ($_SESSION['panier_peri'] ?? []);
$selectedGar  = $_POST['garantie']   ?? ($_SESSION['panier_gar']  ?? 'gar_0');
$couponCode   = strtoupper(trim($_POST['coupon'] ?? ($_SESSION['panier_coupon'] ?? '')));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $selectedProc = trim($_POST['processeur'] ?? '');
    $selectedMem  = $_POST['memoire']         ?? [];
    $selectedPeri = $_POST['peripherique']    ?? [];
    $selectedGar  = trim($_POST['garantie']   ?? 'gar_0');
    $couponCode   = strtoupper(trim($_POST['coupon'] ?? ''));

    if (!is_array($selectedMem))  { $selectedMem  = []; }
    if (!is_array($selectedPeri)) { $selectedPeri = []; }

    // Validation
    if ($selectedProc === '' || !array_key_exists($selectedProc, $processeurs)) {
        $errors['processeur'] = 'Veuillez choisir un processeur.';
    }
    if (empty($selectedMem)) {
        $errors['memoire'] = 'Choisissez au moins une option memoire ou stockage.';
    }
    if (!array_key_exists($selectedGar, $garanties)) {
        $selectedGar = 'gar_0';
    }

    // Coupon
    if ($couponCode !== '') {
        if (isset($coupons[$couponCode])) {
            $couponPct     = $coupons[$couponCode];
            $couponMessage = 'valide';
        } else {
            $couponMessage = 'invalide';
        }
    }

    // Calcul
    if (empty($errors)) {
        $total  = 0.0;
        $lignes = [];

        $p = $processeurs[$selectedProc];
        $lignes[] = ['categorie' => 'Processeur', 'nom' => $p['label'], 'prix' => $p['prix']];
        $total   += $p['prix'];

        foreach ($selectedMem as $key) {
            if (!array_key_exists($key, $memoires)) { continue; }
            $m = $memoires[$key];
            $lignes[] = ['categorie' => $m['categorie'], 'nom' => $m['label'], 'prix' => $m['prix']];
            $total   += $m['prix'];
        }

        foreach ($selectedPeri as $key) {
            if (!array_key_exists($key, $peripheriques)) { continue; }
            $pe = $peripheriques[$key];
            $lignes[] = ['categorie' => 'Peripherique', 'nom' => $pe['label'], 'prix' => $pe['prix']];
            $total   += $pe['prix'];
        }

        $g = $garanties[$selectedGar];
        $lignes[] = ['categorie' => 'Garantie', 'nom' => $g['label'], 'prix' => $g['prix']];
        $total   += $g['prix'];

        $remise     = ($couponPct > 0) ? round($total * $couponPct / 100, 2) : 0.0;
        $totalFinal = round($total - $remise, 2);

        $recap = compact('lignes', 'total', 'remise', 'couponPct', 'totalFinal');

        // Sauvegarder en session pour repopuler
        $_SESSION['panier_proc']   = $selectedProc;
        $_SESSION['panier_mem']    = $selectedMem;
        $_SESSION['panier_peri']   = $selectedPeri;
        $_SESSION['panier_gar']    = $selectedGar;
        $_SESSION['panier_coupon'] = $couponCode;
    }
}

// Recap live (avant validation, pour affichage dynamique cote droit)
// On calcule un recap partiel meme sans soumission pour JS
require_once dirname(__DIR__) . '/includes/header.php';
?>

<section class="py-4">
  <div class="container">

    <!-- Titre + instructions -->
    <div class="row mb-3">
      <div class="col">
        <h1 class="h3 mb-0">🛒 Mon Panier</h1>
        <p class="text-secondary small mt-1">
          Configurez votre setup informatique et appliquez votre coupon de reduction.
          <a href="<?= e(baseUrl('pages/gagner.php')) ?>">Gagnez un coupon &rarr;</a>
        </p>
      </div>
    </div>

    <?php if ($recap !== null): ?>
    <!-- ===== VUE RECAPITULATIF APRES VALIDATION ===== -->
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="page-section">
          <h2 class="h5 mb-3">✅ Configuration validee</h2>
          <table class="table align-middle">
            <thead class="table-success">
              <tr>
                <th>Categorie</th>
                <th>Produit</th>
                <th class="text-end">Prix</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recap['lignes'] as $ligne): ?>
                <tr>
                  <td class="text-secondary small"><?= e($ligne['categorie']) ?></td>
                  <td><?= e($ligne['nom']) ?></td>
                  <td class="text-end fw-semibold text-primary"><?= e(formatPrice($ligne['prix'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <?php if ($recap['remise'] > 0): ?>
            <div class="d-flex justify-content-between text-success mb-1">
              <span>Remise coupon (-<?= e((string)$recap['couponPct']) ?>%)</span>
              <strong>- <?= e(formatPrice($recap['remise'])) ?></strong>
            </div>
          <?php endif; ?>

          <div class="cart-total mt-2">
            <div class="d-flex justify-content-between mb-1">
              <span>Total brut</span>
              <strong><?= e(formatPrice($recap['total'])) ?></strong>
            </div>
            <hr class="my-2">
            <div class="d-flex justify-content-between fs-5">
              <span class="fw-bold">Total a payer</span>
              <span class="fw-bold text-primary"><?= e(formatPrice($recap['totalFinal'])) ?></span>
            </div>
          </div>

          <div class="mt-3 d-flex gap-2">
            <a class="btn btn-outline-secondary" href="<?= e(baseUrl('pages/panier.php')) ?>">
              Modifier
            </a>
            <button class="btn btn-success" disabled>
              🏦 Proceder au paiement
            </button>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="page-section text-center">
          <div class="fs-1 mb-2">🎉</div>
          <h2 class="h5">Commande prete !</h2>
          <p class="text-secondary small">Montant total :
            <strong class="text-primary"><?= e(formatPrice($recap['totalFinal'])) ?></strong>
          </p>
          <a class="btn btn-outline-warning btn-sm" href="<?= e(baseUrl('pages/gagner.php')) ?>">
            Obtenir un coupon
          </a>
        </div>
      </div>
    </div>

    <?php else: ?>
    <!-- ===== FORMULAIRE ===== -->
    <form method="post" action="" novalidate id="panierForm">
      <div class="row g-4">

        <!-- Colonne gauche : choix -->
        <div class="col-lg-8">

          <!-- 1. Processeurs -->
          <div class="page-section mb-4">
            <div class="panier-section-header">
              <span>Processeurs</span>
              <span class="badge text-bg-primary">En cours</span>
            </div>
            <?php if (isset($errors['processeur'])): ?>
              <div class="alert alert-danger py-2 mt-2 mb-2 small"><?= e($errors['processeur']) ?></div>
            <?php endif; ?>
            <?php foreach ($processeurs as $key => $proc): ?>
              <div class="panier-option-row">
                <div class="form-check mb-0">
                  <input
                    class="form-check-input"
                    type="radio"
                    name="processeur"
                    id="<?= e($key) ?>"
                    value="<?= e($key) ?>"
                    <?= $selectedProc === $key ? 'checked' : '' ?>
                  >
                  <label class="form-check-label" for="<?= e($key) ?>">
                    <?= e($proc['label']) ?>
                  </label>
                </div>
                <strong class="text-primary"><?= e(formatPrice($proc['prix'])) ?></strong>
              </div>
            <?php endforeach; ?>
          </div>

          <!-- 2. Memoire RAM -->
          <div class="page-section mb-4">
            <div class="panier-section-header">
              <span>Memoire RAM</span>
              <span class="badge text-bg-secondary">Checkbox</span>
            </div>
            <?php if (isset($errors['memoire'])): ?>
              <div class="alert alert-danger py-2 mt-2 mb-2 small"><?= e($errors['memoire']) ?></div>
            <?php endif; ?>
            <?php foreach ($memoires as $key => $mem): ?>
              <div class="panier-option-row">
                <div class="form-check mb-0">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    name="memoire[]"
                    id="<?= e($key) ?>"
                    value="<?= e($key) ?>"
                    <?= in_array($key, $selectedMem, true) ? 'checked' : '' ?>
                  >
                  <label class="form-check-label" for="<?= e($key) ?>">
                    <?= e($mem['label']) ?>
                    <small class="text-secondary">(<?= e($mem['categorie']) ?>)</small>
                  </label>
                </div>
                <strong class="text-primary"><?= e(formatPrice($mem['prix'])) ?></strong>
              </div>
            <?php endforeach; ?>
          </div>

          <!-- 3. Peripheriques -->
          <div class="page-section mb-4">
            <div class="panier-section-header">
              <span>Peripheriques <small class="fw-normal text-secondary">(optionnel)</small></span>
            </div>
            <?php foreach ($peripheriques as $key => $peri): ?>
              <div class="panier-option-row">
                <div class="form-check mb-0">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    name="peripherique[]"
                    id="<?= e($key) ?>"
                    value="<?= e($key) ?>"
                    <?= in_array($key, $selectedPeri, true) ? 'checked' : '' ?>
                  >
                  <label class="form-check-label" for="<?= e($key) ?>">
                    <?= e($peri['label']) ?>
                  </label>
                </div>
                <strong class="text-primary"><?= e(formatPrice($peri['prix'])) ?></strong>
              </div>
            <?php endforeach; ?>
          </div>

          <!-- 4. Garantie -->
          <div class="page-section mb-4">
            <div class="panier-section-header">
              <span>Garantie</span>
            </div>
            <select class="form-select mt-2" name="garantie" id="garantie">
              <?php foreach ($garanties as $key => $gar): ?>
                <option value="<?= e($key) ?>" <?= $selectedGar === $key ? 'selected' : '' ?>>
                  <?= e($gar['label']) ?>
                  <?= $gar['prix'] > 0 ? '(+' . e(formatPrice($gar['prix'])) . ')' : '(incluse)' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- 5. Coupon -->
          <div class="page-section mb-4">
            <div class="panier-section-header">
              <span>Coupon de reduction <small class="fw-normal text-secondary">(optionnel)</small></span>
            </div>
            <?php if ($couponMessage === 'valide'): ?>
              <div class="alert alert-success py-2 mt-2 small">✅ Coupon valide : -<?= $couponPct ?>% applique !</div>
            <?php elseif ($couponMessage === 'invalide'): ?>
              <div class="alert alert-warning py-2 mt-2 small">❌ Code coupon invalide ou expire.</div>
            <?php endif; ?>
            <div class="input-group mt-2">
              <input
                class="form-control"
                type="text"
                name="coupon"
                value="<?= e($couponCode) ?>"
                placeholder="Ex: WIN20"
                maxlength="10"
              >
            </div>
            <div class="form-text">
              <a href="<?= e(baseUrl('pages/gagner.php')) ?>">🎰 Gagnez un coupon sur la page Gagner</a>
            </div>
          </div>

        </div>

        <!-- Colonne droite : recap fixe -->
        <div class="col-lg-4">
          <div class="panier-recap-sticky">

            <!-- Recap tableau -->
            <div class="panier-recap-box mb-3">
              <div class="panier-recap-header">
                🛒 Recapitulatif de votre panier
              </div>
              <table class="table table-sm mb-0">
                <thead>
                  <tr>
                    <th>Categorie</th>
                    <th>Produit</th>
                    <th class="text-end">Prix</th>
                  </tr>
                </thead>
                <tbody id="recapBody">
                  <tr>
                    <td colspan="3" class="text-secondary text-center small py-3">
                      Selectionnez vos options pour voir le recapitulatif.
                    </td>
                  </tr>
                </tbody>
              </table>
              <div class="panier-recap-total" id="recapTotal" style="display:none">
                <div class="d-flex justify-content-between mb-1">
                  <span>Total brut</span>
                  <strong id="totalBrut">—</strong>
                </div>
                <div class="d-flex justify-content-between fw-bold text-primary fs-6">
                  <span>Total a payer</span>
                  <span id="totalFinal">—</span>
                </div>
              </div>
            </div>

            <!-- Bouton valider -->
            <button class="btn btn-primary w-100 btn-lg panier-validate-btn" type="submit">
              🗒️ Valider mon panier
            </button>
            <a class="btn btn-outline-secondary w-100 mt-2 btn-sm" href="<?= e(baseUrl('pages/panier.php')) ?>">
              Reinitialiser
            </a>

          </div>
        </div>

      </div>
    </form>
    <?php endif; ?>

  </div>
</section>

<script>
// Mise a jour du recap en temps reel
(function () {
    var processeurs = <?= json_encode(array_map(fn($v) => ['label' => $v['label'], 'prix' => $v['prix']], $processeurs)) ?>;
    var memoires    = <?= json_encode(array_map(fn($v) => ['label' => $v['label'], 'categorie' => $v['categorie'], 'prix' => $v['prix']], $memoires)) ?>;
    var peripheriques = <?= json_encode(array_map(fn($v) => ['label' => $v['label'], 'prix' => $v['prix']], $peripheriques)) ?>;
    var garanties   = <?= json_encode(array_map(fn($v) => ['label' => $v['label'], 'prix' => $v['prix']], $garanties)) ?>;
    var coupons     = <?= json_encode($coupons) ?>;

    function fmt(n) {
        return n.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' \u20ac';
    }

    function update() {
        var lignes = [];
        var total  = 0;

        // Processeur
        var procInputs = document.querySelectorAll('input[name="processeur"]');
        procInputs.forEach(function(el) {
            if (el.checked && processeurs[el.value]) {
                var p = processeurs[el.value];
                lignes.push({cat: 'Processeur', nom: p.label, prix: p.prix});
                total += p.prix;
            }
        });

        // Memoires
        var memInputs = document.querySelectorAll('input[name="memoire[]"]');
        memInputs.forEach(function(el) {
            if (el.checked && memoires[el.value]) {
                var m = memoires[el.value];
                lignes.push({cat: m.categorie, nom: m.label, prix: m.prix});
                total += m.prix;
            }
        });

        // Peripheriques
        var periInputs = document.querySelectorAll('input[name="peripherique[]"]');
        periInputs.forEach(function(el) {
            if (el.checked && peripheriques[el.value]) {
                var pe = peripheriques[el.value];
                lignes.push({cat: 'Peripherique', nom: pe.label, prix: pe.prix});
                total += pe.prix;
            }
        });

        // Garantie
        var garSelect = document.getElementById('garantie');
        if (garSelect && garanties[garSelect.value]) {
            var g = garanties[garSelect.value];
            lignes.push({cat: 'Garantie', nom: g.label, prix: g.prix});
            total += g.prix;
        }

        // Coupon
        var couponInput = document.querySelector('input[name="coupon"]');
        var pct = 0;
        if (couponInput) {
            var code = couponInput.value.trim().toUpperCase();
            if (coupons[code]) { pct = coupons[code]; }
        }
        var remise     = pct > 0 ? Math.round(total * pct) / 100 : 0;
        var totalFinal = Math.round((total - remise) * 100) / 100;

        // Mise a jour du DOM
        var tbody = document.getElementById('recapBody');
        var recapTotal = document.getElementById('recapTotal');

        if (lignes.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" class="text-secondary text-center small py-3">Selectionnez vos options.</td></tr>';
            recapTotal.style.display = 'none';
            return;
        }

        var html = '';
        lignes.forEach(function(l) {
            html += '<tr><td class="text-secondary small">' + l.cat + '</td><td class="small">' + l.nom + '</td><td class="text-end small fw-semibold text-primary">' + fmt(l.prix) + '</td></tr>';
        });
        if (pct > 0) {
            html += '<tr class="text-success"><td colspan="2" class="small">Remise -' + pct + '%</td><td class="text-end small">- ' + fmt(remise) + '</td></tr>';
        }
        tbody.innerHTML = html;

        document.getElementById('totalBrut').textContent  = fmt(total);
        document.getElementById('totalFinal').textContent = fmt(totalFinal);
        recapTotal.style.display = 'block';
    }

    // Ecouter tous les changements
    document.getElementById('panierForm').addEventListener('change', update);
    document.querySelector('input[name="coupon"]').addEventListener('input', update);
    update();
})();
</script>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>