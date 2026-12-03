<?php
/**
 * Enterprise REST API & Advanced Export Endpoint
 * Auth: Authorization: Bearer <JWT>  OR  X-API-Key header / ?api_key=...  OR  logged-in Enterprise session
 * Usage: /api/v1/export.php?resource=vehicles|clients|contracts|invoices&format=json|csv
 */
require_once dirname(__DIR__, 2) . '/function/security.php';
require_once dirname(__DIR__, 2) . '/function/saas.php';
require_once dirname(__DIR__, 2) . '/function/connection_BD/index.php';
gp_start_session();

gp_rate_limit($conn, 'api_v1_export', 60, 60);

$authHeader = gp_get_auth_header();
$apiKey     = trim((string)($_SERVER['HTTP_X_API_KEY'] ?? $_GET['api_key'] ?? ''));
$tid        = 0;

if (preg_match('/^Bearer\s+(.+)$/i', $authHeader, $m)) {
    $claims = gp_jwt_verify(trim($m[1]));
    if (!$claims || empty($claims['tenant_id'])) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Invalid or expired Bearer JWT']);
        exit;
    }
    $tid = (int)$claims['tenant_id'];
} elseif ($apiKey !== '') {
    $st = $conn->prepare('SELECT id, tenant_id FROM saas_api_keys WHERE api_key = ? AND is_active = 1 LIMIT 1');
    $st->execute([$apiKey]);
    $kRow = $st->fetch(PDO::FETCH_ASSOC);
    if (!$kRow) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Invalid or revoked API key']);
        exit;
    }
    $tid = (int)$kRow['tenant_id'];
    $conn->prepare('UPDATE saas_api_keys SET last_used_at = NOW() WHERE id = ?')->execute([(int)$kRow['id']]);
} elseif (!empty($_SESSION['id_Gbutkm'])) {
    $tid = gp_tenant_id();
} else {
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Authentication required (Bearer JWT, X-API-Key, or session)']);
    exit;
}

// Enforce active subscription & Enterprise Exports/API entitlement
$access = gp_check_tenant_access($conn, $tid);
if (!$access['allowed'] || !gp_plan_allows($conn, $tid, 'exports_api')) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Enterprise Illimité plan required for Advanced Exports & REST API']);
    exit;
}

$resource = strtolower(trim((string)($_GET['resource'] ?? 'vehicles')));
$format   = strtolower(trim((string)($_GET['format'] ?? 'json')));

$queries = [
    'vehicles'  => "SELECT id, matricule, marque, modele, Carburant, km_compteur, prix_jour, etat_car, assurance, visit_tech FROM vehicule WHERE tenant_id = ? ORDER BY id DESC",
    'clients'   => "SELECT id, nom, prenom, cin, permis, tel, email, type, ville_client FROM client WHERE tenant_id = ? ORDER BY id DESC",
    'contracts' => "SELECT id, num_contrat, date_livraison, date_reception, prix_jour, frais_assurance, prix_avance, km_depart, km_retour, num_facture FROM contrat WHERE tenant_id = ? ORDER BY id DESC",
    'invoices'  => "SELECT id, num_facture, num_contrat, date_facture, frais_retard, frais_supl FROM facture WHERE tenant_id = ? ORDER BY id DESC",
];

if (!isset($queries[$resource])) {
    http_response_code(400);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Invalid resource. Allowed: vehicles, clients, contracts, invoices']);
    exit;
}

$st = $conn->prepare($queries[$resource]);
$st->execute([$tid]);
$rows = $st->fetchAll(PDO::FETCH_ASSOC);

if ($format === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="geoparc-' . $resource . '-' . date('Ymd') . '.csv"');
    echo "\xEF\xBB\xBF";
    $out = fopen('php://output', 'w');
    if (!empty($rows)) {
        fputcsv($out, array_keys($rows[0]), ';');
        foreach ($rows as $r) {
            fputcsv($out, $r, ';');
        }
    }
    fclose($out);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'api_version' => 'v1',
    'tenant_id'   => $tid,
    'resource'    => $resource,
    'count'       => count($rows),
    'exported_at' => gmdate('c'),
    'data'        => $rows,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
