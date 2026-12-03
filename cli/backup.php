<?php
/**
 * Disaster Recovery — Encrypted Backup Tool (AES-256-GCM + Gzip + SHA-256)
 * Usage: php cli/backup.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';

$backupDir = dirname(__DIR__) . '/storage/backups';
@mkdir($backupDir, 0770, true);

$dbName = gp_env('DB_NAME', 'geopcwry_geoparc');
$stamp  = gmdate('Ymd_His');
$dumpSql = '';

// Export schema + rows cleanly via PDO (works identically across Windows XAMPP, Linux, and Docker)
$dumpSql .= "-- GeoParc Encrypted Backup | DB={$dbName} | UTC=" . gmdate('c') . "\n";
$dumpSql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

$tables = $conn->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
foreach ($tables as $tbl) {
    $createRow = $conn->query("SHOW CREATE TABLE `{$tbl}`")->fetch(PDO::FETCH_NUM);
    if ($createRow && !empty($createRow[1])) {
        $dumpSql .= "DROP TABLE IF EXISTS `{$tbl}`;\n" . $createRow[1] . ";\n";
    }
    $rows = $conn->query("SELECT * FROM `{$tbl}`")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $vals = [];
        foreach ($r as $v) {
            $vals[] = ($v === null) ? 'NULL' : $conn->quote((string)$v);
        }
        $cols = implode('`,`', array_keys($r));
        $dumpSql .= "INSERT INTO `{$tbl}` (`{$cols}`) VALUES (" . implode(',', $vals) . ");\n";
    }
    $dumpSql .= "\n";
}
$dumpSql .= "SET FOREIGN_KEY_CHECKS=1;\n";

$gz  = gzencode($dumpSql, 6);
$enc = gp_encrypt((string)$gz);
$checksum = hash('sha256', $enc);

$outFile = "{$backupDir}/geoparc_{$stamp}.sql.gz.enc";
file_put_contents($outFile, $enc, LOCK_EX);
file_put_contents("{$outFile}.sha256", "{$checksum}  " . basename($outFile) . "\n");

// Verify decrypt round-trip integrity
$roundTrip = gp_decrypt((string)file_get_contents($outFile));
if ($roundTrip === null || gzdecode($roundTrip) === false) {
    fwrite(STDERR, "Backup integrity verification failed!\n");
    exit(1);
}

// Retain last 14 backups (DR retention policy)
$existing = glob("{$backupDir}/geoparc_*.sql.gz.enc") ?: [];
rsort($existing);
foreach (array_slice($existing, 14) as $old) {
    @unlink($old);
    @unlink($old . '.sha256');
}

$info = [
    'file'       => basename($outFile),
    'tables'     => count($tables),
    'raw_kb'     => round(strlen($dumpSql) / 1024, 1),
    'enc_kb'     => round(strlen($enc) / 1024, 1),
    'sha256'     => $checksum,
    'verified'   => true,
    'created_at' => gmdate('c'),
];
gp_log('info', 'backup_created', $info);
echo json_encode($info, JSON_PRETTY_PRINT) . "\n";
