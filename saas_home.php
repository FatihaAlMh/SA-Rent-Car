<?php
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/saas.php';
require_once __DIR__ . '/function/saas_company_helper.php';
require_once __DIR__ . '/function/seo.php';
gp_start_session();
require_once __DIR__ . '/function/connection_BD/index.php';

$saasCompany = gp_get_saas_company($conn);
$isSaasOwner = gp_is_saas_owner();
$isTenantUser = !empty($_SESSION['id_Gbutkm']);

$plans = gp_cache_remember(0, 'saas_home_plans', 120, function () use ($conn) {
    return gp_db_read()->query('SELECT * FROM saas_plans WHERE is_active = 1 ORDER BY price_monthly ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
});
$homeStats = gp_cache_remember(0, 'saas_home_metrics', 60, function () use ($conn) {
    $db = gp_db_read();
    return [
        'tenants'   => (int)$db->query('SELECT COUNT(*) FROM saas_tenants')->fetchColumn(),
        'vehicles'  => (int)$db->query('SELECT COUNT(*) FROM vehicule')->fetchColumn(),
        'contracts' => (int)$db->query('SELECT COUNT(*) FROM contrat')->fetchColumn(),
    ];
});
$totalTenants   = $homeStats['tenants'];
$totalVehicles  = $homeStats['vehicles'];
$totalContracts = $homeStats['contracts'];

$homeFaq = [
    [
        'q' => "Qu'est-ce que SA Rent Car SaaS ?",
        'a' => "SA Rent Car SaaS est une plateforme cloud complète dédiée aux agences de location de voitures : ERP interne (flotte, contrats PDF, factures, entretiens, commerciaux), site vitrine de réservation connecté et application mobile iOS/Android avec scan Permis & CIN Marocaine.",
    ],
    [
        'q' => "Les données de mon agence sont-elles privées et séparées ?",
        'a' => "Oui. Chaque agence (tenant) est strictement isolée par son identifiant unique. De plus, chaque Commercial ne voit que son propre portefeuille clients, et tous les scans de permis/CIN sont protégés par authentification.",
    ],
    [
        'q' => "Puis-je avoir mon site vitrine sur mon propre nom de domaine ?",
        'a' => "Absolument ! Chaque agence dispose déjà d'un lien vitrine inclus, et peut commander le package Code Source Site Vitrine (option extra) pour l'héberger sur son propre domaine tout en restant connecté en temps réel à sa base SA Rent Car.",
    ],
    [
        'q' => "Comment fonctionne l'activation après paiement ?",
        'a' => "Une fois votre virement effectué et votre reçu envoyé via le formulaire ci-dessus, le propriétaire SaaS reçoit immédiatement votre demande dans son tableau de bord et active votre espace agence sous 15 minutes.",
    ],
];

$extraHead = '';
$gscCode = function_exists('gp_env') ? trim((string)gp_env('GSC_SITE_VERIFICATION', '')) : '';
if ($gscCode !== '') {
    $extraHead .= '    <meta name="google-site-verification" content="' . e($gscCode) . "\">\n";
}
$ga4Id = function_exists('gp_env') ? trim((string)gp_env('GA4_MEASUREMENT_ID', '')) : '';
if ($ga4Id !== '') {
    $extraHead .= '    <script async src="https://www.googletagmanager.com/gtag/js?id=' . e($ga4Id) . "\"></script>\n"
        . "    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . e($ga4Id) . "');</script>\n";
}

$homeSeoMeta = [
    'title'       => 'Logiciel Gestion Location Voiture | SA Rent Car',
    'description' => 'Logiciel SaaS de gestion de location de voitures : flotte, réservations anti-doublon, contrats PDF e-signés, scan CIN/Permis, site vitrine et app mobile.',
    'path'        => '/',
    'lang'        => 'fr',
    'alternates'  => ['fr' => '/', 'en' => '/en/', 'ar' => '/ar/'],
    'jsonld'      => [
        gp_schema_organization($saasCompany),
        gp_schema_website('fr'),
        gp_schema_software($plans, 'fr', '/'),
        gp_schema_faq($homeFaq),
    ],
    'extra'       => $extraHead,
];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo gp_seo_head($homeSeoMeta); ?>
    <link rel="shortcut icon" href="/img/geoparc-logo.svg" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
    (function(){
        if (localStorage.getItem('gp_theme') === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    })();
    </script>
    <style>
        :root {
            --gp-bg: #ffffff;
            --gp-mist: #f2f5fa;
            --gp-mist-2: #e7eef8;
            --gp-surface: #ffffff;
            --gp-border: rgba(11, 42, 82, 0.10);
            --gp-border-strong: rgba(11, 42, 82, 0.20);
            --gp-navy: #0b2a52;
            --gp-navy-mid: #164682;
            --gp-navy-soft: rgba(11, 42, 82, 0.08);
            --gp-text: #0b2a52;
            --gp-muted: #52657c;
            --gp-success: #059669;
            --gp-shadow: 0 20px 46px -22px rgba(11, 42, 82, 0.18);
        }
        [data-theme="dark"] {
            --gp-bg: #081224;
            --gp-mist: #0e1c36;
            --gp-mist-2: #15284c;
            --gp-surface: #0f1e3a;
            --gp-border: rgba(148, 163, 184, 0.16);
            --gp-border-strong: rgba(147, 197, 253, 0.28);
            --gp-navy: #3b82f6;
            --gp-navy-mid: #60a5fa;
            --gp-navy-soft: rgba(59, 130, 246, 0.16);
            --gp-text: #f1f5f9;
            --gp-muted: #94a3b8;
            --gp-shadow: 0 24px 54px -20px rgba(0, 0, 0, 0.55);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; overflow-x: hidden; max-width: 100%; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            background: var(--gp-bg);
            color: var(--gp-text);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            max-width: 100%;
        }
        .cb-wrap { max-width: 1220px; margin: 0 auto; padding: 0 20px; width: 100%; }

        /* Sticky Pill Navbar */
        .cb-nav-outer { position: sticky; top: 12px; z-index: 1030; padding: 12px 16px 0; width: 100%; }
        .cb-nav {
            max-width: 1220px; width: 100%; margin: 0 auto;
            padding: 10px 18px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            border: 1px solid var(--gp-border);
            border-radius: 999px;
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            box-shadow: var(--gp-shadow);
            overflow: hidden;
        }
        [data-theme="dark"] .cb-nav { background: rgba(15, 30, 58, 0.90); }
        .cb-brand {
            display: inline-flex; align-items: center; gap: 10px;
            text-decoration: none !important; color: var(--gp-text) !important;
            font-weight: 800; font-size: 0.98rem; letter-spacing: -0.02em;
            min-width: 0; overflow: hidden; flex: 1 1 auto;
        }
        .cb-brand span {
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .cb-brand img { width: 34px; height: 34px; object-fit: contain; flex-shrink: 0; }
        .cb-nav-actions {
            display: flex; align-items: center; gap: 8px; flex-shrink: 0;
        }
        .cb-links { display: flex; align-items: center; gap: 4px; background: var(--gp-mist); padding: 4px; border-radius: 999px; }
        .cb-links a {
            color: var(--gp-muted); text-decoration: none !important;
            font-size: 0.78rem; font-weight: 700; padding: 7px 14px; border-radius: 999px; white-space: nowrap;
            transition: all 0.15s ease;
        }
        .cb-links a:hover { color: var(--gp-text); background: var(--gp-mist-2); }
        .cb-btn-navy {
            display: inline-flex; align-items: center; gap: 8px;
            background: #0b2a52; color: #ffffff !important; text-decoration: none !important;
            border: none; border-radius: 999px; padding: 10px 20px;
            font-size: 0.84rem; font-weight: 700; cursor: pointer; white-space: nowrap;
            box-shadow: 0 12px 24px -10px rgba(11, 42, 82, 0.55);
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .cb-btn-navy:hover { background: #164682; transform: translateY(-1px); }
        .cb-btn-outline {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--gp-surface); color: var(--gp-text) !important; text-decoration: none !important;
            border: 1.5px solid var(--gp-border-strong); border-radius: 999px; padding: 9px 18px;
            font-size: 0.84rem; font-weight: 700; cursor: pointer; white-space: nowrap;
            transition: all 0.15s ease;
        }
        .cb-btn-outline:hover { border-color: var(--gp-navy); background: var(--gp-mist); }

        /* CarBo-Style Centered Hero + 3-Device Visual Showcase (Desktop + 2 Angled iPhones) */
        .cb-hero { padding: 40px 0 28px; }
        .cb-hero-box {
            background: radial-gradient(ellipse 85% 60% at 50% 10%, rgba(11, 42, 82, 0.10) 0%, var(--gp-mist) 58%, var(--gp-bg) 100%);
            border: 1px solid var(--gp-border);
            border-radius: 34px;
            padding: 46px 36px 0;
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        .cb-hero-pills { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin: 18px 0 24px; }
        .cb-hero-pill {
            background: var(--gp-surface); border: 1px solid var(--gp-border);
            border-radius: 999px; padding: 6px 14px; font-size: 0.76rem; font-weight: 700; color: var(--gp-text);
            box-shadow: 0 6px 16px -10px rgba(11, 42, 82, 0.2);
        }
        .cb-hero h1 {
            font-size: clamp(2rem, 3.8vw, 3.2rem);
            font-weight: 800; line-height: 1.08; letter-spacing: -0.03em; margin: 0 auto 14px; max-width: 820px;
        }
        .cb-hero h1 span { color: #164682; }
        [data-theme="dark"] .cb-hero h1 span { color: #60a5fa; }
        .cb-hero p { font-size: 0.96rem; line-height: 1.62; color: var(--gp-muted); max-width: 680px; margin: 0 auto; }

        /* 3-Device Showcase Stage */
        .cb-devices {
            position: relative; max-width: 1020px; margin: 34px auto 0;
            display: flex; align-items: flex-end; justify-content: center;
            padding-top: 12px;
        }
        .cb-desk-frame {
            width: 72%; background: var(--gp-surface); border: 6px solid #e2e8f0; border-bottom: none;
            border-radius: 24px 24px 0 0; padding: 20px 24px 26px; text-align: left;
            box-shadow: 0 28px 60px -20px rgba(11, 42, 82, 0.28);
            position: relative; z-index: 2;
        }
        .cb-phone-frame {
            width: 230px; background: var(--gp-surface); border: 7px solid #0f172a; border-bottom: none;
            border-radius: 32px 32px 0 0; padding: 14px 14px 20px; text-align: left;
            box-shadow: 0 26px 50px -16px rgba(11, 42, 82, 0.35);
            position: relative; z-index: 4;
        }
        .cb-phone-left { margin-right: -46px; transform: rotate(-4deg) translateY(8px); }
        .cb-phone-right { margin-left: -46px; transform: rotate(4deg) translateY(14px); }
        .cb-phone-notch { width: 68px; height: 12px; background: #0f172a; border-radius: 999px; margin: 0 auto 12px; }
        .cb-mini-bars { display: flex; align-items: flex-end; gap: 8px; height: 92px; padding-top: 10px; }
        .cb-mini-bars span { flex: 1; background: linear-gradient(180deg, #0b2a52 0%, #164682 100%); border-radius: 6px 6px 2px 2px; }

        /* Visual Feature Demo Cards (Mini Desktop + Overlapping Mini iPhone like CarBo!) */
        .cb-demo-card {
            background: var(--gp-surface); border: 1px solid var(--gp-border);
            border-radius: 22px; overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex; flex-direction: column;
        }
        .cb-demo-card:hover { transform: translateY(-4px); box-shadow: var(--gp-shadow); }
        .cb-demo-stage {
            background: linear-gradient(180deg, var(--gp-mist) 0%, var(--gp-mist-2) 100%);
            padding: 18px 16px 0; height: 175px; position: relative; overflow: hidden;
            display: flex; align-items: flex-end; justify-content: center;
        }
        .cb-mini-web {
            width: 82%; height: 138px; background: #ffffff; border: 1px solid rgba(11,42,82,0.12);
            border-bottom: none; border-radius: 12px 12px 0 0; padding: 10px 12px;
            box-shadow: 0 10px 24px -12px rgba(11,42,82,0.22);
            position: relative; left: -14px;
        }
        .cb-mini-mob {
            width: 74px; height: 124px; background: #ffffff; border: 3px solid #0f172a;
            border-bottom: none; border-radius: 14px 14px 0 0; padding: 6px;
            box-shadow: 0 12px 26px -10px rgba(11,42,82,0.34);
            position: absolute; right: 16px; bottom: 0;
        }
        .cb-demo-body { padding: 20px; text-align: center; flex: 1; }
        .cb-demo-body h3 { font-size: 1rem; font-weight: 800; margin: 0 0 8px; color: var(--gp-text); }
        .cb-demo-body p { font-size: 0.81rem; color: var(--gp-muted); margin: 0; line-height: 1.55; }

        /* Circular Hub-and-Spoke Orbit Diagram ("À qui s'adresse SA Rent Car ?") */
        .cb-orbit-wrap {
            position: relative; max-width: 780px; height: 420px; margin: 10px auto 0;
            display: flex; align-items: center; justify-content: center;
        }
        .cb-orbit-ring {
            position: absolute; width: 320px; height: 320px; border-radius: 50%;
            border: 1.5px dashed rgba(11, 42, 82, 0.16);
        }
        .cb-orbit-ring-2 {
            position: absolute; width: 200px; height: 200px; border-radius: 50%;
            border: 1px solid rgba(11, 42, 82, 0.08);
        }
        .cb-orbit-center {
            position: relative; z-index: 3; background: #0b2a52; color: #ffffff;
            width: 126px; height: 126px; border-radius: 50%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            box-shadow: 0 20px 44px -14px rgba(11, 42, 82, 0.55);
            font-weight: 800; font-size: 0.86rem; text-align: center; padding: 10px;
        }
        .cb-orbit-node {
            position: absolute; z-index: 3; width: 175px; text-align: center;
            display: flex; flex-direction: column; align-items: center; gap: 8px;
        }
        .cb-orbit-ic {
            width: 56px; height: 56px; border-radius: 16px; background: var(--gp-surface);
            border: 1px solid var(--gp-border); box-shadow: var(--gp-shadow);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; color: #0b2a52;
        }
        .cb-orbit-node strong { font-size: 0.82rem; font-weight: 800; color: var(--gp-text); line-height: 1.25; }
        .cb-on-1 { top: 0; left: 50%; transform: translateX(-50%); }
        .cb-on-2 { top: 24%; right: 2%; }
        .cb-on-3 { bottom: 20%; right: 2%; }
        .cb-on-4 { bottom: 0; left: 50%; transform: translateX(-50%); }
        .cb-on-5 { bottom: 20%; left: 2%; }
        .cb-on-6 { top: 24%; left: 2%; }

        /* Floating Help Pill */
        .cb-help-fab {
            position: fixed; bottom: 22px; right: 22px; z-index: 1050;
            background: #0b2a52; color: #ffffff !important; text-decoration: none !important;
            padding: 12px 20px; border-radius: 999px; font-weight: 800; font-size: 0.84rem;
            box-shadow: 0 14px 32px -8px rgba(11, 42, 82, 0.6);
            display: inline-flex; align-items: center; gap: 8px;
        }
        .cb-help-fab:hover { background: #164682; }

        .cb-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-top: 26px; }
        @media (max-width: 991px) {
            .cb-phone-frame { display: none; }
            .cb-desk-frame { width: 100%; }
            .cb-orbit-wrap { height: auto; display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
            .cb-orbit-ring, .cb-orbit-ring-2, .cb-orbit-center { display: none; }
            .cb-orbit-node { position: static; transform: none; width: auto; }
        }
        .cb-stat {
            background: var(--gp-surface); border: 1px solid var(--gp-border);
            border-radius: 18px; padding: 16px 20px;
        }
        .cb-stat strong { display: block; font-size: 1.45rem; font-weight: 800; color: var(--gp-text); }
        .cb-stat span { font-size: 0.78rem; color: var(--gp-muted); font-weight: 600; }

        /* Section Typography */
        .cb-sec { padding: 56px 0; }
        .cb-sec-head { text-align: center; max-width: 720px; margin: 0 auto 32px; }
        .cb-sec-head h2 { font-size: clamp(1.6rem, 2.8vw, 2.3rem); font-weight: 800; letter-spacing: -0.025em; margin: 0 0 10px; }
        .cb-sec-head p { color: var(--gp-muted); font-size: 0.94rem; margin: 0; }

        /* CarBo Tabbed Core Modules */
        .cb-tabs { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-bottom: 28px; }
        .cb-tab-btn {
            border: 1.5px solid var(--gp-border-strong); background: var(--gp-surface); color: var(--gp-text);
            border-radius: 999px; padding: 10px 20px; font-size: 0.84rem; font-weight: 700; cursor: pointer;
            transition: all 0.16s ease;
        }
        .cb-tab-btn.active { background: #0b2a52; color: #ffffff; border-color: #0b2a52; box-shadow: 0 10px 22px -10px rgba(11, 42, 82, 0.55); }
        .cb-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .cb-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
        .cb-card {
            background: var(--gp-surface); border: 1px solid var(--gp-border);
            border-radius: 22px; padding: 24px; transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .cb-card:hover { transform: translateY(-3px); box-shadow: var(--gp-shadow); }
        .cb-ic {
            width: 44px; height: 44px; border-radius: 13px;
            background: var(--gp-mist); color: var(--gp-navy);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.1rem; margin-bottom: 14px;
        }
        .cb-card h3 { font-size: 1.02rem; font-weight: 800; margin: 0 0 8px; }
        .cb-card p { font-size: 0.84rem; color: var(--gp-muted); margin: 0; line-height: 1.58; }

        /* Value Contrast Banner (CarBo signature) */
        .cb-banner {
            background: linear-gradient(135deg, #071d3a 0%, #0b2a52 55%, #164682 100%);
            color: #ffffff; border-radius: 28px; padding: 40px 42px;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 24px;
            box-shadow: 0 26px 56px -20px rgba(11, 42, 82, 0.55);
        }
        .cb-banner h2 { font-size: clamp(1.4rem, 2.5vw, 2rem); font-weight: 800; margin: 0 0 8px; max-width: 660px; }
        .cb-banner p { margin: 0; color: #cbd5e1; font-size: 0.9rem; max-width: 620px; }

        /* Pricing */
        .cb-bill-toggle {
            display: inline-flex; background: var(--gp-mist); padding: 5px; border-radius: 999px; margin-top: 16px;
        }
        .cb-bill-btn {
            border: none; background: transparent; color: var(--gp-muted);
            padding: 8px 18px; border-radius: 999px; font-size: 0.82rem; font-weight: 700; cursor: pointer;
        }
        .cb-bill-btn.active { background: #0b2a52; color: #ffffff; }
        .cb-plan {
            background: var(--gp-surface); border: 1.5px solid var(--gp-border);
            border-radius: 24px; padding: 28px; display: flex; flex-direction: column; justify-content: space-between; position: relative;
        }
        .cb-plan.popular { border-color: #0b2a52; box-shadow: var(--gp-shadow); }
        .cb-plan-tag {
            position: absolute; top: -12px; right: 20px;
            background: #0b2a52; color: #ffffff; font-size: 0.7rem; font-weight: 800;
            padding: 4px 12px; border-radius: 999px; text-transform: uppercase;
        }
        .cb-plan ul { list-style: none; padding: 0; margin: 16px 0 22px; font-size: 0.84rem; color: var(--gp-muted); }
        .cb-plan ul li { margin-bottom: 8px; display: flex; align-items: start; gap: 8px; }
        .cb-plan ul li i { color: var(--gp-success); margin-top: 3px; }

        /* FAQ Accordion */
        .cb-faq-item {
            background: var(--gp-surface); border: 1px solid var(--gp-border);
            border-radius: 16px; margin-bottom: 10px; overflow: hidden;
        }
        .cb-faq-q {
            width: 100%; background: none; border: none; text-align: left; padding: 16px 20px;
            font-weight: 800; font-size: 0.92rem; color: var(--gp-text);
            display: flex; justify-content: space-between; align-items: center; cursor: pointer;
        }
        .cb-faq-a { display: none; padding: 0 20px 16px; font-size: 0.85rem; color: var(--gp-muted); line-height: 1.6; }
        .cb-faq-item.open .cb-faq-a { display: block; }

        /* Footer */
        .cb-footer {
            background: #0b2a52; color: #cbd5e1; margin-top: 40px; padding: 36px 0;
            font-size: 0.84rem;
        }
        .cb-footer a { color: #ffffff; text-decoration: none; font-weight: 600; }

        @media (max-width: 991px) {
            .cb-links { display: none; }
            .cb-hero-grid, .cb-grid-3, .cb-grid-4, .cb-stats { grid-template-columns: 1fr; }
            .cb-hero-box { padding: 28px 20px; }
            .cb-fb-1, .cb-fb-2, .cb-fb-3 { display: none; }
        }
        @media (max-width: 767px) {
            .cb-wrap { padding: 0 14px; }
            .cb-nav-outer { top: 8px; padding: 8px 12px 0; }
            .cb-nav { padding: 8px 12px; gap: 8px; }
            .cb-brand { font-size: 0.88rem; gap: 8px; }
            .cb-brand img { width: 30px; height: 30px; }
            .cb-btn-navy { padding: 8px 14px; font-size: 0.78rem; gap: 6px; }
            .cb-btn-outline { padding: 8px 12px; font-size: 0.78rem; }
            .cb-hero { padding: 22px 0 20px; }
            .cb-hero-box { border-radius: 24px; padding: 26px 16px 18px; }
            .cb-hero h1 { font-size: clamp(1.6rem, 6.8vw, 2.25rem); line-height: 1.14; }
            .cb-hero p { font-size: 0.88rem; }
            .cb-hero-pills { gap: 6px; margin: 14px 0 18px; }
            .cb-hero-pill { font-size: 0.72rem; padding: 5px 11px; }
            .cb-devices { margin-top: 20px; }
            .cb-desk-frame { padding: 14px 14px 18px; border-width: 4px; border-radius: 18px 18px 0 0; }
            .cb-sec { padding: 38px 0; }
            .cb-sec-head { margin-bottom: 24px; }
            .cb-card { padding: 18px; border-radius: 18px; }
            .cb-banner { padding: 24px 18px; border-radius: 22px; gap: 16px; }
            .cb-plan { padding: 22px 18px; border-radius: 20px; }
            .cb-tab-btn { padding: 8px 14px; font-size: 0.78rem; }
            .cb-bill-toggle { max-width: 100%; flex-wrap: wrap; justify-content: center; }
            .cb-bill-btn { padding: 7px 13px; font-size: 0.76rem; }
            .cb-faq-q { padding: 14px 16px; font-size: 0.86rem; gap: 10px; }
            .cb-faq-a { padding: 0 16px 14px; font-size: 0.82rem; }
            .cb-help-fab { bottom: 14px; right: 14px; padding: 10px 14px; font-size: 0.78rem; }
            .cb-footer { padding: 28px 0; }
        }
        @media (max-width: 420px) {
            .cb-wrap { padding: 0 10px; }
            .cb-nav-outer { padding: 8px 10px 0; }
            .cb-nav { padding: 7px 10px; gap: 6px; }
            .cb-brand { font-size: 0.80rem; gap: 6px; }
            .cb-brand img { width: 26px; height: 26px; }
            .cb-nav-actions { gap: 5px; }
            #saasThemeToggle { padding: 7px 9px !important; }
            .cb-btn-navy { padding: 7px 11px; font-size: 0.74rem; gap: 5px; }
            .cb-hero-box { padding: 22px 12px 16px; border-radius: 20px; }
            .cb-orbit-wrap { gap: 10px; }
        }
        @media (max-width: 340px) {
            .cb-orbit-wrap { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Top Floating Navbar -->
    <div class="cb-nav-outer">
        <nav class="cb-nav" aria-label="Navigation principale">
            <a href="/" class="cb-brand">
                <img src="/img/geoparc-logo.svg" alt="SA Rent Car">
                <span>SA Rent Car</span>
            </a>
            <div class="cb-links">
                <a href="/logiciel-gestion-flotte/">Modules</a>
                <a href="/tarifs/">Tarifs</a>
                <a href="/location-voiture/">Agences</a>
                <a href="/blog/">Blog</a>
                <a href="#faq">FAQ</a>
                <a href="#contact-society">Contact</a>
            </div>
            <div class="cb-nav-actions">
                <span class="d-none d-lg-inline-flex align-items-center" style="gap:6px; font-size:0.78rem; font-weight:700; margin-right:4px;">
                    <a href="/" style="color:var(--gp-navy);">FR</a>·<a href="/en/" style="color:var(--gp-muted);">EN</a>·<a href="/ar/" style="color:var(--gp-muted);">AR</a>
                </span>
                <button type="button" id="saasThemeToggle" class="cb-btn-outline" style="padding: 8px 12px;" title="Mode clair / sombre">
                    <i class="fa-solid fa-moon"></i>
                </button>
                <a href="/agences/geoparc/" class="cb-btn-outline d-none d-md-inline-flex">Démo Vitrine</a>
                <a href="<?php echo $isSaasOwner ? 'saas_dashboard.php' : ($isTenantUser ? 'index.php' : 'login.php'); ?>" rel="nofollow" class="cb-btn-navy">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <?php echo $isSaasOwner ? 'Owner Console' : ($isTenantUser ? 'Mon ERP' : 'Connexion'); ?>
                </a>
            </div>
        </nav>
    </div>

    <main class="cb-wrap">
        <!-- 1. CARBO-STYLE CENTERED HERO + 3-DEVICE VISUAL DEMONSTRATION -->
        <section class="cb-hero">
            <div class="cb-hero-box">
                <h1>Logiciel de gestion pour <span>agence de location</span> de voitures</h1>
                <p>
                    <strong>SA Rent Car</strong> vous offre un contrôle opérationnel complet : ERP multi-agences, gestion de flotte, réservations anti-doublon, contrats PDF avec signature électronique, site vitrine de réservation et application mobile iOS/Android avec scan Permis &amp; CIN.
                </p>

                <div class="cb-hero-pills">
                    <a href="/site-reservation-location-voiture/" class="cb-hero-pill" style="text-decoration:none;color:inherit;">Site Vitrine &amp; Réservation</a>
                    <a href="/application-mobile-location-voiture/" class="cb-hero-pill" style="text-decoration:none;color:inherit;">App Mobile iOS &amp; Android</a>
                    <a href="/logiciel-gestion-flotte/" class="cb-hero-pill" style="text-decoration:none;color:inherit;">ERP Multi-Agences</a>
                    <a href="/contrat-location-voiture-pdf-signature/" class="cb-hero-pill" style="text-decoration:none;color:inherit;">Contrats PDF &amp; E-Signature</a>
                    <a href="/inspection-degats-ia/" class="cb-hero-pill" style="text-decoration:none;color:inherit;">Inspection Dégâts IA</a>
                </div>

                <div class="d-flex flex-wrap justify-content-center align-items-center" style="gap: 12px;">
                    <a href="#pay-service" class="cb-btn-navy" style="padding: 12px 26px;"><i class="fa-solid fa-bolt"></i> Activer mon agence</a>
                    <a href="/tarifs/" class="cb-btn-outline" style="padding: 11px 22px;"><i class="fa-solid fa-tags" style="color:var(--gp-navy);"></i> Voir les Tarifs</a>
                    <a href="/agences/geoparc/" class="cb-btn-outline" style="padding: 11px 22px;"><i class="fa-solid fa-globe"></i> Voir la Démo Live</a>
                </div>

                <!-- 3-Device Visual Mockup Stage (Left iPhone + Center ERP Dashboard + Right iPhone) -->
                <div class="cb-devices">
                    <!-- Left iPhone: Mobile Car Search & 3D Car -->
                    <div class="cb-phone-frame cb-phone-left">
                        <div class="cb-phone-notch"></div>
                        <div style="font-weight:900; font-size:0.82rem; color:#0b2a52; text-align:center; margin-bottom:8px;">SA RENT CAR</div>
                        <div style="background:#f2f5fa; border-radius:10px; padding:8px; font-size:0.68rem; color:#475569; margin-bottom:6px;">
                            <div style="font-weight:700; color:#0b2a52;">Agence : Tétouan</div>
                            <div>Catégorie : SUV / Berline</div>
                        </div>
                        <div style="background:#0b2a52; color:#fff; text-align:center; border-radius:8px; padding:6px; font-size:0.7rem; font-weight:700; margin-bottom:8px;">Trouver un véhicule</div>
                        <img src="img/hero-car-topdown.png" alt="Mobile Fleet" style="width:100%; height:64px; object-fit:contain;">
                    </div>

                    <!-- Center Desktop: SA Rent Car ERP Dashboard -->
                    <div class="cb-desk-frame">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center" style="gap:8px;">
                                <img src="img/geoparc-logo.svg" alt="" style="width:24px;height:24px;">
                                <strong style="font-size:0.9rem; color:#0b2a52;">SA Rent Car · Tableau de Bord ERP</strong>
                            </div>
                            <span style="font-size:0.7rem; font-weight:700; background:#dcfce7; color:#166534; padding:3px 10px; border-radius:999px;">● SYNCHRONISÉ</span>
                        </div>
                        <div class="row mb-3" style="row-gap:8px;">
                            <div class="col-4"><div class="p-2 rounded" style="background:#f2f5fa;"><div style="font-size:0.66rem; color:#64748b;">Agences SaaS</div><strong style="font-size:1.05rem; color:#0b2a52;"><?php echo $totalTenants; ?>+</strong></div></div>
                            <div class="col-4"><div class="p-2 rounded" style="background:#f2f5fa;"><div style="font-size:0.66rem; color:#64748b;">Véhicules Parc</div><strong style="font-size:1.05rem; color:#0b2a52;"><?php echo $totalVehicles; ?>+</strong></div></div>
                            <div class="col-4"><div class="p-2 rounded" style="background:#f2f5fa;"><div style="font-size:0.66rem; color:#64748b;">Contrats PDF</div><strong style="font-size:1.05rem; color:#0b2a52;"><?php echo $totalContracts; ?>+</strong></div></div>
                        </div>
                        <div style="font-size:0.72rem; font-weight:800; color:#0b2a52; margin-bottom:4px;">Activité Réservations &amp; Revenus (MAD)</div>
                        <div class="cb-mini-bars">
                            <span style="height:68%;"></span><span style="height:52%;"></span><span style="height:82%;"></span>
                            <span style="height:64%;"></span><span style="height:94%;"></span><span style="height:76%;"></span>
                            <span style="height:88%;"></span><span style="height:58%;"></span><span style="height:98%;"></span>
                            <span style="height:72%;"></span><span style="height:84%;"></span><span style="height:92%;"></span>
                        </div>
                    </div>

                    <!-- Right iPhone: Scan CIN Marocaine -> Auto Contrat -->
                    <div class="cb-phone-frame cb-phone-right">
                        <div class="cb-phone-notch"></div>
                        <div style="font-weight:900; font-size:0.78rem; color:#0b2a52; text-align:center; margin-bottom:8px;">Scan CIN → Contrat</div>
                        <div style="background:#f2f5fa; border:1px dashed #164682; border-radius:10px; padding:8px; font-size:0.65rem; color:#0b2a52; margin-bottom:6px;">
                            <strong>IDMAR···X436763</strong><br>
                            Nom : ALAOUI<br>
                            CIN &amp; Adresse : Auto ✓
                        </div>
                        <div style="background:#0b2a52; color:#fff; text-align:center; border-radius:8px; padding:6px; font-size:0.68rem; font-weight:700;">Créer Contrat PDF</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. VISUAL FEATURE DEMONSTRATION GALLERY (Web + Mobile Mockups on Every Card!) -->
        <section class="cb-sec" id="modules">
            <div class="cb-sec-head">
                <h2>Démonstration Visuelle des Modules Clés</h2>
                <p>Chaque fonctionnalité est synchronisée entre votre Site Vitrine, votre ERP Web et votre Application Mobile iOS/Android.</p>
            </div>

            <div class="cb-grid-4">
                <!-- Demo 1 -->
                <div class="cb-demo-card">
                    <div class="cb-demo-stage">
                        <div class="cb-mini-web">
                            <div style="font-size:0.62rem; font-weight:800; color:#0b2a52; margin-bottom:6px;">Site Vitrine 3D</div>
                            <img src="img/hero-car-topdown.png" alt="" style="width:76%; height:54px; object-fit:contain; display:block; margin:4px auto;">
                            <div style="height:8px; width:55%; background:#0b2a52; border-radius:999px; margin:6px auto 0;"></div>
                        </div>
                        <div class="cb-mini-mob">
                            <div style="height:6px; width:24px; background:#0f172a; border-radius:99px; margin:0 auto 6px;"></div>
                            <img src="img/hero-car-topdown.png" alt="" style="width:100%; height:36px; object-fit:contain;">
                            <div style="height:10px; background:#0b2a52; border-radius:4px; margin-top:8px;"></div>
                        </div>
                    </div>
                    <div class="cb-demo-body">
                        <h3>Site Vitrine &amp; Filtres</h3>
                        <p>Vos clients filtrent par agence, catégorie, carburant et dates en temps réel sur un showroom 3D moderne.</p>
                    </div>
                </div>

                <!-- Demo 2 -->
                <div class="cb-demo-card">
                    <div class="cb-demo-stage">
                        <div class="cb-mini-web">
                            <div style="font-size:0.62rem; font-weight:800; color:#0b2a52; margin-bottom:6px;">Réservation 24/7</div>
                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:4px; margin-bottom:6px;">
                                <div style="background:#f2f5fa; height:22px; border-radius:5px; font-size:0.55rem; padding:4px; color:#0b2a52;">Départ ✓</div>
                                <div style="background:#f2f5fa; height:22px; border-radius:5px; font-size:0.55rem; padding:4px; color:#0b2a52;">Retour ✓</div>
                            </div>
                            <div style="background:#fee2e2; color:#b91c1c; font-size:0.54rem; font-weight:700; padding:3px 6px; border-radius:4px;">Dates réservées : Hors service</div>
                        </div>
                        <div class="cb-mini-mob">
                            <div style="height:6px; width:24px; background:#0f172a; border-radius:99px; margin:0 auto 6px;"></div>
                            <div style="background:#dcfce7; color:#166534; font-size:0.5rem; font-weight:800; padding:4px; border-radius:4px; text-align:center;">Voucher #VCH</div>
                            <div style="height:6px; background:#e2e8f0; border-radius:4px; margin-top:6px;"></div>
                            <div style="height:12px; background:#0b2a52; border-radius:4px; margin-top:8px;"></div>
                        </div>
                    </div>
                    <div class="cb-demo-body">
                        <h3>Réservation &amp; Anti-Doublon</h3>
                        <p>Notification immédiate à l'agence et blocage automatique des dates déjà réservées sur chaque véhicule.</p>
                    </div>
                </div>

                <!-- Demo 3 -->
                <div class="cb-demo-card">
                    <div class="cb-demo-stage">
                        <div class="cb-mini-web">
                            <div style="font-size:0.62rem; font-weight:800; color:#0b2a52; margin-bottom:6px;">Contrat Auto CNIE</div>
                            <div style="background:#f2f5fa; border:1px dashed #0b2a52; border-radius:6px; padding:6px; font-size:0.54rem; color:#0b2a52;">
                                <strong>IDMAR···X436763</strong><br>Client + Contrat générés
                            </div>
                        </div>
                        <div class="cb-mini-mob">
                            <div style="height:6px; width:24px; background:#0f172a; border-radius:99px; margin:0 auto 6px;"></div>
                            <div style="background:#0b2a52; color:#fff; font-size:0.48rem; padding:5px; border-radius:5px; text-align:center;">📷 Scan CIN</div>
                            <div style="height:6px; background:#cbd5e1; border-radius:4px; margin-top:6px;"></div>
                            <div style="height:6px; background:#cbd5e1; border-radius:4px; margin-top:4px;"></div>
                        </div>
                    </div>
                    <div class="cb-demo-body">
                        <h3>Scan CIN → Contrat Auto</h3>
                        <p>Scannez le verso de la Carte Nationale Marocaine (MRZ) sur mobile : le contrat se crée automatiquement.</p>
                    </div>
                </div>

                <!-- Demo 4 -->
                <div class="cb-demo-card">
                    <div class="cb-demo-stage">
                        <div class="cb-mini-web">
                            <div style="font-size:0.62rem; font-weight:800; color:#0b2a52; margin-bottom:6px;">Permis Recto / Verso</div>
                            <div style="display:flex; gap:5px;">
                                <div style="flex:1; height:42px; background:#e7eef8; border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:0.55rem; font-weight:700; color:#0b2a52;">RECTO</div>
                                <div style="flex:1; height:42px; background:#e7eef8; border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:0.55rem; font-weight:700; color:#0b2a52;">VERSO</div>
                            </div>
                            <div style="font-size:0.52rem; color:#059669; font-weight:700; margin-top:6px;">Export ZIP / CSV / JSON ✓</div>
                        </div>
                        <div class="cb-mini-mob">
                            <div style="height:6px; width:24px; background:#0f172a; border-radius:99px; margin:0 auto 6px;"></div>
                            <div style="height:32px; background:#e7eef8; border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:0.52rem; color:#0b2a52; font-weight:800;">Permis ✓</div>
                            <div style="height:10px; background:#0b2a52; border-radius:4px; margin-top:8px;"></div>
                        </div>
                    </div>
                    <div class="cb-demo-body">
                        <h3>Scan &amp; Export Permis</h3>
                        <p>Capture caméra ou import du permis avec lecture OCR et archivage privé téléchargeable en ZIP.</p>
                    </div>
                </div>

                <!-- Demo 5 -->
                <div class="cb-demo-card">
                    <div class="cb-demo-stage">
                        <div class="cb-mini-web">
                            <div style="font-size:0.62rem; font-weight:800; color:#0b2a52; margin-bottom:6px;">Espace Commercial</div>
                            <div style="background:#eff6ff; border:1px solid #93c5fd; border-radius:6px; padding:5px; font-size:0.52rem; color:#0b2a52;">
                                <strong>🔔 Nouveau Client Web</strong><br>Premier arrivé, premier servi
                            </div>
                        </div>
                        <div class="cb-mini-mob">
                            <div style="height:6px; width:24px; background:#0f172a; border-radius:99px; margin:0 auto 6px;"></div>
                            <div style="background:#0b2a52; color:#fff; font-size:0.48rem; padding:5px; border-radius:5px; text-align:center;">Prendre Lead</div>
                            <div style="font-size:0.46rem; color:#059669; text-align:center; margin-top:5px; font-weight:700;">Portefeuille privé</div>
                        </div>
                    </div>
                    <div class="cb-demo-body">
                        <h3>Rôle Commercial &amp; Leads</h3>
                        <p>Portefeuille clients strictement isolé par commercial + prise en charge instantanée des nouveaux inscrits web.</p>
                    </div>
                </div>

                <!-- Demo 6 -->
                <div class="cb-demo-card">
                    <div class="cb-demo-stage">
                        <div class="cb-mini-web">
                            <div style="font-size:0.62rem; font-weight:800; color:#0b2a52; margin-bottom:6px;">Contrat PDF &amp; E-Sign</div>
                            <div style="height:8px; width:75%; background:#e2e8f0; border-radius:4px; margin-bottom:5px;"></div>
                            <div style="height:8px; width:60%; background:#e2e8f0; border-radius:4px; margin-bottom:8px;"></div>
                            <div style="border-bottom:1.5px solid #0b2a52; width:55%; font-style:italic; font-size:0.6rem; color:#0b2a52;">Signé électroniquement</div>
                        </div>
                        <div class="cb-mini-mob">
                            <div style="height:6px; width:24px; background:#0f172a; border-radius:99px; margin:0 auto 6px;"></div>
                            <div style="border:1px dashed #0b2a52; height:32px; border-radius:5px; display:flex; align-items:center; justify-content:center; font-size:0.5rem; color:#0b2a52;">✍️ Signer</div>
                            <div style="height:10px; background:#059669; border-radius:4px; margin-top:8px;"></div>
                        </div>
                    </div>
                    <div class="cb-demo-body">
                        <h3>Contrats PDF &amp; E-Signature</h3>
                        <p>Envoyez un lien de signature à distance au client et imprimez contrats, devis, factures et CGL personnalisés.</p>
                    </div>
                </div>

                <!-- Demo 7 -->
                <div class="cb-demo-card">
                    <div class="cb-demo-stage">
                        <div class="cb-mini-web">
                            <div style="font-size:0.62rem; font-weight:800; color:#0b2a52; margin-bottom:6px;">Parc &amp; Alertes</div>
                            <div style="background:#fef3c7; color:#92400e; font-size:0.52rem; font-weight:700; padding:4px 6px; border-radius:5px; margin-bottom:4px;">⚠ Vidange à 500 km</div>
                            <div style="background:#dcfce7; color:#166534; font-size:0.52rem; font-weight:700; padding:4px 6px; border-radius:5px;">✓ Assurance valide</div>
                        </div>
                        <div class="cb-mini-mob">
                            <div style="height:6px; width:24px; background:#0f172a; border-radius:99px; margin:0 auto 6px;"></div>
                            <div style="font-size:0.5rem; font-weight:800; color:#0b2a52; text-align:center;">24 Véhicules</div>
                            <div style="height:10px; background:#0b2a52; border-radius:4px; margin-top:10px;"></div>
                        </div>
                    </div>
                    <div class="cb-demo-body">
                        <h3>Flotte &amp; Maintenance</h3>
                        <p>Suivi kilométrique, vidanges, chaîne de distribution, visites techniques, assurances et sinistres.</p>
                    </div>
                </div>

                <!-- Demo 8 -->
                <div class="cb-demo-card">
                    <div class="cb-demo-stage">
                        <div class="cb-mini-web">
                            <div style="font-size:0.62rem; font-weight:800; color:#0b2a52; margin-bottom:6px;">Analytics &amp; ROI</div>
                            <div style="display:flex; align-items:flex-end; gap:5px; height:48px;">
                                <span style="flex:1; height:45%; background:#93c5fd; border-radius:3px;"></span>
                                <span style="flex:1; height:72%; background:#164682; border-radius:3px;"></span>
                                <span style="flex:1; height:58%; background:#93c5fd; border-radius:3px;"></span>
                                <span style="flex:1; height:95%; background:#0b2a52; border-radius:3px;"></span>
                            </div>
                        </div>
                        <div class="cb-mini-mob">
                            <div style="height:6px; width:24px; background:#0f172a; border-radius:99px; margin:0 auto 6px;"></div>
                            <div style="font-size:0.52rem; font-weight:900; color:#059669; text-align:center;">+28% ROI</div>
                            <div style="height:24px; background:#e7eef8; border-radius:5px; margin-top:6px;"></div>
                        </div>
                    </div>
                    <div class="cb-demo-body">
                        <h3>Rentabilité &amp; Encaissements</h3>
                        <p>Visualisez revenus, dépenses et bénéfice net par voiture avec graphiques dédiés à chaque rôle.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. CIRCULAR HUB-AND-SPOKE ORBIT ("À qui s'adresse SA Rent Car ?", CarBo Style) -->
        <section class="cb-sec" id="pour-qui" style="padding-top: 10px;">
            <div class="cb-sec-head">
                <h2>À qui s'adresse SA Rent Car ?</h2>
                <p>Une plateforme modulaire conçue pour tous les acteurs de la location automobile.</p>
            </div>
            <div class="cb-orbit-wrap">
                <div class="cb-orbit-ring"></div>
                <div class="cb-orbit-ring-2"></div>
                <div class="cb-orbit-center">
                    <img src="img/geoparc-logo.svg" alt="SA Rent Car" style="width:36px;height:36px;margin-bottom:4px;background:#fff;border-radius:10px;padding:3px;">
                    <span>SA Rent Car</span>
                </div>
                <div class="cb-orbit-node cb-on-1"><div class="cb-orbit-ic"><i class="fa-solid fa-car-side"></i></div><strong>Agences de Location Locales</strong></div>
                <div class="cb-orbit-node cb-on-2"><div class="cb-orbit-ic"><i class="fa-solid fa-building-user"></i></div><strong>Réseaux Multi-Agences</strong></div>
                <div class="cb-orbit-node cb-on-3"><div class="cb-orbit-ic"><i class="fa-solid fa-briefcase"></i></div><strong>Gestion Flotte Entreprise</strong></div>
                <div class="cb-orbit-node cb-on-4"><div class="cb-orbit-ic"><i class="fa-solid fa-suitcase-rolling"></i></div><strong>Agences de Voyage &amp; Tourisme</strong></div>
                <div class="cb-orbit-node cb-on-5"><div class="cb-orbit-ic"><i class="fa-solid fa-plane-arrival"></i></div><strong>Transferts Aéroport &amp; Hôtel</strong></div>
                <div class="cb-orbit-node cb-on-6"><div class="cb-orbit-ic"><i class="fa-solid fa-gem"></i></div><strong>Location Prestige &amp; VIP</strong></div>
            </div>
        </section>

        <!-- 4. VALUE BANNER (CarBo Contrast Block) -->
        <section class="cb-sec" style="padding-top: 10px;">
            <div class="cb-banner">
                <div>
                    <h2>Développer un ERP + Site Vitrine + App Mobile sur mesure coûte +150 000 MAD.</h2>
                    <p>Lancez votre plateforme SA Rent Car complète dès aujourd'hui avec un abonnement clair, sans commission sur vos locations et avec support inclus.</p>
                </div>
                <a href="#pay-service" class="cb-btn-outline" style="background:#ffffff; color:#0b2a52 !important; border-color:#ffffff; padding: 13px 24px;">
                    <i class="fa-solid fa-bolt"></i> Activer Maintenant
                </a>
            </div>
        </section>

        <!-- 5. 3 EASY STEPS + SECURITY -->
        <section class="cb-sec" style="padding-top: 10px;">
            <div class="cb-sec-head">
                <h2>3 Étapes Simples pour Lancer Votre Agence</h2>
            </div>
            <div class="cb-grid-3 mb-5">
                <div class="cb-card">
                    <div class="cb-ic" style="font-weight:900;">01</div>
                    <h3>Choisissez &amp; Réglez votre Plan</h3>
                    <p>Sélectionnez la formule adaptée à votre flotte et envoyez votre justificatif de paiement ci-dessous.</p>
                </div>
                <div class="cb-card">
                    <div class="cb-ic" style="font-weight:900;">02</div>
                    <h3>Personnalisez votre Espace</h3>
                    <p>Ajoutez votre logo, vos agences sur la carte, vos véhicules, vos CGL et vos comptes commerciaux.</p>
                </div>
                <div class="cb-card">
                    <div class="cb-ic" style="font-weight:900;">03</div>
                    <h3>Encaissez &amp; Développez</h3>
                    <p>Recevez vos réservations web 24/7, scannez les CIN/Permis sur mobile et signez vos contrats en ligne.</p>
                </div>
            </div>
        </section>

        <!-- 6. LIVE PRICING PLANS -->
        <section class="cb-sec" id="tarifs" style="padding-top: 0;">
            <div class="cb-sec-head">
                <h2>Des Abonnements Transparents</h2>
                <p>Aucune commission sur vos locations. Évoluez librement selon la taille de votre parc.</p>
                <div class="cb-bill-toggle">
                    <button type="button" class="cb-bill-btn active" id="billMonthly">Mensuel</button>
                    <button type="button" class="cb-bill-btn" id="billYearly">Annuel (-17%)</button>
                </div>
            </div>
            <div class="cb-grid-3">
                <?php foreach ($plans as $p):
                    $isPro = ($p['code'] === 'pro');
                    $feats = array_filter(array_map('trim', explode("\n", (string)$p['features'])));
                ?>
                <div class="cb-plan <?php echo $isPro ? 'popular' : ''; ?>">
                    <?php if ($isPro): ?><span class="cb-plan-tag">Populaire</span><?php endif; ?>
                    <div>
                        <h3 style="font-size:1.2rem; font-weight:800; margin:0 0 6px;"><?php echo e($p['name']); ?></h3>
                        <p class="text-muted mb-3" style="font-size:0.84rem;"><?php echo e($p['description']); ?></p>
                        <div style="font-size:2rem; font-weight:800;" class="js-plan-price"
                             data-m="<?php echo number_format((float)$p['price_monthly'], 0, ',', ' '); ?>"
                             data-y="<?php echo number_format((float)$p['price_yearly'], 0, ',', ' '); ?>">
                            <?php echo number_format((float)$p['price_monthly'], 0, ',', ' '); ?> <small style="font-size:0.82rem; color:var(--gp-muted);">MAD / mois</small>
                        </div>
                        <ul>
                            <?php foreach ($feats as $f): ?>
                                <li><i class="fa-solid fa-circle-check"></i><span><?php echo e($f); ?></span></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <a href="#pay-service" onclick="gpSelectPlanForPay(<?php echo (int)$p['id']; ?>)" class="<?php echo $isPro ? 'cb-btn-navy' : 'cb-btn-outline'; ?> justify-content-center w-100">
                        Souscrire &amp; Payer <?php echo e($p['name']); ?>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- 7. PAY SERVICE & ACTIVATE (LIVE CONNECTED TO OWNER DASHBOARD) -->
        <section class="cb-sec" id="pay-service" style="padding-top: 10px;">
            <div class="cb-sec-head">
                <h2>Payer &amp; Activer Votre Service SaaS</h2>
                <p>Effectuez votre règlement et joignez votre justificatif — transmis instantanément au tableau de bord du propriétaire SaaS.</p>
            </div>
            <div class="row" style="row-gap: 20px;">
                <div class="col-lg-5">
                    <div class="cb-card h-100">
                        <div class="d-flex align-items-center mb-3" style="gap: 10px;">
                            <div class="cb-ic mb-0"><i class="fa-solid fa-building-columns"></i></div>
                            <div>
                                <h3 style="margin:0;">Coordonnées Bancaires</h3>
                                <small class="text-muted"><?php echo e($saasCompany['company_name']); ?> (<?php echo e($saasCompany['legal_form']); ?>)</small>
                            </div>
                        </div>
                        <div class="p-3 rounded mb-3" style="background: var(--gp-mist); border: 1px solid var(--gp-border); font-size: 0.84rem;">
                            <div class="mb-2"><strong>Banque :</strong> <?php echo e($saasCompany['bank_name']); ?></div>
                            <div class="mb-2"><strong>RIB :</strong> <code style="color:var(--gp-navy); font-weight:800;"><?php echo e($saasCompany['rib']); ?></code></div>
                            <div><strong>IBAN / SWIFT :</strong> <span class="text-muted"><?php echo e($saasCompany['iban_swift']); ?></span></div>
                        </div>
                        <p style="font-size: 0.84rem; color: var(--gp-muted); line-height: 1.6;"><?php echo e($saasCompany['payment_note']); ?></p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="cb-card h-100">
                        <h3 class="mb-3"><i class="fa-solid fa-receipt mr-2" style="color:var(--gp-navy);"></i>Transmettre votre commande &amp; reçu</h3>
                        <form id="saasPayForm" enctype="multipart/form-data" onsubmit="return gpSubmitSaasPay(event)">
                            <input type="hidden" name="action" value="submit_payment">
                            <input type="hidden" name="_csrf" value="<?php echo e(gp_csrf_token()); ?>">
                            <div class="row">
                                <div class="col-md-6 mb-2"><label style="font-size:0.76rem; font-weight:700;">Nom de votre agence *</label><input required name="agency_name" class="form-control" placeholder="Ex: Atlas Prestige Cars"></div>
                                <div class="col-md-6 mb-2"><label style="font-size:0.76rem; font-weight:700;">Votre nom complet *</label><input required name="contact_name" class="form-control" placeholder="Ex: Karim Bennani"></div>
                                <div class="col-md-6 mb-2"><label style="font-size:0.76rem; font-weight:700;">Téléphone / WhatsApp *</label><input required name="phone" class="form-control" placeholder="+212 6 XX XX XX XX"></div>
                                <div class="col-md-6 mb-2"><label style="font-size:0.76rem; font-weight:700;">Email professionnel *</label><input required type="email" name="email" class="form-control" placeholder="contact@votreagence.ma"></div>
                                <div class="col-md-4 mb-2">
                                    <label style="font-size:0.76rem; font-weight:700;">Plan choisi *</label>
                                    <select name="plan_id" id="saasPayPlanId" class="form-control">
                                        <?php foreach ($plans as $p): ?>
                                            <option value="<?php echo (int)$p['id']; ?>"><?php echo e($p['name']); ?> (<?php echo number_format((float)$p['price_monthly'], 0, ',', ' '); ?> MAD/m)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label style="font-size:0.76rem; font-weight:700;">Cycle</label>
                                    <select name="billing_cycle" class="form-control">
                                        <option value="monthly">Mensuel</option>
                                        <option value="yearly">Annuel (-17%)</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label style="font-size:0.76rem; font-weight:700;">Mode de paiement</label>
                                    <select name="payment_method" class="form-control">
                                        <option value="Virement Bancaire">Virement Bancaire</option>
                                        <option value="Wafacash / CashPlus">Wafacash / CashPlus</option>
                                        <option value="CMI / Carte">CMI / Carte Bancaire</option>
                                        <option value="Chèque / Espèce">Chèque / Espèce</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2"><label style="font-size:0.76rem; font-weight:700;">Ville</label><input name="city" class="form-control" placeholder="Tétouan, Tanger, Casablanca..."></div>
                                <div class="col-md-6 mb-2"><label style="font-size:0.76rem; font-weight:700;">Reçu de paiement (JPG, PNG, PDF)</label><input type="file" name="receipt" accept="image/*,application/pdf" class="form-control"></div>
                                <div class="col-12 mb-3"><label style="font-size:0.76rem; font-weight:700;">Note (optionnel)</label><input name="message" class="form-control" placeholder="Nombre de véhicules, domaine souhaité..."></div>
                            </div>
                            <div id="saasPayMsg" class="mb-2" style="display:none; font-size:0.84rem; padding:10px 14px; border-radius:10px;"></div>
                            <button type="submit" class="cb-btn-navy w-100 justify-content-center"><i class="fa-solid fa-paper-plane"></i> Envoyer au Propriétaire SaaS</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- 8. FAQ ACCORDION (CarBo Signature) -->
        <section class="cb-sec" id="faq" style="padding-top: 10px;">
            <div class="cb-sec-head">
                <h2>Questions Fréquentes</h2>
            </div>
            <div style="max-width: 820px; margin: 0 auto;">
                <div class="cb-faq-item open">
                    <button type="button" class="cb-faq-q" onclick="this.parentElement.classList.toggle('open')">Qu'est-ce que SA Rent Car SaaS ? <i class="fa-solid fa-chevron-down"></i></button>
                    <div class="cb-faq-a">SA Rent Car SaaS est une plateforme cloud complète dédiée aux agences de location de voitures : ERP interne (flotte, contrats PDF, factures, entretiens, commerciaux), site vitrine de réservation connecté et application mobile iOS/Android avec scan Permis &amp; CIN Marocaine.</div>
                </div>
                <div class="cb-faq-item">
                    <button type="button" class="cb-faq-q" onclick="this.parentElement.classList.toggle('open')">Les données de mon agence sont-elles privées et séparées ? <i class="fa-solid fa-chevron-down"></i></button>
                    <div class="cb-faq-a">Oui. Chaque agence (tenant) est strictement isolée par son identifiant unique. De plus, chaque Commercial ne voit que son propre portefeuille clients, et tous les scans de permis/CIN sont protégés par authentification.</div>
                </div>
                <div class="cb-faq-item">
                    <button type="button" class="cb-faq-q" onclick="this.parentElement.classList.toggle('open')">Puis-je avoir mon site vitrine sur mon propre nom de domaine ? <i class="fa-solid fa-chevron-down"></i></button>
                    <div class="cb-faq-a">Absolument ! Chaque agence dispose déjà d'un lien vitrine inclus, et peut commander le package Code Source Site Vitrine (option extra) pour l'héberger sur son propre domaine tout en restant connecté en temps réel à sa base SA Rent Car.</div>
                </div>
                <div class="cb-faq-item">
                    <button type="button" class="cb-faq-q" onclick="this.parentElement.classList.toggle('open')">Comment fonctionne l'activation après paiement ? <i class="fa-solid fa-chevron-down"></i></button>
                    <div class="cb-faq-a">Une fois votre virement effectué et votre reçu envoyé via le formulaire ci-dessus, le propriétaire SaaS reçoit immédiatement votre demande dans son tableau de bord et active votre espace agence sous 15 minutes.</div>
                </div>
            </div>
        </section>

        <!-- 9. SOCIETY INFO, DIRECT CALL & CALLBACK -->
        <section class="cb-sec" id="contact-society" style="padding-top: 10px;">
            <div class="cb-sec-head">
                <h2>Notre Société, Appels &amp; Support Direct</h2>
                <p>Appelez-nous directement, écrivez-nous sur WhatsApp ou demandez un rappel commercial.</p>
            </div>
            <div class="row" style="row-gap: 20px;">
                <div class="col-lg-6">
                    <div class="cb-card h-100">
                        <h3><?php echo e($saasCompany['company_name']); ?> <span class="badge badge-light ml-1"><?php echo e($saasCompany['legal_form']); ?></span></h3>
                        <p class="mb-3"><?php echo e($saasCompany['tagline']); ?></p>
                        <div class="d-flex flex-wrap mb-3" style="gap: 8px;">
                            <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $saasCompany['phone'])); ?>" class="cb-btn-navy"><i class="fa-solid fa-phone"></i> <?php echo e($saasCompany['phone']); ?></a>
                            <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $saasCompany['whatsapp'])); ?>" target="_blank" class="cb-btn-outline"><i class="fa-brands fa-whatsapp text-success"></i> WhatsApp</a>
                            <a href="mailto:<?php echo e($saasCompany['email']); ?>" class="cb-btn-outline"><i class="fa-regular fa-envelope"></i> <?php echo e($saasCompany['email']); ?></a>
                        </div>
                        <div class="p-3 rounded" style="background: var(--gp-mist); border: 1px solid var(--gp-border); font-size: 0.82rem; line-height: 1.75;">
                            <div><strong>Siège :</strong> <?php echo e($saasCompany['address']); ?></div>
                            <div><strong>Horaires :</strong> <?php echo e($saasCompany['support_hours']); ?></div>
                            <hr style="margin:8px 0; border-color:var(--gp-border);">
                            <div class="row">
                                <div class="col-6"><strong>ICE :</strong> <?php echo e($saasCompany['ice']); ?></div>
                                <div class="col-6"><strong>RC :</strong> <?php echo e($saasCompany['rc']); ?></div>
                                <div class="col-6"><strong>IF :</strong> <?php echo e($saasCompany['if_fiscal']); ?></div>
                                <div class="col-6"><strong>Patente :</strong> <?php echo e($saasCompany['patente']); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="cb-card h-100">
                        <h3 class="mb-3"><i class="fa-solid fa-headset mr-2" style="color:var(--gp-navy);"></i>Demander un Rappel Téléphonique</h3>
                        <form id="saasCallbackForm" onsubmit="return gpSubmitSaasCallback(event)">
                            <input type="hidden" name="action" value="submit_callback">
                            <input type="hidden" name="_csrf" value="<?php echo e(gp_csrf_token()); ?>">
                            <div class="row">
                                <div class="col-md-6 mb-2"><label style="font-size:0.76rem; font-weight:700;">Votre nom *</label><input required name="contact_name" class="form-control" placeholder="Nom & Prénom"></div>
                                <div class="col-md-6 mb-2"><label style="font-size:0.76rem; font-weight:700;">Téléphone *</label><input required name="phone" class="form-control" placeholder="+212 6 XX XX XX XX"></div>
                                <div class="col-md-6 mb-2"><label style="font-size:0.76rem; font-weight:700;">Agence / Société</label><input name="agency_name" class="form-control" placeholder="Nom de votre agence"></div>
                                <div class="col-md-6 mb-2"><label style="font-size:0.76rem; font-weight:700;">Email</label><input type="email" name="email" class="form-control" placeholder="email@agence.ma"></div>
                                <div class="col-12 mb-3"><label style="font-size:0.76rem; font-weight:700;">Message / Créneau souhaité</label><textarea name="message" rows="2" class="form-control" placeholder="Ex: Je souhaite une démo complète..."></textarea></div>
                            </div>
                            <div id="saasCallbackMsg" class="mb-2" style="display:none; font-size:0.84rem; padding:10px 14px; border-radius:10px;"></div>
                            <button type="submit" class="cb-btn-navy w-100 justify-content-center"><i class="fa-solid fa-phone-volume"></i> Demander à être rappelé</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="cb-footer">
        <div class="cb-wrap">
            <div class="row pb-3 mb-3" style="border-bottom:1px solid rgba(255,255,255,0.12); row-gap:18px;">
                <div class="col-md-3">
                    <div style="font-weight:800; color:#fff; margin-bottom:8px;">Solutions SaaS</div>
                    <div class="d-flex flex-column" style="gap:6px;">
                        <a href="/logiciel-gestion-flotte/">Logiciel de gestion de flotte</a>
                        <a href="/site-reservation-location-voiture/">Site de réservation en ligne</a>
                        <a href="/contrat-location-voiture-pdf-signature/">Contrats PDF &amp; E-signature</a>
                        <a href="/application-mobile-location-voiture/">App mobile iOS &amp; Android</a>
                        <a href="/inspection-degats-ia/">Inspection dégâts par IA</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="font-weight:800; color:#fff; margin-bottom:8px;">Pays &amp; Marchés</div>
                    <div class="d-flex flex-column" style="gap:6px;">
                        <a href="/logiciel-location-voiture-maroc/">Logiciel location Maroc</a>
                        <a href="/logiciel-location-voiture-algerie/">Logiciel location Algérie</a>
                        <a href="/logiciel-location-voiture-tunisie/">Logiciel location Tunisie</a>
                        <a href="/logiciel-location-voiture-france/">Logiciel location France</a>
                        <a href="/logiciel-location-voiture-afrique/">Afrique de l'Ouest (Sénégal, CI)</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="font-weight:800; color:#fff; margin-bottom:8px;">Ressources &amp; Annuaire</div>
                    <div class="d-flex flex-column" style="gap:6px;">
                        <a href="/tarifs/">Tarifs &amp; Abonnements</a>
                        <a href="/blog/">Blog &amp; Guides Agences</a>
                        <a href="/location-voiture/">Annuaire location de voitures</a>
                        <a href="/agences/geoparc/">Démo Vitrine Live</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div style="font-weight:800; color:#fff; margin-bottom:8px;">Langues &amp; Accès</div>
                    <div class="d-flex flex-column" style="gap:6px;">
                        <a href="/">Français (FR)</a>
                        <a href="/en/">English (EN)</a>
                        <a href="/ar/">العربية (AR)</a>
                        <a href="/login.php" rel="nofollow">Connexion Agence / Owner</a>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 14px;">
                <div>
                    <strong style="color:#fff;">SA Rent Car (<?php echo e($saasCompany['legal_form']); ?>)</strong> · &copy; <?php echo date('Y'); ?> Tous droits réservés.
                </div>
                <div><?php echo e($saasCompany['address']); ?> · <?php echo e($saasCompany['phone']); ?></div>
            </div>
        </div>
    </footer>

    <script>
    function cbSwitchTab(key, btn) {
        document.querySelectorAll('.cb-tab-pane').forEach(function(el){ el.classList.add('d-none'); });
        var target = document.getElementById('cbPane-' + key);
        if (target) target.classList.remove('d-none');
        document.querySelectorAll('.cb-tab-btn').forEach(function(b){ b.classList.remove('active'); });
        if (btn) btn.classList.add('active');
    }
    function gpSelectPlanForPay(planId) {
        var sel = document.getElementById('saasPayPlanId');
        if (sel) sel.value = String(planId);
    }
    function gpSubmitSaasPay(ev) {
        ev.preventDefault();
        var form = document.getElementById('saasPayForm');
        var msg = document.getElementById('saasPayMsg');
        msg.style.display = 'block'; msg.style.background = '#eff6ff'; msg.style.color = '#0b2a52';
        msg.textContent = 'Envoi en cours...';
        fetch('api/saas_public_requests.php', { method: 'POST', body: new FormData(form) })
            .then(function(r){ return r.json(); })
            .then(function(res){
                if (res && res.ok) { msg.style.background = '#dcfce7'; msg.style.color = '#166534'; msg.textContent = res.message; form.reset(); }
                else { msg.style.background = '#fee2e2'; msg.style.color = '#991b1b'; msg.textContent = (res && res.error) ? res.error : 'Erreur.'; }
            })
            .catch(function(){ msg.style.background = '#fee2e2'; msg.style.color = '#991b1b'; msg.textContent = 'Erreur réseau.'; });
        return false;
    }
    function gpSubmitSaasCallback(ev) {
        ev.preventDefault();
        var form = document.getElementById('saasCallbackForm');
        var msg = document.getElementById('saasCallbackMsg');
        msg.style.display = 'block'; msg.style.background = '#eff6ff'; msg.style.color = '#0b2a52';
        msg.textContent = 'Envoi de votre demande...';
        fetch('api/saas_public_requests.php', { method: 'POST', body: new FormData(form) })
            .then(function(r){ return r.json(); })
            .then(function(res){
                if (res && res.ok) { msg.style.background = '#dcfce7'; msg.style.color = '#166534'; msg.textContent = res.message; form.reset(); }
                else { msg.style.background = '#fee2e2'; msg.style.color = '#991b1b'; msg.textContent = (res && res.error) ? res.error : 'Erreur.'; }
            })
            .catch(function(){ msg.style.background = '#fee2e2'; msg.style.color = '#991b1b'; msg.textContent = 'Erreur réseau.'; });
        return false;
    }
    (function(){
        var btn = document.getElementById('saasThemeToggle');
        function sync(){
            var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            btn.innerHTML = isDark ? '<i class="fa-solid fa-sun"></i>' : '<i class="fa-solid fa-moon"></i>';
        }
        sync();
        btn.addEventListener('click', function(){
            if (document.documentElement.getAttribute('data-theme') === 'dark') {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('gp_theme', 'light');
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('gp_theme', 'dark');
            }
            sync();
        });
        var bm = document.getElementById('billMonthly'), by = document.getElementById('billYearly');
        function setCycle(y){
            bm.classList.toggle('active', !y);
            by.classList.toggle('active', y);
            document.querySelectorAll('.js-plan-price').forEach(function(el){
                el.innerHTML = (y ? el.getAttribute('data-y') : el.getAttribute('data-m')) +
                    ' <small style="font-size:0.82rem; color:var(--gp-muted);">' + (y ? 'MAD / an' : 'MAD / mois') + '</small>';
            });
        }
        bm.addEventListener('click', function(){ setCycle(false); });
        by.addEventListener('click', function(){ setCycle(true); });
    })();
    </script>
    <a href="#contact-society" class="cb-help-fab">
        <i class="fa-solid fa-headset"></i> Besoin d'aide ?
    </a>
</body>
</html>
