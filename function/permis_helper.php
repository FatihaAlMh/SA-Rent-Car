<?php
/**
 * SA Rent Car — Driving License (Permis de Conduire) Scan/Import/Export
 * & Mobile API Token Helper
 */

if (!function_exists('gp_ensure_permis_schema')) {
    function gp_ensure_permis_schema(PDO $conn): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;

        $cols = [];
        try {
            $q = $conn->query("SHOW COLUMNS FROM client");
            foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $c) {
                $cols[$c['Field']] = true;
            }
        } catch (Throwable $e) {
            return;
        }

        $alters = [];
        if (empty($cols['permis_scan_recto'])) {
            $alters[] = "ADD COLUMN permis_scan_recto VARCHAR(255) NULL DEFAULT NULL";
        }
        if (empty($cols['permis_scan_verso'])) {
            $alters[] = "ADD COLUMN permis_scan_verso VARCHAR(255) NULL DEFAULT NULL";
        }
        if (empty($cols['permis_ocr_text'])) {
            $alters[] = "ADD COLUMN permis_ocr_text TEXT NULL DEFAULT NULL";
        }
        if (empty($cols['permis_scanned_at'])) {
            $alters[] = "ADD COLUMN permis_scanned_at DATETIME NULL DEFAULT NULL";
        }
        if (!empty($alters)) {
            try {
                $conn->exec("ALTER TABLE client " . implode(', ', $alters));
            } catch (Throwable $e) {
                // Ignore race condition if another request altered concurrently
            }
        }

        // Ensure mobile_tokens table exists
        try {
            $conn->exec("
                CREATE TABLE IF NOT EXISTS mobile_tokens (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    token VARCHAR(128) NOT NULL UNIQUE,
                    agent_id INT NOT NULL,
                    tenant_id INT NOT NULL DEFAULT 1,
                    device_name VARCHAR(120) NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    expires_at DATETIME NOT NULL,
                    last_used_at DATETIME NULL,
                    INDEX idx_mt_agent (agent_id),
                    INDEX idx_mt_tenant (tenant_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        } catch (Throwable $e) {
            // Ignore
        }

        $dir = dirname(__DIR__) . '/image/permis';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }
}

if (!function_exists('gp_permis_dir')) {
    function gp_permis_dir(): string
    {
        $dir = dirname(__DIR__) . '/image/permis';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir;
    }
}

if (!function_exists('gp_permis_view_url')) {
    /**
     * Build an authenticated view URL served via api/permis.php?action=view_scan
     * so client driving license scans are never exposed publicly.
     */
    function gp_permis_view_url(int $clientId, string $side, ?string $filename, bool $absolute = false, ?string $token = null): ?string
    {
        $filename = trim((string)$filename);
        if ($filename === '' || $clientId <= 0) {
            return null;
        }
        $side = ($side === 'verso') ? 'verso' : 'recto';
        $qs = 'action=view_scan&client_id=' . $clientId . '&side=' . $side;
        if ($token !== null && $token !== '') {
            $qs .= '&token=' . rawurlencode($token);
        }
        $rel = 'api/permis.php?' . $qs;
        if (!$absolute) {
            return $rel;
        }
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8085';
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        $base = preg_replace('#/api$#', '', rtrim(str_replace('\\', '/', $scriptDir), '/'));
        return $scheme . '://' . $host . $base . '/' . $rel;
    }
}

if (!function_exists('gp_permis_public_url')) {
    function gp_permis_public_url(?string $filename, bool $absolute = false): ?string
    {
        $filename = trim((string)$filename);
        if ($filename === '') {
            return null;
        }
        $safe = basename($filename);
        $rel = 'image/permis/' . $safe;
        if (!$absolute) {
            return $rel;
        }
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8085';
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        $base = preg_replace('#/api$#', '', rtrim(str_replace('\\', '/', $scriptDir), '/'));
        return $scheme . '://' . $host . $base . '/' . $rel;
    }
}

if (!function_exists('gp_save_permis_base64')) {
    /**
     * Save a base64 image/PDF string (with or without data: URI prefix).
     * Returns ['ok' => true, 'filename' => ...] or ['ok' => false, 'error' => ...].
     */
    function gp_save_permis_base64(string $data, int $tenantId, int $clientId, string $side = 'recto'): array
    {
        $side = ($side === 'verso') ? 'verso' : 'recto';
        $ext = 'jpg';
        if (preg_match('#^data:([^;]+);base64,(.*)$#s', trim($data), $m)) {
            $mime = strtolower(trim($m[1]));
            $rawB64 = $m[2];
            $map = [
                'image/jpeg' => 'jpg',
                'image/jpg'  => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
                'application/pdf' => 'pdf',
            ];
            if (!isset($map[$mime])) {
                return ['ok' => false, 'error' => 'Format non supporté (' . $mime . '). Utilisez JPG, PNG, WEBP ou PDF.'];
            }
            $ext = $map[$mime];
        } else {
            $rawB64 = trim($data);
        }

        $bytes = base64_decode($rawB64, true);
        if ($bytes === false || strlen($bytes) < 64) {
            return ['ok' => false, 'error' => 'Données image invalides ou vides.'];
        }
        if (strlen($bytes) > 8 * 1024 * 1024) {
            return ['ok' => false, 'error' => 'Fichier trop volumineux (max 8 Mo).'];
        }

        // Verify magic bytes
        $head = substr($bytes, 0, 12);
        if (strncmp($head, "\xFF\xD8\xFF", 3) === 0) {
            $ext = 'jpg';
        } elseif (strncmp($head, "\x89PNG\r\n\x1A\n", 8) === 0) {
            $ext = 'png';
        } elseif (strncmp($head, "RIFF", 4) === 0 && substr($head, 8, 4) === 'WEBP') {
            $ext = 'webp';
        } elseif (strncmp($head, "%PDF", 4) === 0) {
            $ext = 'pdf';
        } else {
            return ['ok' => false, 'error' => 'Signature de fichier non reconnue (JPG, PNG, WEBP ou PDF requis).'];
        }

        $filename = sprintf('permis_t%d_c%d_%s_%s.%s', $tenantId, $clientId, $side, date('Ymd_His') . '_' . bin2hex(random_bytes(3)), $ext);
        $dest = gp_permis_dir() . '/' . $filename;
        if (@file_put_contents($dest, $bytes) === false) {
            return ['ok' => false, 'error' => 'Impossible d\'écrire le fichier sur le serveur.'];
        }
        return ['ok' => true, 'filename' => $filename];
    }
}

if (!function_exists('gp_save_permis_upload')) {
    /**
     * Save a $_FILES entry for permis scan.
     */
    function gp_save_permis_upload(array $file, int $tenantId, int $clientId, string $side = 'recto'): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Erreur de téléversement (code ' . (int)($file['error'] ?? -1) . ').'];
        }
        if (($file['size'] ?? 0) > 8 * 1024 * 1024) {
            return ['ok' => false, 'error' => 'Fichier trop volumineux (max 8 Mo).'];
        }
        $bytes = @file_get_contents($file['tmp_name']);
        if ($bytes === false || strlen($bytes) < 64) {
            return ['ok' => false, 'error' => 'Fichier vide ou illisible.'];
        }
        return gp_save_permis_base64(base64_encode($bytes), $tenantId, $clientId, $side);
    }
}

