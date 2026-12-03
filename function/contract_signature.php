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

        // Ensure OTP verification columns exist (idempotent migration)
        $otpCols = [
            'otp_phone'        => "ALTER TABLE contract_signatures ADD COLUMN otp_phone VARCHAR(40) NULL AFTER expires_at",
            'otp_code_hash'    => "ALTER TABLE contract_signatures ADD COLUMN otp_code_hash VARCHAR(255) NULL AFTER otp_phone",
            'otp_expires_at'   => "ALTER TABLE contract_signatures ADD COLUMN otp_expires_at DATETIME NULL AFTER otp_code_hash",
            'otp_attempts'     => "ALTER TABLE contract_signatures ADD COLUMN otp_attempts INT NOT NULL DEFAULT 0 AFTER otp_expires_at",
            'otp_last_sent_at' => "ALTER TABLE contract_signatures ADD COLUMN otp_last_sent_at DATETIME NULL AFTER otp_attempts",
            'otp_verified_at'  => "ALTER TABLE contract_signatures ADD COLUMN otp_verified_at DATETIME NULL AFTER otp_last_sent_at",
        ];
        try {
            $existingCols = $conn->query("SHOW COLUMNS FROM contract_signatures")->fetchAll(PDO::FETCH_COLUMN);
            foreach ($otpCols as $col => $ddl) {
                if (!in_array($col, $existingCols, true)) {
                    $conn->exec($ddl);
                }
            }
        } catch (Throwable $e) {
        }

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
