<?php
/**
 * SA Rent Car — Full Client Demo Account & Fake Data Seeder (CLI Only)
 * ---------------------------------------------------------------------
 * Provisions a complete isolated demo tenant with realistic Moroccan fake data:
 *   - SaaS Tenant (active 1 year, storefront & link page enabled)
 *   - Company profile (compte) & 3 branches (agence)
 *   - 3 staff accounts (Super Admin + Agency Manager + Agent) with RBAC roles
 *   - 9 vehicles with studio photos in DB (vehicule_media) + alerts
 *   - Insurance, technical visits, repairs & leasing instalments
 *   - 12 clients (10 individuals + 2 B2B companies)
 *   - 8 reservations, 6 quotes (devis), 10 contracts (4 months history + active)
 *   - 7 invoices (facture), 2 accidents, 3 traffic infractions
 *   - Public storefront & link page settings
 *
 * Usage (cPanel Terminal):
 *   php cli/seed_demo_account.php
 *   php cli/seed_demo_account.php --email=client@demo.ma --password=Demo2026! --name="Atlas Demo Cars" --slug=atlas-demo
 *   php cli/seed_demo_account.php --slug=atlas-demo --reset
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/saas.php';
require_once dirname(__DIR__) . '/function/rbac.php';
require_once dirname(__DIR__) . '/function/media.php';
require_once __DIR__ . '/seed_fleet_media.php';

// ---------------------------------------------------------------------
// 1. Parse CLI arguments
// ---------------------------------------------------------------------
$opts = [
    'email'    => 'demo.client@sarentcar.ma',
    'password' => 'Demo@2026!',
    'name'     => 'Atlas Demo Cars',
    'slug'     => 'atlas-demo',
    'city'     => 'Casablanca',
    'phone'    => '+212 661 23 45 67',
    'reset'    => false,
];

foreach (array_slice($argv, 1) as $arg) {
    if ($arg === '--reset') {
        $opts['reset'] = true;
    } elseif (preg_match('/^--(email|password|name|slug|city|phone)=(.+)$/', $arg, $m)) {
        $opts[$m[1]] = trim($m[2]);
    }
}

$opts['slug'] = gp_slugify($opts['slug']);
if (!filter_var($opts['email'], FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "[ERROR] Invalid --email address: {$opts['email']}\n");
    exit(1);
}
if (strlen($opts['password']) < 6) {
    fwrite(STDERR, "[ERROR] Password must be at least 6 characters.\n");
    exit(1);
}

// ---------------------------------------------------------------------
// 2. Schema-safe helpers (auto-adapts to exact cPanel table columns)
// ---------------------------------------------------------------------
function gp_demo_table_columns(PDO $conn, string $table): array
{
    static $cache = [];
    if (isset($cache[$table])) {
        return $cache[$table];
    }
    try {
        $cols = [];
        $st = $conn->query("SHOW COLUMNS FROM `{$table}`");
        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $cols[$row['Field']] = true;
        }
        return $cache[$table] = $cols;
    } catch (Throwable $e) {
        return $cache[$table] = [];
    }
}

function gp_demo_insert(PDO $conn, string $table, array $data): int
{
    $cols = gp_demo_table_columns($conn, $table);
    if (empty($cols)) {
        return 0;
    }
    $filtered = [];
    foreach ($data as $k => $v) {
        if (isset($cols[$k])) {
            $filtered[$k] = $v;
        }
    }
    if (empty($filtered)) {
        return 0;
    }
    $colSql = implode(', ', array_map(static fn($c) => "`{$c}`", array_keys($filtered)));
    $phSql  = implode(', ', array_fill(0, count($filtered), '?'));
    $st = $conn->prepare("INSERT INTO `{$table}` ({$colSql}) VALUES ({$phSql})");
    $st->execute(array_values($filtered));
    return (int)$conn->lastInsertId();
}

function gp_demo_delete_tenant_data(PDO $conn, int $tenantId): void
{
    // Delete roles for this tenant's agents first (in case role has no tenant_id)
    try {
        $stA = $conn->prepare('SELECT id FROM agent WHERE tenant_id = ?');
        $stA->execute([$tenantId]);
        $agentIds = $stA->fetchAll(PDO::FETCH_COLUMN);
        if (!empty($agentIds)) {
            $in = implode(',', array_map('intval', $agentIds));
            $conn->exec("DELETE FROM `role` WHERE code_agent IN ({$in})");
        }
    } catch (Throwable $e) {}

    $tables = [
        'infraction', 'accidents', 'facture', 'contrat', 'devis', 'reservation',
        'reparation', 'visite technique', 'assurance', 'traites',
        'vehicule_media', 'vehicule', 'categorie', 'client', 'agent', 'agence', 'compte',
        'saas_site_settings', 'saas_link_page_settings', 'saas_payments',
    ];
    foreach ($tables as $t) {
        $cols = gp_demo_table_columns($conn, $t);
        if (isset($cols['tenant_id'])) {
            try {
                $st = $conn->prepare("DELETE FROM `{$t}` WHERE tenant_id = ?");
                $st->execute([$tenantId]);
            } catch (Throwable $e) {}
        }
    }
}

// ---------------------------------------------------------------------
// 3. Provision or Reset Tenant
// ---------------------------------------------------------------------
echo "=== SA Rent Car — Demo Account Provisioning ===\n";

gp_ensure_link_page_entitlement_schema($conn);
gp_ensure_role_templates_table($conn);
gp_ensure_vehicle_media_schema($conn);

// Pick the best available plan (prefer Enterprise/Pro)
$planId = 1;
try {
    $pRow = $conn->query("SELECT id FROM saas_plans ORDER BY COALESCE(max_vehicles, 999999) DESC, price_monthly DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if ($pRow) {
        $planId = (int)$pRow['id'];
    }
} catch (Throwable $e) {}

$stExist = $conn->prepare('SELECT id, slug FROM saas_tenants WHERE slug = ? LIMIT 1');
$stExist->execute([$opts['slug']]);
$existingTenant = $stExist->fetch(PDO::FETCH_ASSOC);

$startDate = date('Y-m-d');
$endDate   = date('Y-m-d', strtotime('+1 year'));

if ($existingTenant) {
    $tenantId = (int)$existingTenant['id'];
    if (!$opts['reset']) {
        echo "[INFO] Demo tenant '{$opts['slug']}' already exists (ID #{$tenantId}).\n";
        echo "       Re-run with --reset to wipe and re-seed its fake data.\n";
        exit(0);
    }
    echo "[RESET] Wiping existing data for demo tenant #{$tenantId} ({$opts['slug']})...\n";
    gp_demo_delete_tenant_data($conn, $tenantId);
    $conn->prepare("
        UPDATE saas_tenants
        SET name=?, owner_name='Karim El Mansouri', email=?, phone=?, city=?,
            status='active', plan_id=?, billing_cycle='yearly',
            subscription_start=?, subscription_end=?,
            override_storefront=1, override_link_page=1,
            notes='Compte démonstration client (données fictives)'
        WHERE id=?
    ")->execute([$opts['name'], $opts['email'], $opts['phone'], $opts['city'], $planId, $startDate, $endDate, $tenantId]);
} else {
    // Make sure admin email is not already taken by another tenant
    $dup = $conn->prepare('SELECT id, tenant_id FROM agent WHERE email = ? LIMIT 1');
    $dup->execute([$opts['email']]);
    if ($dupRow = $dup->fetch(PDO::FETCH_ASSOC)) {
        fwrite(STDERR, "[ERROR] Email '{$opts['email']}' is already used by agent #{$dupRow['id']} (tenant #{$dupRow['tenant_id']}). Pass a different --email or --reset.\n");
        exit(1);
    }

    $tenantId = gp_demo_insert($conn, 'saas_tenants', [
        'name'                => $opts['name'],
        'slug'                => $opts['slug'],
        'owner_name'          => 'Karim El Mansouri',
        'email'               => $opts['email'],
        'phone'               => $opts['phone'],
        'city'                => $opts['city'],
        'status'              => 'active',
        'plan_id'             => $planId,
        'billing_cycle'       => 'yearly',
        'subscription_start'  => $startDate,
        'subscription_end'    => $endDate,
        'override_storefront' => 1,
        'override_link_page'  => 1,
        'notes'               => 'Compte démonstration client (données fictives)',
    ]);
    echo "[OK] Created demo tenant #{$tenantId} ({$opts['slug']}).\n";
}

// Stamp @gp_tenant_id for MySQL BEFORE INSERT triggers
try {
    $conn->exec('SET @gp_tenant_id = ' . (int)$tenantId);
} catch (Throwable $e) {}

// ---------------------------------------------------------------------
// 4. Company Profile (`compte`)
// ---------------------------------------------------------------------
gp_demo_insert($conn, 'compte', [
    'nom_ste'            => $opts['name'] . ' SARL',
    'nom_repre'          => 'EL MANSOURI',
    'prenom_repre'       => 'Karim',
    'cin_repre'          => 'BK458912',
    'nom_bank'           => 'Attijariwafa Bank',
    'RIB'                => '007 780 0004521000301845 62',
    'rc'                 => 'RC-489210',
    'ice'                => '002845912000047',
    'idf'                => '50481923',
    'cnss'               => '4481920',
    'patente'            => '35401829',
    'adresse'            => '142 Boulevard d\'Anfa, Résidence Atlas',
    'ville'              => $opts['city'],
    'codepostal'         => '20100',
    'pays'               => 'Maroc',
    'email'              => $opts['email'],
    'tel'                => $opts['phone'],
    'fax'                => '+212 522 39 48 11',
    'siteweb'            => 'https://sarentcar.ma/site.php?s=' . $opts['slug'],
    'capital'            => '500000',
    'tva'                => 20,
    'devis'              => 'MAD Dirham marocain',
    'alert_chained'      => 2000,
    'alert_vidange'      => 1500,
    'alert_assur_visite' => 1,
    'image'              => 'logo.png',
    'condition_img'      => '',
    'tenant_id'          => $tenantId,
]);

// ---------------------------------------------------------------------
// 5. Agencies (`agence`) — 3 Branches
// ---------------------------------------------------------------------
$agencyDefs = [
    ['adresse' => '142 Bd d\'Anfa, Centre-Ville',         'ville' => 'Casablanca', 'tel' => '+212 522 39 48 10', 'email' => 'casa.' . $opts['slug'] . '@sarentcar.ma'],
    ['adresse' => 'Aéroport Mohammed V, Hall Arrivées T2', 'ville' => 'Nouaceur',   'tel' => '+212 522 53 91 20', 'email' => 'cmn.' . $opts['slug'] . '@sarentcar.ma'],
    ['adresse' => '88 Av Mohammed VI, Guéliz',             'ville' => 'Marrakech',  'tel' => '+212 524 43 22 15', 'email' => 'rak.' . $opts['slug'] . '@sarentcar.ma'],
];
$agencyIds = [];
foreach ($agencyDefs as $ag) {
    $agencyIds[] = gp_demo_insert($conn, 'agence', [
        'adresse'   => $ag['adresse'],
        'ville'     => $ag['ville'],
        'tel'       => $ag['tel'],
        'fax'       => '',
        'email'     => $ag['email'],
        'tenant_id' => $tenantId,
    ]);
}

// ---------------------------------------------------------------------
// 6. Staff Accounts (`agent` + `role`)
// ---------------------------------------------------------------------
$passHash = password_hash($opts['password'], PASSWORD_DEFAULT);

$adminId = gp_demo_insert($conn, 'agent', [
    'nom'       => 'El Mansouri',
    'prenom'    => 'Karim',
    'sexe'      => 'Homme',
    'tel'       => $opts['phone'],
    'email'     => $opts['email'],
    'pass'      => $passHash,
    'role'      => "Manager d'entreprise",
    'id_agence' => $agencyIds[0],
    'tenant_id' => $tenantId,
]);
gp_apply_role_preset($conn, $adminId, "Manager d'entreprise");

$mgrEmail = 'manager.' . $opts['slug'] . '@sarentcar.ma';
$mgrId = gp_demo_insert($conn, 'agent', [
    'nom'       => 'Berrada',
    'prenom'    => 'Salma',
    'sexe'      => 'Femme',
    'tel'       => '+212 662 11 22 33',
    'email'     => $mgrEmail,
    'pass'      => $passHash,
    'role'      => "Manager d'agence",
    'id_agence' => $agencyIds[1],
    'tenant_id' => $tenantId,
]);
gp_apply_role_preset($conn, $mgrId, "Manager d'agence");

$agtEmail = 'agent.' . $opts['slug'] . '@sarentcar.ma';
$agtId = gp_demo_insert($conn, 'agent', [
    'nom'       => 'Tazi',
    'prenom'    => 'Yassine',
    'sexe'      => 'Homme',
    'tel'       => '+212 663 44 55 66',
    'email'     => $agtEmail,
    'pass'      => $passHash,
    'role'      => 'Utilisateur normal',
    'id_agence' => $agencyIds[2],
    'tenant_id' => $tenantId,
]);
gp_apply_role_preset($conn, $agtId, 'Utilisateur normal');

// ---------------------------------------------------------------------
// 7. Fleet + Studio DB Photos (`categorie`, `vehicule`, `vehicule_media`)
// ---------------------------------------------------------------------
$fleetRes = gp_run_fleet_media_seed($conn, $tenantId, true);
$stCars = $conn->prepare('SELECT id, marque, modele, prix_jour FROM vehicule WHERE tenant_id = ? ORDER BY id ASC');
$stCars->execute([$tenantId]);
$cars = $stCars->fetchAll(PDO::FETCH_ASSOC);

// Enrich vehicles with realistic mileage, alerts, agencies, purchase info & maintenance history
$updCar = $conn->prepare("
    UPDATE vehicule
    SET id_agence=?, km_compteur=?, vidange=?, chaine_distr=?,
        assurance=?, visit_tech=?, autorisation=?,
        date_achat=?, prix_achat=?, montant_avance_achat=?, mois_rester=?, date_traite=?,
        num_chas=?, etat_car=?
    WHERE id=? AND tenant_id=?
");

foreach ($cars as $i => $car) {
    $agId   = $agencyIds[$i % count($agencyIds)];
    $km     = 14000 + ($i * 9500);
    // Make car #1 trigger a vidange alert and car #2 trigger an upcoming insurance alert
    $vidange   = ($i === 1) ? ($km + 500) : ($km + 8500);
    $chaine    = ($i === 2) ? ($km + 800) : ($km + 42000);
    $assurExp  = ($i === 2) ? date('Y-m-d', strtotime('+18 days')) : date('Y-m-d', strtotime('+' . (4 + $i) . ' months'));
    $visitExp  = ($i === 3) ? date('Y-m-d', strtotime('+22 days')) : date('Y-m-d', strtotime('+' . (6 + $i) . ' months'));
    $autorExp  = date('Y-m-d', strtotime('+10 months'));
    $dateAchat = date('Y-m-d', strtotime('-' . (8 + $i * 2) . ' months'));
    $prixAchat = (float)$car['prix_jour'] * 550;
    $avance    = round($prixAchat * 0.30, 2);
    $etat      = ($i === 0 || $i === 4) ? 'Loue' : 'Park';
    $chassis   = sprintf('VF1DM%02dX%08d', $tenantId % 99, 10000000 + ($i * 7321));

    $updCar->execute([
        $agId, $km, $vidange, $chaine,
        $assurExp, $visitExp, $autorExp,
        $dateAchat, $prixAchat, $avance, 24, date('Y-m-05'),
        $chassis, $etat,
        (int)$car['id'], $tenantId,
    ]);

    // Insurance history
    gp_demo_insert($conn, 'assurance', [
        'date_debut'     => date('Y-m-d', strtotime($assurExp . ' -1 year')),
        'date_fin'       => $assurExp,
        'prix_assurance' => 4200 + ($i * 450),
        'id_car'         => (int)$car['id'],
        'tenant_id'      => $tenantId,
    ]);

    // Technical visit history
    gp_demo_insert($conn, 'visite technique', [
        'date_visite'    => date('Y-m-d', strtotime($visitExp . ' -1 year')),
        'prix_visite'    => 450,
        'date_prochaine' => $visitExp,
        'id_car'         => (int)$car['id'],
        'tenant_id'      => $tenantId,
    ]);
}

// Repairs & Leasing instalments
$repairs = [
    [0, 'Changement 4 pneus Michelin',       3600, '-45 days'],
    [2, 'Remplacement plaquettes de frein',  1250, '-28 days'],
    [4, 'Révision complète 40 000 km',       2400, '-15 days'],
    [6, 'Remplacement pare-brise avant',     2900, '-7 days'],
];
foreach ($repairs as [$cIdx, $typeRep, $cost, $relDate]) {
    if (!isset($cars[$cIdx])) continue;
    gp_demo_insert($conn, 'reparation', [
        'type_reparation'  => $typeRep,
        'frais_reparation' => $cost,
        'date_reparation'  => date('Y-m-d', strtotime($relDate)),
        'id_vehicule'      => (int)$cars[$cIdx]['id'],
        'tenant_id'        => $tenantId,
    ]);
}

for ($m = 0; $m < 4; $m++) {
    if (!isset($cars[$m])) continue;
    gp_demo_insert($conn, 'traites', [
        'id_car'     => (int)$cars[$m]['id'],
        'date_trait' => date('Y-m-05', strtotime("-{$m} months")),
        'prix_trait' => 3850 + ($m * 600),
        'tenant_id'  => $tenantId,
    ]);
}

// ---------------------------------------------------------------------
// 8. 12 Fake Clients (`client` — 10 Individuals + 2 B2B Companies)
// ---------------------------------------------------------------------
$clientDefs = [
    ['Benali',    'Amine',     'BE784512', '12/458910', 'Homme', 'Particulier', 'Marocaine', 'Maroc',   'Casablanca', 'amine.benali@example.com',    '+212 661 10 20 30', null],
    ['Chraibi',   'Nadia',     'BK992314', '14/882311', 'Femme', 'Particulier', 'Marocaine', 'Maroc',   'Rabat',      'nadia.chraibi@example.com',   '+212 662 20 30 40', null],
    ['El Idrissi','Mehdi',     'EE554120', '16/771204', 'Homme', 'Particulier', 'Marocaine', 'Maroc',   'Marrakech',  'mehdi.idrissi@example.com',   '+212 663 30 40 50', null],
    ['Fassi',     'Kenza',     'CD441298', '18/330192', 'Femme', 'Particulier', 'Marocaine', 'Maroc',   'Fès',        'kenza.fassi@example.com',     '+212 664 40 50 60', null],
    ['Dupont',    'Julien',    'FR883210', 'FR-908122', 'Homme', 'Particulier', 'Française', 'France',  'Paris',      'julien.dupont@example.com',   '+33 6 12 34 56 78', null],
    ['Martin',    'Claire',    'FR774109', 'FR-661209', 'Femme', 'Particulier', 'Française', 'France',  'Lyon',       'claire.martin@example.com',   '+33 6 98 76 54 32', null],
    ['Alaoui',    'Omar',      'AA339012', '11/904512', 'Homme', 'Particulier', 'Marocaine', 'Maroc',   'Tanger',     'omar.alaoui@example.com',     '+212 665 50 60 70', null],
    ['Bennani',   'Hajar',     'BH661205', '19/554321', 'Femme', 'Particulier', 'Marocaine', 'Maroc',   'Casablanca', 'hajar.bennani@example.com',   '+212 666 60 70 80', null],
    ['Garcia',    'Carlos',    'ES552109', 'ES-441029', 'Homme', 'Particulier', 'Espagnole', 'Espagne', 'Madrid',     'carlos.garcia@example.com',   '+34 612 34 56 78',  null],
    ['Ziani',     'Rachid',    'JM228741', '15/229841', 'Homme', 'Particulier', 'Marocaine', 'Maroc',   'Agadir',     'rachid.ziani@example.com',    '+212 667 70 80 90', null],
    ['Kettani',   'Driss',     'BJ119044', '10/119044', 'Homme', 'Société',     'Marocaine', 'Maroc',   'Casablanca', 'driss@maghrebtech.example.ma','+212 522 44 55 66', ['Maghreb Tech Solutions SARL', '001928374000051', 'RC-301922', '40192837']],
    ['Lahlou',    'Sofia',     'AE773219', '13/773219', 'Femme', 'Société',     'Marocaine', 'Maroc',   'Rabat',      'sofia@atlasconsulting.ma',    '+212 537 77 88 99', ['Atlas Consulting Group SA',   '002194857000083', 'RC-118402', '50291847']],
];

$clientIds = [];
foreach ($clientDefs as $idx => $c) {
    $b2b = $c[11];
    $clientIds[] = gp_demo_insert($conn, 'client', [
        'nom'               => $c[0],
        'prenom'            => $c[1],
        'cin'               => $c[2],
        'date_validite'     => date('Y-m-d', strtotime('+5 years')),
        'permis'            => $c[3],
        'date_delivree'     => date('Y-m-d', strtotime('-4 years')),
        'passport'          => 'P' . strtoupper(substr($c[2], 0, 2)) . (100000 + $idx * 1357),
        'passport_validite' => date('Y-m-d', strtotime('+6 years')),
        'adresse'           => 'Quartier ' . $c[8] . ', N° ' . (12 + $idx * 7),
        'adresse_etranger'  => $c[7] !== 'Maroc' ? $c[8] . ', ' . $c[7] : '',
        'sexe'              => $c[4],
        'type'              => $c[5],
        'date_naissance'    => date('Y-m-d', strtotime('-' . (26 + $idx * 2) . ' years')),
        'nationalite'       => $c[6],
        'pays'              => $c[7],
        'email'             => $c[9],
        'tel'               => $c[10],
        'nom_ste_client'    => $b2b ? $b2b[0] : '',
        'ice_client'        => $b2b ? $b2b[1] : '',
        'rc_client'         => $b2b ? $b2b[2] : '',
        'if_client'         => $b2b ? $b2b[3] : '',
        'ville_client'      => $c[8],
        'codepostal_client' => '20000',
        'tenant_id'         => $tenantId,
    ]);
}

// ---------------------------------------------------------------------
// 9. Contracts (`contrat`) & Invoices (`facture`) — 4 months of revenue + active
// ---------------------------------------------------------------------
$contractSpecs = [
    // [carIdx, clientIdx, startRel, days, modeReglm, hasInvoice, retard, supl, returned]
    [1,  0, '-105 days', 6,  'Carte bancaire', true,  0,   0,   true],
    [2,  1, '-88 days',  5,  'Virement',       true,  0,   150, true],
    [3,  4, '-72 days',  7,  'Carte bancaire', true,  0,   0,   true],
    [5,  10,'-58 days',  10, 'Virement',       true,  0,   300, true],
    [7,  5, '-41 days',  4,  'Carte bancaire', true,  250, 0,   true],
    [8,  11,'-26 days',  6,  'Virement',       true,  0,   400, true],
    [6,  2, '-14 days',  5,  'Espèces',        true,  0,   0,   true],
    // Currently active contracts (cars #0 and #4 are marked 'Loue')
    [0,  3, '-2 days',   6,  'Carte bancaire', false, 0,   0,   false],
    [4,  6, '-1 days',   5,  'Espèces',        false, 0,   0,   false],
    // Upcoming contract
    [3,  7, '+2 days',   4,  'Virement',       false, 0,   0,   false],
];

$contractNums = [];
$invoiceCount = 0;

foreach ($contractSpecs as $idx => $sp) {
    [$cIdx, $clIdx, $startRel, $days, $mode, $hasInv, $retard, $supl, $returned] = $sp;
    if (!isset($cars[$cIdx], $clientIds[$clIdx])) continue;

    $car        = $cars[$cIdx];
    $numContrat = sprintf('CT-DEMO-%d-%03d', $tenantId, $idx + 1);
    $numFacture = $hasInv ? sprintf('FAC-DEMO-%d-%03d', $tenantId, $idx + 1) : null;
    $dStart     = date('Y-m-d', strtotime($startRel));
    $dEnd       = date('Y-m-d', strtotime($dStart . " +{$days} days"));
    $kmDep      = 14000 + ($cIdx * 9500) - ($returned ? 650 : 0);
    $kmRet      = $returned ? ($kmDep + 650) : null;
    $agId       = $agencyIds[$idx % count($agencyIds)];

    gp_demo_insert($conn, 'contrat', [
        'num_contrat'     => $numContrat,
        'lieu_livraison'  => $idx % 2 === 0 ? 'Agence Casablanca Centre' : 'Aéroport Mohammed V',
        'date_livraison'  => $dStart,
        'heure_livraison' => '10:00:00',
        'lieu_reception'  => $idx % 2 === 0 ? 'Agence Casablanca Centre' : 'Aéroport Mohammed V',
        'date_reception'  => $dEnd,
        'heure_reception' => '10:00:00',
        'prix_jour'       => (float)$car['prix_jour'],
        'caution'         => 5000,
        'frais_assurance' => 150,
        'reservoir'       => 'Plein (8/8)',
        'km_depart'       => $kmDep,
        'km_retour'       => $kmRet,
        'mode_reglm'      => $mode,
        'condiction_reglm'=> 'Paiement à la livraison',
        'date_echeance'   => $dEnd,
        'prix_avance'     => round((float)$car['prix_jour'] * 2, 2),
        'note_compl'      => 'Contrat de démonstration généré automatiquement.',
        'id_client'       => $clientIds[$clIdx],
        'id_vehicule'     => (int)$car['id'],
        'id_agence'       => $agId,
        'dateinsert'      => $dStart,
        'documents_car'   => 'Carte Grise,Assurance,Vignette,Visite Technique',
        'option_car'      => 'Climatisation,GPS,Bluetooth,Roue de secours',
        'num_facture'     => $numFacture,
        'tenant_id'       => $tenantId,
    ]);
    $contractNums[] = ['num' => $numContrat, 'car_id' => (int)$car['id'], 'client_id' => $clientIds[$clIdx], 'date' => $dStart];

    if ($hasInv) {
        gp_demo_insert($conn, 'facture', [
            'num_facture'  => $numFacture,
            'num_contrat'  => $numContrat,
            'date_facture' => $dEnd,
            'frais_retard' => $retard,
            'frais_supl'   => $supl,
            'tenant_id'    => $tenantId,
        ]);
        $invoiceCount++;
    }
}

// ---------------------------------------------------------------------
// 10. Quotes (`devis`) — 6 Quotes
// ---------------------------------------------------------------------
$devisCount = 0;
for ($d = 0; $d < 6; $d++) {
    if (!isset($cars[$d], $clientIds[$d + 2])) continue;
    $dStart = date('Y-m-d', strtotime('+' . ($d * 3 + 2) . ' days'));
    $dEnd   = date('Y-m-d', strtotime($dStart . ' +' . (3 + ($d % 4)) . ' days'));
    gp_demo_insert($conn, 'devis', [
        'num_devis'        => sprintf('DEV-DEMO-%d-%03d', $tenantId, $d + 1),
        'lieu_livraison'   => 'Agence Casablanca Centre',
        'date_livraison'   => $dStart,
        'lieu_reception'   => 'Aéroport Mohammed V',
        'date_reception'   => $dEnd,
        'prix_jour'        => (float)$cars[$d]['prix_jour'],
        'duree_validite'   => '15 jours',
        'mode_reglm'       => $d % 2 === 0 ? 'Virement' : 'Carte bancaire',
        'condiction_reglm' => 'Acompte 30% à la confirmation',
        'id_client'        => $clientIds[$d + 2],
        'id_vehicule'      => (int)$cars[$d]['id'],
        'id_agence'        => $agencyIds[$d % count($agencyIds)],
        'dateinsert'       => date('Y-m-d', strtotime('-' . (6 - $d) . ' days')),
        'num_contrat'      => $d < 2 && isset($contractNums[$d]) ? $contractNums[$d]['num'] : null,
        'tenant_id'        => $tenantId,
    ]);
    $devisCount++;
}

// ---------------------------------------------------------------------
// 11. Reservations (`reservation`) — 8 Reservations (5 upcoming + 3 converted)
// ---------------------------------------------------------------------
$resCount = 0;
for ($r = 0; $r < 8; $r++) {
    $cIdx  = $r % count($cars);
    $clIdx = ($r + 3) % count($clientIds);
    $isConverted = ($r < 3 && isset($contractNums[$r]));
    $dStart = $isConverted ? $contractNums[$r]['date'] : date('Y-m-d', strtotime('+' . (($r - 2) * 3) . ' days'));
    $dEnd   = date('Y-m-d', strtotime($dStart . ' +' . (3 + ($r % 5)) . ' days'));

    gp_demo_insert($conn, 'reservation', [
        'id_client'      => $clientIds[$clIdx],
        'id_vehicule'    => (int)$cars[$cIdx]['id'],
        'date_livraison' => $dStart,
        'date_reception' => $dEnd,
        'num_contrat'    => $isConverted ? $contractNums[$r]['num'] : null,
        'tenant_id'      => $tenantId,
    ]);
    $resCount++;
}

// ---------------------------------------------------------------------
// 12. Accidents (`accidents`) & Infractions (`infraction`)
// ---------------------------------------------------------------------
$accCount = 0;
if (isset($contractNums[1], $contractNums[4])) {
    gp_demo_insert($conn, 'accidents', [
        'num_contrat'         => $contractNums[1]['num'],
        'lieu_accident'       => 'Boulevard Zerktouni, Casablanca',
        'date_accident'       => date('Y-m-d', strtotime('-85 days')),
        'heure_accident'      => '16:30:00',
        'etat_accident'       => 'Clôturé',
        'note_compl_accident' => 'Accrochage léger pare-chocs arrière (constat amiable signé).',
        'tenant_id'           => $tenantId,
    ]);
    gp_demo_insert($conn, 'accidents', [
        'num_contrat'         => $contractNums[4]['num'],
        'lieu_accident'       => 'Autoroute A3 Casablanca-Rabat PK 24',
        'date_accident'       => date('Y-m-d', strtotime('-39 days')),
        'heure_accident'      => '11:15:00',
        'etat_accident'       => 'En cours d\'expertise',
        'note_compl_accident' => 'Impact gravillon pare-brise avant, dossier assurance ouvert.',
        'tenant_id'           => $tenantId,
    ]);
    $accCount = 2;
}

$infCount = 0;
for ($f = 0; $f < 3; $f++) {
    if (!isset($contractNums[$f])) continue;
    gp_demo_insert($conn, 'infraction', [
        'num_infraction'  => sprintf('PV-DEMO-%d-%03d', $tenantId, $f + 1),
        'dateInfractions' => date('Y-m-d', strtotime($contractNums[$f]['date'] . ' +2 days')),
        'id_vehicule'     => $contractNums[$f]['car_id'],
        'id_client'       => $contractNums[$f]['client_id'],
        'num_contrat'     => $contractNums[$f]['num'],
        'img_infra'       => '',
        'tenant_id'       => $tenantId,
    ]);
    $infCount++;
}

// ---------------------------------------------------------------------
// 13. Storefront & Link Page Settings
// ---------------------------------------------------------------------
gp_get_site_settings($conn, $tenantId);
try { $conn->prepare('DELETE FROM saas_site_settings WHERE tenant_id = ?')->execute([$tenantId]); } catch (Throwable $e) {}
gp_demo_insert($conn, 'saas_site_settings', [
    'tenant_id'         => $tenantId,
    'hero_eyebrow'      => 'Location Automobile Premium au Maroc',
    'hero_title'        => 'Louez votre voiture avec ' . $opts['name'] . ' en 2 minutes.',
    'hero_subtitle'     => 'Flotte récente 2024, livraison gratuite à l\'aéroport Mohammed V et au centre-ville, assistance 24/7.',
    'accent_color'      => '#1d4ed8',
    'default_theme'     => 'light',
    'whatsapp'          => $opts['phone'],
    'instagram'         => 'https://instagram.com/' . $opts['slug'],
    'facebook'          => 'https://facebook.com/' . $opts['slug'],
    'show_prices'       => 1,
    'show_agencies'     => 1,
    'allow_booking'     => 1,
    'show_map'          => 1,
    'map_lat'           => '33.5912',
    'map_lng'           => '-7.6365',
    'map_zoom'          => 13,
    'map_label'         => $opts['name'] . ' — Casablanca Centre',
    'map_coverage_note' => 'Casablanca · Aéroport Mohammed V · Marrakech',
]);

if (function_exists('gp_get_link_page_settings')) {
    gp_get_link_page_settings($conn, $tenantId);
}
try { $conn->prepare('DELETE FROM saas_link_page_settings WHERE tenant_id = ?')->execute([$tenantId]); } catch (Throwable $e) {}
gp_demo_insert($conn, 'saas_link_page_settings', [
    'tenant_id'    => $tenantId,
    'headline'     => $opts['name'],
    'bio'          => 'Location de voitures récentes au Maroc · Livraison aéroport 24/7 · Réservation instantanée WhatsApp.',
    'accent_color' => '#1d4ed8',
    'whatsapp'     => $opts['phone'],
    'instagram'    => 'https://instagram.com/' . $opts['slug'],
    'facebook'     => 'https://facebook.com/' . $opts['slug'],
]);

if (function_exists('gp_cache_invalidate_tenant')) {
    gp_cache_invalidate_tenant($tenantId);
}

// ---------------------------------------------------------------------
// 14. Summary Output
// ---------------------------------------------------------------------
echo "\n============================================================\n";
echo "  DEMO ACCOUNT READY!\n";
echo "============================================================\n";
echo "  Tenant ID      : #{$tenantId}\n";
echo "  Company Name   : {$opts['name']}\n";
echo "  Slug           : {$opts['slug']}\n";
echo "  Admin Login    : {$opts['email']}\n";
echo "  Password       : {$opts['password']}\n";
echo "  Extra Staff    : {$mgrEmail} (Manager) | {$agtEmail} (Agent)\n";
echo "  Storefront URL : /site.php?s={$opts['slug']}\n";
echo "  Link Page URL  : /link_page.php?s={$opts['slug']}\n";
echo "------------------------------------------------------------\n";
echo "  Seeded Data:\n";
echo "    - Agencies     : " . count($agencyIds) . "\n";
echo "    - Vehicles     : " . count($cars) . " (with DB studio photos: " . ($fleetRes['total_in_db'] ?? 0) . ")\n";
echo "    - Clients      : " . count($clientIds) . " (10 individuals + 2 B2B)\n";
echo "    - Reservations : {$resCount}\n";
echo "    - Devis        : {$devisCount}\n";
echo "    - Contracts    : " . count($contractNums) . " (7 completed + 2 active + 1 upcoming)\n";
echo "    - Invoices     : {$invoiceCount}\n";
echo "    - Accidents    : {$accCount} | Infractions: {$infCount}\n";
echo "============================================================\n";
