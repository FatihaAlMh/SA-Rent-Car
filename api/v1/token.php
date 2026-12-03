<?php
/**
 * OAuth2-style Client Credentials / API-Key -> Short-Lived Rotating JWT Token Exchange
 * POST /api/v1/token.php  (Header X-API-Key: gp_live_... OR JSON/form {"api_key":"..."})
 */
require_once dirname(__DIR__, 2) . '/function/security.php';
require_once dirname(__DIR__, 2) . '/function/saas.php';
require_once dirname(__DIR__, 2) . '/function/connection_BD/index.php';

header('Content-Type: application/json; charset=utf-8');

gp_rate_limit($conn, 'api_v1_token', 30, 60);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed. Use POST.']);
    exit;
}

$rawJson = json_decode((string)file_get_contents('php://input'), true) ?: [];
$apiKey  = trim((string)($_SERVER['HTTP_X_API_KEY'] ?? $_POST['api_key'] ?? $rawJson['api_key'] ?? ''));

if ($apiKey === '') {
    http_response_code(401);
    echo json_encode(['error' => 'X-API-Key required']);
    exit;
}

$st = $conn->prepare('SELECT id, tenant_id, label FROM saas_api_keys WHERE api_key = ? AND is_active = 1 LIMIT 1');
$st->execute([$apiKey]);
$kRow = $st->fetch(PDO::FETCH_ASSOC);

if (!$kRow) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid or revoked API key']);
    exit;
}

$tid = (int)$kRow['tenant_id'];
$access = gp_check_tenant_access($conn, $tid);
if (!$access['allowed'] || !gp_plan_allows($conn, $tid, 'exports_api')) {
    http_response_code(403);
    echo json_encode(['error' => 'Enterprise Illimité plan required']);
    exit;
}

$conn->prepare('UPDATE saas_api_keys SET last_used_at = NOW() WHERE id = ?')->execute([(int)$kRow['id']]);

$ttl = 900; // 15 minutes short-lived JWT
$jwt = gp_jwt_issue([
    'sub'       => 'api_key:' . $kRow['id'],
    'tenant_id' => $tid,
    'scope'     => 'export:read webhooks:manage',
], $ttl);

echo json_encode([
    'token_type'   => 'Bearer',
    'access_token' => $jwt,
    'expires_in'   => $ttl,
    'tenant_id'    => $tid,
], JSON_UNESCAPED_UNICODE);
