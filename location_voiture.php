<?php
/**
 * SA Rent Car — B2C Car Rental Directory, City & Category Landing Pages
 * ------------------------------------------------------------------
 * Routes (via .htaccess):
 *   /location-voiture/                    -> Hub listing all cities, categories & partner agencies
 *   /location-voiture/{city}/             -> City-specific landing page (agences + véhicules)
 *   /location-voiture/categorie/{slug}/   -> Vehicle category landing page (SUV, Citadine, Luxe, 4x4, Pick-Up...)
 */
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/saas.php';
require_once __DIR__ . '/function/seo.php';
require_once __DIR__ . '/function/media.php';
require_once __DIR__ . '/function/public_nav.php';
gp_start_session();
require_once __DIR__ . '/function/connection_BD/index.php';

$db = function_exists('gp_db_read') ? gp_db_read() : $conn;
gp_ensure_link_page_entitlement_schema($conn);

$cityParam = isset($_GET['city']) ? strtolower(trim((string)$_GET['city'])) : '';
$catParam  = isset($_GET['category']) ? strtolower(trim((string)$_GET['category'])) : '';

if ($catParam !== '') {
    $canonicalPath = '/location-voiture/categorie/' . $catParam . '/';
} elseif ($cityParam !== '') {
    $canonicalPath = '/location-voiture/' . $cityParam . '/';
} else {
    $canonicalPath = '/location-voiture/';
}
gp_seo_enforce_path($canonicalPath);

$ignoreCities = ['nouméa', 'noumea', 'bureau', 'agence', 'n/a', '-'];

