<?php
require_once __DIR__ . '/security.php';
gp_start_session();

if (!defined('MYSQL_BOTH'))  define('MYSQL_BOTH', MYSQLI_BOTH);
if (!defined('MYSQL_NUM'))   define('MYSQL_NUM', MYSQLI_NUM);
if (!defined('MYSQL_ASSOC')) define('MYSQL_ASSOC', MYSQLI_ASSOC);

$datenow = date("Ymd");
$timenow = date("hisa");
$code_rand = rand(100, 99999);
$codedatenow = $datenow . $timenow;
$randcar = $codedatenow . '_' . $code_rand;

include_once(__DIR__ . '/connection_BD/index.php');
require_once(__DIR__ . '/saas.php');
require_once(__DIR__ . '/rbac.php');

// Enforce tenant subscription status on every request
$gpTenantId = gp_tenant_id();
$gpTenantCheck = gp_check_tenant_access($conn, $gpTenantId);
if (!$gpTenantCheck['allowed']) {
    if (!headers_sent()) {
        header('Location: tenant_suspended.php?reason=' . urlencode($gpTenantCheck['reason']));
        exit;
    }
    echo '<script>window.location.href="tenant_suspended.php?reason=' . e($gpTenantCheck['reason']) . '";</script>';
    exit;
}
$gpTenantInfo = $gpTenantCheck['tenant'];

gp_enforce_current_page($conn);

// Enforce Plan-level feature entitlements (no extra features beyond paid plan)
$__curPage = strtolower(basename($_SERVER['PHP_SELF'] ?? ''));
$__planGates = [
    'fleet_analytics.php'      => ['feature' => 'analytics',        'label' => 'Analytics & ROI Flotte (Plan Business Pro requis)'],
    'tenant_site_settings.php' => ['feature' => 'storefront',       'label' => 'Personnalisation Site Vitrine (Plan Business Pro requis)'],
    'enterprise_support.php'   => ['feature' => 'priority_support', 'label' => 'Support Prioritaire (Plan Enterprise Illimité requis)'],
    'enterprise_api.php'       => ['feature' => 'exports_api',      'label' => 'Exports Avancés & API (Plan Enterprise Illimité requis)'],
];
if (isset($__planGates[$__curPage]) && !gp_plan_allows($conn, $gpTenantId, $__planGates[$__curPage]['feature'])) {
    http_response_code(403);
    $__lbl = $__planGates[$__curPage]['label'];
    if (!headers_sent()) {
        header('Location: error2.php?denied=' . urlencode($__lbl));
        exit;
    }
    echo '<script>window.location.href="error2.php?denied=' . urlencode($__lbl) . '";</script>';
    exit;
}

include(__DIR__ . '/select/select_setting.php');
include(__DIR__ . '/select/stat1_Y_link.php');
include(__DIR__ . '/select/select_info_account.php');

// Live alert summary for header notification bell (STRICTLY scoped to current tenant)
$gpAlertItems = [];
$gpToday = date('Y-m-d');
$gpWarnMonths = max(1, (int)($alert_assur_visite ?? 1));
$gpWarnVidange = (int)($alert_vidange ?? 1000);

