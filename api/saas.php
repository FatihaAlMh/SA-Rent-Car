<?php
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();

header('Content-Type: application/json; charset=utf-8');

if (!gp_is_saas_owner()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Accès strictement réservé au SaaS Owner.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !gp_verify_csrf($_POST['_csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Jeton CSRF invalide. Rechargez la page.']);
    exit;
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/rbac.php';
gp_ensure_link_page_entitlement_schema($conn);

$ownerId = (int)$_SESSION['saas_owner_id'];
$action  = trim((string)($_POST['action'] ?? ''));

try {
    switch ($action) {
        case 'create_tenant':
            $name         = trim((string)($_POST['name'] ?? ''));
            $ownerName    = trim((string)($_POST['owner_name'] ?? ''));
            $city         = trim((string)($_POST['city'] ?? 'Casablanca'));
            $phone        = trim((string)($_POST['phone'] ?? ''));
            $adminEmail   = trim((string)($_POST['admin_email'] ?? ''));
            $adminPass    = (string)($_POST['admin_pass'] ?? '');
            $planId       = (int)($_POST['plan_id'] ?? 1);
            $billingCycle = ($_POST['billing_cycle'] ?? 'monthly') === 'yearly' ? 'yearly' : 'monthly';
            $status       = in_array($_POST['status'] ?? 'active', ['active', 'trial'], true) ? $_POST['status'] : 'active';
            $notes        = trim((string)($_POST['notes'] ?? ''));

            if ($name === '' || $adminEmail === '' || strlen($adminPass) < 6) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Nom de l\'agence, e-mail admin et mot de passe (min. 6 car.) sont obligatoires.']);
                exit;
            }
            if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'E-mail administrateur invalide.']);
                exit;
            }

            // Ensure admin email is unique across agents
            $dup = $conn->prepare('SELECT id FROM agent WHERE email = ? LIMIT 1');
            $dup->execute([$adminEmail]);
            if ($dup->fetchColumn()) {
                http_response_code(409);
                echo json_encode(['ok' => false, 'message' => 'Cet e-mail est déjà utilisé par un autre compte.']);
                exit;
            }

            // Fetch plan
            $stPlan = $conn->prepare('SELECT * FROM saas_plans WHERE id = ? LIMIT 1');
            $stPlan->execute([$planId]);
            $plan = $stPlan->fetch(PDO::FETCH_ASSOC);
            if (!$plan) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'message' => 'Plan d\'abonnement introuvable.']);
                exit;
            }

            // Unique slug
            $baseSlug = gp_slugify($name);
            $slug = $baseSlug;
            $n = 1;
            while (true) {
                $chk = $conn->prepare('SELECT id FROM saas_tenants WHERE slug = ? LIMIT 1');
                $chk->execute([$slug]);
                if (!$chk->fetchColumn()) break;
                $slug = $baseSlug . '-' . (++$n);
            }

            $startDate = date('Y-m-d');
            if ($status === 'trial') {
                $endDate = date('Y-m-d', strtotime('+14 days'));
            } else {
                $endDate = $billingCycle === 'yearly'
                    ? date('Y-m-d', strtotime('+1 year'))
                    : date('Y-m-d', strtotime('+1 month'));
            }

            gp_ensure_role_templates_table($conn);
            $conn->beginTransaction();

            // 1. Create Tenant
            $insT = $conn->prepare("
                INSERT INTO saas_tenants (name, slug, owner_name, email, phone, city, status, plan_id, billing_cycle, subscription_start, subscription_end, notes)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $insT->execute([$name, $slug, $ownerName, $adminEmail, $phone, $city, $status, $planId, $billingCycle, $startDate, $endDate, $notes]);
            $tenantId = (int)$conn->lastInsertId();

            // 2. Create Company Settings (`compte`)
            $parts = preg_split('/\s+/', $ownerName ?: $name, 2);
            $repNom = $parts[0] ?? $name;
            $repPre = $parts[1] ?? 'Admin';
            $conn->prepare("
                INSERT INTO compte (nom_ste, nom_repre, prenom_repre, adresse, ville, pays, email, tel, tva, devis, alert_chained, alert_vidange, alert_assur_visite, image, tenant_id)
                VALUES (?, ?, ?, ?, ?, 'Maroc', ?, ?, 20, 'MAD-Moroccan Dirham', 1000, 1000, 1, 'logo.png', ?)
            ")->execute([$name, $repNom, $repPre, $city, $city, $adminEmail, $phone, $tenantId]);

            // 3. Create Default Agency (`agence`)
            $conn->prepare("INSERT INTO agence (adresse, ville, tel, fax, email, tenant_id) VALUES (?, ?, ?, '', ?, ?)")
                 ->execute([$city, $city, $phone, $adminEmail, $tenantId]);
            $agenceId = (int)$conn->lastInsertId();

            // 4. Create Tenant Super Admin (`agent` + `role`)
            $conn->prepare("INSERT INTO agent (nom, prenom, sexe, tel, email, pass, role, id_agence, tenant_id) VALUES (?, ?, 'Homme', ?, ?, ?, ?, ?, ?)")
                 ->execute([$repNom, $repPre, $phone, $adminEmail, password_hash($adminPass, PASSWORD_DEFAULT), "Manager d'entreprise", $agenceId, $tenantId]);
            $agentId = (int)$conn->lastInsertId();
            gp_apply_role_preset($conn, $agentId, "Manager d'entreprise");

            // 5. Initial Subscription Payment (if active)
            if ($status === 'active') {
                $amt = $billingCycle === 'yearly' ? (float)$plan['price_yearly'] : (float)$plan['price_monthly'];
                $ref = 'INV-SAAS-' . date('Ymd') . '-' . $tenantId;
                $conn->prepare("
                    INSERT INTO saas_payments (tenant_id, plan_id, amount, currency, billing_cycle, period_start, period_end, payment_method, status, reference, notes)
                    VALUES (?, ?, ?, 'MAD', ?, ?, ?, 'Virement', 'paid', ?, 'Activation abonnement initial')
                ")->execute([$tenantId, $planId, $amt, $billingCycle, $startDate, $endDate, $ref]);
            }

            gp_saas_log($conn, $ownerId, $tenantId, 'tenant_created', "Nouveau tenant « {$name} » ({$slug}) sur plan {$plan['name']} ({$status})");
            if ($conn->inTransaction()) {
                $conn->commit();
            }
            gp_cache_invalidate_tenant($tenantId);
            gp_publish_event($conn, $tenantId, 'tenant.provisioned', ['tenant_id' => $tenantId, 'slug' => $slug, 'plan' => $plan['code']]);

            echo json_encode([
                'ok' => true,
                'tenant_id' => $tenantId,
                'slug' => $slug,
                'message' => "Tenant « {$name} » provisionné avec succès ! Compte admin : {$adminEmail}",
            ]);
            break;

        case 'update_tenant':
            $id           = (int)($_POST['id'] ?? 0);
            $name         = trim((string)($_POST['name'] ?? ''));
            $planId       = (int)($_POST['plan_id'] ?? 1);
            $status       = in_array($_POST['status'] ?? 'active', ['active', 'trial', 'suspended', 'expired'], true) ? $_POST['status'] : 'active';
            $billingCycle = ($_POST['billing_cycle'] ?? 'monthly') === 'yearly' ? 'yearly' : 'monthly';
            $subEnd       = trim((string)($_POST['subscription_end'] ?? ''));
            $notes        = trim((string)($_POST['notes'] ?? ''));
            $parseTri     = static function ($v): ?int {
                if ($v === '1' || $v === 1) return 1;
                if ($v === '0' || $v === 0) return 0;
                return null;
            };
            $ovrStorefront = $parseTri($_POST['override_storefront'] ?? '');
            $ovrLinkPage   = $parseTri($_POST['override_link_page'] ?? '');

            if ($id <= 0 || $name === '') {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Données invalides.']);
                exit;
            }

            $conn->prepare("
                UPDATE saas_tenants
                SET name=?, plan_id=?, status=?, billing_cycle=?, subscription_end=?, notes=?,
                    override_storefront=?, override_link_page=?
                WHERE id=?
            ")->execute([$name, $planId, $status, $billingCycle, $subEnd ?: null, $notes, $ovrStorefront, $ovrLinkPage, $id]);

            if (function_exists('gp_cache_invalidate_tenant')) {
                gp_cache_invalidate_tenant($id);
            }
            gp_saas_log($conn, $ownerId, $id, 'tenant_updated', "Mise à jour tenant « {$name} » : statut={$status}, plan=#{$planId}, vitrine=" . ($ovrStorefront === null ? 'plan' : $ovrStorefront) . ", link_page=" . ($ovrLinkPage === null ? 'plan' : $ovrLinkPage));
            echo json_encode(['ok' => true, 'message' => 'Tenant et droits d\'accès mis à jour avec succès.']);
            break;

        case 'toggle_status':
            $id = (int)($_POST['id'] ?? 0);
            $st = $conn->prepare('SELECT id, name, status FROM saas_tenants WHERE id = ? LIMIT 1');
            $st->execute([$id]);
            $t = $st->fetch(PDO::FETCH_ASSOC);
            if (!$t) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'message' => 'Tenant introuvable.']);
                exit;
            }
            $newStatus = ($t['status'] === 'suspended') ? 'active' : 'suspended';
            $conn->prepare('UPDATE saas_tenants SET status = ? WHERE id = ?')->execute([$newStatus, $id]);
            gp_saas_log($conn, $ownerId, $id, 'tenant_status_' . $newStatus, "Tenant « {$t['name']} » passé à « {$newStatus} »");
            echo json_encode(['ok' => true, 'status' => $newStatus, 'message' => "Statut mis à jour : {$newStatus}"]);
            break;

        case 'record_payment':
            $tenantId     = (int)($_POST['tenant_id'] ?? 0);
            $planId       = (int)($_POST['plan_id'] ?? 0);
            $amount       = (float)($_POST['amount'] ?? 0);
            $billingCycle = ($_POST['billing_cycle'] ?? 'monthly') === 'yearly' ? 'yearly' : 'monthly';
            $method       = trim((string)($_POST['payment_method'] ?? 'Virement'));
            $reference    = trim((string)($_POST['reference'] ?? ('PAY-' . date('YmdHis'))));
            $notes        = trim((string)($_POST['notes'] ?? ''));

            if ($tenantId <= 0 || $amount <= 0) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Tenant et montant valide requis.']);
                exit;
            }

            $stT = $conn->prepare('SELECT * FROM saas_tenants WHERE id = ? LIMIT 1');
            $stT->execute([$tenantId]);
            $t = $stT->fetch(PDO::FETCH_ASSOC);
            if (!$t) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'message' => 'Tenant introuvable.']);
                exit;
            }

            $usePlanId = $planId > 0 ? $planId : (int)$t['plan_id'];
            $baseStart = (!empty($t['subscription_end']) && $t['subscription_end'] >= date('Y-m-d'))
                ? $t['subscription_end']
                : date('Y-m-d');
            $newEnd = $billingCycle === 'yearly'
                ? date('Y-m-d', strtotime($baseStart . ' +1 year'))
                : date('Y-m-d', strtotime($baseStart . ' +1 month'));

            gp_ensure_role_templates_table($conn);
            $conn->beginTransaction();
            $conn->prepare("
                INSERT INTO saas_payments (tenant_id, plan_id, amount, currency, billing_cycle, period_start, period_end, payment_method, status, reference, notes)
                VALUES (?, ?, ?, 'MAD', ?, ?, ?, ?, 'paid', ?, ?)
            ")->execute([$tenantId, $usePlanId, $amount, $billingCycle, $baseStart, $newEnd, $method, $reference, $notes]);

            $conn->prepare("UPDATE saas_tenants SET status='active', plan_id=?, billing_cycle=?, subscription_end=? WHERE id=?")
                 ->execute([$usePlanId, $billingCycle, $newEnd, $tenantId]);

            gp_saas_log($conn, $ownerId, $tenantId, 'payment_recorded', "Paiement {$amount} MAD ({$method}, réf. {$reference}) — abonnement prolongé jusqu'au {$newEnd}");
            $conn->commit();
            gp_cache_invalidate_tenant($tenantId);
            gp_publish_event($conn, $tenantId, 'payment.recorded', ['amount' => $amount, 'period_end' => $newEnd, 'reference' => $reference]);

            echo json_encode(['ok' => true, 'message' => "Paiement enregistré et abonnement prolongé jusqu'au {$newEnd}."]);
            break;

        case 'impersonate_tenant':
            $tenantId = (int)($_POST['tenant_id'] ?? 0);
            $stA = $conn->prepare("SELECT id, email FROM agent WHERE tenant_id = ? ORDER BY (role = 'Manager d''entreprise') DESC, id ASC LIMIT 1");
            $stA->execute([$tenantId]);
            $agent = $stA->fetch(PDO::FETCH_ASSOC);
            if (!$agent) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'message' => 'Aucun compte utilisateur trouvé pour ce tenant.']);
                exit;
            }
            $_SESSION['id_Gbutkm']          = (int)$agent['id'];
            $_SESSION['tenant_id']          = $tenantId;
            $_SESSION['saas_impersonating'] = true;
            gp_saas_log($conn, $ownerId, $tenantId, 'impersonate_start', "Accès support SaaS Owner sur tenant #{$tenantId} ({$agent['email']})");
            echo json_encode(['ok' => true, 'redirect' => 'index.php']);
            break;

        case 'save_plan':
            $id           = (int)($_POST['id'] ?? 0);
            $name         = trim((string)($_POST['name'] ?? ''));
            $desc         = trim((string)($_POST['description'] ?? ''));
            $priceMonthly = (float)($_POST['price_monthly'] ?? 0);
            $priceYearly  = (float)($_POST['price_yearly'] ?? 0);
            $maxVehicles  = (int)($_POST['max_vehicles'] ?? 20);
            $maxUsers     = (int)($_POST['max_users'] ?? 5);
            $maxAgencies   = (int)($_POST['max_agencies'] ?? 2);
            $features      = trim((string)($_POST['features'] ?? ''));
            $canStorefront = !empty($_POST['can_storefront']) ? 1 : 0;
            $canLinkPage   = !empty($_POST['can_link_page']) ? 1 : 0;

            if ($name === '') {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Le nom du plan est obligatoire.']);
                exit;
            }

            if ($id > 0) {
                $conn->prepare("
                    UPDATE saas_plans
                    SET name=?, description=?, price_monthly=?, price_yearly=?, max_vehicles=?, max_users=?, max_agencies=?, features=?, can_storefront=?, can_link_page=?
                    WHERE id=?
                ")->execute([$name, $desc, $priceMonthly, $priceYearly, $maxVehicles, $maxUsers, $maxAgencies, $features, $canStorefront, $canLinkPage, $id]);
                gp_saas_log($conn, $ownerId, null, 'plan_updated', "Plan « {$name} » mis à jour ({$priceMonthly} MAD/mois, vitrine={$canStorefront}, link_page={$canLinkPage})");
                echo json_encode(['ok' => true, 'message' => "Plan « {$name} » mis à jour."]);
            } else {
                $code = gp_slugify($name);
                $conn->prepare("
                    INSERT INTO saas_plans (code, name, description, price_monthly, price_yearly, max_vehicles, max_users, max_agencies, features, can_storefront, can_link_page)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ")->execute([$code, $name, $desc, $priceMonthly, $priceYearly, $maxVehicles, $maxUsers, $maxAgencies, $features, $canStorefront, $canLinkPage]);
                gp_saas_log($conn, $ownerId, null, 'plan_created', "Nouveau plan « {$name} » créé ({$priceMonthly} MAD/mois)");
                echo json_encode(['ok' => true, 'message' => "Nouveau plan « {$name} » créé."]);
            }
            break;

        case 'delete_tenant':
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 1) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'Impossible de supprimer le tenant principal #1.']);
                exit;
            }
            $st = $conn->prepare('SELECT name FROM saas_tenants WHERE id = ? LIMIT 1');
            $st->execute([$id]);
            $tName = $st->fetchColumn();
            if (!$tName) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'message' => 'Tenant introuvable.']);
                exit;
            }
            gp_ensure_role_templates_table($conn);
            $conn->beginTransaction();
            // Delete agents' roles, then tenant rows
            $aIds = $conn->prepare('SELECT id FROM agent WHERE tenant_id = ?');
            $aIds->execute([$id]);
            foreach ($aIds->fetchAll(PDO::FETCH_COLUMN) as $aid) {
                $conn->prepare('DELETE FROM role WHERE code_agent = ?')->execute([(int)$aid]);
            }
            foreach (['agent', 'agence', 'compte', 'saas_payments'] as $tbl) {
                $conn->prepare("DELETE FROM `{$tbl}` WHERE tenant_id = ?")->execute([$id]);
            }
            $conn->prepare('DELETE FROM saas_tenants WHERE id = ?')->execute([$id]);
            gp_saas_log($conn, $ownerId, null, 'tenant_deleted', "Tenant #{$id} « {$tName} » supprimé");
            $conn->commit();
            gp_cache_invalidate_tenant($id);
            echo json_encode(['ok' => true, 'message' => "Tenant « {$tName} » supprimé."]);
            break;

        case 'save_feature_flag':
            $flagKey = preg_replace('/[^a-zA-Z0-9_.-]/', '', (string)($_POST['flag_key'] ?? ''));
            $enabled = !empty($_POST['is_enabled']) ? 1 : 0;
            $pct     = max(0, min(100, (int)($_POST['rollout_pct'] ?? 100)));
            $allow   = trim((string)($_POST['allowed_tenants'] ?? ''));
            if ($flagKey === '') {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Clé de feature flag requise.']);
                exit;
            }
            $conn->prepare("
                INSERT INTO sys_feature_flags (flag_key, is_enabled, rollout_pct, allowed_tenants)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE is_enabled=VALUES(is_enabled), rollout_pct=VALUES(rollout_pct), allowed_tenants=VALUES(allowed_tenants)
            ")->execute([$flagKey, $enabled, $pct, $allow]);
            gp_saas_log($conn, $ownerId, null, 'feature_flag_updated', "Flag {$flagKey}: enabled={$enabled}, rollout={$pct}%");
            echo json_encode(['ok' => true, 'message' => "Feature flag « {$flagKey} » mis à jour ({$pct}%)."]);
            break;

        case 'flush_queue':
            $res = gp_process_queue_batch($conn, 30);
            gp_saas_log($conn, $ownerId, null, 'queue_flushed', "File traitée : {$res['completed']} complété(s), {$res['retried']} retenté(s), {$res['dlq']} DLQ");
            echo json_encode(['ok' => true, 'stats' => $res, 'message' => "Traitement terminé : {$res['completed']} complété(s), {$res['retried']} réessayé(s), {$res['dlq']} envoyé(s) en DLQ."]);
            break;

        case 'retry_dlq':
            $dlqId = (int)($_POST['id'] ?? 0);
            $st = $conn->prepare('SELECT * FROM sys_dead_letter_queue WHERE id = ? LIMIT 1');
            $st->execute([$dlqId]);
            $dlq = $st->fetch(PDO::FETCH_ASSOC);
            if (!$dlq) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'message' => 'Entrée DLQ introuvable.']);
                exit;
            }
            $conn->beginTransaction();
            $conn->prepare("
                INSERT INTO sys_job_queue (tenant_id, topic, payload, status, attempts, max_attempts, available_at)
                VALUES (?, ?, ?, 'pending', 0, 5, NOW())
            ")->execute([(int)$dlq['tenant_id'], $dlq['topic'], $dlq['payload']]);
            $conn->prepare('DELETE FROM sys_dead_letter_queue WHERE id = ?')->execute([$dlqId]);
            $conn->commit();
            echo json_encode(['ok' => true, 'message' => 'Job DLQ remis en file d\'attente.']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'Action inconnue.']);
    }
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
