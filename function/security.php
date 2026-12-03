<?php
/**
 * Security, Session, CSRF, Escaping & Auth Helpers
 */
if (!function_exists('gp_is_https')) {
    function gp_is_https(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if ((int)($_SERVER['SERVER_PORT'] ?? 0) === 443) {
            return true;
        }
        $fwd = strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
        return $fwd === 'https';
    }
}

if (!function_exists('gp_start_session')) {
    function gp_start_session(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $secure = gp_is_https();
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'httponly' => true,
                'secure' => $secure,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }
}

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('gp_csrf_token')) {
    function gp_csrf_token(): string
    {
        gp_start_session();
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('gp_csrf_field')) {
    function gp_csrf_field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(gp_csrf_token()) . '">';
    }
}

if (!function_exists('gp_verify_csrf')) {
    function gp_verify_csrf(?string $token = null): bool
    {
        gp_start_session();
        $provided = $token ?? ($_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (empty($_SESSION['_csrf_token']) || !is_string($provided)) {
            return false;
        }
        return hash_equals($_SESSION['_csrf_token'], $provided);
    }
}

if (!function_exists('gp_require_auth')) {
    function gp_require_auth(): void
    {
        gp_start_session();
        if (empty($_SESSION['id_Gbutkm'])) {
            if (!headers_sent()) {
                header('Location: login.php');
                exit;
            }
            echo '<script>window.location.href = "login.php";</script>';
            exit;
        }
    }
}

if (!function_exists('gp_verify_password')) {
    /**
     * Supports modern bcrypt/argon2 hashes AND legacy MD5 hashes.
     * Returns ['valid' => bool, 'needs_rehash' => bool]
     */
    function gp_verify_password(string $plain, string $storedHash): array
    {
        if (str_starts_with($storedHash, '$2y$') || str_starts_with($storedHash, '$2a$') || str_starts_with($storedHash, '$argon2')) {
            $valid = password_verify($plain, $storedHash);
            return [
                'valid' => $valid,
                'needs_rehash' => $valid && password_needs_rehash($storedHash, PASSWORD_DEFAULT),
            ];
        }
        // Legacy MD5 fallback with transparent upgrade on login
        $valid = hash_equals(strtolower($storedHash), md5($plain));
        return [
            'valid' => $valid,
            'needs_rehash' => $valid,
        ];
    }
}
