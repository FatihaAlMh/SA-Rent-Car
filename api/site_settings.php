<?php
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['id_Gbutkm'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Non autorisé.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !gp_verify_csrf($_POST['_csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Jeton CSRF invalide.']);
    exit;
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/rbac.php';

$tid = gp_tenant_id();
gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);

if (!gp_is_super_admin() || !gp_plan_allows($conn, $tid, 'storefront')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'La personnalisation du site web nécessite le rôle Admin et le plan Business Pro ou Enterprise.']);
    exit;
}

// Ensure table exists
gp_get_site_settings($conn, $tid);

$eyebrow  = trim((string)($_POST['hero_eyebrow'] ?? ''));
$title    = trim((string)($_POST['hero_title'] ?? ''));
$subtitle = trim((string)($_POST['hero_subtitle'] ?? ''));
$accent   = trim((string)($_POST['accent_color'] ?? '#c99cc9'));
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $accent)) $accent = '#c99cc9';
$theme    = ($_POST['default_theme'] ?? 'dark') === 'light' ? 'light' : 'dark';
$whatsapp = preg_replace('/[^0-9+]/', '', (string)($_POST['whatsapp'] ?? ''));
$insta    = trim((string)($_POST['instagram'] ?? ''));
$fb       = trim((string)($_POST['facebook'] ?? ''));
$showP    = !empty($_POST['show_prices']) ? 1 : 0;
$showA    = !empty($_POST['show_agencies']) ? 1 : 0;
$allowB   = !empty($_POST['allow_booking']) ? 1 : 0;
$showMap  = !empty($_POST['show_map']) ? 1 : 0;
$mapLatRaw = str_replace(',', '.', trim((string)($_POST['map_lat'] ?? '33.5731')));
$mapLngRaw = str_replace(',', '.', trim((string)($_POST['map_lng'] ?? '-7.5898')));
$mapLat   = (is_numeric($mapLatRaw) && (float)$mapLatRaw >= -90 && (float)$mapLatRaw <= 90) ? sprintf('%.6f', (float)$mapLatRaw) : '33.573100';
$mapLng   = (is_numeric($mapLngRaw) && (float)$mapLngRaw >= -180 && (float)$mapLngRaw <= 180) ? sprintf('%.6f', (float)$mapLngRaw) : '-7.589800';
$mapZoom  = max(5, min(18, (int)($_POST['map_zoom'] ?? 13)));
$mapLabel = mb_substr(trim((string)($_POST['map_label'] ?? '')), 0, 180);
$mapCov   = mb_substr(trim((string)($_POST['map_coverage_note'] ?? '')), 0, 255);

if ($title === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Le titre principal est obligatoire.']);
    exit;
}

try {
    $sql = "
        INSERT INTO saas_site_settings
            (tenant_id, hero_eyebrow, hero_title, hero_subtitle, accent_color, default_theme, whatsapp, instagram, facebook,
             show_prices, show_agencies, allow_booking, show_map, map_lat, map_lng, map_zoom, map_label, map_coverage_note)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            hero_eyebrow=VALUES(hero_eyebrow),
            hero_title=VALUES(hero_title),
            hero_subtitle=VALUES(hero_subtitle),
            accent_color=VALUES(accent_color),
            default_theme=VALUES(default_theme),
            whatsapp=VALUES(whatsapp),
            instagram=VALUES(instagram),
            facebook=VALUES(facebook),
            show_prices=VALUES(show_prices),
            show_agencies=VALUES(show_agencies),
            allow_booking=VALUES(allow_booking),
            show_map=VALUES(show_map),
            map_lat=VALUES(map_lat),
            map_lng=VALUES(map_lng),
            map_zoom=VALUES(map_zoom),
            map_label=VALUES(map_label),
            map_coverage_note=VALUES(map_coverage_note)
    ";
    $conn->prepare($sql)->execute([
        $tid, $eyebrow, $title, $subtitle, $accent, $theme, $whatsapp, $insta, $fb,
        $showP, $showA, $allowB, $showMap, $mapLat, $mapLng, $mapZoom, $mapLabel, $mapCov,
    ]);
    gp_cache_invalidate_tenant($tid);
    gp_publish_event($conn, $tid, 'site.updated', ['tenant_id' => $tid, 'accent_color' => $accent]);
    echo json_encode(['ok' => true, 'message' => 'Personnalisation de votre site vitrine enregistrée !']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
