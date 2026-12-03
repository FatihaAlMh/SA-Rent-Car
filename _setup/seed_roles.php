<?php
/**
 * Idempotent Seeder for the 4 Production Roles & Demo Accounts
 * Run: C:\xampp\php\php.exe d:\location\_setup\seed_roles.php
 */
require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/rbac.php';

$agencies = $conn->query('SELECT id FROM agence ORDER BY id ASC')->fetchAll(PDO::FETCH_COLUMN);
$ag1 = (int)($agencies[0] ?? 1);
$ag2 = (int)($agencies[1] ?? $ag1);
$ag3 = (int)($agencies[2] ?? $ag1);

$accounts = [
    [
        'nom' => 'Admin', 'prenom' => 'GeoParc', 'sexe' => 'Homme',
        'tel' => '+212 600 000 001', 'email' => 'admin@geoparc.com',
        'pass' => 'Admin@2026', 'role' => "Manager d'entreprise", 'id_agence' => $ag1,
    ],
    [
        'nom' => 'Bennani', 'prenom' => 'Karim', 'sexe' => 'Homme',
        'tel' => '+212 600 000 002', 'email' => 'manager@geoparc.com',
        'pass' => 'Manager@2026', 'role' => "Manager d'agence", 'id_agence' => $ag2,
    ],
    [
        'nom' => 'Idrissi', 'prenom' => 'Salma', 'sexe' => 'Femme',
        'tel' => '+212 600 000 003', 'email' => 'comptoir@geoparc.com',
        'pass' => 'Comptoir@2026', 'role' => 'Agent de comptoir', 'id_agence' => $ag1,
    ],
    [
        'nom' => 'Tazi', 'prenom' => 'Youssef', 'sexe' => 'Homme',
        'tel' => '+212 600 000 004', 'email' => 'parc@geoparc.com',
        'pass' => 'Parc@2026', 'role' => 'Responsable Parc', 'id_agence' => $ag3,
    ],
];

foreach ($accounts as $acc) {
    $st = $conn->prepare('SELECT id FROM agent WHERE email = ? LIMIT 1');
    $st->execute([$acc['email']]);
    $id = $st->fetchColumn();

    if ($id) {
        $upd = $conn->prepare('UPDATE agent SET role = ?, id_agence = ? WHERE id = ?');
        $upd->execute([$acc['role'], $acc['id_agence'], $id]);
        gp_apply_role_preset($conn, (int)$id, $acc['role']);
        echo "Updated  [{$acc['role']}] {$acc['email']} (id=$id)\n";
    } else {
        $ins = $conn->prepare('INSERT INTO agent (nom, prenom, sexe, tel, email, pass, role, id_agence) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $ins->execute([
            $acc['nom'], $acc['prenom'], $acc['sexe'], $acc['tel'],
            $acc['email'], password_hash($acc['pass'], PASSWORD_DEFAULT),
            $acc['role'], $acc['id_agence'],
        ]);
        $newId = (int)$conn->lastInsertId();
        gp_apply_role_preset($conn, $newId, $acc['role']);
        echo "Created  [{$acc['role']}] {$acc['email']} (id=$newId)\n";
    }
}

echo "\nCurrent agents & roles:\n";
$rows = $conn->query('SELECT a.id, a.email, a.role, r.vehicule, r.client, r.contrat, r.facture, r.entretien, r.statistique, r.agent, r.parametre FROM agent a LEFT JOIN role r ON r.code_agent = a.id ORDER BY a.id ASC')->fetchAll();
foreach ($rows as $r) {
    echo sprintf(
        "#%-2d %-28s | %-21s | veh=%-3s cli=%-3s ctr=%-3s fac=%-3s ent=%-3s sta=%-3s agt=%-3s par=%-3s\n",
        $r['id'], $r['email'], $r['role'],
        $r['vehicule'], $r['client'], $r['contrat'], $r['facture'],
        $r['entretien'], $r['statistique'], $r['agent'], $r['parametre']
    );
}