// 1. Load all active storefront-enabled tenants
$stTenants = $db->query("
    SELECT t.id, t.slug, t.name, t.city AS tenant_city,
           c.nom_ste, c.ville AS compte_ville, c.image AS logo, c.tel,
           SUBSTR(COALESCE(c.devis, 'MAD'), 1, 3) AS currency,
           COALESCE(ss.show_prices, 1) AS show_prices,
           (SELECT COUNT(*) FROM vehicule v WHERE v.tenant_id = t.id AND LOWER(COALESCE(v.etat_car,'park')) = 'park') AS fleet_count,
           (SELECT MIN(v.prix_jour) FROM vehicule v WHERE v.tenant_id = t.id AND LOWER(COALESCE(v.etat_car,'park')) = 'park' AND v.prix_jour > 0) AS min_price
    FROM saas_tenants t
    LEFT JOIN saas_plans p ON p.id = t.plan_id
    LEFT JOIN saas_site_settings ss ON ss.tenant_id = t.id
    LEFT JOIN (
        SELECT tenant_id, MAX(id) AS max_id FROM compte GROUP BY tenant_id
    ) cm ON cm.tenant_id = t.id
    LEFT JOIN compte c ON c.id = cm.max_id
    WHERE t.status IN ('active', 'trial')
      AND (t.subscription_end IS NULL OR t.subscription_end >= CURDATE())
      AND COALESCE(t.override_storefront, p.can_storefront, 1) = 1
      AND t.slug != ''
    ORDER BY fleet_count DESC, t.id ASC
");
$allTenants = $stTenants ? $stTenants->fetchAll(PDO::FETCH_ASSOC) : [];

$stAg = $db->query("SELECT tenant_id, ville, adresse, tel FROM agence WHERE ville IS NOT NULL AND TRIM(ville) != ''");
$agByTenant = [];
if ($stAg) {
    foreach ($stAg->fetchAll(PDO::FETCH_ASSOC) as $ag) {
        $agByTenant[(int)$ag['tenant_id']][] = $ag;
    }
}

// Build city index
$cities = [];
$tenantById = [];
foreach ($allTenants as &$t) {
    $tid = (int)$t['id'];
    $t['display_name'] = !empty($t['nom_ste']) ? $t['nom_ste'] : $t['name'];
    $t['logo_path'] = (!empty($t['logo']) && file_exists(__DIR__ . '/image/logo/' . $t['logo']))
        ? '/image/logo/' . $t['logo']
        : '/img/geoparc-logo.svg';

    $tCities = [];
    foreach (($agByTenant[$tid] ?? []) as $ag) {
        $v = trim((string)$ag['ville']);
        if ($v !== '' && !in_array(strtolower($v), $ignoreCities, true)) {
            $tCities[gp_seo_slug($v)] = $v;
        }
    }
    foreach ([$t['compte_ville'] ?? '', $t['tenant_city'] ?? ''] as $fallbackCity) {
        $v = trim((string)$fallbackCity);
        if ($v !== '' && !in_array(strtolower($v), $ignoreCities, true)) {
            $slug = gp_seo_slug($v);
            if (!isset($tCities[$slug])) {
                $tCities[$slug] = $v;
            }
        }
    }
    $t['cities'] = $tCities;
    $tenantById[$tid] = $t;

    foreach ($tCities as $cSlug => $cName) {
        if ($cSlug === '') continue;
        if (!isset($cities[$cSlug])) {
            $cities[$cSlug] = ['slug' => $cSlug, 'name' => $cName, 'tenants' => [], 'fleet' => 0, 'min_price' => 0];
        }
        $cities[$cSlug]['tenants'][] = $t;
        $cities[$cSlug]['fleet'] += (int)$t['fleet_count'];
        $mp = (float)($t['min_price'] ?? 0);
        if ($mp > 0 && ($cities[$cSlug]['min_price'] <= 0 || $mp < $cities[$cSlug]['min_price'])) {
            $cities[$cSlug]['min_price'] = $mp;
        }
    }
}
unset($t);
uasort($cities, static fn($a, $b) => $b['fleet'] <=> $a['fleet'] ?: strcmp($a['name'], $b['name']));

// 2. Build vehicle category index across all active storefront tenants
$categoriesIndex = [];
if (!empty($tenantById)) {
    $tIn = implode(',', array_keys($tenantById));
    $stCatStats = $db->query("
        SELECT g.categorie, COUNT(v.id) AS cnt, MIN(NULLIF(v.prix_jour, 0)) AS min_p
        FROM categorie g
        INNER JOIN vehicule v ON v.id_categorie = g.id AND v.tenant_id = g.tenant_id
        WHERE g.tenant_id IN ({$tIn})
          AND LOWER(COALESCE(v.etat_car, 'park')) = 'park'
          AND g.categorie IS NOT NULL AND TRIM(g.categorie) != ''
        GROUP BY g.categorie
        ORDER BY cnt DESC, g.categorie ASC
    ");
    if ($stCatStats) {
        foreach ($stCatStats->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $cName = trim((string)$row['categorie']);
            $cSlug = gp_seo_slug($cName);
            if ($cSlug === '') continue;
            if (!isset($categoriesIndex[$cSlug])) {
                $categoriesIndex[$cSlug] = ['slug' => $cSlug, 'name' => $cName, 'count' => 0, 'min_price' => 0];
            }
            $categoriesIndex[$cSlug]['count'] += (int)$row['cnt'];
            $mp = (float)($row['min_p'] ?? 0);
            if ($mp > 0 && ($categoriesIndex[$cSlug]['min_price'] <= 0 || $mp < $categoriesIndex[$cSlug]['min_price'])) {
                $categoriesIndex[$cSlug]['min_price'] = $mp;
            }
        }
    }
}

// 3. Validate requested city or category
$activeCity = null;
$activeCat  = null;
$displayTenants = $allTenants;

if ($catParam !== '') {
    if (!isset($categoriesIndex[$catParam])) {
        gp_seo_not_found('Catégorie de véhicule introuvable', 404);
    }
    $activeCat = $categoriesIndex[$catParam];
} elseif ($cityParam !== '') {
    if (!isset($cities[$cityParam])) {
        gp_seo_not_found('Aucune agence trouvée pour cette ville', 404);
    }
    $activeCity = $cities[$cityParam];
    $displayTenants = $activeCity['tenants'];
}

// 4. Fetch available vehicles (filtered by city tenants or by category)
$sampleCars = [];
if (!empty($displayTenants)) {
    $tIds = array_map(static fn($x) => (int)$x['id'], $displayTenants);
    $in   = implode(',', $tIds);
    $stCars = $db->query("
        SELECT v.id, v.tenant_id, v.marque, v.modele, v.Carburant, v.nbr_porte_vehicule, v.prix_jour, v.image,
               g.categorie AS cat_name
        FROM vehicule v
        LEFT JOIN categorie g ON g.id = v.id_categorie
        WHERE v.tenant_id IN ({$in})
          AND LOWER(COALESCE(v.etat_car, 'park')) = 'park'
        ORDER BY (COALESCE(v.prix_jour, 0) <= 0) ASC, v.prix_jour ASC, v.id DESC
        LIMIT 60
    ");
    if ($stCars) {
        $matchingTenantIds = [];
        foreach ($stCars->fetchAll(PDO::FETCH_ASSOC) as $car) {
            if ($activeCat && gp_seo_slug((string)($car['cat_name'] ?? '')) !== $activeCat['slug']) {
                continue;
            }
            $tid = (int)$car['tenant_id'];
            $tRef = $tenantById[$tid] ?? null;
            if (!$tRef) continue;
            $car['tenant_slug'] = $tRef['slug'];
            $car['tenant_name'] = $tRef['display_name'];
            $car['currency']    = $tRef['currency'] ?: 'MAD';
            $car['img_url']     = gp_vehicle_photo_url((int)$car['id'], (string)($car['image'] ?? ''));
            $sampleCars[] = $car;
            $matchingTenantIds[$tid] = true;
            if (count($sampleCars) >= 18) break;
        }
        if ($activeCat && !empty($matchingTenantIds)) {
            $displayTenants = array_values(array_filter($displayTenants, static fn($x) => isset($matchingTenantIds[(int)$x['id']])));
        }
    }
}

// 5. Build SEO Metadata + JSON-LD
if ($activeCat) {
    $catName = $activeCat['name'];
    $cnt     = (int)$activeCat['count'];
    $minP    = $activeCat['min_price'] > 0 ? (' dès ' . number_format($activeCat['min_price'], 0, ',', ' ') . ' MAD/j') : '';
    $title   = "Location {$catName} au Maroc{$minP} — Agences Locales";
    $desc    = "Comparez et louez une voiture {$catName} au Maroc ({$cnt} véhicules disponibles{$minP}) directement auprès d'agences locales vérifiées, sans commission.";
    $h1      = "Location de voiture {$catName} au Maroc";
    $bcItems = [
        ['name' => 'Accueil', 'path' => '/'],
        ['name' => 'Location de voiture', 'path' => '/location-voiture/'],
        ['name' => "Catégorie {$catName}", 'path' => $canonicalPath],
    ];
    $faq = [
        ['q' => "Quel est le prix d'une location {$catName} au Maroc ?", 'a' => $minP !== '' ? "Les véhicules de catégorie {$catName} démarrent {$minP} chez nos agences partenaires locales, avec tarifs dégressifs en longue durée." : "Les tarifs pour une {$catName} dépendent de la saison et de la durée ; demandez un devis instantané directement sur la fiche véhicule."],
        ['q' => "Puis-je réserver une {$catName} avec livraison à l'aéroport ?", 'a' => "Oui, la majorité de nos agences partenaires assurent la livraison et la restitution aux aéroports marocains (Casablanca, Marrakech, Tanger, Rabat, Agadir, Tétouan)."],
        ['q' => "Quels documents prévoir pour louer une {$catName} ?", 'a' => "Un permis de conduire valide, votre CIN ou passeport, et la caution prévue au contrat de l'agence."],
    ];
} elseif ($activeCity) {
    $cName   = $activeCity['name'];
    $countAg = count($displayTenants);
    $fleetN  = (int)$activeCity['fleet'];
    $minP    = $activeCity['min_price'] > 0 ? (' dès ' . number_format($activeCity['min_price'], 0, ',', ' ') . ' MAD/j') : '';
    $title   = "Location de voiture {$cName} — Agences locales vérifiées";
    $desc    = "Comparez {$countAg} agence(s) de location de voitures à {$cName} ({$fleetN} véhicules disponibles{$minP}). Réservation directe sans intermédiaire via SA Rent Car.";
    $h1      = "Location de voiture à {$cName}";
    $bcItems = [
        ['name' => 'Accueil', 'path' => '/'],
        ['name' => 'Location de voiture', 'path' => '/location-voiture/'],
        ['name' => $cName, 'path' => $canonicalPath],
    ];
    $faq = [
        ['q' => "Comment louer une voiture à {$cName} sans commission ?", 'a' => "Sélectionnez l'une des agences partenaires basées à {$cName} ci-dessus, consultez sa flotte disponible en temps réel et réservez directement sur sa vitrine en ligne."],
        ['q' => "Quels documents sont demandés pour louer un véhicule à {$cName} ?", 'a' => "Un permis de conduire valide, une pièce d'identité (CIN ou passeport) et, selon l'agence, une caution remboursable à la restitution du véhicule."],
        ['q' => "Les tarifs affichés à {$cName} incluent-ils l'assurance ?", 'a' => "Chaque agence partenaire précise ses conditions (assurance, kilométrage, livraison aéroport ou gare) directement sur sa fiche de réservation."],
    ];
} else {
    $totalAg = count($allTenants);
    $totalCities = max(1, count($cities));
    $title   = "Location de voiture au Maroc — Agences & Catégories (SUV, Citadine, Luxe)";
    $desc    = "Louez votre voiture au Maroc par ville ou catégorie (Citadine, SUV, 4x4, Berline, Luxe, Pick-Up) directement auprès de {$totalAg} agences locales vérifiées sans commission.";
    $h1      = "Location de voiture au Maroc — Agences & Catégories";
    $bcItems = [
        ['name' => 'Accueil', 'path' => '/'],
        ['name' => 'Location de voiture', 'path' => '/location-voiture/'],
    ];
    $faq = [
        ['q' => "Pourquoi réserver auprès d'une agence locale sur SA Rent Car ?", 'a' => "Vous réservez en direct auprès de professionnels équipés du logiciel SA Rent Car : disponibilités réelles, contrat clair et zéro frais cachés."],
        ['q' => "Quelles catégories de véhicules sont disponibles ?", 'a' => "Citadines économiques, berlines, SUV, 4x4, véhicules familiaux, Pick-Up et voitures de luxe, filtrables directement ci-dessus."],
    ];
}

$itemList = [
    '@type' => 'ItemList',
    'name'  => $title,
    'numberOfItems' => count($displayTenants),
    'itemListElement' => [],
];
foreach (array_values($displayTenants) as $idx => $dt) {
    $itemList['itemListElement'][] = [
        '@type' => 'ListItem',
        'position' => $idx + 1,
        'name' => $dt['display_name'],
        'url'  => gp_abs_url('/agences/' . rawurlencode($dt['slug']) . '/'),
    ];
}

$seoMeta = [
    'title'       => $title,
    'description' => $desc,
    'path'        => $canonicalPath,
    'lang'        => 'fr',
    'jsonld'      => [
        gp_schema_organization(),
        gp_schema_breadcrumb($bcItems),
        $itemList,
        gp_schema_faq($faq),
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo gp_seo_head($seoMeta); ?>
    <link rel="shortcut icon" href="/img/geoparc-logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php echo gp_public_nav_assets(); ?>
    <style>
        *{box-sizing:border-box} body{margin:0;font-family:'Plus Jakarta Sans',system-ui,sans-serif;line-height:1.6}
        a{color:var(--navy2);text-decoration:none} a:hover{text-decoration:underline}
        .wrap{max-width:1180px;margin:0 auto;padding:0 20px}
        .btn{display:inline-block;background:#0b2a52;color:#fff !important;padding:10px 18px;border-radius:999px;font-weight:700;font-size:.86rem;text-decoration:none !important}
        [data-theme="dark"] .btn{background:#2563eb}
        .btn-outline{background:var(--card);color:var(--navy) !important;border:1px solid var(--border)}
        .hero{padding:36px 0 24px}
        .gp-breadcrumb{font-size:.82rem;color:var(--muted);margin-bottom:14px}
        h1{font-size:clamp(1.7rem,3.2vw,2.5rem);line-height:1.2;margin:0 0 12px;font-weight:800}
        .lead{color:var(--muted);max-width:760px;font-size:1.02rem;margin:0 0 22px}
        .pill-group-label{font-size:.72rem;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin:0 0 8px}
        .pills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px}
        .pill{background:var(--card);border:1px solid var(--border);padding:7px 14px;border-radius:999px;font-size:.82rem;font-weight:700;color:var(--navy)}
        .pill.active{background:#0b2a52;color:#fff !important;border-color:#0b2a52}
        h2{font-size:1.35rem;margin:32px 0 16px;font-weight:800}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:18px}
        .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:20px;display:flex;flex-direction:column;justify-content:space-between;gap:12px}
        .ag-head{display:flex;align-items:center;gap:12px}
        .ag-logo{width:48px;height:48px;border-radius:12px;object-fit:contain;border:1px solid var(--border);padding:4px;background:#fff}
        .meta{font-size:.84rem;color:var(--muted)}
        .car-img{width:100%;height:165px;object-fit:contain;border-radius:12px;background:#f3f6fb;padding:8px}
        .price{font-size:1.05rem;font-weight:800;color:var(--navy)}
        .faq{margin:36px 0}
        .faq details{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:14px 18px;margin-bottom:10px}
        .faq summary{font-weight:700;cursor:pointer}
        .b2b-box{background:#0b2a52;color:#fff;border-radius:20px;padding:32px;margin:40px 0;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap}
        .b2b-box p{margin:6px 0 0;color:rgba(255,255,255,.82);max-width:600px}
        footer{border-top:1px solid var(--border);padding:26px 0;color:var(--muted);font-size:.84rem;margin-top:40px;background:var(--card)}
    </style>
</head>
<body>
<?php echo gp_public_nav_render(['lang' => 'fr', 'active' => 'agencies']); ?>

<main class="wrap">
    <section class="hero">
        <?php echo gp_breadcrumb_html($bcItems); ?>
        <h1><?php echo e($h1); ?></h1>
        <p class="lead"><?php echo e($desc); ?></p>

        <?php if (!empty($categoriesIndex)): ?>
        <div class="pill-group-label">Par catégorie de véhicule</div>
        <div class="pills" aria-label="Catégories de véhicules">
            <a href="/location-voiture/" class="pill <?php echo (!$activeCat && !$activeCity) ? 'active' : ''; ?>">Toutes les catégories</a>
            <?php foreach ($categoriesIndex as $cat): ?>
                <a href="/location-voiture/categorie/<?php echo e($cat['slug']); ?>/" class="pill <?php echo ($activeCat && $activeCat['slug'] === $cat['slug']) ? 'active' : ''; ?>">
                    <?php echo e($cat['name']); ?> (<?php echo (int)$cat['count']; ?>)
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($cities)): ?>
        <div class="pill-group-label">Par ville</div>
        <div class="pills" aria-label="Villes disponibles">
            <?php foreach ($cities as $c): ?>
                <a href="/location-voiture/<?php echo e($c['slug']); ?>/" class="pill <?php echo ($activeCity && $activeCity['slug'] === $c['slug']) ? 'active' : ''; ?>">
                    <?php echo e($c['name']); ?> (<?php echo count($c['tenants']); ?>)
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

    <?php if (!empty($sampleCars)): ?>
    <section>
        <h2><?php echo $activeCat ? ('Véhicules ' . e($activeCat['name']) . ' disponibles') : ($activeCity ? ('Véhicules disponibles à ' . e($activeCity['name'])) : 'Véhicules disponibles à la location'); ?></h2>
        <div class="grid">
            <?php foreach ($sampleCars as $car): ?>
                <article class="card">
                    <img src="<?php echo e($car['img_url']); ?>" alt="<?php echo e(trim($car['marque'] . ' ' . $car['modele'])); ?>" class="car-img" loading="lazy">
                    <div>
                        <h3 style="margin:0 0 4px;font-size:1rem;"><?php echo e(trim($car['marque'] . ' ' . $car['modele'])); ?></h3>
                        <div class="meta"><?php echo e($car['cat_name'] ?: 'Véhicule'); ?> · <?php echo e($car['Carburant'] ?: 'Standard'); ?> · <?php echo e($car['tenant_name']); ?></div>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                        <span class="price">
                            <?php echo (float)$car['prix_jour'] > 0 ? (number_format((float)$car['prix_jour'], 0, ',', ' ') . ' ' . e($car['currency']) . '/j') : 'Sur devis'; ?>
                        </span>
                        <a href="/agences/<?php echo e(rawurlencode($car['tenant_slug'])); ?>/reserver/?car=<?php echo (int)$car['id']; ?>" class="btn">Réserver</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section>
        <h2><?php echo $activeCity ? ('Agences de location à ' . e($activeCity['name'])) : 'Agences partenaires disponibles'; ?></h2>
        <div class="grid">
            <?php foreach ($displayTenants as $ag): ?>
                <article class="card">
                    <div>
                        <div class="ag-head">
                            <img src="<?php echo e($ag['logo_path']); ?>" alt="<?php echo e($ag['display_name']); ?>" class="ag-logo" loading="lazy">
                            <div>
                                <h3 style="margin:0;font-size:1.05rem;"><?php echo e($ag['display_name']); ?></h3>
                                <div class="meta"><?php echo e(implode(', ', array_slice(array_values($ag['cities']), 0, 3)) ?: 'Maroc'); ?></div>
                            </div>
                        </div>
                        <p class="meta" style="margin:12px 0 0;">
                            <?php echo (int)$ag['fleet_count']; ?> véhicule(s) disponible(s)
                            <?php if (!empty($ag['show_prices']) && (float)$ag['min_price'] > 0): ?>
                                · dès <strong><?php echo number_format((float)$ag['min_price'], 0, ',', ' ') . ' ' . e($ag['currency']); ?>/jour</strong>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <a href="/agences/<?php echo e(rawurlencode($ag['slug'])); ?>/" class="btn">Voir l'agence</a>
                        <a href="/agences/<?php echo e(rawurlencode($ag['slug'])); ?>/flotte/" class="btn btn-outline">Flotte</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="faq">
        <h2>Questions fréquentes</h2>
        <?php foreach ($faq as $f): ?>
            <details>
                <summary><?php echo e($f['q']); ?></summary>
                <p style="margin:10px 0 0;color:var(--muted);"><?php echo e($f['a']); ?></p>
            </details>
        <?php endforeach; ?>
    </section>

    <section class="b2b-box">
        <div>
            <h2 style="margin:0;color:#fff;">Vous dirigez une agence de location de voitures<?php echo $activeCity ? (' à ' . e($activeCity['name'])) : ' au Maroc'; ?> ?</h2>
            <p>Publiez votre flotte en ligne, automatisez vos contrats PDF et gérez vos réservations sans doublon avec le logiciel SA Rent Car.</p>
        </div>
        <a href="/tarifs/" class="btn" style="background:#fff;color:#0b2a52 !important;">Découvrir SA Rent Car SaaS</a>
    </section>
</main>

<footer>
    <div class="wrap" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <span>&copy; <?php echo date('Y'); ?> SA Rent Car — Plateforme SaaS &amp; Annuaire de location de voitures.</span>
        <span><a href="/">Logiciel Agence</a> · <a href="/tarifs/">Tarifs</a> · <a href="/blog/">Blog</a> · <a href="/recherche/">Recherche</a> · <a href="/en/">English</a> · <a href="/ar/">العربية</a></span>
    </div>
</footer>
</body>
</html>
