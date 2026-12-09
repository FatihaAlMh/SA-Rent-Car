<?php
/**
 * SA Rent Car — Lightweight PHP Blog (/blog/ and /blog/{slug}/)
 */
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/seo.php';
gp_start_session();

$posts = require __DIR__ . '/content/blog_posts.php';
$slug  = isset($_GET['slug']) ? strtolower(trim((string)$_GET['slug'])) : '';

$canonicalPath = $slug !== '' ? "/blog/{$slug}/" : '/blog/';
gp_seo_enforce_path($canonicalPath);

$activePost = null;
if ($slug !== '') {
    if (!isset($posts[$slug])) {
        gp_seo_not_found('Article introuvable', 404);
    }
    $activePost = $posts[$slug];
}

if ($activePost) {
    $bcItems = [
        ['name' => 'Accueil', 'path' => '/'],
        ['name' => 'Blog', 'path' => '/blog/'],
        ['name' => $activePost['title'], 'path' => $canonicalPath],
    ];
    $articleSchema = [
        '@type' => 'Article',
        'headline' => $activePost['title'],
        'description' => $activePost['description'],
        'datePublished' => $activePost['published_at'],
        'dateModified' => $activePost['updated_at'] ?? $activePost['published_at'],
        'inLanguage' => 'fr',
        'mainEntityOfPage' => gp_abs_url($canonicalPath),
        'author' => [
            '@type' => 'Organization',
            'name' => $activePost['author'],
            'url' => gp_base_url() . '/',
        ],
        'publisher' => ['@id' => gp_base_url() . '/#organization'],
    ];
    $seoMeta = [
        'title'       => ($activePost['meta_title'] ?? $activePost['title']) . ' | SA Rent Car',
        'description' => $activePost['description'],
        'path'        => $canonicalPath,
        'lang'        => 'fr',
        'og_type'     => 'article',
        'jsonld'      => [gp_schema_organization(), gp_schema_breadcrumb($bcItems), $articleSchema],
    ];
} else {
    $bcItems = [
        ['name' => 'Accueil', 'path' => '/'],
        ['name' => 'Blog', 'path' => '/blog/'],
    ];
    $seoMeta = [
        'title'       => 'Blog Location de Voitures & Gestion de Flotte | SA Rent Car',
        'description' => 'Guides pratiques pour agences de location de voitures : digitalisation, contrats PDF, rentabilité de flotte, SEO local et croissance sans commission.',
        'path'        => '/blog/',
        'lang'        => 'fr',
        'jsonld'      => [gp_schema_organization(), gp_schema_breadcrumb($bcItems)],
    ];
}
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
        *{box-sizing:border-box} body{margin:0;font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:var(--bg);color:var(--navy);line-height:1.7}
        a{color:var(--navy2);text-decoration:none} a:hover{text-decoration:underline}
        .wrap{max-width:980px;margin:0 auto;padding:0 20px}
        header{background:#fff;border-bottom:1px solid var(--border);position:sticky;top:0;z-index:20}
        .nav{display:flex;align-items:center;justify-content:space-between;padding:14px 0;gap:14px;flex-wrap:wrap}
        .brand{display:inline-flex;align-items:center;gap:10px;font-weight:800;color:var(--navy);font-size:1.05rem}
        .brand img{height:30px}
        .nav-links{display:flex;gap:16px;font-size:.9rem;font-weight:600;flex-wrap:wrap;align-items:center}
        .btn{display:inline-block;background:var(--navy);color:#fff !important;padding:10px 18px;border-radius:999px;font-weight:700;font-size:.86rem;text-decoration:none !important}
        .gp-breadcrumb{font-size:.82rem;color:var(--muted);margin:28px 0 12px}
        h1{font-size:clamp(1.7rem,3.2vw,2.4rem);line-height:1.2;margin:0 0 12px;font-weight:800}
        .meta{font-size:.85rem;color:var(--muted);margin-bottom:24px}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:18px;margin:28px 0}
        .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:24px}
        .article{background:#fff;border:1px solid var(--border);border-radius:18px;padding:32px;margin:20px 0 36px}
        .article h2{font-size:1.3rem;margin:26px 0 10px}
        .author-box{background:#f2f5fa;border-radius:14px;padding:18px;margin-top:32px;font-size:.88rem}
        footer{border-top:1px solid var(--border);padding:26px 0;color:var(--muted);font-size:.84rem;background:#fff;margin-top:44px}
    </style>
</head>
<body>
<header>
    <div class="wrap nav">
        <a href="/" class="brand"><img src="/img/geoparc-logo.svg" alt="SA Rent Car"> SA Rent Car</a>
        <nav class="nav-links" aria-label="Navigation">
            <a href="/logiciel-gestion-flotte/">Logiciel ERP</a>
            <a href="/tarifs/">Tarifs</a>
            <a href="/location-voiture/">Annuaire Agences</a>
            <a href="/blog/"><strong>Blog</strong></a>
            <a href="/#pay-service" class="btn">Activer mon agence</a>
        </nav>
    </div>
</header>

<main class="wrap">
    <?php echo gp_breadcrumb_html($bcItems); ?>

    <?php if ($activePost): ?>
        <article class="article">
            <div class="meta"><?php echo e($activePost['category']); ?> · Mis à jour le <?php echo e($activePost['updated_at'] ?? $activePost['published_at']); ?> · <?php echo (int)$activePost['reading_min']; ?> min de lecture</div>
            <h1><?php echo e($activePost['title']); ?></h1>
            <p style="font-size:1.05rem;color:var(--muted);"><?php echo e($activePost['excerpt']); ?></p>

            <?php foreach ($activePost['sections'] as $sec): ?>
                <h2><?php echo e($sec['h2']); ?></h2>
                <p><?php echo e($sec['p']); ?></p>
                <?php if (!empty($sec['link'])): ?>
                    <p><a href="<?php echo e($sec['link']['url']); ?>" style="font-weight:700;">→ <?php echo e($sec['link']['label']); ?></a></p>
                <?php endif; ?>
            <?php endforeach; ?>

            <div class="author-box">
                <strong><?php echo e($activePost['author']); ?></strong> — <?php echo e($activePost['author_role']); ?><br>
                <span style="color:var(--muted);">Guides rédigés à partir des retours terrain des agences utilisant la plateforme cloud SA Rent Car.</span>
            </div>
        </article>
    <?php else: ?>
        <h1>Blog &amp; Guides pour agences de location de voitures</h1>
        <p style="color:var(--muted);max-width:720px;">Conseils concrets pour digitaliser votre agence, optimiser votre flotte, éviter les doubles réservations et développer vos réservations directes sur Google.</p>
        <div class="grid">
            <?php foreach ($posts as $pSlug => $p): ?>
                <article class="card">
                    <div class="meta" style="margin-bottom:8px;"><?php echo e($p['category']); ?> · <?php echo (int)$p['reading_min']; ?> min</div>
                    <h2 style="margin:0 0 10px;font-size:1.12rem;"><a href="/blog/<?php echo e($pSlug); ?>/" style="color:var(--navy);"><?php echo e($p['title']); ?></a></h2>
                    <p style="color:var(--muted);font-size:.9rem;margin:0 0 14px;"><?php echo e($p['excerpt']); ?></p>
                    <a href="/blog/<?php echo e($pSlug); ?>/" style="font-weight:700;font-size:.88rem;">Lire l'article →</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer>
    <div class="wrap" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <span>&copy; <?php echo date('Y'); ?> SA Rent Car.</span>
        <span><a href="/">Accueil</a> · <a href="/tarifs/">Tarifs</a> · <a href="/location-voiture/">Louer une voiture</a> · <a href="/en/">EN</a> · <a href="/ar/">AR</a></span>
    </div>
</footer>
</body>
</html>