try {
    // 0. Incoming Public Website Reservations (highest priority notification for staff!)
    if (gp_can_any(['reservation', 'contrat']) || gp_is_super_admin()) {
        $hasPbv = $conn->query("SHOW TABLES LIKE 'public_booking_vouchers'")->fetchColumn();
        if ($hasPbv) {
            try { $conn->exec("ALTER TABLE public_booking_vouchers ADD COLUMN IF NOT EXISTS is_seen TINYINT(1) NOT NULL DEFAULT 0"); } catch (Throwable $e0) {}
            $qWebRes = $conn->query("
                SELECT pbv.id, pbv.voucher_code, pbv.date_livraison, pbv.date_reception, pbv.total_amount,
                       c.nom, c.prenom, v.marque, v.modele
                FROM public_booking_vouchers pbv
                LEFT JOIN client c ON c.id = pbv.client_id
                LEFT JOIN vehicule v ON v.id = pbv.vehicule_id
                WHERE pbv.tenant_id = {$gpTenantId} AND pbv.is_seen = 0
                ORDER BY pbv.id DESC
                LIMIT 8
            ");
            foreach ($qWebRes->fetchAll() as $wr) {
                $gpAlertItems[] = [
                    'icon'  => 'fa-globe text-primary',
                    'title' => 'Nouvelle Réservation Web · ' . $wr['voucher_code'],
                    'sub'   => trim(($wr['prenom'] ?? '') . ' ' . ($wr['nom'] ?? '')) . ' · ' . trim(($wr['marque'] ?? '') . ' ' . ($wr['modele'] ?? '')) . ' (' . $wr['date_livraison'] . ' → ' . $wr['date_reception'] . ') · ' . number_format((float)$wr['total_amount'], 0, ',', ' ') . ' ' . ($devis ?? 'MAD'),
                    'url'   => 'list_reservation.php?voucher=' . (int)$wr['id'],
                ];
            }
        }
    }

    $qAssur = $conn->query("SELECT id, matricule, marque, assurance FROM vehicule WHERE tenant_id = {$gpTenantId} AND assurance IS NOT NULL AND assurance != '0000-00-00' AND TIMESTAMPDIFF(MONTH, '{$gpToday}', assurance) < {$gpWarnMonths} LIMIT 5");
    foreach ($qAssur->fetchAll() as $a) {
        $gpAlertItems[] = [
            'icon' => 'fa-shield-halved text-danger',
            'title' => 'Assurance : ' . $a['marque'] . ' (' . strtoupper((string)$a['matricule']) . ')',
            'sub' => 'Échéance : ' . $a['assurance'],
            'url' => 'list_car.php?idcar=' . (int)$a['id'],
        ];
    }
    $qVis = $conn->query("SELECT id, matricule, marque, visit_tech FROM vehicule WHERE tenant_id = {$gpTenantId} AND visit_tech IS NOT NULL AND visit_tech != '0000-00-00' AND TIMESTAMPDIFF(MONTH, '{$gpToday}', visit_tech) < {$gpWarnMonths} LIMIT 5");
    foreach ($qVis->fetchAll() as $v) {
        $gpAlertItems[] = [
            'icon' => 'fa-clipboard-check text-warning',
            'title' => 'Visite technique : ' . $v['marque'] . ' (' . strtoupper((string)$v['matricule']) . ')',
            'sub' => 'Échéance : ' . $v['visit_tech'],
            'url' => 'list_car.php?idcar=' . (int)$v['id'],
        ];
    }
    $qVid = $conn->query("SELECT id, matricule, marque, (vidange - km_compteur) AS rest FROM vehicule WHERE tenant_id = {$gpTenantId} AND vidange > 0 AND (vidange - km_compteur) <= {$gpWarnVidange} LIMIT 5");
    foreach ($qVid->fetchAll() as $vd) {
        $gpAlertItems[] = [
            'icon' => 'fa-oil-can text-warning',
            'title' => 'Vidange : ' . $vd['marque'] . ' (' . strtoupper((string)$vd['matricule']) . ')',
            'sub' => 'Reste ' . (int)$vd['rest'] . ' km',
            'url' => 'list_Vidange.php?idcar=' . (int)$vd['id'],
        ];
    }
    $qLate = $conn->query("SELECT t.num_contrat, t.date_reception, v.matricule FROM contrat t LEFT JOIN vehicule v ON v.id=t.id_vehicule WHERE t.tenant_id = {$gpTenantId} AND (t.km_retour IS NULL OR t.km_retour = 0) AND t.date_reception < CURDATE() ORDER BY t.date_reception DESC LIMIT 5");
    foreach ($qLate->fetchAll() as $lt) {
        $gpAlertItems[] = [
            'icon' => 'fa-clock text-danger',
            'title' => 'Retour en retard : ' . $lt['num_contrat'],
            'sub' => strtoupper((string)$lt['matricule']) . ' · prévu le ' . $lt['date_reception'],
            'url' => 'fleet_operations.php',
        ];
    }
} catch (Throwable $e) {
    // Non-blocking
}

$gpAlertCount = count($gpAlertItems);
$gpUserInitials = strtoupper(substr((string)($nom ?? 'A'), 0, 1) . substr((string)($prenom ?? 'G'), 0, 1));
$gpUserFull = trim(($nom ?? '') . ' ' . ($prenom ?? ''));
$gpFirstName = !empty($prenom) ? $prenom : ($nom ?? 'Admin');
$gpPresets = gp_role_presets();
$gpRoleInfo = $gpPresets[$role ?? ''] ?? null;
$gpRoleLabel = $gpRoleInfo ? $gpRoleInfo['label'] : (!empty($role) ? $role : 'Agent de comptoir');
$gpRoleBadge = $gpRoleInfo ? $gpRoleInfo['badge'] : 'gp-pill-primary';
?>
<!-- GeoParc Royal Blue Design System Assets -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="css/modern-ui.css?v=2026-royal4">
<script>
(function(){
    // Royal Blue Light theme is default; dark navy applies when saved as 'dark'
    if (localStorage.getItem('gp_theme') !== 'dark') {
        document.documentElement.setAttribute('data-theme', 'light');
    }
})();
</script>

<header class="header">
    <?php if (!empty($_SESSION['saas_impersonating']) && !empty($_SESSION['saas_owner_id'])): ?>
    <div class="container-fluid mb-2">
        <div class="d-flex align-items-center justify-content-between flex-wrap px-3 py-2" style="background:linear-gradient(95deg, rgba(37,99,235,0.16), rgba(56,189,248,0.12)); border:1px solid var(--gp-pill-active-border); border-radius:14px; font-size:0.82rem; gap:10px;">
            <span>
                <i class="fa-solid fa-crown mr-2" style="color:var(--gp-primary);"></i>
                <strong>Mode Support SaaS Owner</strong> — Vous consultez le tenant <strong><?php echo e($gpTenantInfo['name'] ?? ('#' . $gpTenantId)); ?></strong>
                (Plan <?php echo e($gpTenantInfo['plan_name'] ?? 'Pro'); ?>)
            </span>
            <a href="saas_exit_impersonate.php" class="btn btn-sm btn-primary py-1 px-3">
                <i class="fa-solid fa-arrow-left mr-1"></i> Retour Console SaaS
            </a>
        </div>
    </div>
    <?php endif; ?>
    <div class="container-fluid">
        <div class="gp-header-inner">
            <!-- Left: Mobile Sidebar Toggle + Greeting -->
            <div class="gp-header-left">
                <button type="button" class="gp-mobile-toggle" id="gpMobileMenuBtn" aria-label="Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <h2 class="gp-greeting-title">
                        Bienvenue, <span class="accent"><?php echo e($gpFirstName); ?></span>
                    </h2>
                    <div class="gp-greeting-sub">
                        <?php echo e($nom_ste ?? 'SA Rent Car'); ?> · Vue d'ensemble du parc automobile
                    </div>
                </div>
            </div>

            <!-- Right: Pill Search + Circular Action Buttons + User Profile -->
            <ul class="gp-header-actions">
                <li>
                    <button type="button" class="gp-search-trigger" id="gpSearchTrigger">
                        <span><i class="fa-solid fa-magnifying-glass mr-2"></i>Rechercher…</span>
                        <span class="gp-kbd">Ctrl K</span>
                    </button>
                </li>

                <!-- Quick Create -->
                <?php if (gp_can_any(['contrat', 'reservation', 'devis', 'client', 'vehicule'])): ?>
                <li class="dropdown">
                    <a href="#" class="gp-icon-btn gp-icon-btn-primary" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa-solid fa-plus"></i>
                        <span class="d-none d-md-inline">Nouveau</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <?php if (gp_can('contrat')): ?>
                            <a class="dropdown-item" href="add_contrat.php"><i class="fa-solid fa-file-signature"></i> Nouveau contrat</a>
                        <?php endif; ?>
                        <?php if (gp_can('reservation')): ?>
                            <a class="dropdown-item" href="add_reservation.php"><i class="fa-solid fa-calendar-plus"></i> Nouvelle réservation</a>
                        <?php endif; ?>
                        <?php if (gp_can('devis')): ?>
                            <a class="dropdown-item" href="add_devis.php"><i class="fa-solid fa-file-lines"></i> Nouveau devis</a>
                        <?php endif; ?>
                        <?php if (gp_can_any(['client', 'vehicule'])): ?>
                            <div class="dropdown-divider"></div>
                        <?php endif; ?>
                        <?php if (gp_can('client')): ?>
                            <a class="dropdown-item" href="add_client.php"><i class="fa-solid fa-user-plus"></i> Nouveau client</a>
                        <?php endif; ?>
                        <?php if (gp_can('vehicule')): ?>
                            <a class="dropdown-item" href="add_car.php?v=<?php echo e($randcar); ?>"><i class="fa-solid fa-car"></i> Nouveau véhicule</a>
                        <?php endif; ?>
                        <?php if (gp_can_any(['reservation', 'contrat', 'vehicule'])): ?>
                            <a class="dropdown-item" href="check_vehicule.php"><i class="fa-solid fa-magnifying-glass"></i> Vérifier disponibilité</a>
                        <?php endif; ?>
                    </div>
                </li>
                <?php endif; ?>

                <!-- Alerts Bell -->
                <li class="dropdown">
                    <a href="#" class="gp-icon-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Alertes & notifications">
                        <i class="fa-regular fa-bell"></i>
                        <?php if ($gpAlertCount > 0): ?>
                            <span class="gp-badge-count"><?php echo $gpAlertCount; ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right gp-notif-menu">
                        <div class="gp-notif-head">
                            <span>Centre d'alertes</span>
                            <span class="gp-pill <?php echo $gpAlertCount > 0 ? 'gp-pill-danger' : 'gp-pill-success'; ?>">
                                <?php echo $gpAlertCount; ?> active(s)
                            </span>
                        </div>
                        <?php if ($gpAlertCount === 0): ?>
                            <div class="p-3 text-center text-muted" style="font-size:0.82rem;">
                                <i class="fa-solid fa-circle-check text-success mb-1 d-block" style="font-size:1.4rem;"></i>
                                Tout est à jour !
                            </div>
                        <?php else: ?>
                            <?php foreach ($gpAlertItems as $al): ?>
                                <a class="gp-notif-item" href="<?php echo e($al['url']); ?>">
                                    <i class="fa-solid <?php echo e($al['icon']); ?> mt-1"></i>
                                    <div>
                                        <div style="font-weight:600;"><?php echo e($al['title']); ?></div>
                                        <div class="text-muted" style="font-size:0.74rem;"><?php echo e($al['sub']); ?></div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <div class="p-2 text-center">
                            <a href="list_reservation.php" style="font-size:0.78rem; font-weight:600; margin-right:10px;">Réservations Web &rarr;</a>
                            <a href="fleet_operations.php" style="font-size:0.78rem; font-weight:600;">Opérations &rarr;</a>
                        </div>
                    </div>
                </li>

                <?php if (gp_can('client') || gp_is_super_admin()): ?>
                <div id="gpWebLeadToastHost" style="position:fixed; bottom:22px; left:22px; z-index:9999; display:flex; flex-direction:column; gap:10px; max-width:370px;"></div>
                <script>
                (function () {
                    var shownLeads = {};
                    window.gpClaimWebLead = function (clientId, btn) {
                        if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i>Prise en charge...'; }
                        fetch('api/web_leads.php?action=claim', {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ client_id: clientId })
                        })
                        .then(function (r) { return r.json(); })
                        .then(function (res) {
                            if (res && res.ok) {
                                if (btn) {
                                    btn.className = 'btn btn-success btn-sm w-100 py-1';
                                    btn.innerHTML = '<i class="fa-solid fa-check mr-1"></i>Client dans votre portefeuille !';
                                }
                                setTimeout(function () { window.location.href = 'details_client.php?idclient=' + clientId; }, 900);
                            } else {
                                if (btn) {
                                    btn.className = 'btn btn-secondary btn-sm w-100 py-1';
                                    btn.innerHTML = '<i class="fa-solid fa-lock mr-1"></i>' + ((res && res.error) ? res.error : 'Déjà pris en charge');
                                }
                                setTimeout(function () {
                                    var card = btn && btn.closest('.gp-lead-toast');
                                    if (card) card.remove();
                                }, 2800);
                            }
                        })
                        .catch(function () {
                            if (btn) { btn.disabled = false; btn.textContent = 'Réessayer'; }
                        });
                    };

                    function pollWebLeads() {
                        fetch('api/web_leads.php?action=poll', { credentials: 'same-origin' })
                            .then(function (r) { return r.ok ? r.json() : null; })
                            .then(function (res) {
                                if (!res || !res.ok || !Array.isArray(res.leads)) return;
                                var host = document.getElementById('gpWebLeadToastHost');
                                if (!host) return;
                                var activeIds = {};
                                res.leads.forEach(function (lead) { activeIds[String(lead.id)] = true; });
                                // Remove toasts that were already claimed by another agent
                                Array.prototype.forEach.call(host.querySelectorAll('.gp-lead-toast'), function (el) {
                                    var lid = el.getAttribute('data-lead-id');
                                    if (lid && !activeIds[lid]) el.remove();
                                });
                                res.leads.forEach(function (lead) {
                                    var key = String(lead.id);
                                    if (!shownLeads[key] && host.children.length < 2) {
                                        shownLeads[key] = true;
                                        var toast = document.createElement('div');
                                        toast.className = 'gp-lead-toast';
                                        toast.setAttribute('data-lead-id', key);
                                        toast.style.cssText = 'background:var(--gp-surface);color:var(--gp-text);border:1.5px solid #0ea5e9;border-radius:16px;padding:14px 16px;box-shadow:0 18px 42px -12px rgba(14,165,233,0.38);font-size:0.82rem;';
                                        toast.innerHTML =
                                            '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">' +
                                                '<strong style="color:#0284c7;"><i class="fa-solid fa-user-plus mr-1"></i>Nouveau Client Web (Libre)</strong>' +
                                                '<button type="button" onclick="this.closest(\'.gp-lead-toast\').remove()" style="border:none;background:none;color:var(--gp-text-muted);cursor:pointer;font-size:1rem;line-height:1;">&times;</button>' +
                                            '</div>' +
                                            '<div style="font-weight:700;">' + (lead.prenom || '') + ' ' + (lead.nom || '') + '</div>' +
                                            '<div style="color:var(--gp-text-muted);font-size:0.75rem;margin:3px 0 8px;">' + (lead.tel || '—') + ' · ' + (lead.email || '—') + '<br><em>Premier arrivé, premier servi !</em></div>' +
                                            '<button type="button" onclick="gpClaimWebLead(' + lead.id + ', this)" class="btn btn-primary btn-sm w-100 py-1" style="font-size:0.76rem;border-radius:10px;"><i class="fa-solid fa-hand-pointer mr-1"></i>Prendre en charge ce client</button>';
                                        host.appendChild(toast);
                                    }
                                });
                            })
                            .catch(function () {});
                    }
                    setTimeout(pollWebLeads, 1500);
                    setInterval(pollWebLeads, 12000);
                })();
                </script>
                <?php endif; ?>

                <?php if (gp_can_any(['reservation', 'contrat']) || gp_is_super_admin()): ?>
                <div id="gpWebResToastHost" style="position:fixed; bottom:22px; right:22px; z-index:9999; display:flex; flex-direction:column; gap:10px; max-width:370px;"></div>
                <script>
                (function () {
                    var seenIds = {};
                    var firstRun = true;
                    function pollWebReservations() {
                        fetch('api/web_reservations.php?action=poll', { credentials: 'same-origin' })
                            .then(function (r) { return r.ok ? r.json() : null; })
                            .then(function (res) {
                                if (!res || !res.ok || !Array.isArray(res.latest)) return;
                                res.latest.forEach(function (item) {
                                    var key = String(item.id);
                                    if (!seenIds[key]) {
                                        seenIds[key] = true;
                                        if (!firstRun || res.unread_count > 0) {
                                            var host = document.getElementById('gpWebResToastHost');
                                            if (!host || host.children.length >= 2) return;
                                            var isConflict = Number(item.is_conflict || 0) === 1;
                                            var borderCol = isConflict ? '#dc2626' : 'var(--gp-primary)';
                                            var shadowCol = isConflict ? 'rgba(220,38,38,0.35)' : 'rgba(29,78,216,0.35)';
                                            var toast = document.createElement('div');
                                            toast.style.cssText = 'background:var(--gp-surface);color:var(--gp-text);border:1.5px solid ' + borderCol + ';border-radius:16px;padding:14px 16px;box-shadow:0 18px 42px -12px ' + shadowCol + ';font-size:0.82rem;';
                                            var conflictHtml = isConflict
                                                ? '<div style="background:rgba(220,38,38,0.12);border:1px solid rgba(220,38,38,0.35);color:#dc2626;border-radius:10px;padding:7px 9px;margin:6px 0 8px;font-size:0.74rem;line-height:1.4;">' +
                                                      '<strong><i class="fa-solid fa-triangle-exclamation mr-1"></i>Véhicule déjà réservé / Indisponible !</strong><br>' +
                                                      (item.conflict_info ? '<span>' + item.conflict_info + '</span><br>' : '') +
                                                      '<span>Contactez le client (' + (item.client_tel || '—') + ') pour proposer un autre véhicule.</span>' +
                                                  '</div>'
                                                : '';
                                            toast.innerHTML =
                                                '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">' +
                                                    '<strong style="color:' + borderCol + ';"><i class="fa-solid ' + (isConflict ? 'fa-triangle-exclamation' : 'fa-bell') + ' mr-1"></i>' + (isConflict ? 'Réservation Web — Conflit' : 'Nouvelle Réservation Web') + '</strong>' +
                                                    '<button type="button" onclick="this.closest(\'div\').parentNode.remove()" style="border:none;background:none;color:var(--gp-text-muted);cursor:pointer;font-size:1rem;line-height:1;">&times;</button>' +
                                                '</div>' +
                                                '<div style="font-weight:700;">' + (item.client_prenom || '') + ' ' + (item.client_nom || '') + ' — ' + (item.marque || '') + ' ' + (item.modele || '') + '</div>' +
                                                '<div style="color:var(--gp-text-muted);font-size:0.75rem;margin:3px 0 6px;">' + item.date_livraison + ' &rarr; ' + item.date_reception + ' · <strong>' + Math.round(item.total_amount) + ' MAD</strong> (' + item.voucher_code + ')</div>' +
                                                conflictHtml +
                                                '<a href="list_reservation.php?voucher=' + encodeURIComponent(item.id) + '" class="btn ' + (isConflict ? 'btn-danger' : 'btn-primary') + ' btn-sm w-100 py-1" style="font-size:0.76rem;border-radius:10px;">' + (isConflict ? 'Voir le conflit &amp; contacter le client &rarr;' : 'Voir les détails &amp; valider &rarr;') + '</a>';
                                            host.appendChild(toast);
                                        }
                                    }
                                });
                                firstRun = false;
                            })
                            .catch(function () {});
                    }
                    setTimeout(pollWebReservations, 1200);
                    setInterval(pollWebReservations, 15000);
                })();
                </script>
                <?php endif; ?>

                <!-- Light / Dark Mode Toggle -->
                <li>
                    <button type="button" class="gp-icon-btn" id="gpThemeToggle" title="Mode clair / sombre">
                        <i class="fa-solid fa-sun"></i>
                    </button>
                </li>

                <!-- User Profile -->
                <li class="dropdown">
                    <a href="#" id="userSettings" class="gp-user-pill" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="gp-user-avatar"><?php echo e($gpUserInitials); ?></span>
                        <span class="gp-user-meta">
                            <strong><?php echo e($gpUserFull); ?></strong>
                            <small><?php echo e($email ?? $gpRoleLabel); ?></small>
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userSettings">
                        <div class="px-3 py-2 border-bottom mb-1">
                            <div style="font-weight:700; font-size:0.85rem;"><?php echo e($gpUserFull); ?></div>
                            <span class="gp-pill <?php echo e($gpRoleBadge); ?> mt-1"><?php echo e($gpRoleLabel); ?></span>
                        </div>
                        <a class="dropdown-item" href="account.php"><i class="fa-regular fa-user"></i> Mon profil</a>
                        <a class="dropdown-item" href="account-settings.php"><i class="fa-solid fa-sliders"></i> Paramètres compte</a>
                        <a class="dropdown-item" href="setting_password.php"><i class="fa-solid fa-key"></i> Mot de passe</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>

<!-- Global Command Palette Modal (Ctrl+K) -->
<div class="gp-cmd-backdrop" id="gpCmdBackdrop" role="dialog" aria-modal="true" aria-label="Recherche rapide">
    <div class="gp-cmd-box">
        <div class="gp-cmd-input-wrap">
            <i class="fa-solid fa-magnifying-glass" style="color:var(--gp-primary);"></i>
            <input type="text" id="gpCmdInput" placeholder="Rechercher un véhicule, client, contrat, facture…" autocomplete="off">
            <span class="gp-pill gp-pill-primary" style="font-size:0.68rem;">ESC</span>
        </div>
        <div class="gp-cmd-results" id="gpCmdResults"></div>
    </div>
</div>
