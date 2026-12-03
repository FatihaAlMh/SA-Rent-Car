<?php
require_once dirname(__DIR__) . '/function/security.php';
gp_start_session();

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['id_Gbutkm'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/saas.php';
require_once dirname(__DIR__) . '/function/rbac.php';
gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);
$tid = gp_tenant_id();

$q = trim((string)($_GET['q'] ?? ''));
if (mb_strlen($q) < 2) {
    echo json_encode(['vehicules' => [], 'clients' => [], 'contrats' => [], 'factures' => []]);
    exit;
}

$like = '%' . $q . '%';
$result = [
    'vehicules' => [],
    'clients'   => [],
    'contrats'  => [],
    'factures'  => [],
];

// 1. Vehicles
if (gp_can('vehicule')) {
    $st = $conn->prepare("
        SELECT id, matricule, marque, modele, Carburant, prix_jour, etat_car
        FROM vehicule
        WHERE tenant_id = ? AND (matricule LIKE ? OR marque LIKE ? OR modele LIKE ?)
        ORDER BY id DESC LIMIT 6
    ");
    $st->execute([$tid, $like, $like, $like]);
    foreach ($st->fetchAll() as $v) {
        $result['vehicules'][] = [
            'title'    => $v['marque'] . ' ' . $v['modele'],
            'subtitle' => strtoupper((string)$v['matricule']) . ' · ' . $v['Carburant'],
            'badge'    => $v['etat_car'] ?: 'Park',
            'url'      => 'details_car.php?idcar=' . (int)$v['id'],
        ];
    }
}

// 2. Clients
if (gp_can('client')) {
    $st = $conn->prepare("
        SELECT id, nom, prenom, cin, tel, nom_ste_client, type
        FROM client
        WHERE tenant_id = ? AND (nom LIKE ? OR prenom LIKE ? OR cin LIKE ? OR tel LIKE ? OR nom_ste_client LIKE ?)
        ORDER BY id DESC LIMIT 6
    ");
    $st->execute([$tid, $like, $like, $like, $like, $like]);
    foreach ($st->fetchAll() as $c) {
        $name = trim(($c['nom'] ?? '') . ' ' . ($c['prenom'] ?? ''));
        $result['clients'][] = [
            'title'    => $name !== '' ? $name : ($c['nom_ste_client'] ?: 'Client #' . $c['id']),
            'subtitle' => trim(($c['cin'] ? 'CIN: ' . $c['cin'] : '') . ($c['tel'] ? ' · ' . $c['tel'] : ''), ' ·'),
            'badge'    => $c['type'] ?: 'Particulier',
            'url'      => 'details_client.php?idclient=' . (int)$c['id'],
        ];
    }
}

// 3. Contracts
if (gp_can('contrat')) {
    $st = $conn->prepare("
        SELECT t.num_contrat, t.date_livraison, t.date_reception, c.nom, c.prenom, v.matricule
        FROM contrat t
        LEFT JOIN client c ON c.id = t.id_client
        LEFT JOIN vehicule v ON v.id = t.id_vehicule
        WHERE t.tenant_id = ? AND (t.num_contrat LIKE ? OR c.nom LIKE ? OR v.matricule LIKE ?)
        ORDER BY t.id DESC LIMIT 6
    ");
    $st->execute([$tid, $like, $like, $like]);
    foreach ($st->fetchAll() as $ct) {
        $result['contrats'][] = [
            'title'    => $ct['num_contrat'],
            'subtitle' => trim(($ct['nom'] ?? '') . ' ' . ($ct['prenom'] ?? '')) . ' · ' . strtoupper((string)($ct['matricule'] ?? '')),
            'badge'    => $ct['date_reception'],
            'url'      => 'details_contrats.php?num_contrat=' . urlencode((string)$ct['num_contrat']),
        ];
    }
}

// 4. Invoices
if (gp_can('facture')) {
    $st = $conn->prepare("
        SELECT f.num_facture, f.num_contrat, f.date_facture
        FROM facture f
        WHERE f.tenant_id = ? AND (f.num_facture LIKE ? OR f.num_contrat LIKE ?)
        ORDER BY f.id DESC LIMIT 6
    ");
    $st->execute([$tid, $like, $like]);
    foreach ($st->fetchAll() as $f) {
        $result['factures'][] = [
            'title'    => $f['num_facture'],
            'subtitle' => 'Contrat ' . $f['num_contrat'],
            'badge'    => $f['date_facture'],
            'url'      => 'details_facture.php?num_facture=' . urlencode((string)$f['num_facture']),
        ];
    }
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
