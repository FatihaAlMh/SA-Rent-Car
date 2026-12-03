<?php
/**
 * Feature Flags & Percentage Canary Rollout Engine
 */

if (!function_exists('gp_flag_enabled')) {
    function gp_flag_enabled(PDO $conn, string $flagKey, int $tenantId = 1): bool
    {
        static $flagCache = null;
        if ($flagCache === null) {
            $flagCache = [];
            try {
                $rows = $conn->query('SELECT * FROM sys_feature_flags')->fetchAll(PDO::FETCH_ASSOC);
                foreach ($rows as $r) {
                    $flagCache[$r['flag_key']] = $r;
                }
            } catch (Throwable $e) {
                return true; // Default enabled if table not yet migrated
            }
        }

        if (!isset($flagCache[$flagKey])) {
            return true;
        }

        $flag = $flagCache[$flagKey];
        if ((int)$flag['is_enabled'] !== 1) {
            return false;
        }

        // Explicit tenant allowlist override
        $allowRaw = trim((string)($flag['allowed_tenants'] ?? ''));
        if ($allowRaw !== '') {
            $allowed = array_map('intval', array_filter(explode(',', $allowRaw)));
            if (in_array($tenantId, $allowed, true)) {
                return true;
            }
        }

        $pct = (int)($flag['rollout_pct'] ?? 100);
        if ($pct >= 100) return true;
        if ($pct <= 0)   return false;

        // Deterministic bucket (0..99) per flag + tenant
        $bucket = crc32($flagKey . ':' . $tenantId) % 100;
        return $bucket < $pct;
    }
}
