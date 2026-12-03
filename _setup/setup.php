<?php
// One-shot local setup for GeoParc. Run:  C:\xampp\php\php.exe _setup\setup.php
$root = dirname(__DIR__);

// 1. Read the credentials exactly as written in the app (byte-for-byte)
$cfg = file_get_contents("$root/function/connection_BD/index.php");
preg_match('/\$database\s*=\s*"([^"]*)"/', $cfg, $db);
preg_match('/\$username\s*=\s*"([^"]*)"/', $cfg, $us);
preg_match('/\$password\s*=\s*"([^"]*)"/', $cfg, $pw);
[$dbName, $user, $pass] = [$db[1], $us[1], $pw[1]];
echo "DB=$dbName USER=$user\n";

// 2. Connect as XAMPP root (no password by default)
$m = new mysqli('localhost', 'root', '');
$m->set_charset('utf8');

// 3. Import schema + demo data
$m->multi_query(file_get_contents(__DIR__ . '/schema.sql'));
do { if ($r = $m->store_result()) $r->free(); } while ($m->more_results() && $m->next_result());
if ($m->errno) die("Schema error: {$m->error}\n");
echo "Schema imported.\n";

// 4. Create the application user with the same password as in the source
$u = $m->real_escape_string($user); $p = $m->real_escape_string($pass);
foreach (['localhost', '127.0.0.1'] as $h) {
    $m->query("DROP USER IF EXISTS '$u'@'$h'");
    $m->query("CREATE USER '$u'@'$h' IDENTIFIED BY '$p'") or die($m->error);
    $m->query("GRANT ALL PRIVILEGES ON `$dbName`.* TO '$u'@'$h'") or die($m->error);
}
$m->query('FLUSH PRIVILEGES');
echo "MySQL user created.\n";

// 5. Verify the app credentials work
$t = new mysqli('localhost', $user, $pass, $dbName);
echo "App connection OK, agents: " . $t->query('SELECT COUNT(*) c FROM agent')->fetch_assoc()['c'] . "\n";

// 6. Folders the app expects
@mkdir("$root/image/logo", 0777, true);
if (!file_exists("$root/image/logo/logo.png")) copy("$root/img/fav.png", "$root/image/logo/logo.png");
echo "Done.\n";
