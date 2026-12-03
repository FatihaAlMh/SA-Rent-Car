<?php
/**
 * Idempotent SaaS Multi-Tenant Migration & Seeder
 * Run: C:\xampp\php\php.exe d:\location\_setup\saas_migration.php
 */
require_once dirname(__DIR__) . '/function/connection_BD/index.php';

echo "Starting GeoParc SaaS Multi-Tenant Migration...\n";

// 1. SaaS Owners table
$conn->exec("
    CREATE TABLE IF NOT EXISTS `saas_owners` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(120) NOT NULL,
        `email` VARCHAR(150) NOT NULL UNIQUE,
        `pass` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// 2. SaaS Subscription Plans
$conn->exec("
    CREATE TABLE IF NOT EXISTS `saas_plans` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `code` VARCHAR(50) NOT NULL UNIQUE,
        `name` VARCHAR(100) NOT NULL,
        `description` VARCHAR(255) DEFAULT '',
        `price_monthly` DECIMAL(10,2) NOT NULL DEFAULT 0,
        `price_yearly` DECIMAL(10,2) NOT NULL DEFAULT 0,
        `max_vehicles` INT NOT NULL DEFAULT 20 COMMENT '-1 = unlimited',
        `max_users` INT NOT NULL DEFAULT 5 COMMENT '-1 = unlimited',
        `max_agencies` INT NOT NULL DEFAULT 2 COMMENT '-1 = unlimited',
        `features` TEXT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// 3. SaaS Tenants (Rental Companies)
$conn->exec("
    CREATE TABLE IF NOT EXISTS `saas_tenants` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(150) NOT NULL,
        `slug` VARCHAR(100) NOT NULL UNIQUE,
        `owner_name` VARCHAR(120) DEFAULT '',
        `email` VARCHAR(150) DEFAULT '',
        `phone` VARCHAR(60) DEFAULT '',
        `city` VARCHAR(100) DEFAULT '',
        `status` ENUM('active','trial','suspended','expired') NOT NULL DEFAULT 'active',
        `plan_id` INT NOT NULL DEFAULT 1,
        `billing_cycle` ENUM('monthly','yearly') NOT NULL DEFAULT 'monthly',
        `subscription_start` DATE NULL,
        `subscription_end` DATE NULL,
        `notes` TEXT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_tenant_status (`status`),
        INDEX idx_tenant_plan (`plan_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// 4. SaaS Subscription Payments
$conn->exec("
    CREATE TABLE IF NOT EXISTS `saas_payments` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `tenant_id` INT NOT NULL,
        `plan_id` INT NOT NULL,
        `amount` DECIMAL(10,2) NOT NULL DEFAULT 0,
        `currency` VARCHAR(10) NOT NULL DEFAULT 'MAD',
        `billing_cycle` ENUM('monthly','yearly') NOT NULL DEFAULT 'monthly',
        `period_start` DATE NULL,
        `period_end` DATE NULL,
        `payment_method` VARCHAR(50) DEFAULT 'Virement',
        `status` ENUM('paid','pending','failed') NOT NULL DEFAULT 'paid',
        `reference` VARCHAR(100) DEFAULT '',
        `notes` VARCHAR(255) DEFAULT '',
        `paid_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_pay_tenant (`tenant_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// 5. SaaS Audit Logs
$conn->exec("
    CREATE TABLE IF NOT EXISTS `saas_audit_logs` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `owner_id` INT NULL,
        `tenant_id` INT NULL,
        `action` VARCHAR(100) NOT NULL,
        `details` TEXT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_audit_created (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// 6. Add tenant_id column to existing business tables (default = 1 for Lehna City Car)
$tenantTables = [
    'compte', 'agence', 'agent', 'vehicule', 'categorie', 'client',
    'contrat', 'devis', 'facture', 'reservation', 'reparation',
    'accidents', 'infraction', 'traites', 'assurance'
];

foreach ($tenantTables as $tbl) {
    $chkTable = $conn->query("SHOW TABLES LIKE " . $conn->quote($tbl))->fetchColumn();
    if (!$chkTable) continue;

    $chkCol = $conn->query("SHOW COLUMNS FROM `{$tbl}` LIKE 'tenant_id'")->fetchColumn();
    if (!$chkCol) {
        $conn->exec("ALTER TABLE `{$tbl}` ADD COLUMN `tenant_id` INT NOT NULL DEFAULT 1, ADD INDEX `idx_{$tbl}_tenant` (`tenant_id`)");
        echo "  + Added tenant_id to `{$tbl}`\n";
    }
}

// 7. Seed default SaaS Plans
$planCount = (int)$conn->query('SELECT COUNT(*) FROM saas_plans')->fetchColumn();
if ($planCount === 0) {
    $insPlan = $conn->prepare("
        INSERT INTO saas_plans (code, name, description, price_monthly, price_yearly, max_vehicles, max_users, max_agencies, features)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $plans = [
        ['starter',    'Starter',             'Idéal pour petites agences indépendantes', 490,  4900,  15,  3,  1, "Jusqu'à 15 véhicules\n3 utilisateurs\n1 agence\nContrats & Factures PDF\nAlertes entretien"],
        ['pro',        'Business Pro',        'Pour agences en croissance multi-sites',   990,  9900,  60,  15, 5, "Jusqu'à 60 véhicules\n15 utilisateurs & RBAC\n5 agences\nAnalytics & ROI Flotte\nSite vitrine réservation"],
        ['enterprise', 'Enterprise Illimité', 'Flottes majeures & groupes multi-villes',  1990, 19900, -1,  -1, -1, "Véhicules illimités\nUtilisateurs & rôles illimités\nAgences illimitées\nSupport prioritaire\nExports avancés & API"],
    ];
    foreach ($plans as $p) {
        $insPlan->execute($p);
    }
    echo "  + Seeded 3 SaaS subscription plans.\n";
}

// 8. Seed Default SaaS Owner account (owner@geoparc.saas / Owner@2026)
$ownerExists = $conn->prepare('SELECT id FROM saas_owners WHERE email = ? LIMIT 1');
$ownerExists->execute(['owner@geoparc.saas']);
if (!$ownerExists->fetchColumn()) {
    $insOwner = $conn->prepare('INSERT INTO saas_owners (name, email, pass) VALUES (?, ?, ?)');
    $insOwner->execute(['SaaS Owner', 'owner@geoparc.saas', password_hash('Owner@2026', PASSWORD_DEFAULT)]);
    echo "  + Seeded SaaS Owner: owner@geoparc.saas / Owner@2026\n";
}

// 9. Register Existing Company (Lehna City Car) as Tenant #1
$t1Exists = (int)$conn->query('SELECT COUNT(*) FROM saas_tenants WHERE id = 1')->fetchColumn();
if ($t1Exists === 0) {
    $comp = $conn->query('SELECT nom_ste, nom_repre, prenom_repre, email, tel, ville FROM compte ORDER BY id ASC LIMIT 1')->fetch(PDO::FETCH_ASSOC) ?: [];
    $proPlanId = (int)$conn->query("SELECT id FROM saas_plans WHERE code='pro' LIMIT 1")->fetchColumn() ?: 2;

    $insT1 = $conn->prepare("
        INSERT INTO saas_tenants (id, name, slug, owner_name, email, phone, city, status, plan_id, billing_cycle, subscription_start, subscription_end, notes)
        VALUES (1, ?, 'lehna-city-car', ?, ?, ?, ?, 'active', ?, 'yearly', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 YEAR), 'Tenant principal migré avec données réelles')
    ");
    $insT1->execute([
        $comp['nom_ste'] ?: 'Lehna City Car',
        trim(($comp['nom_repre'] ?? '') . ' ' . ($comp['prenom_repre'] ?? '')) ?: 'Direction',
        $comp['email'] ?: 'lasdonasonecars@gmail.com',
        $comp['tel'] ?: '+212 600 000 000',
        $comp['ville'] ?: 'Maroc',
        $proPlanId,
    ]);

    // Initial payment entry for Tenant #1
    $conn->prepare("
        INSERT INTO saas_payments (tenant_id, plan_id, amount, currency, billing_cycle, period_start, period_end, payment_method, status, reference, notes)
        VALUES (1, ?, 9900, 'MAD', 'yearly', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 YEAR), 'Virement', 'paid', 'INV-SAAS-0001', 'Abonnement annuel Business Pro')
    ")->execute([$proPlanId]);

    $conn->prepare("INSERT INTO saas_audit_logs (owner_id, tenant_id, action, details) VALUES (1, 1, 'tenant_migrated', 'Tenant #1 Lehna City Car enregistré sur le plan Business Pro')")->execute();
    echo "  + Registered Tenant #1: Lehna City Car (Business Pro)\n";
}

echo "SaaS Migration complete!\n";
