<?php
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();
require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/rbac.php';
require_once dirname(__DIR__) . '/function/code_orders.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !gp_verify_csrf($_POST['_csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Jeton CSRF invalide ou session expirée.']);
    exit;
}

gp_ensure_code_orders_table($conn);
$action = trim((string)($_POST['action'] ?? ''));

function gp_save_uploaded_proof(array $file, string $orderRef): array
{
    $allowed = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];
    $orig = basename((string)$file['name']);
    $ext  = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        return ['ok' => false, 'message' => 'Format de facture non autorisé (PDF, JPG, PNG ou WEBP uniquement).'];
    }
    if ((int)$file['size'] > 8 * 1024 * 1024) {
        return ['ok' => false, 'message' => 'La facture dépasse la taille maximale de 8 Mo.'];
    }
    $dir = dirname(__DIR__) . '/storage/payment_proofs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    $safe = 'PROOF_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $orderRef) . '_' . time() . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $safe)) {
        return ['ok' => false, 'message' => 'Impossible d\'enregistrer le fichier de facture.'];
    }
    return ['ok' => true, 'file' => $safe, 'orig' => $orig];
}

try {
    // 1. Tenant Admin places a paid extra codebase order (with optional or required payment invoice upload)
    if ($action === 'create_order') {
        if (empty($_SESSION['id_Gbutkm'])) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'message' => 'Connexion requise.']);
            exit;
        }
        $tid = gp_tenant_id();
        gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);
        if (!gp_is_super_admin()) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'Seul l\'administrateur de l\'agence peut commander le code source.']);
            exit;
        }

        $domain = trim((string)($_POST['custom_domain'] ?? ''));
        $notes  = trim((string)($_POST['notes'] ?? ''));
        if ($domain === '') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Veuillez saisir votre nom de domaine personnel (ex: www.monagence.ma).']);
            exit;
        }

        $orderRef = 'CODE-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        $price = gp_code_order_default_price();

        $proofFile = null;
        $proofOrig = null;
        $proofAt   = null;
        if (!empty($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
            $up = gp_save_uploaded_proof($_FILES['payment_proof'], $orderRef);
            if (!$up['ok']) {
                http_response_code(422);
                echo json_encode($up);
                exit;
            }
            $proofFile = $up['file'];
            $proofOrig = $up['orig'];
            $proofAt   = date('Y-m-d H:i:s');
        }

        // Auto-generate storefront-only ZIP connected to SA Rent Car API
        $pkgDir = dirname(__DIR__) . '/storage/code_packages';
        $safeZipName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $orderRef) . '_vitrine_connectee.zip';
        $origZipName = $orderRef . '_site_vitrine.zip';
        $zipOk = gp_generate_tenant_site_zip($conn, $tid, $domain, $pkgDir . '/' . $safeZipName);

        $st = $conn->prepare("
            INSERT INTO saas_code_orders
                (tenant_id, order_ref, custom_domain, notes, price_mad, payment_status, status,
                 payment_proof_file, payment_proof_original_name, payment_proof_uploaded_at,
                 package_file, package_original_name)
            VALUES (?, ?, ?, ?, ?, 'pending', 'pending_payment', ?, ?, ?, ?, ?)
        ");
        $st->execute([
            $tid, $orderRef, $domain, $notes, $price,
            $proofFile, $proofOrig, $proofAt,
            $zipOk ? $safeZipName : null, $zipOk ? $origZipName : null,
        ]);

        $msg = $proofFile
            ? "Commande {$orderRef} et facture de paiement envoyées ! L'administrateur SA Rent Car validera votre paiement et débloquera le téléchargement du ZIP."
            : "Commande {$orderRef} créée ({$price} MAD extra). Veuillez maintenant envoyer votre facture/reçu de paiement ci-dessous pour que SA Rent Car vous livre le code source.";

        echo json_encode(['ok' => true, 'order_ref' => $orderRef, 'message' => $msg]);
        exit;
    }

    // 2. Tenant Admin uploads payment invoice / proof on an existing order
    if ($action === 'upload_proof') {
        if (empty($_SESSION['id_Gbutkm'])) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'message' => 'Connexion requise.']);
            exit;
        }
        $tid = gp_tenant_id();
        gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);
        if (!gp_is_super_admin()) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'Accès refusé.']);
            exit;
        }
        $orderId = (int)($_POST['order_id'] ?? 0);
        $chk = $conn->prepare("SELECT id, order_ref FROM saas_code_orders WHERE id = ? AND tenant_id = ? LIMIT 1");
        $chk->execute([$orderId, $tid]);
        $order = $chk->fetch(PDO::FETCH_ASSOC);
        if (!$order) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Commande introuvable.']);
            exit;
        }
        if (empty($_FILES['payment_proof']) || $_FILES['payment_proof']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Veuillez sélectionner votre fichier de facture (PDF, JPG ou PNG).']);
            exit;
        }
        $up = gp_save_uploaded_proof($_FILES['payment_proof'], (string)$order['order_ref']);
        if (!$up['ok']) {
            http_response_code(422);
            echo json_encode($up);
            exit;
        }
        $conn->prepare("
            UPDATE saas_code_orders
            SET payment_proof_file = ?, payment_proof_original_name = ?, payment_proof_uploaded_at = NOW(),
                status = IF(status = 'pending_payment', 'in_progress', status)
            WHERE id = ? AND tenant_id = ?
        ")->execute([$up['file'], $up['orig'], $orderId, $tid]);

        echo json_encode([
            'ok'      => true,
            'message' => 'Facture de paiement envoyée avec succès ! SA Rent Car peut maintenant valider et vous livrer le code source.',
        ]);
        exit;
    }

    // 3. SaaS Owner delivers package (STRICTLY BLOCKED until payment_proof_file is uploaded by tenant!)
    if ($action === 'deliver_order') {
        if (!gp_is_saas_owner()) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'Accès réservé au SaaS Owner.']);
            exit;
        }
        $orderId    = (int)($_POST['order_id'] ?? 0);
        $adminNotes = trim((string)($_POST['admin_notes'] ?? ''));
        $markPaid   = !empty($_POST['mark_paid']);
        $autoGen    = !isset($_POST['auto_generate']) || !empty($_POST['auto_generate']);

        $st = $conn->prepare("SELECT * FROM saas_code_orders WHERE id = ? LIMIT 1");
        $st->execute([$orderId]);
        $order = $st->fetch(PDO::FETCH_ASSOC);
        if (!$order) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Commande introuvable.']);
            exit;
        }

        // Strict business rule: Tenant MUST have sent the payment invoice/proof first!
        if (empty($order['payment_proof_file'])) {
            http_response_code(422);
            echo json_encode([
                'ok'      => false,
                'message' => 'Livraison bloquée : le tenant doit d\'abord envoyer sa facture / preuve de paiement avant de recevoir le code source.',
            ]);
            exit;
        }

        $pkgDir = dirname(__DIR__) . '/storage/code_packages';
        if (!is_dir($pkgDir)) {
            @mkdir($pkgDir, 0775, true);
        }

        $savedFile = (string)($order['package_file'] ?? '');
        $origName  = (string)($order['package_original_name'] ?? '');

        if (!empty($_FILES['package_zip']) && $_FILES['package_zip']['error'] === UPLOAD_ERR_OK) {
            $upName = basename((string)$_FILES['package_zip']['name']);
            $ext = strtolower(pathinfo($upName, PATHINFO_EXTENSION));
            if (!in_array($ext, ['zip', 'rar', 'gz', 'tar'], true)) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Format non autorisé. Veuillez téléverser un fichier .zip.']);
                exit;
            }
            $savedFile = preg_replace('/[^A-Za-z0-9_\-]/', '_', $order['order_ref']) . '_' . time() . '.' . $ext;
            $origName  = $upName;
            if (!move_uploaded_file($_FILES['package_zip']['tmp_name'], $pkgDir . '/' . $savedFile)) {
                http_response_code(500);
                echo json_encode(['ok' => false, 'message' => 'Échec du téléversement du fichier ZIP.']);
                exit;
            }
        } elseif ($autoGen || $savedFile === '' || !is_file($pkgDir . '/' . basename($savedFile))) {
            $savedFile = preg_replace('/[^A-Za-z0-9_\-]/', '_', $order['order_ref']) . '_vitrine_connectee.zip';
            $origName  = $order['order_ref'] . '_site_vitrine.zip';
            if (!gp_generate_tenant_site_zip($conn, (int)$order['tenant_id'], (string)$order['custom_domain'], $pkgDir . '/' . $savedFile)) {
                http_response_code(500);
                echo json_encode(['ok' => false, 'message' => 'Impossible de générer le ZIP automatiquement.']);
                exit;
            }
        }

        $payStatus = ($markPaid || $order['payment_status'] === 'paid') ? 'paid' : 'pending';

        $conn->beginTransaction();
        $upd = $conn->prepare("
            UPDATE saas_code_orders
            SET package_file = ?, package_original_name = ?, admin_notes = ?,
                payment_status = ?, status = 'delivered', delivered_at = NOW()
            WHERE id = ?
        ");
        $upd->execute([$savedFile, $origName, $adminNotes, $payStatus, $orderId]);

        if ($markPaid && $order['payment_status'] !== 'paid') {
            $pChk = $conn->prepare("SELECT COUNT(*) FROM saas_payments WHERE reference = ?");
            $pChk->execute([$order['order_ref']]);
            if ((int)$pChk->fetchColumn() === 0) {
                $tPlanId = (int)$conn->query("SELECT COALESCE(plan_id, 1) FROM saas_tenants WHERE id = " . (int)$order['tenant_id'])->fetchColumn();
                $pIns = $conn->prepare("
                    INSERT INTO saas_payments (tenant_id, plan_id, amount, currency, billing_cycle, payment_method, status, reference, paid_at, notes)
                    VALUES (?, ?, ?, 'MAD', 'monthly', 'Virement / Extra', 'paid', ?, NOW(), ?)
                ");
                $pIns->execute([
                    (int)$order['tenant_id'],
                    max(1, $tPlanId),
                    (float)$order['price_mad'],
                    $order['order_ref'],
                    'Service Extra Code Source — Domaine ' . $order['custom_domain'],
                ]);
            }
        }
        $conn->commit();

        echo json_encode([
            'ok'      => true,
            'message' => "Paiement validé & code source site vitrine envoyé au tenant ({$order['order_ref']}) !",
        ]);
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
