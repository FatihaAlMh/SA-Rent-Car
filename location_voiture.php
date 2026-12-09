<?php
/**
 * SA Rent Car — B2C Car Rental Directory & City Landing Pages
 * ------------------------------------------------------------------
 * Routes (via .htaccess):
 *   /location-voiture/         -> Hub listing all active cities & partner agencies
 *   /location-voiture/{city}/  -> City-specific landing page (agences + véhicules)
 */
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/saas.php';
require_once __DIR__ . '/function/seo.php';
gp_start_session();
require_once __DIR__ . '/function/connection_BD/index.php';

$db = function_exists('gp_db_read') ? gp_db_read() : $conn;
gp_ensure_link_page_entitlement_schema($conn);

$cityParam = isset($_GET['city']) ? strtolower(trim((string)$_GET['city'])) : '';
$canonicalPath = $cityParam !== '' ? ('/location-voiture/' . $cityParam . '/') : '/location-voiture/';
gp_seo_enforce_path($canonicalPath);

// Load all active storefront-enabled tenants + their agency cities + vehicle stats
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

// Load agency branches per tenant to map every city accurately
$stAg = $db->query("SELECT tenant_id, ville, adresse, tel FROM agence WHERE ville IS NOT NULL AND TRIM(ville) != ''");
$agByTenant = [];
if ($stAg) {
    foreach ($stAg->fetchAll(PDO::FETCH_ASSOC) as $ag) {
        $agByTenant[(int)$ag['tenant_id']][] = $ag;
    }
}

