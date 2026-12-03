<?php
/**
 * SA Rent Car — Unified Mobile REST API (React Native Expo Go + Flutter)
 * Supports both Multi-Tenant SaaS and Standalone deployments.
 */
require_once dirname(__DIR__) . '/function/permis_helper.php';
require_once dirname(__DIR__) . '/function/cin_helper.php';
require_once dirname(__DIR__) . '/function/commercial_helper.php';
gp_cors_headers();

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/security.php';
if (is_file(dirname(__DIR__) . '/function/saas.php')) {
    require_once dirname(__DIR__) . '/function/saas.php';
}
if (is_file(dirname(__DIR__) . '/function/contract_signature.php')) {
    require_once dirname(__DIR__) . '/function/contract_signature.php';
}
if (is_file(dirname(__DIR__) . '/function/ai_damage_helper.php')) {
    require_once dirname(__DIR__) . '/function/ai_damage_helper.php';
}

gp_ensure_cin_schema($conn);
gp_ensure_commercial_schema($conn);

function mob_out(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function mob_base_url(): string
{
    $isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
        || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $base = preg_replace('#/api$#', '', rtrim(str_replace('\\', '/', $scriptDir), '/'));
    return $scheme . '://' . $host . $base;
}

function mob_car_image_url(?string $img): ?string
{
    $img = trim((string)$img);
    if ($img === '') return null;
    if (preg_match('#^https?://#i', $img)) return $img;
    return mob_base_url() . '/api/mobile.php?action=car_image&file=' . rawurlencode(basename($img));
}

function mob_stream_image_file(string $path): void
{
    if (!is_file($path) || !is_readable($path)) {
        http_response_code(404);
        exit;
    }
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mimeMap = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
    ];
    $mime = $mimeMap[$ext] ?? (function_exists('mime_content_type') ? (mime_content_type($path) ?: 'application/octet-stream') : 'application/octet-stream');
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: ' . $mime);
    header('Cache-Control: public, max-age=86400');
    header('Content-Length: ' . filesize($path));
    readfile($path);
    exit;
}

$rawInput = file_get_contents('php://input');
$jsonBody = [];
if (is_string($rawInput) && $rawInput !== '') {
    $decoded = json_decode($rawInput, true);
    if (is_array($decoded)) {
        $jsonBody = $decoded;
    }
}
$in = array_merge($_POST, $jsonBody);
$action = trim((string)($_GET['action'] ?? $in['action'] ?? 'ping'));

// 1. Public health check & branding
if ($action === 'ping') {
    $company = 'SA Rent Car';
    $currency = 'MAD';
    try {
        $row = $conn->query("SELECT nom_ste, devis FROM compte LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            if (!empty($row['nom_ste'])) $company = (string)$row['nom_ste'];
            if (!empty($row['devis'])) $currency = (string)$row['devis'];
        }
    } catch (Throwable $e) {
    }
    mob_out([
        'ok'       => true,
        'app'      => 'SA Rent Car Mobile API',
        'version'  => '1.0.0',
        'company'  => $company,
        'currency' => $currency,
        'time'     => date('Y-m-d H:i:s'),
    ]);
}

// 1b. CORS-enabled Car & Asset Image Proxy (ensures Flutter Web/Mobile always load photos cleanly)
if ($action === 'car_image') {
    $file = basename((string)($_GET['file'] ?? ''));
    if ($file === '' || $file === '.' || $file === '..') {
        http_response_code(404);
        exit;
    }
    $root = dirname(__DIR__);
    $candidates = [
        $root . '/image/car/' . $file,
        $root . '/image/' . $file,
        $root . '/img/' . $file,
    ];
    foreach ($candidates as $path) {
        if (is_file($path)) {
            mob_stream_image_file($path);
        }
    }
    http_response_code(404);
    exit;
}

if ($action === 'asset_image') {
    $file = basename((string)($_GET['file'] ?? ''));
    if ($file === '' || $file === '.' || $file === '..') {
        http_response_code(404);
        exit;
    }
    $path = dirname(__DIR__) . '/img/' . $file;
    mob_stream_image_file($path);
}

if ($action === 'ai_damage_image') {
    $file = basename((string)($_GET['file'] ?? ''));
    if ($file === '' || $file === '.' || $file === '..') {
        http_response_code(404);
        exit;
    }
    $path = dirname(__DIR__) . '/file_accident/ai_inspect/' . $file;
    mob_stream_image_file($path);
}

// 2. Login -> issue Bearer token
if ($action === 'login') {
    $email = trim((string)($in['email'] ?? ''));
    $password = (string)($in['password'] ?? '');
    $device = trim((string)($in['device_name'] ?? 'Mobile App'));

    if ($email === '' || $password === '') {
        mob_out(['ok' => false, 'error' => 'E-mail et mot de passe requis.'], 400);
    }

    $st = $conn->prepare("SELECT id, nom, prenom, email, pass, role, id_agence, COALESCE(tenant_id, 1) AS tenant_id FROM agent WHERE email = :e LIMIT 1");
    $st->execute([':e' => $email]);
    $user = $st->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        mob_out(['ok' => false, 'error' => 'E-mail ou mot de passe incorrect.'], 401);
    }

    $check = gp_verify_password($password, (string)$user['pass']);
    if (!$check['valid']) {
        mob_out(['ok' => false, 'error' => 'E-mail ou mot de passe incorrect.'], 401);
    }

    $tenantId = (int)$user['tenant_id'];
    if (function_exists('gp_check_tenant_access')) {
        $access = gp_check_tenant_access($conn, $tenantId);
        if (!$access['allowed']) {
            mob_out(['ok' => false, 'error' => "L'abonnement de votre agence est inactif ou expiré."], 403);
        }
    }

    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', time() + 30 * 86400);
    $conn->prepare("INSERT INTO mobile_tokens (token, agent_id, tenant_id, device_name, expires_at, last_used_at) VALUES (:tok, :aid, :tid, :dev, :exp, NOW())")
        ->execute([
            ':tok' => $token,
            ':aid' => (int)$user['id'],
            ':tid' => $tenantId,
            ':dev' => substr($device, 0, 110),
            ':exp' => $expires,
        ]);

    // Fetch agency info
    $company = 'SA Rent Car';
    $currency = 'MAD';
    try {
        $stC = $conn->prepare("SELECT nom_ste, devis FROM compte WHERE tenant_id = :t LIMIT 1");
        $stC->execute([':t' => $tenantId]);
        $cRow = $stC->fetch(PDO::FETCH_ASSOC);
        if ($cRow) {
            $company = (string)($cRow['nom_ste'] ?: $company);
            $currency = (string)($cRow['devis'] ?: $currency);
        }
    } catch (Throwable $e) {
    }

    mob_out([
        'ok'    => true,
        'token' => $token,
        'expires_at' => $expires,
        'agent' => [
            'id'          => (int)$user['id'],
            'nom'         => (string)$user['nom'],
            'prenom'      => (string)$user['prenom'],
            'email'       => (string)$user['email'],
            'role'        => (string)$user['role'],
            'id_agence'   => $user['id_agence'] ? (int)$user['id_agence'] : null,
            'tenant_id'   => $tenantId,
            'can_contrat' => gp_agent_can_contrat($conn, [
                'agent_id' => (int)$user['id'],
                'role'     => (string)$user['role'],
            ]),
        ],
        'agency' => [
            'name'     => $company,
            'currency' => $currency,
        ],
    ]);
}

