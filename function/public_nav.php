<?php
/**
 * SA Rent Car — Shared Public Sticky Pill Navbar (identical to saas_home.php)
 * Used across pages.php (/tarifs/, /logiciel-*, /en/*, /ar/*),
 * location_voiture.php (/location-voiture/*), and blog.php (/blog/*).
 */

if (!function_exists('gp_public_nav_assets')) {
    function gp_public_nav_assets(): string
    {
        return <<<'HTML'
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
            --gp-bg: #f6f8fc;
            --gp-mist: #eef3fa;
            --gp-mist-2: #e3ecf8;
            --gp-surface: #ffffff;
            --gp-border: rgba(11, 42, 82, 0.10);
            --gp-border-strong: rgba(11, 42, 82, 0.20);
            --gp-navy: #0b2a52;
            --gp-navy-mid: #164682;
            --gp-text: #0b2a52;
            --gp-muted: #52657c;
            --gp-shadow: 0 20px 46px -22px rgba(11, 42, 82, 0.18);
            --navy: var(--gp-navy);
            --navy2: var(--gp-navy-mid);
            --bg: var(--gp-bg);
            --card: var(--gp-surface);
            --muted: var(--gp-muted);
            --border: var(--gp-border);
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
            --gp-text: #f1f5f9;
            --gp-muted: #94a3b8;
            --gp-shadow: 0 24px 54px -20px rgba(0, 0, 0, 0.55);
            --navy: var(--gp-text);
            --navy2: var(--gp-navy-mid);
            --bg: var(--gp-bg);
            --card: var(--gp-surface);
            --muted: var(--gp-muted);
            --border: var(--gp-border);
        }
        body {
            background: var(--gp-bg) !important;
            color: var(--gp-text) !important;
            transition: background 0.18s ease, color 0.18s ease;
        }
        [data-theme="dark"] .card,
        [data-theme="dark"] .article,
        [data-theme="dark"] .faq details,
        [data-theme="dark"] footer,
        [data-theme="dark"] .pill {
            background: var(--gp-surface) !important;
            color: var(--gp-text) !important;
            border-color: var(--gp-border) !important;
        }
        [data-theme="dark"] .author-box {
            background: var(--gp-mist) !important;
        }
        [data-theme="dark"] .btn-outline {
            background: var(--gp-surface) !important;
            color: var(--gp-text) !important;
        }
        /* Sticky Pill Navbar (identical to saas_home.php) */
        .cb-nav-outer { position: sticky; top: 12px; z-index: 1030; padding: 12px 16px 0; width: 100%; }
        .cb-nav {
            max-width: 1220px; width: 100%; margin: 0 auto;
            padding: 10px 18px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--gp-border);
            border-radius: 999px;
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            box-shadow: var(--gp-shadow);
        }
        [data-theme="dark"] .cb-nav { background: rgba(15, 30, 58, 0.92); }
        .cb-brand {
            display: inline-flex; align-items: center; gap: 10px;
            text-decoration: none !important; color: var(--gp-text) !important;
            font-weight: 800; font-size: 0.98rem; letter-spacing: -0.02em;
            min-width: 0; flex-shrink: 0;
        }
        .cb-brand img { width: 32px; height: 32px; object-fit: contain; flex-shrink: 0; }
        .cb-links {
            display: flex; align-items: center; gap: 4px;
            background: var(--gp-mist); padding: 4px; border-radius: 999px;
        }
        .cb-links a {
            color: var(--gp-muted); text-decoration: none !important;
            font-size: 0.78rem; font-weight: 700; padding: 7px 14px; border-radius: 999px; white-space: nowrap;
            transition: all 0.15s ease;
        }
        .cb-links a:hover { color: var(--gp-text); background: var(--gp-mist-2); }
        .cb-links a.active {
            background: var(--gp-surface); color: var(--gp-text);
            box-shadow: 0 2px 8px rgba(11, 42, 82, 0.10);
        }
        .cb-nav-actions { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .cb-lang-sw {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 0.76rem; font-weight: 800; margin-inline-end: 4px;
        }
        .cb-lang-sw a { text-decoration: none !important; color: var(--gp-muted); }
        .cb-lang-sw a.active { color: var(--gp-navy); }
        .cb-btn-navy {
            display: inline-flex; align-items: center; gap: 7px;
            background: #0b2a52; color: #ffffff !important; text-decoration: none !important;
            font-size: 0.8rem; font-weight: 700; padding: 9px 16px; border-radius: 999px;
            border: 1px solid transparent; cursor: pointer; white-space: nowrap;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .cb-btn-navy:hover { background: #164682; transform: translateY(-1px); }
        [data-theme="dark"] .cb-btn-navy { background: #2563eb; }
        .cb-btn-outline {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--gp-surface); color: var(--gp-text) !important; text-decoration: none !important;
            font-size: 0.8rem; font-weight: 700; padding: 8px 14px; border-radius: 999px;
            border: 1px solid var(--gp-border-strong); cursor: pointer; white-space: nowrap;
            transition: all 0.15s ease;
        }
        .cb-btn-outline:hover { background: var(--gp-mist); }
        .cb-mobile-bar {
            display: none;
            max-width: 1220px; margin: 8px auto 0;
            gap: 6px; overflow-x: auto; padding: 2px 4px 4px;
            scrollbar-width: none;
        }
        .cb-mobile-bar::-webkit-scrollbar { display: none; }
        .cb-mobile-bar a {
            flex-shrink: 0; font-size: 0.76rem; font-weight: 700;
            padding: 6px 13px; border-radius: 999px;
            background: var(--gp-surface); color: var(--gp-muted);
            border: 1px solid var(--gp-border); text-decoration: none !important;
        }
        .cb-mobile-bar a.active { background: #0b2a52; color: #fff; border-color: #0b2a52; }
        @media (max-width: 991px) {
            .cb-links { display: none; }
            .cb-mobile-bar { display: flex; }
            .cb-demo-btn { display: none !important; }
            .cb-nav { padding: 8px 12px; }
        }
    </style>
HTML;
    }
}

if (!function_exists('gp_public_nav_render')) {
    function gp_public_nav_render(array $opts = []): string
    {
        $lang   = $opts['lang'] ?? 'fr';
        $active = $opts['active'] ?? '';
        $alts   = $opts['alternates'] ?? [];

        $homePath = $lang === 'fr' ? '/' : ('/' . $lang . '/');
        $modUrl   = gp_lang_path($lang, $lang === 'fr' ? 'logiciel-gestion-flotte' : ($lang === 'en' ? 'fleet-management-software' : 'fleet-management'));
        $priceUrl = gp_lang_path($lang, $lang === 'fr' ? 'tarifs' : 'pricing');

        $labels = [
            'fr' => ['modules' => 'Modules', 'pricing' => 'Tarifs', 'agencies' => 'Agences', 'blog' => 'Blog', 'faq' => 'FAQ', 'contact' => 'Contact', 'demo' => 'Démo Vitrine', 'login' => 'Connexion', 'erp' => 'Mon ERP', 'owner' => 'Owner Console'],
            'en' => ['modules' => 'Modules', 'pricing' => 'Pricing', 'agencies' => 'Directory', 'blog' => 'Blog', 'faq' => 'FAQ', 'contact' => 'Contact', 'demo' => 'Storefront Demo', 'login' => 'Sign In', 'erp' => 'My ERP', 'owner' => 'Owner Console'],
            'ar' => ['modules' => 'الوحدات', 'pricing' => 'الأسعار', 'agencies' => 'الوكالات', 'blog' => 'المدونة', 'faq' => 'الأسئلة', 'contact' => 'اتصل بنا', 'demo' => 'معاينة الموقع', 'login' => 'دخول', 'erp' => 'لوحة التحكم', 'owner' => 'إدارة المنصة'],
        ];
        $L = $labels[$lang] ?? $labels['fr'];

        $isOwner  = function_exists('gp_is_saas_owner') && gp_is_saas_owner();
        $isTenant = !empty($_SESSION['id_Gbutkm']);
        $authHref = $isOwner ? '/saas_dashboard.php' : ($isTenant ? '/index.php' : '/login.php');
        $authLbl  = $isOwner ? $L['owner'] : ($isTenant ? $L['erp'] : $L['login']);

        $h = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
        $navItems = [
            ['key' => 'modules',  'href' => $modUrl,                    'label' => $L['modules']],
            ['key' => 'pricing',  'href' => $priceUrl,                  'label' => $L['pricing']],
            ['key' => 'agencies', 'href' => '/location-voiture/',       'label' => $L['agencies']],
            ['key' => 'blog',     'href' => '/blog/',                   'label' => $L['blog']],
            ['key' => 'faq',      'href' => $homePath . '#faq',         'label' => $L['faq']],
            ['key' => 'contact',  'href' => $homePath . '#contact-society', 'label' => $L['contact']],
        ];

        $linksHtml = '';
        $mobHtml   = '';
        foreach ($navItems as $it) {
            $cls = ($active === $it['key']) ? ' class="active"' : '';
            $linksHtml .= '<a href="' . $h($it['href']) . '"' . $cls . '>' . $h($it['label']) . '</a>';
            $mobHtml   .= '<a href="' . $h($it['href']) . '"' . $cls . '>' . $h($it['label']) . '</a>';
        }

        $swParts = [];
        foreach (['fr' => 'FR', 'en' => 'EN', 'ar' => 'AR'] as $code => $codeLbl) {
            $u = $alts[$code] ?? ($code === 'fr' ? '/' : "/{$code}/");
            $cls = ($code === $lang) ? ' class="active"' : '';
            $swParts[] = '<a href="' . $h($u) . '"' . $cls . '>' . $codeLbl . '</a>';
        }
        $langSwitcher = implode('·', $swParts);

        return '<div class="cb-nav-outer">'
            . '<nav class="cb-nav" aria-label="Navigation principale">'
            . '  <a href="' . $h($homePath) . '" class="cb-brand"><img src="/img/geoparc-logo.svg" alt="SA Rent Car"><span>SA Rent Car</span></a>'
            . '  <div class="cb-links">' . $linksHtml . '</div>'
            . '  <div class="cb-nav-actions">'
            . '    <a href="/recherche/" class="cb-btn-outline" style="padding:8px 11px;" title="Rechercher" aria-label="Rechercher"><i class="fa-solid fa-magnifying-glass"></i></a>'
            . '    <span class="cb-lang-sw">' . $langSwitcher . '</span>'
            . '    <button type="button" id="gpPublicThemeToggle" class="cb-btn-outline" style="padding:8px 11px;" title="Mode clair / sombre"><i class="fa-solid fa-moon"></i></button>'
            . '    <a href="/agences/geoparc/" class="cb-btn-outline cb-demo-btn">' . $h($L['demo']) . '</a>'
            . '    <a href="' . $h($authHref) . '" rel="nofollow" class="cb-btn-navy"><i class="fa-solid fa-right-to-bracket"></i> ' . $h($authLbl) . '</a>'
            . '  </div>'
            . '</nav>'
            . '<div class="cb-mobile-bar" aria-label="Navigation mobile">' . $mobHtml . '</div>'
            . '</div>'
            . '<script>(function(){var b=document.getElementById("gpPublicThemeToggle");if(!b)return;'
            . 'function s(){var d=document.documentElement.getAttribute("data-theme")==="dark";b.innerHTML=d?\'<i class="fa-solid fa-sun"></i>\':\'<i class="fa-solid fa-moon"></i>\';}'
            . 's();b.addEventListener("click",function(){if(document.documentElement.getAttribute("data-theme")==="dark"){document.documentElement.removeAttribute("data-theme");localStorage.setItem("gp_theme","light");}else{document.documentElement.setAttribute("data-theme","dark");localStorage.setItem("gp_theme","dark");}s();});})();</script>';
    }
}
