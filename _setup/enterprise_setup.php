<?php
/**
 * Enterprise Plan Features Migration:
 * - Adds can_priority_support & can_exports_api to saas_plans (1 for Enterprise, 0 for Starter & Pro)
 * - Creates saas_tickets (Priority Support Tickets)
 * - Creates saas_api_keys (Enterprise REST API Keys)
 */
require_once dirname(__DIR__) . '/function/connection_BD/index.php';

foreach (['can_priority_support', 'can_exports_api'] as $col) {
    $exists = $conn->query("SHOW COLUMNS FROM saas_plans LIKE '{$col}'")->fetchColumn();
    if (!$exists) {
        $conn->exec("ALTER TABLE saas_plans ADD COLUMN `{$col}` TINYINT(1) NOT NULL DEFAULT 0");
        echo "+ Added saas_plans.{$col}\n";
    }
}

// Enforce exact plan feature matrix
$conn->exec("UPDATE saas_plans SET can_analytics=0, can_custom_roles=0, can_storefront=0, can_priority_support=0, can_exports_api=0 WHERE code='starter'");
$conn->exec("UPDATE saas_plans SET can_analytics=1, can_custom_roles=1, can_storefront=1, can_priority_support=0, can_exports_api=0 WHERE code='pro'");
$conn->exec("UPDATE saas_plans SET can_analytics=1, can_custom_roles=1, can_storefront=1, can_priority_support=1, can_exports_api=1 WHERE code='enterprise'");

// Priority Support Tickets table
$conn->exec("
    CREATE TABLE IF NOT EXISTS `saas_tickets` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `tenant_id` INT NOT NULL,
        `agent_id` INT NULL,
        `subject` VARCHAR(180) NOT NULL,
        `priority` ENUM('normal','high','urgent') NOT NULL DEFAULT 'high',
        `message` TEXT NOT NULL,
        `status` ENUM('open','in_progress','resolved') NOT NULL DEFAULT 'open',
        `owner_reply` TEXT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_tkt_tenant (`tenant_id`),
        INDEX idx_tkt_status (`status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Enterprise REST API Keys table
$conn->exec("
    CREATE TABLE IF NOT EXISTS `saas_api_keys` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `tenant_id` INT NOT NULL,
        `label` VARCHAR(100) NOT NULL,
        `api_key` VARCHAR(128) NOT NULL UNIQUE,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `last_used_at` DATETIME NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_key_tenant (`tenant_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

echo "Enterprise feature tables & plan flags ready!\n";
