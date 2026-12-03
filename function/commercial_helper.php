<?php
/**
 * SA Rent Car — Commercial Role, Exclusive Client Portfolio Ownership
 * & Atomic First-Come-First-Served Web Lead Claiming Helper
 */

if (!function_exists('gp_ensure_commercial_schema')) {
    function gp_ensure_commercial_schema(PDO $conn): void
    {
        static $done = false;
        if ($done) return;
        $done = true;

        $cols = [];
        try {
            foreach ($conn->query("SHOW COLUMNS FROM client")->fetchAll(PDO::FETCH_ASSOC) as $c) {
                $cols[$c['Field']] = true;
            }
        } catch (Throwable $e) {
            return;
        }

        $alters = [];
        if (empty($cols['owner_agent_id'])) {
            $alters[] = "ADD COLUMN owner_agent_id INT NULL DEFAULT NULL";
        }
        if (empty($cols['lead_source'])) {
            $alters[] = "ADD COLUMN lead_source VARCHAR(30) NOT NULL DEFAULT 'agency'";
        }
        if (empty($cols['claimed_at'])) {
            $alters[] = "ADD COLUMN claimed_at DATETIME NULL DEFAULT NULL";
        }
        if (empty($cols['web_created_at'])) {
            $alters[] = "ADD COLUMN web_created_at DATETIME NULL DEFAULT NULL";
        }
        if (!empty($alters)) {
            try {
                $conn->exec("ALTER TABLE client " . implode(', ', $alters));
            } catch (Throwable $e) {
            }
        }
    }
}

if (!function_exists('gp_is_commercial_role')) {
    function gp_is_commercial_role(?string $role): bool
    {
        return strcasecmp(trim((string)$role), 'Commercial') === 0;
    }
}

if (!function_exists('gp_current_agent_role')) {
    function gp_current_agent_role(PDO $conn, int $agentId): string
    {
        if ($agentId <= 0) return '';
        static $cache = [];
        if (isset($cache[$agentId])) return $cache[$agentId];
        try {
            $st = $conn->prepare("SELECT role FROM agent WHERE id = :id LIMIT 1");
            $st->execute([':id' => $agentId]);
            $cache[$agentId] = trim((string)($st->fetchColumn() ?: ''));
        } catch (Throwable $e) {
            $cache[$agentId] = '';
        }
        return $cache[$agentId];
    }
}

if (!function_exists('gp_can_access_client_record')) {
    /**
     * Enforces exclusive portfolio isolation for Commercials:
     * - Non-Commercials (Admin, Manager d'agence, Agent de comptoir) can access all tenant clients.
     * - A Commercial can ONLY access clients where owner_agent_id == his own agent_id.
     */
    function gp_can_access_client_record(PDO $conn, int $clientId, int $tenantId, int $agentId, ?string $role = null): bool
    {
        gp_ensure_commercial_schema($conn);
        $role = $role ?? gp_current_agent_role($conn, $agentId);
        if (!gp_is_commercial_role($role)) {
            return true;
        }
        $st = $conn->prepare("SELECT owner_agent_id FROM client WHERE id = :cid AND tenant_id = :t LIMIT 1");
        $st->execute([':cid' => $clientId, ':t' => $tenantId]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if (!$row) return false;
        return (int)($row['owner_agent_id'] ?? 0) === $agentId;
    }
}

if (!function_exists('gp_claim_web_lead')) {
    /**
     * Atomic First-Come, First-Served claim of a web-registered client.
     * Only the very first agent who executes this UPDATE succeeds (rowCount === 1).
     */
    function gp_claim_web_lead(PDO $conn, int $clientId, int $tenantId, int $agentId): array
    {
        gp_ensure_commercial_schema($conn);

        $st = $conn->prepare("
            UPDATE client
            SET owner_agent_id = :aid, claimed_at = NOW()
            WHERE id = :cid AND tenant_id = :t AND owner_agent_id IS NULL
        ");
        $st->execute([':aid' => $agentId, ':cid' => $clientId, ':t' => $tenantId]);

        if ($st->rowCount() === 1) {
            // Also mark any related public_booking_vouchers as seen
            try {
                $conn->prepare("UPDATE public_booking_vouchers SET is_seen = 1 WHERE client_id = :cid AND tenant_id = :t")
                    ->execute([':cid' => $clientId, ':t' => $tenantId]);
            } catch (Throwable $e) {
            }
            $cl = $conn->prepare("SELECT id, nom, prenom, tel, email FROM client WHERE id = :cid LIMIT 1");
            $cl->execute([':cid' => $clientId]);
            $clientRow = $cl->fetch(PDO::FETCH_ASSOC) ?: [];
            return [
                'ok'      => true,
                'claimed' => true,
                'client'  => $clientRow,
                'message' => 'Client pris en charge ! Il appartient maintenant exclusivement à votre portefeuille.',
            ];
        }

        // Already claimed by someone else (or does not exist)
        $chk = $conn->prepare("
            SELECT c.id, c.owner_agent_id, a.prenom, a.nom
            FROM client c
            LEFT JOIN agent a ON a.id = c.owner_agent_id
            WHERE c.id = :cid AND c.tenant_id = :t
            LIMIT 1
        ");
        $chk->execute([':cid' => $clientId, ':t' => $tenantId]);
        $info = $chk->fetch(PDO::FETCH_ASSOC);
        if (!$info) {
            return ['ok' => false, 'error' => 'Client introuvable.'];
        }
        $ownerName = trim(($info['prenom'] ?? '') . ' ' . ($info['nom'] ?? '')) ?: ('Agent #' . $info['owner_agent_id']);
        return [
            'ok'              => false,
            'already_claimed' => true,
            'claimed_by'      => $ownerName,
            'error'           => "Trop tard — ce client a déjà été pris en charge par $ownerName.",
        ];
    }
}
