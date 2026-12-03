<?php
/**
 * SA Rent Car SaaS — Public Service Payment / Callback Submission
 * & SaaS Owner Company Profile + Request Approval API
 */
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
require_once dirname(__DIR__) . '/function/saas_company_helper.php';
gp_start_session();
require_once dirname(__DIR__) . '/function/connection_BD/index.php';

gp_ensure_saas_company_schema($conn);
header('Content-Type: application/json; charset=utf-8');

function sr_out(array $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sr_out(['ok' => false, 'error' => 'Méthode POST requise.'], 405);
}

$action = trim((string)($_POST['action'] ?? ''));

// 1. Public: Submit Service Subscription Payment Request (with optional receipt proof)
if ($action === 'submit_payment') {
    gp_rate_limit($conn, 'saas_pub_pay', 10, 600);
    if (!gp_verify_csrf($_POST['_csrf'] ?? null)) {
        sr_out(['ok' => false, 'error' => 'Session expirée, rechargez la page.'], 403);
    }

    $agency  = trim((string)($_POST['agency_name'] ?? ''));
    $contact = trim((string)($_POST['contact_name'] ?? ''));
    $phone   = trim((string)($_POST['phone'] ?? ''));
    $email   = trim((string)($_POST['email'] ?? ''));
    $city    = trim((string)($_POST['city'] ?? ''));
    $planId  = (int)($_POST['plan_id'] ?? 0);
    $cycle   = ($_POST['billing_cycle'] ?? 'monthly') === 'yearly' ? 'yearly' : 'monthly';
    $method  = trim((string)($_POST['payment_method'] ?? 'Virement Bancaire'));
    $msg     = trim((string)($_POST['message'] ?? ''));

    if ($agency === '' || $contact === '' || $phone === '' || $email === '') {
        sr_out(['ok' => false, 'error' => 'Veuillez renseigner le nom de l\'agence, votre nom, téléphone et e-mail.'], 422);
    }

    $planName = 'Standard';
    $amount   = 0.0;
    if ($planId > 0) {
        $stP = $conn->prepare("SELECT name, price_monthly, price_yearly FROM saas_plans WHERE id = ? LIMIT 1");
        $stP->execute([$planId]);
        $pRow = $stP->fetch(PDO::FETCH_ASSOC);
        if ($pRow) {
            $planName = (string)$pRow['name'];
            $amount   = (float)($cycle === 'yearly' ? $pRow['price_yearly'] : $pRow['price_monthly']);
        }
    }

    // Handle receipt upload (JPG/PNG/WEBP/PDF max 8MB)
    $receiptFile = null;
    if (!empty($_FILES['receipt']['tmp_name']) && (int)$_FILES['receipt']['error'] === UPLOAD_ERR_OK) {
        if ((int)$_FILES['receipt']['size'] > 8 * 1024 * 1024) {
            sr_out(['ok' => false, 'error' => 'Le justificatif dépasse 8 Mo.'], 422);
        }
        $bytes = file_get_contents($_FILES['receipt']['tmp_name']);
        $head  = substr((string)$bytes, 0, 12);
        $ext   = null;
        if (strncmp($head, "\xFF\xD8\xFF", 3) === 0) $ext = 'jpg';
        elseif (strncmp($head, "\x89PNG\r\n\x1A\n", 8) === 0) $ext = 'png';
        elseif (strncmp($head, "RIFF", 4) === 0 && substr($head, 8, 4) === 'WEBP') $ext = 'webp';
        elseif (strncmp($head, "%PDF", 4) === 0) $ext = 'pdf';
        if ($ext === null) {
            sr_out(['ok' => false, 'error' => 'Format justificatif non supporté (JPG, PNG, WEBP ou PDF uniquement).'], 422);
        }
        $receiptFile = 'receipt_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        file_put_contents(dirname(__DIR__) . '/image/saas_receipts/' . $receiptFile, $bytes);
    }

    $refCode = 'PAY-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
    $conn->prepare("
        INSERT INTO saas_service_requests
            (request_type, ref_code, agency_name, contact_name, phone, email, city,
             plan_id, plan_name, billing_cycle, amount, payment_method, receipt_file, message, status)
        VALUES
            ('payment_order', :ref, :ag, :ct, :ph, :em, :ci,
             :pid, :pn, :cy, :am, :pm, :rf, :msg, 'pending')
    ")->execute([
        ':ref' => $refCode,
        ':ag'  => $agency,
        ':ct'  => $contact,
        ':ph'  => $phone,
        ':em'  => $email,
        ':ci'  => $city,
        ':pid' => $planId > 0 ? $planId : null,
        ':pn'  => $planName,
        ':cy'  => $cycle,
        ':am'  => $amount,
        ':pm'  => $method,
        ':rf'  => $receiptFile,
        ':msg' => $msg,
    ]);

    sr_out([
        'ok'       => true,
        'ref_code' => $refCode,
        'message'  => "Demande enregistrée ($refCode) ! Elle a été transmise instantanément au tableau de bord du propriétaire SaaS pour activation.",
    ]);
}

