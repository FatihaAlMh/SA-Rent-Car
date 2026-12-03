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

$tid     = gp_tenant_id();
$agentId = (int)$_SESSION['id_Gbutkm'];
gp_load_permissions($conn, $agentId);

$action = trim((string)($_POST['action'] ?? ''));

try {
    switch ($action) {
        case 'create_ticket':
            if (!gp_plan_allows($conn, $tid, 'priority_support')) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'Le Support Prioritaire est réservé au plan Enterprise Illimité.']);
                exit;
            }
            $subject  = trim((string)($_POST['subject'] ?? ''));
            $priority = in_array($_POST['priority'] ?? 'high', ['normal', 'high', 'urgent'], true) ? $_POST['priority'] : 'high';
            $message  = trim((string)($_POST['message'] ?? ''));
            if ($subject === '' || $message === '') {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Sujet et message sont obligatoires.']);
                exit;
            }
            $conn->prepare('INSERT INTO saas_tickets (tenant_id, agent_id, subject, priority, message) VALUES (?, ?, ?, ?, ?)')
                 ->execute([$tid, $agentId, $subject, $priority, $message]);
            gp_saas_log($conn, null, $tid, 'support_ticket', "Ticket prioritaire ({$priority}) : {$subject}");
            echo json_encode(['ok' => true, 'message' => 'Ticket prioritaire envoyé au support dédié !']);
            break;

        case 'create_api_key':
            if (!gp_plan_allows($conn, $tid, 'exports_api') || !gp_is_super_admin()) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'Accès API réservé au Super Admin du plan Enterprise Illimité.']);
                exit;
            }
            $label = trim((string)($_POST['label'] ?? 'Clé API Production'));
            $key = 'gp_live_' . bin2hex(random_bytes(24));
            $conn->prepare('INSERT INTO saas_api_keys (tenant_id, label, api_key) VALUES (?, ?, ?)')
                 ->execute([$tid, $label, $key]);
            gp_saas_log($conn, null, $tid, 'api_key_created', "Clé API générée : {$label}");
            echo json_encode(['ok' => true, 'api_key' => $key, 'message' => 'Clé API générée avec succès.']);
            break;

        case 'revoke_api_key':
            if (!gp_plan_allows($conn, $tid, 'exports_api') || !gp_is_super_admin()) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'Accès refusé.']);
                exit;
            }
            $id = (int)($_POST['id'] ?? 0);
            $conn->prepare('DELETE FROM saas_api_keys WHERE id = ? AND tenant_id = ?')->execute([$id, $tid]);
            echo json_encode(['ok' => true, 'message' => 'Clé API révoquée.']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'Action inconnue.']);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
