<?php
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/saas.php';
require_once __DIR__ . '/function/seo.php';
gp_start_session();
require_once __DIR__ . '/function/connection_BD/index.php';

// 1. Resolve tenant strictly by slug; empty tenant redirects to B2C directory hub
$tenantSlug = isset($_GET['tenant']) ? trim((string)$_GET['tenant']) : '';
if ($tenantSlug === '') {
    header('Location: /location-voiture/', true, 301);
    exit;
}

$stT = $conn->prepare('SELECT id, slug, name, city FROM saas_tenants WHERE slug = ? LIMIT 1');
$stT->execute([$tenantSlug]);
$tenantRow = $stT->fetch(PDO::FETCH_ASSOC);
if (!$tenantRow) {
    gp_seo_not_found('Agence introuvable : ' . $tenantSlug, 404);
}
$activeTenantId = (int)$tenantRow['id'];
$tenantSlug     = (string)$tenantRow['slug'];

// 2. Enforce active subscription & Storefront Plan Entitlement
$tAccess = gp_check_tenant_access($conn, $activeTenantId);
if (!$tAccess['allowed'] || !gp_plan_allows($conn, $activeTenantId, 'storefront')) {
    gp_seo_not_found('Cette vitrine agence est temporairement indisponible', 410);
}

$siteCfg = gp_get_site_settings($conn, $activeTenantId);

$stComp = $conn->prepare('SELECT *, SUBSTR(devis, 1, 3) AS devis_code FROM compte WHERE tenant_id = ? ORDER BY id DESC LIMIT 1');
$stComp->execute([$activeTenantId]);
$compRow = $stComp->fetch(PDO::FETCH_ASSOC) ?: [];

$companyName = !empty($compRow['nom_ste']) ? $compRow['nom_ste'] : ($tAccess['tenant']['name'] ?? 'SA Rent Car');
$currency    = !empty($compRow['devis_code']) ? $compRow['devis_code'] : 'MAD';
$image       = $compRow['image'] ?? '';
$ville       = trim((string)($compRow['ville'] ?? ($tenantRow['city'] ?? '')));
$tel_compte  = $compRow['tel'] ?? '';
$logoFile    = (!empty($image) && file_exists(__DIR__ . '/image/logo/' . $image))
    ? 'image/logo/' . $image
    : 'img/geoparc-logo.svg';

$accentColor  = $siteCfg['accent_color'] ?: '#1d4ed8';
$defaultTheme = ($siteCfg['default_theme'] ?? 'light') === 'dark' ? 'dark' : 'light';
$showPrices   = !empty($siteCfg['show_prices']);
$showAgencies = !empty($siteCfg['show_agencies']);
$allowBooking = !empty($siteCfg['allow_booking']);
$whatsappNum  = preg_replace('/[^0-9]/', '', (string)$siteCfg['whatsapp']);

// 3. Active storefront sub-page
$allowedPages = ['accueil', 'flotte', 'agences', 'reserver'];
$page = isset($_GET['page']) ? strtolower(trim((string)$_GET['page'])) : 'accueil';
if (!in_array($page, $allowedPages, true)) {
    $page = 'accueil';
}
if ($page === 'agences' && !$showAgencies) {
    $page = 'accueil';
}
if ($page === 'reserver' && !$allowBooking) {
    $page = 'flotte';
}

// Clean URL builder for internal storefront links
$storefrontUrl = static function (string $subPage = 'accueil', array $query = []) use ($tenantSlug): string {
    $base = '/agences/' . rawurlencode($tenantSlug) . '/';
    if ($subPage !== '' && $subPage !== 'accueil') {
        $base .= rawurlencode($subPage) . '/';
    }
    if (!empty($query)) {
        $base .= '?' . http_build_query($query);
    }
    return $base;
};

$canonicalPath = $storefrontUrl($page);

// 4. 301-redirect legacy site.php?tenant=... requests to clean URLs (preserve filter params if any)
$hasFilterParams = isset($_GET['from']) || isset($_GET['to']) || isset($_GET['cat'])
    || isset($_GET['agence']) || isset($_GET['car']) || isset($_GET['vehicule']) || isset($_GET['mode']);

if (empty($_GET['clean'])) {
    $keepParams = array_intersect_key($_GET, array_flip(['from', 'to', 'cat', 'agence', 'car', 'vehicule', 'mode']));
    header('Location: ' . $storefrontUrl($page, $keepParams), true, 301);
    exit;
}

// Enforce trailing slash on clean storefront URLs
gp_seo_enforce_path($canonicalPath);

