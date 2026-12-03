<?php
/**
 * Server-Sent Events (SSE) Live Telemetry Stream for SaaS Owner Console
 * Uses session_write_close() + short finite frame burst so single-threaded dev servers never block.
 */
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();

if (!gp_is_saas_owner()) {
    http_response_code(403);
    exit;
}
// Release session lock immediately so concurrent requests are never blocked!
session_write_close();

require_once dirname(__DIR__) . '/function/connection_BD/index.php';

if (!gp_flag_enabled($conn, 'realtime_sse', 1)) {
    http_response_code(503);
    exit;
}

header('Content-Type: text/event-stream; charset=utf-8');
header('Cache-Control: no-cache, no-store');
header('X-Accel-Buffering: no');

$sli = gp_compute_sli_slo($conn, 24);
$pending = (int)$conn->query("SELECT COUNT(*) FROM sys_job_queue WHERE status='pending'")->fetchColumn();
$dlq     = (int)$conn->query("SELECT COUNT(*) FROM sys_dead_letter_queue")->fetchColumn();

$payload = json_encode([
    'ts'            => gmdate('c'),
    'sli'           => $sli,
    'queue_pending' => $pending,
    'dlq_jobs'      => $dlq,
], JSON_UNESCAPED_UNICODE);

echo "retry: 10000\n";
echo "event: telemetry\n";
echo "id: " . time() . "\n";
echo "data: {$payload}\n\n";
@ob_flush();
@flush();
