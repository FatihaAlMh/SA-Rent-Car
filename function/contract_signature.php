<?php
/**
 * Remote Client Contract E-Signature Engine (contract_signatures)
 * Allows agency staff to generate/resend a secure signing link to a client,
 * and embeds the client's handwritten PNG signature into details_contrats.php & contract PDFs.
 */

if (!function_exists('gp_ensure_contract_signatures_table')) {
    function gp_ensure_contract_signatures_table(PDO $conn): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $conn->exec("
            CREATE TABLE IF NOT EXISTS contract_signatures (
                id INT AUTO_INCREMENT PRIMARY KEY,
                tenant_id INT NOT NULL,
                contrat_id INT NOT NULL,
                num_contrat VARCHAR(120) NOT NULL,
                sign_token VARCHAR(64) NOT NULL,
                status ENUM('pending','signed','expired') NOT NULL DEFAULT 'pending',
                signer_name VARCHAR(160) NULL,
                signer_ip VARCHAR(64) NULL,
                signer_user_agent VARCHAR(255) NULL,
                signature_file VARCHAR(255) NULL,
                sent_count INT NOT NULL DEFAULT 1,
                last_sent_at DATETIME NULL,
                signed_at DATETIME NULL,
                expires_at DATETIME NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uq_sig_token (sign_token),
                UNIQUE KEY uq_sig_tenant_contrat (tenant_id, num_contrat),
                KEY idx_sig_tenant_status (tenant_id, status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        // Ensure OTP & Legal Proof / Audit columns exist (idempotent migration)
        $extraCols = [
            'otp_phone'         => "ALTER TABLE contract_signatures ADD COLUMN otp_phone VARCHAR(40) NULL AFTER expires_at",
            'otp_code_hash'     => "ALTER TABLE contract_signatures ADD COLUMN otp_code_hash VARCHAR(255) NULL AFTER otp_phone",
            'otp_expires_at'    => "ALTER TABLE contract_signatures ADD COLUMN otp_expires_at DATETIME NULL AFTER otp_code_hash",
            'otp_attempts'      => "ALTER TABLE contract_signatures ADD COLUMN otp_attempts INT NOT NULL DEFAULT 0 AFTER otp_expires_at",
            'otp_last_sent_at'  => "ALTER TABLE contract_signatures ADD COLUMN otp_last_sent_at DATETIME NULL AFTER otp_attempts",
            'otp_verified_at'   => "ALTER TABLE contract_signatures ADD COLUMN otp_verified_at DATETIME NULL AFTER otp_last_sent_at",
            'opened_at'         => "ALTER TABLE contract_signatures ADD COLUMN opened_at DATETIME NULL AFTER otp_verified_at",
            'last_opened_at'    => "ALTER TABLE contract_signatures ADD COLUMN last_opened_at DATETIME NULL AFTER opened_at",
            'open_count'        => "ALTER TABLE contract_signatures ADD COLUMN open_count INT NOT NULL DEFAULT 0 AFTER last_opened_at",
            'opened_ip'         => "ALTER TABLE contract_signatures ADD COLUMN opened_ip VARCHAR(64) NULL AFTER open_count",
            'opened_location'   => "ALTER TABLE contract_signatures ADD COLUMN opened_location VARCHAR(255) NULL AFTER opened_ip",
            'opened_device'     => "ALTER TABLE contract_signatures ADD COLUMN opened_device VARCHAR(160) NULL AFTER opened_location",
            'opened_user_agent' => "ALTER TABLE contract_signatures ADD COLUMN opened_user_agent VARCHAR(255) NULL AFTER opened_device",
            'signer_device'     => "ALTER TABLE contract_signatures ADD COLUMN signer_device VARCHAR(160) NULL AFTER opened_user_agent",
            'signer_os'         => "ALTER TABLE contract_signatures ADD COLUMN signer_os VARCHAR(80) NULL AFTER signer_device",
            'signer_browser'    => "ALTER TABLE contract_signatures ADD COLUMN signer_browser VARCHAR(80) NULL AFTER signer_os",
            'signer_screen'     => "ALTER TABLE contract_signatures ADD COLUMN signer_screen VARCHAR(40) NULL AFTER signer_browser",
            'signer_timezone'   => "ALTER TABLE contract_signatures ADD COLUMN signer_timezone VARCHAR(80) NULL AFTER signer_screen",
            'signer_language'   => "ALTER TABLE contract_signatures ADD COLUMN signer_language VARCHAR(40) NULL AFTER signer_timezone",
            'signer_location'   => "ALTER TABLE contract_signatures ADD COLUMN signer_location VARCHAR(255) NULL AFTER signer_language",
            'signer_lat'        => "ALTER TABLE contract_signatures ADD COLUMN signer_lat DECIMAL(10,7) NULL AFTER signer_location",
            'signer_lng'        => "ALTER TABLE contract_signatures ADD COLUMN signer_lng DECIMAL(10,7) NULL AFTER signer_lat",
            'signer_geo_accuracy' => "ALTER TABLE contract_signatures ADD COLUMN signer_geo_accuracy INT NULL AFTER signer_lng",
            'proof_hash'        => "ALTER TABLE contract_signatures ADD COLUMN proof_hash VARCHAR(64) NULL AFTER signer_geo_accuracy",
        ];
        try {
            $existingCols = $conn->query("SHOW COLUMNS FROM contract_signatures")->fetchAll(PDO::FETCH_COLUMN);
            foreach ($extraCols as $col => $ddl) {
                if (!in_array($col, $existingCols, true)) {
                    $conn->exec($ddl);
                }
            }
        } catch (Throwable $e) {
        }

        // Chronological Legal Proof / Audit Trail table
        $conn->exec("
            CREATE TABLE IF NOT EXISTS contract_signature_events (
                id INT AUTO_INCREMENT PRIMARY KEY,
                signature_id INT NOT NULL,
                tenant_id INT NOT NULL,
                num_contrat VARCHAR(120) NOT NULL,
                event_type ENUM('link_sent','link_opened','otp_requested','otp_verified','geo_captured','signed') NOT NULL,
                ip_address VARCHAR(64) NULL,
                location_label VARCHAR(255) NULL,
                lat DECIMAL(10,7) NULL,
                lng DECIMAL(10,7) NULL,
                geo_accuracy INT NULL,
                device_label VARCHAR(160) NULL,
                os_name VARCHAR(80) NULL,
                browser_name VARCHAR(80) NULL,
                screen_info VARCHAR(40) NULL,
                timezone VARCHAR(80) NULL,
                language VARCHAR(40) NULL,
                user_agent VARCHAR(255) NULL,
                referer VARCHAR(255) NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                KEY idx_sig_ev_sig (signature_id, created_at),
                KEY idx_sig_ev_tenant (tenant_id, num_contrat)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $done = true;
    }
}

if (!function_exists('gp_get_contract_signature')) {
    function gp_get_contract_signature(PDO $conn, int $tenantId, string $numContrat): ?array
    {
        gp_ensure_contract_signatures_table($conn);
        $st = $conn->prepare("SELECT * FROM contract_signatures WHERE tenant_id = ? AND num_contrat = ? LIMIT 1");
        $st->execute([$tenantId, $numContrat]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}

if (!function_exists('gp_create_or_resend_signature_link')) {
    function gp_create_or_resend_signature_link(PDO $conn, int $tenantId, int $contratId, string $numContrat, bool $resetIfSigned = false): array
    {
        gp_ensure_contract_signatures_table($conn);
        $existing = gp_get_contract_signature($conn, $tenantId, $numContrat);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+7 days'));
        $now = date('Y-m-d H:i:s');

        if ($existing) {
            $token = ($resetIfSigned || $existing['status'] === 'expired')
                ? bin2hex(random_bytes(24))
                : (string)$existing['sign_token'];
            $newStatus = $resetIfSigned ? 'pending' : ($existing['status'] === 'signed' ? 'signed' : 'pending');
            $sigFile = $resetIfSigned ? null : $existing['signature_file'];
            $signedAt = $resetIfSigned ? null : $existing['signed_at'];
            $sentCount = (int)$existing['sent_count'] + 1;

            $upd = $conn->prepare("
                UPDATE contract_signatures
                SET sign_token = ?, status = ?, signature_file = ?, signed_at = ?,
                    sent_count = ?, last_sent_at = ?, expires_at = ?
                WHERE id = ? AND tenant_id = ?
            ");
            $upd->execute([$token, $newStatus, $sigFile, $signedAt, $sentCount, $now, $expiresAt, (int)$existing['id'], $tenantId]);
        } else {
            $token = bin2hex(random_bytes(24));
            $ins = $conn->prepare("
                INSERT INTO contract_signatures
                    (tenant_id, contrat_id, num_contrat, sign_token, status, sent_count, last_sent_at, expires_at)
                VALUES (?, ?, ?, ?, 'pending', 1, ?, ?)
            ");
            $ins->execute([$tenantId, $contratId, $numContrat, $token, $now, $expiresAt]);
        }

        return gp_get_contract_signature($conn, $tenantId, $numContrat) ?: [];
    }
}

if (!function_exists('gp_find_signature_by_token')) {
    function gp_find_signature_by_token(PDO $conn, string $token): ?array
    {
        gp_ensure_contract_signatures_table($conn);
        $st = $conn->prepare("SELECT * FROM contract_signatures WHERE sign_token = ? LIMIT 1");
        $st->execute([$token]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}

if (!function_exists('gp_mask_phone')) {
    function gp_mask_phone(string $phone): string
    {
        $clean = preg_replace('/\s+/', '', trim($phone));
        $len = strlen($clean);
        if ($len === 0) {
            return 'numéro enregistré';
        }
        if ($len <= 4) {
            return str_repeat('*', max(1, $len - 2)) . substr($clean, -2);
        }
        $prefix = substr($clean, 0, min(4, $len - 2));
        $suffix = substr($clean, -2);
        return $prefix . str_repeat('*', max(2, $len - strlen($prefix) - 2)) . $suffix;
    }
}

if (!function_exists('gp_is_signature_otp_verified')) {
    function gp_is_signature_otp_verified(array $sigRow): bool
    {
        $tok = (string)($sigRow['sign_token'] ?? '');
        if ($tok === '') {
            return false;
        }
        return !empty($_SESSION['gp_sig_otp_verified'][$tok]);
    }
}

if (!function_exists('gp_normalize_whatsapp_phone')) {
    function gp_normalize_whatsapp_phone(string $phone): string
    {
        $clean = preg_replace('/[^0-9+]/', '', trim($phone));
        if (preg_match('/^0[5-7][0-9]{8}$/', $clean)) {
            $clean = '+212' . substr($clean, 1);
        } elseif (preg_match('/^00([0-9]+)$/', $clean, $m)) {
            $clean = '+' . $m[1];
        }
        return $clean;
    }
}

if (!function_exists('gp_has_auto_whatsapp_gateway')) {
    function gp_has_auto_whatsapp_gateway(): bool
    {
        $env = function (string $k): string {
            if (function_exists('gp_env')) {
                return trim((string)gp_env($k, ''));
            }
            $v = getenv($k);
            return $v !== false ? trim((string)$v) : '';
        };
        if ($env('WHATSAPP_TOKEN') !== '' && $env('WHATSAPP_PHONE_NUMBER_ID') !== '') {
            return true;
        }
        if ($env('TWILIO_ACCOUNT_SID') !== '' && $env('TWILIO_AUTH_TOKEN') !== '' && $env('TWILIO_WHATSAPP_FROM') !== '') {
            return true;
        }
        if ($env('WHATSAPP_WEBHOOK_URL') !== '') {
            return true;
        }
        return false;
    }
}

if (!function_exists('gp_prepare_agency_whatsapp_otp')) {
    /**
     * Generates a fresh 6-digit OTP when the agency creates/sends a signing link via WhatsApp
     * (valid 24h so the client can open the link anytime after receiving the agency's WhatsApp message).
     */
    function gp_prepare_agency_whatsapp_otp(PDO $conn, array $sigRow, string $clientPhone): ?string
    {
        gp_ensure_contract_signatures_table($conn);
        $phone = trim($clientPhone);
        if ($phone === '') {
            return null;
        }
        $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpHash = password_hash($otp, PASSWORD_DEFAULT);
        $expiresAt = date('Y-m-d H:i:s', time() + 86400); // 24 hours
        $now = date('Y-m-d H:i:s');

        $upd = $conn->prepare("
            UPDATE contract_signatures
            SET otp_phone = ?, otp_code_hash = ?, otp_expires_at = ?, otp_attempts = 0, otp_last_sent_at = ?
            WHERE id = ?
        ");
        $upd->execute([$phone, $otpHash, $expiresAt, $now, (int)$sigRow['id']]);
        return $otp;
    }
}

if (!function_exists('gp_send_signature_otp')) {
    function gp_send_signature_otp(PDO $conn, array $sigRow, string $clientPhone, string $companyName = 'SA Rent Car'): array
    {
        gp_ensure_contract_signatures_table($conn);

        $phone = trim($clientPhone);
        if ($phone === '') {
            return [
                'ok'      => false,
                'message' => 'Aucun numéro WhatsApp n\'est enregistré pour ce client. Veuillez contacter l\'agence.',
            ];
        }

        // 30-second resend cooldown
        if (!empty($sigRow['otp_last_sent_at'])) {
            $elapsed = time() - strtotime((string)$sigRow['otp_last_sent_at']);
            if ($elapsed < 30 && !empty($sigRow['otp_code_hash'])) {
                $wait = 30 - $elapsed;
                return [
                    'ok'      => false,
                    'wait'    => $wait,
                    'message' => "Veuillez patienter {$wait} seconde(s) avant de demander un nouveau code OTP WhatsApp.",
                ];
            }
        }

        $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpHash = password_hash($otp, PASSWORD_DEFAULT);
        $expiresAt = date('Y-m-d H:i:s', time() + 600); // 10 minutes
        $now = date('Y-m-d H:i:s');

        $upd = $conn->prepare("
            UPDATE contract_signatures
            SET otp_phone = ?, otp_code_hash = ?, otp_expires_at = ?, otp_attempts = 0, otp_last_sent_at = ?
            WHERE id = ?
        ");
        $upd->execute([$phone, $otpHash, $expiresAt, $now, (int)$sigRow['id']]);

        $numContrat = (string)($sigRow['num_contrat'] ?? '');
        $waBody = "{$companyName} : Votre code de vérification OTP WhatsApp pour ouvrir et signer le contrat {$numContrat} est : *{$otp}* (valide 10 min).";

        $waPhoneE164 = gp_normalize_whatsapp_phone($phone);
        $waDigits = preg_replace('/[^0-9]/', '', $waPhoneE164);

        $delivery = 'manual_whatsapp';
        $env = function (string $k, string $def = ''): string {
            if (function_exists('gp_env')) {
                return trim((string)gp_env($k, $def));
            }
            $v = getenv($k);
            return $v !== false ? trim((string)$v) : $def;
        };

        // 1. Official Meta WhatsApp Cloud API (if configured in .env)
        $waToken   = $env('WHATSAPP_TOKEN');
        $waPhoneId = $env('WHATSAPP_PHONE_NUMBER_ID');
        $waTpl     = $env('WHATSAPP_OTP_TEMPLATE'); // optional approved template name
        $waLang    = $env('WHATSAPP_OTP_LANG', 'fr');
        if ($waToken !== '' && $waPhoneId !== '' && function_exists('curl_init')) {
            $payload = $waTpl !== ''
                ? [
                    'messaging_product' => 'whatsapp',
                    'to'                => $waDigits,
                    'type'              => 'template',
                    'template'          => [
                        'name'       => $waTpl,
                        'language'   => ['code' => $waLang],
                        'components' => [
                            [
                                'type'       => 'body',
                                'parameters' => [['type' => 'text', 'text' => $otp]],
                            ],
                        ],
                    ],
                ]
                : [
                    'messaging_product' => 'whatsapp',
                    'to'                => $waDigits,
                    'type'              => 'text',
                    'text'              => ['preview_url' => false, 'body' => $waBody],
                ];

            $ch = curl_init("https://graph.facebook.com/v20.0/" . rawurlencode($waPhoneId) . "/messages");
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 12,
                CURLOPT_HTTPHEADER     => [
                    'Authorization: Bearer ' . $waToken,
                    'Content-Type: application/json',
                ],
                CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
            ]);
            $resp = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($resp !== false && $code >= 200 && $code < 300) {
                $delivery = 'meta_whatsapp';
            }
        }

        // 2. Twilio WhatsApp API (if configured in .env)
        $twSid    = $env('TWILIO_ACCOUNT_SID');
        $twToken  = $env('TWILIO_AUTH_TOKEN');
        $twWaFrom = $env('TWILIO_WHATSAPP_FROM'); // e.g. whatsapp:+14155238886
        if ($delivery === 'manual_whatsapp' && $twSid !== '' && $twToken !== '' && $twWaFrom !== '' && function_exists('curl_init')) {
            $fromVal = stripos($twWaFrom, 'whatsapp:') === 0 ? $twWaFrom : ('whatsapp:' . $twWaFrom);
            $ch = curl_init("https://api.twilio.com/2010-04-01/Accounts/" . rawurlencode($twSid) . "/Messages.json");
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 12,
                CURLOPT_USERPWD        => "{$twSid}:{$twToken}",
                CURLOPT_POSTFIELDS     => http_build_query([
                    'From' => $fromVal,
                    'To'   => 'whatsapp:' . $waPhoneE164,
                    'Body' => $waBody,
                ]),
            ]);
            $resp = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($resp !== false && $code >= 200 && $code < 300) {
                $delivery = 'twilio_whatsapp';
            }
        }

        // 3. Custom WhatsApp Webhook (UltraMsg / Green-API / Evolution API / Baileys)
        $webhookUrl   = $env('WHATSAPP_WEBHOOK_URL');
        $webhookToken = $env('WHATSAPP_WEBHOOK_TOKEN');
        if ($delivery === 'manual_whatsapp' && $webhookUrl !== '' && function_exists('curl_init')) {
            $headers = ['Content-Type: application/json'];
            if ($webhookToken !== '') {
                $headers[] = 'Authorization: Bearer ' . $webhookToken;
            }
            $ch = curl_init($webhookUrl);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 12,
                CURLOPT_HTTPHEADER     => $headers,
                CURLOPT_POSTFIELDS     => json_encode([
                    'to'          => $waPhoneE164,
                    'phone'       => $waDigits,
                    'otp'         => $otp,
                    'num_contrat' => $numContrat,
                    'message'     => $waBody,
                ], JSON_UNESCAPED_UNICODE),
            ]);
            $resp = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($resp !== false && $code >= 200 && $code < 300) {
                $delivery = 'webhook_whatsapp';
            }
        }

        // 4. Audit log in storage/logs/otp_whatsapp.log
        $logDir = dirname(__DIR__) . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }
        @file_put_contents(
            $logDir . '/otp_whatsapp.log',
            sprintf("[%s] delivery=%s to=%s contrat=%s otp=%s\n", $now, $delivery, $waPhoneE164, $numContrat, $otp),
            FILE_APPEND
        );

        $host = strtolower((string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
        $isLocal = (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false || preg_match('/^192\.168\./', $host));

        $result = [
            'ok'           => true,
            'delivery'     => $delivery,
            'masked_phone' => gp_mask_phone($phone),
            'expires_in'   => 600,
            'message'      => $delivery === 'manual_whatsapp'
                ? 'Code OTP WhatsApp généré pour ' . gp_mask_phone($phone) . '. Utilisez le code reçu de votre agence sur WhatsApp.'
                : 'Un code OTP à 6 chiffres a été envoyé sur WhatsApp au ' . gp_mask_phone($phone) . '.',
        ];
        if ($delivery === 'manual_whatsapp' && $isLocal) {
            $result['dev_otp'] = $otp;
        }
        return $result;
    }
}

if (!function_exists('gp_verify_signature_otp')) {
    function gp_verify_signature_otp(PDO $conn, array $sigRow, string $otpInput): array
    {
        gp_ensure_contract_signatures_table($conn);

        $code = preg_replace('/\D+/', '', trim($otpInput));
        if (strlen($code) !== 6) {
            return ['ok' => false, 'message' => 'Veuillez saisir le code OTP à 6 chiffres.'];
        }
        if (empty($sigRow['otp_code_hash'])) {
            return ['ok' => false, 'message' => 'Aucun code OTP actif. Cliquez sur « Envoyer le code OTP » d\'abord.'];
        }
        if (!empty($sigRow['otp_expires_at']) && strtotime((string)$sigRow['otp_expires_at']) < time()) {
            return ['ok' => false, 'message' => 'Ce code OTP a expiré. Demandez un nouveau code.'];
        }

        $attempts = (int)($sigRow['otp_attempts'] ?? 0);
        if ($attempts >= 5) {
            return ['ok' => false, 'message' => 'Trop de tentatives incorrectes. Veuillez demander un nouveau code OTP.'];
        }

        if (!password_verify($code, (string)$sigRow['otp_code_hash'])) {
            $newAttempts = $attempts + 1;
            $conn->prepare("UPDATE contract_signatures SET otp_attempts = ? WHERE id = ?")
                ->execute([$newAttempts, (int)$sigRow['id']]);
            $left = max(0, 5 - $newAttempts);
            return [
                'ok'      => false,
                'message' => $left > 0
                    ? "Code OTP incorrect ({$left} tentative(s) restante(s))."
                    : 'Trop de tentatives incorrectes. Veuillez demander un nouveau code OTP.',
            ];
        }

        // Valid OTP -> record verification timestamp, consume OTP hash, unlock session for this token
        $conn->prepare("
            UPDATE contract_signatures
            SET otp_verified_at = NOW(), otp_code_hash = NULL, otp_attempts = 0
            WHERE id = ?
        ")->execute([(int)$sigRow['id']]);

        if (!isset($_SESSION['gp_sig_otp_verified']) || !is_array($_SESSION['gp_sig_otp_verified'])) {
            $_SESSION['gp_sig_otp_verified'] = [];
        }
        $_SESSION['gp_sig_otp_verified'][(string)$sigRow['sign_token']] = time();

        return ['ok' => true, 'message' => 'Code OTP vérifié avec succès ! Ouverture du contrat...'];
    }
}

if (!function_exists('gp_sig_real_ip')) {
    function gp_sig_real_ip(): string
    {
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'] as $k) {
            if (!empty($_SERVER[$k])) {
                $parts = explode(',', (string)$_SERVER[$k]);
                $cand = trim($parts[0]);
                if (filter_var($cand, FILTER_VALIDATE_IP)) {
                    return substr($cand, 0, 64);
                }
            }
        }
        return substr((string)($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'), 0, 64);
    }
}

if (!function_exists('gp_sig_parse_device')) {
    function gp_sig_parse_device(string $ua): array
    {
        $deviceType = 'Ordinateur';
        $model = 'PC / Desktop';
        $os = 'Inconnu';
        $browser = 'Navigateur';

        // OS & Phone Model
        if (preg_match('/iPhone/i', $ua)) {
            $deviceType = 'Téléphone';
            $model = 'Apple iPhone';
            $os = preg_match('/OS\s+([0-9_]+)/i', $ua, $m) ? ('iOS ' . str_replace('_', '.', $m[1])) : 'iOS';
        } elseif (preg_match('/iPad/i', $ua)) {
            $deviceType = 'Tablette';
            $model = 'Apple iPad';
            $os = preg_match('/OS\s+([0-9_]+)/i', $ua, $m) ? ('iPadOS ' . str_replace('_', '.', $m[1])) : 'iPadOS';
        } elseif (preg_match('/Android/i', $ua)) {
            $deviceType = preg_match('/Mobile/i', $ua) ? 'Téléphone' : 'Tablette';
            $os = preg_match('/Android\s+([0-9\.]+)/i', $ua, $m) ? ('Android ' . $m[1]) : 'Android';
            if (preg_match('/Android[^;]*;\s*([^;\)]+?)(?:\s+Build\/|\))/i', $ua, $mm)) {
                $rawModel = trim($mm[1]);
                if ($rawModel !== '' && strtolower($rawModel) !== 'k') {
                    $model = substr($rawModel, 0, 60);
                } else {
                    $model = 'Téléphone Android';
                }
            } else {
                $model = 'Téléphone Android';
            }
        } elseif (preg_match('/Windows NT 10\.0/i', $ua)) {
            $os = 'Windows 10/11';
        } elseif (preg_match('/Windows NT/i', $ua)) {
            $os = 'Windows';
        } elseif (preg_match('/Macintosh|Mac OS X/i', $ua)) {
            $model = 'Apple Mac';
            $os = 'macOS';
        } elseif (preg_match('/Linux/i', $ua)) {
            $os = 'Linux';
        }

        // Browser (including WhatsApp in-app browser)
        if (preg_match('/WhatsApp/i', $ua)) {
            $browser = 'WhatsApp (Navigateur intégré)';
        } elseif (preg_match('/EdgA?\/([0-9\.]+)/i', $ua, $m)) {
            $browser = 'Edge ' . explode('.', $m[1])[0];
        } elseif (preg_match('/SamsungBrowser\/([0-9\.]+)/i', $ua, $m)) {
            $browser = 'Samsung Internet ' . explode('.', $m[1])[0];
        } elseif (preg_match('/OPR\/([0-9\.]+)/i', $ua, $m)) {
            $browser = 'Opera ' . explode('.', $m[1])[0];
        } elseif (preg_match('/CriOS\/([0-9\.]+)/i', $ua, $m)) {
            $browser = 'Chrome iOS ' . explode('.', $m[1])[0];
        } elseif (preg_match('/Chrome\/([0-9\.]+)/i', $ua, $m)) {
            $browser = 'Chrome ' . explode('.', $m[1])[0];
        } elseif (preg_match('/Firefox\/([0-9\.]+)/i', $ua, $m)) {
            $browser = 'Firefox ' . explode('.', $m[1])[0];
        } elseif (preg_match('/Safari\/([0-9\.]+)/i', $ua) && !preg_match('/Chrome/i', $ua)) {
            $browser = 'Safari';
        }

        return [
            'device_type' => $deviceType,
            'model'       => $model,
            'os'          => substr($os, 0, 80),
            'browser'     => substr($browser, 0, 80),
            'label'       => substr("{$deviceType} · {$model} ({$os}) · {$browser}", 0, 160),
        ];
    }
}

if (!function_exists('gp_sig_geolocate_ip')) {
    function gp_sig_geolocate_ip(string $ip): array
    {
        $isPrivate = !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        if ($isPrivate) {
            return ['label' => 'Réseau local (' . $ip . ')', 'lat' => null, 'lng' => null];
        }

        $cacheDir = dirname(__DIR__) . '/storage/cache';
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0775, true);
        }
        $cacheFile = $cacheDir . '/geo_' . md5($ip) . '.json';
        if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 86400) {
            $cached = json_decode((string)@file_get_contents($cacheFile), true);
            if (is_array($cached) && !empty($cached['label'])) {
                return $cached;
            }
        }

        $res = ['label' => 'IP ' . $ip, 'lat' => null, 'lng' => null];
        if (function_exists('curl_init')) {
            $ch = curl_init('http://ip-api.com/json/' . rawurlencode($ip) . '?fields=status,country,regionName,city,isp,lat,lon&lang=fr');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 2,
                CURLOPT_TIMEOUT        => 3,
            ]);
            $body = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($code === 200 && is_string($body)) {
                $j = json_decode($body, true);
                if (is_array($j) && ($j['status'] ?? '') === 'success') {
                    $parts = array_filter([
                        trim((string)($j['city'] ?? '')),
                        trim((string)($j['regionName'] ?? '')),
                        trim((string)($j['country'] ?? '')),
                    ]);
                    $isp = trim((string)($j['isp'] ?? ''));
                    $label = implode(', ', $parts);
                    if ($isp !== '') {
                        $label .= " ({$isp})";
                    }
                    $res = [
                        'label' => substr($label ?: ('IP ' . $ip), 0, 255),
                        'lat'   => isset($j['lat']) ? round((float)$j['lat'], 7) : null,
                        'lng'   => isset($j['lon']) ? round((float)$j['lon'], 7) : null,
                    ];
                    @file_put_contents($cacheFile, json_encode($res, JSON_UNESCAPED_UNICODE));
                }
            }
        }
        return $res;
    }
}

if (!function_exists('gp_sig_record_event')) {
    function gp_sig_record_event(PDO $conn, array $sigRow, string $eventType, array $meta = []): array
    {
        gp_ensure_contract_signatures_table($conn);

        $sigId = (int)($sigRow['id'] ?? 0);
        $tid   = (int)($sigRow['tenant_id'] ?? 1);
        $num   = (string)($sigRow['num_contrat'] ?? '');
        if ($sigId <= 0) {
            return [];
        }

        $ip = gp_sig_real_ip();
        $ua = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255);
        $ref = substr((string)($_SERVER['HTTP_REFERER'] ?? ''), 0, 255);
        $dev = gp_sig_parse_device($ua);
        $geo = gp_sig_geolocate_ip($ip);

        $lat = isset($meta['lat']) && is_numeric($meta['lat']) ? round((float)$meta['lat'], 7) : $geo['lat'];
        $lng = isset($meta['lng']) && is_numeric($meta['lng']) ? round((float)$meta['lng'], 7) : $geo['lng'];
        $acc = isset($meta['geo_accuracy']) && is_numeric($meta['geo_accuracy']) ? (int)$meta['geo_accuracy'] : null;
        $screen = substr(trim((string)($meta['screen'] ?? '')), 0, 40);
        $tz = substr(trim((string)($meta['timezone'] ?? '')), 0, 80);
        $lang = substr(trim((string)($meta['language'] ?? ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''))), 0, 40);
        if (strpos($lang, ',') !== false) {
            $lang = trim(explode(',', $lang)[0]);
        }

        $locLabel = $geo['label'];
        if (isset($meta['lat']) && is_numeric($meta['lat']) && isset($meta['lng']) && is_numeric($meta['lng'])) {
            $locLabel = ($geo['label'] && strpos($geo['label'], 'Réseau local') === false)
                ? ($geo['label'] . ' · GPS vérifié')
                : sprintf('GPS (%.5f, %.5f)', $lat, $lng);
        }

        $ins = $conn->prepare("
            INSERT INTO contract_signature_events
                (signature_id, tenant_id, num_contrat, event_type, ip_address, location_label, lat, lng, geo_accuracy,
                 device_label, os_name, browser_name, screen_info, timezone, language, user_agent, referer, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $ins->execute([
            $sigId, $tid, $num, $eventType, $ip, substr($locLabel, 0, 255), $lat, $lng, $acc,
            $dev['label'], $dev['os'], $dev['browser'], $screen ?: null, $tz ?: null, $lang ?: null, $ua, $ref ?: null,
        ]);

        if ($eventType === 'link_opened') {
            $upd = $conn->prepare("
                UPDATE contract_signatures
                SET opened_at = COALESCE(opened_at, NOW()),
                    last_opened_at = NOW(),
                    open_count = open_count + 1,
                    opened_ip = COALESCE(opened_ip, ?),
                    opened_location = COALESCE(opened_location, ?),
                    opened_device = COALESCE(opened_device, ?),
                    opened_user_agent = COALESCE(opened_user_agent, ?)
                WHERE id = ?
            ");
            $upd->execute([$ip, substr($locLabel, 0, 255), $dev['label'], $ua, $sigId]);
        } elseif ($eventType === 'geo_captured') {
            $upd = $conn->prepare("
                UPDATE contract_signatures
                SET opened_location = ?,
                    signer_location = COALESCE(signer_location, ?),
                    signer_lat = COALESCE(?, signer_lat),
                    signer_lng = COALESCE(?, signer_lng),
                    signer_geo_accuracy = COALESCE(?, signer_geo_accuracy),
                    signer_screen = COALESCE(?, signer_screen),
                    signer_timezone = COALESCE(?, signer_timezone),
                    signer_language = COALESCE(?, signer_language)
                WHERE id = ?
            ");
            $upd->execute([
                substr($locLabel, 0, 255), substr($locLabel, 0, 255),
                $lat, $lng, $acc, $screen ?: null, $tz ?: null, $lang ?: null, $sigId,
            ]);
        }

        return [
            'ip'           => $ip,
            'location'     => substr($locLabel, 0, 255),
            'lat'          => $lat,
            'lng'          => $lng,
            'geo_accuracy' => $acc,
            'device'       => $dev['label'],
            'os'           => $dev['os'],
            'browser'      => $dev['browser'],
            'screen'       => $screen ?: null,
            'timezone'     => $tz ?: null,
            'language'     => $lang ?: null,
            'user_agent'   => $ua,
        ];
    }
}

if (!function_exists('gp_sig_get_events')) {
    function gp_sig_get_events(PDO $conn, int $signatureId, int $tenantId): array
    {
        gp_ensure_contract_signatures_table($conn);
        $st = $conn->prepare("
            SELECT * FROM contract_signature_events
            WHERE signature_id = ? AND tenant_id = ?
            ORDER BY id ASC
            LIMIT 50
        ");
        $st->execute([$signatureId, $tenantId]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}
