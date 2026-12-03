<?php
/**
 * Event-Driven Architecture, Pub/Sub Message Queue, Dead Letter Queue & Saga Pattern
 */

if (!function_exists('gp_publish_event')) {
    function gp_publish_event(PDO $conn, int $tenantId, string $topic, array $payload): int
    {
        try {
            $eventEnvelope = [
                'event_id'   => bin2hex(random_bytes(12)),
                'topic'      => $topic,
                'tenant_id'  => $tenantId,
                'occurred_at'=> gmdate('Y-m-d\TH:i:s\Z'),
                'trace_id'   => $GLOBALS['GP_TRACE']['trace_id'] ?? null,
                'data'       => $payload,
            ];

            // 1. Enqueue main domain event
            $ins = $conn->prepare("
                INSERT INTO sys_job_queue (tenant_id, topic, payload, status, attempts, max_attempts, available_at)
                VALUES (?, ?, ?, 'pending', 0, 5, NOW())
            ");
            $ins->execute([$tenantId, $topic, json_encode($eventEnvelope, JSON_UNESCAPED_UNICODE)]);
            $jobId = (int)$conn->lastInsertId();

            // 2. Fan-out Pub/Sub to matching active tenant webhooks (if enabled)
            $dispatchEnabled = !function_exists('gp_flag_enabled') || gp_flag_enabled($conn, 'webhook_dispatch', $tenantId);
            if ($dispatchEnabled) {
                $whStmt = $conn->prepare("
                    SELECT id FROM sys_webhooks
                    WHERE tenant_id = ? AND is_active = 1
                      AND (event_topic = ? OR event_topic = '*')
                      AND (circuit_open_until IS NULL OR circuit_open_until <= NOW())
                ");
                $whStmt->execute([$tenantId, $topic]);
                foreach ($whStmt->fetchAll(PDO::FETCH_COLUMN) as $whId) {
                    $whPayload = array_merge($eventEnvelope, ['webhook_id' => (int)$whId]);
                    $conn->prepare("
                        INSERT INTO sys_job_queue (tenant_id, topic, payload, status, attempts, max_attempts, available_at)
                        VALUES (?, 'webhook.deliver', ?, 'pending', 0, 5, NOW())
                    ")->execute([$tenantId, json_encode($whPayload, JSON_UNESCAPED_UNICODE)]);
                }
            }
            return $jobId;
        } catch (Throwable $e) {
            return 0;
        }
    }
}

if (!function_exists('gp_process_queue_batch')) {
    function gp_process_queue_batch(PDO $conn, int $batchSize = 20): array
    {
        $workerId = gethostname() . ':' . getmypid();
        $stats = ['processed' => 0, 'completed' => 0, 'retried' => 0, 'dlq' => 0];

        $sel = $conn->prepare("
            SELECT * FROM sys_job_queue
            WHERE status = 'pending' AND available_at <= NOW()
            ORDER BY id ASC
            LIMIT " . max(1, min(100, $batchSize))
        );
        $sel->execute();
        $jobs = $sel->fetchAll(PDO::FETCH_ASSOC);

        foreach ($jobs as $job) {
            $jobId = (int)$job['id'];
            // Atomic claim so multiple workers don't race
            $claim = $conn->prepare("
                UPDATE sys_job_queue
                SET status = 'processing', locked_by = ?, attempts = attempts + 1
                WHERE id = ? AND status = 'pending'
            ");
            $claim->execute([$workerId, $jobId]);
            if ($claim->rowCount() !== 1) {
                continue;
            }

            $stats['processed']++;
            $attempts    = (int)$job['attempts'] + 1;
            $maxAttempts = (int)$job['max_attempts'];
            $payload     = json_decode((string)$job['payload'], true) ?: [];
            $errorMsg    = '';
            $success     = false;

            try {
                if ($job['topic'] === 'webhook.deliver') {
                    $whId = (int)($payload['webhook_id'] ?? 0);
                    $whSt = $conn->prepare('SELECT * FROM sys_webhooks WHERE id = ? AND is_active = 1 LIMIT 1');
                    $whSt->execute([$whId]);
                    $whRow = $whSt->fetch(PDO::FETCH_ASSOC);
                    if (!$whRow) {
                        $success = true; // Webhook removed/disabled
                    } else {
                        $res = gp_safe_http_post($conn, $whRow, $payload);
                        $success = $res['ok'];
                        $errorMsg = $res['error'];
                    }
                } else {
                    // Domain event handler (structured event log & metric confirmation)
                    if (function_exists('gp_log')) {
                        gp_log('info', 'event_consumed_' . $job['topic'], [
                            'job_id'    => $jobId,
                            'tenant_id' => (int)$job['tenant_id'],
                            'event_id'  => $payload['event_id'] ?? null,
                        ]);
                    }
                    $success = true;
                }
            } catch (Throwable $e) {
                $success = false;
                $errorMsg = $e->getMessage();
            }

            if ($success) {
                $conn->prepare("UPDATE sys_job_queue SET status = 'completed', locked_by = NULL WHERE id = ?")->execute([$jobId]);
                $stats['completed']++;
            } elseif ($attempts >= $maxAttempts) {
                // Move permanently failed job to Dead Letter Queue (DLQ)
                $conn->beginTransaction();
                $conn->prepare("
                    INSERT INTO sys_dead_letter_queue (original_job_id, tenant_id, topic, payload, attempts, error_reason)
                    VALUES (?, ?, ?, ?, ?, ?)
                ")->execute([$jobId, (int)$job['tenant_id'], $job['topic'], $job['payload'], $attempts, $errorMsg]);
                $conn->prepare("UPDATE sys_job_queue SET status = 'failed', locked_by = NULL, last_error = ? WHERE id = ?")
                     ->execute([$errorMsg, $jobId]);
                $conn->commit();
                $stats['dlq']++;
            } else {
                // Exponential backoff retry: 30s, 60s, 120s, 240s...
                $delaySec = (int)(pow(2, $attempts) * 15);
                $conn->prepare("
                    UPDATE sys_job_queue
                    SET status = 'pending', locked_by = NULL, last_error = ?, available_at = DATE_ADD(NOW(), INTERVAL ? SECOND)
                    WHERE id = ?
                ")->execute([$errorMsg, $delaySec, $jobId]);
                $stats['retried']++;
            }
        }

        return $stats;
    }
}

if (!function_exists('gp_run_saga')) {
    /**
     * Orchestrates multi-step Saga transactions with reverse compensation on failure.
     * Each step: ['name' => string, 'do' => callable, 'compensate' => callable]
     */
    function gp_run_saga(array $steps): array
    {
        $completed = [];
        $outputs   = [];
        try {
            foreach ($steps as $step) {
                $res = ($step['do'])($outputs);
                $completed[] = ['step' => $step, 'result' => $res];
                if (!empty($step['name'])) {
                    $outputs[$step['name']] = $res;
                }
            }
            return ['ok' => true, 'outputs' => $outputs];
        } catch (Throwable $e) {
            foreach (array_reverse($completed) as $done) {
                if (!empty($done['step']['compensate']) && is_callable($done['step']['compensate'])) {
                    try {
                        ($done['step']['compensate'])($done['result']);
                    } catch (Throwable $compErr) {
                        if (function_exists('gp_log')) {
                            gp_log('error', 'saga_compensation_failed', ['error' => $compErr->getMessage()]);
                        }
                    }
                }
            }
            throw $e;
        }
    }
}
