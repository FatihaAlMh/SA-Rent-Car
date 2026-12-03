<?php
/**
 * Multi-Tenant Hardening Setup:
 * 1. Rename Tenant #1 "Lehna City Car" -> "GeoParc"
 * 2. Add real feature-flag columns to `saas_plans`
 * 3. Install BEFORE INSERT triggers using @gp_tenant_id so EVERY legacy INSERT
 *    automatically stamps the active tenant's ID!
 */
require_once dirname(__DIR__) . '/function/connection_BD/index.php';

echo "1. Renaming Lehna City Car -> GeoParc...\n";
$conn->exec("UPDATE compte SET nom_ste = 'GeoParc' WHERE tenant_id = 1 OR nom_ste LIKE '%Lehna%'");
$conn->exec("UPDATE saas_tenants SET name = 'GeoParc', slug = 'geoparc' WHERE id = 1");

echo "2. Adding feature entitlement columns to saas_plans...\n";
$featCols = [
    'can_analytics'    => 'TINYINT(1) NOT NULL DEFAULT 1',
    'can_custom_roles' => 'TINYINT(1) NOT NULL DEFAULT 1',
    'can_storefront'   => 'TINYINT(1) NOT NULL DEFAULT 1',
];
foreach ($featCols as $col => $def) {
    $exists = $conn->query("SHOW COLUMNS FROM saas_plans LIKE '{$col}'")->fetchColumn();
    if (!$exists) {
        $conn->exec("ALTER TABLE saas_plans ADD COLUMN `{$col}` {$def}");
        echo "  + Added saas_plans.{$col}\n";
    }
}
// Starter = core ERP only; Pro & Enterprise = full features
$conn->exec("UPDATE saas_plans SET can_analytics=0, can_custom_roles=0, can_storefront=0 WHERE code='starter'");
$conn->exec("UPDATE saas_plans SET can_analytics=1, can_custom_roles=1, can_storefront=1 WHERE code IN ('pro','enterprise')");

echo "3. Installing BEFORE INSERT tenant_id triggers...\n";
$tables = [
    'compte', 'agence', 'agent', 'vehicule', 'categorie', 'client',
    'contrat', 'devis', 'facture', 'reservation', 'reparation',
    'accidents', 'infraction', 'traites', 'assurance'
];
foreach ($tables as $tbl) {
    $chk = $conn->query("SHOW TABLES LIKE " . $conn->quote($tbl))->fetchColumn();
    if (!$chk) continue;
    $trg = "trg_{$tbl}_set_tenant";
    $conn->exec("DROP TRIGGER IF EXISTS `{$trg}`");
    $conn->exec("
        CREATE TRIGGER `{$trg}` BEFORE INSERT ON `{$tbl}`
        FOR EACH ROW
        BEGIN
            IF @gp_tenant_id IS NOT NULL AND @gp_tenant_id > 0 AND (NEW.tenant_id IS NULL OR NEW.tenant_id = 1) THEN
                SET NEW.tenant_id = @gp_tenant_id;
            END IF;
        END
    ");
    echo "  + Trigger {$trg} installed\n";
}

echo "Done!\n";
