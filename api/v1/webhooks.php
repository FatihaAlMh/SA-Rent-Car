<?php
/**
 * Enterprise Webhooks CRUD API
 * - Validates outbound URL against SSRF (`gp_validate_outbound_url`)
 * - Encrypts webhook HMAC signing secret at rest via AES-256-GCM (`gp_encrypt`)
 * - Supports Bearer JWT, X-API-Key, or Enterprise Super Admin session + CSRF
 */
require_once dirname(__DIR__, 2) . '/function/security.php';
require_once dirname(__DIR__, 2) . '/function/saas.php';
require_once dirname(__DIR__, 2) . '/function/rbac.php';
require_once dirname(__DIR__, 2) . '/function/connection_BD/index.php';
gp_start_session();

header('Content-Type: application/json; charset=utf-8');
gp_rate_limit($conn, 'api_v1_webhooks', 40, 60);

$authHeader = gp_get_auth_header();
$apiKey     = trim((string)($_SERVER['HTTP_X_API_KEY'] ?? ''));
$tid        = 0;

if (preg_match('/^Bearer\s+(.+)$/i', $authHeader, $m)) {
    $claims = gp_jwt_verify(trim($m[1]));
    if (!$claims || empty($claims['tenant_id'])) {
        http_response_code(401);
        echo json_encode(['ok' => false, 'message' => 'Invalid Bearer JWT']);
        exit;
    }
    $tid = (int)$claims['tenant_id'];
} elseif ($apiKey !== '') {
    $st = $conn->prepare('SELECT id, tenant_id FROM saas_api_keys WHERE api_key = ? AND is_active = 1 LIMIT 1');
    $st->execute([$apiKey]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        http_response_code(401);
        echo json_encode(['ok' => false, 'message' => 'Invalid API key']);
        exit;
    }
    $tid = (int)$row['tenant_id'];
} elseif (!empty($_SESSION['id_Gbutkm'])) {
    $tid = gp_tenant_id();
    gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);
    if (!gp_is_super_admin()) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'message' => 'Super Admin role required']);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'GET' && !gp_verify_csrf($_POST['_csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'message' => 'Invalid CSRF token']);
        exit;
    }
} else {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Authentication required']);
    exit;
}

if (!gp_plan_allows($conn, $tid, 'exports_api')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Enterprise Illimité plan required']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'GET') {
    $st = $conn->prepare('SELECT id, event_topic, target_url, is_active, failure_count, circuit_open_until, created_at FROM sys_webhooks WHERE tenant_id = ? ORDER BY id DESC');
    $st->execute([$tid]);
    echo json_encode(['ok' => true, 'webhooks' => $st->fetchAll(PDO::FETCH_ASSOC)], JSON_UNESCAPED_UNICODE);
    exit;
}

$body = json_decode((string)file_get_contents('php://input'), true) ?: $_POST;
$action = trim((string)($body['action'] ?? ($method === 'DELETE' ? 'delete' : 'create')));

if ($action === 'delete') {
    $id = (int)($body['id'] ?? $_GET['id'] ?? 0);
    $conn->prepare('DELETE FROM sys_webhooks WHERE id = ? AND tenant_id = ?')->execute([$id, $tid]);
    echo json_encode(['ok' => true, 'message' => 'Webhook supprimé.']);
    exit;
}

$topic     = trim((string)($body['event_topic'] ?? '*'));
$targetUrl = trim((string)($body['target_url'] ?? ''));

$allowedTopics = ['*', 'reservation.created', 'vehicle.returned', 'site.updated', 'payment.recorded'];
if (!in_array($topic, $allowedTopics, true)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Topic invalide.']);
    exit;
}

if (!gp_validate_outbound_url($targetUrl)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'URL refusée par la protection SSRF (HTTPS public requis, adresses internes bloquées).']);
    exit;
}

$rawSecret = 'whsec_' . bin2hex(random_bytes(24));
$encSecret = gp_encrypt($rawSecret);

$ins = $conn->prepare('INSERT INTO sys_webhooks (tenant_id, event_topic, target_url, secret_enc) VALUES (?, ?, ?, ?)');
$ins->execute([$tid, $topic, $targetUrl, $encSecret]);

echo json_encode([
    'ok'             => true,
    'id'             => (int)$conn->lastInsertId(),
    'signing_secret' => $rawSecret,
    'message'        => 'Webhook enregistré avec signature HMAC-SHA256 chiffrée au repos.',
], JSON_UNESCAPED_UNICODE);
