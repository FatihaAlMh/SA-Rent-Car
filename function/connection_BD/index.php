<?php
require_once dirname(__DIR__) . '/config.php';

$servername  = gp_env('DB_HOST', 'localhost');
$readHost    = gp_env('DB_READ_HOST', '');
$database    = gp_env('DB_NAME', 'geopcwry_geoparc');
$username    = gp_env('DB_USER', 'geopcwry_1');
$password    = gp_env('DB_PASS', '');
$charset     = gp_env('DB_CHARSET', 'utf8mb4');
$dbTimeout   = max(1, (int)gp_env('DB_TIMEOUT', 5));
$dbPersist   = gp_env('DB_PERSISTENT', 'false') === 'true';

mysqli_report(MYSQLI_REPORT_OFF);

$bdd = mysqli_connect($servername, $username, $password, $database);
if (!$bdd) {
    http_response_code(500);
    die('Erreur de connexion à la base de données.');
}
mysqli_set_charset($bdd, $charset);

try {
    $conn = new PDO(
        "mysql:host={$servername};dbname={$database};charset={$charset}",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => $dbTimeout,
            PDO::ATTR_PERSISTENT         => $dbPersist,
        ]
    );
    $GLOBALS['conn'] = $conn;
} catch (PDOException $e) {
    http_response_code(500);
    die('Erreur PDO : connexion impossible.');
}

$con = $bdd;

if (!function_exists('gp_db_read')) {
    /**
     * Returns Read Replica PDO connection when DB_READ_HOST is configured,
     * falling back gracefully to Primary ($GLOBALS['conn']).
     */
    function gp_db_read(): PDO
    {
        static $readConn = null;
        if ($readConn instanceof PDO) {
            return $readConn;
        }
        $rHost = gp_env('DB_READ_HOST', '');
        if ($rHost !== '' && $rHost !== gp_env('DB_HOST', 'localhost')) {
            try {
                $db  = gp_env('DB_NAME', 'geopcwry_geoparc');
                $cs  = gp_env('DB_CHARSET', 'utf8mb4');
                $u   = gp_env('DB_USER', 'geopcwry_1');
                $p   = gp_env('DB_PASS', '');
                $to  = max(1, (int)gp_env('DB_TIMEOUT', 5));
                $readConn = new PDO("mysql:host={$rHost};dbname={$db};charset={$cs}", $u, $p, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    PDO::ATTR_TIMEOUT            => $to,
                ]);
                return $readConn;
            } catch (Throwable $e) {
                // Failover automatically to Primary if Read Replica is unreachable
            }
        }
        return $GLOBALS['conn'];
    }
}

// Stamp MySQL session variable @gp_tenant_id for automatic tenant_id BEFORE INSERT triggers
if (!empty($_SESSION['tenant_id']) && empty($_SESSION['saas_owner_only'])) {
    $__tid = (int)$_SESSION['tenant_id'];
    if ($__tid > 0) {
        @mysqli_query($bdd, "SET @gp_tenant_id = {$__tid}");
        try { $conn->exec("SET @gp_tenant_id = {$__tid}"); } catch (Throwable $e) {}
    }
}

// Load Core Production Engine (Tracing, Rate Limit, Cache, Locking, Queue, Crypto, Feature Flags)
$__coreBootstrap = dirname(__DIR__) . '/core/bootstrap.php';
if (is_file($__coreBootstrap)) {
    require_once $__coreBootstrap;
}
