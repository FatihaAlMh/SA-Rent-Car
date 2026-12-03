-- V001__production_engineering_core.sql
-- Versioned schema migration for production reliability, queues, observability, feature flags, and rate limiting.

CREATE TABLE IF NOT EXISTS `schema_migrations` (
    `version` VARCHAR(64) PRIMARY KEY,
    `description` VARCHAR(255) NOT NULL DEFAULT '',
    `checksum` VARCHAR(64) NOT NULL,
    `applied_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sys_rate_limits` (
    `bucket_key` VARCHAR(160) PRIMARY KEY,
    `hits` INT NOT NULL DEFAULT 1,
    `reset_at` BIGINT NOT NULL,
    INDEX `idx_rl_reset` (`reset_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sys_idempotency_keys` (
    `idem_key` VARCHAR(140) PRIMARY KEY,
    `tenant_id` INT NOT NULL DEFAULT 1,
    `endpoint` VARCHAR(100) NOT NULL,
    `status_code` INT NOT NULL DEFAULT 200,
    `response_body` MEDIUMTEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_idem_created` (`created_at`),
    INDEX `idx_idem_tenant` (`tenant_id`, `endpoint`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sys_job_queue` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `tenant_id` INT NOT NULL DEFAULT 1,
    `topic` VARCHAR(80) NOT NULL,
    `payload` JSON NOT NULL,
    `status` ENUM('pending','processing','completed','failed') NOT NULL DEFAULT 'pending',
    `attempts` INT NOT NULL DEFAULT 0,
    `max_attempts` INT NOT NULL DEFAULT 5,
    `available_at` DATETIME NOT NULL,
    `locked_by` VARCHAR(64) NULL,
    `last_error` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_jobs_poll` (`status`, `available_at`),
    INDEX `idx_jobs_tenant` (`tenant_id`, `topic`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sys_dead_letter_queue` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `original_job_id` BIGINT NOT NULL,
    `tenant_id` INT NOT NULL DEFAULT 1,
    `topic` VARCHAR(80) NOT NULL,
    `payload` JSON NOT NULL,
    `attempts` INT NOT NULL,
    `error_reason` TEXT,
    `failed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_dlq_tenant` (`tenant_id`),
    INDEX `idx_dlq_failed` (`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sys_webhooks` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `tenant_id` INT NOT NULL,
    `event_topic` VARCHAR(80) NOT NULL,
    `target_url` VARCHAR(500) NOT NULL,
    `secret_enc` TEXT NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `failure_count` INT NOT NULL DEFAULT 0,
    `circuit_open_until` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_wh_tenant_topic` (`tenant_id`, `event_topic`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sys_feature_flags` (
    `flag_key` VARCHAR(80) PRIMARY KEY,
    `description` VARCHAR(255) DEFAULT '',
    `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
    `rollout_pct` TINYINT UNSIGNED NOT NULL DEFAULT 100,
    `allowed_tenants` VARCHAR(255) DEFAULT '',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sys_metrics` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `route` VARCHAR(120) NOT NULL,
    `method` VARCHAR(10) NOT NULL,
    `status_code` SMALLINT NOT NULL,
    `duration_ms` DECIMAL(10,2) NOT NULL,
    `tenant_id` INT NULL,
    `trace_id` VARCHAR(64) NULL,
    `recorded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_metrics_rec` (`recorded_at`),
    INDEX `idx_metrics_route` (`route`, `recorded_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `sys_feature_flags` (`flag_key`, `description`, `is_enabled`, `rollout_pct`, `allowed_tenants`) VALUES
    ('realtime_sse',       'Flux télémétrie temps réel Server-Sent Events (Console SaaS)', 1, 100, ''),
    ('strict_waf',         'Inspection applicative WAF (null-byte, wrappers PHP, traversal)', 1, 100, ''),
    ('webhook_dispatch',   'Distribution asynchrone des événements vers webhooks clients', 1, 100, ''),
    ('edge_cache_headers', 'En-têtes CDN / Edge Cache-Control & ETag sur vitrines publiques', 1, 100, '');
