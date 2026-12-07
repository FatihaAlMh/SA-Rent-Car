<?php
/**
 * SA Rent Car — Permis de Conduire Scan, Import & Export API
 * Works with both Web PHP Session and Mobile Bearer Token.
 */
require_once dirname(__DIR__) . '/function/permis_helper.php';
require_once dirname(__DIR__) . '/function/commercial_helper.php';
gp_cors_headers();

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
gp_ensure_permis_schema($conn);
gp_ensure_commercial_schema($conn);

$auth = gp_resolve_api_auth($conn);
$action = trim((string)($_GET['action'] ?? $_POST['action'] ?? ''));

function gp_json_out(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (!$auth) {
    gp_json_out(['ok' => false, 'error' => 'Authentification requise.'], 401);
}

$tenantId = (int)$auth['tenant_id'];

// Helper to parse JSON body when Content-Type is application/json
$jsonBody = [];
$rawInput = file_get_contents('php://input');
if (is_string($rawInput) && $rawInput !== '' && stripos((string)($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json') !== false) {
    $decoded = json_decode($rawInput, true);
    if (is_array($decoded)) {
        $jsonBody = $decoded;
    }
}
$in = array_merge($_POST, $jsonBody);

if ($action === 'view_scan') {
    $clientId = (int)($_GET['client_id'] ?? 0);
    $side = (string)($_GET['side'] ?? 'recto');
    if ($clientId <= 0 || !in_array($side, ['recto', 'verso'], true)) {
        http_response_code(400);
        exit('Invalid request');
    }
    if (!gp_can_access_client_record($conn, $clientId, $tenantId, (int)$auth['agent_id'], $auth['role'] ?? '')) {
        http_response_code(403);
        exit('Forbidden');
    }
    $col = ($side === 'verso') ? 'permis_scan_verso' : 'permis_scan_recto';
    $st = $conn->prepare("SELECT $col FROM client WHERE id = :id AND tenant_id = :t LIMIT 1");
    $st->execute([':id' => $clientId, ':t' => $tenantId]);
    $file = trim((string)($st->fetchColumn() ?: ''));
    if ($file === '') {
        http_response_code(404);
        exit('Not found');
    }
    $path = gp_permis_dir() . '/' . basename($file);
    if (!is_file($path)) {
        http_response_code(404);
        exit('File missing');
    }
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mimeMap = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'pdf'  => 'application/pdf',
    ];
    header('Content-Type: ' . ($mimeMap[$ext] ?? 'application/octet-stream'));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, max-age=300');
    header('Content-Length: ' . filesize($path));
    readfile($path);
    exit;
}

if ($action === 'upload') {
    $clientId = (int)($in['client_id'] ?? $_GET['client_id'] ?? 0);
    if ($clientId <= 0) {
        gp_json_out(['ok' => false, 'error' => 'client_id requis.'], 400);
    }
    if (!gp_can_access_client_record($conn, $clientId, $tenantId, (int)$auth['agent_id'], $auth['role'] ?? '')) {
        gp_json_out(['ok' => false, 'error' => 'Accès refusé : ce client appartient à un autre commercial.'], 403);
    }

    $st = $conn->prepare("SELECT * FROM client WHERE id = :id AND tenant_id = :t LIMIT 1");
    $st->execute([':id' => $clientId, ':t' => $tenantId]);
    $client = $st->fetch(PDO::FETCH_ASSOC);
    if (!$client) {
        gp_json_out(['ok' => false, 'error' => 'Client introuvable pour cette agence.'], 404);
    }

    $updates = [];
    $params = [':id' => $clientId, ':t' => $tenantId];
    $savedRecto = null;
    $savedVerso = null;

    // Recto via $_FILES or base64
    if (!empty($_FILES['recto']['tmp_name'])) {
        $res = gp_save_permis_upload($_FILES['recto'], $tenantId, $clientId, 'recto');
        if (!$res['ok']) gp_json_out($res, 400);
        $savedRecto = $res['filename'];
    } elseif (!empty($in['recto_base64'])) {
        $res = gp_save_permis_base64((string)$in['recto_base64'], $tenantId, $clientId, 'recto');
        if (!$res['ok']) gp_json_out($res, 400);
        $savedRecto = $res['filename'];
    }

    // Verso via $_FILES or base64
    if (!empty($_FILES['verso']['tmp_name'])) {
        $res = gp_save_permis_upload($_FILES['verso'], $tenantId, $clientId, 'verso');
        if (!$res['ok']) gp_json_out($res, 400);
        $savedVerso = $res['filename'];
    } elseif (!empty($in['verso_base64'])) {
        $res = gp_save_permis_base64((string)$in['verso_base64'], $tenantId, $clientId, 'verso');
        if (!$res['ok']) gp_json_out($res, 400);
        $savedVerso = $res['filename'];
    }

    if ($savedRecto !== null) {
        // Delete old recto file if present
        if (!empty($client['permis_scan_recto'])) {
            @unlink(gp_permis_dir() . '/' . basename($client['permis_scan_recto']));
        }
        $updates[] = "permis_scan_recto = :recto";
        $params[':recto'] = $savedRecto;
    }
    if ($savedVerso !== null) {
        if (!empty($client['permis_scan_verso'])) {
            @unlink(gp_permis_dir() . '/' . basename($client['permis_scan_verso']));
        }
        $updates[] = "permis_scan_verso = :verso";
        $params[':verso'] = $savedVerso;
    }

    // Optional metadata updates from OCR / scan form
    $optionalFields = [
        'permis'         => 'permis',
        'date_delivree'  => 'date_delivree',
        'cin'            => 'cin',
        'nom'            => 'nom',
        'prenom'         => 'prenom',
        'date_naissance' => 'date_naissance',
        'nationalite'    => 'nationalite',
        'ocr_text'       => 'permis_ocr_text',
    ];
    foreach ($optionalFields as $inKey => $col) {
        if (isset($in[$inKey]) && trim((string)$in[$inKey]) !== '') {
            $updates[] = "$col = :$col";
            $params[":$col"] = trim((string)$in[$inKey]);
        }
    }

    if (empty($updates)) {
        gp_json_out(['ok' => false, 'error' => 'Aucune image ou donnée de permis fournie.'], 400);
    }

    $updates[] = "permis_scanned_at = NOW()";
    $sql = "UPDATE client SET " . implode(', ', $updates) . " WHERE id = :id AND tenant_id = :t";
    $conn->prepare($sql)->execute($params);

    $st2 = $conn->prepare("SELECT * FROM client WHERE id = :id AND tenant_id = :t LIMIT 1");
    $st2->execute([':id' => $clientId, ':t' => $tenantId]);
    $updated = $st2->fetch(PDO::FETCH_ASSOC);

    gp_json_out([
        'ok' => true,
        'message' => 'Permis enregistré avec succès.',
        'client_id' => $clientId,
        'permis' => $updated['permis'] ?? '',
        'date_delivree' => $updated['date_delivree'] ?? '',
        'permis_scan_recto' => $updated['permis_scan_recto'] ?? null,
        'permis_scan_verso' => $updated['permis_scan_verso'] ?? null,
        'recto_url' => gp_permis_view_url($clientId, 'recto', $updated['permis_scan_recto'] ?? null, true, gp_get_bearer_token()),
        'verso_url' => gp_permis_view_url($clientId, 'verso', $updated['permis_scan_verso'] ?? null, true, gp_get_bearer_token()),
        'permis_scanned_at' => $updated['permis_scanned_at'] ?? null,
    ]);
}

if ($action === 'delete_scan') {
    $clientId = (int)($in['client_id'] ?? 0);
    $side = (string)($in['side'] ?? 'recto');
    if ($clientId <= 0 || !in_array($side, ['recto', 'verso', 'both'], true)) {
        gp_json_out(['ok' => false, 'error' => 'Paramètres invalides.'], 400);
    }
    $st = $conn->prepare("SELECT permis_scan_recto, permis_scan_verso FROM client WHERE id = :id AND tenant_id = :t LIMIT 1");
    $st->execute([':id' => $clientId, ':t' => $tenantId]);
    $c = $st->fetch(PDO::FETCH_ASSOC);
    if (!$c) {
        gp_json_out(['ok' => false, 'error' => 'Client introuvable.'], 404);
    }
    if (($side === 'recto' || $side === 'both') && !empty($c['permis_scan_recto'])) {
        @unlink(gp_permis_dir() . '/' . basename($c['permis_scan_recto']));
        $conn->prepare("UPDATE client SET permis_scan_recto = NULL WHERE id = :id AND tenant_id = :t")->execute([':id' => $clientId, ':t' => $tenantId]);
    }
    if (($side === 'verso' || $side === 'both') && !empty($c['permis_scan_verso'])) {
        @unlink(gp_permis_dir() . '/' . basename($c['permis_scan_verso']));
        $conn->prepare("UPDATE client SET permis_scan_verso = NULL WHERE id = :id AND tenant_id = :t")->execute([':id' => $clientId, ':t' => $tenantId]);
    }
    gp_json_out(['ok' => true, 'message' => 'Scan supprimé.']);
}

if ($action === 'export_client') {
    $clientId = (int)($_GET['client_id'] ?? $in['client_id'] ?? 0);
    $format = strtolower(trim((string)($_GET['format'] ?? 'zip')));
    $st = $conn->prepare("SELECT * FROM client WHERE id = :id AND tenant_id = :t LIMIT 1");
    $st->execute([':id' => $clientId, ':t' => $tenantId]);
    $c = $st->fetch(PDO::FETCH_ASSOC);
    if (!$c) {
        gp_json_out(['ok' => false, 'error' => 'Client introuvable.'], 404);
    }

    $slug = preg_replace('/[^A-Za-z0-9_\-]/', '_', trim(($c['nom'] ?? 'client') . '_' . ($c['prenom'] ?? '') . '_' . $clientId));
    $payload = [
        'client_id'         => (int)$c['id'],
        'nom'               => $c['nom'] ?? '',
        'prenom'            => $c['prenom'] ?? '',
        'cin'               => $c['cin'] ?? '',
        'permis'            => $c['permis'] ?? '',
        'date_delivree'     => $c['date_delivree'] ?? '',
        'date_naissance'    => $c['date_naissance'] ?? '',
        'nationalite'       => $c['nationalite'] ?? '',
        'tel'               => $c['tel'] ?? '',
        'email'             => $c['email'] ?? '',
        'permis_scan_recto' => $c['permis_scan_recto'] ?? null,
        'permis_scan_verso' => $c['permis_scan_verso'] ?? null,
        'recto_url'         => gp_permis_public_url($c['permis_scan_recto'] ?? null, true),
        'verso_url'         => gp_permis_public_url($c['permis_scan_verso'] ?? null, true),
        'permis_ocr_text'   => $c['permis_ocr_text'] ?? null,
        'permis_scanned_at' => $c['permis_scanned_at'] ?? null,
        'exported_at'       => date('Y-m-d H:i:s'),
    ];

    if ($format === 'json') {
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="permis_' . $slug . '.json"');
        echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    if ($format === 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="permis_' . $slug . '.csv"');
        echo "\xEF\xBB\xBF";
        $out = fopen('php://output', 'w');
        fputcsv($out, array_keys($payload), ';');
        fputcsv($out, array_values($payload), ';');
        fclose($out);
        exit;
    }

    // Default: ZIP package containing JSON + CSV + Recto/Verso images
    if (!class_exists('ZipArchive')) {
        gp_json_out(['ok' => false, 'error' => 'Extension ZipArchive non disponible sur le serveur.'], 500);
    }
    $tmp = tempnam(sys_get_temp_dir(), 'permis_zip_');
    $zip = new ZipArchive();
    if ($zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        gp_json_out(['ok' => false, 'error' => 'Impossible de créer le ZIP.'], 500);
    }
    $zip->addFromString('permis_info.json', json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    $csvLines = [];
    $csvLines[] = implode(';', array_keys($payload));
    $csvLines[] = implode(';', array_map(fn($v) => '"' . str_replace('"', '""', (string)$v) . '"', array_values($payload)));
    $zip->addFromString('permis_info.csv', "\xEF\xBB\xBF" . implode("\r\n", $csvLines));

    if (!empty($c['permis_scan_recto'])) {
        $p = gp_permis_dir() . '/' . basename($c['permis_scan_recto']);
        if (is_file($p)) {
            $zip->addFile($p, 'scans/recto_' . basename($p));
        }
    }
    if (!empty($c['permis_scan_verso'])) {
        $p = gp_permis_dir() . '/' . basename($c['permis_scan_verso']);
        if (is_file($p)) {
            $zip->addFile($p, 'scans/verso_' . basename($p));
        }
    }
    $zip->close();

    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="dossier_permis_' . $slug . '.zip"');
    header('Content-Length: ' . filesize($tmp));
    readfile($tmp);
    @unlink($tmp);
    exit;
}

if ($action === 'export_all') {
    $format = strtolower(trim((string)($_GET['format'] ?? 'csv')));
    $st = $conn->prepare("
        SELECT id, nom, prenom, cin, permis, date_delivree, date_naissance, nationalite, pays, tel, email,
               permis_scan_recto, permis_scan_verso, permis_scanned_at
        FROM client
        WHERE tenant_id = :t
        ORDER BY id DESC
    ");
    $st->execute([':t' => $tenantId]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);

    if ($format === 'json') {
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="permis_clients_' . date('Ymd_His') . '.json"');
        foreach ($rows as &$r) {
            $r['recto_url'] = gp_permis_public_url($r['permis_scan_recto'] ?? null, true);
            $r['verso_url'] = gp_permis_public_url($r['permis_scan_verso'] ?? null, true);
        }
        echo json_encode(['ok' => true, 'count' => count($rows), 'clients' => $rows], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    if ($format === 'zip' && class_exists('ZipArchive')) {
        $tmp = tempnam(sys_get_temp_dir(), 'permis_all_');
        $zip = new ZipArchive();
        $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $headers = ['id', 'nom', 'prenom', 'cin', 'permis', 'date_delivree', 'date_naissance', 'nationalite', 'pays', 'tel', 'email', 'permis_scan_recto', 'permis_scan_verso', 'permis_scanned_at'];
        $csv = "\xEF\xBB\xBF" . implode(';', $headers) . "\r\n";
        foreach ($rows as $r) {
            $line = [];
            foreach ($headers as $h) {
                $line[] = '"' . str_replace('"', '""', (string)($r[$h] ?? '')) . '"';
            }
            $csv .= implode(';', $line) . "\r\n";
            if (!empty($r['permis_scan_recto'])) {
                $p = gp_permis_dir() . '/' . basename($r['permis_scan_recto']);
                if (is_file($p)) $zip->addFile($p, 'scans/' . basename($p));
            }
            if (!empty($r['permis_scan_verso'])) {
                $p = gp_permis_dir() . '/' . basename($r['permis_scan_verso']);
                if (is_file($p)) $zip->addFile($p, 'scans/' . basename($p));
            }
        }
        $zip->addFromString('permis_clients.csv', $csv);
        $zip->addFromString('permis_clients.json', json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $zip->close();

        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="export_permis_tous_' . date('Ymd_His') . '.zip"');
        header('Content-Length: ' . filesize($tmp));
        readfile($tmp);
        @unlink($tmp);
        exit;
    }

    // Default CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="permis_clients_' . date('Ymd_His') . '.csv"');
    echo "\xEF\xBB\xBF";
    $out = fopen('php://output', 'w');
    $headers = ['id', 'nom', 'prenom', 'cin', 'permis', 'date_delivree', 'date_naissance', 'nationalite', 'pays', 'tel', 'email', 'permis_scan_recto', 'permis_scan_verso', 'permis_scanned_at'];
    fputcsv($out, $headers, ';');
    foreach ($rows as $r) {
        $vals = [];
        foreach ($headers as $h) $vals[] = $r[$h] ?? '';
        fputcsv($out, $vals, ';');
    }
    fclose($out);
    exit;
}

if ($action === 'import_csv') {
    if (empty($_FILES['file']['tmp_name'])) {
        gp_json_out(['ok' => false, 'error' => 'Veuillez sélectionner un fichier CSV ou JSON.'], 400);
    }
    $name = strtolower((string)($_FILES['file']['name'] ?? ''));
    $raw = file_get_contents($_FILES['file']['tmp_name']);
    if ($raw === false || trim($raw) === '') {
        gp_json_out(['ok' => false, 'error' => 'Fichier vide.'], 400);
    }
    // Strip UTF-8 BOM
    $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);

    $records = [];
    if (str_ends_with($name, '.json') || str_starts_with(ltrim($raw), '{') || str_starts_with(ltrim($raw), '[')) {
        $decoded = json_decode($raw, true);
        if (isset($decoded['clients']) && is_array($decoded['clients'])) {
            $records = $decoded['clients'];
        } elseif (isset($decoded['nom']) || isset($decoded['permis'])) {
            $records = [$decoded];
        } elseif (is_array($decoded)) {
            $records = $decoded;
        }
    } else {
        $lines = preg_split('/\r\n|\r|\n/', trim($raw));
        if (count($lines) < 2) {
            gp_json_out(['ok' => false, 'error' => 'Le fichier CSV doit contenir une ligne d\'en-tête et au moins une ligne de données.'], 400);
        }
        $delim = (substr_count($lines[0], ';') >= substr_count($lines[0], ',')) ? ';' : ',';
        $headers = array_map(fn($h) => strtolower(trim((string)$h)), str_getcsv($lines[0], $delim));
        for ($i = 1; $i < count($lines); $i++) {
            if (trim($lines[$i]) === '') continue;
            $vals = str_getcsv($lines[$i], $delim);
            $rec = [];
            foreach ($headers as $idx => $h) {
                $rec[$h] = trim((string)($vals[$idx] ?? ''));
            }
            $records[] = $rec;
        }
    }

    $inserted = 0;
    $updated = 0;
    $skipped = 0;

    foreach ($records as $r) {
        if (!is_array($r)) { $skipped++; continue; }
        $nom = trim((string)($r['nom'] ?? ''));
        $prenom = trim((string)($r['prenom'] ?? ''));
        $permis = trim((string)($r['permis'] ?? $r['numpermis'] ?? ''));
        $cin = trim((string)($r['cin'] ?? ''));
        if ($nom === '' && $permis === '' && $cin === '') {
            $skipped++;
            continue;
        }

        // Check if client exists by permis or cin for this tenant
        $existingId = null;
        if ($permis !== '') {
            $q = $conn->prepare("SELECT id FROM client WHERE tenant_id = :t AND permis = :p LIMIT 1");
            $q->execute([':t' => $tenantId, ':p' => $permis]);
            $existingId = $q->fetchColumn() ?: null;
        }
        if (!$existingId && $cin !== '') {
            $q = $conn->prepare("SELECT id FROM client WHERE tenant_id = :t AND cin = :c LIMIT 1");
            $q->execute([':t' => $tenantId, ':c' => $cin]);
            $existingId = $q->fetchColumn() ?: null;
        }

        if ($existingId) {
            $u = $conn->prepare("
                UPDATE client
                SET nom = COALESCE(NULLIF(:nom,''), nom),
                    prenom = COALESCE(NULLIF(:prenom,''), prenom),
                    cin = COALESCE(NULLIF(:cin,''), cin),
                    permis = COALESCE(NULLIF(:permis,''), permis),
                    date_delivree = COALESCE(NULLIF(:dd,''), date_delivree),
                    date_naissance = COALESCE(NULLIF(:dn,''), date_naissance),
                    nationalite = COALESCE(NULLIF(:nat,''), nationalite),
                    tel = COALESCE(NULLIF(:tel,''), tel),
                    email = COALESCE(NULLIF(:email,''), email)
                WHERE id = :id AND tenant_id = :t
            ");
            $u->execute([
                ':nom'    => $nom,
                ':prenom' => $prenom,
                ':cin'    => $cin,
                ':permis' => $permis,
                ':dd'     => trim((string)($r['date_delivree'] ?? '')),
                ':dn'     => trim((string)($r['date_naissance'] ?? '')),
                ':nat'    => trim((string)($r['nationalite'] ?? '')),
                ':tel'    => trim((string)($r['tel'] ?? '')),
                ':email'  => trim((string)($r['email'] ?? '')),
                ':id'     => $existingId,
                ':t'      => $tenantId,
            ]);
            $updated++;
        } else {
            $ins = $conn->prepare("
                INSERT INTO client (
                    nom, prenom, cin, date_validite, permis, date_delivree,
                    passport, passport_validite, adresse, adresse_etranger,
                    sexe, type, date_naissance, nationalite, pays, email, tel, tenant_id
                ) VALUES (
                    :nom, :prenom, :cin, '', :permis, :dd,
                    '', '', :adr, '',
                    :sexe, 'Particulier', :dn, :nat, :pays, :email, :tel, :t
                )
            ");
            $ins->execute([
                ':nom'    => $nom !== '' ? $nom : 'Client',
                ':prenom' => $prenom,
                ':cin'    => $cin,
                ':permis' => $permis,
                ':dd'     => trim((string)($r['date_delivree'] ?? '')),
                ':adr'    => trim((string)($r['adresse'] ?? '')),
                ':sexe'   => trim((string)($r['sexe'] ?? 'Homme')) ?: 'Homme',
                ':dn'     => trim((string)($r['date_naissance'] ?? '')),
                ':nat'    => trim((string)($r['nationalite'] ?? 'Marocaine')) ?: 'Marocaine',
                ':pays'   => trim((string)($r['pays'] ?? 'Maroc')) ?: 'Maroc',
                ':email'  => trim((string)($r['email'] ?? '')),
                ':tel'    => trim((string)($r['tel'] ?? '')),
                ':t'      => $tenantId,
            ]);
            $inserted++;
        }
    }

    gp_json_out([
        'ok' => true,
        'message' => "Import terminé : $inserted ajouté(s), $updated mis à jour, $skipped ignoré(s).",
        'inserted' => $inserted,
        'updated' => $updated,
        'skipped' => $skipped,
    ]);
}

if ($action === 'ocr_extract') {
    $rectoB64 = trim((string)($in['recto_base64'] ?? ''));
    $versoB64 = trim((string)($in['verso_base64'] ?? ''));
    if ($rectoB64 === '' && $versoB64 === '') {
        gp_json_out(['ok' => false, 'error' => 'Aucune image fournie.'], 400);
    }

    $apiKey = trim((string)gp_env('GEMINI_API_KEY', ''));
    if ($apiKey === '' || !function_exists('curl_init')) {
        gp_json_out(['ok' => true, 'ai_used' => false, 'fields' => new stdClass()]);
    }

    $extractImgPart = function (string $dataUrl): ?array {
        if (preg_match('#^data:(image/(?:jpeg|png|webp));base64,(.+)$#is', $dataUrl, $m)) {
            $raw = base64_decode($m[2], true);
            if ($raw !== false && strlen($raw) > 100) {
                return ['inline_data' => ['mime_type' => strtolower($m[1]), 'data' => base64_encode($raw)]];
            }
        }
        return null;
    };

    $parts = [[
        'text' => "Tu es un système OCR expert des permis de conduire marocains (ROYAUME DU MAROC) et internationaux.\n"
            . "Structure officielle du Permis de Conduire Marocain :\n"
            . "- RECTO : en haut à droite 'Permis N° XX/XXXXXX' ; au centre-gauche de haut en bas : Prénom (ex: ASMAA), Nom (ex: EL QMACHE), Date de naissance DD/MM/YYYY (ex: 24/11/1988), Lieu de naissance / Ville (ex: CASABLANCA), Date de délivrance DD/MM/YYYY (ex: 21/06/2007) ; à droite : CIN (ex: X291532).\n"
            . "- VERSO : tableau des catégories (ex: B 21/06/2007), Fin de validité, et ligne MRZ en bas (ex: D1LMA47<054965210607ELQMACHE<3 contenant N° permis, date délivrance DDMMYY et NOM).\n"
            . "Extrais TOUTES les informations lisibles sur les images (Recto et/ou Verso) et réponds STRICTEMENT en JSON valide :\n"
            . "{\n"
            . "  \"nom\": \"NOM DE FAMILLE EN MAJUSCULES ou vide\",\n"
            . "  \"prenom\": \"Prénom ou vide\",\n"
            . "  \"numpermis\": \"N° du permis (ex: 47/054965) ou vide\",\n"
            . "  \"permisdelev\": \"Date de délivrance au format YYYY-MM-DD ou vide\",\n"
            . "  \"cin\": \"N° CIN (ex: X291532) ou vide\",\n"
            . "  \"dns\": \"Date de naissance au format YYYY-MM-DD ou vide\",\n"
            . "  \"ville_client\": \"Ville / Lieu de naissance (ex: CASABLANCA) ou vide\",\n"
            . "  \"adresse\": \"Adresse si visible ou vide\",\n"
            . "  \"sexe\": \"Homme\" | \"Femme\" | \"\",\n"
            . "  \"nationalite\": \"Marocaine\" | \"Etrangère\" | \"\",\n"
            . "  \"pays\": \"Maroc\" ou nom du pays ou vide,\n"
            . "  \"raw_text\": \"texte brut résumé\"\n"
            . "}\n"
            . "Convertis toutes les dates DD/MM/YYYY en YYYY-MM-DD. Laisse \"\" uniquement si vraiment illisible."
    ]];

    if ($p1 = $extractImgPart($rectoB64)) $parts[] = $p1;
    if ($p2 = $extractImgPart($versoB64)) $parts[] = $p2;
    if (count($parts) < 2) {
        gp_json_out(['ok' => false, 'error' => 'Format image invalide pour OCR.'], 400);
    }

    $model = trim((string)gp_env('GEMINI_MODEL', 'gemini-2.5-flash')) ?: 'gemini-2.5-flash';
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent';

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'x-goog-api-key: ' . $apiKey],
        CURLOPT_POSTFIELDS     => json_encode([
            'contents'         => [['parts' => $parts]],
            'generationConfig' => ['temperature' => 0.0, 'responseMimeType' => 'application/json'],
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 6,
        CURLOPT_TIMEOUT        => 25,
    ]);
    $resp = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($code < 200 || $code >= 300 || !is_string($resp)) {
        gp_json_out(['ok' => true, 'ai_used' => false, 'fields' => new stdClass()]);
    }
    $outer = json_decode($resp, true);
    $txt = (string)($outer['candidates'][0]['content']['parts'][0]['text'] ?? '');
    $clean = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($txt));
    $fields = json_decode((string)$clean, true);
    if (!is_array($fields)) {
        gp_json_out(['ok' => true, 'ai_used' => false, 'fields' => new stdClass()]);
    }

    gp_json_out(['ok' => true, 'ai_used' => true, 'fields' => $fields]);
}

gp_json_out(['ok' => false, 'error' => 'Action non reconnue.'], 400);
