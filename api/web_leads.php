<?php
/**
 * SA Rent Car — Unclaimed Web Client Leads Notification & Atomic Claim API
 * Visible to every staff member who has `client = yes` (Commercial, Admin, Manager, Comptoir).
 * First agent to click "Prendre en charge" wins exclusive ownership of the client!
 */
require_once dirname(__DIR__) . '/function/permis_helper.php';
require_once dirname(__DIR__) . '/function/commercial_helper.php';
gp_cors_headers();

require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/rbac.php';

gp_ensure_commercial_schema($conn);
header('Content-Type: application/json; charset=utf-8');

$auth = gp_resolve_api_auth($conn);
if (!$auth) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Authentification requise.']);
    exit;
}

$agentId  = (int)$auth['agent_id'];
$tenantId = (int)$auth['tenant_id'];

gp_load_permissions($conn, $agentId);
if (!gp_can('client') && !gp_is_super_admin()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Accès refusé : permission Clients requise.']);
    exit;
}

$raw = file_get_contents('php://input');
$jsonBody = (is_string($raw) && $raw !== '') ? (json_decode($raw, true) ?: []) : [];
$in = array_merge($_POST, $jsonBody);
$action = trim((string)($_GET['action'] ?? $in['action'] ?? 'poll'));

if ($action === 'poll') {
    $st = $conn->prepare("
        SELECT c.id, c.nom, c.prenom, c.tel, c.email, c.permis, c.cin, c.pays,
               COALESCE(c.web_created_at, NOW()) AS created_at
        FROM client c
        WHERE c.tenant_id = :t
          AND c.lead_source = 'web'
          AND c.owner_agent_id IS NULL
        ORDER BY c.id DESC
        LIMIT 10
    ");
    $st->execute([':t' => $tenantId]);
    $leads = $st->fetchAll(PDO::FETCH_ASSOC);

    $cntSt = $conn->prepare("
        SELECT COUNT(*)
        FROM client
        WHERE tenant_id = :t AND lead_source = 'web' AND owner_agent_id IS NULL
    ");
    $cntSt->execute([':t' => $tenantId]);
    $count = (int)$cntSt->fetchColumn();

    echo json_encode([
        'ok'             => true,
        'unclaimed_count'=> $count,
        'leads'          => $leads,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'claim' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $clientId = (int)($in['client_id'] ?? 0);
    if ($clientId <= 0) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'client_id requis.']);
        exit;
    }
    $res = gp_claim_web_lead($conn, $clientId, $tenantId, $agentId);
    http_response_code(!empty($res['ok']) ? 200 : 409);
    echo json_encode($res, JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'error' => 'Action invalide.']);
