<?php
/**
 * Observability Engine:
 * - W3C TraceContext / X-Request-Id / X-Trace-Id distributed tracing
 * - Structured JSONL logging with secret redaction
 * - Latency telemetry (sys_metrics) + Memory / GC housekeeping
 * - SLI / SLO / Error Budget & P50 / P95 / P99 Tail Latency calculation
 */

if (!defined('GP_REQ_START_NS')) {
    define('GP_REQ_START_NS', hrtime(true));
}

if (!function_exists('gp_trace_init')) {
    function gp_trace_init(): array
    {
        if (!empty($GLOBALS['GP_TRACE'])) {
            return $GLOBALS['GP_TRACE'];
        }

        $traceId = '';
        $parentSpan = '';

        // Parse W3C traceparent: 00-<32hex>-<16hex>-<2hex>
        $tp = $_SERVER['HTTP_TRACEPARENT'] ?? '';
        if (is_string($tp) && preg_match('/^[0-9a-f]{2}-([0-9a-f]{32})-([0-9a-f]{16})-[0-9a-f]{2}$/i', trim($tp), $m)) {
            $traceId = strtolower($m[1]);
            $parentSpan = strtolower($m[2]);
        }

        if ($traceId === '') {
            $reqIdHeader = $_SERVER['HTTP_X_REQUEST_ID'] ?? ($_SERVER['HTTP_X_TRACE_ID'] ?? '');
            if (is_string($reqIdHeader) && preg_match('/^[a-zA-Z0-9_-]{8,64}$/', $reqIdHeader)) {
                $traceId = $reqIdHeader;
            } else {
                $traceId = bin2hex(random_bytes(16));
            }
        }

        $spanId = bin2hex(random_bytes(8));
        $trace = [
            'trace_id'    => $traceId,
            'span_id'     => $spanId,
            'parent_span' => $parentSpan,
        ];
        $GLOBALS['GP_TRACE'] = $trace;

        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            header('X-Request-Id: ' . $traceId);
            header('X-Trace-Id: ' . $traceId);
            header('X-API-Version: ' . (function_exists('gp_env') ? gp_env('APP_VERSION', '1.2.0') : '1.2.0'));
        }

        return $trace;
    }
}

if (!function_exists('gp_redact_context')) {
    function gp_redact_context(array $ctx): array
    {
        $out = [];
        foreach ($ctx as $k => $v) {
            if (preg_match('/pass|secret|token|key|authorization|csrf|rib/i', (string)$k)) {
                $out[$k] = '[REDACTED]';
            } elseif (is_array($v)) {
                $out[$k] = gp_redact_context($v);
            } else {
                $out[$k] = $v;
            }
        }
        return $out;
    }
}

if (!function_exists('gp_log')) {
    function gp_log(string $level, string $event, array $context = []): void
    {
        $logDir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }
        $trace = gp_trace_init();
        $entry = [
            'ts'        => gmdate('Y-m-d\TH:i:s\Z'),
            'level'     => strtolower($level),
            'event'     => $event,
            'trace_id'  => $trace['trace_id'],
            'span_id'   => $trace['span_id'],
            'tenant_id' => !empty($_SESSION['tenant_id']) ? (int)$_SESSION['tenant_id'] : null,
            'route'     => PHP_SAPI === 'cli' ? ('cli:' . basename($_SERVER['argv'][0] ?? 'script')) : ($_SERVER['SCRIPT_NAME'] ?? ''),
            'context'   => gp_redact_context($context),
        ];
        $line = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
        @file_put_contents($logDir . '/app-' . gmdate('Y-m-d') . '.jsonl', $line, FILE_APPEND | LOCK_EX);
    }
}

