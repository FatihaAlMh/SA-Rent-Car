<?php
/**
 * Observability Metrics Endpoint (Prometheus Exposition & JSON SLI/SLO)
 * Auth: SaaS Owner session OR Authorization: Bearer <METRICS_TOKEN>
 */
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();
require_once dirname(__DIR__) . '/function/connection_BD/index.php';

$authHeader = gp_get_auth_header();
$expectedTok = (string)gp_env('METRICS_TOKEN', '');
$bearerOk = false;
if ($expectedTok !== '' && preg_match('/^Bearer\s+(.+)$/i', trim($authHeader), $m)) {
    $bearerOk = hash_equals($expectedTok, trim($m[1]));
}

if (!gp_is_saas_owner() && !$bearerOk) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Forbidden: SaaS Owner session or METRICS_TOKEN required']);
    exit;
}

$sli = gp_compute_sli_slo($conn, 24);
$tenantsActive = (int)$conn->query("SELECT COUNT(*) FROM saas_tenants WHERE status='active'")->fetchColumn();
$queuePending  = (int)$conn->query("SELECT COUNT(*) FROM sys_job_queue WHERE status='pending'")->fetchColumn();
$dlqCount      = (int)$conn->query("SELECT COUNT(*) FROM sys_dead_letter_queue")->fetchColumn();

$format = strtolower((string)($_GET['format'] ?? 'json'));
if ($format === 'prometheus') {
    header('Content-Type: text/plain; version=0.0.4; charset=utf-8');
    echo "# HELP geoparc_http_requests_total Total tracked HTTP requests (24h)\n";
    echo "# TYPE geoparc_http_requests_total gauge\n";
    echo "geoparc_http_requests_total {$sli['total_requests']}\n";
    echo "# HELP geoparc_http_5xx_errors_total Total HTTP 5xx errors (24h)\n";
    echo "# TYPE geoparc_http_5xx_errors_total gauge\n";
    echo "geoparc_http_5xx_errors_total {$sli['errors_5xx']}\n";
    echo "# HELP geoparc_sli_availability_percent Availability SLI percent (24h)\n";
    echo "# TYPE geoparc_sli_availability_percent gauge\n";
    echo "geoparc_sli_availability_percent {$sli['sli_availability']}\n";
    echo "# HELP geoparc_error_budget_remaining_percent Remaining Error Budget percent\n";
    echo "# TYPE geoparc_error_budget_remaining_percent gauge\n";
    echo "geoparc_error_budget_remaining_percent {$sli['error_budget_remaining_pct']}\n";
    echo "# HELP geoparc_http_latency_ms Request latency percentiles in ms\n";
    echo "# TYPE geoparc_http_latency_ms gauge\n";
    echo "geoparc_http_latency_ms{quantile=\"0.50\"} {$sli['p50_ms']}\n";
    echo "geoparc_http_latency_ms{quantile=\"0.95\"} {$sli['p95_ms']}\n";
    echo "geoparc_http_latency_ms{quantile=\"0.99\"} {$sli['p99_ms']}\n";
    echo "# HELP geoparc_tenants_active Active SaaS tenants\n";
    echo "geoparc_tenants_active {$tenantsActive}\n";
    echo "# HELP geoparc_queue_pending Pending async queue jobs\n";
    echo "geoparc_queue_pending {$queuePending}\n";
    echo "# HELP geoparc_dlq_jobs Dead-letter queue jobs\n";
    echo "geoparc_dlq_jobs {$dlqCount}\n";
    exit;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'sli_slo'        => $sli,
    'tenants_active' => $tenantsActive,
    'queue_pending'  => $queuePending,
    'dlq_jobs'       => $dlqCount,
    'memory_mb'      => round(memory_get_peak_usage(true) / 1048576, 2),
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