// All actions below require authentication
$auth = gp_resolve_api_auth($conn);
if (!$auth) {
    mob_out(['ok' => false, 'error' => 'Session expirée ou non authentifiée.'], 401);
}
$tenantId = (int)$auth['tenant_id'];
$agentId = (int)$auth['agent_id'];

if ($action === 'logout') {
    $tok = gp_get_bearer_token();
    if ($tok) {
        $conn->prepare("DELETE FROM mobile_tokens WHERE token = :t")->execute([':t' => $tok]);
    }
    mob_out(['ok' => true, 'message' => 'Déconnecté.']);
}

if ($action === 'me') {
    mob_out(['ok' => true, 'agent' => $auth['agent'], 'tenant_id' => $tenantId]);
}

// 3. Dashboard KPIs & Recent Activity
if ($action === 'dashboard') {
    $stV = $conn->prepare("SELECT COUNT(*) AS total, SUM(CASE WHEN LOWER(COALESCE(etat_car,'')) IN ('disponible','dispo','') THEN 1 ELSE 0 END) AS available FROM vehicule WHERE tenant_id = :t");
    $stV->execute([':t' => $tenantId]);
    $vStats = $stV->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'available' => 0];

    $stCl = $conn->prepare("SELECT COUNT(*) AS total, SUM(CASE WHEN permis_scan_recto IS NOT NULL AND permis_scan_recto <> '' THEN 1 ELSE 0 END) AS scanned FROM client WHERE tenant_id = :t");
    $stCl->execute([':t' => $tenantId]);
    $clStats = $stCl->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'scanned' => 0];

    $stCt = $conn->prepare("SELECT COUNT(*) FROM contrat WHERE tenant_id = :t");
    $stCt->execute([':t' => $tenantId]);
    $contractsTotal = (int)$stCt->fetchColumn();

    $stRes = $conn->prepare("SELECT COUNT(*) FROM reservation WHERE tenant_id = :t");
    $stRes->execute([':t' => $tenantId]);
    $resTotal = (int)$stRes->fetchColumn();

    $stRecent = $conn->prepare("
        SELECT r.id, r.date_livraison, r.date_reception, r.num_contrat,
               c.nom AS client_nom, c.prenom AS client_prenom, c.tel AS client_tel,
               v.marque, v.modele, v.matricule
        FROM reservation r
        LEFT JOIN client c ON c.id = r.id_client
        LEFT JOIN vehicule v ON v.id = r.id_vehicule
        WHERE r.tenant_id = :t
        ORDER BY r.id DESC
        LIMIT 8
    ");
    $stRecent->execute([':t' => $tenantId]);
    $recentRes = $stRecent->fetchAll(PDO::FETCH_ASSOC);

    mob_out([
        'ok' => true,
        'kpis' => [
            'vehicles_total'     => (int)$vStats['total'],
            'vehicles_available' => (int)$vStats['available'],
            'clients_total'      => (int)$clStats['total'],
            'permis_scanned'     => (int)$clStats['scanned'],
            'contracts_total'    => $contractsTotal,
            'reservations_total' => $resTotal,
        ],
        'recent_reservations' => $recentRes,
    ]);
}

// 4. Clients List (with Permis Scan Status & URLs)
if ($action === 'clients') {
    $q = trim((string)($_GET['q'] ?? ''));
    $filter = trim((string)($_GET['filter'] ?? 'all')); // all | scanned | unscanned
    $isComm = gp_is_commercial_role($auth['role'] ?? '');
    $sql = "
        SELECT id, nom, prenom, cin, permis, date_delivree, date_naissance,
               nationalite, pays, tel, email, adresse, sexe, type,
               permis_scan_recto, permis_scan_verso, permis_ocr_text, permis_scanned_at,
               owner_agent_id, lead_source
        FROM client
        WHERE tenant_id = :t
    ";
    $params = [':t' => $tenantId];
    if ($isComm) {
        $sql .= " AND owner_agent_id = :owner";
        $params[':owner'] = $agentId;
    }
    if ($q !== '') {
        $sql .= " AND (nom LIKE :q OR prenom LIKE :q OR cin LIKE :q OR permis LIKE :q OR tel LIKE :q OR email LIKE :q)";
        $params[':q'] = '%' . $q . '%';
    }
    if ($filter === 'scanned') {
        $sql .= " AND (permis_scan_recto IS NOT NULL AND permis_scan_recto <> '')";
    } elseif ($filter === 'unscanned') {
        $sql .= " AND (permis_scan_recto IS NULL OR permis_scan_recto = '')";
    }
    $sql .= " ORDER BY id DESC LIMIT 200";

    $st = $conn->prepare($sql);
    $st->execute($params);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    $mobTok = gp_get_bearer_token();
    foreach ($rows as &$r) {
        $r['id'] = (int)$r['id'];
        $r['recto_url'] = gp_permis_view_url($r['id'], 'recto', $r['permis_scan_recto'] ?? null, true, $mobTok);
        $r['verso_url'] = gp_permis_view_url($r['id'], 'verso', $r['permis_scan_verso'] ?? null, true, $mobTok);
        $r['has_permis_scan'] = !empty($r['permis_scan_recto']) || !empty($r['permis_scan_verso']);
        $r['export_zip_url'] = mob_base_url() . '/api/permis.php?action=export_client&format=zip&client_id=' . $r['id'] . '&token=' . urlencode((string)$mobTok);
        $r['export_json_url'] = mob_base_url() . '/api/permis.php?action=export_client&format=json&client_id=' . $r['id'] . '&token=' . urlencode((string)$mobTok);
    }
    mob_out(['ok' => true, 'clients' => $rows]);
}

