<?php
/**
 * GeoParc Schema Migration & Index Hardening Runner
 * Usage: php cli/migrate.php
 */
require_once dirname(__DIR__) . '/function/config.php';

function gp_ensure_env_secrets(string $envPath): void
{
    if (!file_exists($envPath)) {
        return;
    }
    $content = file_get_contents($envPath);
    $changed = false;

    if (!preg_match('/^APP_VERSION=/m', $content)) {
        $content = rtrim($content) . "\nAPP_VERSION=1.2.0\n";
        $changed = true;
    }
    if (!preg_match('/^APP_KEY=[a-f0-9]{32,}/mi', $content)) {
        $secret = bin2hex(random_bytes(32));
        $content = rtrim($content) . "\nAPP_KEY={$secret}\n";
        $_ENV['APP_KEY'] = $secret;
        $changed = true;
    }
    if (!preg_match('/^METRICS_TOKEN=/m', $content)) {
        $tok = bin2hex(random_bytes(24));
        $content = rtrim($content) . "\nMETRICS_TOKEN={$tok}\n";
        $_ENV['METRICS_TOKEN'] = $tok;
        $changed = true;
    }
    if ($changed) {
        file_put_contents($envPath, $content);
        echo "[env] Updated .env with APP_VERSION / APP_KEY / METRICS_TOKEN\n";
    }
}

function gp_run_migrations(?PDO $existingConn = null): array
{
    $root = dirname(__DIR__);
    gp_ensure_env_secrets($root . '/.env');

    if ($existingConn instanceof PDO) {
        $conn = $existingConn;
    } else {
        $host    = gp_env('DB_HOST', 'localhost');
        $dbName  = gp_env('DB_NAME', 'geopcwry_geoparc');
        $user    = gp_env('DB_USER', 'geopcwry_1');
        $pass    = gp_env('DB_PASS', '');
        $charset = gp_env('DB_CHARSET', 'utf8mb4');
        $conn = new PDO(
            "mysql:host={$host};dbname={$dbName};charset={$charset}",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => true,
            ]
        );
    }

    // Bootstrap schema_migrations table
    $conn->exec("
        CREATE TABLE IF NOT EXISTS `schema_migrations` (
            `version` VARCHAR(64) PRIMARY KEY,
            `description` VARCHAR(255) NOT NULL DEFAULT '',
            `checksum` VARCHAR(64) NOT NULL,
            `applied_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $applied = [];
    $rows = $conn->query("SELECT version, checksum FROM schema_migrations")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $applied[$r['version']] = $r['checksum'];
    }

    $files = glob($root . '/migrations/V*.sql') ?: [];
    sort($files);
    $report = ['applied' => [], 'skipped' => [], 'indexes' => [], 'columns' => []];

    foreach ($files as $file) {
        $base = basename($file, '.sql');
        $sql  = file_get_contents($file);
        $sum  = hash('sha256', $sql);

        if (isset($applied[$base])) {
            if ($applied[$base] !== $sum) {
                throw new RuntimeException("Migration checksum drift detected for {$base}");
            }
            $report['skipped'][] = $base;
            continue;
        }

        // Split statements cleanly on semicolons at end of line
        $stmts = preg_split('/;\s*(?:\r?\n|$)/', $sql);
        foreach ($stmts as $stmt) {
            $stmt = trim((string)$stmt);
            // Strip leading SQL comments
            $lines = array_filter(explode("\n", $stmt), fn($l) => !str_starts_with(trim($l), '--'));
            $clean = trim(implode("\n", $lines));
            if ($clean !== '') {
                $conn->exec($clean);
            }
        }

        $desc = preg_replace('/^V\d+__/', '', $base);
        $ins = $conn->prepare("INSERT INTO schema_migrations (version, description, checksum) VALUES (?, ?, ?)");
        $ins->execute([$base, str_replace('_', ' ', (string)$desc), $sum]);
        $report['applied'][] = $base;
    }

    // Idempotent composite index creation via information_schema.statistics
    $dbSchema = (string)$conn->query("SELECT DATABASE()")->fetchColumn();
    $compositeIndexes = [
        ['vehicule',      'idx_veh_tenant_etat',    '`tenant_id`, `etat_car`'],
        ['vehicule',      'idx_veh_tenant_assur',   '`tenant_id`, `assurance`'],
        ['vehicule',      'idx_veh_tenant_visite',  '`tenant_id`, `visit_tech`'],
        ['contrat',       'idx_ctr_tenant_dates',   '`tenant_id`, `date_livraison`, `date_reception`'],
        ['contrat',       'idx_ctr_tenant_retour',  '`tenant_id`, `km_retour`, `date_reception`'],
        ['client',        'idx_cli_tenant_email',   '`tenant_id`, `email`'],
        ['client',        'idx_cli_tenant_tel',     '`tenant_id`, `tel`'],
        ['agent',         'idx_agt_email',          '`email`'],
        ['saas_payments', 'idx_sp_status_paid',     '`status`, `paid_at`'],
    ];

    $chkIdx = $conn->prepare("
        SELECT COUNT(*) FROM information_schema.statistics
        WHERE table_schema = ? AND table_name = ? AND index_name = ?
    ");
    $chkTbl = $conn->prepare("
        SELECT COUNT(*) FROM information_schema.tables
        WHERE table_schema = ? AND table_name = ?
    ");

    foreach ($compositeIndexes as [$tbl, $idx, $cols]) {
        $chkTbl->execute([$dbSchema, $tbl]);
        if ((int)$chkTbl->fetchColumn() === 0) continue;

        $chkIdx->execute([$dbSchema, $tbl, $idx]);
        if ((int)$chkIdx->fetchColumn() === 0) {
            $conn->exec("ALTER TABLE `{$tbl}` ADD INDEX `{$idx}` ({$cols})");
            $report['indexes'][] = "{$tbl}.{$idx}";
        }
    }

    // Optimistic locking `version` column on `contrat` & `vehicule`
    foreach (['contrat', 'vehicule'] as $tbl) {
        $chkTbl->execute([$dbSchema, $tbl]);
        if ((int)$chkTbl->fetchColumn() === 0) continue;

        $col = $conn->query("SHOW COLUMNS FROM `{$tbl}` LIKE 'version'")->fetchColumn();
        if (!$col) {
            $conn->exec("ALTER TABLE `{$tbl}` ADD COLUMN `version` INT NOT NULL DEFAULT 1");
            $report['columns'][] = "{$tbl}.version";
        }
    }

    return $report;
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    try {
        $res = gp_run_migrations();
        echo "Migrations applied : " . (count($res['applied']) ? implode(', ', $res['applied']) : 'none') . "\n";
        echo "Migrations skipped : " . (count($res['skipped']) ? implode(', ', $res['skipped']) : 'none') . "\n";
        echo "Indexes added      : " . (count($res['indexes']) ? implode(', ', $res['indexes']) : 'none') . "\n";
        echo "Columns added      : " . (count($res['columns']) ? implode(', ', $res['columns']) : 'none') . "\n";
        echo "Migration complete.\n";
    } catch (Throwable $e) {
        fwrite(STDERR, "Migration error: " . $e->getMessage() . "\n");
        exit(1);
    }
}