// 2. Public: Request a Commercial Callback / Demo Call
if ($action === 'submit_callback') {
    gp_rate_limit($conn, 'saas_pub_cb', 10, 600);
    if (!gp_verify_csrf($_POST['_csrf'] ?? null)) {
        sr_out(['ok' => false, 'error' => 'Session expirée, rechargez la page.'], 403);
    }
    $agency  = trim((string)($_POST['agency_name'] ?? 'Agence Prospect'));
    $contact = trim((string)($_POST['contact_name'] ?? ''));
    $phone   = trim((string)($_POST['phone'] ?? ''));
    $email   = trim((string)($_POST['email'] ?? ''));
    $msg     = trim((string)($_POST['message'] ?? ''));

    if ($contact === '' || $phone === '') {
        sr_out(['ok' => false, 'error' => 'Veuillez renseigner votre nom et votre numéro de téléphone.'], 422);
    }

    $refCode = 'CALL-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
    $conn->prepare("
        INSERT INTO saas_service_requests
            (request_type, ref_code, agency_name, contact_name, phone, email, message, status)
        VALUES
            ('callback', :ref, :ag, :ct, :ph, :em, :msg, 'pending')
    ")->execute([
        ':ref' => $refCode,
        ':ag'  => $agency !== '' ? $agency : 'Prospect Web',
        ':ct'  => $contact,
        ':ph'  => $phone,
        ':em'  => $email,
        ':msg' => $msg,
    ]);

    sr_out([
        'ok'       => true,
        'ref_code' => $refCode,
        'message'  => "Demande de rappel envoyée ($refCode) ! Notre équipe vous rappelle très rapidement.",
    ]);
}

// Owner-only endpoints below
if (empty($_SESSION['saas_owner_id'])) {
    sr_out(['ok' => false, 'error' => 'Accès réservé au propriétaire SaaS.'], 401);
}
if (!gp_verify_csrf($_POST['_csrf'] ?? null)) {
    sr_out(['ok' => false, 'error' => 'Jeton CSRF invalide.'], 403);
}

// 3. Owner: Save SaaS Society Info & Bank/Payment Details
if ($action === 'save_company') {
    $conn->prepare("
        UPDATE saas_company_profile
        SET company_name  = :cn,
            legal_form    = :lf,
            tagline       = :tg,
            phone         = :ph,
            whatsapp      = :wa,
            email         = :em,
            address       = :ad,
            support_hours = :sh,
            ice           = :ice,
            rc            = :rc,
            patente       = :pat,
            if_fiscal     = :iff,
            bank_name     = :bn,
            rib           = :rib,
            iban_swift    = :ib,
            payment_note  = :pn
        WHERE id = 1
    ")->execute([
        ':cn'  => trim((string)($_POST['company_name'] ?? 'SA Rent Car SaaS')),
        ':lf'  => trim((string)($_POST['legal_form'] ?? 'SARL')),
        ':tg'  => trim((string)($_POST['tagline'] ?? '')),
        ':ph'  => trim((string)($_POST['phone'] ?? '')),
        ':wa'  => trim((string)($_POST['whatsapp'] ?? '')),
        ':em'  => trim((string)($_POST['email'] ?? '')),
        ':ad'  => trim((string)($_POST['address'] ?? '')),
        ':sh'  => trim((string)($_POST['support_hours'] ?? '')),
        ':ice' => trim((string)($_POST['ice'] ?? '')),
        ':rc'  => trim((string)($_POST['rc'] ?? '')),
        ':pat' => trim((string)($_POST['patente'] ?? '')),
        ':iff' => trim((string)($_POST['if_fiscal'] ?? '')),
        ':bn'  => trim((string)($_POST['bank_name'] ?? '')),
        ':rib' => trim((string)($_POST['rib'] ?? '')),
        ':ib'  => trim((string)($_POST['iban_swift'] ?? '')),
        ':pn'  => trim((string)($_POST['payment_note'] ?? '')),
    ]);
    sr_out(['ok' => true, 'message' => 'Informations société, contact et RIB mises à jour en direct sur la page d\'accueil SaaS !']);
}

// 4. Owner: Approve / Contacted / Reject incoming service request
if ($action === 'handle_request') {
    $id     = (int)($_POST['request_id'] ?? 0);
    $status = trim((string)($_POST['status'] ?? 'approved'));
    $note   = trim((string)($_POST['owner_note'] ?? ''));

    if ($id <= 0 || !in_array($status, ['approved', 'contacted', 'rejected'], true)) {
        sr_out(['ok' => false, 'error' => 'Paramètres invalides.'], 400);
    }

    $conn->prepare("
        UPDATE saas_service_requests
        SET status = :st, owner_note = :note, handled_at = NOW()
        WHERE id = :id
    ")->execute([':st' => $status, ':note' => $note, ':id' => $id]);

    sr_out(['ok' => true, 'message' => 'Statut mis à jour (' . $status . ').']);
}

sr_out(['ok' => false, 'error' => 'Action inconnue.'], 400);
