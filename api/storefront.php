<?php
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();
require_once dirname(__DIR__) . '/function/connection_BD/index.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

if (!gp_verify_csrf($_POST['_csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Session expirée ou jeton de sécurité invalide. Rechargez la page.']);
    exit;
}

// Resolve tenant strictly from slug
$tenantSlug = trim((string)($_POST['tenant'] ?? ''));
$tid = 1;
if ($tenantSlug !== '') {
    $st = $conn->prepare('SELECT id FROM saas_tenants WHERE slug = ? LIMIT 1');
    $st->execute([$tenantSlug]);
    $found = (int)$st->fetchColumn();
    if ($found <= 0) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'message' => 'Agence introuvable.']);
        exit;
    }
    $tid = $found;
}

$access = gp_check_tenant_access($conn, $tid);
if (!$access['allowed'] || !gp_plan_allows($conn, $tid, 'storefront')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'La réservation en ligne n\'est pas disponible pour cette agence.']);
    exit;
}

// Stamp @gp_tenant_id for MySQL BEFORE INSERT triggers
try {
    $conn->exec("SET @gp_tenant_id = " . (int)$tid);
} catch (Throwable $e) {
}

// Ensure storefront persistence tables exist
$conn->exec("
    CREATE TABLE IF NOT EXISTS public_booking_vouchers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tenant_id INT NOT NULL,
        reservation_id INT NOT NULL,
        voucher_code VARCHAR(40) NOT NULL,
        client_id INT NOT NULL,
        vehicule_id INT NOT NULL,
        agence_id INT NULL,
        date_livraison DATE NOT NULL,
        date_reception DATE NOT NULL,
        days_count INT NOT NULL DEFAULT 1,
        insurance_pack VARCHAR(40) NOT NULL DEFAULT 'basic',
        options_json TEXT NULL,
        payment_mode VARCHAR(40) NOT NULL DEFAULT 'onsite',
        flight_number VARCHAR(60) NULL,
        subtotal_amount DECIMAL(13,2) NOT NULL DEFAULT 0.00,
        discount_amount DECIMAL(13,2) NOT NULL DEFAULT 0.00,
        extras_amount DECIMAL(13,2) NOT NULL DEFAULT 0.00,
        total_amount DECIMAL(13,2) NOT NULL DEFAULT 0.00,
        status VARCHAR(30) NOT NULL DEFAULT 'confirmed',
        is_seen TINYINT(1) NOT NULL DEFAULT 0,
        is_conflict TINYINT(1) NOT NULL DEFAULT 0,
        conflict_info VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_voucher_code (voucher_code),
        KEY idx_voucher_tenant (tenant_id, created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");
try {
    $conn->exec("ALTER TABLE public_booking_vouchers ADD COLUMN IF NOT EXISTS is_seen TINYINT(1) NOT NULL DEFAULT 0");
    $conn->exec("ALTER TABLE public_booking_vouchers ADD COLUMN IF NOT EXISTS is_conflict TINYINT(1) NOT NULL DEFAULT 0");
    $conn->exec("ALTER TABLE public_booking_vouchers ADD COLUMN IF NOT EXISTS conflict_info VARCHAR(255) NULL");
} catch (Throwable $e) {}

$conn->exec("
    CREATE TABLE IF NOT EXISTS public_quote_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tenant_id INT NOT NULL,
        ref_code VARCHAR(40) NOT NULL,
        request_type VARCHAR(20) NOT NULL DEFAULT 'quote',
        full_name VARCHAR(120) NOT NULL,
        company_name VARCHAR(120) NULL,
        email VARCHAR(120) NULL,
        phone VARCHAR(40) NOT NULL,
        service_type VARCHAR(80) NULL,
        city VARCHAR(80) NULL,
        address_note VARCHAR(255) NULL,
        desired_date VARCHAR(40) NULL,
        message TEXT NULL,
        status VARCHAR(30) NOT NULL DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        KEY idx_quote_tenant (tenant_id, created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$conn->exec("
    CREATE TABLE IF NOT EXISTS public_newsletter_subscribers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tenant_id INT NOT NULL,
        email VARCHAR(160) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_news_tenant_email (tenant_id, email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$action = trim((string)($_POST['action'] ?? ''));

try {
    if ($action === 'register_client') {
        require_once dirname(__DIR__) . '/function/commercial_helper.php';
        gp_ensure_commercial_schema($conn);

        $nom    = strtoupper(trim((string)($_POST['nom'] ?? '')));
        $prenom = trim((string)($_POST['prenom'] ?? ''));
        $email  = trim((string)($_POST['email'] ?? ''));
        $tel    = trim((string)($_POST['tel'] ?? ''));
        $cin    = strtoupper(trim((string)($_POST['cin'] ?? '')));
        $permis = trim((string)($_POST['permis'] ?? ''));
        $pays   = trim((string)($_POST['pays'] ?? 'Maroc')) ?: 'Maroc';
        $dob    = trim((string)($_POST['date_naissance'] ?? ''));

        if ($nom === '' || $prenom === '' || $tel === '') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Veuillez renseigner votre nom, prénom et téléphone.']);
            exit;
        }

        // Prevent duplicate registration for same email/tel within tenant
        $chk = $conn->prepare("SELECT id FROM client WHERE tenant_id = ? AND ((email <> '' AND email = ?) OR tel = ?) LIMIT 1");
        $chk->execute([$tid, $email, $tel]);
        $existingId = (int)($chk->fetchColumn() ?: 0);
        if ($existingId > 0) {
            echo json_encode([
                'ok'        => true,
                'client_id' => $existingId,
                'message'   => 'Votre compte client existe déjà chez cette agence. Un conseiller va vous contacter.',
            ]);
            exit;
        }

        $nat = (stripos($pays, 'Maroc') !== false) ? 'Marocaine' : 'Étrangère';

        // Adapt empty date values dynamically to live DB column types (VARCHAR NOT NULL vs DATE NULL)
        $colMeta = [];
        try {
            foreach ($conn->query('SHOW COLUMNS FROM client')->fetchAll(PDO::FETCH_ASSOC) as $cm) {
                $colMeta[strtolower((string)$cm['Field'])] = $cm;
            }
        } catch (Throwable $e) {}
        $emptyValFor = static function (string $col, string $provided = '') use ($colMeta) {
            if ($provided !== '') {
                return $provided;
            }
            $meta = $colMeta[strtolower($col)] ?? null;
            if (!$meta) {
                return '';
            }
            $isNullable = strtoupper((string)($meta['Null'] ?? 'YES')) === 'YES';
            $isDate     = stripos((string)($meta['Type'] ?? ''), 'date') !== false;
            if ($isNullable) {
                return null;
            }
            return $isDate ? '1900-01-01' : '';
        };

        $dVal  = $emptyValFor('date_validite');
        $dDel  = $emptyValFor('date_delivree');
        $dPass = $emptyValFor('passport_validite');
        $dDob  = $emptyValFor('date_naissance', ($dob !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) ? $dob : '');

        $ins = $conn->prepare("
            INSERT INTO client
                (nom, prenom, cin, date_validite, permis, date_delivree, passport, passport_validite,
                 adresse, adresse_etranger, sexe, type, date_naissance, nationalite, pays, email, tel,
                 tenant_id, owner_agent_id, lead_source, web_created_at)
            VALUES
                (?, ?, ?, ?, ?, ?, '', ?, '', '', 'Homme', 'Particulier', ?, ?, ?, ?, ?, ?, NULL, 'web', NOW())
        ");
        $ins->execute([$nom, $prenom, $cin, $dVal, $permis, $dDel, $dPass, $dDob, $nat, $pays, $email, $tel, $tid]);
        $newClientId = (int)$conn->lastInsertId();

        echo json_encode([
            'ok'        => true,
            'client_id' => $newClientId,
            'message'   => 'Compte client créé avec succès ! Nos conseillers viennent d\'être notifiés.',
        ]);
        exit;
    }

    if ($action === 'book') {
        $siteCfg = gp_get_site_settings($conn, $tid);
        if (empty($siteCfg['allow_booking'])) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'La réservation en ligne est momentanément désactivée par cette agence.']);
            exit;
        }

        $vehId      = (int)($_POST['vehicule_id'] ?? 0);
        $agenceId   = (int)($_POST['agence_id'] ?? 0);
        $dateFrom   = trim((string)($_POST['date_livraison'] ?? ''));
        $dateTo     = trim((string)($_POST['date_reception'] ?? ''));
        $prenom     = trim((string)($_POST['prenom'] ?? ''));
        $nom        = trim((string)($_POST['nom'] ?? ''));
        $email      = trim((string)($_POST['email'] ?? ''));
        $tel        = trim((string)($_POST['tel'] ?? ''));
        $dob        = trim((string)($_POST['date_naissance'] ?? ''));
        $permis     = trim((string)($_POST['permis'] ?? ''));
        $pays       = trim((string)($_POST['pays'] ?? 'Maroc'));
        $flight     = trim((string)($_POST['flight_number'] ?? ''));
        $insurance  = trim((string)($_POST['insurance_pack'] ?? 'basic'));
        $payMode    = trim((string)($_POST['payment_mode'] ?? 'onsite'));
        $rawOpts    = $_POST['options'] ?? [];
        if (!is_array($rawOpts)) {
            $rawOpts = [];
        }

        if ($vehId <= 0 || $dateFrom === '' || $dateTo === '' || $dateTo < $dateFrom) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Veuillez sélectionner un véhicule et des dates valides.']);
            exit;
        }
        if ($prenom === '' || $nom === '' || $email === '' || $tel === '') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Veuillez renseigner vos coordonnées complètes (nom, prénom, email et téléphone).']);
            exit;
        }

        // Verify vehicle belongs to this tenant
        $vStmt = $conn->prepare('SELECT id, marque, modele, matricule, prix_jour, id_agence FROM vehicule WHERE id = ? AND tenant_id = ? LIMIT 1');
        $vStmt->execute([$vehId, $tid]);
        $veh = $vStmt->fetch(PDO::FETCH_ASSOC);
        if (!$veh) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Véhicule introuvable dans le parc de cette agence.']);
            exit;
        }

        // Detect date overlap silently for admin/staff alert (NEVER reject or show unavailability to client!)
        $isConflict   = 0;
        $conflictParts = [];
        $ovStmt = $conn->prepare('SELECT num_contrat, date_livraison, date_reception FROM contrat WHERE tenant_id = ? AND id_vehicule = ? AND date_livraison <= ? AND date_reception >= ? ORDER BY date_livraison ASC LIMIT 2');
        $ovStmt->execute([$tid, $vehId, $dateTo, $dateFrom]);
        foreach ($ovStmt->fetchAll(PDO::FETCH_ASSOC) as $ovC) {
            $isConflict = 1;
            $cRef = !empty($ovC['num_contrat']) ? ('Contrat #' . $ovC['num_contrat']) : 'Contrat en cours';
            $conflictParts[] = $cRef . ' (' . $ovC['date_livraison'] . ' → ' . $ovC['date_reception'] . ')';
        }
        $ovResStmt = $conn->prepare("SELECT id, date_livraison, date_reception FROM reservation WHERE tenant_id = ? AND id_vehicule = ? AND COALESCE(num_contrat, '') != 'close' AND date_livraison <= ? AND date_reception >= ? ORDER BY date_livraison ASC LIMIT 2");
        $ovResStmt->execute([$tid, $vehId, $dateTo, $dateFrom]);
        foreach ($ovResStmt->fetchAll(PDO::FETCH_ASSOC) as $ovR) {
            $isConflict = 1;
            $conflictParts[] = 'Réservation #' . $ovR['id'] . ' (' . $ovR['date_livraison'] . ' → ' . $ovR['date_reception'] . ')';
        }
        $conflictInfo = $isConflict ? ('Véhicule déjà réservé : ' . implode(' · ', $conflictParts)) : null;

        // Calculate pricing server-side (never trust client totals)
        $d1 = new DateTime($dateFrom);
        $d2 = new DateTime($dateTo);
        $days = max(1, (int)$d1->diff($d2)->days);
        $dailyRate = max(0.0, (float)$veh['prix_jour']);
        $subtotal = $dailyRate * $days;

        // Automatic 15% weekly discount for >= 7 days
        $weeklyDiscount = ($days >= 7) ? round($subtotal * 0.15, 2) : 0.0;

        $insuranceRates = ['basic' => 0.0, 'serenity' => 90.0, 'allin' => 150.0];
        if (!isset($insuranceRates[$insurance])) {
            $insurance = 'basic';
        }
        $insCost = $insuranceRates[$insurance] * $days;

        $optionCatalog = [
            'isofix'  => ['label' => 'Siège Bébé ISOFIX', 'rate' => 50.0, 'per_day' => true],
            'gps'     => ['label' => 'GPS & Cartographie', 'rate' => 40.0, 'per_day' => true],
            'driver2' => ['label' => 'Conducteur Additionnel', 'rate' => 30.0, 'per_day' => true],
            'wifi'    => ['label' => 'Boîtier WiFi 4G Illimité', 'rate' => 45.0, 'per_day' => true],
            'clean'   => ['label' => 'Forfait Nettoyage Restitution', 'rate' => 150.0, 'per_day' => false],
        ];
        $optCost = 0.0;
        $selectedOpts = [];
        foreach ($rawOpts as $optKey) {
            $k = (string)$optKey;
            if (isset($optionCatalog[$k])) {
                $item = $optionCatalog[$k];
                $cost = $item['per_day'] ? ($item['rate'] * $days) : $item['rate'];
                $optCost += $cost;
                $selectedOpts[] = ['key' => $k, 'label' => $item['label'], 'amount' => $cost];
            }
        }

        $extrasTotal = $insCost + $optCost;
        $prePayTotal = max(0.0, ($subtotal - $weeklyDiscount) + $extrasTotal);
        $onlineDiscount = ($payMode === 'online_full') ? round($prePayTotal * 0.05, 2) : 0.0;
        $totalDiscount = $weeklyDiscount + $onlineDiscount;
        $grandTotal = max(0.0, $prePayTotal - $onlineDiscount);

        $conn->beginTransaction();

        // Find or create client strictly within $tid
        $cFind = $conn->prepare('SELECT id FROM client WHERE tenant_id = ? AND (email = ? OR tel = ?) ORDER BY id DESC LIMIT 1');
        $cFind->execute([$tid, $email, $tel]);
        $clientId = (int)$cFind->fetchColumn();

        if ($clientId <= 0) {
            require_once dirname(__DIR__) . '/function/commercial_helper.php';
            gp_ensure_commercial_schema($conn);
            $cIns = $conn->prepare("
                INSERT INTO client
                    (nom, prenom, cin, date_validite, permis, date_delivree, passport, passport_validite,
                     adresse, adresse_etranger, sexe, type, date_naissance, nationalite, pays, email, tel, tenant_id, owner_agent_id, lead_source, web_created_at)
                VALUES
                    (?, ?, '', '', ?, '', '', '', '', '', 'Homme', 'Particulier', ?, ?, ?, ?, ?, ?, NULL, 'web', NOW())
            ");
            $nat = (stripos($pays, 'Maroc') !== false) ? 'Marocaine' : 'Étrangère';
            $cIns->execute([$nom, $prenom, $permis, $dob, $nat, $pays, $email, $tel, $tid]);
            $clientId = (int)$conn->lastInsertId();
        }

        // Insert real ERP reservation row
        $rIns = $conn->prepare('INSERT INTO reservation (id_client, id_vehicule, date_livraison, date_reception, num_contrat, tenant_id) VALUES (?, ?, ?, ?, NULL, ?)');
        $rIns->execute([$clientId, $vehId, $dateFrom, $dateTo, $tid]);
        $reservationId = (int)$conn->lastInsertId();

        // Generate unique Voucher code
        $voucherCode = 'VCH-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4)) . $reservationId;

        $vIns = $conn->prepare("
            INSERT INTO public_booking_vouchers
                (tenant_id, reservation_id, voucher_code, client_id, vehicule_id, agence_id,
                 date_livraison, date_reception, days_count, insurance_pack, options_json,
                 payment_mode, flight_number, subtotal_amount, discount_amount, extras_amount, total_amount,
                 is_conflict, conflict_info)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $vIns->execute([
            $tid, $reservationId, $voucherCode, $clientId, $vehId,
            $agenceId > 0 ? $agenceId : (int)$veh['id_agence'],
            $dateFrom, $dateTo, $days, $insurance,
            json_encode($selectedOpts, JSON_UNESCAPED_UNICODE),
            $payMode, $flight, $subtotal, $totalDiscount, $extrasTotal, $grandTotal,
            $isConflict, $conflictInfo,
        ]);

        $conn->commit();

        if (function_exists('gp_publish_event')) {
            gp_publish_event($conn, $tid, 'reservation.public_created', [
                'reservation_id' => $reservationId,
                'voucher_code'   => $voucherCode,
                'vehicule_id'    => $vehId,
                'total_amount'   => $grandTotal,
                'is_conflict'    => $isConflict,
                'conflict_info'  => $conflictInfo,
            ]);
        }

        echo json_encode([
            'ok'             => true,
            'message'        => 'Votre réservation est confirmée !',
            'voucher_code'   => $voucherCode,
            'reservation_id' => $reservationId,
            'vehicle'        => trim($veh['marque'] . ' ' . $veh['modele']),
            'days'           => $days,
            'total_amount'   => $grandTotal,
            'discount'       => $totalDiscount,
            'date_livraison' => $dateFrom,
            'date_reception' => $dateTo,
        ]);
        exit;
    }

    if ($action === 'quote') {
        $reqType  = ($_POST['request_type'] ?? 'quote') === 'delivery' ? 'delivery' : 'quote';
        $fullName = trim((string)($_POST['full_name'] ?? ''));
        $company  = trim((string)($_POST['company_name'] ?? ''));
        $email    = trim((string)($_POST['email'] ?? ''));
        $phone    = trim((string)($_POST['phone'] ?? ''));
        $service  = trim((string)($_POST['service_type'] ?? ''));
        $city     = trim((string)($_POST['city'] ?? ''));
        $address  = trim((string)($_POST['address_note'] ?? ''));
        $desired  = trim((string)($_POST['desired_date'] ?? ''));
        $message  = trim((string)($_POST['message'] ?? ''));

        if ($phone === '' || ($reqType === 'quote' && $fullName === '')) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Veuillez renseigner votre nom et numéro de téléphone.']);
            exit;
        }
        if ($fullName === '') {
            $fullName = 'Demande Livraison (' . ($city ?: 'Client') . ')';
        }

        $refCode = ($reqType === 'delivery' ? 'LIV-' : 'DEV-') . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        $stmt = $conn->prepare("
            INSERT INTO public_quote_requests
                (tenant_id, ref_code, request_type, full_name, company_name, email, phone, service_type, city, address_note, desired_date, message)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$tid, $refCode, $reqType, $fullName, $company, $email, $phone, $service, $city, $address, $desired, $message]);

        echo json_encode([
            'ok'       => true,
            'ref_code' => $refCode,
            'message'  => $reqType === 'delivery'
                ? "Éligibilité confirmée ! Livraison gratuite disponible à {$city}. Référence : {$refCode} — notre agent vous contacte sous 15 min."
                : "Demande de devis enregistrée (Réf. {$refCode}). Notre équipe commerciale vous répond sous 2h ouvrées.",
        ]);
        exit;
    }

    if ($action === 'newsletter') {
        $email = trim((string)($_POST['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Veuillez saisir une adresse e-mail valide.']);
            exit;
        }
        $stmt = $conn->prepare('INSERT IGNORE INTO public_newsletter_subscribers (tenant_id, email) VALUES (?, ?)');
        $stmt->execute([$tid, $email]);
        echo json_encode(['ok' => true, 'message' => 'Merci ! Vous recevrez nos offres privilèges en avant-première.']);
        exit;
    }

    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Action non reconnue.']);
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
