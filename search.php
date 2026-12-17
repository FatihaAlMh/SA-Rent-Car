<?php
/**
 * SA Rent Car — On-Site Global Search (/recherche/?q=...)
 * Searches B2B software pages, blog guides, vehicle categories, cities,
 * partner agencies, and live available vehicles.
 */
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/saas.php';
require_once __DIR__ . '/function/seo.php';
require_once __DIR__ . '/function/media.php';
require_once __DIR__ . '/function/public_nav.php';
gp_start_session();
require_once __DIR__ . '/function/connection_BD/index.php';

gp_seo_enforce_path('/recherche/');

$q = trim((string)($_GET['q'] ?? ''));
$qLower = mb_strtolower($q, 'UTF-8');

$results = [
    'pages'      => [],
    'articles'   => [],
    'categories' => [],
    'agencies'   => [],
    'vehicles'   => [],
];

if ($qLower !== '') {
    // 1. Search B2B Commercial / Feature / Regional Pages
    $pagesData = require __DIR__ . '/content/pages_data.php';
    foreach ($pagesData as $key => $cfg) {
        foreach (($cfg['langs'] ?? []) as $lCode => $p) {
            $hay = mb_strtolower(($p['title'] ?? '') . ' ' . ($p['h1'] ?? '') . ' ' . ($p['description'] ?? '') . ' ' . ($p['lead'] ?? ''), 'UTF-8');
            if (mb_strpos($hay, $qLower) !== false) {
                $results['pages'][] = [
                    'title' => $p['h1'] ?? $p['title'],
                    'desc'  => $p['description'] ?? '',
                    'url'   => $p['path'] ?? '/',
                    'badge' => strtoupper($lCode) . ' · Solution SaaS',
                ];
            }
        }
    }

    // 2. Search Blog Articles
    $posts = require __DIR__ . '/content/blog_posts.php';
    foreach ($posts as $slug => $post) {
        $hay = mb_strtolower(($post['title'] ?? '') . ' ' . ($post['description'] ?? '') . ' ' . ($post['category'] ?? '') . ' ' . ($post['excerpt'] ?? ''), 'UTF-8');
        if (mb_strpos($hay, $qLower) !== false) {
            $results['articles'][] = [
                'title' => $post['title'],
                'desc'  => $post['excerpt'] ?? $post['description'],
                'url'   => '/blog/' . $slug . '/',
                'badge' => $post['category'] ?? 'Blog',
            ];
        }
    }

    // 3. Search Live DB Categories, Agencies & Vehicles (active storefront tenants only)
    try {
        $db = function_exists('gp_db_read') ? gp_db_read() : $conn;
        gp_ensure_link_page_entitlement_schema($conn);
        $like = '%' . $q . '%';

        // Categories
        $stCat = $db->prepare("
            SELECT g.categorie, COUNT(v.id) AS cnt
            FROM categorie g
            INNER JOIN vehicule v ON v.id_categorie = g.id AND LOWER(COALESCE(v.etat_car,'park')) = 'park'
            INNER JOIN saas_tenants t ON t.id = g.tenant_id
            LEFT JOIN saas_plans p ON p.id = t.plan_id
            WHERE t.status IN ('active','trial')
              AND COALESCE(t.override_storefront, p.can_storefront, 1) = 1
              AND g.categorie LIKE ?
            GROUP BY g.categorie
            LIMIT 10
        ");
        $stCat->execute([$like]);
        foreach ($stCat->fetchAll(PDO::FETCH_ASSOC) as $c) {
            $cs = gp_seo_slug((string)$c['categorie']);
            if ($cs !== '') {
                $results['categories'][] = [
                    'name'  => $c['categorie'],
                    'count' => (int)$c['cnt'],
                    'url'   => "/location-voiture/categorie/{$cs}/",
                ];
            }
        }

        // Agencies
        $stAg = $db->prepare("
            SELECT t.slug, t.name, t.city, c.nom_ste
            FROM saas_tenants t
            LEFT JOIN saas_plans p ON p.id = t.plan_id
            LEFT JOIN (SELECT tenant_id, MAX(id) AS max_id FROM compte GROUP BY tenant_id) cm ON cm.tenant_id = t.id
            LEFT JOIN compte c ON c.id = cm.max_id
            WHERE t.status IN ('active','trial')
              AND COALESCE(t.override_storefront, p.can_storefront, 1) = 1
              AND (t.name LIKE ? OR t.city LIKE ? OR c.nom_ste LIKE ?)
            LIMIT 10
        ");
        $stAg->execute([$like, $like, $like]);
        foreach ($stAg->fetchAll(PDO::FETCH_ASSOC) as $a) {
            $results['agencies'][] = [
                'name' => !empty($a['nom_ste']) ? $a['nom_ste'] : $a['name'],
                'city' => $a['city'] ?: 'Maroc',
                'url'  => '/agences/' . rawurlencode($a['slug']) . '/',
            ];
        }

        // Vehicles
        $stV = $db->prepare("
            SELECT v.id, v.marque, v.modele, v.Carburant, v.prix_jour, v.image,
                   g.categorie AS cat_name, t.slug AS tenant_slug, t.name AS tenant_name
            FROM vehicule v
            INNER JOIN saas_tenants t ON t.id = v.tenant_id
            LEFT JOIN saas_plans p ON p.id = t.plan_id
            LEFT JOIN categorie g ON g.id = v.id_categorie
            WHERE t.status IN ('active','trial')
              AND COALESCE(t.override_storefront, p.can_storefront, 1) = 1
              AND LOWER(COALESCE(v.etat_car,'park')) = 'park'
              AND (v.marque LIKE ? OR v.modele LIKE ? OR g.categorie LIKE ? OR v.Carburant LIKE ?)
            ORDER BY v.prix_jour ASC
            LIMIT 12
        ");
        $stV->execute([$like, $like, $like, $like]);
        foreach ($stV->fetchAll(PDO::FETCH_ASSOC) as $v) {
            $v['img_url'] = gp_vehicle_photo_url((int)$v['id'], (string)($v['image'] ?? ''));
            $results['vehicles'][] = $v;
        }
    } catch (Throwable $e) {}
}

$totalFound = count($results['pages']) + count($results['articles']) + count($results['categories']) + count($results['agencies']) + count($results['vehicles']);

$seoMeta = [
    'title'       => $q !== '' ? ("Recherche : {$q} | SA Rent Car") : 'Rechercher sur SA Rent Car — Logiciel, Véhicules & Guides',
    'description' => 'Recherchez parmi nos modules ERP location de voitures, guides agences, catégories de véhicules (SUV, Citadine, Luxe, 4x4) et agences partenaires au Maroc.',
    'path'        => '/recherche/',
    'lang'        => 'fr',
    'robots'      => $q !== '' ? 'noindex, follow' : 'index, follow',
    'jsonld'      => [gp_schema_organization(), gp_schema_website('fr')],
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
        .wrap{max-width:1080px;margin:0 auto;padding:0 20px}
        .search-hero{padding:44px 0 24px;text-align:center}
        h1{font-size:clamp(1.6rem,3vw,2.3rem);font-weight:800;margin:0 0 12px}
        .search-box{display:flex;gap:10px;max-width:680px;margin:18px auto 16px}
        .search-box input{flex:1;padding:14px 18px;border-radius:999px;border:1.5px solid var(--border);background:var(--card);color:var(--navy);font-size:.96rem;outline:none}
        .search-box button{background:#0b2a52;color:#fff;border:none;border-radius:999px;padding:0 26px;font-weight:700;cursor:pointer}
        .chips{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;margin-top:12px}
        .chip{background:var(--card);border:1px solid var(--border);padding:6px 14px;border-radius:999px;font-size:.8rem;font-weight:700;color:var(--navy)}
        h2{font-size:1.18rem;margin:28px 0 12px;font-weight:800}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:16px}
        .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:18px;display:flex;flex-direction:column;justify-content:space-between;gap:10px}
        .badge{display:inline-block;font-size:.7rem;font-weight:800;padding:3px 9px;border-radius:999px;background:var(--gp-mist);color:var(--navy);margin-bottom:6px}
        .car-img{width:100%;height:140px;object-fit:contain;border-radius:10px;background:#f3f6fb;padding:6px}
        footer{border-top:1px solid var(--border);padding:26px 0;color:var(--muted);font-size:.84rem;margin-top:48px;background:var(--card)}
    </style>
</head>
<body>
<?php echo gp_public_nav_render(['lang' => 'fr', 'active' => '']); ?>

<main class="wrap">
    <section class="search-hero">
        <h1>Rechercher sur SA Rent Car</h1>
        <p style="color:var(--muted);margin:0;">Modules logiciel ERP, guides agences, catégories de véhicules (SUV, Citadine, Luxe, 4x4) et voitures disponibles.</p>
        <form action="/recherche/" method="GET" class="search-box">
            <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Ex : logiciel flotte, contrat PDF, SUV, Dacia, Luxe, Maroc..." autofocus>
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Chercher</button>
        </form>
        <div class="chips">
            <?php foreach (['logiciel flotte', 'contrat PDF', 'tarifs', 'Excel', 'SUV', 'Citadine', 'Luxe', '4x4', 'Dacia', 'Maroc', 'كراء السيارات'] as $kw): ?>
                <a href="/recherche/?q=<?php echo urlencode($kw); ?>" class="chip"><?php echo e($kw); ?></a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($q !== ''): ?>
        <p style="color:var(--muted);font-size:.9rem;"><?php echo $totalFound; ?> résultat(s) pour <strong>« <?php echo e($q); ?> »</strong></p>

        <?php if (!empty($results['pages'])): ?>
        <h2>Solutions &amp; Pages Logiciel SaaS</h2>
        <div class="grid">
            <?php foreach ($results['pages'] as $item): ?>
                <article class="card">
                    <div>
                        <span class="badge"><?php echo e($item['badge']); ?></span>
                        <h3 style="margin:0 0 6px;font-size:1rem;"><a href="<?php echo e($item['url']); ?>" style="color:var(--navy);"><?php echo e($item['title']); ?></a></h3>
                        <p style="margin:0;font-size:.85rem;color:var(--muted);"><?php echo e($item['desc']); ?></p>
                    </div>
                    <a href="<?php echo e($item['url']); ?>" style="font-weight:700;font-size:.84rem;">Découvrir →</a>
                </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($results['articles'])): ?>
        <h2>Guides &amp; Articles du Blog</h2>
        <div class="grid">
            <?php foreach ($results['articles'] as $art): ?>
                <article class="card">
                    <div>
                        <span class="badge"><?php echo e($art['badge']); ?></span>
                        <h3 style="margin:0 0 6px;font-size:1rem;"><a href="<?php echo e($art['url']); ?>" style="color:var(--navy);"><?php echo e($art['title']); ?></a></h3>
                        <p style="margin:0;font-size:.85rem;color:var(--muted);"><?php echo e($art['desc']); ?></p>
                    </div>
                    <a href="<?php echo e($art['url']); ?>" style="font-weight:700;font-size:.84rem;">Lire le guide →</a>
                </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($results['categories'])): ?>
        <h2>Catégories de véhicules</h2>
        <div class="chips" style="justify-content:flex-start;">
            <?php foreach ($results['categories'] as $c): ?>
                <a href="<?php echo e($c['url']); ?>" class="chip"><?php echo e($c['name']); ?> (<?php echo (int)$c['count']; ?>) →</a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($results['vehicles'])): ?>
        <h2>Véhicules disponibles à la location</h2>
        <div class="grid">
            <?php foreach ($results['vehicles'] as $v): ?>
                <article class="card">
                    <img src="<?php echo e($v['img_url']); ?>" alt="<?php echo e($v['marque'] . ' ' . $v['modele']); ?>" class="car-img" loading="lazy">
                    <div>
                        <h3 style="margin:0 0 4px;font-size:1rem;"><?php echo e(trim($v['marque'] . ' ' . $v['modele'])); ?></h3>
                        <div style="font-size:.82rem;color:var(--muted);"><?php echo e($v['cat_name'] ?: 'Véhicule'); ?> · <?php echo e($v['Carburant']); ?> · <?php echo e($v['tenant_name']); ?></div>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <strong><?php echo number_format((float)$v['prix_jour'], 0, ',', ' '); ?> MAD/j</strong>
                        <a href="/agences/<?php echo e(rawurlencode($v['tenant_slug'])); ?>/reserver/?car=<?php echo (int)$v['id']; ?>" class="cb-btn-navy" style="padding:7px 14px;font-size:.78rem;">Réserver</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($totalFound === 0): ?>
            <div class="card" style="text-align:center;padding:34px;margin-top:20px;">
                <p style="margin:0 0 12px;color:var(--muted);">Aucun résultat exact pour « <?php echo e($q); ?> ». Explorez nos solutions ou notre annuaire complet :</p>
                <div class="chips">
                    <a href="/logiciel-gestion-flotte/" class="chip">Logiciel Gestion Flotte</a>
                    <a href="/tarifs/" class="chip">Tarifs SaaS</a>
                    <a href="/location-voiture/" class="chip">Annuaire Location Voiture</a>
                    <a href="/blog/" class="chip">Blog &amp; Guides</a>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>

<footer>
    <div class="wrap" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <span>&copy; <?php echo date('Y'); ?> SA Rent Car.</span>
        <span><a href="/">Accueil</a> · <a href="/tarifs/">Tarifs</a> · <a href="/location-voiture/">Agences &amp; Catégories</a> · <a href="/blog/">Blog</a></span>
    </div>
</footer>
</body>
</html>
