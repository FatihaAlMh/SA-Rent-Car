<?php
/**
 * SA Rent Car — Dynamic XML Sitemap Generator
 * ------------------------------------------------------------------
 * Served via .htaccess rewrites:
 *   /sitemap.xml          -> sitemap.php?type=index
 *   /sitemap-pages.xml    -> sitemap.php?type=pages
 *   /sitemap-agences.xml  -> sitemap.php?type=agences
 *   /sitemap-blog.xml     -> sitemap.php?type=blog
 */
require_once __DIR__ . '/function/config.php';
require_once __DIR__ . '/function/seo.php';

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex, follow');
header('Cache-Control: public, max-age=3600');

$type  = isset($_GET['type']) ? strtolower(trim((string)$_GET['type'])) : 'index';
$today = gmdate('Y-m-d');
$xmlEscape = static fn(string $s): string => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";

// 1) Sitemap Index
if ($type === 'index') {
    echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach (['sitemap-pages.xml', 'sitemap-agences.xml', 'sitemap-blog.xml'] as $sub) {
        echo "  <sitemap>\n";
        echo '    <loc>' . $xmlEscape(gp_abs_url('/' . $sub)) . "</loc>\n";
        echo '    <lastmod>' . $today . "</lastmod>\n";
        echo "  </sitemap>\n";
    }
    echo "</sitemapindex>\n";
    exit;
}

// 2) Marketing & Multilingual Pages Sitemap (with xhtml:link hreflang)
if ($type === 'pages') {
    $pagesFile = __DIR__ . '/content/pages_data.php';
    $pagesMap  = is_file($pagesFile) ? (require $pagesFile) : [];

    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

    // Homepages (FR / EN / AR)
    $homeAlts = ['fr' => '/', 'en' => '/en/', 'ar' => '/ar/'];
    foreach ($homeAlts as $lang => $path) {
        echo "  <url>\n";
        echo '    <loc>' . $xmlEscape(gp_abs_url($path)) . "</loc>\n";
        echo '    <lastmod>' . $today . "</lastmod>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>1.0</priority>\n";
        foreach ($homeAlts as $hl => $hp) {
            echo '    <xhtml:link rel="alternate" hreflang="' . $hl . '" href="' . $xmlEscape(gp_abs_url($hp)) . "\" />\n";
        }
        echo '    <xhtml:link rel="alternate" hreflang="x-default" href="' . $xmlEscape(gp_abs_url('/')) . "\" />\n";
        echo "  </url>\n";
    }

    // Commercial, Feature & Regional pages
    foreach ($pagesMap as $key => $cfg) {
        $alts = $cfg['alternates'] ?? [];
        foreach (($cfg['langs'] ?? []) as $lang => $data) {
            $path = $data['path'] ?? null;
            if (!$path) {
                continue;
            }
            echo "  <url>\n";
            echo '    <loc>' . $xmlEscape(gp_abs_url($path)) . "</loc>\n";
            echo '    <lastmod>' . $today . "</lastmod>\n";
            echo "    <changefreq>monthly</changefreq>\n";
            echo '    <priority>' . ($cfg['priority'] ?? '0.8') . "</priority>\n";
            if (count($alts) > 1) {
                foreach ($alts as $hl => $hp) {
                    echo '    <xhtml:link rel="alternate" hreflang="' . $hl . '" href="' . $xmlEscape(gp_abs_url($hp)) . "\" />\n";
                }
                $xdef = $alts['fr'] ?? reset($alts);
                echo '    <xhtml:link rel="alternate" hreflang="x-default" href="' . $xmlEscape(gp_abs_url($xdef)) . "\" />\n";
            }
            echo "  </url>\n";
        }
    }

    echo "</urlset>\n";
    exit;
}

