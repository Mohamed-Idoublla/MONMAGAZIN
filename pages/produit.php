<?php
$pageTitle = 'Produit';

require_once dirname(__FILE__) . '/../includes/functions.php';

$productsFile = dirname(__FILE__) . '/../data/produits.csv';
$products     = getProducts($productsFile);
$reference    = trim($_GET['ref'] ?? '');
$product      = getProductByReference($products, $reference);

if ($product !== null) {
    $pageTitle = $product['nom'];
}

$quantity       = 1;
$estimatedTotal = null;
$errors         = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $product !== null) {
    $stock         = (int) $product['stock'];
    $maxQty        = max(1, min($stock, 8)); // max = stock reel, plafonne a 8
    $quantityValue = trim($_POST['quantite'] ?? '1');

    if (!filter_var($quantityValue, FILTER_VALIDATE_INT)) {
        $errors[] = 'La quantite doit etre un nombre entier.';
    } elseif ((int) $quantityValue < 1) {
        $errors[] = 'La quantite minimale est 1.';
    } elseif ((int) $quantityValue > $maxQty) {
        $errors[] = 'La quantite maximale est ' . $maxQty . '.';
    } else {
        $quantity       = (int) $quantityValue;
        $estimatedTotal = $quantity * (float) $product['prix'];
    }
}

// Icone SVG selon categorie
function getProductSvg(string $categorie, string $image): string
{
    $map = [
        'Ordinateurs'   => '<svg viewBox="0 0 120 100" xmlns="http://www.w3.org/2000/svg">
          <rect x="10" y="10" width="100" height="65" rx="6" fill="#dbeafe" stroke="#93c5fd" stroke-width="2"/>
          <rect x="18" y="18" width="84" height="50" rx="3" fill="#1d4ed8"/>
          <text x="60" y="50" text-anchor="middle" fill="#f8fafc" font-size="22" font-family="monospace">&lt;/&gt;</text>
          <rect x="40" y="76" width="40" height="6" rx="3" fill="#93c5fd"/>
          <rect x="20" y="82" width="80" height="5" rx="2.5" fill="#bfdbfe"/>
        </svg>',
        'Photographie'  => '<svg viewBox="0 0 120 100" xmlns="http://www.w3.org/2000/svg">
          <rect x="8" y="22" width="104" height="68" rx="8" fill="#fef9c3" stroke="#fde68a" stroke-width="2"/>
          <circle cx="60" cy="56" r="22" fill="#fde68a" stroke="#f59e0b" stroke-width="2"/>
          <circle cx="60" cy="56" r="13" fill="#f59e0b"/>
          <circle cx="60" cy="56" r="6" fill="#92400e"/>
          <rect x="40" y="14" width="40" height="14" rx="4" fill="#fde68a" stroke="#f59e0b" stroke-width="1.5"/>
          <circle cx="95" cy="32" r="5" fill="#fde68a" stroke="#f59e0b" stroke-width="1.5"/>
        </svg>',
        'Moniteurs'     => '<svg viewBox="0 0 120 100" xmlns="http://www.w3.org/2000/svg">
          <rect x="8" y="8" width="104" height="68" rx="6" fill="#e0f2fe" stroke="#7dd3fc" stroke-width="2"/>
          <rect x="16" y="16" width="88" height="52" rx="3" fill="#0369a1"/>
          <rect x="24" y="22" width="72" height="40" rx="2" fill="#0ea5e9" opacity="0.3"/>
          <line x1="24" y1="38" x2="96" y2="38" stroke="#7dd3fc" stroke-width="1" opacity="0.5"/>
          <line x1="60" y1="22" x2="60" y2="62" stroke="#7dd3fc" stroke-width="1" opacity="0.5"/>
          <rect x="48" y="77" width="24" height="8" rx="2" fill="#7dd3fc"/>
          <rect x="30" y="85" width="60" height="5" rx="2.5" fill="#bae6fd"/>
        </svg>',
        'Peripheriques' => '<svg viewBox="0 0 120 100" xmlns="http://www.w3.org/2000/svg">
          <ellipse cx="60" cy="58" rx="38" ry="28" fill="#f3e8ff" stroke="#c4b5fd" stroke-width="2"/>
          <ellipse cx="60" cy="45" rx="16" ry="22" fill="#ddd6fe" stroke="#a78bfa" stroke-width="1.5"/>
          <line x1="60" y1="45" x2="60" y2="67" stroke="#7c3aed" stroke-width="2"/>
          <circle cx="60" cy="38" r="4" fill="#7c3aed"/>
        </svg>',
        'Audio'         => '<svg viewBox="0 0 120 100" xmlns="http://www.w3.org/2000/svg">
          <path d="M60 15 C35 15 18 35 18 58 C18 72 26 80 36 80 L36 55 C26 55 24 45 24 40" fill="none" stroke="#f9a8d4" stroke-width="3"/>
          <path d="M60 15 C85 15 102 35 102 58 C102 72 94 80 84 80 L84 55 C94 55 96 45 96 40" fill="none" stroke="#f9a8d4" stroke-width="3"/>
          <rect x="26" y="52" width="18" height="30" rx="9" fill="#ec4899"/>
          <rect x="76" y="52" width="18" height="30" rx="9" fill="#ec4899"/>
          <circle cx="35" cy="67" r="6" fill="#fce7f3"/>
          <circle cx="85" cy="67" r="6" fill="#fce7f3"/>
        </svg>',
    ];

    return $map[$categorie] ?? '<svg viewBox="0 0 120 100" xmlns="http://www.w3.org/2000/svg">
      <rect x="20" y="20" width="80" height="60" rx="8" fill="#e5e7eb" stroke="#d1d5db" stroke-width="2"/>
      <text x="60" y="58" text-anchor="middle" fill="#6b7280" font-size="28">📦</text>
    </svg>';
}

