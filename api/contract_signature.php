<?php
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();
require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/rbac.php';
require_once dirname(__DIR__) . '/function/contract_signature.php';
if (is_file(dirname(__DIR__) . '/function/cgl.php')) {
    require_once dirname(__DIR__) . '/function/cgl.php';
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !gp_verify_csrf($_POST['_csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Jeton CSRF invalide ou session expirée.']);
    exit;
}

gp_ensure_contract_signatures_table($conn);
$action = trim((string)($_POST['action'] ?? ''));

try {
    // 1. Agency staff generates or resends signing link for a contract
    if ($action === 'generate_or_resend') {
        if (empty($_SESSION['id_Gbutkm'])) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'message' => 'Connexion requise.']);
            exit;
        }
        $tid = gp_tenant_id();
        gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);
        if (!gp_can('contrat') && !gp_is_super_admin()) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'Permission contrat requise.']);
            exit;
        }

        $numContrat = trim((string)($_POST['num_contrat'] ?? ''));
        $forceResign = !empty($_POST['force_resign']);

        $cStmt = $conn->prepare("
            SELECT t.id, t.num_contrat, c.nom, c.prenom, c.tel
            FROM contrat t
            LEFT JOIN client c ON c.id = t.id_client
            WHERE t.num_contrat = ? AND t.tenant_id = ?
            LIMIT 1
        ");
        $cStmt->execute([$numContrat, $tid]);
        $contrat = $cStmt->fetch(PDO::FETCH_ASSOC);
        if (!$contrat) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Contrat introuvable pour votre espace.']);
            exit;
        }

        $sig = gp_create_or_resend_signature_link($conn, $tid, (int)$contrat['id'], $numContrat, $forceResign);
        gp_sig_record_event($conn, $sig, 'link_sent');
        $scheme = (function_exists('gp_is_https') && gp_is_https()) ? 'https' : 'http';
        $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $signUrl = $scheme . '://' . $host . '/sign_contrat.php?token=' . urlencode((string)$sig['sign_token']);

        $rawTel = trim((string)($contrat['tel'] ?? ''));
        $waPhone = preg_replace('/[^0-9]/', '', gp_normalize_whatsapp_phone($rawTel));
        $autoWa = gp_has_auto_whatsapp_gateway();
        $agencyOtp = (!$autoWa && $rawTel !== '') ? gp_prepare_agency_whatsapp_otp($conn, $sig, $rawTel) : null;

        $waText = "Bonjour " . trim(($contrat['prenom'] ?? '') . ' ' . ($contrat['nom'] ?? ''))
            . ", merci de consulter et signer électroniquement votre contrat de location N° {$numContrat} via ce lien sécurisé : {$signUrl}";
        if ($agencyOtp !== null) {
            $waText .= "\n\nVotre code OTP de vérification : *{$agencyOtp}*";
        } else {
            $waText .= "\n\nUn code OTP vous sera envoyé sur votre numéro WhatsApp pour ouvrir le contrat.";
        }
        $waUrl = ($waPhone !== '' ? "https://wa.me/{$waPhone}?text=" : "https://wa.me/?text=") . rawurlencode($waText);

        echo json_encode([
            'ok'         => true,
            'message'    => $forceResign
                ? 'Nouveau lien de re-signature généré et prêt à être renvoyé sur WhatsApp.'
                : 'Lien de signature généré et prêt à être envoyé sur WhatsApp !',
            'sign_url'   => $signUrl,
            'wa_url'     => $waUrl,
            'otp_mode'   => $autoWa ? 'auto_whatsapp_api' : 'agency_whatsapp',
            'otp_code'   => $agencyOtp,
            'sent_count' => (int)($sig['sent_count'] ?? 1),
            'status'     => (string)($sig['status'] ?? 'pending'),
            'expires_at' => (string)($sig['expires_at'] ?? ''),
        ]);
        exit;
    }

    // 1b. Public client requests 6-digit SMS OTP to unlock signing page
    if ($action === 'request_otp') {
        $token = trim((string)($_POST['token'] ?? ''));
        $sigRow = $token !== '' ? gp_find_signature_by_token($conn, $token) : null;
        if (!$sigRow) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Lien de signature invalide ou introuvable.']);
            exit;
        }
        if (!empty($sigRow['expires_at']) && strtotime((string)$sigRow['expires_at']) < time() && $sigRow['status'] !== 'signed') {
            http_response_code(410);
            echo json_encode(['ok' => false, 'message' => 'Ce lien de signature a expiré. Demandez un nouveau lien à l\'agence.']);
            exit;
        }

        $tid = (int)$sigRow['tenant_id'];
        $stCl = $conn->prepare("
            SELECT c.tel
            FROM contrat t
            LEFT JOIN client c ON c.id = t.id_client
            WHERE t.num_contrat = ? AND t.tenant_id = ?
            LIMIT 1
        ");
        $stCl->execute([$sigRow['num_contrat'], $tid]);
        $clientTel = (string)($stCl->fetchColumn() ?: '');
        $company = gp_get_tenant_company_vars($conn, $tid);
        $companyName = (string)($company['company_name'] ?? 'SA Rent Car');

        $res = gp_send_signature_otp($conn, $sigRow, $clientTel, $companyName);
        if (empty($res['ok'])) {
            http_response_code(isset($res['wait']) ? 429 : 422);
        }
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 1c. Public client verifies 6-digit OTP to unlock contract & signature pad
    if ($action === 'verify_otp') {
        $token = trim((string)($_POST['token'] ?? ''));
        $otp   = trim((string)($_POST['otp'] ?? ''));
        $sigRow = $token !== '' ? gp_find_signature_by_token($conn, $token) : null;
        if (!$sigRow) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Lien de signature invalide ou introuvable.']);
            exit;
        }
        if (!empty($sigRow['expires_at']) && strtotime((string)$sigRow['expires_at']) < time() && $sigRow['status'] !== 'signed') {
            http_response_code(410);
            echo json_encode(['ok' => false, 'message' => 'Ce lien de signature a expiré.']);
            exit;
        }

        $res = gp_verify_signature_otp($conn, $sigRow, $otp);
        if (!empty($res['ok'])) {
            gp_sig_record_event($conn, $sigRow, 'otp_verified', [
                'screen'       => $_POST['client_screen'] ?? '',
                'timezone'     => $_POST['client_timezone'] ?? '',
                'language'     => $_POST['client_language'] ?? '',
                'lat'          => $_POST['client_lat'] ?? null,
                'lng'          => $_POST['client_lng'] ?? null,
                'geo_accuracy' => $_POST['client_geo_accuracy'] ?? null,
            ]);
        } else {
            http_response_code(422);
        }
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 1d. Public client telemetry capture (screen, timezone, language, optional GPS)
    if ($action === 'capture_client_info') {
        $token = trim((string)($_POST['token'] ?? ''));
        $sigRow = $token !== '' ? gp_find_signature_by_token($conn, $token) : null;
        if (!$sigRow) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Lien introuvable.']);
            exit;
        }
        $captured = gp_sig_record_event($conn, $sigRow, 'geo_captured', [
            'screen'       => $_POST['client_screen'] ?? '',
            'timezone'     => $_POST['client_timezone'] ?? '',
            'language'     => $_POST['client_language'] ?? '',
            'lat'          => $_POST['client_lat'] ?? null,
            'lng'          => $_POST['client_lng'] ?? null,
            'geo_accuracy' => $_POST['client_geo_accuracy'] ?? null,
        ]);
        echo json_encode(['ok' => true, 'location' => $captured['location'] ?? '', 'device' => $captured['device'] ?? '']);
        exit;
    }

    // 2. Public client submits handwritten canvas signature via sign_token
    if ($action === 'submit_signature') {
        $token      = trim((string)($_POST['token'] ?? ''));
        $signerName = trim((string)($_POST['signer_name'] ?? ''));
        $accepted   = !empty($_POST['accept_cgl']);
        $sigDataUrl = trim((string)($_POST['signature_data'] ?? ''));

        if ($token === '' || $signerName === '' || !$accepted) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Veuillez saisir votre nom complet et accepter les conditions générales.']);
            exit;
        }
        if (strpos($sigDataUrl, 'data:image/png;base64,') !== 0) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Veuillez apposer votre signature dans le cadre prévu.']);
            exit;
        }

        $sigRow = gp_find_signature_by_token($conn, $token);
        if (!$sigRow) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Lien de signature invalide ou expiré.']);
            exit;
        }
        if (!empty($sigRow['expires_at']) && strtotime((string)$sigRow['expires_at']) < time() && $sigRow['status'] !== 'signed') {
            http_response_code(410);
            echo json_encode(['ok' => false, 'message' => 'Ce lien de signature a expiré. Demandez à l\'agence de vous renvoyer un nouveau lien.']);
            exit;
        }
        if (!gp_is_signature_otp_verified($sigRow)) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'Vérification par code OTP obligatoire avant de signer ce contrat.']);
            exit;
        }

        $rawPng = base64_decode(substr($sigDataUrl, strlen('data:image/png;base64,')), true);
        if ($rawPng === false || strlen($rawPng) < 200 || strlen($rawPng) > 2 * 1024 * 1024) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Image de signature invalide. Veuillez signer à nouveau.']);
            exit;
        }

        $sigDir = dirname(__DIR__) . '/image/signatures';
        if (!is_dir($sigDir)) {
            @mkdir($sigDir, 0775, true);
        }
        $safeFile = 'sig_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', (string)$sigRow['num_contrat']) . '_' . time() . '.png';
        if (file_put_contents($sigDir . '/' . $safeFile, $rawPng) === false) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'message' => 'Impossible d\'enregistrer la signature.']);
            exit;
        }

        $meta = gp_sig_record_event($conn, $sigRow, 'signed', [
            'screen'       => $_POST['client_screen'] ?? '',
            'timezone'     => $_POST['client_timezone'] ?? '',
            'language'     => $_POST['client_language'] ?? '',
            'lat'          => $_POST['client_lat'] ?? null,
            'lng'          => $_POST['client_lng'] ?? null,
            'geo_accuracy' => $_POST['client_geo_accuracy'] ?? null,
        ]);

        $signedAtSql = date('Y-m-d H:i:s');
        $proofPayload = implode('|', [
            (string)$sigRow['tenant_id'],
            (string)$sigRow['num_contrat'],
            $signerName,
            $signedAtSql,
            (string)($meta['ip'] ?? ''),
            (string)($meta['device'] ?? ''),
            (string)($meta['location'] ?? ''),
            $safeFile,
        ]);
        $proofHash = hash('sha256', $proofPayload);

        $upd = $conn->prepare("
            UPDATE contract_signatures
            SET status = 'signed',
                signer_name = ?,
                signer_ip = ?,
                signer_user_agent = ?,
                signer_device = ?,
                signer_os = ?,
                signer_browser = ?,
                signer_screen = COALESCE(?, signer_screen),
                signer_timezone = COALESCE(?, signer_timezone),
                signer_language = COALESCE(?, signer_language),
                signer_location = ?,
                signer_lat = COALESCE(?, signer_lat),
                signer_lng = COALESCE(?, signer_lng),
                signer_geo_accuracy = COALESCE(?, signer_geo_accuracy),
                proof_hash = ?,
                signature_file = ?,
                signed_at = ?
            WHERE id = ?
        ");
        $upd->execute([
            $signerName,
            $meta['ip'] ?? '',
            $meta['user_agent'] ?? '',
            $meta['device'] ?? null,
            $meta['os'] ?? null,
            $meta['browser'] ?? null,
            $meta['screen'] ?? null,
            $meta['timezone'] ?? null,
            $meta['language'] ?? null,
            $meta['location'] ?? null,
            $meta['lat'] ?? null,
            $meta['lng'] ?? null,
            $meta['geo_accuracy'] ?? null,
            $proofHash,
            $safeFile,
            $signedAtSql,
            (int)$sigRow['id'],
        ]);

        echo json_encode([
            'ok'             => true,
            'message'        => 'Merci ! Votre contrat a été signé électroniquement et transmis instantanément à l\'agence.',
            'signature_file' => 'image/signatures/' . $safeFile,
            'signed_at'      => date('d/m/Y H:i', strtotime($signedAtSql)),
            'proof_hash'     => $proofHash,
        ]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Action non reconnue.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