if (!function_exists('gp_register_metrics_shutdown')) {
    function gp_register_metrics_shutdown(): void
    {
        static $registered = false;
        if ($registered || PHP_SAPI === 'cli') {
            return;
        }
        $registered = true;

        register_shutdown_function(function () {
            try {
                // Avoid extra DB writes on lightweight liveness probe or if $conn unavailable
                $probe = $_GET['probe'] ?? '';
                if ($probe === 'live') {
                    return;
                }
                $conn = $GLOBALS['conn'] ?? null;
                if (!$conn instanceof PDO) {
                    return;
                }

                $durationMs = round((hrtime(true) - GP_REQ_START_NS) / 1e6, 2);
                $route = basename((string)($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
                if (str_contains((string)($_SERVER['SCRIPT_NAME'] ?? ''), '/api/')) {
                    $route = 'api/' . $route;
                }
                $method = substr((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'), 0, 10);
                $status = (int)(http_response_code() ?: 200);
                $tenantId = !empty($_SESSION['tenant_id']) ? (int)$_SESSION['tenant_id'] : null;
                $traceId = $GLOBALS['GP_TRACE']['trace_id'] ?? null;

                $st = $conn->prepare("
                    INSERT INTO sys_metrics (route, method, status_code, duration_ms, tenant_id, trace_id)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $st->execute([$route, $method, $status, $durationMs, $tenantId, $traceId]);

                // Explicit GC hint on heavy requests (>32MB peak)
                if (memory_get_peak_usage(true) > 33554432) {
                    gc_collect_cycles();
                }
            } catch (Throwable $e) {
                // Never break response on telemetry failure
            }
        });
    }
}

if (!function_exists('gp_compute_sli_slo')) {
    function gp_compute_sli_slo(PDO $conn, int $hours = 24): array
    {
        $hours = max(1, min(720, $hours));
        $targetSlo = 99.9;

        try {
            $rows = $conn->query("
                SELECT status_code, duration_ms
                FROM sys_metrics
                WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL {$hours} HOUR)
                ORDER BY duration_ms ASC
            ")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [
                'window_hours' => $hours, 'total_requests' => 0, 'errors_5xx' => 0,
                'sli_availability' => 100.0, 'slo_target' => $targetSlo,
                'error_budget_remaining_pct' => 100.0,
                'p50_ms' => 0.0, 'p95_ms' => 0.0, 'p99_ms' => 0.0, 'avg_ms' => 0.0,
            ];
        }

        $total = count($rows);
        if ($total === 0) {
            return [
                'window_hours' => $hours, 'total_requests' => 0, 'errors_5xx' => 0,
                'sli_availability' => 100.0, 'slo_target' => $targetSlo,
                'error_budget_remaining_pct' => 100.0,
                'p50_ms' => 0.0, 'p95_ms' => 0.0, 'p99_ms' => 0.0, 'avg_ms' => 0.0,
            ];
        }

        $errors5xx = 0;
        $sum = 0.0;
        $latencies = [];
        foreach ($rows as $r) {
            $sc = (int)$r['status_code'];
            if ($sc >= 500) {
                $errors5xx++;
            }
            $d = (float)$r['duration_ms'];
            $latencies[] = $d;
            $sum += $d;
        }

        $availPct = round((($total - $errors5xx) / $total) * 100, 3);
        $allowedBad = max(1.0, $total * ((100.0 - $targetSlo) / 100.0));
        $budgetLeft = round(max(0.0, (1.0 - ($errors5xx / $allowedBad)) * 100.0), 1);

        $pct = function (array $sorted, float $p): float {
            $n = count($sorted);
            if ($n === 0) return 0.0;
            $idx = (int)ceil(($p / 100.0) * $n) - 1;
            $idx = max(0, min($n - 1, $idx));
            return round($sorted[$idx], 2);
        };

        return [
            'window_hours'               => $hours,
            'total_requests'             => $total,
            'errors_5xx'                 => $errors5xx,
            'sli_availability'           => $availPct,
            'slo_target'                 => $targetSlo,
            'error_budget_remaining_pct' => $budgetLeft,
            'p50_ms'                     => $pct($latencies, 50),
            'p95_ms'                     => $pct($latencies, 95),
            'p99_ms'                     => $pct($latencies, 99),
            'avg_ms'                     => round($sum / $total, 2),
        ];
    }
}
