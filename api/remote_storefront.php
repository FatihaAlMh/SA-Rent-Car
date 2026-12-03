<?php
/**
 * Remote Storefront Live Bridge API for External Custom-Domain Sites
 * Allows a tenant's exported standalone storefront (hosted on their own domain)
 * to stay 100% live-connected to SA Rent Car's database (vehicles, agencies, settings, bookings, quotes).
 */
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
require_once dirname(__DIR__) . '/function/connection_BD/index.php';

header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept');
header('Vary: Origin');
header('Content-Type: application/json; charset=utf-8');

$originHeader = trim((string)($_SERVER['HTTP_ORIGIN'] ?? ''));

$tenantSlug = trim((string)($_GET['tenant'] ?? $_POST['tenant'] ?? ''));
if ($tenantSlug === '') {
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Paramètre tenant manquant.']);
    exit;
}

$stT = $conn->prepare('SELECT id, name, slug FROM saas_tenants WHERE slug = ? LIMIT 1');
$stT->execute([$tenantSlug]);
$tenant = $stT->fetch(PDO::FETCH_ASSOC);
if (!$tenant) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => 'Agence introuvable.']);
    exit;
}
$tid = (int)$tenant['id'];

// Build per-tenant CORS whitelist (SaaS host + local dev + approved custom domain(s))
$allowedHosts = [];
$saasHost = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
if ($saasHost !== '') {
    $allowedHosts[] = preg_replace('/:\d+$/', '', $saasHost);
}
try {
    $stDom = $conn->prepare("SELECT target_domain FROM saas_code_orders WHERE tenant_id = ? AND status IN ('delivered','approved','paid') AND target_domain IS NOT NULL AND target_domain <> ''");
    $stDom->execute([$tid]);
    foreach ($stDom->fetchAll(PDO::FETCH_COLUMN) as $dom) {
        $h = strtolower(preg_replace('#^https?://#i', '', trim((string)$dom)));
        $h = preg_replace('#/.*$#', '', $h);
        $h = preg_replace('/:\d+$/', '', $h);
        if ($h !== '') {
            $allowedHosts[] = $h;
            $allowedHosts[] = str_starts_with($h, 'www.') ? substr($h, 4) : 'www.' . $h;
        }
    }
} catch (Throwable $e) {
}
try {
    $stWeb = $conn->prepare("SELECT siteweb FROM compte WHERE tenant_id = ? LIMIT 1");
    $stWeb->execute([$tid]);
    $sw = (string)($stWeb->fetchColumn() ?: '');
    if ($sw !== '') {
        $h = strtolower(preg_replace('#^https?://#i', '', trim($sw)));
        $h = preg_replace('#/.*$#', '', $h);
        $h = preg_replace('/:\d+$/', '', $h);
        if ($h !== '') {
            $allowedHosts[] = $h;
            $allowedHosts[] = str_starts_with($h, 'www.') ? substr($h, 4) : 'www.' . $h;
        }
    }
} catch (Throwable $e) {
}

$originAllowed = true;
if ($originHeader !== '') {
    $parsedHost = strtolower((string)(parse_url($originHeader, PHP_URL_HOST) ?? ''));
    $isLocalDev = ($parsedHost === 'localhost' || $parsedHost === '127.0.0.1' || str_starts_with($parsedHost, '192.168.') || str_starts_with($parsedHost, '10.'));
    if ($isLocalDev || ($parsedHost !== '' && in_array($parsedHost, array_unique($allowedHosts), true))) {
        header('Access-Control-Allow-Origin: ' . $originHeader);
    } else {
        $originAllowed = false;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code($originAllowed ? 204 : 403);
    exit;
}

if (!$originAllowed) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Origine non autorisée pour cette agence.']);
    exit;
}

$access = gp_check_tenant_access($conn, $tid);
if (!$access['allowed'] || !gp_plan_allows($conn, $tid, 'storefront')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Service vitrine inactif pour cette agence.']);
    exit;
}

// Rate limiting: protect against scraping and booking spam
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    gp_rate_limit($conn, 'remote_storefront_post_' . $tid, 10, 600);
} else {
    gp_rate_limit($conn, 'remote_storefront_get_' . $tid, 120, 60);
}

