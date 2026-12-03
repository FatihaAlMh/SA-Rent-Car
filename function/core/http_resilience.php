<?php
/**
 * Outbound HTTP Resilience & Security:
 * - Strict SSRF Protection (scheme check, DNS resolve, reject RFC1918/loopback/link-local/metadata IPs)
 * - Connect & Total Timeouts, Zero Redirects
 * - Circuit Breaker (opens for 5 minutes after 5 consecutive failures)
 * - HMAC-SHA256 Webhook Signing with anti-replay timestamp
 */

if (!function_exists('gp_validate_outbound_url')) {
    function gp_validate_outbound_url(string $url): bool
    {
        $url = trim($url);
        if ($url === '' || strlen($url) > 500 || !filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $parts = parse_url($url);
        if (!$parts || empty($parts['scheme']) || empty($parts['host'])) {
            return false;
        }

        $scheme = strtolower($parts['scheme']);
        $isLocalEnv = (function_exists('gp_env') && gp_env('APP_ENV', 'local') === 'local');
        if ($scheme !== 'https' && !($isLocalEnv && $scheme === 'http')) {
            return false;
        }

        $host = strtolower(trim($parts['host'], '[]'));
        if ($host === 'localhost' || str_ends_with($host, '.local') || str_ends_with($host, '.internal')) {
            return false;
        }

        // If host is directly an IP literal, validate it immediately
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        }

        $ips = @gethostbynamel($host);
        if (!is_array($ips) || empty($ips)) {
            return false;
        }

        foreach ($ips as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return false;
            }
        }
        return true;
    }
}

if (!function_exists('gp_safe_http_post')) {
    function gp_safe_http_post(PDO $conn, array $webhookRow, array $payload): array
    {
        $whId = (int)($webhookRow['id'] ?? 0);
        $url  = (string)($webhookRow['target_url'] ?? '');

        // 1. Circuit Breaker check
        if (!empty($webhookRow['circuit_open_until']) && strtotime((string)$webhookRow['circuit_open_until']) > time()) {
            return ['ok' => false, 'code' => 503, 'error' => 'Circuit breaker open'];
        }

        // 2. SSRF protection before connecting
        if (!gp_validate_outbound_url($url)) {
            return ['ok' => false, 'code' => 403, 'error' => 'SSRF protection blocked outbound target URL'];
        }

        $secret = (string)($webhookRow['secret_raw'] ?? '');
        if ($secret === '' && !empty($webhookRow['secret_enc']) && function_exists('gp_decrypt')) {
            $secret = (string)(gp_decrypt((string)$webhookRow['secret_enc']) ?? '');
        }

        $ts = time();
        $jsonBody = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $sig = hash_hmac('sha256', $ts . '.' . $jsonBody, $secret);

        if (!function_exists('curl_init')) {
            return ['ok' => false, 'code' => 500, 'error' => 'cURL extension missing'];
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $jsonBody,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT        => 5,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_MAXREDIRS      => 0,
            CURLOPT_PROTOCOLS      => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'User-Agent: GeoParc-Webhook/1.2',
                'X-GeoParc-Timestamp: ' . $ts,
                'X-GeoParc-Signature-256: sha256=' . $sig,
            ],
        ]);
        $resp = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        $ok = ($resp !== false && $code >= 200 && $code < 300);
        if ($whId > 0) {
            try {
                if ($ok) {
                    $conn->prepare("UPDATE sys_webhooks SET failure_count = 0, circuit_open_until = NULL WHERE id = ?")->execute([$whId]);
                } else {
                    $conn->prepare("
                        UPDATE sys_webhooks
                        SET failure_count = failure_count + 1,
                            circuit_open_until = IF(failure_count + 1 >= 5, DATE_ADD(NOW(), INTERVAL 5 MINUTE), circuit_open_until)
                        WHERE id = ?
                    ")->execute([$whId]);
                }
            } catch (Throwable $e) {
                // Non-blocking
            }
        }

        return ['ok' => $ok, 'code' => $code, 'error' => $ok ? '' : ($err ?: "HTTP {$code}")];
    }
}
