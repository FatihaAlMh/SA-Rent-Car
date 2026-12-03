<?php
/**
 * Fixed-Window Rate Limiter & Backpressure Guard
 * Backed by `sys_rate_limits` in MariaDB for multi-worker consistency.
 */

if (!function_exists('gp_client_ip')) {
    function gp_client_ip(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $parts = explode(',', (string)$_SERVER['HTTP_X_FORWARDED_FOR']);
            $cand = trim($parts[0]);
            if (filter_var($cand, FILTER_VALIDATE_IP)) {
                $ip = $cand;
            }
        }
        return substr((string)$ip, 0, 45);
    }
}

if (!function_exists('gp_rate_limit')) {
    function gp_rate_limit(PDO $conn, string $scope, int $limit, int $windowSec, bool $enforce = true): array
    {
        $now     = time();
        $ip      = gp_client_ip();
        $key     = substr($scope . ':' . hash('sha256', $ip), 0, 155);
        $resetAt = $now + max(1, $windowSec);
        $hits    = 1;

        try {
            $stmt = $conn->prepare("
                INSERT INTO sys_rate_limits (bucket_key, hits, reset_at)
                VALUES (:k, 1, :r)
                ON DUPLICATE KEY UPDATE
                    hits     = IF(reset_at <= :now1, 1, hits + 1),
                    reset_at = IF(reset_at <= :now2, :r2, reset_at)
            ");
            $stmt->execute([
                ':k'    => $key,
                ':r'    => $resetAt,
                ':now1' => $now,
                ':now2' => $now,
                ':r2'   => $resetAt,
            ]);

            $sel = $conn->prepare("SELECT hits, reset_at FROM sys_rate_limits WHERE bucket_key = ? LIMIT 1");
            $sel->execute([$key]);
            $row = $sel->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $hits    = (int)$row['hits'];
                $resetAt = (int)$row['reset_at'];
            }
        } catch (Throwable $e) {
            // Fail open if rate limit table isn't migrated yet
            return ['allowed' => true, 'limit' => $limit, 'remaining' => $limit, 'reset_at' => $resetAt];
        }

        $remaining = max(0, $limit - $hits);
        $allowed   = $hits <= $limit;

        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            header('X-RateLimit-Limit: ' . $limit);
            header('X-RateLimit-Remaining: ' . $remaining);
            header('X-RateLimit-Reset: ' . $resetAt);
        }

        if (!$allowed && $enforce) {
            $retryAfter = max(1, $resetAt - $now);
            if (function_exists('gp_log')) {
                gp_log('warning', 'rate_limit_exceeded', ['scope' => $scope, 'ip' => $ip, 'hits' => $hits]);
            }
            if (PHP_SAPI !== 'cli' && !headers_sent()) {
                http_response_code(429);
                header('Retry-After: ' . $retryAfter);
                $accept = (string)($_SERVER['HTTP_ACCEPT'] ?? '');
                $isApi = str_contains((string)($_SERVER['SCRIPT_NAME'] ?? ''), '/api/')
                    || str_contains($accept, 'application/json');
                if ($isApi) {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'ok'          => false,
                        'error'       => 'too_many_requests',
                        'message'     => "Trop de requêtes. Réessayez dans {$retryAfter}s.",
                        'retry_after' => $retryAfter,
                    ], JSON_UNESCAPED_UNICODE);
                    exit;
                }
                echo "<!doctype html><html lang='fr'><head><meta charset='utf-8'><title>429 Trop de requêtes</title></head><body style='font-family:sans-serif;background:#17131c;color:#f5f2f8;padding:40px;text-align:center;'><h1>429 — Limite de débit atteinte</h1><p>Veuillez patienter {$retryAfter} secondes avant de réessayer.</p></body></html>";
                exit;
            }
        }

        return ['allowed' => $allowed, 'limit' => $limit, 'remaining' => $remaining, 'reset_at' => $resetAt];
    }
}