// Availability date & category filters
$dateFrom  = isset($_GET['from']) ? trim((string)$_GET['from']) : '';
$dateTo    = isset($_GET['to'])   ? trim((string)$_GET['to'])   : '';
$catFilter = isset($_GET['cat'])  ? (int)$_GET['cat']           : 0;

$stCat = $conn->prepare('SELECT id, categorie FROM categorie WHERE tenant_id = ? ORDER BY categorie ASC');
$stCat->execute([$activeTenantId]);
$categories = $stCat->fetchAll(PDO::FETCH_ASSOC);

$stAg = $conn->prepare('SELECT id, ville, adresse, tel, email FROM agence WHERE tenant_id = ? ORDER BY id ASC');
$stAg->execute([$activeTenantId]);
$agencies = $stAg->fetchAll(PDO::FETCH_ASSOC);

$params = [':tid' => $activeTenantId];
$where  = ["v.tenant_id = :tid", "LOWER(COALESCE(v.etat_car, 'park')) = 'park'"];
if ($dateFrom !== '' && $dateTo !== '' && $dateTo >= $dateFrom) {
    $where[] = 'v.id NOT IN (SELECT id_vehicule FROM contrat WHERE tenant_id = :tid2 AND date_livraison <= :dt_to AND date_reception >= :dt_from)';
    $where[] = "v.id NOT IN (SELECT id_vehicule FROM reservation WHERE tenant_id = :tid3 AND COALESCE(num_contrat, '') != 'close' AND date_livraison <= :dt_to2 AND date_reception >= :dt_from2)";
    $params[':tid2']     = $activeTenantId;
    $params[':dt_to']    = $dateTo;
    $params[':dt_from']  = $dateFrom;
    $params[':tid3']     = $activeTenantId;
    $params[':dt_to2']   = $dateTo;
    $params[':dt_from2'] = $dateFrom;
}

$sqlCars = "
    SELECT v.id, v.matricule, v.marque, v.modele, v.Carburant, v.nbr_porte_vehicule,
           v.prix_jour, v.couleur, v.image, v.id_categorie, v.id_agence,
           g.categorie AS cat_name, an.ville AS agence_ville
    FROM vehicule v
    LEFT JOIN categorie g ON g.id = v.id_categorie
    LEFT JOIN agence an ON an.id = v.id_agence
    WHERE " . implode(' AND ', $where) . "
    ORDER BY (COALESCE(v.prix_jour, 0) <= 0) ASC, v.prix_jour ASC, v.id DESC
";
$stCars = $conn->prepare($sqlCars);
$stCars->execute($params);
$vehicles = $stCars->fetchAll(PDO::FETCH_ASSOC);

$totalFleet = (int)$conn->query("SELECT COUNT(*) FROM vehicule WHERE tenant_id = {$activeTenantId}")->fetchColumn();
$selfUrl    = 'site.php?tenant=' . urlencode($tenantSlug); // kept for legacy fallback
$csrfToken  = gp_csrf_token();

// 5. Build rich per-tenant, per-city SEO metadata & JSON-LD
$cityList = array_values(array_unique(array_filter(array_merge(
    [$ville],
    array_map(static fn($a) => trim((string)($a['ville'] ?? '')), $agencies)
))));
$mainCity     = $cityList[0] ?? 'Maroc';
$mainCitySlug = gp_seo_slug($mainCity);
$citiesText   = $cityList ? implode(', ', array_slice($cityList, 0, 3)) : 'Maroc';

$prices = array_values(array_filter(array_map(static fn($v) => (float)($v['prix_jour'] ?? 0), $vehicles), static fn($p) => $p > 0));
$minPrice = $prices ? min($prices) : 0;
$maxPrice = $prices ? max($prices) : 0;
$priceHint = ($showPrices && $minPrice > 0) ? (' dès ' . number_format($minPrice, 0, ',', ' ') . ' ' . $currency . '/jour') : '';

$titleMap = [
    'accueil'  => "Location de voiture {$mainCity} — {$companyName}",
    'flotte'   => "Voitures à louer à {$mainCity} ({$totalFleet}) — {$companyName}",
    'agences'  => "Agences de location à {$citiesText} — {$companyName}",
    'reserver' => "Réserver une voiture à {$mainCity} — {$companyName}",
];
$descMap = [
    'accueil'  => "Louez votre voiture à {$citiesText} avec {$companyName}{$priceHint}. {$totalFleet} véhicules récents et assurés, réservation en ligne instantanée et devis garanti.",
    'flotte'   => "Découvrez les {$totalFleet} véhicules disponibles chez {$companyName} à {$citiesText}{$priceHint}. Comparez les modèles et réservez en ligne en 2 minutes.",
    'agences'  => "Retrouvez les agences et points de retrait {$companyName} à {$citiesText}. Adresses, horaires, téléphone et livraison rapide.",
    'reserver' => "Réservez votre véhicule en ligne chez {$companyName} à {$mainCity}{$priceHint}. Confirmation rapide et annulation flexible.",
];

