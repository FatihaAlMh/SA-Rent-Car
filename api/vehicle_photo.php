<?php
/**
 * SA Rent Car — Secure Read-Only Vehicle Photo Endpoint (DB-Backed)
 * ------------------------------------------------------------------
 * URL: /api/vehicle_photo.php?id={vehicule_id}
 * - Serves vehicle images directly from MySQL (`vehicule_media` LONGBLOB).
 * - Enforces tenant access: public only if the vehicle's tenant has an active
 *   storefront enabled, OR if the requester is authenticated for that tenant / SaaS Owner.
 * - Strict anti-sniff & sandbox headers (`X-Content-Type-Options: nosniff`, `CSP: default-src 'none'`).
 */
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
require_once dirname(__DIR__) . '/function/media.php';
gp_start_session();
require_once dirname(__DIR__) . '/function/connection_BD/index.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    exit;
}

gp_ensure_vehicle_media_schema($conn);
$db = function_exists('gp_db_read') ? gp_db_read() : $conn;

// Fetch vehicle ownership & legacy image field
$stV = $db->prepare('SELECT id, tenant_id, image FROM vehicule WHERE id = ? LIMIT 1');
$stV->execute([$id]);
$veh = $stV->fetch(PDO::FETCH_ASSOC);
if (!$veh) {
    http_response_code(404);
    exit;
}

$tid = (int)($veh['tenant_id'] ?? 1);

// Access control: allowed if SaaS Owner, authenticated user of same tenant, OR tenant has active storefront
$isAuthorized = gp_is_saas_owner()
    || (!empty($_SESSION['id_Gbutkm']) && gp_tenant_id() === $tid);

if (!$isAuthorized) {
    $access = gp_check_tenant_access($conn, $tid);
    if (!$access['allowed'] || !gp_plan_allows($conn, $tid, 'storefront')) {
        http_response_code(403);
        exit;
    }
}

// Security headers for binary media responses
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; sandbox");
header('Cache-Control: public, max-age=86400');

// 1) Serve from secure MySQL `vehicule_media` table
$stM = $db->prepare('SELECT mime_type, sha256, size_bytes, image_data FROM vehicule_media WHERE vehicule_id = ? LIMIT 1');
$stM->execute([$id]);
$media = $stM->fetch(PDO::FETCH_ASSOC);

if ($media && !empty($media['image_data'])) {
    $etag = '"' . $media['sha256'] . '"';
    header('ETag: ' . $etag);
    if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim((string)$_SERVER['HTTP_IF_NONE_MATCH']) === $etag) {
        http_response_code(304);
        exit;
    }
    header('Content-Type: ' . $media['mime_type']);
    header('Content-Length: ' . (int)$media['size_bytes']);
    echo $media['image_data'];
    exit;
}

// 2) Safe fallback for un-migrated legacy vehicles (strict basename + extension whitelist, no traversal)
$legacy = (string)($veh['image'] ?? '');
if ($legacy !== '' && !str_starts_with($legacy, 'db:')) {
    $base = basename($legacy);
    $ext  = strtolower(pathinfo($base, PATHINFO_EXTENSION));
    $path = dirname(__DIR__) . '/image/car/' . $base;
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) && is_file($path)) {
        $mimeMap = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
        header('Content-Type: ' . $mimeMap[$ext]);
        header('Content-Length: ' . (int)filesize($path));
        readfile($path);
        exit;
    }
}

// 3) Clean default placeholder
$fallback = dirname(__DIR__) . '/img/hero-car-topdown.png';
if (is_file($fallback)) {
    header('Content-Type: image/png');
    header('Content-Length: ' . (int)filesize($fallback));
    readfile($fallback);
    exit;
}
http_response_code(404);
