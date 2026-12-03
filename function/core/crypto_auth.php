<?php
/**
 * Cryptography, JWT Key Rotation, Security Headers, CORS & Lightweight WAF
 */

if (!function_exists('gp_crypto_key')) {
    function gp_crypto_key(string $envVar = 'APP_KEY'): string
    {
        $raw = function_exists('gp_env') ? (string)gp_env($envVar, '') : '';
        if ($raw === '' && $envVar === 'APP_KEY') {
            // Deterministic fallback using DB credentials only if .env lacks APP_KEY
            $raw = (string)(gp_env('DB_PASS', 'geoparc-fallback') . '|' . gp_env('DB_NAME', 'geoparc'));
        }
        return $raw === '' ? '' : hash('sha256', 'geoparc-kdf:' . $raw, true);
    }
}

if (!function_exists('gp_encrypt')) {
    function gp_encrypt(string $plaintext): string
    {
        $key = gp_crypto_key('APP_KEY');
        $iv  = random_bytes(12);
        $tag = '';
        $ct  = openssl_encrypt($plaintext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
        if ($ct === false) {
            throw new RuntimeException('Encryption failure');
        }
        return base64_encode($iv . $tag . $ct);
    }
}

if (!function_exists('gp_decrypt')) {
    function gp_decrypt(string $encoded): ?string
    {
        $bin = base64_decode($encoded, true);
        if ($bin === false || strlen($bin) < 28) {
            return null;
        }
        $iv  = substr($bin, 0, 12);
        $tag = substr($bin, 12, 16);
        $ct  = substr($bin, 28);

        foreach (['APP_KEY', 'APP_KEY_PREV'] as $envVar) {
            $key = gp_crypto_key($envVar);
            if ($key === '') continue;
            $pt = openssl_decrypt($ct, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
            if ($pt !== false) {
                return $pt;
            }
        }
        return null;
    }
}

if (!function_exists('gp_b64url_encode')) {
    function gp_b64url_encode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}

if (!function_exists('gp_b64url_decode')) {
    function gp_b64url_decode(string $data): string
    {
        $pad = strlen($data) % 4;
        if ($pad) {
            $data .= str_repeat('=', 4 - $pad);
        }
        return (string)base64_decode(strtr($data, '-_', '+/'));
    }
}

if (!function_exists('gp_jwt_issue')) {
    function gp_jwt_issue(array $claims, int $ttlSec = 900): string
    {
        $now = time();
        $kid = substr(hash('sha256', (string)gp_env('APP_KEY', '')), 0, 8);
        $header = ['alg' => 'HS256', 'typ' => 'JWT', 'kid' => $kid];
        $payload = array_merge($claims, [
            'iss' => 'geoparc-saas',
            'iat' => $now,
            'nbf' => $now - 30, // clock-skew tolerance
            'exp' => $now + max(60, $ttlSec),
            'jti' => bin2hex(random_bytes(8)),
        ]);

        $h64 = gp_b64url_encode((string)json_encode($header));
        $p64 = gp_b64url_encode((string)json_encode($payload));
        $sig = hash_hmac('sha256', "{$h64}.{$p64}", gp_crypto_key('APP_KEY'), true);
        return "{$h64}.{$p64}." . gp_b64url_encode($sig);
    }
}

if (!function_exists('gp_jwt_verify')) {
    function gp_jwt_verify(string $jwt): ?array
    {
        $parts = explode('.', trim($jwt));
        if (count($parts) !== 3) {
            return null;
        }
        [$h64, $p64, $s64] = $parts;
        $header  = json_decode(gp_b64url_decode($h64), true);
        $payload = json_decode(gp_b64url_decode($p64), true);
        $sig     = gp_b64url_decode($s64);

        if (!is_array($header) || !is_array($payload) || ($header['alg'] ?? '') !== 'HS256') {
            return null;
        }

        // Verify signature against active APP_KEY or rotated APP_KEY_PREV
        $validSig = false;
        foreach (['APP_KEY', 'APP_KEY_PREV'] as $envVar) {
            $key = gp_crypto_key($envVar);
            if ($key === '') continue;
            $expected = hash_hmac('sha256', "{$h64}.{$p64}", $key, true);
            if (hash_equals($expected, $sig)) {
                $validSig = true;
                break;
            }
        }
        if (!$validSig) {
            return null;
        }

        $now = time();
        $skew = 60; // +/- 60s clock-skew tolerance
        if (isset($payload['exp']) && ($now - $skew) > (int)$payload['exp']) {
            return null;
        }
        if (isset($payload['nbf']) && ($now + $skew) < (int)$payload['nbf']) {
            return null;
        }
        return $payload;
    }
}

if (!function_exists('gp_get_auth_header')) {
    /**
     * Reads Authorization header reliably across Apache/cPanel (CGI/FPM/lsphp), Nginx, and CLI.
     */
    function gp_get_auth_header(): string
    {
        foreach (['HTTP_AUTHORIZATION', 'REDIRECT_HTTP_AUTHORIZATION', 'Authorization'] as $k) {
            if (!empty($_SERVER[$k])) {
                return trim((string)$_SERVER[$k]);
            }
        }
        if (function_exists('apache_request_headers')) {
            $hdrs = apache_request_headers();
            if (is_array($hdrs)) {
                foreach ($hdrs as $k => $v) {
                    if (strcasecmp((string)$k, 'Authorization') === 0 && trim((string)$v) !== '') {
                        return trim((string)$v);
                    }
                }
            }
        }
        return '';
    }
}

if (!function_exists('gp_apply_security_headers')) {
    function gp_apply_security_headers(): void
    {
        if (PHP_SAPI === 'cli' || headers_sent()) {
            return;
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=(self)');
        $isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
            || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
        if ($isHttps) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }

        // Strict CORS on versioned public API
        $script = (string)($_SERVER['SCRIPT_NAME'] ?? '');
        if (str_contains($script, '/api/v1/')) {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
            header('Access-Control-Allow-Headers: Authorization, Content-Type, X-API-Key, Idempotency-Key');
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
                http_response_code(204);
                exit;
            }
        }
    }
}

if (!function_exists('gp_waf_inspect')) {
    function gp_waf_inspect(): void
    {
        if (PHP_SAPI === 'cli') {
            return;
        }
        $qs = (string)($_SERVER['QUERY_STRING'] ?? '');
        $uri = (string)($_SERVER['REQUEST_URI'] ?? '');
        $combined = urldecode($qs . ' ' . $uri);

        // Block null-bytes, PHP stream wrappers, and directory traversal attacks
        if (str_contains($combined, "\0")
            || preg_match('#(php://|phar://|expect://|file://|\.\./\.\./)#i', $combined)) {
            if (function_exists('gp_log')) {
                gp_log('warning', 'waf_blocked_request', ['uri' => substr($uri, 0, 200)]);
            }
            http_response_code(403);
            die('403 Forbidden — Blocked by GeoParc WAF');
        }
    }
}
