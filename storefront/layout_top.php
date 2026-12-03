<?php
// Shared Helios Storefront Header & Theme Shell
$pageTitleMap = [
    'accueil'  => $companyName . ' — Location de Voitures & Réservation en Ligne',
    'flotte'   => 'Nos Véhicules — ' . $companyName,
    'agences'  => 'Agences & Points de Retrait — ' . $companyName,
    'reserver' => 'Réservation Rapide & Devis Garanti — ' . $companyName,
];
$docTitle = $pageTitleMap[$page] ?? ($companyName . ' — Location de Voitures');
?>
<!doctype html>
<html lang="fr" <?php echo $defaultTheme === 'light' ? 'data-theme="light"' : ''; ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?php echo e($companyName); ?> — Location de voitures, réservation instantanée et devis garanti">
    <link rel="shortcut icon" href="<?php echo e($logoFile); ?>" />
    <title><?php echo e($docTitle); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --gp-bg: #091124;
            --gp-bg-glow: radial-gradient(ellipse 75% 50% at 50% 0%, color-mix(in srgb, <?php echo e($accentColor); ?> 28%, transparent) 0%, transparent 66%);
            --gp-surface: #0f1b36;
            --gp-surface-2: #162547;
            --gp-surface-3: #1e315d;
            --gp-border: rgba(148, 163, 184, 0.14);
            --gp-border-strong: rgba(96, 165, 250, 0.28);
            --gp-text: #f1f5f9;
            --gp-text-muted: #94a3b8;
            --gp-primary: <?php echo e($accentColor); ?>;
            --gp-primary-soft: color-mix(in srgb, <?php echo e($accentColor); ?> 15%, transparent);
            --gp-primary-ring: color-mix(in srgb, <?php echo e($accentColor); ?> 35%, transparent);
            --gp-success: #10b981;
            --gp-warning: #f59e0b;
            --gp-danger: #f43f5e;
            --gp-nav-bg: rgba(9, 17, 36, 0.84);
            --gp-shadow: 0 20px 45px -18px rgba(0, 0, 0, 0.55);
        }
        [data-theme="light"] {
            --gp-bg: #ffffff;
            --gp-bg-glow: none;
            --gp-surface: #ffffff;
            --gp-surface-2: #f2f5fa;
            --gp-surface-3: #e7edf6;
            --gp-border: rgba(11, 42, 82, 0.08);
            --gp-border-strong: rgba(11, 42, 82, 0.16);
            --gp-text: #0b2a52;
            --gp-text-muted: #64748b;
            --gp-navy: #0b2a52;
            --gp-navy-muted: #7b92ae;
            --gp-nav-bg: rgba(255, 255, 255, 0.94);
            --gp-shadow: 0 18px 42px -24px rgba(11, 42, 82, 0.14);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; overflow-x: hidden; max-width: 100%; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
            background-color: var(--gp-bg);
            background-image: var(--gp-bg-glow);
            background-attachment: fixed;
            color: var(--gp-text);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            max-width: 100%;
        }
        .sf-container { max-width: 1280px; margin: 0 auto; padding: 0 22px; }

        /* DriveX-Inspired Top Utility Bar + Clean White Main Header (in Deep Navy #0B2A52) */
        .sf-topbar {
            background: #071830;
            color: rgba(255, 255, 255, 0.86);
            font-size: 0.74rem;
            font-weight: 600;
            padding: 8px 0;
        }
        .sf-topbar-inner {
            max-width: 1280px; margin: 0 auto; padding: 0 22px;
            display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;
        }
        .sf-topbar-items { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
        .sf-topbar-items span, .sf-topbar-items a {
            display: inline-flex; align-items: center; gap: 6px;
            color: rgba(255, 255, 255, 0.88); text-decoration: none !important; white-space: nowrap;
        }
        .sf-nav-wrap {
            position: sticky; top: 0; z-index: 1030;
            background: var(--gp-surface, #ffffff);
            border-bottom: 1px solid var(--gp-border);
            box-shadow: 0 8px 24px -18px rgba(11, 42, 82, 0.16);
        }
        .sf-nav {
            max-width: 1280px; margin: 0 auto;
            padding: 13px 22px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }
        .sf-brand {
            display: inline-flex; align-items: center; gap: 10px;
            text-decoration: none !important; color: var(--gp-navy, #0b2a52) !important;
            font-weight: 800; font-size: 1.05rem; letter-spacing: 0.02em; text-transform: uppercase;
            min-width: 0; overflow: hidden;
        }
        .sf-brand > span:last-child {
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .sf-brand-logo {
            width: 36px; height: 36px; border-radius: 10px; flex-shrink: 0;
            background: var(--gp-surface-2); border: 1px solid var(--gp-border);
            display: flex; align-items: center; justify-content: center; padding: 4px; overflow: hidden;
        }
        .sf-brand-logo img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .sf-links { display: flex; align-items: center; gap: 6px; }
        .sf-links a {
            color: var(--gp-text-muted); text-decoration: none !important;
            font-size: 0.78rem; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase;
            white-space: nowrap; padding: 8px 12px; position: relative;
            transition: color 0.16s ease;
        }
        .sf-links a:hover { color: var(--gp-navy, #0b2a52); }
        .sf-links a.active {
            color: var(--gp-navy, #0b2a52) !important;
        }
        .sf-links a.active::after {
            content: ''; position: absolute; left: 12px; right: 12px; bottom: 0;
            height: 2.5px; border-radius: 2px; background: var(--gp-navy, #0b2a52);
        }
        .sf-nav-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .sf-support-pill {
            display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;
            padding: 7px 11px; border-radius: 8px;
            background: var(--gp-surface-2); border: 1px solid var(--gp-border);
            color: var(--gp-text); font-size: 0.74rem; font-weight: 600; text-decoration: none !important;
        }
        .sf-icon-btn {
            width: 38px; height: 38px; border-radius: 50%;
            border: 1px solid var(--gp-border); background: var(--gp-surface-2);
            color: var(--gp-text); display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.15s ease;
        }
        .sf-icon-btn:hover { border-color: var(--gp-primary); color: var(--gp-primary); }

        /* Buttons */
        .sf-btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px 20px; border-radius: 14px;
            background: var(--gp-primary); color: #ffffff !important;
            text-decoration: none !important; font-weight: 700; font-size: 0.86rem;
            border: none; cursor: pointer; transition: transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 10px 24px -10px color-mix(in srgb, var(--gp-primary) 75%, transparent);
        }
        .sf-btn-primary:hover { transform: translateY(-1px); filter: brightness(1.06); }
        .sf-btn-outline {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 10px 18px; border-radius: 14px;
            background: var(--gp-surface-2); border: 1px solid var(--gp-border-strong);
            color: var(--gp-text) !important; text-decoration: none !important;
            font-weight: 600; font-size: 0.84rem; cursor: pointer; transition: all 0.15s ease;
        }
        .sf-btn-outline:hover { border-color: var(--gp-primary); color: var(--gp-primary) !important; }

        /* Shared Cards & Inputs */
        .sf-card {
            background: var(--gp-surface);
            border: 1px solid var(--gp-border);
            border-radius: 22px;
            box-shadow: var(--gp-shadow);
        }
        .sf-card-hover { transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease; }
        .sf-card-hover:hover {
            transform: translateY(-4px);
            border-color: var(--gp-primary-ring);
        }
        .sf-eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 15px; border-radius: 999px;
            background: var(--gp-primary-soft); border: 1px solid var(--gp-primary-ring);
            color: var(--gp-primary); font-size: 0.74rem; font-weight: 700;
            letter-spacing: 0.05em; text-transform: uppercase;
        }
        .sf-pill {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 14px; border-radius: 999px;
            background: var(--gp-surface-2); border: 1px solid var(--gp-border);
            color: var(--gp-text-muted); font-size: 0.8rem; font-weight: 600;
            text-decoration: none !important; cursor: pointer; transition: all 0.15s ease;
        }
        .sf-pill:hover { border-color: var(--gp-primary); color: var(--gp-text); }
        .sf-pill.active { background: var(--gp-primary); border-color: var(--gp-primary); color: #ffffff !important; font-weight: 700; }

        .sf-input, .sf-select {
            width: 100%; height: 44px; padding: 0 14px;
            background: var(--gp-surface-2); border: 1px solid var(--gp-border-strong);
            border-radius: 12px; color: var(--gp-text); font-size: 0.88rem;
            outline: none; transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .sf-textarea {
            width: 100%; padding: 12px 14px;
            background: var(--gp-surface-2); border: 1px solid var(--gp-border-strong);
            border-radius: 12px; color: var(--gp-text); font-size: 0.88rem;
            outline: none;
        }
        .sf-input:focus, .sf-select:focus, .sf-textarea:focus {
            border-color: var(--gp-primary);
            box-shadow: 0 0 0 3px var(--gp-primary-soft);
        }
        .sf-label {
            display: block; font-size: 0.73rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.04em;
            color: var(--gp-text-muted); margin-bottom: 6px;
        }
        .sf-muted { color: var(--gp-text-muted); }

        /* Vehicle Card */
        .sf-car-img {
            position: relative; height: 196px; overflow: hidden;
            border-radius: 18px 18px 0 0;
            background: radial-gradient(circle at 50% 45%, var(--gp-surface-3) 0%, var(--gp-surface-2) 100%);
            display: flex; align-items: center; justify-content: center;
        }
        .sf-car-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.35s ease; }
        .sf-card-hover:hover .sf-car-img img { transform: scale(1.04); }
        .sf-car-badge {
            position: absolute; top: 12px; left: 12px;
            padding: 4px 10px; border-radius: 999px;
            background: rgba(18, 15, 23, 0.78); backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.16);
            color: #fff; font-size: 0.72rem; font-weight: 700;
        }
        .sf-avail-badge {
            position: absolute; top: 12px; right: 12px;
            padding: 4px 10px; border-radius: 999px;
            background: rgba(16, 185, 129, 0.22); backdrop-filter: blur(8px);
            border: 1px solid rgba(52, 211, 153, 0.45);
            color: #34d399; font-size: 0.71rem; font-weight: 700;
        }
        .sf-specs-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;
            padding: 10px; border-radius: 14px;
            background: var(--gp-surface-2); border: 1px solid var(--gp-border);
            font-size: 0.76rem;
        }
        .sf-specs-grid div strong { display: block; color: var(--gp-text); font-size: 0.8rem; }
        .sf-specs-grid div span { color: var(--gp-text-muted); font-size: 0.69rem; }

        /* Footer */
        .sf-footer {
            margin-top: 72px; padding: 52px 0 28px;
            background: var(--gp-surface); border-top: 1px solid var(--gp-border);
        }
        .sf-footer a { color: var(--gp-text-muted); text-decoration: none; font-size: 0.85rem; }
        .sf-footer a:hover { color: var(--gp-primary); }

        @media (max-width: 991px) {
            .sf-links { display: none; }
            .sf-support-pill { display: none; }
        }
        .sf-mobile-nav {
            display: none; gap: 8px; overflow-x: auto; padding: 6px 14px 10px;
            max-width: 1280px; margin: 0 auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .sf-mobile-nav::-webkit-scrollbar { display: none; }
        .sf-mobile-nav .sf-pill {
            white-space: nowrap;
            flex-shrink: 0;
            padding: 7px 14px;
            font-size: 0.76rem;
        }
        @media (max-width: 991px) {
            .sf-mobile-nav { display: flex; align-items: center; }
        }
        @media (max-width: 767px) {
            .sf-container { padding: 0 14px; }
            .sf-topbar { padding: 6px 0; font-size: 0.72rem; }
            .sf-topbar-promos { display: none !important; }
            .sf-topbar-inner { padding: 0 14px; justify-content: space-between; }
            .sf-topbar-items { gap: 14px; width: 100%; justify-content: space-between; }
            .sf-nav { padding: 10px 14px; gap: 8px; }
            .sf-brand { font-size: 0.88rem; gap: 8px; flex: 1 1 auto; }
            .sf-brand-logo { width: 32px; height: 32px; border-radius: 9px; }
            .sf-nav-right { gap: 6px; }
            .sf-icon-btn { width: 34px; height: 34px; font-size: 0.84rem; }
            .sf-nav-reg-btn { padding: 7px 11px !important; font-size: 0.72rem !important; }
            .sf-nav-pro-btn { display: none !important; }
            .sf-mobile-nav { padding: 4px 14px 10px; }
            .sf-footer { margin-top: 48px; padding: 36px 0 24px; }
        }
        @media (max-width: 390px) {
            .sf-nav { padding: 9px 10px; gap: 6px; }
            .sf-brand { font-size: 0.80rem; gap: 6px; }
            .sf-brand-logo { width: 28px; height: 28px; }
            .sf-nav-reg-btn { padding: 6px 9px !important; font-size: 0.70rem !important; gap: 5px; }
            .sf-mobile-nav { padding: 4px 10px 10px; gap: 6px; }
            .sf-mobile-nav .sf-pill { padding: 6px 12px; font-size: 0.73rem; }
        }
        .sf-reg-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 8px;
        }
        #sfRegClientForm input {
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }
        @media (max-width: 480px) {
            .sf-reg-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Top Floating Navbar -->
    <!-- Top Dark Navy Utility Strip (DriveX style in Deep Navy) -->
    <div class="sf-topbar">
        <div class="sf-topbar-inner">
            <div class="sf-topbar-items sf-topbar-promos">
                <span><i class="fa-solid fa-headset" style="color:#60a5fa;"></i> Assistance 24/7</span>
                <span><i class="fa-solid fa-shield-check" style="color:#60a5fa;"></i> Annulation Gratuite</span>
                <span><i class="fa-solid fa-award" style="color:#60a5fa;"></i> Meilleur Prix Garanti</span>
            </div>
            <div class="sf-topbar-items">
                <?php if ($tel_compte !== ''): ?>
                <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $tel_compte)); ?>">
                    <i class="fa-solid fa-phone" style="color:#60a5fa;"></i> <?php echo e($tel_compte); ?>
                </a>
                <?php endif; ?>
                <span><?php echo e($currency); ?></span>
            </div>
        </div>
    </div>

    <div class="sf-nav-wrap">
        <nav class="sf-nav" aria-label="Navigation principale">
            <a href="<?php echo e($selfUrl . '&page=accueil'); ?>" class="sf-brand">
                <span class="sf-brand-logo">
                    <img src="<?php echo e($logoFile); ?>" alt="<?php echo e($companyName); ?>">
                </span>
                <span><?php echo e($companyName); ?></span>
            </a>

            <div class="sf-links">
                <a href="<?php echo e($selfUrl . '&page=accueil'); ?>" class="<?php echo $page === 'accueil' ? 'active' : ''; ?>">Accueil</a>
                <a href="<?php echo e($selfUrl . '&page=flotte'); ?>" class="<?php echo $page === 'flotte' ? 'active' : ''; ?>">Nos Véhicules</a>
                <?php if ($showAgencies): ?>
                <a href="<?php echo e($selfUrl . '&page=agences'); ?>" class="<?php echo $page === 'agences' ? 'active' : ''; ?>">Agences &amp; Villes</a>
                <?php endif; ?>
                <?php if ($allowBooking): ?>
                <a href="<?php echo e($selfUrl . '&page=reserver'); ?>" class="<?php echo $page === 'reserver' ? 'active' : ''; ?>">Réservation Rapide</a>
                <?php endif; ?>
            </div>

            <div class="sf-nav-right">
                <?php if ($tel_compte !== ''): ?>
                <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $tel_compte)); ?>" class="sf-support-pill">
                    <i class="fa-solid fa-headset" style="color:var(--gp-primary);"></i>
                    <span><?php echo e($tel_compte); ?></span>
                </a>
                <?php endif; ?>
                <span class="sf-support-pill" style="padding:7px 10px;"><?php echo e($currency); ?></span>
                <button type="button" class="sf-icon-btn" id="sfThemeToggle" title="Changer de thème">
                    <i class="fa-solid fa-circle-half-stroke"></i>
                </button>
                <button type="button" onclick="document.getElementById('sfRegClientModal').style.display='flex'" class="sf-btn-outline sf-nav-reg-btn" style="padding:7px 12px; border-radius:999px; font-size:0.74rem; white-space:nowrap;">
                    <i class="fa-solid fa-user-plus"></i> Créer Compte
                </button>
                <a href="login.php" class="sf-btn-primary sf-nav-pro-btn" style="padding:7px 14px; border-radius:999px; font-size:0.74rem; white-space:nowrap; background:var(--gp-navy,#0b2a52);">
                    <i class="fa-regular fa-circle-user"></i> Espace Pro
                </a>
            </div>
        </nav>

        <!-- Client Self-Registration Modal (creates unclaimed Web Lead -> first-come-first-served notification) -->
        <div id="sfRegClientModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:14px;">
            <div style="background:var(--gp-surface,#fff); color:var(--gp-text,#0f172a); border-radius:20px; max-width:440px; width:100%; max-height:92vh; overflow-y:auto; padding:20px; box-shadow:0 24px 60px rgba(15,23,42,0.35);">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                    <strong style="font-size:1.02rem;"><i class="fa-solid fa-user-plus" style="color:var(--gp-primary);"></i> Créer mon compte client</strong>
                    <button type="button" onclick="document.getElementById('sfRegClientModal').style.display='none'" style="border:none;background:none;font-size:1.4rem;cursor:pointer;color:var(--gp-text-muted);">&times;</button>
                </div>
                <form id="sfRegClientForm" onsubmit="return sfSubmitClientReg(event)">
                    <input type="hidden" name="action" value="register_client">
                    <input type="hidden" name="tenant" value="<?php echo e($tenantSlug ?? ''); ?>">
                    <input type="hidden" name="_csrf" value="<?php echo e(gp_csrf_token()); ?>">
                    <div class="sf-reg-grid">
                        <input required name="nom" placeholder="Nom *" style="padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px; font-size:0.86rem;">
                        <input required name="prenom" placeholder="Prénom *" style="padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px; font-size:0.86rem;">
                    </div>
                    <input required name="tel" placeholder="Téléphone *" style="padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px; font-size:0.86rem; margin-bottom:8px;">
                    <input type="email" name="email" placeholder="Email" style="padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px; font-size:0.86rem; margin-bottom:8px;">
                    <div class="sf-reg-grid" style="margin-bottom:10px;">
                        <input name="cin" placeholder="N° CIN (optionnel)" style="padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px; font-size:0.86rem;">
                        <input name="permis" placeholder="N° Permis (optionnel)" style="padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px; font-size:0.86rem;">
                    </div>
                    <div id="sfRegClientMsg" style="display:none; font-size:0.82rem; padding:8px 10px; border-radius:10px; margin-bottom:8px;"></div>
                    <button type="submit" class="sf-btn-primary" style="width:100%; border-radius:12px;">Créer mon compte client</button>
                </form>
            </div>
        </div>
        <script>
        function sfSubmitClientReg(ev) {
            ev.preventDefault();
            var form = document.getElementById('sfRegClientForm');
            var msg = document.getElementById('sfRegClientMsg');
            var fd = new FormData(form);
            msg.style.display = 'block';
            msg.style.background = '#eff6ff';
            msg.style.color = '#1d4ed8';
            msg.textContent = 'Création en cours...';
            fetch('api/storefront.php', { method: 'POST', body: fd })
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res && res.ok) {
                        msg.style.background = '#dcfce7';
                        msg.style.color = '#166534';
                        msg.textContent = res.message;
                        form.reset();
                    } else {
                        msg.style.background = '#fee2e2';
                        msg.style.color = '#991b1b';
                        msg.textContent = (res && res.message) ? res.message : 'Erreur lors de la création.';
                    }
                })
                .catch(function(){
                    msg.style.background = '#fee2e2';
                    msg.style.color = '#991b1b';
                    msg.textContent = 'Erreur réseau.';
                });
            return false;
        }
        </script>

        <!-- Mobile Quick Nav -->
        <div class="sf-mobile-nav">
            <a href="<?php echo e($selfUrl . '&page=accueil'); ?>" class="sf-pill <?php echo $page === 'accueil' ? 'active' : ''; ?>">Accueil</a>
            <a href="<?php echo e($selfUrl . '&page=flotte'); ?>" class="sf-pill <?php echo $page === 'flotte' ? 'active' : ''; ?>">Nos Véhicules</a>
            <?php if ($showAgencies): ?>
            <a href="<?php echo e($selfUrl . '&page=agences'); ?>" class="sf-pill <?php echo $page === 'agences' ? 'active' : ''; ?>">Agences</a>
            <?php endif; ?>
            <?php if ($allowBooking): ?>
            <a href="<?php echo e($selfUrl . '&page=reserver'); ?>" class="sf-pill <?php echo $page === 'reserver' ? 'active' : ''; ?>">Réserver</a>
            <?php endif; ?>
            <a href="login.php" class="sf-pill"><i class="fa-regular fa-circle-user"></i> Espace Pro</a>
        </div>
    </div>