// Build city index: slug => ['name' => ..., 'tenants' => [...], 'fleet' => int, 'min_price' => float]
$cities = [];
foreach ($allTenants as &$t) {
    $tid = (int)$t['id'];
    $t['display_name'] = !empty($t['nom_ste']) ? $t['nom_ste'] : $t['name'];
    $t['logo_path'] = (!empty($t['logo']) && file_exists(__DIR__ . '/image/logo/' . $t['logo']))
        ? '/image/logo/' . $t['logo']
        : '/img/geoparc-logo.svg';

    $tCities = [];
    foreach (($agByTenant[$tid] ?? []) as $ag) {
        $v = trim((string)$ag['ville']);
        if ($v !== '') {
            $tCities[gp_seo_slug($v)] = $v;
        }
    }
    foreach ([$t['compte_ville'] ?? '', $t['tenant_city'] ?? ''] as $fallbackCity) {
        $v = trim((string)$fallbackCity);
        if ($v !== '') {
            $slug = gp_seo_slug($v);
            if (!isset($tCities[$slug])) {
                $tCities[$slug] = $v;
            }
        }
    }
    $t['cities'] = $tCities;

    foreach ($tCities as $cSlug => $cName) {
        if ($cSlug === '') {
            continue;
        }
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

// If a city slug was requested, validate it exists (avoid thin/empty doorway pages)
$activeCity = null;
$displayTenants = $allTenants;
if ($cityParam !== '') {
    if (!isset($cities[$cityParam])) {
        gp_seo_not_found('Aucune agence trouvée pour cette ville', 404);
    }
    $activeCity = $cities[$cityParam];
    $displayTenants = $activeCity['tenants'];
}

// Fetch sample available vehicles for the displayed tenants
$sampleCars = [];
if (!empty($displayTenants)) {
    $tIds = array_map(static fn($x) => (int)$x['id'], $displayTenants);
    $in   = implode(',', $tIds);
    $tenantSlugMap = [];
    $tenantNameMap = [];
    $tenantCurrMap = [];
    foreach ($displayTenants as $dt) {
        $tenantSlugMap[(int)$dt['id']] = $dt['slug'];
        $tenantNameMap[(int)$dt['id']] = $dt['display_name'];
        $tenantCurrMap[(int)$dt['id']] = $dt['currency'] ?: 'MAD';
    }
    $stCars = $db->query("
        SELECT v.id, v.tenant_id, v.marque, v.modele, v.Carburant, v.prix_jour, v.image,
               g.categorie AS cat_name
        FROM vehicule v
        LEFT JOIN categorie g ON g.id = v.id_categorie
        WHERE v.tenant_id IN ({$in})
          AND LOWER(COALESCE(v.etat_car, 'park')) = 'park'
        ORDER BY (COALESCE(v.prix_jour, 0) <= 0) ASC, v.prix_jour ASC, v.id DESC
        LIMIT 12
    ");
    if ($stCars) {
        foreach ($stCars->fetchAll(PDO::FETCH_ASSOC) as $car) {
            $tid = (int)$car['tenant_id'];
            $car['tenant_slug'] = $tenantSlugMap[$tid] ?? '';
            $car['tenant_name'] = $tenantNameMap[$tid] ?? '';
            $car['currency']    = $tenantCurrMap[$tid] ?? 'MAD';
            $car['img_url']     = (!empty($car['image']) && file_exists(__DIR__ . '/image/car/' . $car['image']))
                ? '/image/car/' . $car['image']
                : '/img/hero-car-topdown.png';
            $sampleCars[] = $car;
        }
    }
}

// SEO Metadata + JSON-LD
if ($activeCity) {
    $cName = $activeCity['name'];
    $countAg = count($displayTenants);
    $fleetN  = (int)$activeCity['fleet'];
    $minP    = $activeCity['min_price'] > 0 ? (' dès ' . number_format($activeCity['min_price'], 0, ',', ' ') . ' MAD/j') : '';
    $title   = "Location de voiture {$cName} — Agences locales vérifiées";
    $desc    = "Comparez {$countAg} agence(s) de location de voitures à {$cName} ({$fleetN} véhicules disponibles{$minP}). Réservation directe sans intermédiaire via SA Rent Car.";
    $bcItems = [
        ['name' => 'Accueil', 'path' => '/'],
        ['name' => 'Location de voiture', 'path' => '/location-voiture/'],
        ['name' => $cName, 'path' => $canonicalPath],
    ];
    $faq = [
        [
            'q' => "Comment louer une voiture à {$cName} sans commission ?",
            'a' => "Sélectionnez l'une des agences partenaires basées à {$cName} ci-dessus, consultez sa flotte disponible en temps réel et réservez directement sur sa vitrine en ligne.",
        ],
        [
            'q' => "Quels documents sont demandés pour louer un véhicule à {$cName} ?",
            'a' => "Un permis de conduire valide, une pièce d'identité (CIN ou passeport) et, selon l'agence, une caution remboursable à la restitution du véhicule.",
        ],
        [
            'q' => "Les tarifs affichés à {$cName} incluent-ils l'assurance ?",
            'a' => "Chaque agence partenaire précise ses conditions (assurance, kilométrage, livraison aéroport ou gare) directement sur sa fiche de réservation.",
        ],
    ];
} else {
    $totalAg = count($allTenants);
    $totalCities = count($cities);
    $title   = "Location de voiture au Maroc — Annuaire des agences locales";
    $desc    = "Trouvez et réservez votre voiture directement auprès de {$totalAg} agences locales vérifiées dans {$totalCities} villes. Tarifs transparents et réservation instantanée.";
    $bcItems = [
        ['name' => 'Accueil', 'path' => '/'],
        ['name' => 'Location de voiture', 'path' => '/location-voiture/'],
    ];
    $faq = [
        [
            'q' => "Pourquoi réserver auprès d'une agence locale sur SA Rent Car ?",
            'a' => "Vous réservez en direct auprès de professionnels équipés du logiciel SA Rent Car : disponibilités réelles, contrat clair et zéro frais cachés.",
        ],
        [
            'q' => "Dans quelles villes puis-je louer une voiture ?",
            'a' => "Nos agences partenaires couvrent les principales villes et aéroports. Choisissez votre ville dans la liste ci-dessus pour voir les véhicules disponibles.",
        ],
    ];
}

// ItemList schema for agencies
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
    <style>
        :root{--navy:#0b2a52;--navy2:#164682;--bg:#f6f8fc;--card:#fff;--muted:#52657c;--border:rgba(11,42,82,.10);}
        *{box-sizing:border-box} body{margin:0;font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:var(--bg);color:var(--navy);line-height:1.6}
        a{color:var(--navy2);text-decoration:none} a:hover{text-decoration:underline}
        .wrap{max-width:1180px;margin:0 auto;padding:0 20px}
        header{background:#fff;border-bottom:1px solid var(--border);position:sticky;top:0;z-index:20}
        .nav{display:flex;align-items:center;justify-content:space-between;padding:14px 0;gap:16px;flex-wrap:wrap}
        .brand{display:inline-flex;align-items:center;gap:10px;font-weight:800;color:var(--navy);font-size:1.05rem}
        .brand img{height:30px;width:auto}
        .nav-links{display:flex;gap:18px;font-size:.9rem;font-weight:600;flex-wrap:wrap}
        .btn{display:inline-block;background:var(--navy);color:#fff !important;padding:10px 18px;border-radius:999px;font-weight:700;font-size:.86rem;text-decoration:none !important}
        .btn-outline{background:#fff;color:var(--navy) !important;border:1px solid var(--border)}
        .hero{padding:44px 0 28px}
        .gp-breadcrumb{font-size:.82rem;color:var(--muted);margin-bottom:14px}
        h1{font-size:clamp(1.7rem,3.2vw,2.5rem);line-height:1.2;margin:0 0 12px;font-weight:800}
        .lead{color:var(--muted);max-width:760px;font-size:1.02rem;margin:0 0 24px}
        .pills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:28px}
        .pill{background:#fff;border:1px solid var(--border);padding:7px 14px;border-radius:999px;font-size:.84rem;font-weight:600;color:var(--navy)}
        .pill.active{background:var(--navy);color:#fff;border-color:var(--navy)}
        h2{font-size:1.35rem;margin:32px 0 16px;font-weight:800}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:18px}
        .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:20px;display:flex;flex-direction:column;justify-content:space-between;gap:12px}
        .ag-head{display:flex;align-items:center;gap:12px}
        .ag-logo{width:48px;height:48px;border-radius:12px;object-fit:contain;border:1px solid var(--border);padding:4px;background:#fff}
        .meta{font-size:.84rem;color:var(--muted)}
        .car-img{width:100%;height:155px;object-fit:cover;border-radius:12px;background:#eef3fa}
        .price{font-size:1.05rem;font-weight:800;color:var(--navy)}
        .faq{margin:36px 0}
        .faq details{background:#fff;border:1px solid var(--border);border-radius:12px;padding:14px 18px;margin-bottom:10px}
        .faq summary{font-weight:700;cursor:pointer}
        .b2b-box{background:var(--navy);color:#fff;border-radius:20px;padding:32px;margin:40px 0;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap}
        .b2b-box p{margin:6px 0 0;color:rgba(255,255,255,.82);max-width:600px}
        footer{border-top:1px solid var(--border);padding:26px 0;color:var(--muted);font-size:.84rem;margin-top:40px;background:#fff}
    </style>
</head>
<body>
<header>
    <div class="wrap nav">
        <a href="/" class="brand"><img src="/img/geoparc-logo.svg" alt="SA Rent Car"> SA Rent Car</a>
        <nav class="nav-links" aria-label="Navigation">
            <a href="/location-voiture/">Louer une voiture</a>
            <a href="/logiciel-gestion-flotte/">Logiciel ERP</a>
            <a href="/tarifs/">Tarifs SaaS</a>
            <a href="/blog/">Blog</a>
            <a href="/" class="btn">Vous êtes une agence ?</a>
        </nav>
    </div>
</header>

<main class="wrap">
    <section class="hero">
        <?php echo gp_breadcrumb_html($bcItems); ?>
        <h1><?php echo $activeCity ? ('Location de voiture à ' . e($activeCity['name'])) : 'Location de voiture — Agences locales vérifiées'; ?></h1>
        <p class="lead"><?php echo e($desc); ?></p>

        <?php if (!empty($cities)): ?>
        <div class="pills" aria-label="Villes disponibles">
            <a href="/location-voiture/" class="pill <?php echo !$activeCity ? 'active' : ''; ?>">Toutes les villes</a>
            <?php foreach ($cities as $c): ?>
                <a href="/location-voiture/<?php echo e($c['slug']); ?>/" class="pill <?php echo ($activeCity && $activeCity['slug'] === $c['slug']) ? 'active' : ''; ?>">
                    <?php echo e($c['name']); ?> (<?php echo count($c['tenants']); ?>)
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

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

    <?php if (!empty($sampleCars)): ?>
    <section>
        <h2><?php echo $activeCity ? ('Véhicules disponibles à ' . e($activeCity['name'])) : 'Véhicules disponibles à la location'; ?></h2>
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
            <h2 style="margin:0;color:#fff;">Vous dirigez une agence de location de voitures<?php echo $activeCity ? (' à ' . e($activeCity['name'])) : ''; ?> ?</h2>
            <p>Publiez votre flotte en ligne, automatisez vos contrats PDF et gérez vos réservations sans doublon avec le logiciel SA Rent Car.</p>
        </div>
        <a href="/tarifs/" class="btn" style="background:#fff;color:var(--navy) !important;">Découvrir SA Rent Car SaaS</a>
    </section>
</main>

<footer>
    <div class="wrap" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <span>&copy; <?php echo date('Y'); ?> SA Rent Car — Plateforme SaaS &amp; Annuaire de location de voitures.</span>
        <span><a href="/">Logiciel Agence</a> · <a href="/tarifs/">Tarifs</a> · <a href="/blog/">Blog</a> · <a href="/en/">English</a> · <a href="/ar/">العربية</a></span>
    </div>
</footer>
</body>
</html>
