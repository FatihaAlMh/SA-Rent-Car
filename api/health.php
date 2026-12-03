<?php
/**
 * Health Checks: Liveness & Readiness Probes
 * - GET /api/health.php?probe=live  -> Lightweight process check (no DB dependency)
 * - GET /api/health.php?probe=ready -> Deep dependency readiness (Primary DB, Read Replica, Cache, Disk, Queue/DLQ)
 */
require_once dirname(__DIR__) . '/function/config.php';
require_once dirname(__DIR__) . '/function/core/observability.php';
require_once dirname(__DIR__) . '/function/core/crypto_auth.php';

gp_trace_init();
gp_apply_security_headers();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

$probe = strtolower(trim((string)($_GET['probe'] ?? 'ready')));
$version = (string)gp_env('APP_VERSION', '1.2.0');

if ($probe === 'live') {
    echo json_encode([
        'status'  => 'alive',
        'probe'   => 'live',
        'version' => $version,
        'php'     => PHP_VERSION,
        'time'    => gmdate('c'),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';

$checks = [];
$healthy = true;

// 1. Primary DB
$t0 = hrtime(true);
try {
    $conn->query('SELECT 1')->fetchColumn();
    $checks['db_primary'] = ['ok' => true, 'latency_ms' => round((hrtime(true) - $t0) / 1e6, 2)];
} catch (Throwable $e) {
    $healthy = false;
    $checks['db_primary'] = ['ok' => false, 'error' => 'Database unreachable'];
}

// 2. Read Replica (falls back cleanly to Primary if unconfigured)
$t1 = hrtime(true);
try {
    gp_db_read()->query('SELECT 1')->fetchColumn();
    $checks['db_read'] = [
        'ok'         => true,
        'replica'    => gp_env('DB_READ_HOST', '') !== '',
        'latency_ms' => round((hrtime(true) - $t1) / 1e6, 2),
    ];
} catch (Throwable $e) {
    $checks['db_read'] = ['ok' => false];
}

// 3. Storage / Cache writability & Disk free
$storageDir = dirname(__DIR__) . '/storage';
$cacheDir   = $storageDir . '/cache';
@mkdir($cacheDir, 0775, true);
$writable = is_writable($cacheDir);
if (!$writable) {
    $healthy = false;
}
$freeMb = round((@disk_free_space(dirname(__DIR__)) ?: 0) / 1048576, 1);
$checks['storage'] = ['ok' => $writable, 'disk_free_mb' => $freeMb];

// 4. Queue lag & DLQ count
try {
    $pending = (int)$conn->query("SELECT COUNT(*) FROM sys_job_queue WHERE status='pending'")->fetchColumn();
    $dlq     = (int)$conn->query("SELECT COUNT(*) FROM sys_dead_letter_queue")->fetchColumn();
    $checks['queue'] = ['ok' => true, 'pending_jobs' => $pending, 'dlq_jobs' => $dlq];
} catch (Throwable $e) {
    $checks['queue'] = ['ok' => true, 'note' => 'Queue tables pending migration'];
}

http_response_code($healthy ? 200 : 503);
echo json_encode([
    'status'  => $healthy ? 'healthy' : 'degraded',
    'probe'   => 'ready',
    'version' => $version,
    'checks'  => $checks,
    'time'    => gmdate('c'),
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
