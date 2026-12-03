<?php
/**
 * Background Queue & Webhook Worker
 * Usage:
 *   php cli/worker.php --once     (process one batch and exit)
 *   php cli/worker.php --daemon   (long-running worker with memory cap & graceful shutdown)
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';

$once = in_array('--once', $argv ?? [], true) || !in_array('--daemon', $argv ?? [], true);
$maxCycles = 500;
$memLimitBytes = 64 * 1024 * 1024;
$running = true;

if (function_exists('pcntl_async_signals') && function_exists('pcntl_signal')) {
    pcntl_async_signals(true);
    pcntl_signal(SIGTERM, function () use (&$running) { $running = false; });
    pcntl_signal(SIGINT,  function () use (&$running) { $running = false; });
}

if ($once) {
    $res = gp_process_queue_batch($conn, 50);
    echo json_encode(['mode' => 'once', 'stats' => $res, 'time' => gmdate('c')]) . "\n";
    exit(0);
}

echo "[" . gmdate('c') . "] GeoParc queue worker started (daemon mode)...\n";
$cycle = 0;
while ($running && $cycle < $maxCycles) {
    $cycle++;
    $res = gp_process_queue_batch($conn, 25);
    if ($res['processed'] > 0) {
        echo "[" . gmdate('c') . "] Processed={$res['processed']} Completed={$res['completed']} Retried={$res['retried']} DLQ={$res['dlq']}\n";
    }
    if (memory_get_usage(true) > $memLimitBytes) {
        echo "[" . gmdate('c') . "] Memory cap reached — graceful restart exit.\n";
        gc_collect_cycles();
        break;
    }
    sleep($res['processed'] > 0 ? 1 : 3);
}
echo "[" . gmdate('c') . "] Worker exited cleanly.\n";
