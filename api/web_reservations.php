<?php
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();
require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/rbac.php';

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['id_Gbutkm'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Non autorisé.']);
    exit;
}

$tid = gp_tenant_id();
gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);
if (!gp_can_any(['reservation', 'contrat']) && !gp_is_super_admin()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Accès refusé.']);
    exit;
}

// Ensure table & is_seen column exist
try {
    $hasTbl = $conn->query("SHOW TABLES LIKE 'public_booking_vouchers'")->fetchColumn();
    if (!$hasTbl) {
        echo json_encode(['ok' => true, 'unread_count' => 0, 'latest' => []]);
        exit;
    }
    try {
        $conn->exec("ALTER TABLE public_booking_vouchers ADD COLUMN IF NOT EXISTS is_seen TINYINT(1) NOT NULL DEFAULT 0");
        $conn->exec("ALTER TABLE public_booking_vouchers ADD COLUMN IF NOT EXISTS is_conflict TINYINT(1) NOT NULL DEFAULT 0");
        $conn->exec("ALTER TABLE public_booking_vouchers ADD COLUMN IF NOT EXISTS conflict_info VARCHAR(255) NULL");
    } catch (Throwable $e) {}
} catch (Throwable $e) {
    echo json_encode(['ok' => true, 'unread_count' => 0, 'latest' => []]);
    exit;
}

$action = trim((string)($_GET['action'] ?? $_POST['action'] ?? 'poll'));

if ($action === 'poll') {
    $st = $conn->prepare("
        SELECT pbv.id, pbv.reservation_id, pbv.voucher_code, pbv.date_livraison, pbv.date_reception,
               pbv.days_count, pbv.total_amount, pbv.is_conflict, pbv.conflict_info, pbv.created_at,
               c.nom AS client_nom, c.prenom AS client_prenom, c.tel AS client_tel,
               v.marque, v.modele, v.matricule
        FROM public_booking_vouchers pbv
        LEFT JOIN client c ON c.id = pbv.client_id
        LEFT JOIN vehicule v ON v.id = pbv.vehicule_id
        WHERE pbv.tenant_id = ? AND pbv.is_seen = 0
        ORDER BY pbv.id DESC
        LIMIT 5
    ");
    $st->execute([$tid]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);

    $cntSt = $conn->prepare("SELECT COUNT(*) FROM public_booking_vouchers WHERE tenant_id = ? AND is_seen = 0");
    $cntSt->execute([$tid]);
    $unread = (int)$cntSt->fetchColumn();

    echo json_encode([
        'ok'           => true,
        'unread_count' => $unread,
        'latest'       => $rows,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'mark_seen' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!gp_verify_csrf($_POST['_csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'message' => 'Jeton CSRF invalide.']);
        exit;
    }
    $vid = (int)($_POST['voucher_id'] ?? 0);
    if ($vid > 0) {
        $conn->prepare("UPDATE public_booking_vouchers SET is_seen = 1 WHERE id = ? AND tenant_id = ?")->execute([$vid, $tid]);
    } elseif (!empty($_POST['all'])) {
        $conn->prepare("UPDATE public_booking_vouchers SET is_seen = 1 WHERE tenant_id = ?")->execute([$tid]);
    }
    echo json_encode(['ok' => true]);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'message' => 'Action invalide.']);
