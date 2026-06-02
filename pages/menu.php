<?php
$pageTitle = 'Menu';

require_once dirname(__FILE__) . '/../includes/functions.php';

$productsFile = dirname(__FILE__) . '/../data/produits.csv';
$products     = getProducts($productsFile);

// Icone emoji selon la categorie
function getCategoryIcon(string $categorie): string
{
    $map = [
        'Ordinateurs'   => '💻',
        'Photographie'  => '🎬',
        'Moniteurs'     => '🖥️',
        'Peripheriques' => '🖱️',
        'Audio'         => '🎧',
    ];
    return $map[$categorie] ?? '📦';
}

// Couleur du badge stock
function getStockBadge(int $stock): string
{
    if ($stock === 0) {
        return '<span class="badge text-bg-danger">Rupture de stock</span>';
    } elseif ($stock <= 3) {
        return '<span class="badge badge-limited">Stock limité (' . $stock . ' restant' . ($stock > 1 ? 's' : '') . ')</span>';
    } else {
        return '<span class="badge text-bg-success">En stock (' . $stock . ' disponible' . ($stock > 1 ? 's' : '') . ')</span>';
    }
}

require_once dirname(__FILE__) . '/../includes/header.php';
?>

<section class="py-5">
  <div class="container">
    <div class="page-section">
      <h1 class="h3 mb-1">
        🖥️ Nos Produits
      </h1>
      <p class="text-secondary mb-4">
        Cliquez sur un produit pour voir ses details, son prix et sa disponibilite.
      </p>

      <?php if (empty($products)): ?>
        <div class="alert alert-warning mb-0">
          Aucun produit disponible pour le moment.
        </div>
      <?php else: ?>
        <div class="row g-4">
          <?php foreach ($products as $product): ?>
            <?php
            $stock    = (int) ($product['stock'] ?? 0);
            $price    = (float) ($product['prix'] ?? 0);
            $icon     = getCategoryIcon($product['categorie'] ?? '');
            ?>
            <div class="col-sm-6 col-lg-3">
              <article class="product-card h-100 text-center">
                <div class="product-icon mx-auto mb-3">
                  <?= $icon ?>
                </div>
                <h2 class="h6 mb-1"><?= e($product['nom'] ?? '') ?></h2>
                <p class="small text-secondary mb-2"><?= e($product['categorie'] ?? '') ?></p>
                <p class="fw-bold text-primary mb-2"><?= e(formatPrice($price)) ?></p>
                <?= getStockBadge($stock) ?>
                <div class="mt-3">
                  <a class="product-link" href="<?= e(baseUrl('pages/produit.php?ref=' . urlencode($product['reference'] ?? ''))) ?>">
                    Voir les details &rarr;
                  </a>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once dirname(__FILE__) . '/../includes/footer.php'; ?>