<?php
/**
 * Concurrency, Locking & Idempotency Engine:
 * - Distributed Advisory Locks (GET_LOCK / RELEASE_LOCK)
 * - Deadlock & Lock-Wait Retry with Exponential Backoff + Jitter
 * - Optimistic Locking (`version = version + 1`)
 * - Request Idempotency Keys (`sys_idempotency_keys`)
 */

if (!function_exists('gp_with_distributed_lock')) {
    function gp_with_distributed_lock(PDO $conn, string $lockName, int $timeoutSec, callable $fn)
    {
        $safeLock = 'gp_' . substr(preg_replace('/[^a-zA-Z0-9_]/', '_', $lockName), 0, 56);
        $st = $conn->prepare('SELECT GET_LOCK(?, ?)');
        $st->execute([$safeLock, max(0, $timeoutSec)]);
        $acquired = (int)$st->fetchColumn();

        if ($acquired !== 1) {
            throw new RuntimeException('Ressource occupée, veuillez réessayer (verrou distribué).', 423);
        }

        try {
            return $fn();
        } finally {
            try {
                $rel = $conn->prepare('SELECT RELEASE_LOCK(?)');
                $rel->execute([$safeLock]);
            } catch (Throwable $e) {
                // Ignore cleanup failure
            }
        }
    }
}

if (!function_exists('gp_with_deadlock_retry')) {
    function gp_with_deadlock_retry(PDO $conn, callable $txFn, int $maxAttempts = 3)
    {
        $attempt = 0;
        while (true) {
            $attempt++;
            try {
                if (!$conn->inTransaction()) {
                    $conn->beginTransaction();
                }
                $result = $txFn($conn);
                if ($conn->inTransaction()) {
                    $conn->commit();
                }
                return $result;
            } catch (PDOException $e) {
                if ($conn->inTransaction()) {
                    $conn->rollBack();
                }
                $sqlState = (string)$e->getCode();
                $driverCode = (int)($e->errorInfo[1] ?? 0);
                $isTransient = ($sqlState === '40001' || $driverCode === 1213 || $driverCode === 1205);

                if (!$isTransient || $attempt >= $maxAttempts) {
                    throw $e;
                }
                // Exponential backoff + random jitter
                $sleepUs = ((1 << $attempt) * 25000) + random_int(1000, 15000);
                usleep($sleepUs);
            } catch (Throwable $e) {
                if ($conn->inTransaction()) {
                    $conn->rollBack();
                }
                throw $e;
            }
        }
    }
}

if (!function_exists('gp_optimistic_update')) {
    function gp_optimistic_update(PDO $conn, string $table, int $id, int $expectedVersion, array $columns): bool
    {
        $allowedTables = ['contrat', 'vehicule'];
        if (!in_array($table, $allowedTables, true) || empty($columns)) {
            throw new InvalidArgumentException('Invalid table or empty columns for optimistic update.');
        }
        $sets = [];
        $params = [':id' => $id, ':expected_version' => $expectedVersion];
        foreach ($columns as $col => $val) {
            if (!preg_match('/^[a-zA-Z0-9_]+$/', (string)$col)) {
                throw new InvalidArgumentException("Invalid column name: {$col}");
            }
            $sets[] = "`{$col}` = :c_{$col}";
            $params[":c_{$col}"] = $val;
        }
        $sets[] = "`version` = `version` + 1";
        $sql = "UPDATE `{$table}` SET " . implode(', ', $sets) . " WHERE `id` = :id AND `version` = :expected_version";
        $st = $conn->prepare($sql);
        $st->execute($params);
        return $st->rowCount() === 1;
    }
}

if (!function_exists('gp_get_idempotency_key')) {
    function gp_get_idempotency_key(): string
    {
        $raw = (string)($_SERVER['HTTP_IDEMPOTENCY_KEY'] ?? $_POST['_idempotency_key'] ?? '');
        $raw = trim($raw);
        if ($raw === '' || strlen($raw) > 120) {
            return '';
        }
        return preg_replace('/[^a-zA-Z0-9_.:-]/', '', $raw);
    }
}

if (!function_exists('gp_idempotency_check')) {
    function gp_idempotency_check(PDO $conn, int $tenantId, string $endpoint): ?array
    {
        $key = gp_get_idempotency_key();
        if ($key === '') {
            return null;
        }
        $scopedKey = substr($tenantId . ':' . $endpoint . ':' . $key, 0, 140);
        try {
            $st = $conn->prepare('SELECT status_code, response_body FROM sys_idempotency_keys WHERE idem_key = ? LIMIT 1');
            $st->execute([$scopedKey]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $body = json_decode((string)$row['response_body'], true);
                return [
                    'status_code' => (int)$row['status_code'],
                    'body'        => is_array($body) ? $body : ['ok' => true],
                ];
            }
        } catch (Throwable $e) {
            return null;
        }
        return null;
    }
}

if (!function_exists('gp_idempotency_store')) {
    function gp_idempotency_store(PDO $conn, int $tenantId, string $endpoint, int $statusCode, array $body): void
    {
        $key = gp_get_idempotency_key();
        if ($key === '') {
            return;
        }
        $scopedKey = substr($tenantId . ':' . $endpoint . ':' . $key, 0, 140);
        try {
            $st = $conn->prepare("
                INSERT IGNORE INTO sys_idempotency_keys (idem_key, tenant_id, endpoint, status_code, response_body)
                VALUES (?, ?, ?, ?, ?)
            ");
            $st->execute([$scopedKey, $tenantId, $endpoint, $statusCode, json_encode($body, JSON_UNESCAPED_UNICODE)]);
        } catch (Throwable $e) {
            // Non-blocking
        }
    }
}