// 3) B2C Storefronts & City Directory Sitemap
if ($type === 'agences') {
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    // B2C Directory Hub
    echo "  <url>\n";
    echo '    <loc>' . $xmlEscape(gp_abs_url('/location-voiture/')) . "</loc>\n";
    echo '    <lastmod>' . $today . "</lastmod>\n";
    echo "    <changefreq>daily</changefreq>\n";
    echo "    <priority>0.9</priority>\n";
    echo "  </url>\n";

    try {
        require_once __DIR__ . '/function/connection_BD/index.php';
        require_once __DIR__ . '/function/saas.php';
        $db = function_exists('gp_db_read') ? gp_db_read() : $conn;
        gp_ensure_link_page_entitlement_schema($conn);

        // Active tenants with storefront or link_page entitlement (respecting per-tenant overrides)
        $stTenants = $db->query("
            SELECT t.id, t.slug, t.city, COALESCE(DATE(ss.updated_at), DATE(t.created_at)) AS lastmod,
                   COALESCE(t.override_storefront, p.can_storefront, 1) AS eff_storefront,
                   COALESCE(t.override_link_page, p.can_link_page, 1) AS eff_link_page,
                   COALESCE(ss.show_agencies, 1) AS show_agencies,
                   COALESCE(ss.allow_booking, 1) AS allow_booking
            FROM saas_tenants t
            LEFT JOIN saas_plans p ON p.id = t.plan_id
            LEFT JOIN saas_site_settings ss ON ss.tenant_id = t.id
            WHERE t.status IN ('active', 'trial')
              AND (t.subscription_end IS NULL OR t.subscription_end >= CURDATE())
              AND (COALESCE(t.override_storefront, p.can_storefront, 1) = 1
                   OR COALESCE(t.override_link_page, p.can_link_page, 1) = 1)
              AND t.slug != ''
            ORDER BY t.id ASC
        ");
        $tenants = $stTenants ? $stTenants->fetchAll(PDO::FETCH_ASSOC) : [];

        $citySlugs = [];
        foreach ($tenants as $t) {
            $slug = rawurlencode((string)$t['slug']);
            $lm   = !empty($t['lastmod']) ? (string)$t['lastmod'] : $today;

            if ((int)$t['eff_link_page'] === 1) {
                echo "  <url>\n";
                echo '    <loc>' . $xmlEscape(gp_abs_url("/l/{$slug}")) . "</loc>\n";
                echo '    <lastmod>' . $xmlEscape($lm) . "</lastmod>\n";
                echo "    <changefreq>weekly</changefreq>\n";
                echo "    <priority>0.7</priority>\n";
                echo "  </url>\n";
            }

            if ((int)$t['eff_storefront'] === 1) {
                $subPages = [
                    "/agences/{$slug}/"       => '0.8',
                    "/agences/{$slug}/flotte/" => '0.8',
                ];
                if (!empty($t['show_agencies'])) {
                    $subPages["/agences/{$slug}/agences/"] = '0.7';
                }
                if (!empty($t['allow_booking'])) {
                    $subPages["/agences/{$slug}/reserver/"] = '0.6';
                }
                foreach ($subPages as $p => $prio) {
                    echo "  <url>\n";
                    echo '    <loc>' . $xmlEscape(gp_abs_url($p)) . "</loc>\n";
                    echo '    <lastmod>' . $xmlEscape($lm) . "</lastmod>\n";
                    echo "    <changefreq>weekly</changefreq>\n";
                    echo "    <priority>{$prio}</priority>\n";
                    echo "  </url>\n";
                }
                if (!empty($t['city'])) {
                    $cs = gp_seo_slug((string)$t['city']);
                    if ($cs !== '') {
                        $citySlugs[$cs] = true;
                    }
                }
            }
        }

        // Also include cities from `agence` table of active storefront tenants
        $stCities = $db->query("
            SELECT DISTINCT a.ville
            FROM agence a
            INNER JOIN saas_tenants t ON t.id = a.tenant_id
            LEFT JOIN saas_plans p ON p.id = t.plan_id
            WHERE t.status IN ('active', 'trial')
              AND (t.subscription_end IS NULL OR t.subscription_end >= CURDATE())
              AND COALESCE(t.override_storefront, p.can_storefront, 1) = 1
              AND a.ville IS NOT NULL AND TRIM(a.ville) != ''
        ");
        if ($stCities) {
            foreach ($stCities->fetchAll(PDO::FETCH_COLUMN) as $cityName) {
                $cs = gp_seo_slug((string)$cityName);
                if ($cs !== '') {
                    $citySlugs[$cs] = true;
                }
            }
        }

        foreach (array_keys($citySlugs) as $cs) {
            echo "  <url>\n";
            echo '    <loc>' . $xmlEscape(gp_abs_url("/location-voiture/{$cs}/")) . "</loc>\n";
            echo '    <lastmod>' . $today . "</lastmod>\n";
            echo "    <changefreq>daily</changefreq>\n";
            echo "    <priority>0.8</priority>\n";
            echo "  </url>\n";
        }

        // Include B2C vehicle category landing pages (/location-voiture/categorie/{slug}/)
        $stCats = $db->query("
            SELECT DISTINCT g.categorie
            FROM categorie g
            INNER JOIN vehicule v ON v.id_categorie = g.id AND LOWER(COALESCE(v.etat_car,'park')) = 'park'
            INNER JOIN saas_tenants t ON t.id = g.tenant_id
            LEFT JOIN saas_plans p ON p.id = t.plan_id
            WHERE t.status IN ('active', 'trial')
              AND (t.subscription_end IS NULL OR t.subscription_end >= CURDATE())
              AND COALESCE(t.override_storefront, p.can_storefront, 1) = 1
              AND g.categorie IS NOT NULL AND TRIM(g.categorie) != ''
        ");
        if ($stCats) {
            $catSlugs = [];
            foreach ($stCats->fetchAll(PDO::FETCH_COLUMN) as $catName) {
                $cs = gp_seo_slug((string)$catName);
                if ($cs !== '') {
                    $catSlugs[$cs] = true;
                }
            }
            foreach (array_keys($catSlugs) as $cs) {
                echo "  <url>\n";
                echo '    <loc>' . $xmlEscape(gp_abs_url("/location-voiture/categorie/{$cs}/")) . "</loc>\n";
                echo '    <lastmod>' . $today . "</lastmod>\n";
                echo "    <changefreq>daily</changefreq>\n";
                echo "    <priority>0.8</priority>\n";
                echo "  </url>\n";
            }
        }
    } catch (Throwable $e) {
        // Fail gracefully with hub URL only if DB is unavailable
    }

    echo "</urlset>\n";
    exit;
}

// 4) Blog Sitemap
if ($type === 'blog') {
    $postsFile = __DIR__ . '/content/blog_posts.php';
    $posts     = is_file($postsFile) ? (require $postsFile) : [];

    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    echo "  <url>\n";
    echo '    <loc>' . $xmlEscape(gp_abs_url('/blog/')) . "</loc>\n";
    echo '    <lastmod>' . $today . "</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>0.8</priority>\n";
    echo "  </url>\n";

    foreach ($posts as $slug => $post) {
        $lm = $post['updated_at'] ?? ($post['published_at'] ?? $today);
        echo "  <url>\n";
        echo '    <loc>' . $xmlEscape(gp_abs_url('/blog/' . $slug . '/')) . "</loc>\n";
        echo '    <lastmod>' . $xmlEscape((string)$lm) . "</lastmod>\n";
        echo "    <changefreq>monthly</changefreq>\n";
        echo "    <priority>0.7</priority>\n";
        echo "  </url>\n";
    }
    echo "</urlset>\n";
    exit;
}

http_response_code(404);
echo '<error>Unknown sitemap type</error>';
