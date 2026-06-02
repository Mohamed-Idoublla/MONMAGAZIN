<?php

function baseUrl(string $path = ''): string
{
    $base = '/MONMAGAZIN';
    return $base . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function getCurrentPage(): string
{
    $script = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');

    if ($script === 'index.php') {
        return 'accueil';
    }

    return pathinfo($script, PATHINFO_FILENAME);
}

function isActivePage(string $page): bool
{
    return getCurrentPage() === $page;
}

function activeClass(string $page): string
{
    return isActivePage($page) ? 'active' : '';
}

function getNavLinks(): array
{
    return [
        'accueil'    => ['label' => 'Accueil',     'url' => baseUrl('index.php')],
        'menu'       => ['label' => 'Menu',         'url' => baseUrl('pages/menu.php')],
        'newsletter' => ['label' => 'Newsletter',   'url' => baseUrl('pages/newsletter.php')],
        'contact'    => ['label' => 'Contact',      'url' => baseUrl('pages/contact.php')],
        'gagner'     => ['label' => 'Gagner',       'url' => baseUrl('pages/gagner.php')],
        'panier'     => ['label' => 'Panier',       'url' => baseUrl('pages/panier.php')],
        'profil'     => ['label' => 'Profil',       'url' => baseUrl('pages/profil.php')],
    ];
}

function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

function getProducts(string $csvFile): array
{
    if (!file_exists($csvFile)) {
        return [];
    }

    $products = [];
    $handle   = fopen($csvFile, 'r');

    if ($handle === false) {
        return [];
    }

    $headers = fgetcsv($handle, 0, ';');

    while (($row = fgetcsv($handle, 0, ';')) !== false) {
        if ($headers === false || count($row) !== count($headers)) {
            continue;
        }
        $products[] = array_combine($headers, $row);
    }

    fclose($handle);

    return $products;
}

function getProductByReference(array $products, string $reference): ?array
{
    foreach ($products as $product) {
        if (($product['reference'] ?? '') === $reference) {
            return $product;
        }
    }

    return null;
}

function formatPrice(float $price): string
{
    return number_format($price, 2, ',', ' ') . ' €';
}