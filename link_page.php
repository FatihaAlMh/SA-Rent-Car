<?php
/**
 * SA Rent Car — Public Tenant Link-in-Bio Page
 * ------------------------------------------------------------------
 * Clean URL: /l/{slug}  (alias /agences/{slug}/liens/ 301-redirects here)
 * Independent of Site Vitrine entitlement: governed by `can_link_page`.
 */
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/saas.php';
require_once __DIR__ . '/function/seo.php';
gp_start_session();
require_once __DIR__ . '/function/connection_BD/index.php';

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

// Enforce active subscription & Link Page entitlement (plan default + SaaS Owner override)
$tAccess = gp_check_tenant_access($conn, $activeTenantId);
if (!$tAccess['allowed'] || !gp_plan_allows($conn, $activeTenantId, 'link_page')) {
    gp_seo_not_found('Cette page de liens est temporairement indisponible', 410);
}

$canonicalPath = '/l/' . rawurlencode($tenantSlug);
if (empty($_GET['clean'])) {
    header('Location: ' . $canonicalPath, true, 301);
    exit;
}

$lp = gp_get_link_page_settings($conn, $activeTenantId);
$canStorefront = gp_plan_allows($conn, $activeTenantId, 'storefront');

$stComp = $conn->prepare('SELECT nom_ste, ville, adresse, tel, image FROM compte WHERE tenant_id = ? ORDER BY id DESC LIMIT 1');
$stComp->execute([$activeTenantId]);
$compRow = $stComp->fetch(PDO::FETCH_ASSOC) ?: [];

$displayName = trim((string)($lp['display_name'] ?: ($compRow['nom_ste'] ?: $tenantRow['name'])));
$city        = trim((string)($compRow['ville'] ?: ($tenantRow['city'] ?? '')));
$logoFile    = (!empty($compRow['image']) && file_exists(__DIR__ . '/image/logo/' . $compRow['image']))
    ? '/image/logo/' . $compRow['image']
    : '/img/geoparc-logo.svg';

$theme       = in_array($lp['theme_preset'] ?? 'navy', ['light', 'dark', 'navy', 'gradient'], true) ? $lp['theme_preset'] : 'navy';
$accent      = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($lp['accent_color'] ?? '')) ? $lp['accent_color'] : '#1d4ed8';
$btnStyle    = in_array($lp['button_style'] ?? 'pill', ['pill', 'rounded', 'outline'], true) ? $lp['button_style'] : 'pill';

$waDigits    = preg_replace('/[^0-9]/', '', (string)($lp['whatsapp'] ?? ''));
$phoneClean  = preg_replace('/[^0-9+]/', '', (string)($lp['phone'] ?? ''));
$mapsUrl     = trim((string)($lp['maps_url'] ?? ''));
if ($mapsUrl !== '' && !preg_match('#^https?://#i', $mapsUrl)) {
    $mapsUrl = '';
}

$socials = [];
foreach ([
    'instagram' => ['icon' => 'fa-brands fa-instagram', 'label' => 'Instagram'],
    'facebook'  => ['icon' => 'fa-brands fa-facebook-f', 'label' => 'Facebook'],
    'tiktok'    => ['icon' => 'fa-brands fa-tiktok', 'label' => 'TikTok'],
    'youtube'   => ['icon' => 'fa-brands fa-youtube', 'label' => 'YouTube'],
] as $key => $meta) {
    $url = trim((string)($lp[$key] ?? ''));
    if ($url !== '' && preg_match('#^https?://#i', $url)) {
        $socials[] = ['url' => $url, 'icon' => $meta['icon'], 'label' => $meta['label']];
    }
}

$autoRental = [
    '@type'       => 'AutoRental',
    'name'        => $displayName,
    'url'         => gp_abs_url($canonicalPath),
    'image'       => gp_abs_url($logoFile),
    'description' => (string)($lp['bio'] ?? ''),
];
if ($phoneClean !== '') {
    $autoRental['telephone'] = $phoneClean;
}
if ($city !== '') {
    $autoRental['address'] = ['@type' => 'PostalAddress', 'addressLocality' => $city, 'addressCountry' => 'MA'];
}
if (!empty($socials)) {
    $autoRental['sameAs'] = array_column($socials, 'url');
}

