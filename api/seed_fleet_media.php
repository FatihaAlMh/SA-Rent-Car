<?php
/**
 * SA Rent Car — SaaS Owner One-Click Fleet & DB Media Seeder
 * Strictly protected: requires active SaaS Owner session.
 * Usage on cPanel: log in as SaaS Owner, then open /api/seed_fleet_media.php?tenant_id=1
 */
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');

if (!gp_is_saas_owner()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Accès strictement réservé au SaaS Owner connecté.']);
    exit;
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/cli/seed_fleet_media.php';

$tid = isset($_REQUEST['tenant_id']) ? max(1, (int)$_REQUEST['tenant_id']) : 1;
$addMissing = !isset($_REQUEST['add_missing']) || $_REQUEST['add_missing'] !== '0';

$res = gp_run_fleet_media_seed($conn, $tid, $addMissing);
if (!empty($res['ok']) && function_exists('gp_cache_invalidate_tenant')) {
    gp_cache_invalidate_tenant($tid);
}
echo json_encode($res, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
