<?php
/**
 * SA Rent Car — SEO core helpers
 * ------------------------------------------------------------------
 * One place for: base URL, languages/hreflang, canonical enforcement,
 * <head> meta rendering (title, description, robots, OG, Twitter),
 * and JSON-LD schema builders (Organization, WebSite, SoftwareApplication,
 * BreadcrumbList, FAQPage, AutoRental, Car offers).
 *
 * Usage:
 *   require_once __DIR__ . '/function/seo.php';
 *   echo gp_seo_head([
 *       'title'       => 'Logiciel de gestion de location de voitures | SA Rent Car',
 *       'description' => '...',
 *       'path'        => '/logiciel-gestion-location-voiture/',
 *       'lang'        => 'fr',
 *       'alternates'  => ['fr' => '/logiciel-...', 'en' => '/en/car-rental-software/'],
 *       'jsonld'      => [gp_schema_organization(), ...],
 *   ]);
 */

if (!defined('GP_SEO_LOADED')) {
    define('GP_SEO_LOADED', true);

    /** Brand used in titles / schema (single source of truth). */
    if (!defined('GP_BRAND')) {
        define('GP_BRAND', 'SA Rent Car');
    }

    /** Supported marketing languages. 'fr' is served at the root (no prefix). */
    if (!defined('GP_LANGS')) {
        define('GP_LANGS', [
            'fr' => ['prefix' => '',    'locale' => 'fr_MA', 'dir' => 'ltr', 'label' => 'Français'],
            'en' => ['prefix' => '/en', 'locale' => 'en_US', 'dir' => 'ltr', 'label' => 'English'],
            'ar' => ['prefix' => '/ar', 'locale' => 'ar_MA', 'dir' => 'rtl', 'label' => 'العربية'],
        ]);
    }

    /**
     * Canonical origin. Always the production host so canonicals never
     * point to staging/local. Override with SEO_BASE_URL in .env if needed.
     */
    function gp_base_url(): string
    {
        static $base = null;
        if ($base === null) {
            $env = function_exists('gp_env') ? gp_env('SEO_BASE_URL', '') : (getenv('SEO_BASE_URL') ?: '');
            $base = rtrim($env !== '' && $env !== null ? (string)$env : 'https://sarentcar.ma', '/');
        }
        return $base;
    }

    function gp_abs_url(string $path): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        return gp_base_url() . '/' . ltrim($path, '/');
    }

    /** Path prefix for a language ('' for fr). */
    function gp_lang_prefix(string $lang): string
    {
        return GP_LANGS[$lang]['prefix'] ?? '';
    }

    /** Build a language-aware path: gp_lang_path('en', 'pricing') => /en/pricing/ */
    function gp_lang_path(string $lang, string $slug = ''): string
    {
        $slug = trim($slug, '/');
        $p = gp_lang_prefix($lang) . '/' . ($slug !== '' ? $slug . '/' : '');
        return $p === '' ? '/' : $p;
    }

    /** Slug helper for cities / brands (ASCII, lowercase, dashes). */
    function gp_seo_slug(string $text): string
    {
        $text = trim($text);
        $t = function_exists('iconv') ? @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) : $text;
        $t = strtolower((string)($t !== false ? $t : $text));
        $t = preg_replace('/[^a-z0-9]+/', '-', $t);
        return trim((string)$t, '-');
    }

    /** Truncate on a word boundary (for meta descriptions). */
    function gp_seo_trim(string $text, int $max = 155): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($text)));
        if (mb_strlen($text) <= $max) {
            return $text;
        }
        $cut = mb_substr($text, 0, $max - 1);
        $sp = mb_strrpos($cut, ' ');
        if ($sp !== false && $sp > $max * 0.6) {
            $cut = mb_substr($cut, 0, $sp);
        }
        return rtrim($cut, " ,;:-—") . '…';
    }

    /**
     * 301-redirect GET/HEAD requests whose path differs from the canonical path
     * (missing trailing slash, wrong case, legacy .php URL...). Query string kept.
     */
    function gp_seo_enforce_path(string $canonicalPath): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (($method !== 'GET' && $method !== 'HEAD') || headers_sent()) {
            return;
        }
        $uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
        $path = rawurldecode((string)parse_url($uri, PHP_URL_PATH));
        if ($path === rawurldecode($canonicalPath)) {
            return;
        }
        $qs = (string)parse_url($uri, PHP_URL_QUERY);
        header('Location: ' . $canonicalPath . ($qs !== '' ? '?' . $qs : ''), true, 301);
        exit;
    }

    /** Send a real 404 (or 410) with a minimal noindex page. */
    function gp_seo_not_found(string $message = 'Page introuvable', int $code = 404): void
    {
        if (!headers_sent()) {
            http_response_code($code);
            header('X-Robots-Tag: noindex, follow');
            header('Content-Type: text/html; charset=utf-8');
        }
        $m = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        echo '<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<meta name="robots" content="noindex, follow"><title>' . $m . ' — ' . GP_BRAND . '</title>'
            . '<style>body{font-family:system-ui,sans-serif;max-width:640px;margin:12vh auto;padding:0 20px;color:#0b2a52}a{color:#164682}</style></head>'
            . '<body><h1>' . $m . '</h1><p>La page demandée n\'existe pas ou n\'est plus disponible.</p>'
            . '<p><a href="/location-voiture/">Trouver une voiture de location</a> · <a href="/">' . GP_BRAND . ' — logiciel de location de voitures</a></p></body></html>';
        exit;
    }

    /**
     * Render all SEO <head> tags.
     * Keys: title, description, path, lang, robots, alternates[lang=>path],
     *       og_type, og_image, site_name, jsonld[], extra (raw html)
     */
    function gp_seo_head(array $m): string
    {
        $lang   = $m['lang'] ?? 'fr';
        $title  = (string)($m['title'] ?? GP_BRAND);
        $desc   = gp_seo_trim((string)($m['description'] ?? ''), 160);
        $robots = (string)($m['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1');
        $canon  = gp_abs_url((string)($m['path'] ?? '/'));
        $img    = gp_abs_url((string)($m['og_image'] ?? '/img/og-default.png'));
        $site   = (string)($m['site_name'] ?? GP_BRAND);
        $locale = (string)($m['locale'] ?? (GP_LANGS[$lang]['locale'] ?? 'fr_MA'));
        $h = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

        $o  = '<title>' . $h($title) . "</title>\n";
        if ($desc !== '') {
            $o .= '    <meta name="description" content="' . $h($desc) . "\">\n";
        }
        $o .= '    <meta name="robots" content="' . $h($robots) . "\">\n";
        $isNoindex = stripos($robots, 'noindex') !== false;
        if (!$isNoindex) {
            $o .= '    <link rel="canonical" href="' . $h($canon) . "\">\n";
        }

        // hreflang (only for indexable pages with >1 language version)
        $alts = $m['alternates'] ?? [];
        if (!$isNoindex && count($alts) > 1) {
            foreach ($alts as $l => $p) {
                $o .= '    <link rel="alternate" hreflang="' . $h($l) . '" href="' . $h(gp_abs_url($p)) . "\">\n";
            }
            $xdef = $alts['fr'] ?? reset($alts);
            $o .= '    <link rel="alternate" hreflang="x-default" href="' . $h(gp_abs_url($xdef)) . "\">\n";
        }

        // Open Graph / Twitter
        $o .= '    <meta property="og:type" content="' . $h($m['og_type'] ?? 'website') . "\">\n";
        $o .= '    <meta property="og:site_name" content="' . $h($site) . "\">\n";
        $o .= '    <meta property="og:title" content="' . $h($m['og_title'] ?? $title) . "\">\n";
        if ($desc !== '') {
            $o .= '    <meta property="og:description" content="' . $h($desc) . "\">\n";
        }
        $o .= '    <meta property="og:url" content="' . $h($canon) . "\">\n";
        $o .= '    <meta property="og:image" content="' . $h($img) . "\">\n";
        $o .= '    <meta property="og:locale" content="' . $h($locale) . "\">\n";
        $o .= "    <meta name=\"twitter:card\" content=\"summary_large_image\">\n";

        foreach (($m['jsonld'] ?? []) as $node) {
            if ($node) {
                $o .= gp_jsonld($node);
            }
        }

        // Google Tag Manager (defaults to GTM-TJZFRHNN; override or set 'off' via GTM_CONTAINER_ID in .env)
        $gtmRaw = function_exists('gp_env') ? gp_env('GTM_CONTAINER_ID', 'GTM-TJZFRHNN') : (getenv('GTM_CONTAINER_ID') ?: 'GTM-TJZFRHNN');
        $gtmId  = trim((string)$gtmRaw);
        if ($gtmId !== '' && strtolower($gtmId) !== 'off') {
            $gtmSafe = $h($gtmId);
            $o .= "    <script async src=\"https://www.googletagmanager.com/gtm.js?id={$gtmSafe}\"></script>\n"
                . "    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());</script>\n";
        }

        if (!empty($m['extra'])) {
            $o .= $m['extra'];
        }
        return $o;
    }

    /** Safe JSON-LD <script> block (escapes </script>). */
    function gp_jsonld(array $data): string
    {
        if (!isset($data['@context'])) {
            $data = ['@context' => 'https://schema.org'] + $data;
        }
        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_PRETTY_PRINT);
        return "    <script type=\"application/ld+json\">\n" . $json . "\n    </script>\n";
    }

    /* ---------------------------------------------------------------
     * Schema builders
     * ------------------------------------------------------------- */

    function gp_schema_organization(array $company = []): array
    {
        $sameAs = array_values(array_filter([
            function_exists('gp_env') ? (string)gp_env('SEO_LINKEDIN_URL', '') : '',
            function_exists('gp_env') ? (string)gp_env('SEO_FACEBOOK_URL', '') : '',
            function_exists('gp_env') ? (string)gp_env('SEO_INSTAGRAM_URL', '') : '',
            function_exists('gp_env') ? (string)gp_env('SEO_YOUTUBE_URL', '') : '',
        ]));
        $node = [
            '@type' => 'Organization',
            '@id'   => gp_base_url() . '/#organization',
            'name'  => GP_BRAND,
            'legalName' => trim(($company['company_name'] ?? GP_BRAND) . ' ' . ($company['legal_form'] ?? '')),
            'url'   => gp_base_url() . '/',
            'logo'  => gp_abs_url('/img/geoparc-logo.svg'),
            'email' => $company['email'] ?? 'contact@sarentcar.ma',
            'telephone' => $company['phone'] ?? '',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $company['address'] ?? '',
                'addressLocality' => 'Tétouan',
                'addressCountry' => 'MA',
            ],
            'contactPoint' => [[
                '@type' => 'ContactPoint',
                'contactType' => 'sales',
                'telephone' => $company['phone'] ?? '',
                'email' => $company['email'] ?? 'contact@sarentcar.ma',
                'areaServed' => ['MA', 'DZ', 'TN', 'SN', 'CI', 'FR'],
                'availableLanguage' => ['fr', 'ar', 'en'],
            ]],
        ];
        if (!empty($company['ice'])) {
            $node['taxID'] = $company['ice'];
        }
        if ($sameAs) {
            $node['sameAs'] = $sameAs;
        }
        return $node;
    }

    function gp_schema_website(string $lang = 'fr'): array
    {
        return [
            '@type' => 'WebSite',
            '@id'   => gp_base_url() . '/#website',
            'url'   => gp_base_url() . '/',
            'name'  => GP_BRAND,
            'inLanguage' => $lang,
            'publisher' => ['@id' => gp_base_url() . '/#organization'],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => gp_base_url() . '/recherche/?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * SoftwareApplication with one Offer per active plan.
     * $plans rows from saas_plans (name, price_monthly, price_yearly, code).
     */
    function gp_schema_software(array $plans, string $lang = 'fr', string $path = '/'): array
    {
        $offers = [];
        foreach ($plans as $p) {
            $price = (float)($p['price_monthly'] ?? 0);
            $offers[] = [
                '@type' => 'Offer',
                'name'  => (string)($p['name'] ?? ''),
                'price' => number_format($price, 2, '.', ''),
                'priceCurrency' => 'MAD',
                'category' => 'subscription',
                'availability' => 'https://schema.org/InStock',
                'url' => gp_abs_url(gp_lang_path($lang, $lang === 'fr' ? 'tarifs' : 'pricing')),
                'priceSpecification' => [
                    '@type' => 'UnitPriceSpecification',
                    'price' => number_format($price, 2, '.', ''),
                    'priceCurrency' => 'MAD',
                    'unitCode' => 'MON',
                    'referenceQuantity' => ['@type' => 'QuantitativeValue', 'value' => 1, 'unitCode' => 'MON'],
                ],
            ];
        }
        $desc = [
            'fr' => 'Logiciel SaaS de gestion de location de voitures : flotte, réservations, contrats électroniques, facturation, site de réservation en ligne et application mobile.',
            'en' => 'Cloud car rental management software: fleet, bookings, e-signed rental agreements, invoicing, online booking website and mobile app.',
            'ar' => 'برنامج سحابي لتسيير وكالات كراء السيارات: الأسطول، الحجوزات، العقود الإلكترونية، الفواتير، موقع حجز وتطبيق جوال.',
        ];
        $node = [
            '@type' => 'SoftwareApplication',
            '@id'   => gp_base_url() . '/#software',
            'name'  => GP_BRAND,
            'applicationCategory' => 'BusinessApplication',
            'applicationSubCategory' => 'Car rental management software',
            'operatingSystem' => 'Web, iOS, Android',
            'url'   => gp_abs_url($path),
            'inLanguage' => ['fr', 'ar', 'en'],
            'description' => $desc[$lang] ?? $desc['fr'],
            'publisher' => ['@id' => gp_base_url() . '/#organization'],
            'featureList' => [
                'Gestion de flotte et maintenance',
                'Réservations anti-doublon',
                'Contrats PDF et signature électronique',
                'Scan CIN et permis (OCR)',
                'Facturation et encaissements',
                'Site vitrine de réservation en ligne',
                'Application mobile iOS / Android',
                'Inspection des dommages par IA',
            ],
        ];
        if ($offers) {
            $prices = array_map(static fn($o) => (float)$o['price'], $offers);
            $node['offers'] = [
                '@type' => 'AggregateOffer',
                'priceCurrency' => 'MAD',
                'lowPrice' => number_format(min($prices), 2, '.', ''),
                'highPrice' => number_format(max($prices), 2, '.', ''),
                'offerCount' => count($offers),
                'offers' => $offers,
            ];
        }
        // NOTE: add 'aggregateRating' ONLY when backed by real, visible reviews
        // (e.g. Capterra / G2 / on-site testimonials with ratings).
        return $node;
    }

    /** $items = [['name' => 'Accueil', 'path' => '/'], ...] */
    function gp_schema_breadcrumb(array $items): array
    {
        $list = [];
        foreach (array_values($items) as $i => $it) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => (string)$it['name'],
                'item' => gp_abs_url((string)$it['path']),
            ];
        }
        return ['@type' => 'BreadcrumbList', 'itemListElement' => $list];
    }

    /** $faq = [['q' => '...', 'a' => '...'], ...] — answers must be visible on the page. */
    function gp_schema_faq(array $faq): ?array
    {
        if (!$faq) {
            return null;
        }
        $main = [];
        foreach ($faq as $f) {
            $main[] = [
                '@type' => 'Question',
                'name' => strip_tags((string)$f['q']),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags((string)$f['a'])],
            ];
        }
        return ['@type' => 'FAQPage', 'mainEntity' => $main];
    }

    /** Render a visible breadcrumb trail (matches gp_schema_breadcrumb). */
    function gp_breadcrumb_html(array $items, string $class = 'gp-breadcrumb'): string
    {
        $h = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
        $out = [];
        $last = count($items) - 1;
        foreach (array_values($items) as $i => $it) {
            $out[] = $i === $last
                ? '<span aria-current="page">' . $h($it['name']) . '</span>'
                : '<a href="' . $h($it['path']) . '">' . $h($it['name']) . '</a>';
        }
        return '<nav class="' . $h($class) . '" aria-label="Fil d\'Ariane">' . implode(' <span aria-hidden="true">›</span> ', $out) . '</nav>';
    }
}
