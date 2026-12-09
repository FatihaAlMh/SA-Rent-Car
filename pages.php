<?php
/**
 * SA Rent Car — Multilingual Commercial, Feature & Regional Pages Router
 * ------------------------------------------------------------------
 * Routes (via .htaccess):
 *   /en/, /ar/                    -> pages.php?lang={lang}&slug=home
 *   /tarifs/, /en/pricing/, etc.  -> pages.php?lang={lang}&slug={slug}
 */
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/saas.php';
require_once __DIR__ . '/function/saas_company_helper.php';
require_once __DIR__ . '/function/seo.php';
gp_start_session();
require_once __DIR__ . '/function/connection_BD/index.php';

$lang = isset($_GET['lang']) ? strtolower(trim((string)$_GET['lang'])) : 'fr';
if (!isset(GP_LANGS[$lang])) {
    gp_seo_not_found('Langue non supportée', 404);
}
$slug = isset($_GET['slug']) ? strtolower(trim((string)$_GET['slug'])) : '';
if ($slug === '') {
    gp_seo_not_found('Page introuvable', 404);
}

$pagesData = require __DIR__ . '/content/pages_data.php';

// Match requested (lang, path) against pages_data
$targetPath = ($slug === 'home')
    ? (GP_LANGS[$lang]['prefix'] . '/')
    : (GP_LANGS[$lang]['prefix'] . '/' . $slug . '/');

$matchedKey  = null;
$matchedCfg  = null;
$matchedPage = null;

foreach ($pagesData as $key => $cfg) {
    if (!empty($cfg['langs'][$lang]['path']) && $cfg['langs'][$lang]['path'] === $targetPath) {
        $matchedKey  = $key;
        $matchedCfg  = $cfg;
        $matchedPage = $cfg['langs'][$lang];
        break;
    }
}

if (!$matchedPage) {
    gp_seo_not_found('Page introuvable', 404);
}

gp_seo_enforce_path($matchedPage['path']);