// Breadcrumb JSON-LD
$bcItems = [
    ['name' => 'Location de voiture', 'path' => '/location-voiture/'],
];
if ($mainCitySlug !== '' && $mainCitySlug !== 'maroc') {
    $bcItems[] = ['name' => "Location voiture {$mainCity}", 'path' => "/location-voiture/{$mainCitySlug}/"];
}
$bcItems[] = ['name' => $companyName, 'path' => $storefrontUrl('accueil')];
if ($page !== 'accueil') {
    $subLabels = ['flotte' => 'Nos véhicules', 'agences' => 'Agences', 'reserver' => 'Réserver'];
    $bcItems[] = ['name' => $subLabels[$page] ?? ucfirst($page), 'path' => $canonicalPath];
}

// AutoRental JSON-LD (+ Car offers on accueil / flotte)
$autoRental = [
    '@type' => 'AutoRental',
    '@id'   => gp_abs_url($storefrontUrl('accueil')) . '#autorental',
    'name'  => $companyName,
    'url'   => gp_abs_url($storefrontUrl('accueil')),
    'image' => gp_abs_url('/' . ltrim($logoFile, '/')),
    'logo'  => gp_abs_url('/' . ltrim($logoFile, '/')),
    'description' => $descMap['accueil'],
    'areaServed'  => $cityList ?: ['Maroc'],
];
if ($tel_compte !== '') {
    $autoRental['telephone'] = $tel_compte;
}
if (!empty($compRow['adresse']) || $mainCity !== '') {
    $autoRental['address'] = [
        '@type' => 'PostalAddress',
        'streetAddress' => (string)($compRow['adresse'] ?? ''),
        'addressLocality' => $mainCity,
        'addressCountry' => 'MA',
    ];
}
if ($showPrices && $minPrice > 0) {
    $autoRental['priceRange'] = number_format($minPrice, 0, '.', '') . '-' . number_format($maxPrice, 0, '.', '') . ' ' . $currency;
}
if ($showPrices && !empty($vehicles) && in_array($page, ['accueil', 'flotte'], true)) {
    $carOffers = [];
    foreach (array_slice($vehicles, 0, 12) as $v) {
        $vPrice = (float)($v['prix_jour'] ?? 0);
        if ($vPrice <= 0) {
            continue;
        }
        $vName = trim((string)($v['marque'] ?? '') . ' ' . (string)($v['modele'] ?? ''));
        $vImg  = (!empty($v['image']) && file_exists(__DIR__ . '/image/car/' . $v['image']))
            ? gp_abs_url('/image/car/' . $v['image'])
            : gp_abs_url('/img/hero-car-topdown.png');
        $carOffers[] = [
            '@type' => 'Offer',
            'price' => number_format($vPrice, 2, '.', ''),
            'priceCurrency' => $currency,
            'availability' => 'https://schema.org/InStock',
            'url' => gp_abs_url($storefrontUrl('reserver', ['car' => (int)$v['id']])),
            'itemOffered' => [
                '@type' => 'Car',
                'name' => $vName !== '' ? $vName : 'Véhicule de location',
                'brand' => ['@type' => 'Brand', 'name' => (string)($v['marque'] ?? '')],
                'fuelType' => (string)($v['Carburant'] ?? ''),
                'image' => $vImg,
            ],
        ];
    }
    if ($carOffers) {
        $autoRental['makesOffer'] = $carOffers;
    }
}

$seoMeta = [
    'title'       => $titleMap[$page] ?? $titleMap['accueil'],
    'description' => $descMap[$page] ?? $descMap['accueil'],
    'path'        => $canonicalPath,
    'lang'        => 'fr',
    'site_name'   => $companyName,
    'og_image'    => '/' . ltrim($logoFile, '/'),
    // Filtered / date-query views get noindex, follow to preserve crawl budget
    'robots'      => $hasFilterParams ? 'noindex, follow' : 'index, follow, max-image-preview:large',
    'jsonld'      => [$autoRental, gp_schema_breadcrumb($bcItems)],
];

include __DIR__ . '/storefront/layout_top.php';
include __DIR__ . '/storefront/page_' . $page . '.php';
include __DIR__ . '/storefront/layout_bottom.php';