// Compute public base URL for image assets
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost:8085';
$baseUrl = $scheme . '://' . $host;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $siteCfg = gp_get_site_settings($conn, $tid);
    $stComp = $conn->prepare('SELECT nom_ste, adresse, ville, pays, tel, email, image, SUBSTR(devis, 1, 3) AS devis_code FROM compte WHERE tenant_id = ? ORDER BY id DESC LIMIT 1');
    $stComp->execute([$tid]);
    $comp = $stComp->fetch(PDO::FETCH_ASSOC) ?: [];

    $logoUrl = (!empty($comp['image']) && is_file(dirname(__DIR__) . '/image/logo/' . basename($comp['image'])))
        ? $baseUrl . '/image/logo/' . rawurlencode(basename($comp['image']))
        : $baseUrl . '/img/geoparc-logo.svg';

    $stCat = $conn->prepare('SELECT id, categorie FROM categorie WHERE tenant_id = ? ORDER BY categorie ASC');
    $stCat->execute([$tid]);
    $categories = $stCat->fetchAll(PDO::FETCH_ASSOC);

    $stAg = $conn->prepare('SELECT id, ville, adresse, tel, email FROM agence WHERE tenant_id = ? ORDER BY id ASC');
    $stAg->execute([$tid]);
    $agencies = $stAg->fetchAll(PDO::FETCH_ASSOC);

    $dateFrom = trim((string)($_GET['from'] ?? ''));
    $dateTo   = trim((string)($_GET['to'] ?? ''));
    $params = [':tid' => $tid];
    $where  = ["v.tenant_id = :tid", "LOWER(COALESCE(v.etat_car, 'park')) = 'park'"];
    if ($dateFrom !== '' && $dateTo !== '' && $dateTo >= $dateFrom) {
        $where[] = 'v.id NOT IN (SELECT id_vehicule FROM contrat WHERE tenant_id = :tid2 AND date_livraison <= :dt_to AND date_reception >= :dt_from)';
        $where[] = "v.id NOT IN (SELECT id_vehicule FROM reservation WHERE tenant_id = :tid3 AND COALESCE(num_contrat, '') != 'close' AND date_livraison <= :dt_to2 AND date_reception >= :dt_from2)";
        $params[':tid2']     = $tid;
        $params[':dt_to']    = $dateTo;
        $params[':dt_from']  = $dateFrom;
        $params[':tid3']     = $tid;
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
    foreach ($vehicles as &$v) {
        $v['image_url'] = (!empty($v['image']) && is_file(dirname(__DIR__) . '/image/car/' . basename($v['image'])))
            ? $baseUrl . '/image/car/' . rawurlencode(basename($v['image']))
            : '';
    }
    unset($v);

    echo json_encode([
        'ok'         => true,
        'platform'   => 'SA Rent Car SaaS',
        'tenant'     => ['id' => $tid, 'slug' => $tenant['slug'], 'name' => $comp['nom_ste'] ?: $tenant['name']],
        'company'    => [
            'name'     => $comp['nom_ste'] ?: $tenant['name'],
            'adresse'  => $comp['adresse'] ?? '',
            'ville'    => $comp['ville'] ?? '',
            'pays'     => $comp['pays'] ?? 'Maroc',
            'tel'      => $comp['tel'] ?? '',
            'email'    => $comp['email'] ?? '',
            'currency' => !empty($comp['devis_code']) ? $comp['devis_code'] : 'MAD',
            'logo_url' => $logoUrl,
        ],
        'settings'   => $siteCfg,
        'categories' => $categories,
        'agencies'   => $agencies,
        'vehicles'   => $vehicles,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// POST: handle remote booking / quote / newsletter directly into SA Rent Car DB
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $_POST;
    if (empty($input)) {
        $json = json_decode((string)file_get_contents('php://input'), true);
        if (is_array($json)) {
            $input = $json;
        }
    }
    // Delegate securely to api/storefront.php logic by injecting a valid internal CSRF token
    gp_start_session();
    $_POST = $input;
    $_POST['tenant'] = $tenantSlug;
    $_POST['_csrf']  = gp_csrf_token();
    require __DIR__ . '/storefront.php';
    exit;
}

http_response_code(405);
echo json_encode(['ok' => false, 'message' => 'Méthode non autorisée.']);
