<?php
/**
 * Atomic Tenant-Namespaced Cache & CDN Edge HTTP Cache Headers
 */

if (!function_exists('gp_cache_dir')) {
    function gp_cache_dir(int $tenantId): string
    {
        $dir = dirname(__DIR__, 2) . '/storage/cache/t_' . max(0, $tenantId);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir;
    }
}

if (!function_exists('gp_cache_remember')) {
    function gp_cache_remember(int $tenantId, string $key, int $ttlSec, callable $compute)
    {
        $dir  = gp_cache_dir($tenantId);
        $file = $dir . '/' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', $key) . '.json';

        if (is_file($file)) {
            $raw = @file_get_contents($file);
            if ($raw !== false) {
                $env = json_decode($raw, true);
                if (is_array($env) && isset($env['exp']) && $env['exp'] >= time()) {
                    if (PHP_SAPI !== 'cli' && !headers_sent()) {
                        header('X-Cache-Status: HIT');
                    }
                    return $env['val'];
                }
            }
        }

        $val = $compute();
        $payload = json_encode(['exp' => time() + max(1, $ttlSec), 'val' => $val], JSON_UNESCAPED_UNICODE);
        if ($payload !== false) {
            $tmp = $file . '.tmp.' . bin2hex(random_bytes(4));
            if (@file_put_contents($tmp, $payload, LOCK_EX) !== false) {
                @rename($tmp, $file);
            }
        }
        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            header('X-Cache-Status: MISS');
        }
        return $val;
    }
}

if (!function_exists('gp_cache_invalidate_tenant')) {
    function gp_cache_invalidate_tenant(int $tenantId): void
    {
        $dir = gp_cache_dir($tenantId);
        foreach (glob($dir . '/*.json') ?: [] as $f) {
            @unlink($f);
        }
        // Also clear global platform cache namespace (tenant 0)
        if ($tenantId !== 0) {
            $gDir = gp_cache_dir(0);
            foreach (glob($gDir . '/*.json') ?: [] as $f) {
                @unlink($f);
            }
        }
    }
}

if (!function_exists('gp_send_public_cache_headers')) {
    function gp_send_public_cache_headers(string $etagSeed, int $maxAge = 60, int $swr = 300): void
    {
        if (PHP_SAPI === 'cli' || headers_sent()) {
            return;
        }
        $etag = '"' . substr(hash('sha256', $etagSeed), 0, 24) . '"';
        header("Cache-Control: public, max-age={$maxAge}, s-maxage={$maxAge}, stale-while-revalidate={$swr}");
        header("ETag: {$etag}");
        header('Vary: Accept-Encoding');

        $ifNoneMatch = trim((string)($_SERVER['HTTP_IF_NONE_MATCH'] ?? ''));
        if ($ifNoneMatch !== '' && hash_equals($etag, $ifNoneMatch)) {
            http_response_code(304);
            exit;
        }
    }
}
