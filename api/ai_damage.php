<?php
/**
 * SA Rent Car — AI Vehicle Damage Inspection API
 * Authenticated, tenant-isolated, CSRF-protected endpoint for the dashboard service.
 */
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
require_once dirname(__DIR__) . '/function/rbac.php';
gp_start_session();
require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/ai_damage_helper.php';

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['id_Gbutkm'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Session expirée. Veuillez vous reconnecter.']);
    exit;
}

gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);
if (!gp_can_any(['vehicule', 'contrat', 'entretien'])) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Accès refusé pour votre rôle.']);
    exit;
}

gp_ensure_ai_damage_table($conn);

$tid = gp_tenant_id();
$agentId = (int)$_SESSION['id_Gbutkm'];
$action = trim((string)($_GET['action'] ?? $_POST['action'] ?? 'list'));

if ($action === 'list') {
    $st = $conn->prepare("
        SELECT id, rental_order_id, vehicule_id, vehicle_model, area, before_image, after_image,
               engine, confidence_threshold, new_count, uncertain_count, existing_count,
               admin_decision, admin_notes, decided_at, created_at
        FROM ai_damage_inspections
        WHERE tenant_id = ?
        ORDER BY id DESC
        LIMIT 30
    ");
    $st->execute([$tid]);
    echo json_encode(['ok' => true, 'items' => $st->fetchAll(PDO::FETCH_ASSOC)], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'detail') {
    $id = (int)($_GET['id'] ?? 0);
    $st = $conn->prepare("SELECT * FROM ai_damage_inspections WHERE id = ? AND tenant_id = ? LIMIT 1");
    $st->execute([$id, $tid]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'message' => 'Inspection introuvable.']);
        exit;
    }
    $cmp = json_decode((string)$row['comparison_json'], true) ?: ['new_damages' => [], 'uncertain' => [], 'existing' => []];
    $beforeDets = json_decode((string)$row['before_detections_json'], true) ?: [];
    echo json_encode([
        'ok'                => true,
        'inspection_id'     => (int)$row['id'],
        'rental_order_id'   => $row['rental_order_id'],
        'vehicle_model'     => $row['vehicle_model'],
        'area'              => $row['area'],
        'engine'            => $row['engine'],
        'before_image'      => $row['before_image'],
        'after_image'       => $row['after_image'],
        'before_detections' => $beforeDets,
        'verdict'           => $cmp['verdict'] ?? (count($cmp['new_damages'] ?? []) > 0 ? 'new_damage_detected' : 'no_new_damage'),
        'summary'           => $cmp['summary'] ?? '',
        'new_damages'       => $cmp['new_damages'] ?? [],
        'uncertain'         => $cmp['uncertain'] ?? [],
        'existing'          => $cmp['existing'] ?? [],
        'disclaimer'        => $cmp['disclaimer'] ?? "Résultats IA indicatifs uniquement. Décision finale par l'administrateur.",
        'admin_decision'    => $row['admin_decision'],
        'admin_notes'       => $row['admin_notes'] ?? '',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

if (!gp_verify_csrf()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Jeton CSRF invalide. Rechargez la page.']);
    exit;
}

if ($action === 'decision') {
    $id = (int)($_POST['inspection_id'] ?? 0);
    $decision = trim((string)($_POST['admin_decision'] ?? 'pending'));
    $notes = trim((string)($_POST['admin_notes'] ?? ''));
    if (!in_array($decision, ['pending', 'confirmed', 'dismissed'], true)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'message' => 'Décision invalide.']);
        exit;
    }
    $upd = $conn->prepare("
        UPDATE ai_damage_inspections
        SET admin_decision = ?, admin_notes = ?, decided_by = ?, decided_at = NOW()
        WHERE id = ? AND tenant_id = ?
    ");
    $upd->execute([$decision, substr($notes, 0, 1500), $agentId, $id, $tid]);
    echo json_encode(['ok' => true, 'message' => 'Décision administrateur enregistrée.']);
    exit;
}

if ($action === 'analyze') {
    gp_rate_limit($conn, 'ai_damage_analyze', 25, 60);

    $orderId      = trim((string)($_POST['rental_order_id'] ?? ''));
    $vehiculeId   = !empty($_POST['vehicule_id']) ? (int)$_POST['vehicule_id'] : null;
    $vehicleModel = trim((string)($_POST['vehicle_model'] ?? ''));
    $area         = trim((string)($_POST['area'] ?? 'front_bumper'));
    $conf         = max(0.20, min(0.95, (float)($_POST['confidence_threshold'] ?? 0.50)));

    if ($vehicleModel === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'message' => 'Veuillez renseigner le modèle du véhicule.']);
        exit;
    }
    if (empty($_FILES['before_image']['tmp_name']) || empty($_FILES['after_image']['tmp_name'])) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'message' => 'Veuillez téléverser les deux photos (Avant et Après location).']);
        exit;
    }

    $uploadDir = dirname(__DIR__) . '/file_accident/ai_inspect';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0775, true);
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $saveUpload = function (array $file, string $prefix) use ($uploadDir, $allowedMime, $tid): array {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Erreur lors du téléversement du fichier.');
        }
        if (($file['size'] ?? 0) > 12 * 1024 * 1024) {
            throw new RuntimeException('Image trop volumineuse (max 12 Mo).');
        }
        $info = @getimagesize($file['tmp_name']);
        if (!$info || empty($allowedMime[$info['mime'] ?? ''])) {
            throw new RuntimeException('Format non supporté. Utilisez JPEG, PNG ou WEBP.');
        }
        $ext = $allowedMime[$info['mime']];
        $fname = sprintf('t%d_%s_%s_%s.%s', $tid, $prefix, date('YmdHis'), bin2hex(random_bytes(4)), $ext);
        $dest = $uploadDir . '/' . $fname;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new RuntimeException('Impossible de sauvegarder la photo sur le serveur.');
        }
        return ['abs' => $dest, 'rel' => 'file_accident/ai_inspect/' . $fname];
    };

    try {
        $before = $saveUpload($_FILES['before_image'], 'before');
        $after  = $saveUpload($_FILES['after_image'], 'after');
    } catch (RuntimeException $e) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'message' => $e->getMessage()]);
        exit;
    }

    // 1. Try Google Gemini Vision AI first (real multimodal AI comparison directly from cPanel!)
    $aiResult = gp_ai_try_gemini_vision($before['abs'], $after['abs'], $vehicleModel, $area);

    // 2. Try FastAPI Mask R-CNN / YOLOv8 engine if configured in .env
    if ($aiResult === null) {
        $aiResult = gp_ai_try_fastapi_engine(
            $before['abs'],
            $after['abs'],
            $tid,
            $orderId !== '' ? $orderId : ('manual_' . time()),
            $vehicleModel,
            $area,
            $conf
        );
    }

    // 3. Built-in PHP GD structural analyzer + IoU fallback
    if ($aiResult === null) {
        $beforeMeta = gp_ai_extract_surface_anomalies($before['abs'], $conf);
        $afterMeta  = gp_ai_extract_surface_anomalies($after['abs'], $conf);
        $comparison = gp_ai_compare_detections($beforeMeta, $afterMeta, $vehicleModel, $conf);
        $aiResult = [
            'engine'            => 'builtin-gd-iou',
            'before_detections' => $beforeMeta['detections'],
            'comparison'        => $comparison,
        ];
    }

    $cmp = $aiResult['comparison'];
    $newCount = count($cmp['new_damages'] ?? []);
    $uncCount = count($cmp['uncertain'] ?? []);
    $extCount = count($cmp['existing'] ?? []);

    $ins = $conn->prepare("
        INSERT INTO ai_damage_inspections
            (tenant_id, rental_order_id, vehicule_id, vehicle_model, area, before_image, after_image,
             engine, confidence_threshold, before_detections_json, comparison_json,
             new_count, uncertain_count, existing_count, created_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $ins->execute([
        $tid,
        $orderId,
        $vehiculeId,
        $vehicleModel,
        $area,
        $before['rel'],
        $after['rel'],
        $aiResult['engine'],
        $conf,
        json_encode($aiResult['before_detections'], JSON_UNESCAPED_UNICODE),
        json_encode($cmp, JSON_UNESCAPED_UNICODE),
        $newCount,
        $uncCount,
        $extCount,
        $agentId,
    ]);
    $newId = (int)$conn->lastInsertId();

    echo json_encode([
        'ok'                => true,
        'inspection_id'     => $newId,
        'engine'            => $aiResult['engine'],
        'before_image'      => $before['rel'],
        'after_image'       => $after['rel'],
        'before_detections' => $aiResult['before_detections'],
        'verdict'           => $cmp['verdict'] ?? ($newCount > 0 ? 'new_damage_detected' : ($uncCount > 0 ? 'needs_review' : 'no_new_damage')),
        'summary'           => $cmp['summary'] ?? '',
        'new_damages'       => $cmp['new_damages'] ?? [],
        'uncertain'         => $cmp['uncertain'] ?? [],
        'existing'          => $cmp['existing'] ?? [],
        'disclaimer'        => $cmp['disclaimer'] ?? '',
        'admin_decision'    => 'pending',
        'admin_notes'       => '',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'message' => 'Action inconnue.']);