$saasCompany = gp_get_saas_company($conn);
$plans = [];
try {
    $plans = gp_cache_remember(0, 'saas_home_plans', 120, function () use ($conn) {
        return gp_db_read()->query('SELECT * FROM saas_plans WHERE is_active = 1 ORDER BY price_monthly ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
    });
} catch (Throwable $e) {}

$dir = GP_LANGS[$lang]['dir'] ?? 'ltr';
$homeLink = $lang === 'fr' ? '/' : ('/' . $lang . '/');
$homeLabel = ['fr' => 'Accueil', 'en' => 'Home', 'ar' => 'الرئيسية'][$lang] ?? 'Accueil';
$bcItems = [['name' => $homeLabel, 'path' => $homeLink]];
if ($matchedKey !== 'home') {
    $bcItems[] = ['name' => $matchedPage['h1'], 'path' => $matchedPage['path']];
}

$jsonld = [
    gp_schema_organization($saasCompany),
    gp_schema_breadcrumb($bcItems),
];
if ($matchedKey === 'home' || !empty($matchedCfg['show_plans'])) {
    $jsonld[] = gp_schema_software($plans, $lang, $matchedPage['path']);
}
if ($matchedKey === 'home') {
    $jsonld[] = gp_schema_website($lang);
}
if (!empty($matchedPage['faq'])) {
    $jsonld[] = gp_schema_faq($matchedPage['faq']);
}

$extraHead = '';
$ga4Id = function_exists('gp_env') ? trim((string)gp_env('GA4_MEASUREMENT_ID', '')) : '';
if ($ga4Id !== '') {
    $extraHead .= '    <script async src="https://www.googletagmanager.com/gtag/js?id=' . e($ga4Id) . "\"></script>\n"
        . "    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . e($ga4Id) . "');</script>\n";
}

$seoMeta = [
    'title'       => $matchedPage['title'],
    'description' => $matchedPage['description'],
    'path'        => $matchedPage['path'],
    'lang'        => $lang,
    'alternates'  => $matchedCfg['alternates'] ?? [],
    'jsonld'      => $jsonld,
    'extra'       => $extraHead,
];
$alts = $matchedCfg['alternates'] ?? ['fr' => '/', 'en' => '/en/', 'ar' => '/ar/'];
?>
<!doctype html>
<html lang="<?php echo e($lang); ?>" dir="<?php echo e($dir); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo gp_seo_head($seoMeta); ?>
    <link rel="shortcut icon" href="/img/geoparc-logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cairo:wght@500;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--navy:#0b2a52;--navy2:#164682;--bg:#f6f8fc;--card:#fff;--muted:#52657c;--border:rgba(11,42,82,.10);}
        *{box-sizing:border-box}
        body{margin:0;font-family:<?php echo $lang === 'ar' ? "'Cairo',sans-serif" : "'Plus Jakarta Sans',system-ui,sans-serif"; ?>;background:var(--bg);color:var(--navy);line-height:1.65}
        a{color:var(--navy2);text-decoration:none} a:hover{text-decoration:underline}
        .wrap{max-width:1100px;margin:0 auto;padding:0 20px}
        header{background:#fff;border-bottom:1px solid var(--border);position:sticky;top:0;z-index:20}
        .nav{display:flex;align-items:center;justify-content:space-between;padding:14px 0;gap:14px;flex-wrap:wrap}
        .brand{display:inline-flex;align-items:center;gap:10px;font-weight:800;color:var(--navy);font-size:1.05rem}
        .brand img{height:30px;width:auto}
        .nav-links{display:flex;gap:16px;font-size:.9rem;font-weight:600;flex-wrap:wrap;align-items:center}
        .btn{display:inline-block;background:var(--navy);color:#fff !important;padding:11px 22px;border-radius:999px;font-weight:700;font-size:.88rem;text-decoration:none !important}
        .btn-outline{background:#fff;color:var(--navy) !important;border:1px solid var(--border)}
        .hero{padding:48px 0 32px}
        .gp-breadcrumb{font-size:.82rem;color:var(--muted);margin-bottom:12px}
        h1{font-size:clamp(1.8rem,3.4vw,2.65rem);line-height:1.18;margin:0 0 14px;font-weight:800}
        .lead{color:var(--muted);font-size:1.06rem;max-width:760px;margin:0 0 24px}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(270px,1fr));gap:18px;margin:24px 0}
        .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:24px}
        .card h2,.card h3{margin:0 0 10px;font-size:1.18rem;font-weight:800}
        .price{font-size:1.8rem;font-weight:800;color:var(--navy);margin:10px 0}
        .faq details{background:#fff;border:1px solid var(--border);border-radius:12px;padding:14px 18px;margin-bottom:10px}
        .faq summary{font-weight:700;cursor:pointer}
        .cta-band{background:var(--navy);color:#fff;border-radius:20px;padding:34px;margin:40px 0;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap}
        footer{border-top:1px solid var(--border);padding:26px 0;color:var(--muted);font-size:.84rem;background:#fff;margin-top:44px}
    </style>
</head>
<body>
<header>
    <div class="wrap nav">
        <a href="<?php echo e($homeLink); ?>" class="brand"><img src="/img/geoparc-logo.svg" alt="SA Rent Car"> SA Rent Car</a>
        <nav class="nav-links" aria-label="Navigation">
            <a href="<?php echo e(gp_lang_path($lang, $lang === 'fr' ? 'logiciel-gestion-flotte' : ($lang === 'en' ? 'fleet-management-software' : 'fleet-management'))); ?>">
                <?php echo $lang === 'en' ? 'Fleet ERP' : ($lang === 'ar' ? 'إدارة الأسطول' : 'Gestion Flotte'); ?>
            </a>
            <a href="<?php echo e(gp_lang_path($lang, $lang === 'fr' ? 'tarifs' : 'pricing')); ?>">
                <?php echo $lang === 'en' ? 'Pricing' : ($lang === 'ar' ? 'الأسعار' : 'Tarifs'); ?>
            </a>
            <a href="/location-voiture/"><?php echo $lang === 'en' ? 'Directory' : ($lang === 'ar' ? 'دليل الوكالات' : 'Annuaire Agences'); ?></a>
            <a href="/blog/"><?php echo $lang === 'ar' ? 'المدونة' : 'Blog'; ?></a>
            <span style="font-size:.8rem;color:var(--muted);">
                <?php
                $sw = [];
                foreach (['fr' => 'FR', 'en' => 'EN', 'ar' => 'AR'] as $code => $lbl) {
                    $u = $alts[$code] ?? ($code === 'fr' ? '/' : "/{$code}/");
                    $sw[] = $code === $lang ? "<strong>{$lbl}</strong>" : '<a href="' . e($u) . '">' . $lbl . '</a>';
                }
                echo implode(' · ', $sw);
                ?>
            </span>
            <a href="/login.php" rel="nofollow" class="btn"><?php echo $lang === 'en' ? 'Sign In' : ($lang === 'ar' ? 'تسجيل الدخول' : 'Connexion'); ?></a>
        </nav>
    </div>
</header>

<main class="wrap">
    <section class="hero">
        <?php if (count($bcItems) > 1): echo gp_breadcrumb_html($bcItems); endif; ?>
        <h1><?php echo e($matchedPage['h1']); ?></h1>
        <p class="lead"><?php echo e($matchedPage['lead']); ?></p>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="<?php echo e($matchedPage['cta_url'] ?? '/tarifs/'); ?>" class="btn"><?php echo e($matchedPage['cta_label'] ?? 'Découvrir'); ?></a>
            <a href="/agences/geoparc/" class="btn btn-outline"><?php echo $lang === 'en' ? 'Live Storefront Demo' : ($lang === 'ar' ? 'معاينة موقع حجز' : 'Voir la Démo Vitrine'); ?></a>
        </div>
    </section>

    <?php if (!empty($matchedCfg['show_plans']) && !empty($plans)): ?>
    <section>
        <div class="grid">
            <?php foreach ($plans as $p): ?>
                <article class="card">
                    <h3><?php echo e($p['name']); ?></h3>
                    <p style="color:var(--muted);font-size:.9rem;margin:0;"><?php echo e($p['description'] ?? ''); ?></p>
                    <div class="price"><?php echo number_format((float)$p['price_monthly'], 0, ',', ' '); ?> <span style="font-size:.9rem;font-weight:600;color:var(--muted);">MAD / mois</span></div>
                    <ul style="padding-inline-start:18px;font-size:.9rem;color:var(--muted);">
                        <li><?php echo ((int)$p['max_vehicles'] === -1) ? 'Véhicules illimités' : ((int)$p['max_vehicles'] . ' véhicules max'); ?></li>
                        <li><?php echo ((int)$p['max_agencies'] === -1) ? 'Agences illimitées' : ((int)$p['max_agencies'] . ' agence(s)'); ?></li>
                        <li><?php echo ((int)$p['max_users'] === -1) ? 'Utilisateurs illimités' : ((int)$p['max_users'] . ' utilisateurs'); ?></li>
                    </ul>
                    <a href="/#pay-service" class="btn" style="width:100%;text-align:center;">
                        <?php echo $lang === 'en' ? 'Choose Plan' : ($lang === 'ar' ? 'اختر الباقة' : 'Choisir ce plan'); ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="grid">
        <?php foreach (($matchedPage['sections'] ?? []) as $sec): ?>
            <article class="card">
                <h2><?php echo e($sec['h2']); ?></h2>
                <p style="color:var(--muted);margin:0;"><?php echo e($sec['body']); ?></p>
            </article>
        <?php endforeach; ?>
    </section>

    <?php if (!empty($matchedPage['faq'])): ?>
    <section class="faq">
        <h2><?php echo $lang === 'en' ? 'Frequently Asked Questions' : ($lang === 'ar' ? 'الأسئلة الشائعة' : 'Questions fréquentes'); ?></h2>
        <?php foreach ($matchedPage['faq'] as $f): ?>
            <details>
                <summary><?php echo e($f['q']); ?></summary>
                <p style="margin:10px 0 0;color:var(--muted);"><?php echo e($f['a']); ?></p>
            </details>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>

    <section class="cta-band">
        <div>
            <h2 style="margin:0;color:#fff;"><?php echo $lang === 'en' ? 'Ready to modernize your car rental agency?' : ($lang === 'ar' ? 'هل أنت مستعد لرقمنة وكالة كراء السيارات الخاصة بك؟' : 'Prêt à digitaliser votre agence de location ?'); ?></h2>
            <p style="margin:6px 0 0;color:rgba(255,255,255,.82);"><?php echo e($saasCompany['phone'] ?? ''); ?> · <?php echo e($saasCompany['email'] ?? 'contact@sarentcar.ma'); ?></p>
        </div>
        <a href="/#contact-society" class="btn" style="background:#fff;color:var(--navy) !important;">
            <?php echo $lang === 'en' ? 'Request a Demo' : ($lang === 'ar' ? 'اطلب عرضاً تجريبياً' : 'Demander une démo'); ?>
        </a>
    </section>
</main>

<footer>
    <div class="wrap" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <span>&copy; <?php echo date('Y'); ?> SA Rent Car — <?php echo e($saasCompany['address'] ?? 'Maroc'); ?></span>
        <span>
            <a href="/">FR</a> · <a href="/en/">EN</a> · <a href="/ar/">AR</a> ·
            <a href="/logiciel-location-voiture-maroc/">Maroc</a> ·
            <a href="/logiciel-location-voiture-algerie/">Algérie</a> ·
            <a href="/logiciel-location-voiture-tunisie/">Tunisie</a> ·
            <a href="/logiciel-location-voiture-france/">France</a> ·
            <a href="/blog/">Blog</a>
        </span>
    </div>
</footer>
</body>
</html>
