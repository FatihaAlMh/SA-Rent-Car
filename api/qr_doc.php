<?php
/**
 * SA Rent Car — Offline QR Code PNG Endpoint for Devis & Factures
 * Usage: /api/qr_doc.php?type=devis|facture&ref=<id_or_num>&t=<tenant_id>&sig=<hmac>
 */
require_once dirname(__DIR__) . '/function/config.php';
require_once dirname(__DIR__) . '/function/core/crypto_auth.php';
require_once dirname(__DIR__) . '/function/qr_doc_helper.php';

$type = strtolower(trim((string)($_GET['type'] ?? '')));
$ref  = trim((string)($_GET['ref'] ?? ''));
$tid  = (int)($_GET['t'] ?? 0);
$sig  = trim((string)($_GET['sig'] ?? ''));

if (!gp_doc_qr_verify($type, $ref, $tid, $sig)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Invalid QR signature');
}

$verifyUrl = gp_doc_verify_url($type, $ref, $tid);
$png = gp_render_qr_png($verifyUrl, 5, 2);

if ($png === '') {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    exit('QR rendering unavailable');
}

header('Content-Type: image/png');
header('Cache-Control: public, max-age=86400');
header('Content-Length: ' . strlen($png));
echo $png;
