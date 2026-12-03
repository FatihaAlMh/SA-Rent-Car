<?php
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();
require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/rbac.php';
require_once dirname(__DIR__) . '/function/code_orders.php';

$isOwner = gp_is_saas_owner();
gp_ensure_code_orders_table($conn);

// Mode 0: View / Download Payment Proof Invoice (?proof_id=ORDER_ID)
if (isset($_GET['proof_id']) && (int)$_GET['proof_id'] > 0) {
    $pid = (int)$_GET['proof_id'];
    $st = $conn->prepare("SELECT * FROM saas_code_orders WHERE id = ? LIMIT 1");
    $st->execute([$pid]);
    $order = $st->fetch(PDO::FETCH_ASSOC);
    if (!$order || empty($order['payment_proof_file'])) {
        http_response_code(404);
        die('Facture de paiement introuvable.');
    }
    $allowed = $isOwner;
    if (!$allowed && !empty($_SESSION['id_Gbutkm'])) {
        gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);
        $allowed = gp_is_super_admin() && (gp_tenant_id() === (int)$order['tenant_id']);
    }
    if (!$allowed) {
        http_response_code(403);
        die('Accès non autorisé.');
    }
    $safe = basename((string)$order['payment_proof_file']);
    $full = dirname(__DIR__) . '/storage/payment_proofs/' . $safe;
    if (!is_file($full)) {
        http_response_code(404);
        die('Fichier facture introuvable.');
    }
    $ext = strtolower(pathinfo($safe, PATHINFO_EXTENSION));
    $mime = match ($ext) {
        'pdf' => 'application/pdf',
        'png' => 'image/png',
        'webp' => 'image/webp',
        default => 'image/jpeg',
    };
    header('Content-Type: ' . $mime);
    header('Content-Disposition: inline; filename="' . basename((string)($order['payment_proof_original_name'] ?: $safe)) . '"');
    header('Content-Length: ' . filesize($full));
    readfile($full);
    exit;
}

// Mode A: SaaS Owner anytime direct download for ANY tenant (?tenant_id=X)
if (isset($_GET['tenant_id']) && (int)$_GET['tenant_id'] > 0) {
    if (!$isOwner) {
        http_response_code(403);
        die('Accès réservé au SaaS Owner.');
    }
    $tid = (int)$_GET['tenant_id'];
    $tStmt = $conn->prepare("SELECT id, name, slug FROM saas_tenants WHERE id = ? LIMIT 1");
    $tStmt->execute([$tid]);
    $tenant = $tStmt->fetch(PDO::FETCH_ASSOC);
    if (!$tenant) {
        http_response_code(404);
        die('Tenant introuvable.');
    }
    $slug = preg_replace('/[^a-zA-Z0-9_\-]/', '_', (string)($tenant['slug'] ?: 'tenant_' . $tid));
    $tmpZip = sys_get_temp_dir() . '/sarentcar_' . $slug . '_' . time() . '.zip';
    if (!gp_generate_tenant_site_zip($conn, $tid, $slug . '.domaine-personnel.com', $tmpZip)) {
        http_response_code(500);
        die('Impossible de générer le package ZIP pour ce tenant.');
    }
    $downloadName = 'site_vitrine_' . $slug . '_' . date('Ymd') . '.zip';
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $downloadName . '"');
    header('Content-Length: ' . filesize($tmpZip));
    header('Cache-Control: no-store');
    readfile($tmpZip);
    @unlink($tmpZip);
    exit;
}

// Mode B: Order-based download (?id=ORDER_ID)
$orderId = (int)($_GET['id'] ?? 0);
if ($orderId <= 0) {
    http_response_code(400);
    die('Commande invalide.');
}

$st = $conn->prepare("SELECT * FROM saas_code_orders WHERE id = ? LIMIT 1");
$st->execute([$orderId]);
$order = $st->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    http_response_code(404);
    die('Commande introuvable.');
}

$isTenantAdmin = false;
if (!$isOwner && !empty($_SESSION['id_Gbutkm'])) {
    gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);
    $isTenantAdmin = gp_is_super_admin() && (gp_tenant_id() === (int)$order['tenant_id']) && ($order['status'] === 'delivered');
}

if (!$isOwner && !$isTenantAdmin) {
    http_response_code(403);
    die('Accès non autorisé.');
}

$pkgDir = dirname(__DIR__) . '/storage/code_packages';
$safeFile = basename((string)($order['package_file'] ?? ''));
$fullPath = $safeFile !== '' ? ($pkgDir . '/' . $safeFile) : '';

if ($fullPath === '' || !is_file($fullPath)) {
    $safeFile = preg_replace('/[^A-Za-z0-9_\-]/', '_', $order['order_ref']) . '_vitrine_connectee.zip';
    $fullPath = $pkgDir . '/' . $safeFile;
    if (!gp_generate_tenant_site_zip($conn, (int)$order['tenant_id'], (string)$order['custom_domain'], $fullPath)) {
        http_response_code(500);
        die('Impossible de générer le fichier ZIP.');
    }
    $conn->prepare("UPDATE saas_code_orders SET package_file = ?, package_original_name = ? WHERE id = ?")
        ->execute([$safeFile, $order['order_ref'] . '_site_vitrine.zip', $orderId]);
}

$downloadName = basename((string)($order['package_original_name'] ?: $safeFile));
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Length: ' . filesize($fullPath));
header('Cache-Control: no-store');
readfile($fullPath);
exit;