$seoMeta = [
    'title'       => $displayName . ($city !== '' ? " — Location de voitures {$city}" : ' — Liens & Réservation'),
    'description' => (string)($lp['bio'] ?: "Contactez {$displayName} sur WhatsApp, par téléphone ou réservez votre voiture en ligne."),
    'path'        => $canonicalPath,
    'lang'        => 'fr',
    'site_name'   => $displayName,
    'og_image'    => $logoFile,
    'jsonld'      => [$autoRental],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo gp_seo_head($seoMeta); ?>
    <link rel="shortcut icon" href="<?php echo e($logoFile); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --lp-accent: <?php echo e($accent); ?>;
            --lp-radius: <?php echo $btnStyle === 'rounded' ? '14px' : '999px'; ?>;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 36px 18px 24px;
            -webkit-font-smoothing: antialiased;
        }
        body.theme-navy {
            background: radial-gradient(circle at 50% 0%, #163a70 0%, #091830 70%);
            color: #f8fafc;
            --card-bg: rgba(255,255,255,0.06);
            --card-border: rgba(255,255,255,0.14);
            --muted: rgba(226,232,240,0.80);
            --btn-bg: rgba(255,255,255,0.10);
            --btn-text: #ffffff;
            --btn-border: rgba(255,255,255,0.18);
        }
        body.theme-dark {
            background: radial-gradient(circle at 50% 0%, #1f2937 0%, #0b0f17 72%);
            color: #f9fafb;
            --card-bg: rgba(255,255,255,0.05);
            --card-border: rgba(255,255,255,0.12);
            --muted: #9ca3af;
            --btn-bg: rgba(255,255,255,0.08);
            --btn-text: #ffffff;
            --btn-border: rgba(255,255,255,0.14);
        }
        body.theme-light {
            background: linear-gradient(180deg, #f3f6fb 0%, #ffffff 65%);
            color: #0b2a52;
            --card-bg: #ffffff;
            --card-border: rgba(11,42,82,0.10);
            --muted: #52657c;
            --btn-bg: #ffffff;
            --btn-text: #0b2a52;
            --btn-border: rgba(11,42,82,0.14);
        }
        body.theme-gradient {
            background: linear-gradient(155deg, var(--lp-accent) 0%, #0b2a52 100%);
            color: #ffffff;
            --card-bg: rgba(255,255,255,0.10);
            --card-border: rgba(255,255,255,0.22);
            --muted: rgba(255,255,255,0.86);
            --btn-bg: rgba(255,255,255,0.14);
            --btn-text: #ffffff;
            --btn-border: rgba(255,255,255,0.26);
        }
        .lp-shell {
            width: 100%;
            max-width: 460px;
            text-align: center;
        }
        .lp-avatar {
            width: 92px;
            height: 92px;
            border-radius: 24px;
            object-fit: contain;
            background: #ffffff;
            padding: 10px;
            border: 2px solid var(--card-border);
            box-shadow: 0 18px 38px -16px rgba(0,0,0,0.35);
            margin-bottom: 14px;
        }
        .lp-name {
            margin: 0 0 6px;
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .lp-city {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            margin-bottom: 12px;
        }
        .lp-bio {
            margin: 0 auto 24px;
            max-width: 390px;
            font-size: 0.92rem;
            line-height: 1.55;
            color: var(--muted);
        }
        .lp-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 24px;
        }
        .lp-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 15px 20px;
            border-radius: var(--lp-radius);
            font-size: 0.96rem;
            font-weight: 700;
            text-decoration: none;
            background: var(--btn-bg);
            color: var(--btn-text);
            border: 1.5px solid var(--btn-border);
            backdrop-filter: blur(10px);
            transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
        }
        .lp-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px -12px rgba(0,0,0,0.35);
        }
        .lp-btn-primary {
            background: var(--lp-accent);
            color: #ffffff;
            border-color: transparent;
        }
        body.style-outline .lp-btn,
        body.style-outline .lp-btn-primary {
            background: transparent;
            color: var(--btn-text);
            border: 2px solid var(--lp-accent);
        }
        body.theme-light.style-outline .lp-btn-primary {
            color: var(--lp-accent);
        }
        .lp-btn-wa {
            border-color: rgba(37, 211, 102, 0.55);
        }
        .lp-socials {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        .lp-social {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            color: inherit;
            text-decoration: none;
            font-size: 1.1rem;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .lp-social:hover {
            transform: translateY(-2px);
            background: var(--lp-accent);
            color: #ffffff;
            border-color: transparent;
        }
        .lp-footer {
            font-size: 0.76rem;
            color: var(--muted);
            margin-top: 16px;
        }
        .lp-footer a {
            color: inherit;
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>
<body class="theme-<?php echo e($theme); ?> style-<?php echo e($btnStyle); ?>">
    <main class="lp-shell">
        <img src="<?php echo e($logoFile); ?>" alt="<?php echo e($displayName); ?>" class="lp-avatar">
        <h1 class="lp-name"><?php echo e($displayName); ?></h1>
        <?php if ($city !== ''): ?>
            <div class="lp-city"><i class="fa-solid fa-location-dot" style="color:var(--lp-accent);"></i> <?php echo e($city); ?></div>
        <?php endif; ?>
        <?php if (!empty($lp['bio'])): ?>
            <p class="lp-bio"><?php echo e($lp['bio']); ?></p>
        <?php endif; ?>

        <div class="lp-links">
            <?php if ($canStorefront && !empty($lp['show_storefront'])): ?>
                <a href="/agences/<?php echo e(rawurlencode($tenantSlug)); ?>/" class="lp-btn lp-btn-primary">
                    <i class="fa-solid fa-car-side"></i>
                    <span><?php echo e($lp['storefront_label'] ?: 'Voir nos véhicules & Réserver'); ?></span>
                </a>
            <?php endif; ?>

            <?php if (!empty($lp['show_whatsapp']) && $waDigits !== ''): ?>
                <a href="https://wa.me/<?php echo e($waDigits); ?>?text=<?php echo rawurlencode('Bonjour ' . $displayName . ', je souhaite louer un véhicule.'); ?>" target="_blank" rel="noopener noreferrer" class="lp-btn lp-btn-wa">
                    <i class="fa-brands fa-whatsapp" style="color:#25d366; font-size:1.15rem;"></i>
                    <span><?php echo e($lp['whatsapp_label'] ?: 'Réserver sur WhatsApp'); ?></span>
                </a>
            <?php endif; ?>

            <?php if (!empty($lp['show_phone']) && $phoneClean !== ''): ?>
                <a href="tel:<?php echo e($phoneClean); ?>" class="lp-btn">
                    <i class="fa-solid fa-phone"></i>
                    <span><?php echo e($lp['phone_label'] ?: "Appeler l'agence"); ?></span>
                </a>
            <?php endif; ?>

            <?php if (!empty($lp['show_maps']) && $mapsUrl !== ''): ?>
                <a href="<?php echo e($mapsUrl); ?>" target="_blank" rel="noopener noreferrer" class="lp-btn">
                    <i class="fa-solid fa-map-location-dot"></i>
                    <span><?php echo e($lp['maps_label'] ?: 'Itinéraire Google Maps'); ?></span>
                </a>
            <?php endif; ?>
        </div>

        <?php if (!empty($socials)): ?>
            <div class="lp-socials" aria-label="Réseaux sociaux">
                <?php foreach ($socials as $s): ?>
                    <a href="<?php echo e($s['url']); ?>" target="_blank" rel="noopener noreferrer" class="lp-social" title="<?php echo e($s['label']); ?>" aria-label="<?php echo e($s['label']); ?>">
                        <i class="<?php echo e($s['icon']); ?>"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="lp-footer">
        Propulsé par <a href="/">SA Rent Car</a>
    </footer>
</body>
</html>