require_once dirname(__FILE__) . '/../includes/header.php';
?>

<section class="py-4">
  <div class="container">

    <!-- Fil d'ariane -->
    <nav aria-label="fil d'ariane" class="mb-4 produit-breadcrumb">
      <a href="<?= e(baseUrl('index.php')) ?>">Accueil</a>
      <span class="breadcrumb-sep">/</span>
      <a href="<?= e(baseUrl('pages/menu.php')) ?>">Produits</a>
      <?php if ($product !== null): ?>
        <span class="breadcrumb-sep">/</span>
        <span class="text-dark fw-semibold"><?= e($product['nom']) ?></span>
      <?php endif; ?>
    </nav>

    <?php if ($product === null): ?>

      <div class="alert alert-warning">
        <h1 class="h4">Produit introuvable</h1>
        <p class="mb-0">La reference demandee n'existe pas dans le catalogue.</p>
      </div>
      <a class="btn btn-primary mt-2" href="<?= e(baseUrl('pages/menu.php')) ?>">Retour au catalogue</a>

    <?php else: ?>

      <?php
      $stock  = (int)   $product['stock'];
      $price  = (float) $product['prix'];
      $maxQty = max(1, min($stock, 8));
      ?>

      <div class="row g-4">

        <!-- Colonne gauche : image -->
        <div class="col-lg-4">
          <div class="page-section text-center">

            <!-- SVG illustration -->
            <div class="produit-image-box mx-auto mb-3">
              <?= getProductSvg($product['categorie'], $product['image'] ?? '') ?>
            </div>

            <!-- Badge categorie -->
            <span class="badge text-bg-secondary px-3 py-2">
              <?= e($product['categorie']) ?>
            </span>

            <div class="mt-3">
              <a class="btn btn-outline-secondary btn-sm w-100" href="<?= e(baseUrl('pages/menu.php')) ?>">
                &larr; Retour au catalogue
              </a>
            </div>
          </div>
        </div>

        <!-- Colonne droite : details -->
        <div class="col-lg-8">
          <div class="page-section">

            <!-- Titre + reference -->
            <div class="d-flex align-items-start gap-3 mb-1 flex-wrap">
              <h1 class="h3 mb-0"><?= e($product['nom']) ?></h1>
              <span class="produit-ref-badge">
                Reference : <code><?= e($product['reference']) ?></code>
              </span>
            </div>

            <!-- Description -->
            <p class="text-secondary mt-2 mb-4"><?= e($product['description']) ?></p>

            <!-- Prix + Stock -->
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <div class="info-box text-center">
                  <p class="small text-secondary mb-1">🔥 Prix unitaire</p>
                  <p class="produit-price mb-0"><?= e(formatPrice($price)) ?></p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-box text-center">
                  <p class="small text-secondary mb-1">🟢 Disponibilite</p>
                  <?php if ($stock > 0): ?>
                    <p class="h4 text-success mb-1 fw-bold"><?= e((string) $stock) ?> unites</p>
                    <span class="badge text-bg-success">
                      En stock (<?= e((string) $stock) ?> disponible<?= $stock > 1 ? 's' : '' ?>)
                    </span>
                  <?php else: ?>
                    <p class="h4 text-danger mb-1 fw-bold">0 unite</p>
                    <span class="badge text-bg-danger">Indisponible</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Zone commander -->
            <div class="order-box">
              <h2 class="h5 mb-3">🛒 Commander ce produit</h2>

              <?php if (!empty($errors)): ?>
                <div class="alert alert-danger py-2 mb-3">
                  <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                      <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>

              <form method="post" action="" id="orderForm">
                <div class="row g-3 align-items-end">

                  <div class="col-sm-4">
                    <label class="form-label fw-semibold" for="quantite">Quantite</label>
                    <input
                      class="form-control"
                      id="quantite"
                      name="quantite"
                      type="number"
                      min="1"
                      max="<?= e((string) $maxQty) ?>"
                      value="<?= e((string) $quantity) ?>"
                      <?= $stock <= 0 ? 'disabled' : '' ?>
                    >
                    <div class="form-text">Max : <?= e((string) $maxQty) ?></div>
                  </div>

                  <div class="col-sm-4">
                    <label class="form-label fw-semibold" for="totalEstime">Total estime</label>
                    <input
                      class="form-control fw-bold"
                      id="totalEstime"
                      type="text"
                      value="<?= e(formatPrice($estimatedTotal ?? $price)) ?>"
                      disabled
                    >
                  </div>

                  <div class="col-sm-4">
                    <button
                      class="btn btn-success w-100"
                      type="submit"
                      <?= $stock <= 0 ? 'disabled' : '' ?>
                    >
                      🛒 Ajouter au panier
                    </button>
                  </div>

                </div>
              </form>
            </div>

            <!-- Boutons bas -->
            <div class="mt-4 d-flex flex-wrap gap-2">
              <a class="btn btn-outline-primary btn-sm" href="<?= e(baseUrl('pages/menu.php')) ?>">
                🛒 Retour au catalogue
              </a>
              <a class="btn btn-outline-success btn-sm" href="<?= e(baseUrl('pages/panier.php')) ?>">
                🛒 Voir le panier
              </a>
              <a class="btn btn-outline-warning btn-sm" href="<?= e(baseUrl('pages/gagner.php')) ?>">
                🎫 Gagner un coupon
              </a>
            </div>

          </div>
        </div>

      </div>

    <?php endif; ?>

  </div>
</section>

<script>
// Mise a jour du total estime en temps reel
(function () {
    var price    = <?= json_encode($product !== null ? (float)$product['prix'] : 0) ?>;
    var qtyInput = document.getElementById('quantite');
    var totInput = document.getElementById('totalEstime');

    if (!qtyInput || !totInput || price === 0) { return; }

    function fmt(n) {
        return n.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '\u00a0') + '\u00a0\u20ac';
    }

    qtyInput.addEventListener('input', function () {
        var qty = parseInt(this.value, 10);
        if (!isNaN(qty) && qty > 0) {
            totInput.value = fmt(qty * price);
        }
    });
})();
</script>

<?php require_once dirname(__FILE__) . '/../includes/footer.php'; ?>