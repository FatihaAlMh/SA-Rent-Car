<?php
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/saas.php';
gp_start_session();
require_once __DIR__ . '/function/connection_BD/index.php';

// Resolve tenant strictly by ?tenant=<slug> (defaults to Tenant #1 if omitted)
$tenantSlug = isset($_GET['tenant']) ? trim((string)$_GET['tenant']) : '';
$activeTenantId = 1;
if ($tenantSlug !== '') {
    $stT = $conn->prepare('SELECT id FROM saas_tenants WHERE slug = ? LIMIT 1');
    $stT->execute([$tenantSlug]);
    $foundTid = (int)$stT->fetchColumn();
    if ($foundTid <= 0) {
        http_response_code(404);
        header('Location: error2.php?denied=' . urlencode('Agence introuvable : ' . $tenantSlug));
        exit;
    }
    $activeTenantId = $foundTid;
} else {
    $tenantSlug = (string)($conn->query('SELECT slug FROM saas_tenants WHERE id = 1 LIMIT 1')->fetchColumn() ?: 'geoparc');
}

// Enforce active subscription & Storefront Plan Entitlement (Business Pro / Enterprise only)
$tAccess = gp_check_tenant_access($conn, $activeTenantId);
if (!$tAccess['allowed'] || !gp_plan_allows($conn, $activeTenantId, 'storefront')) {
    http_response_code(403);
    header('Location: error2.php?denied=' . urlencode('Site vitrine réservation (Plan Business Pro requis)'));
    exit;
}

$siteCfg = gp_get_site_settings($conn, $activeTenantId);

$stComp = $conn->prepare('SELECT *, SUBSTR(devis, 1, 3) AS devis_code FROM compte WHERE tenant_id = ? ORDER BY id DESC LIMIT 1');
$stComp->execute([$activeTenantId]);
$compRow = $stComp->fetch(PDO::FETCH_ASSOC) ?: [];

$companyName = !empty($compRow['nom_ste']) ? $compRow['nom_ste'] : ($tAccess['tenant']['name'] ?? 'SA Rent Car');
$currency    = !empty($compRow['devis_code']) ? $compRow['devis_code'] : 'MAD';
$image       = $compRow['image'] ?? '';
$ville       = $compRow['ville'] ?? '';
$tel_compte  = $compRow['tel'] ?? '';
$logoFile    = (!empty($image) && file_exists(__DIR__ . '/image/logo/' . $image))
    ? 'image/logo/' . $image
    : 'img/geoparc-logo.svg';

$accentColor  = $siteCfg['accent_color'] ?: '#1d4ed8';
$defaultTheme = ($siteCfg['default_theme'] ?? 'light') === 'dark' ? 'dark' : 'light';
$showPrices   = !empty($siteCfg['show_prices']);
$showAgencies = !empty($siteCfg['show_agencies']);
$allowBooking = !empty($siteCfg['allow_booking']);
$whatsappNum  = preg_replace('/[^0-9]/', '', (string)$siteCfg['whatsapp']);

// Active storefront sub-page
$allowedPages = ['accueil', 'flotte', 'agences', 'reserver'];
$page = isset($_GET['page']) ? strtolower(trim((string)$_GET['page'])) : 'accueil';
if (!in_array($page, $allowedPages, true)) {
    $page = 'accueil';
}
if ($page === 'agences' && !$showAgencies) {
    $page = 'accueil';
}
if ($page === 'reserver' && !$allowBooking) {
    $page = 'flotte';
}

// Availability date & category filters
$dateFrom  = isset($_GET['from']) ? trim((string)$_GET['from']) : '';
$dateTo    = isset($_GET['to'])   ? trim((string)$_GET['to'])   : '';
$catFilter = isset($_GET['cat'])  ? (int)$_GET['cat']           : 0;

$stCat = $conn->prepare('SELECT id, categorie FROM categorie WHERE tenant_id = ? ORDER BY categorie ASC');
$stCat->execute([$activeTenantId]);
$categories = $stCat->fetchAll(PDO::FETCH_ASSOC);

$stAg = $conn->prepare('SELECT id, ville, adresse, tel, email FROM agence WHERE tenant_id = ? ORDER BY id ASC');
$stAg->execute([$activeTenantId]);
$agencies = $stAg->fetchAll(PDO::FETCH_ASSOC);

$params = [':tid' => $activeTenantId];
$where  = ["v.tenant_id = :tid", "LOWER(COALESCE(v.etat_car, 'park')) = 'park'"];
if ($dateFrom !== '' && $dateTo !== '' && $dateTo >= $dateFrom) {
    $where[] = 'v.id NOT IN (SELECT id_vehicule FROM contrat WHERE tenant_id = :tid2 AND date_livraison <= :dt_to AND date_reception >= :dt_from)';
    $where[] = "v.id NOT IN (SELECT id_vehicule FROM reservation WHERE tenant_id = :tid3 AND COALESCE(num_contrat, '') != 'close' AND date_livraison <= :dt_to2 AND date_reception >= :dt_from2)";
    $params[':tid2']     = $activeTenantId;
    $params[':dt_to']    = $dateTo;
    $params[':dt_from']  = $dateFrom;
    $params[':tid3']     = $activeTenantId;
    $params[':dt_to2']   = $dateTo;
    $params[':dt_from2'] = $dateFrom;
}

$sqlCars = "
    SELECT v.id, v.matricule, v.marque, v.modele, v.Carburant, v.nbr_porte_vehicule,
           v.prix_jour, v.couleur, v.image, v.id_categorie, v.id_agence,
           g.categorie AS cat_name, an.ville AS agence_ville
    FROM vehicule v
    LEFT JOIN categorie g ON g.id = v.id_categorie
    LEFT JOIN agence an ON an.id = v.id_agence
    WHERE " . implode(' AND ', $where) . "
    ORDER BY (COALESCE(v.prix_jour, 0) <= 0) ASC, v.prix_jour ASC, v.id DESC
";
$stCars = $conn->prepare($sqlCars);
$stCars->execute($params);
$vehicles = $stCars->fetchAll(PDO::FETCH_ASSOC);

$totalFleet = (int)$conn->query("SELECT COUNT(*) FROM vehicule WHERE tenant_id = {$activeTenantId}")->fetchColumn();
$selfUrl    = 'site.php?tenant=' . urlencode($tenantSlug);
$csrfToken  = gp_csrf_token();

include __DIR__ . '/storefront/layout_top.php';
include __DIR__ . '/storefront/page_' . $page . '.php';
include __DIR__ . '/storefront/layout_bottom.php';
