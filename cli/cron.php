<?php
/**
 * Scheduled Maintenance Cron Job
 * - Expires overdue tenant subscriptions automatically
 * - Prunes expired rate-limit buckets, old idempotency keys, old metrics (>30d), and old cache files
 * Usage: php cli/cron.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/saas.php';

$now = time();

// 1. Auto-expire overdue subscriptions
$expStmt = $conn->exec("
    UPDATE saas_tenants
    SET status = 'expired'
    WHERE status IN ('active', 'trial')
      AND subscription_end IS NOT NULL
      AND subscription_end < CURDATE()
");

// 2. Prune expired rate-limit buckets
$rlStmt = $conn->prepare('DELETE FROM sys_rate_limits WHERE reset_at < ?');
$rlStmt->execute([$now - 3600]);

// 3. Prune idempotency keys older than 7 days
$idemDel = $conn->exec('DELETE FROM sys_idempotency_keys WHERE created_at < DATE_SUB(NOW(), INTERVAL 7 DAY)');

// 4. Prune metrics older than 30 days & completed jobs older than 14 days
$metDel  = $conn->exec('DELETE FROM sys_metrics WHERE recorded_at < DATE_SUB(NOW(), INTERVAL 30 DAY)');
$jobDel  = $conn->exec("DELETE FROM sys_job_queue WHERE status = 'completed' AND created_at < DATE_SUB(NOW(), INTERVAL 14 DAY)");

// 5. Sweep stale cache files
$cacheCleared = 0;
foreach (glob(dirname(__DIR__) . '/storage/cache/t_*/*.json') ?: [] as $f) {
    $env = json_decode((string)@file_get_contents($f), true);
    if (!is_array($env) || ($env['exp'] ?? 0) < $now) {
        if (@unlink($f)) $cacheCleared++;
    }
}

$summary = [
    'expired_tenants'      => (int)$expStmt,
    'pruned_rate_limits'   => $rlStmt->rowCount(),
    'pruned_idempotency'   => (int)$idemDel,
    'pruned_metrics'       => (int)$metDel,
    'pruned_completed_jobs'=> (int)$jobDel,
    'swept_cache_files'    => $cacheCleared,
    'ran_at'               => gmdate('c'),
];

gp_log('info', 'cron_maintenance_completed', $summary);
echo json_encode($summary, JSON_PRETTY_PRINT) . "\n";
