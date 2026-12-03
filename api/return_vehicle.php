<?php
require_once dirname(__DIR__) . '/function/security.php';
gp_start_session();

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['id_Gbutkm'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Non autorisé.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !gp_verify_csrf($_POST['_csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Jeton de sécurité invalide.']);
    exit;
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/saas.php';
require_once dirname(__DIR__) . '/function/rbac.php';

$tid = gp_tenant_id();
gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);

if (!gp_can_any(['contrat', 'reservation'])) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Permission insuffisante pour clôturer un retour.']);
    exit;
}

// Idempotency check
$cachedIdem = gp_idempotency_check($conn, $tid, 'return_vehicle');
if ($cachedIdem !== null) {
    http_response_code($cachedIdem['status_code']);
    header('X-Idempotency-Replayed: true');
    echo json_encode($cachedIdem['body'], JSON_UNESCAPED_UNICODE);
    exit;
}

$numContrat = trim((string)($_POST['num_contrat'] ?? ''));
$kmRetour   = isset($_POST['km_retour']) && $_POST['km_retour'] !== '' ? (int)$_POST['km_retour'] : null;
$reglement  = isset($_POST['reglement']) && $_POST['reglement'] !== '' ? (float)$_POST['reglement'] : 0.0;
$dateRetour = trim((string)($_POST['date_reception'] ?? date('Y-m-d')));
$noteRetour = trim((string)($_POST['note_compl'] ?? ''));

if ($numContrat === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Numéro de contrat manquant.']);
    exit;
}

try {
    $out = gp_with_deadlock_retry($conn, function (PDO $db) use ($tid, $numContrat, $kmRetour, $reglement, $dateRetour, $noteRetour) {
        $st = $db->prepare('SELECT id, id_vehicule, km_depart, prix_avance, note_compl FROM contrat WHERE num_contrat = ? AND tenant_id = ? LIMIT 1 FOR UPDATE');
        $st->execute([$numContrat, $tid]);
        $contrat = $st->fetch(PDO::FETCH_ASSOC);

        if (!$contrat) {
            return ['not_found' => true];
        }

        $newAvance = (float)$contrat['prix_avance'] + max(0.0, $reglement);
        $mergedNote = trim((string)$contrat['note_compl']);
        if ($noteRetour !== '') {
            $mergedNote = ($mergedNote !== '' ? $mergedNote . "\n" : '') . '[Retour ' . date('d/m/Y') . '] ' . $noteRetour;
        }

        $upd = $db->prepare('
            UPDATE contrat
            SET km_retour = :km_retour,
                prix_avance = :prix_avance,
                date_reception = :date_reception,
                note_compl = :note_compl,
                version = COALESCE(version, 1) + 1
            WHERE num_contrat = :num_contrat AND tenant_id = :tid
        ');
        $upd->execute([
            ':km_retour'      => $kmRetour,
            ':prix_avance'    => $newAvance,
            ':date_reception' => $dateRetour,
            ':note_compl'     => $mergedNote,
            ':num_contrat'    => $numContrat,
            ':tid'            => $tid,
        ]);

        if (!empty($contrat['id_vehicule'])) {
            if ($kmRetour !== null && $kmRetour > 0) {
                $updCar = $db->prepare("UPDATE vehicule SET km_compteur = GREATEST(COALESCE(km_compteur, 0), :km), etat_car = 'Park', version = COALESCE(version, 1) + 1 WHERE id = :id AND tenant_id = :tid");
                $updCar->execute([':km' => $kmRetour, ':id' => (int)$contrat['id_vehicule'], ':tid' => $tid]);
            } else {
                $updCar = $db->prepare("UPDATE vehicule SET etat_car = 'Park', version = COALESCE(version, 1) + 1 WHERE id = :id AND tenant_id = :tid");
                $updCar->execute([':id' => (int)$contrat['id_vehicule'], ':tid' => $tid]);
            }
        }

        return ['not_found' => false, 'vehicle_id' => (int)($contrat['id_vehicule'] ?? 0)];
    });

    if (!empty($out['not_found'])) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'message' => 'Contrat introuvable.']);
        exit;
    }

    gp_publish_event($conn, $tid, 'vehicle.returned', [
        'num_contrat'    => $numContrat,
        'vehicle_id'     => $out['vehicle_id'],
        'km_retour'      => $kmRetour,
        'date_reception' => $dateRetour,
        'reglement'      => $reglement,
    ]);
    gp_cache_invalidate_tenant($tid);

    $resp = ['ok' => true, 'message' => 'Retour véhicule enregistré avec succès.'];
    gp_idempotency_store($conn, $tid, 'return_vehicle', 200, $resp);
    echo json_encode($resp, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Erreur serveur lors de la clôture.']);
}
