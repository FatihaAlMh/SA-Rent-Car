<?php
require_once dirname(__DIR__) . '/function/security.php';
gp_start_session();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !gp_verify_csrf($_POST['_csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Session expirée. Veuillez recharger la page.']);
    exit;
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/saas.php';

// Rate limit public bookings per client IP (15 / 60s)
gp_rate_limit($conn, 'public_booking', 15, 60);

$carId     = (int)($_POST['id_vehicule'] ?? 0);
$nom       = trim((string)($_POST['nom'] ?? ''));
$prenom    = trim((string)($_POST['prenom'] ?? ''));
$tel       = trim((string)($_POST['tel'] ?? ''));
$email     = trim((string)($_POST['email'] ?? ''));
$dateStart = trim((string)($_POST['date_livraison'] ?? ''));
$dateEnd   = trim((string)($_POST['date_reception'] ?? ''));

// Resolve owning tenant of the vehicle & enforce Storefront entitlement
$stCarT = $conn->prepare('SELECT COALESCE(tenant_id, 1) FROM vehicule WHERE id = ? LIMIT 1');
$stCarT->execute([$carId]);
$bookingTid = (int)$stCarT->fetchColumn();
if ($bookingTid <= 0 || !gp_plan_allows($conn, $bookingTid, 'storefront')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'La réservation en ligne nécessite le plan Business Pro ou Enterprise.']);
    exit;
}
$conn->exec("SET @gp_tenant_id = {$bookingTid}");

// Idempotency deduplication check
$cachedIdem = gp_idempotency_check($conn, $bookingTid, 'public_booking');
if ($cachedIdem !== null) {
    http_response_code($cachedIdem['status_code']);
    header('X-Idempotency-Replayed: true');
    echo json_encode($cachedIdem['body'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($carId <= 0 || $nom === '' || $tel === '' || $dateStart === '' || $dateEnd === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Veuillez remplir tous les champs obligatoires.']);
    exit;
}

if ($dateEnd < $dateStart) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'La date de retour doit être postérieure à la date de départ.']);
    exit;
}

try {
    // Distributed lock on vehicle + Deadlock retry transaction prevents double-booking race conditions
    $result = gp_with_distributed_lock($conn, "book_car_{$carId}", 5, function () use ($conn, $carId, $nom, $prenom, $tel, $email, $dateStart, $dateEnd, $bookingTid) {
        return gp_with_deadlock_retry($conn, function (PDO $db) use ($carId, $nom, $prenom, $tel, $email, $dateStart, $dateEnd, $bookingTid) {
            // Check car availability against existing contracts (with FOR UPDATE pessimistic lock on car)
            $carLock = $db->prepare('SELECT id FROM vehicule WHERE id = ? AND tenant_id = ? FOR UPDATE');
            $carLock->execute([$carId, $bookingTid]);

            // Detect overlap silently for staff alert — never block or inform the client
            $chk = $db->prepare("
                SELECT num_contrat, date_livraison, date_reception FROM contrat
                WHERE tenant_id = ? AND id_vehicule = ? AND date_livraison <= ? AND date_reception >= ?
                LIMIT 1
            ");
            $chk->execute([$bookingTid, $carId, $dateEnd, $dateStart]);
            $ovRow = $chk->fetch(PDO::FETCH_ASSOC);
            $isConflict = $ovRow ? 1 : 0;
            $conflictInfo = $ovRow
                ? ('Véhicule déjà réservé : Contrat #' . ($ovRow['num_contrat'] ?: '') . ' (' . $ovRow['date_livraison'] . ' → ' . $ovRow['date_reception'] . ')')
                : null;

            // Find existing client by phone or email within same tenant, else create
            $clientId = 0;
            if ($email !== '') {
                $st = $db->prepare('SELECT id FROM client WHERE tenant_id = ? AND (email = ? OR tel = ?) LIMIT 1');
                $st->execute([$bookingTid, $email, $tel]);
                $clientId = (int)$st->fetchColumn();
            } else {
                $st = $db->prepare('SELECT id FROM client WHERE tenant_id = ? AND tel = ? LIMIT 1');
                $st->execute([$bookingTid, $tel]);
                $clientId = (int)$st->fetchColumn();
            }

            if ($clientId <= 0) {
                $insClient = $db->prepare("
                    INSERT INTO client (nom, prenom, tel, email, type, tenant_id)
                    VALUES (?, ?, ?, ?, 'Particulier', ?)
                ");
                $insClient->execute([$nom, $prenom, $tel, $email, $bookingTid]);
                $clientId = (int)$db->lastInsertId();
            }

            $insRes = $db->prepare("
                INSERT INTO reservation (id_client, id_vehicule, date_livraison, date_reception, num_contrat, tenant_id)
                VALUES (?, ?, ?, ?, NULL, ?)
            ");
            $insRes->execute([$clientId, $carId, $dateStart, $dateEnd, $bookingTid]);
            $resId = (int)$db->lastInsertId();

            return ['conflict' => $isConflict, 'conflict_info' => $conflictInfo, 'reservation_id' => $resId, 'client_id' => $clientId];
        });
    });

    $resId = (int)$result['reservation_id'];
    gp_publish_event($conn, $bookingTid, 'reservation.created', [
        'reservation_id' => $resId,
        'vehicle_id'     => $carId,
        'client_id'      => $result['client_id'],
        'date_livraison' => $dateStart,
        'date_reception' => $dateEnd,
        'is_conflict'    => (int)($result['conflict'] ?? 0),
        'conflict_info'  => $result['conflict_info'] ?? null,
    ]);
    gp_cache_invalidate_tenant($bookingTid);

    $resp = [
        'ok'             => true,
        'reservation_id' => $resId,
        'message'        => 'Votre demande de réservation #' . $resId . ' a bien été enregistrée ! Notre équipe vous contactera rapidement pour confirmation.',
    ];
    gp_idempotency_store($conn, $bookingTid, 'public_booking', 200, $resp);
    echo json_encode($resp, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $code = ($e->getCode() === 423) ? 423 : 500;
    http_response_code($code);
    echo json_encode(['ok' => false, 'message' => $code === 423 ? $e->getMessage() : 'Erreur lors de l\'enregistrement. Veuillez réessayer.']);
}