// 5. Client Detail
if ($action === 'client_detail') {
    $id = (int)($_GET['id'] ?? 0);
    if (!gp_can_access_client_record($conn, $id, $tenantId, $agentId, $auth['role'] ?? '')) {
        mob_out(['ok' => false, 'error' => 'Accès refusé : ce client appartient à un autre commercial.'], 403);
    }
    $st = $conn->prepare("SELECT * FROM client WHERE id = :id AND tenant_id = :t LIMIT 1");
    $st->execute([':id' => $id, ':t' => $tenantId]);
    $c = $st->fetch(PDO::FETCH_ASSOC);
    if (!$c) mob_out(['ok' => false, 'error' => 'Client introuvable.'], 404);

    $mobTok = gp_get_bearer_token();
    $c['id'] = (int)$c['id'];
    $c['recto_url'] = gp_permis_view_url($c['id'], 'recto', $c['permis_scan_recto'] ?? null, true, $mobTok);
    $c['verso_url'] = gp_permis_view_url($c['id'], 'verso', $c['permis_scan_verso'] ?? null, true, $mobTok);
    $c['has_permis_scan'] = !empty($c['permis_scan_recto']) || !empty($c['permis_scan_verso']);
    $c['export_zip_url'] = mob_base_url() . '/api/permis.php?action=export_client&format=zip&client_id=' . $c['id'] . '&token=' . urlencode((string)$mobTok);

    $stCt = $conn->prepare("
        SELECT ct.id, ct.num_contrat, ct.date_livraison, ct.date_reception, ct.prix_jour,
               v.marque, v.modele, v.matricule
        FROM contrat ct
        LEFT JOIN vehicule v ON v.id = ct.id_vehicule
        WHERE ct.id_client = :cid AND ct.tenant_id = :t
        ORDER BY ct.id DESC LIMIT 20
    ");
    $stCt->execute([':cid' => $id, ':t' => $tenantId]);
    $contracts = $stCt->fetchAll(PDO::FETCH_ASSOC);

    mob_out(['ok' => true, 'client' => $c, 'contracts' => $contracts]);
}

// 6. Create Client (with optional inline Permis Recto/Verso base64 scan!)
if ($action === 'client_create') {
    $nom = trim((string)($in['nom'] ?? ''));
    $prenom = trim((string)($in['prenom'] ?? ''));
    if ($nom === '' || $prenom === '') {
        mob_out(['ok' => false, 'error' => 'Nom et prénom sont obligatoires.'], 400);
    }

    $ins = $conn->prepare("
        INSERT INTO client (
            nom, prenom, cin, date_validite, permis, date_delivree,
            passport, passport_validite, adresse, adresse_etranger,
            sexe, type, date_naissance, nationalite, pays, email, tel, tenant_id, owner_agent_id, lead_source
        ) VALUES (
            :nom, :prenom, :cin, :dv, :permis, :dd,
            :pass, :pv, :adr, '',
            :sexe, :type, :dn, :nat, :pays, :email, :tel, :t, :owner, 'agency'
        )
    ");
    $ins->execute([
        ':nom'    => $nom,
        ':prenom' => $prenom,
        ':cin'    => trim((string)($in['cin'] ?? '')),
        ':dv'     => trim((string)($in['date_validite'] ?? '')),
        ':permis' => trim((string)($in['permis'] ?? '')),
        ':dd'     => trim((string)($in['date_delivree'] ?? '')),
        ':pass'   => trim((string)($in['passport'] ?? '')),
        ':pv'     => trim((string)($in['passport_validite'] ?? '')),
        ':adr'    => trim((string)($in['adresse'] ?? '')),
        ':sexe'   => trim((string)($in['sexe'] ?? 'Homme')) ?: 'Homme',
        ':type'   => trim((string)($in['type'] ?? 'Particulier')) ?: 'Particulier',
        ':dn'     => trim((string)($in['date_naissance'] ?? '')),
        ':nat'    => trim((string)($in['nationalite'] ?? 'Marocaine')) ?: 'Marocaine',
        ':pays'   => trim((string)($in['pays'] ?? 'Maroc')) ?: 'Maroc',
        ':email'  => trim((string)($in['email'] ?? '')),
        ':tel'    => trim((string)($in['tel'] ?? '')),
        ':t'      => $tenantId,
        ':owner'  => $agentId,
    ]);
    $newId = (int)$conn->lastInsertId();

    $rectoFile = null;
    $versoFile = null;
    if (!empty($in['recto_base64'])) {
        $r1 = gp_save_permis_base64((string)$in['recto_base64'], $tenantId, $newId, 'recto');
        if ($r1['ok']) $rectoFile = $r1['filename'];
    }
    if (!empty($in['verso_base64'])) {
        $r2 = gp_save_permis_base64((string)$in['verso_base64'], $tenantId, $newId, 'verso');
        if ($r2['ok']) $versoFile = $r2['filename'];
    }
    if ($rectoFile || $versoFile) {
        $conn->prepare("UPDATE client SET permis_scan_recto = :r, permis_scan_verso = :v, permis_ocr_text = :ocr, permis_scanned_at = NOW() WHERE id = :id")
            ->execute([
                ':r'   => $rectoFile,
                ':v'   => $versoFile,
                ':ocr' => trim((string)($in['ocr_text'] ?? '')) ?: null,
                ':id'  => $newId,
            ]);
    }

    mob_out([
        'ok'        => true,
        'message'   => 'Client créé avec succès.',
        'client_id' => $newId,
        'recto_url' => gp_permis_view_url($newId, 'recto', $rectoFile, true, gp_get_bearer_token()),
        'verso_url' => gp_permis_view_url($newId, 'verso', $versoFile, true, gp_get_bearer_token()),
    ]);
}

// 7. Vehicles List
if ($action === 'vehicles') {
    $st = $conn->prepare("
        SELECT v.id, v.matricule, v.marque, v.modele, v.Carburant AS carburant,
               v.prix_jour, v.couleur, v.etat_car, v.km_compteur, v.image,
               c.categorie AS categorie_nom
        FROM vehicule v
        LEFT JOIN categorie c ON c.id = v.id_categorie
        WHERE v.tenant_id = :t
        ORDER BY v.id DESC
    ");
    $st->execute([':t' => $tenantId]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as &$v) {
        $v['id'] = (int)$v['id'];
        $v['prix_jour'] = (float)$v['prix_jour'];
        $v['image_url'] = mob_car_image_url($v['image'] ?? null);
    }
    mob_out(['ok' => true, 'vehicles' => $rows]);
}

// 8. Reservations List
if ($action === 'reservations') {
    $st = $conn->prepare("
        SELECT r.id, r.date_livraison, r.date_reception, r.num_contrat, r.id_client, r.id_vehicule,
               c.nom AS client_nom, c.prenom AS client_prenom, c.tel AS client_tel, c.permis AS client_permis,
               v.marque, v.modele, v.matricule, v.prix_jour
        FROM reservation r
        LEFT JOIN client c ON c.id = r.id_client
        LEFT JOIN vehicule v ON v.id = r.id_vehicule
        WHERE r.tenant_id = :t
        ORDER BY r.id DESC
        LIMIT 100
    ");
    $st->execute([':t' => $tenantId]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    mob_out(['ok' => true, 'reservations' => $rows]);
}

// 9. Contracts List + E-Signature Link Generation
if ($action === 'contracts') {
    $st = $conn->prepare("
        SELECT ct.id, ct.num_contrat, ct.date_livraison, ct.date_reception,
               ct.lieu_livraison, ct.lieu_reception, ct.prix_jour, ct.caution, ct.dateinsert,
               c.nom AS client_nom, c.prenom AS client_prenom, c.tel AS client_tel,
               v.marque, v.modele, v.matricule
        FROM contrat ct
        LEFT JOIN client c ON c.id = ct.id_client
        LEFT JOIN vehicule v ON v.id = ct.id_vehicule
        WHERE ct.tenant_id = :t
        ORDER BY ct.id DESC
        LIMIT 100
    ");
    $st->execute([':t' => $tenantId]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    mob_out(['ok' => true, 'contracts' => $rows]);
}

if ($action === 'contract_sign_link') {
    $contractId = (int)($in['contract_id'] ?? $_GET['contract_id'] ?? 0);
    if ($contractId <= 0 || !function_exists('gp_create_or_resend_signature_link')) {
        mob_out(['ok' => false, 'error' => 'Contrat invalide ou module e-signature indisponible.'], 400);
    }
    $stCt = $conn->prepare("
        SELECT ct.id, ct.num_contrat, c.nom AS client_nom, c.prenom AS client_prenom, c.tel AS client_tel
        FROM contrat ct
        LEFT JOIN client c ON c.id = ct.id_client
        WHERE ct.id = :id AND ct.tenant_id = :t
        LIMIT 1
    ");
    $stCt->execute([':id' => $contractId, ':t' => $tenantId]);
    $ctRow = $stCt->fetch(PDO::FETCH_ASSOC);
    if (!$ctRow) {
        mob_out(['ok' => false, 'error' => 'Contrat introuvable.'], 404);
    }
    $sig = gp_create_or_resend_signature_link($conn, $tenantId, (int)$ctRow['id'], (string)$ctRow['num_contrat']);
    $token = (string)($sig['sign_token'] ?? '');
    if ($token === '') {
        mob_out(['ok' => false, 'error' => 'Impossible de générer le lien de signature.'], 500);
    }
    $signUrl = mob_base_url() . '/sign_contrat.php?token=' . urlencode($token);
    $rawTel = trim((string)($ctRow['client_tel'] ?? ''));
    $waPhone = function_exists('gp_normalize_whatsapp_phone')
        ? preg_replace('/[^0-9]/', '', gp_normalize_whatsapp_phone($rawTel))
        : preg_replace('/[^0-9]/', '', $rawTel);
    $autoWa = function_exists('gp_has_auto_whatsapp_gateway') && gp_has_auto_whatsapp_gateway();
    $agencyOtp = (!$autoWa && $rawTel !== '' && function_exists('gp_prepare_agency_whatsapp_otp'))
        ? gp_prepare_agency_whatsapp_otp($conn, $sig, $rawTel)
        : null;

    $clientName = trim(($ctRow['client_prenom'] ?? '') . ' ' . ($ctRow['client_nom'] ?? ''));
    $waText = "Bonjour {$clientName}, merci de consulter et signer électroniquement votre contrat de location N° {$ctRow['num_contrat']} via ce lien sécurisé : {$signUrl}";
    if ($agencyOtp !== null) {
        $waText .= "\n\nVotre code OTP de vérification : *{$agencyOtp}*";
    } else {
        $waText .= "\n\nUn code OTP vous sera envoyé sur votre numéro WhatsApp pour ouvrir le contrat.";
    }
    $waUrl = ($waPhone !== '' ? "https://wa.me/{$waPhone}?text=" : "https://wa.me/?text=") . rawurlencode($waText);

    mob_out([
        'ok'           => true,
        'token'        => $token,
        'status'       => $sig['status'] ?? 'pending',
        'num_contrat'  => $ctRow['num_contrat'],
        'sign_url'     => $signUrl,
        'wa_url'       => $waUrl,
        'otp_mode'     => $autoWa ? 'auto_whatsapp_api' : 'agency_whatsapp',
        'otp_code'     => $agencyOtp,
        'masked_phone' => function_exists('gp_mask_phone') ? gp_mask_phone($rawTel) : $rawTel,
    ]);
}

// 10. Moroccan CNIE (Carte Nationale) OCR / MRZ Parse
if ($action === 'cin_parse') {
    if (!gp_agent_can_contrat($conn, $auth)) {
        mob_out(['ok' => false, 'error' => 'Accès refusé : seuls Admin, Manager d\'agence et Agent de comptoir peuvent scanner une CIN pour créer un contrat.'], 403);
    }

    $ocrText = trim((string)($in['ocr_text'] ?? $in['mrz_text'] ?? ''));
    $versoB64 = trim((string)($in['cin_verso_base64'] ?? ''));

    // If client sent photo without on-device OCR text, run server-side OCR fallback
    if ($ocrText === '' && $versoB64 !== '') {
        $ocrText = gp_ocr_image_remote_fallback($versoB64);
    }

    $parsed = gp_parse_moroccan_cnie($ocrText);

    // Check if client already exists by CIN for this tenant
    $existingClient = null;
    if ($parsed['cin'] !== '') {
        $stEx = $conn->prepare("SELECT id, nom, prenom, cin, permis, tel, email, adresse, date_naissance, date_validite, sexe FROM client WHERE tenant_id = :t AND UPPER(cin) = UPPER(:c) LIMIT 1");
        $stEx->execute([':t' => $tenantId, ':c' => $parsed['cin']]);
        $existingClient = $stEx->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    mob_out([
        'ok'              => true,
        'parsed'          => $parsed,
        'ocr_text'        => $ocrText,
        'existing_client' => $existingClient,
    ]);
}

// 11. Scan Moroccan CNIE -> Auto-Create/Update Client + Auto-Create Contract + E-Sign Link
if ($action === 'cin_auto_contract') {
    if (!gp_agent_can_contrat($conn, $auth)) {
        mob_out(['ok' => false, 'error' => 'Accès refusé : seuls Admin, Manager d\'agence et Agent de comptoir peuvent créer un contrat.'], 403);
    }

    $cin           = strtoupper(trim((string)($in['cin'] ?? '')));
    $nom           = strtoupper(trim((string)($in['nom'] ?? '')));
    $prenom        = trim((string)($in['prenom'] ?? ''));
    $dateNaissance = trim((string)($in['date_naissance'] ?? ''));
    $dateValidite  = trim((string)($in['date_validite'] ?? ''));
    $sexe          = trim((string)($in['sexe'] ?? 'Homme')) ?: 'Homme';
    $nationalite   = trim((string)($in['nationalite'] ?? 'Marocaine')) ?: 'Marocaine';
    $pays          = trim((string)($in['pays'] ?? 'Maroc')) ?: 'Maroc';
    $adresse       = trim((string)($in['adresse'] ?? ''));
    $tel           = trim((string)($in['tel'] ?? ''));
    $email         = trim((string)($in['email'] ?? ''));
    $permis        = trim((string)($in['permis'] ?? ''));
    $dateDelivree  = trim((string)($in['date_delivree'] ?? ''));

    $idVehicule    = (int)($in['id_vehicule'] ?? 0);
    $dateLivraison = trim((string)($in['date_livraison'] ?? date('Y-m-d')));
    $dateReception = trim((string)($in['date_reception'] ?? date('Y-m-d', strtotime('+3 days'))));
    $heureLiv      = trim((string)($in['heure_livraison'] ?? '10:00'));
    $heureRec      = trim((string)($in['heure_reception'] ?? '10:00'));
    $lieuLiv       = trim((string)($in['lieu_livraison'] ?? 'Agence'));
    $lieuRec       = trim((string)($in['lieu_reception'] ?? 'Agence'));
    $caution       = (float)($in['caution'] ?? 0);
    $modeReglm     = trim((string)($in['mode_reglm'] ?? 'Espèce'));

    if ($nom === '' || $prenom === '') {
        mob_out(['ok' => false, 'error' => 'Nom et prénom (issus de la CIN) sont requis.'], 400);
    }
    if ($idVehicule <= 0) {
        mob_out(['ok' => false, 'error' => 'Veuillez sélectionner un véhicule pour le contrat.'], 400);
    }
    if ($dateReception < $dateLivraison) {
        mob_out(['ok' => false, 'error' => 'La date de retour doit être postérieure à la date de livraison.'], 400);
    }

    // Verify vehicle belongs to tenant
    $stV = $conn->prepare("SELECT id, marque, modele, matricule, prix_jour, id_agence, km_compteur FROM vehicule WHERE id = :vid AND tenant_id = :t LIMIT 1");
    $stV->execute([':vid' => $idVehicule, ':t' => $tenantId]);
    $veh = $stV->fetch(PDO::FETCH_ASSOC);
    if (!$veh) {
        mob_out(['ok' => false, 'error' => 'Véhicule introuvable pour cette agence.'], 404);
    }

    $prixJour = isset($in['prix_jour']) && (float)$in['prix_jour'] > 0
        ? (float)$in['prix_jour']
        : (float)($veh['prix_jour'] ?? 0);

    // Resolve agency ID
    $idAgence = (int)($auth['agent']['id_agence'] ?? 0);
    if ($idAgence <= 0) $idAgence = (int)($veh['id_agence'] ?? 0);
    if ($idAgence <= 0) {
        $stAg = $conn->prepare("SELECT id FROM agence WHERE tenant_id = :t ORDER BY id ASC LIMIT 1");
        $stAg->execute([':t' => $tenantId]);
        $idAgence = (int)($stAg->fetchColumn() ?: 1);
    }

    // Step A: Find existing client by CIN or create a new one automatically
    $clientId = 0;
    $clientCreated = false;
    if ($cin !== '') {
        $stFind = $conn->prepare("SELECT id FROM client WHERE tenant_id = :t AND UPPER(cin) = UPPER(:c) LIMIT 1");
        $stFind->execute([':t' => $tenantId, ':c' => $cin]);
        $clientId = (int)($stFind->fetchColumn() ?: 0);
    }

    if ($clientId > 0) {
        if (!gp_can_access_client_record($conn, $clientId, $tenantId, $agentId, $auth['role'] ?? '')) {
            mob_out(['ok' => false, 'error' => 'Ce client (CIN ' . $cin . ') appartient déjà au portefeuille d\'un autre commercial.'], 403);
        }
        $conn->prepare("
            UPDATE client
            SET nom = :nom, prenom = :prenom,
                date_naissance = COALESCE(NULLIF(:dn,''), date_naissance),
                date_validite = COALESCE(NULLIF(:dv,''), date_validite),
                sexe = COALESCE(NULLIF(:sexe,''), sexe),
                nationalite = COALESCE(NULLIF(:nat,''), nationalite),
                pays = COALESCE(NULLIF(:pays,''), pays),
                adresse = COALESCE(NULLIF(:adr,''), adresse),
                tel = COALESCE(NULLIF(:tel,''), tel),
                email = COALESCE(NULLIF(:email,''), email),
                permis = COALESCE(NULLIF(:permis,''), permis),
                date_delivree = COALESCE(NULLIF(:dd,''), date_delivree)
            WHERE id = :id AND tenant_id = :t
        ")->execute([
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':dn'     => $dateNaissance,
            ':dv'     => $dateValidite,
            ':sexe'   => $sexe,
            ':nat'    => $nationalite,
            ':pays'   => $pays,
            ':adr'    => $adresse,
            ':tel'    => $tel,
            ':email'  => $email,
            ':permis' => $permis,
            ':dd'     => $dateDelivree,
            ':id'     => $clientId,
            ':t'      => $tenantId,
        ]);
    } else {
        $conn->prepare("
            INSERT INTO client (
                nom, prenom, cin, date_validite, permis, date_delivree,
                passport, passport_validite, adresse, adresse_etranger,
                sexe, type, date_naissance, nationalite, pays, email, tel, tenant_id, owner_agent_id, lead_source
            ) VALUES (
                :nom, :prenom, :cin, :dv, :permis, :dd,
                '', '', :adr, '',
                :sexe, 'Particulier', :dn, :nat, :pays, :email, :tel, :t, :owner, 'agency'
            )
        ")->execute([
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':cin'    => $cin,
            ':dv'     => $dateValidite,
            ':permis' => $permis,
            ':dd'     => $dateDelivree,
            ':adr'    => $adresse,
            ':sexe'   => $sexe,
            ':dn'     => $dateNaissance,
            ':nat'    => $nationalite,
            ':pays'   => $pays,
            ':email'  => $email,
            ':tel'    => $tel,
            ':t'      => $tenantId,
            ':owner'  => $agentId,
        ]);
        $clientId = (int)$conn->lastInsertId();
        $clientCreated = true;
    }

    // Save private CIN Recto / Verso scans if provided
    $cinRectoFile = null;
    $cinVersoFile = null;
    if (!empty($in['cin_recto_base64'])) {
        $r1 = gp_save_permis_base64((string)$in['cin_recto_base64'], $tenantId, $clientId, 'recto');
        if (!empty($r1['ok'])) $cinRectoFile = $r1['filename'];
    }
    if (!empty($in['cin_verso_base64'])) {
        $r2 = gp_save_permis_base64((string)$in['cin_verso_base64'], $tenantId, $clientId, 'verso');
        if (!empty($r2['ok'])) $cinVersoFile = $r2['filename'];
    }
    if ($cinRectoFile !== null || $cinVersoFile !== null) {
        $conn->prepare("UPDATE client SET cin_scan_recto = COALESCE(:r, cin_scan_recto), cin_scan_verso = COALESCE(:v, cin_scan_verso) WHERE id = :id")
            ->execute([':r' => $cinRectoFile, ':v' => $cinVersoFile, ':id' => $clientId]);
    }

    // Step B: Auto-generate unique contract number & create Contrat
    $nextSeq = (int)$conn->query("SELECT COALESCE(MAX(id), 0) + 1 FROM contrat")->fetchColumn();
    $numContrat = sprintf('CT%s%04d', date('dmY'), $nextSeq);

    $conn->prepare("
        INSERT INTO contrat (
            num_contrat, num_devis, lieu_livraison, date_livraison, heure_livraison,
            lieu_reception, date_reception, heure_reception, prix_jour, caution,
            frais_assurance, reservoir, km_depart, km_retour, id_conducteursupl,
            mode_reglm, condiction_reglm, date_echeance, prix_avance, note_compl,
            id_client, id_vehicule, id_agence, num_facture, dateinsert,
            documents_car, option_car, tenant_id
        ) VALUES (
            :num, '', :ll, :dl, :hl,
            :lr, :dr, :hr, :pj, :caution,
            0, '1/2', :km, '', 0,
            :mr, 'À la livraison', :dr2, 0, :note,
            :cid, :vid, :aid, '', :di,
            'Carte Grise, Assurance, Vignette', 'Climatisation', :t
        )
    ")->execute([
        ':num'     => $numContrat,
        ':ll'      => $lieuLiv,
        ':dl'      => $dateLivraison,
        ':hl'      => $heureLiv,
        ':lr'      => $lieuRec,
        ':dr'      => $dateReception,
        ':hr'      => $heureRec,
        ':pj'      => $prixJour,
        ':caution' => $caution,
        ':km'      => (string)($veh['km_compteur'] ?? '0'),
        ':mr'      => $modeReglm,
        ':dr2'     => $dateReception,
        ':note'    => 'Contrat créé automatiquement par scan CNIE Marocaine (' . ($cin ?: 'N/A') . ') via Mobile.',
        ':cid'     => $clientId,
        ':vid'     => $idVehicule,
        ':aid'     => $idAgence,
        ':di'      => date('Y-m-d'),
        ':t'       => $tenantId,
    ]);
    $contractId = (int)$conn->lastInsertId();

    // Step C: Auto-create client E-Signature link if available
    $signUrl = null;
    if (function_exists('gp_create_or_resend_signature_link')) {
        try {
            $sigRes = gp_create_or_resend_signature_link($conn, $tenantId, $contractId, $numContrat);
            if (!empty($sigRes['sign_token'])) {
                $signUrl = mob_base_url() . '/sign_contrat.php?token=' . urlencode((string)$sigRes['sign_token']);
            }
        } catch (Throwable $e) {
        }
    }

    $days = max(1, (int)round((strtotime($dateReception) - strtotime($dateLivraison)) / 86400));
    mob_out([
        'ok'             => true,
        'message'        => "Contrat $numContrat créé automatiquement pour $nom $prenom !",
        'contract_id'    => $contractId,
        'num_contrat'    => $numContrat,
        'client_id'      => $clientId,
        'client_created' => $clientCreated,
        'vehicle'        => trim(($veh['marque'] ?? '') . ' ' . ($veh['modele'] ?? '') . ' (' . ($veh['matricule'] ?? '') . ')'),
        'days'           => $days,
        'total_estimate' => round($days * $prixJour, 2),
        'sign_url'       => $signUrl,
        'pdf_url'        => mob_base_url() . '/pdf/examples/details_contrat.php?id_contrat=' . $contractId,
    ]);
}

// 12. AI Vehicle Damage Inspection (Same 3-tier AI engine & DB table as web)
if (in_array($action, ['ai_damage_list', 'ai_damage_detail', 'ai_damage_analyze', 'ai_damage_decision'], true)) {
    if (!function_exists('gp_ensure_ai_damage_table')) {
        mob_out(['ok' => false, 'error' => 'Module Inspection IA Dégâts indisponible.'], 500);
    }
    gp_ensure_ai_damage_table($conn);

    $aiImageUrl = function (?string $rel): ?string {
        $rel = trim((string)$rel);
        if ($rel === '') return null;
        return mob_base_url() . '/api/mobile.php?action=ai_damage_image&file=' . rawurlencode(basename($rel));
    };

    $aiAreas = [
        'front_bumper'    => 'Pare-chocs avant',
        'rear_bumper'     => 'Pare-chocs arrière',
        'left_side'       => 'Côté gauche',
        'right_side'      => 'Côté droit',
        'hood_windshield' => 'Capot & Pare-brise',
        'roof_trunk'      => 'Toit & Coffre',
    ];

    if ($action === 'ai_damage_list') {
        $geminiActive  = function_exists('gp_env') && trim((string)gp_env('GEMINI_API_KEY', '')) !== '';
        $fastApiActive = function_exists('gp_env') && trim((string)gp_env('AI_INSPECT_API_URL', '')) !== '';
        $engineLabel = $geminiActive
            ? 'IA Vision Active (Gemini Vision)'
            : ($fastApiActive ? 'IA Vision Active (FastAPI Mask R-CNN)' : 'Mode Local GD-IoU');

        $st = $conn->prepare("
            SELECT id, rental_order_id, vehicule_id, vehicle_model, area, before_image, after_image,
                   engine, confidence_threshold, new_count, uncertain_count, existing_count,
                   admin_decision, admin_notes, decided_at, created_at
            FROM ai_damage_inspections
            WHERE tenant_id = :t
            ORDER BY id DESC
            LIMIT 30
        ");
        $st->execute([':t' => $tenantId]);
        $items = $st->fetchAll(PDO::FETCH_ASSOC);
        foreach ($items as &$it) {
            $it['id'] = (int)$it['id'];
            $it['new_count'] = (int)$it['new_count'];
            $it['uncertain_count'] = (int)$it['uncertain_count'];
            $it['existing_count'] = (int)$it['existing_count'];
            $it['before_image_url'] = $aiImageUrl($it['before_image'] ?? null);
            $it['after_image_url'] = $aiImageUrl($it['after_image'] ?? null);
        }
        mob_out([
            'ok'            => true,
            'engine_active' => ($geminiActive || $fastApiActive),
            'engine_label'  => $engineLabel,
            'areas'         => $aiAreas,
            'items'         => $items,
        ]);
    }

    if ($action === 'ai_damage_detail') {
        $id = (int)($_GET['id'] ?? $in['id'] ?? 0);
        $st = $conn->prepare("SELECT * FROM ai_damage_inspections WHERE id = :id AND tenant_id = :t LIMIT 1");
        $st->execute([':id' => $id, ':t' => $tenantId]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            mob_out(['ok' => false, 'error' => 'Inspection introuvable.'], 404);
        }
        $cmp = json_decode((string)$row['comparison_json'], true) ?: ['new_damages' => [], 'uncertain' => [], 'existing' => []];
        $beforeDets = json_decode((string)$row['before_detections_json'], true) ?: [];
        mob_out([
            'ok'                => true,
            'inspection_id'     => (int)$row['id'],
            'rental_order_id'   => $row['rental_order_id'],
            'vehicle_model'     => $row['vehicle_model'],
            'area'              => $row['area'],
            'engine'            => $row['engine'],
            'before_image'      => $row['before_image'],
            'after_image'       => $row['after_image'],
            'before_image_url'  => $aiImageUrl($row['before_image'] ?? null),
            'after_image_url'   => $aiImageUrl($row['after_image'] ?? null),
            'before_detections' => $beforeDets,
            'verdict'           => $cmp['verdict'] ?? (count($cmp['new_damages'] ?? []) > 0 ? 'new_damage_detected' : 'no_new_damage'),
            'summary'           => $cmp['summary'] ?? '',
            'new_damages'       => $cmp['new_damages'] ?? [],
            'uncertain'         => $cmp['uncertain'] ?? [],
            'existing'          => $cmp['existing'] ?? [],
            'disclaimer'        => $cmp['disclaimer'] ?? "Résultats IA indicatifs uniquement. Décision finale par l'administrateur.",
            'admin_decision'    => $row['admin_decision'],
            'admin_notes'       => $row['admin_notes'] ?? '',
            'created_at'        => $row['created_at'],
        ]);
    }

    if ($action === 'ai_damage_decision') {
        $id = (int)($in['inspection_id'] ?? 0);
        $decision = trim((string)($in['admin_decision'] ?? 'pending'));
        $notes = trim((string)($in['admin_notes'] ?? ''));
        if ($id <= 0 || !in_array($decision, ['pending', 'confirmed', 'dismissed'], true)) {
            mob_out(['ok' => false, 'error' => 'Inspection ou décision invalide.'], 400);
        }
        $upd = $conn->prepare("
            UPDATE ai_damage_inspections
            SET admin_decision = :d, admin_notes = :n, decided_by = :by, decided_at = NOW()
            WHERE id = :id AND tenant_id = :t
        ");
        $upd->execute([
            ':d'  => $decision,
            ':n'  => substr($notes, 0, 1500),
            ':by' => $agentId,
            ':id' => $id,
            ':t'  => $tenantId,
        ]);
        mob_out(['ok' => true, 'message' => 'Décision administrateur enregistrée.']);
    }

    if ($action === 'ai_damage_analyze') {
        $orderId      = trim((string)($in['rental_order_id'] ?? ''));
        $vehiculeId   = !empty($in['vehicule_id']) ? (int)$in['vehicule_id'] : null;
        $vehicleModel = trim((string)($in['vehicle_model'] ?? ''));
        $area         = trim((string)($in['area'] ?? 'front_bumper'));
        $conf         = max(0.20, min(0.95, (float)($in['confidence_threshold'] ?? 0.50)));
        $beforeB64    = trim((string)($in['before_image_base64'] ?? ''));
        $afterB64     = trim((string)($in['after_image_base64'] ?? ''));

        if ($vehicleModel === '') {
            mob_out(['ok' => false, 'error' => 'Veuillez renseigner le modèle du véhicule.'], 400);
        }
        if ($beforeB64 === '' || $afterB64 === '') {
            mob_out(['ok' => false, 'error' => 'Veuillez fournir les deux photos (Avant et Après location).'], 400);
        }

        $uploadDir = dirname(__DIR__) . '/file_accident/ai_inspect';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
        }

        $allowedMime = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $saveB64 = function (string $b64, string $prefix) use ($uploadDir, $allowedMime, $tenantId): array {
            if (preg_match('#^data:image/[^;]+;base64,#i', $b64)) {
                $b64 = preg_replace('#^data:image/[^;]+;base64,#i', '', $b64);
            }
            $bin = base64_decode($b64, true);
            if ($bin === false || strlen($bin) < 64) {
                throw new RuntimeException('Photo invalide ou corrompue.');
            }
            if (strlen($bin) > 12 * 1024 * 1024) {
                throw new RuntimeException('Image trop volumineuse (max 12 Mo).');
            }
            $info = @getimagesizefromstring($bin);
            if (!$info || empty($allowedMime[$info['mime'] ?? ''])) {
                throw new RuntimeException('Format non supporté. Utilisez JPEG, PNG ou WEBP.');
            }
            $ext = $allowedMime[$info['mime']];
            $fname = sprintf('t%d_%s_%s_%s.%s', $tenantId, $prefix, date('YmdHis'), bin2hex(random_bytes(4)), $ext);
            $dest = $uploadDir . '/' . $fname;
            if (file_put_contents($dest, $bin) === false) {
                throw new RuntimeException('Impossible de sauvegarder la photo sur le serveur.');
            }
            return ['abs' => $dest, 'rel' => 'file_accident/ai_inspect/' . $fname];
        };

        try {
            $before = $saveB64($beforeB64, 'before');
            $after  = $saveB64($afterB64, 'after');
        } catch (RuntimeException $e) {
            mob_out(['ok' => false, 'error' => $e->getMessage()], 400);
        }

        // Same 3-tier AI pipeline as web: Gemini Vision -> FastAPI Mask R-CNN -> Built-in GD IoU
        $aiResult = gp_ai_try_gemini_vision($before['abs'], $after['abs'], $vehicleModel, $area);
        if ($aiResult === null) {
            $aiResult = gp_ai_try_fastapi_engine(
                $before['abs'],
                $after['abs'],
                $tenantId,
                $orderId !== '' ? $orderId : ('mobile_' . time()),
                $vehicleModel,
                $area,
                $conf
            );
        }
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
            $tenantId,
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

        mob_out([
            'ok'                => true,
            'inspection_id'     => $newId,
            'rental_order_id'   => $orderId,
            'vehicle_model'     => $vehicleModel,
            'area'              => $area,
            'engine'            => $aiResult['engine'],
            'before_image'      => $before['rel'],
            'after_image'       => $after['rel'],
            'before_image_url'  => $aiImageUrl($before['rel']),
            'after_image_url'   => $aiImageUrl($after['rel']),
            'before_detections' => $aiResult['before_detections'],
            'verdict'           => $cmp['verdict'] ?? ($newCount > 0 ? 'new_damage_detected' : ($uncCount > 0 ? 'needs_review' : 'no_new_damage')),
            'summary'           => $cmp['summary'] ?? '',
            'new_damages'       => $cmp['new_damages'] ?? [],
            'uncertain'         => $cmp['uncertain'] ?? [],
            'existing'          => $cmp['existing'] ?? [],
            'disclaimer'        => $cmp['disclaimer'] ?? "Résultats IA indicatifs uniquement. Décision finale par l'administrateur.",
            'admin_decision'    => 'pending',
            'admin_notes'       => '',
        ]);
    }
}

mob_out(['ok' => false, 'error' => 'Action mobile inconnue : ' . $action], 400);
