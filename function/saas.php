<?php
/**
 * GeoParc Multi-Tenant SaaS Engine
 * Handles tenant context, subscription enforcement, plan quotas, impersonation & audit logs.
 */

if (!function_exists('gp_is_saas_owner')) {
    function gp_is_saas_owner(): bool
    {
        return !empty($_SESSION['saas_owner_id']);
    }
}

if (!function_exists('gp_require_saas_owner')) {
    function gp_require_saas_owner(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['saas_owner_id'])) {
            header('Location: login.php');
            exit;
        }
    }
}

if (!function_exists('gp_tenant_id')) {
    function gp_tenant_id(): int
    {
        return !empty($_SESSION['tenant_id']) ? (int)$_SESSION['tenant_id'] : 1;
    }
}

if (!function_exists('gp_slugify')) {
    function gp_slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        $text = trim((string)$text, '-');
        return $text !== '' ? $text : ('tenant-' . random_int(1000, 9999));
    }
}

if (!function_exists('gp_get_tenant_info')) {
    function gp_get_tenant_info(PDO $conn, int $tenantId): ?array
    {
        static $cache = [];
        if (isset($cache[$tenantId])) {
            return $cache[$tenantId];
        }
        try {
            $st = $conn->prepare("
                SELECT t.*,
                       p.code AS plan_code, p.name AS plan_name,
                       p.price_monthly, p.price_yearly,
                       p.max_vehicles, p.max_users, p.max_agencies,
                       COALESCE(p.can_analytics, 1) AS can_analytics,
                       COALESCE(p.can_custom_roles, 1) AS can_custom_roles,
                       COALESCE(p.can_storefront, 1) AS can_storefront,
                       COALESCE(p.can_priority_support, 0) AS can_priority_support,
                       COALESCE(p.can_exports_api, 0) AS can_exports_api
                FROM saas_tenants t
                LEFT JOIN saas_plans p ON p.id = t.plan_id
                WHERE t.id = ?
                LIMIT 1
            ");
            $st->execute([$tenantId]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            return $cache[$tenantId] = ($row ?: null);
        } catch (Throwable $e) {
            return null;
        }
    }
}

if (!function_exists('gp_check_tenant_access')) {
    /**
     * Checks if a tenant's subscription is active & not expired.
     * SaaS Owner impersonation bypasses suspension so Owner can still support the tenant.
     */
    function gp_check_tenant_access(PDO $conn, int $tenantId): array
    {
        $tenant = gp_get_tenant_info($conn, $tenantId);
        if (!$tenant) {
            return ['allowed' => true, 'reason' => '', 'tenant' => null];
        }
        if (!empty($_SESSION['saas_impersonating'])) {
            return ['allowed' => true, 'reason' => '', 'tenant' => $tenant];
        }
        if ($tenant['status'] === 'suspended') {
            return ['allowed' => false, 'reason' => 'suspended', 'tenant' => $tenant];
        }
        if ($tenant['status'] === 'expired') {
            return ['allowed' => false, 'reason' => 'expired', 'tenant' => $tenant];
        }
        if (!empty($tenant['subscription_end']) && $tenant['subscription_end'] < date('Y-m-d')) {
            return ['allowed' => false, 'reason' => 'expired', 'tenant' => $tenant];
        }
        return ['allowed' => true, 'reason' => '', 'tenant' => $tenant];
    }
}

if (!function_exists('gp_check_quota')) {
    /**
     * Enforces plan limits for 'vehicles', 'users', or 'agencies'.
     */
    function gp_check_quota(PDO $conn, int $tenantId, string $resource): array
    {
        $tenant = gp_get_tenant_info($conn, $tenantId);
        if (!$tenant) {
            return ['ok' => true, 'used' => 0, 'limit' => -1];
        }

        $map = [
            'vehicles' => ['table' => 'vehicule', 'col' => 'max_vehicles', 'label' => 'véhicules'],
            'users'    => ['table' => 'agent',    'col' => 'max_users',    'label' => 'utilisateurs'],
            'agencies' => ['table' => 'agence',   'col' => 'max_agencies', 'label' => 'agences'],
        ];
        if (!isset($map[$resource])) {
            return ['ok' => true, 'used' => 0, 'limit' => -1];
        }

        $limit = (int)($tenant[$map[$resource]['col']] ?? -1);
        $st = $conn->prepare("SELECT COUNT(*) FROM `{$map[$resource]['table']}` WHERE tenant_id = ?");
        $st->execute([$tenantId]);
        $used = (int)$st->fetchColumn();

        if ($limit !== -1 && $used >= $limit) {
            return [
                'ok'      => false,
                'used'    => $used,
                'limit'   => $limit,
                'message' => "Limite du plan {$tenant['plan_name']} atteinte : {$used}/{$limit} {$map[$resource]['label']}. Contactez le SaaS Owner pour passer au plan supérieur.",
            ];
        }
        return ['ok' => true, 'used' => $used, 'limit' => $limit];
    }
}

if (!function_exists('gp_plan_allows')) {
    /**
     * Checks if a tenant's subscription plan includes a feature:
     * 'analytics' | 'custom_roles' | 'storefront'
     */
    function gp_plan_allows(PDO $conn, int $tenantId, string $feature): bool
    {
        $tenant = gp_get_tenant_info($conn, $tenantId);
        if (!$tenant) return true;
        $col = 'can_' . $feature;
        return !isset($tenant[$col]) || (int)$tenant[$col] === 1;
    }
}

if (!function_exists('gp_tenant_usage_summary')) {
    function gp_tenant_usage_summary(PDO $conn, int $tenantId): array
    {
        $tenant = gp_get_tenant_info($conn, $tenantId);
        $vUsed = (int)$conn->query("SELECT COUNT(*) FROM vehicule WHERE tenant_id = {$tenantId}")->fetchColumn();
        $uUsed = (int)$conn->query("SELECT COUNT(*) FROM agent WHERE tenant_id = {$tenantId}")->fetchColumn();
        $aUsed = (int)$conn->query("SELECT COUNT(*) FROM agence WHERE tenant_id = {$tenantId}")->fetchColumn();
        return [
            'plan_name'   => $tenant['plan_name'] ?? 'Business Pro',
            'plan_code'   => $tenant['plan_code'] ?? 'pro',
            'slug'        => $tenant['slug'] ?? 'geoparc',
            'vehicles'    => ['used' => $vUsed, 'max' => (int)($tenant['max_vehicles'] ?? -1)],
            'users'       => ['used' => $uUsed, 'max' => (int)($tenant['max_users'] ?? -1)],
            'agencies'    => ['used' => $aUsed, 'max' => (int)($tenant['max_agencies'] ?? -1)],
            'can_analytics'        => (int)($tenant['can_analytics'] ?? 1) === 1,
            'can_custom_roles'     => (int)($tenant['can_custom_roles'] ?? 1) === 1,
            'can_storefront'       => (int)($tenant['can_storefront'] ?? 1) === 1,
            'can_priority_support' => (int)($tenant['can_priority_support'] ?? 0) === 1,
            'can_exports_api'      => (int)($tenant['can_exports_api'] ?? 0) === 1,
        ];
    }
}

if (!function_exists('gp_get_site_settings')) {
    function gp_get_site_settings(PDO $conn, int $tenantId): array
    {
        static $ensured = false;
        if (!$ensured) {
            $ensured = true;
            try {
                $conn->exec("
                    CREATE TABLE IF NOT EXISTS `saas_site_settings` (
                        `tenant_id` INT PRIMARY KEY,
                        `hero_eyebrow` VARCHAR(120) DEFAULT 'Location Automobile Nouvelle Génération',
                        `hero_title` VARCHAR(180) DEFAULT 'Louez votre véhicule en toute élégance et sérénité.',
                        `hero_subtitle` VARCHAR(400) DEFAULT 'Véhicules récents, entretenus et assurés, réservation instantanée et livraison rapide en agence.',
                        `accent_color` VARCHAR(20) DEFAULT '#1d4ed8',
                        `default_theme` ENUM('dark','light') DEFAULT 'light',
                        `whatsapp` VARCHAR(40) DEFAULT '',
                        `instagram` VARCHAR(180) DEFAULT '',
                        `facebook` VARCHAR(180) DEFAULT '',
                        `show_prices` TINYINT(1) DEFAULT 1,
                        `show_agencies` TINYINT(1) DEFAULT 1,
                        `allow_booking` TINYINT(1) DEFAULT 1,
                        `show_map` TINYINT(1) DEFAULT 1,
                        `map_lat` VARCHAR(30) DEFAULT '33.5731',
                        `map_lng` VARCHAR(30) DEFAULT '-7.5898',
                        `map_zoom` TINYINT DEFAULT 13,
                        `map_label` VARCHAR(180) DEFAULT '',
                        `map_coverage_note` VARCHAR(255) DEFAULT '',
                        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ");
                $alterCols = [
                    "ADD COLUMN IF NOT EXISTS `show_map` TINYINT(1) DEFAULT 1",
                    "ADD COLUMN IF NOT EXISTS `map_lat` VARCHAR(30) DEFAULT '33.5731'",
                    "ADD COLUMN IF NOT EXISTS `map_lng` VARCHAR(30) DEFAULT '-7.5898'",
                    "ADD COLUMN IF NOT EXISTS `map_zoom` TINYINT DEFAULT 13",
                    "ADD COLUMN IF NOT EXISTS `map_label` VARCHAR(180) DEFAULT ''",
                    "ADD COLUMN IF NOT EXISTS `map_coverage_note` VARCHAR(255) DEFAULT ''",
                ];
                foreach ($alterCols as $ac) {
                    try { $conn->exec("ALTER TABLE `saas_site_settings` {$ac}"); } catch (Throwable $e2) {}
                }
            } catch (Throwable $e) {}
        }

        $defaults = [
            'tenant_id'         => $tenantId,
            'hero_eyebrow'      => 'Location Automobile Nouvelle Génération',
            'hero_title'        => 'Louez votre véhicule en toute élégance et sérénité.',
            'hero_subtitle'     => 'Véhicules récents, entretenus et assurés, réservation instantanée et livraison rapide dans nos agences.',
            'accent_color'      => '#1d4ed8',
            'default_theme'     => 'light',
            'whatsapp'          => '',
            'instagram'         => '',
            'facebook'          => '',
            'show_prices'       => 1,
            'show_agencies'     => 1,
            'allow_booking'     => 1,
            'show_map'          => 1,
            'map_lat'           => '33.5731',
            'map_lng'           => '-7.5898',
            'map_zoom'          => 13,
            'map_label'         => '',
            'map_coverage_note' => 'Livraison offerte à l\'aéroport, aux hôtels et en centre-ville dans un rayon de 25 km.',
        ];

        try {
            $st = $conn->prepare('SELECT * FROM saas_site_settings WHERE tenant_id = ? LIMIT 1');
            $st->execute([$tenantId]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            return $row ? array_merge($defaults, $row) : $defaults;
        } catch (Throwable $e) {
            return $defaults;
        }
    }
}

if (!function_exists('gp_saas_log')) {
    function gp_saas_log(PDO $conn, ?int $ownerId, ?int $tenantId, string $action, string $details): void
    {
        try {
            $st = $conn->prepare('INSERT INTO saas_audit_logs (owner_id, tenant_id, action, details) VALUES (?, ?, ?, ?)');
            $st->execute([$ownerId, $tenantId, $action, $details]);
        } catch (Throwable $e) {
            // Non-blocking
        }
    }
}