if (!function_exists('gp_get_bearer_token')) {
    function gp_get_bearer_token(): ?string
    {
        $auth = $_SERVER['HTTP_AUTHORIZATION']
            ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
            ?? '';
        if ($auth === '' && function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            foreach ($headers as $k => $v) {
                if (strtolower($k) === 'authorization') {
                    $auth = $v;
                    break;
                }
            }
        }
        if (preg_match('/Bearer\s+([A-Za-z0-9._\-]+)/i', $auth, $m)) {
            return trim($m[1]);
        }
        if (!empty($_GET['token']) && is_string($_GET['token'])) {
            return trim($_GET['token']);
        }
        return null;
    }
}

if (!function_exists('gp_resolve_api_auth')) {
    /**
     * Authenticate via web session OR mobile Bearer token.
     * Returns ['agent_id' => int, 'tenant_id' => int, 'role' => string, 'agent' => array] or null.
     */
    function gp_resolve_api_auth(PDO $conn): ?array
    {
        gp_ensure_permis_schema($conn);

        // 1. Bearer token
        $token = gp_get_bearer_token();
        if ($token !== null && $token !== '') {
            $st = $conn->prepare("
                SELECT mt.agent_id, mt.tenant_id, a.nom, a.prenom, a.email, a.role, a.id_agence
                FROM mobile_tokens mt
                INNER JOIN agent a ON a.id = mt.agent_id
                WHERE mt.token = :t AND mt.expires_at > NOW()
                LIMIT 1
            ");
            $st->execute([':t' => $token]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $conn->prepare("UPDATE mobile_tokens SET last_used_at = NOW() WHERE token = :t")->execute([':t' => $token]);
                return [
                    'agent_id'  => (int)$row['agent_id'],
                    'tenant_id' => (int)$row['tenant_id'],
                    'role'      => (string)($row['role'] ?? ''),
                    'agent'     => $row,
                    'source'    => 'mobile',
                ];
            }
        }

        // 2. Web PHP session
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        if (!empty($_SESSION['id_Gbutkm'])) {
            $agentId = (int)$_SESSION['id_Gbutkm'];
            $tenantId = (int)($_SESSION['tenant_id'] ?? 1);
            $st = $conn->prepare("SELECT id, nom, prenom, email, role, id_agence, COALESCE(tenant_id, 1) AS tenant_id FROM agent WHERE id = :id LIMIT 1");
            $st->execute([':id' => $agentId]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                return [
                    'agent_id'  => (int)$row['id'],
                    'tenant_id' => $tenantId > 0 ? $tenantId : (int)$row['tenant_id'],
                    'role'      => (string)($row['role'] ?? ''),
                    'agent'     => $row,
                    'source'    => 'web',
                ];
            }
        }

        return null;
    }
}

if (!function_exists('gp_cors_headers')) {
    function gp_cors_headers(): void
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Allow-Private-Network: true');
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
            http_response_code(204);
            exit;
        }
    }
}
