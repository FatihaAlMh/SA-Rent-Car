<?php
require_once dirname(__DIR__) . '/function/config.php';

$host = gp_env('DB_HOST', 'localhost');
$db   = gp_env('DB_NAME', 'geopcwry_geoparc');
$user = gp_env('DB_USER', 'geopcwry_1');
$pass = gp_env('DB_PASS', '');

$root = new mysqli($host, 'root', '');
$root->set_charset('utf8mb4');

$u = $root->real_escape_string($user);
$p = $root->real_escape_string($pass);
foreach (['localhost', '127.0.0.1'] as $h) {
    $root->query("DROP USER IF EXISTS '$u'@'$h'");
    $root->query("CREATE USER '$u'@'$h' IDENTIFIED BY '$p'") or die($root->error);
    $root->query("GRANT ALL PRIVILEGES ON `$db`.* TO '$u'@'$h'") or die($root->error);
}
$root->query("FLUSH PRIVILEGES");

// Test app connection via function/connection_BD/index.php
require_once dirname(__DIR__) . '/function/connection_BD/index.php';

// Ensure admin@geoparc.com exists for immediate login (without touching real lasdonasonecars@gmail.com)
$stmt = $conn->prepare("SELECT id FROM agent WHERE email = ?");
$stmt->execute(['admin@geoparc.com']);
$existing = $stmt->fetch();

if (!$existing) {
    // Get first agency id
    $agId = $conn->query("SELECT id FROM agence ORDER BY id ASC LIMIT 1")->fetchColumn() ?: 1;
    $hash = password_hash('Admin@2026', PASSWORD_DEFAULT);
    $ins = $conn->prepare("INSERT INTO agent (nom, prenom, sexe, tel, email, pass, role, id_agence) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $ins->execute(['Admin', 'GeoParc', 'Homme', '+212 600 000 000', 'admin@geoparc.com', $hash, "Manager d'entreprise", $agId]);
    $newId = $conn->lastInsertId();

    $insRole = $conn->prepare("INSERT INTO role (code_agent, vehicule, categorie, reservation, client, agence, agent, entretien, devis, contrat, facture, parametre, statistique) VALUES (?, 'yes','yes','yes','yes','yes','yes','yes','yes','yes','yes','yes','yes')");
    $insRole->execute([$newId]);
    echo "Created admin@geoparc.com (id=$newId)\n";
} else {
    echo "admin@geoparc.com already exists (id={$existing['id']})\n";
}

echo "Connection OK! Vehicles=" . $conn->query("SELECT COUNT(*) FROM vehicule")->fetchColumn()
    . " Clients=" . $conn->query("SELECT COUNT(*) FROM client")->fetchColumn()
    . " Contracts=" . $conn->query("SELECT COUNT(*) FROM contrat")->fetchColumn() . "\n";
