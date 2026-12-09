<?php
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/saas.php';
gp_start_session();
gp_require_saas_owner();

require_once __DIR__ . '/function/connection_BD/index.php';
require_once __DIR__ . '/function/code_orders.php';
require_once __DIR__ . '/function/saas_company_helper.php';

$ownerName  = (string)($_SESSION['saas_owner_name'] ?? 'SaaS Owner');
$ownerEmail = (string)($_SESSION['saas_owner_email'] ?? 'owner@geoparc.saas');
$saasCompany = gp_get_saas_company($conn);
$serviceRequests = $conn->query("SELECT * FROM saas_service_requests ORDER BY id DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);
$pendingServiceReqs = 0;
foreach ($serviceRequests as $__sr) {
    if (($__sr['status'] ?? '') === 'pending') $pendingServiceReqs++;
}
$codeOrders = gp_list_all_code_orders($conn);
$pendingCodeOrders = 0;
foreach ($codeOrders as $__co) {
    if ($__co['status'] !== 'delivered' && $__co['status'] !== 'cancelled') $pendingCodeOrders++;
}

$allowedViews = ['dashboard', 'tenants', 'plans', 'code_orders', 'payments', 'society', 'audit', 'sre'];
$saasView = isset($_GET['view']) ? strtolower(trim((string)$_GET['view'])) : 'dashboard';
if (!in_array($saasView, $allowedViews, true)) {
    $saasView = 'dashboard';
}
$viewMeta = [
    'dashboard'   => ['Dashboard <span class="accent">SaaS Owner</span>', 'Vue analytique globale, revenus MRR, répartition plans & supervision temps réel'],
    'tenants'     => ['Tenants &amp; <span class="accent">Agences</span>', 'Provisionnement, quotas, accès support et export ZIP personnalisé par tenant'],
    'plans'       => ['Plans &amp; <span class="accent">Abonnements</span>', 'Tarification mensuelle/annuelle et limites de chaque formule SaaS'],
    'code_orders' => ['Code Source <span class="accent">(Extra)</span>', 'Commandes payantes de domaine personnel & téléchargement ZIP automatique'],
    'payments'    => ['Paiements &amp; <span class="accent">MRR</span>', 'Historique des encaissements abonnements, extras et export comptable CSV'],
    'society'     => ['Société &amp; <span class="accent">Demandes</span>', 'Infos légales, téléphone/WhatsApp, RIB affiché sur Accueil SaaS & demandes entrantes'],
    'audit'       => ['Journal <span class="accent">d\'activité</span>', 'Traçabilité complète des actions d\'administration multi-tenants'],
    'sre'         => ['SRE &amp; <span class="accent">Cloud Ops</span>', 'Santé plateforme, Feature Flags, Outbox / DLQ & migrations SQL'],
];
$curViewTitle = $viewMeta[$saasView][0];
$curViewSub   = $viewMeta[$saasView][1];

// Load plans
$plans = $conn->query('SELECT * FROM saas_plans ORDER BY price_monthly ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
$planMap = [];
foreach ($plans as $p) $planMap[(int)$p['id']] = $p;

// Ensure entitlement override columns exist
gp_ensure_link_page_entitlement_schema($conn);

// Load tenants with live usage counts
$tenants = $conn->query("
    SELECT t.*,
           p.name AS plan_name, p.code AS plan_code, p.price_monthly, p.price_yearly,
           p.max_vehicles, p.max_users, p.max_agencies,
           COALESCE(t.override_storefront, p.can_storefront, 1) AS eff_storefront,
           COALESCE(t.override_link_page, p.can_link_page, 1) AS eff_link_page,
           (SELECT COUNT(*) FROM vehicule v WHERE v.tenant_id = t.id) AS used_vehicles,
           (SELECT COUNT(*) FROM agent a WHERE a.tenant_id = t.id) AS used_users,
           (SELECT COUNT(*) FROM agence g WHERE g.tenant_id = t.id) AS used_agencies,
           (SELECT COUNT(*) FROM contrat c WHERE c.tenant_id = t.id) AS used_contracts
    FROM saas_tenants t
    LEFT JOIN saas_plans p ON p.id = t.plan_id
    ORDER BY t.id ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Platform KPIs
$activeTenants    = 0;
$trialTenants     = 0;
$suspendedTenants = 0;
$mrr              = 0.0;
$totalVehiclesAll = 0;
$totalContractsAll = 0;
$planDistribution = [];

foreach ($tenants as $t) {
    $totalVehiclesAll  += (int)$t['used_vehicles'];
    $totalContractsAll += (int)$t['used_contracts'];
    $pName = $t['plan_name'] ?: 'Standard';
    $planDistribution[$pName] = ($planDistribution[$pName] ?? 0) + 1;

    if ($t['status'] === 'active') {
        $activeTenants++;
        $mrr += ($t['billing_cycle'] === 'yearly')
            ? round((float)$t['price_yearly'] / 12, 2)
            : (float)$t['price_monthly'];
    } elseif ($t['status'] === 'trial') {
        $trialTenants++;
    } else {
        $suspendedTenants++;
    }
}

$totalCollected = (float)$conn->query("SELECT COALESCE(SUM(amount), 0) FROM saas_payments WHERE status = 'paid'")->fetchColumn();

// Payments ledger
$payments = $conn->query("
    SELECT sp.*, t.name AS tenant_name, p.name AS plan_name
    FROM saas_payments sp
    LEFT JOIN saas_tenants t ON t.id = sp.tenant_id
    LEFT JOIN saas_plans p ON p.id = sp.plan_id
    ORDER BY sp.id DESC
    LIMIT 50
")->fetchAll(PDO::FETCH_ASSOC);

// Audit logs
$auditLogs = $conn->query("
    SELECT l.*, t.name AS tenant_name, o.name AS owner_name
    FROM saas_audit_logs l
    LEFT JOIN saas_tenants t ON t.id = l.tenant_id
    LEFT JOIN saas_owners o ON o.id = l.owner_id
    ORDER BY l.id DESC
    LIMIT 40
")->fetchAll(PDO::FETCH_ASSOC);

// Monthly SaaS payments chart (last 6 months / current year)
$payMonthly = array_fill(1, 12, 0.0);
$stPM = $conn->query("SELECT MONTH(paid_at) AS mo, SUM(amount) AS tot FROM saas_payments WHERE status='paid' AND YEAR(paid_at) = YEAR(CURDATE()) GROUP BY MONTH(paid_at)");
foreach ($stPM->fetchAll() as $r) {
    $m = (int)$r['mo'];
    if ($m >= 1 && $m <= 12) $payMonthly[$m] = round((float)$r['tot'], 2);
}

$csrf = gp_csrf_token();

// SRE & Cloud Ops Telemetry
$sreSli = function_exists('gp_compute_sli_slo') ? gp_compute_sli_slo($conn, 24) : [
    'total_requests' => 0, 'errors_5xx' => 0, 'sli_availability' => 100.0,
    'slo_target' => 99.9, 'error_budget_remaining_pct' => 100.0,
    'p50_ms' => 0, 'p95_ms' => 0, 'p99_ms' => 0,
];
try {
    $sreFlags = $conn->query('SELECT * FROM sys_feature_flags ORDER BY flag_key ASC')->fetchAll(PDO::FETCH_ASSOC);
    $sreQueuePending = (int)$conn->query("SELECT COUNT(*) FROM sys_job_queue WHERE status='pending'")->fetchColumn();
    $sreQueueDone    = (int)$conn->query("SELECT COUNT(*) FROM sys_job_queue WHERE status='completed'")->fetchColumn();
    $sreDlqRows      = $conn->query("SELECT * FROM sys_dead_letter_queue ORDER BY id DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $sreFlags = [];
    $sreQueuePending = 0;
    $sreQueueDone = 0;
    $sreDlqRows = [];
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="img/geoparc-logo.svg" />
    <title>GeoParc SaaS — Console Propriétaire</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/modern-ui.css?v=2026-royal1">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
    (function(){
        if (localStorage.getItem('gp_theme') !== 'dark') {
            document.documentElement.setAttribute('data-theme', 'light');
        }
    })();
    </script>
    <style>
        .saas-quota-bar {
            height: 5px;
            border-radius: 999px;
            background: var(--gp-surface-2);
            overflow: hidden;
            margin-top: 4px;
            width: 110px;
        }
        .saas-quota-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--gp-primary-strong), var(--gp-primary));
        }
        .saas-plan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 18px;
        }
        .saas-plan-card {
            background: var(--gp-surface);
            background-image: var(--gp-card-glow);
            border: 1px solid var(--gp-border);
            border-radius: 22px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
        }
        .saas-plan-price {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--gp-primary);
            font-variant-numeric: tabular-nums;
        }
        .saas-plan-features {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 0.84rem;
            color: var(--gp-text-muted);
        }
        .saas-plan-features li i {
            color: var(--gp-success);
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <!-- Mobile Backdrop -->
    <div class="gp-sidebar-backdrop" id="gpSidebarBackdrop"></div>

    <!-- SaaS Owner Floating Left Sidebar -->
    <aside class="gp-sidebar" id="gpSidebar">
        <a href="saas_dashboard.php" class="gp-sidebar-brand">
            <span class="gp-sidebar-logo"><img src="img/geoparc-logo.svg" alt="SA Rent Car SaaS"></span>
            <span>
                <span class="gp-sidebar-title d-block">SA Rent Car SaaS</span>
                <span class="gp-sidebar-sub d-block">Owner Console</span>
            </span>
        </a>

        <nav class="gp-sidebar-nav">
            <ul class="gp-nav-list">
                <li>
                    <a class="gp-nav-link <?php echo $saasView === 'dashboard' ? 'active-page' : ''; ?>" href="saas_dashboard.php">
                        <span class="gp-nav-link-left"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></span>
                    </a>
                </li>
                <li>
                    <a class="gp-nav-link <?php echo $saasView === 'tenants' ? 'active-page' : ''; ?>" href="saas_dashboard.php?view=tenants">
                        <span class="gp-nav-link-left"><i class="fa-solid fa-building-user"></i><span>Tenants / Agences</span></span>
                    </a>
                </li>
                <li>
                    <a class="gp-nav-link <?php echo $saasView === 'plans' ? 'active-page' : ''; ?>" href="saas_dashboard.php?view=plans">
                        <span class="gp-nav-link-left"><i class="fa-solid fa-layer-group"></i><span>Plans &amp; Abonnements</span></span>
                    </a>
                </li>
                <li>
                    <a class="gp-nav-link <?php echo $saasView === 'code_orders' ? 'active-page' : ''; ?>" href="saas_dashboard.php?view=code_orders">
                        <span class="gp-nav-link-left"><i class="fa-solid fa-file-zipper"></i><span>Code Source (Extra)</span></span>
                        <?php if ($pendingCodeOrders > 0): ?><span class="badge badge-primary"><?php echo $pendingCodeOrders; ?></span><?php endif; ?>
                    </a>
                </li>
                <li>
                    <a class="gp-nav-link <?php echo $saasView === 'payments' ? 'active-page' : ''; ?>" href="saas_dashboard.php?view=payments">
                        <span class="gp-nav-link-left"><i class="fa-solid fa-credit-card"></i><span>Paiements &amp; MRR</span></span>
                    </a>
                </li>
                <li>
                    <a class="gp-nav-link <?php echo $saasView === 'society' ? 'active-page' : ''; ?>" href="saas_dashboard.php?view=society">
                        <span class="gp-nav-link-left"><i class="fa-solid fa-building-columns"></i><span>Société &amp; Demandes</span></span>
                        <?php if ($pendingServiceReqs > 0): ?><span class="badge badge-primary"><?php echo $pendingServiceReqs; ?></span><?php endif; ?>
                    </a>
                </li>
                <li>
                    <a class="gp-nav-link <?php echo $saasView === 'audit' ? 'active-page' : ''; ?>" href="saas_dashboard.php?view=audit">
                        <span class="gp-nav-link-left"><i class="fa-solid fa-clock-rotate-left"></i><span>Journal d'activité</span></span>
                    </a>
                </li>
                <li>
                    <a class="gp-nav-link <?php echo $saasView === 'sre' ? 'active-page' : ''; ?>" href="saas_dashboard.php?view=sre">
                        <span class="gp-nav-link-left"><i class="fa-solid fa-server"></i><span>SRE &amp; Cloud Ops</span></span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="gp-sidebar-footer">
            <a class="gp-nav-link" href="saas_home.php" target="_blank">
                <span class="gp-nav-link-left"><i class="fa-solid fa-globe"></i><span>Accueil SaaS</span></span>
            </a>
            <a class="gp-nav-link" href="logout.php" style="color:var(--gp-danger) !important;">
                <span class="gp-nav-link-left"><i class="fa-solid fa-right-from-bracket"></i><span>Déconnexion</span></span>
            </a>
        </div>
    </aside>

    <!-- Integrated Helios Topbar -->
    <header class="header">
        <div class="container-fluid">
            <div class="gp-header-inner">
                <div class="gp-header-left">
                    <button type="button" class="gp-mobile-toggle" id="gpMobileMenuBtn"><i class="fa-solid fa-bars"></i></button>
                    <div>
                        <h2 class="gp-greeting-title"><?php echo $curViewTitle; ?></h2>
                        <div class="gp-greeting-sub"><?php echo $curViewSub; ?></div>
                    </div>
                </div>
                <ul class="gp-header-actions">
                    <li>
                        <button type="button" class="gp-icon-btn gp-icon-btn-primary" id="btnNewTenant">
                            <i class="fa-solid fa-plus"></i><span>Nouveau Tenant</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="gp-icon-btn" id="btnNewPlanTop" title="Nouveau Plan">
                            <i class="fa-solid fa-layer-group"></i>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="gp-icon-btn" id="gpThemeToggle" title="Mode clair / sombre">
                            <i class="fa-solid fa-sun"></i>
                        </button>
                    </li>
                    <li>
                        <div class="gp-user-pill">
                            <span class="gp-user-avatar">SO</span>
                            <span class="gp-user-meta">
                                <strong><?php echo e($ownerName); ?></strong>
                                <small><?php echo e($ownerEmail); ?></small>
                            </span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="container-fluid">
        <div class="main-container">
            <?php if ($saasView === 'dashboard'): ?>
            <?php
            $hero3dBadge = 'SA Rent Car SaaS · Control Plane 3D';
            $hero3dTitle = 'Supervision Multi-Agences en temps réel';
            $hero3dSub   = 'Pilotez vos agences clientes, abonnements MRR, commandes de code source et santé cloud.';
            $hero3dMetric1Label = 'Tenants Actifs';
            $hero3dMetric1Val   = $activeTenants . ' / ' . count($tenants);
            $hero3dMetric2Label = 'Flotte Globale';
            $hero3dMetric2Val   = $totalVehiclesAll . ' véh.';
            $hero3dCtaLabel = 'Gérer les Tenants';
            $hero3dCtaUrl   = 'saas_dashboard.php?view=tenants';
            include __DIR__ . '/function/backend_hero_3d.php';
            ?>
            <!-- 4 Executive SaaS KPIs -->
            <div class="gp-kpi-grid">
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">MRR Estimé</div>
                        <div class="gp-kpi-value"><?php echo number_format($mrr, 0, ',', ' '); ?> <small style="font-size:0.75rem;">MAD</small></div>
                        <div class="gp-kpi-sub">Revenu mensuel récurrent</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-emerald"><i class="fa-solid fa-chart-line"></i></div>
                </div>
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Total Encaissé</div>
                        <div class="gp-kpi-value"><?php echo number_format($totalCollected, 0, ',', ' '); ?> <small style="font-size:0.75rem;">MAD</small></div>
                        <div class="gp-kpi-sub"><?php echo count($payments); ?> paiement(s) SaaS</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-indigo"><i class="fa-solid fa-sack-dollar"></i></div>
                </div>
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Tenants Actifs</div>
                        <div class="gp-kpi-value"><?php echo $activeTenants; ?> <small style="font-size:0.8rem;color:var(--gp-text-muted);">/ <?php echo count($tenants); ?></small></div>
                        <div class="gp-kpi-sub"><?php echo $trialTenants; ?> en essai · <?php echo $suspendedTenants; ?> suspendu(s)</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-sky"><i class="fa-solid fa-building"></i></div>
                </div>
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Flotte Plateforme</div>
                        <div class="gp-kpi-value"><?php echo $totalVehiclesAll; ?></div>
                        <div class="gp-kpi-sub"><?php echo $totalContractsAll; ?> contrats cumulés</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-amber"><i class="fa-solid fa-car-side"></i></div>
                </div>
            </div>

            <!-- Charts Row 1 -->
            <div class="row gutters mb-4">
                <div class="col-lg-8 mb-3 mb-lg-0">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="card-title">Encaissements Abonnements &amp; Extras SaaS (<?php echo date('Y'); ?>)</div>
                            <span class="gp-pill gp-pill-primary">MAD</span>
                        </div>
                        <div class="card-body">
                            <div style="height:240px; position:relative;"><canvas id="saasRevChart"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <div class="card-title">Répartition par Plan</div>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-center">
                            <div style="height:240px; width:100%; position:relative;"><canvas id="saasPlanChart"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row 2: Extra SaaS Owner Visualizations -->
            <div class="row gutters mb-4">
                <div class="col-lg-8 mb-3 mb-lg-0">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="card-title"><i class="fa-solid fa-chart-column mr-2" style="color:var(--gp-primary);"></i>Usage Parc &amp; Contrats par Agence Cliente</div>
                            <span class="gp-pill gp-pill-info">Temps réel</span>
                        </div>
                        <div class="card-body">
                            <div style="height:230px; position:relative;"><canvas id="saasTenantUsageChart"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <div class="card-title"><i class="fa-solid fa-chart-pie mr-2" style="color:var(--gp-primary);"></i>Santé Tenants &amp; Commandes Code</div>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-center">
                            <div style="height:230px; width:100%; position:relative;"><canvas id="saasStatusChart"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- PAGE: TENANTS -->
            <?php if ($saasView === 'tenants'): ?>
            <div id="tabTenants">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between flex-wrap" style="gap:8px;">
                            <div class="card-title">Agences Clientes (Tenants)</div>
                            <button type="button" class="btn btn-sm btn-primary px-3" id="btnNewTenant2">
                                <i class="fa-solid fa-plus mr-1"></i> Provisionner un Tenant
                            </button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Tenant / Agence</th>
                                            <th>Plan &amp; Cycle</th>
                                            <th>Statut</th>
                                            <th>Usage (Véh / Users / Ag)</th>
                                            <th>Échéance</th>
                                            <th class="text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($tenants as $t):
                                            $maxV = (int)$t['max_vehicles'];
                                            $pctV = ($maxV > 0) ? min(100, round(((int)$t['used_vehicles'] / $maxV) * 100)) : 25;
                                            $stBadge = match ($t['status']) {
                                                'active'    => 'gp-pill-success',
                                                'trial'     => 'gp-pill-info',
                                                'suspended' => 'gp-pill-danger',
                                                default     => 'gp-pill-warning',
                                            };
                                            $stLabel = match ($t['status']) {
                                                'active'    => 'Actif',
                                                'trial'     => 'Essai',
                                                'suspended' => 'Suspendu',
                                                default     => 'Expiré',
                                            };
                                            $tJson = htmlspecialchars(json_encode([
                                                'id' => (int)$t['id'],
                                                'name' => $t['name'],
                                                'plan_id' => (int)$t['plan_id'],
                                                'status' => $t['status'],
                                                'billing_cycle' => $t['billing_cycle'],
                                                'subscription_end' => $t['subscription_end'],
                                                'notes' => $t['notes'] ?? '',
                                                'price_monthly' => (float)$t['price_monthly'],
                                                'price_yearly' => (float)$t['price_yearly'],
                                            ]), ENT_QUOTES, 'UTF-8');
                                        ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo e($t['name']); ?></strong>
                                                <small class="text-muted d-block">
                                                    <?php echo e($t['email']); ?> ·
                                                    <?php if ((int)($t['eff_storefront'] ?? 1) === 1): ?>
                                                        <a href="/agences/<?php echo rawurlencode((string)$t['slug']); ?>/" target="_blank" style="font-size:0.74rem;" title="Site Vitrine activé">
                                                            <i class="fa-solid fa-globe text-success"></i> Vitrine
                                                        </a>
                                                    <?php else: ?>
                                                        <span style="font-size:0.72rem; opacity:.55;" title="Site Vitrine désactivé"><i class="fa-solid fa-ban"></i> Vitrine</span>
                                                    <?php endif; ?>
                                                    ·
                                                    <?php if ((int)($t['eff_link_page'] ?? 1) === 1): ?>
                                                        <a href="/l/<?php echo rawurlencode((string)$t['slug']); ?>" target="_blank" style="font-size:0.74rem;" title="Page de Liens activée">
                                                            <i class="fa-solid fa-link text-primary"></i> Liens
                                                        </a>
                                                    <?php else: ?>
                                                        <span style="font-size:0.72rem; opacity:.55;" title="Page de Liens désactivée"><i class="fa-solid fa-ban"></i> Liens</span>
                                                    <?php endif; ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="gp-pill gp-pill-primary"><?php echo e($t['plan_name']); ?></span>
                                                <small class="text-muted d-block mt-1"><?php echo $t['billing_cycle'] === 'yearly' ? 'Annuel' : 'Mensuel'; ?></small>
                                            </td>
                                            <td><span class="gp-pill <?php echo $stBadge; ?>"><?php echo $stLabel; ?></span></td>
                                            <td style="font-size:0.78rem; font-variant-numeric:tabular-nums;">
                                                <div>
                                                    <i class="fa-solid fa-car mr-1"></i><?php echo (int)$t['used_vehicles']; ?>/<?php echo $maxV < 0 ? '∞' : $maxV; ?>
                                                    · <i class="fa-solid fa-users mr-1"></i><?php echo (int)$t['used_users']; ?>/<?php echo (int)$t['max_users'] < 0 ? '∞' : (int)$t['max_users']; ?>
                                                    · <i class="fa-solid fa-store mr-1"></i><?php echo (int)$t['used_agencies']; ?>/<?php echo (int)$t['max_agencies'] < 0 ? '∞' : (int)$t['max_agencies']; ?>
                                                </div>
                                                <div class="saas-quota-bar"><div class="saas-quota-fill" style="width:<?php echo $pctV; ?>%;"></div></div>
                                            </td>
                                            <td style="font-variant-numeric:tabular-nums;"><?php echo e($t['subscription_end'] ?: '—'); ?></td>
                                            <td class="text-right" style="white-space:nowrap;">
                                                <button type="button" class="btn btn-sm btn-primary mr-1 js-impersonate" data-id="<?php echo (int)$t['id']; ?>" title="Ouvrir l'ERP de ce tenant">
                                                    <i class="fa-solid fa-right-to-bracket mr-1"></i>Ouvrir
                                                </button>
                                                <a href="api/download_code_package.php?tenant_id=<?php echo (int)$t['id']; ?>" class="btn btn-sm btn-outline-success mr-1" title="Télécharger le ZIP personnalisé du site web de ce tenant">
                                                    <i class="fa-solid fa-file-zipper mr-1"></i>ZIP
                                                </a>
                                                <button type="button" class="btn btn-sm btn-outline-primary mr-1 js-pay-tenant" data-tenant="<?php echo $tJson; ?>" title="Enregistrer un paiement">
                                                    <i class="fa-solid fa-credit-card"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-primary mr-1 js-edit-tenant" data-tenant="<?php echo $tJson; ?>" title="Modifier plan / dates">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm <?php echo $t['status'] === 'suspended' ? 'btn-success' : 'btn-warning'; ?> mr-1 js-toggle-tenant" data-id="<?php echo (int)$t['id']; ?>" title="<?php echo $t['status'] === 'suspended' ? 'Réactiver' : 'Suspendre'; ?>">
                                                    <i class="fa-solid <?php echo $t['status'] === 'suspended' ? 'fa-play' : 'fa-pause'; ?>"></i>
                                                </button>
                                                <?php if ((int)$t['id'] > 1): ?>
                                                <button type="button" class="btn btn-sm btn-danger js-del-tenant" data-id="<?php echo (int)$t['id']; ?>" data-name="<?php echo e($t['name']); ?>" title="Supprimer">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- PAGE: PLANS -->
                <?php if ($saasView === 'plans'): ?>
                <div id="tabPlans">
                    <div class="d-flex justify-content-end mb-3">
                        <button type="button" class="btn btn-primary btn-sm px-3" id="btnNewPlan">
                            <i class="fa-solid fa-plus mr-1"></i> Créer un plan d'abonnement
                        </button>
                    </div>
                    <div class="saas-plan-grid">
                        <?php foreach ($plans as $p):
                            $feats = array_filter(array_map('trim', explode("\n", (string)$p['features'])));
                            $pJson = htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8');
                        ?>
                        <div class="saas-plan-card">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="mb-0" style="font-weight:800;"><?php echo e($p['name']); ?></h5>
                                    <span class="gp-pill gp-pill-primary"><?php echo e($p['code']); ?></span>
                                </div>
                                <p class="text-muted mb-3" style="font-size:0.83rem;"><?php echo e($p['description']); ?></p>
                                <div class="saas-plan-price">
                                    <?php echo number_format((float)$p['price_monthly'], 0, ',', ' '); ?> <small style="font-size:0.82rem;color:var(--gp-text-muted);">MAD / mois</small>
                                </div>
                                <div class="text-muted mb-3" style="font-size:0.78rem;">
                                    ou <?php echo number_format((float)$p['price_yearly'], 0, ',', ' '); ?> MAD / an
                                </div>
                                <div class="mb-3 d-flex flex-wrap" style="gap:6px;">
                                    <span class="gp-pill gp-pill-info"><?php echo (int)$p['max_vehicles'] < 0 ? 'Véhicules ∞' : ((int)$p['max_vehicles'] . ' véhicules'); ?></span>
                                    <span class="gp-pill gp-pill-info"><?php echo (int)$p['max_users'] < 0 ? 'Users ∞' : ((int)$p['max_users'] . ' users'); ?></span>
                                    <span class="gp-pill gp-pill-info"><?php echo (int)$p['max_agencies'] < 0 ? 'Agences ∞' : ((int)$p['max_agencies'] . ' agences'); ?></span>
                                </div>
                                <ul class="saas-plan-features">
                                    <?php foreach ($feats as $f): ?>
                                        <li><i class="fa-solid fa-check"></i><?php echo e($f); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm w-100 js-edit-plan" data-plan="<?php echo $pJson; ?>">
                                <i class="fa-solid fa-sliders mr-1"></i> Modifier tarifs &amp; quotas
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- PAGE: PAYMENTS -->
                <?php if ($saasView === 'payments'): ?>
                <div id="tabPayments">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="card-title">Historique des paiements d'abonnements</div>
                            <button type="button" class="btn btn-sm btn-success" onclick="gpExportTableCSV('#saasPaymentsTable', 'paiements-saas.csv')">
                                <i class="fa-solid fa-file-csv mr-1"></i> Exporter Excel (CSV)
                            </button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0" id="saasPaymentsTable">
                                    <thead>
                                        <tr>
                                            <th>Référence</th>
                                            <th>Tenant</th>
                                            <th>Plan</th>
                                            <th>Période couverte</th>
                                            <th>Méthode</th>
                                            <th>Montant</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($payments as $pay): ?>
                                        <tr>
                                            <td><strong><?php echo e($pay['reference'] ?: ('#' . $pay['id'])); ?></strong></td>
                                            <td><?php echo e($pay['tenant_name'] ?: ('Tenant #' . $pay['tenant_id'])); ?></td>
                                            <td><span class="gp-pill gp-pill-primary"><?php echo e($pay['plan_name']); ?></span></td>
                                            <td><small><?php echo e($pay['period_start']); ?> &rarr; <?php echo e($pay['period_end']); ?></small></td>
                                            <td><?php echo e($pay['payment_method']); ?></td>
                                            <td style="font-weight:800; color:var(--gp-success); font-variant-numeric:tabular-nums;">
                                                <?php echo number_format((float)$pay['amount'], 0, ',', ' ') . ' ' . e($pay['currency']); ?>
                                            </td>
                                            <td><small class="text-muted"><?php echo e($pay['paid_at']); ?></small></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- PAGE: AUDIT LOG -->
                <?php if ($saasView === 'audit'): ?>
                <div id="tabAudit">
                    <div class="card">
                        <div class="card-header"><div class="card-title">Journal d'activité de la plateforme</div></div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Action</th>
                                            <th>Tenant</th>
                                            <th>Détails</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($auditLogs as $log): ?>
                                        <tr>
                                            <td><small class="text-muted"><?php echo e($log['created_at']); ?></small></td>
                                            <td><span class="gp-pill gp-pill-info"><?php echo e($log['action']); ?></span></td>
                                            <td><?php echo e($log['tenant_name'] ?: 'Plateforme'); ?></td>
                                            <td><?php echo e($log['details']); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- PAGE: SRE & CLOUD OPS -->
                <?php if ($saasView === 'sre'): ?>
                <div id="tabSre">
                    <div class="gp-kpi-grid mb-3">
                        <div class="gp-kpi-card">
                            <div>
                                <div class="gp-kpi-label">SLI Disponibilité (24h)</div>
                                <div class="gp-kpi-value" style="color:var(--gp-success);"><?php echo number_format((float)$sreSli['sli_availability'], 2); ?>%</div>
                                <div class="gp-kpi-sub">SLO cible : <?php echo $sreSli['slo_target']; ?>% · <?php echo (int)$sreSli['errors_5xx']; ?> erreur(s) 5xx</div>
                            </div>
                            <div class="gp-kpi-icon gp-ic-emerald"><i class="fa-solid fa-shield-heart"></i></div>
                        </div>
                        <div class="gp-kpi-card">
                            <div>
                                <div class="gp-kpi-label">Budget d'Erreur Restant</div>
                                <div class="gp-kpi-value"><?php echo number_format((float)$sreSli['error_budget_remaining_pct'], 1); ?>%</div>
                                <div class="gp-kpi-sub">Sur <?php echo (int)$sreSli['total_requests']; ?> requêtes mesurées</div>
                            </div>
                            <div class="gp-kpi-icon gp-ic-indigo"><i class="fa-solid fa-battery-three-quarters"></i></div>
                        </div>
                        <div class="gp-kpi-card">
                            <div>
                                <div class="gp-kpi-label">Latence P99 / P95 / P50</div>
                                <div class="gp-kpi-value" style="font-size:1.35rem;"><?php echo $sreSli['p99_ms']; ?> <small style="font-size:0.75rem;">ms</small></div>
                                <div class="gp-kpi-sub">P95 : <?php echo $sreSli['p95_ms']; ?>ms · P50 : <?php echo $sreSli['p50_ms']; ?>ms</div>
                            </div>
                            <div class="gp-kpi-icon gp-ic-sky"><i class="fa-solid fa-gauge-high"></i></div>
                        </div>
                        <div class="gp-kpi-card">
                            <div>
                                <div class="gp-kpi-label">File Asynchrone &amp; DLQ</div>
                                <div class="gp-kpi-value"><?php echo $sreQueuePending; ?> <small style="font-size:0.75rem;">en attente</small></div>
                                <div class="gp-kpi-sub"><?php echo $sreQueueDone; ?> complétés · <span class="text-danger"><?php echo count($sreDlqRows); ?> en DLQ</span></div>
                            </div>
                            <div class="gp-kpi-icon gp-ic-amber"><i class="fa-solid fa-layer-group"></i></div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:8px;">
                        <div class="d-flex flex-wrap" style="gap:8px;">
                            <a href="api/health.php?probe=ready" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-stethoscope mr-1"></i>Readiness Probe JSON</a>
                            <a href="api/metrics.php?format=prometheus" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-chart-area mr-1"></i>Prometheus Metrics</a>
                            <a href="api/sse_stream.php" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-tower-broadcast mr-1"></i>Test Flux SSE</a>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary px-3" id="btnFlushQueue">
                            <i class="fa-solid fa-play mr-1"></i> Traiter la file maintenant
                        </button>
                    </div>
                    <div id="sreFeedback" class="alert d-none mb-3"></div>

                    <!-- Feature Flags & Canary Rollout -->
                    <div class="card mb-4">
                        <div class="card-header"><div class="card-title"><i class="fa-solid fa-toggle-on mr-2" style="color:var(--gp-primary);"></i>Feature Flags &amp; Déploiement Canari (%)</div></div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Clé</th>
                                            <th>Description</th>
                                            <th>Actif</th>
                                            <th>Canari (%)</th>
                                            <th>Tenants ciblés (IDs)</th>
                                            <th class="text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($sreFlags as $fl): ?>
                                        <tr class="js-flag-row" data-key="<?php echo e($fl['flag_key']); ?>">
                                            <td><code><?php echo e($fl['flag_key']); ?></code></td>
                                            <td><small><?php echo e($fl['description']); ?></small></td>
                                            <td>
                                                <input type="checkbox" class="js-flag-enabled" <?php echo (int)$fl['is_enabled'] === 1 ? 'checked' : ''; ?>>
                                            </td>
                                            <td style="width:110px;">
                                                <input type="number" min="0" max="100" class="form-control form-control-sm js-flag-pct" value="<?php echo (int)$fl['rollout_pct']; ?>">
                                            </td>
                                            <td style="width:150px;">
                                                <input type="text" class="form-control form-control-sm js-flag-allow" value="<?php echo e($fl['allowed_tenants']); ?>" placeholder="ex: 1,4">
                                            </td>
                                            <td class="text-right">
                                                <button type="button" class="btn btn-sm btn-outline-primary js-save-flag">Enregistrer</button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Dead Letter Queue -->
                    <div class="card">
                        <div class="card-header"><div class="card-title"><i class="fa-solid fa-triangle-exclamation text-danger mr-2"></i>Dead-Letter Queue (DLQ)</div></div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead><tr><th>ID</th><th>Topic</th><th>Tenant</th><th>Tentatives</th><th>Erreur</th><th class="text-right">Action</th></tr></thead>
                                    <tbody>
                                        <?php if (empty($sreDlqRows)): ?>
                                            <tr><td colspan="6" class="text-center text-muted py-3">Aucun message en erreur permanente dans la DLQ.</td></tr>
                                        <?php else: foreach ($sreDlqRows as $dq): ?>
                                            <tr>
                                                <td>#<?php echo (int)$dq['id']; ?></td>
                                                <td><code><?php echo e($dq['topic']); ?></code></td>
                                                <td>#<?php echo (int)$dq['tenant_id']; ?></td>
                                                <td><?php echo (int)$dq['attempts']; ?></td>
                                                <td><small class="text-danger"><?php echo e($dq['error_reason']); ?></small></td>
                                                <td class="text-right">
                                                    <button type="button" class="btn btn-sm btn-outline-primary js-retry-dlq" data-id="<?php echo (int)$dq['id']; ?>">Réessayer</button>
                                                </td>
                                            </tr>
                                        <?php endforeach; endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- PAGE: CODE SOURCE EXTRA ORDERS + ANYTIME ZIP EXPORT -->
                <?php if ($saasView === 'code_orders'): ?>
                <div id="tabCodeOrders">
                    <!-- Quick Anytime ZIP Export for Any Tenant -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="card-title mb-0"><i class="fa-solid fa-download mr-2" style="color:var(--gp-primary);"></i>Téléchargement Direct ZIP (Tous les Tenants)</div>
                            <small class="text-muted">Générez et téléchargez instantanément le code source personnalisé (thème, carte, logo, flotte) de n'importe quel tenant à tout moment.</small>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap" style="gap:10px;">
                                <?php foreach ($tenants as $t): ?>
                                    <a href="api/download_code_package.php?tenant_id=<?php echo (int)$t['id']; ?>" class="btn btn-outline-primary btn-sm px-3 py-2" style="border-radius:12px;">
                                        <i class="fa-solid fa-file-zipper mr-2"></i><strong><?php echo e($t['name']); ?></strong>
                                        <small class="ml-1 text-muted">(<?php echo e($t['slug']); ?>.zip)</small>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px;">
                            <div>
                                <div class="card-title mb-0"><i class="fa-solid fa-file-zipper mr-2" style="color:var(--gp-primary);"></i>Commandes Code Source Site Web (Service Extra Payant)</div>
                                <small class="text-muted">Téléversez ou générez le package ZIP pour le domaine personnel du tenant après validation du paiement extra.</small>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Réf. Commande</th>
                                            <th>Tenant / Agence</th>
                                            <th>Domaine Personnel</th>
                                            <th>Tarif Extra</th>
                                            <th>Facture Paiement</th>
                                            <th>Statut</th>
                                            <th class="text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($codeOrders)): ?>
                                            <tr><td colspan="7" class="text-center text-muted py-4">Aucune commande de code source pour le moment.</td></tr>
                                        <?php else: foreach ($codeOrders as $co):
                                            $hasProof = !empty($co['payment_proof_file']);
                                            $coBadge = $co['status'] === 'delivered' ? 'gp-pill-success' : ($hasProof ? 'gp-pill-info' : 'gp-pill-warning');
                                            $coLabel = $co['status'] === 'delivered' ? 'Livré' : ($hasProof ? 'Facture reçue' : 'Attente facture');
                                        ?>
                                            <tr>
                                                <td><strong><?php echo e($co['order_ref']); ?></strong><small class="d-block text-muted"><?php echo e(substr((string)$co['created_at'], 0, 10)); ?></small></td>
                                                <td><strong><?php echo e($co['tenant_name'] ?: ('Tenant #' . $co['tenant_id'])); ?></strong><small class="d-block text-muted"><?php echo e($co['tenant_email']); ?></small></td>
                                                <td><code><?php echo e($co['custom_domain']); ?></code><?php if (!empty($co['notes'])): ?><small class="d-block text-muted"><?php echo e($co['notes']); ?></small><?php endif; ?></td>
                                                <td><strong><?php echo number_format((float)$co['price_mad'], 0, ',', ' '); ?> MAD</strong></td>
                                                <td>
                                                    <?php if ($hasProof): ?>
                                                        <a href="api/download_code_package.php?proof_id=<?php echo (int)$co['id']; ?>" target="_blank" class="btn btn-sm btn-outline-success">
                                                            <i class="fa-solid fa-file-invoice mr-1"></i>Voir Facture
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="gp-pill gp-pill-danger" style="font-size:0.72rem;"><i class="fa-solid fa-clock mr-1"></i>Non envoyée</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><span class="gp-pill <?php echo $coBadge; ?>"><?php echo $coLabel; ?></span></td>
                                                <td class="text-right" style="white-space:nowrap;">
                                                    <button type="button" class="btn btn-sm btn-primary js-open-deliver"
                                                            <?php echo !$hasProof ? 'disabled title="Le tenant doit d\'abord envoyer sa facture de paiement"' : ''; ?>
                                                            data-id="<?php echo (int)$co['id']; ?>"
                                                            data-ref="<?php echo e($co['order_ref']); ?>"
                                                            data-tenant="<?php echo e($co['tenant_name']); ?>"
                                                            data-domain="<?php echo e($co['custom_domain']); ?>"
                                                            data-price="<?php echo number_format((float)$co['price_mad'], 0, ',', ' '); ?>">
                                                        <i class="fa-solid fa-upload mr-1"></i> <?php echo $co['status'] === 'delivered' ? 'Renvoyer ZIP' : 'Envoyer ZIP'; ?>
                                                    </button>
                                                    <a href="api/download_code_package.php?id=<?php echo (int)$co['id']; ?>" class="btn btn-sm btn-outline-success ml-1" title="Télécharger le ZIP généré automatiquement">
                                                        <i class="fa-solid fa-download"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- PAGE: SOCIETY PROFILE & PUBLIC SERVICE PAYMENT / CALLBACK REQUESTS -->
                <?php if ($saasView === 'society'): ?>
                <div class="row gutters mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px;">
                                <div class="card-title"><i class="fa-solid fa-inbox mr-2" style="color:var(--gp-primary);"></i>Demandes de Paiement &amp; Rappels (depuis Accueil SaaS)</div>
                                <span class="gp-pill gp-pill-primary"><?php echo $pendingServiceReqs; ?> en attente</span>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th>Réf / Type</th>
                                                <th>Agence &amp; Contact</th>
                                                <th>Plan &amp; Montant</th>
                                                <th>Reçu / Message</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($serviceRequests)): ?>
                                                <tr><td colspan="6" class="text-center text-muted py-4">Aucune demande reçue pour le moment.</td></tr>
                                            <?php else: foreach ($serviceRequests as $sr):
                                                $isPay = ($sr['request_type'] === 'payment_order');
                                                $stCls = $sr['status'] === 'approved' ? 'gp-pill-success' : ($sr['status'] === 'rejected' ? 'gp-pill-danger' : ($sr['status'] === 'contacted' ? 'gp-pill-info' : 'gp-pill-warning'));
                                            ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo e($sr['ref_code']); ?></strong><br>
                                                    <span class="gp-pill <?php echo $isPay ? 'gp-pill-primary' : 'gp-pill-info'; ?>" style="font-size:0.7rem;">
                                                        <?php echo $isPay ? 'Paiement Service' : 'Demande Rappel'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <strong><?php echo e($sr['agency_name']); ?></strong><br>
                                                    <small class="text-muted"><?php echo e($sr['contact_name']); ?> · <a href="tel:<?php echo e($sr['phone']); ?>"><?php echo e($sr['phone']); ?></a></small><br>
                                                    <small class="text-muted"><?php echo e($sr['email']); ?></small>
                                                </td>
                                                <td>
                                                    <?php if ($isPay): ?>
                                                        <strong><?php echo e($sr['plan_name'] ?: '—'); ?></strong> (<?php echo $sr['billing_cycle'] === 'yearly' ? 'Annuel' : 'Mensuel'; ?>)<br>
                                                        <strong><?php echo number_format((float)$sr['amount'], 0, ',', ' '); ?> MAD</strong> · <small><?php echo e($sr['payment_method'] ?: ''); ?></small>
                                                    <?php else: ?>
                                                        <span class="text-muted">Appel / Démo</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="max-width:240px;">
                                                    <?php if (!empty($sr['receipt_file'])): ?>
                                                        <a href="image/saas_receipts/<?php echo e($sr['receipt_file']); ?>" target="_blank" class="btn btn-xs btn-outline-primary mb-1">
                                                            <i class="fa-solid fa-file-invoice mr-1"></i>Voir le Reçu
                                                        </a><br>
                                                    <?php endif; ?>
                                                    <small class="text-muted"><?php echo e($sr['message'] ?: '—'); ?></small>
                                                </td>
                                                <td><span class="gp-pill <?php echo $stCls; ?>"><?php echo e(strtoupper($sr['status'])); ?></span></td>
                                                <td>
                                                    <div class="d-flex flex-wrap" style="gap:4px;">
                                                        <button type="button" class="btn btn-xs btn-success" onclick="gpHandleSaasReq(<?php echo (int)$sr['id']; ?>, 'approved')">Approuver</button>
                                                        <button type="button" class="btn btn-xs btn-info" onclick="gpHandleSaasReq(<?php echo (int)$sr['id']; ?>, 'contacted')">Contacté</button>
                                                        <button type="button" class="btn btn-xs btn-outline-danger" onclick="gpHandleSaasReq(<?php echo (int)$sr['id']; ?>, 'rejected')">Refuser</button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="card-title"><i class="fa-solid fa-building-columns mr-2" style="color:var(--gp-primary);"></i>Infos Société SaaS, Téléphone &amp; Coordonnées Bancaires (affichées sur Accueil SaaS)</div>
                        <a href="saas_home.php#contact-society" target="_blank" class="btn btn-sm btn-outline-primary">Voir sur Accueil SaaS &rarr;</a>
                    </div>
                    <div class="card-body">
                        <form id="saasCompanyForm" onsubmit="return gpSaveSaasCompany(event)">
                            <?php echo gp_csrf_field(); ?>
                            <input type="hidden" name="action" value="save_company">
                            <div class="form-row">
                                <div class="form-group col-md-4"><label>Nom Société</label><input class="form-control" name="company_name" value="<?php echo e($saasCompany['company_name']); ?>"></div>
                                <div class="form-group col-md-2"><label>Forme</label><input class="form-control" name="legal_form" value="<?php echo e($saasCompany['legal_form']); ?>"></div>
                                <div class="form-group col-md-6"><label>Slogan / Activité</label><input class="form-control" name="tagline" value="<?php echo e($saasCompany['tagline']); ?>"></div>
                                <div class="form-group col-md-4"><label>Téléphone Appel Direct</label><input class="form-control" name="phone" value="<?php echo e($saasCompany['phone']); ?>"></div>
                                <div class="form-group col-md-4"><label>WhatsApp</label><input class="form-control" name="whatsapp" value="<?php echo e($saasCompany['whatsapp']); ?>"></div>
                                <div class="form-group col-md-4"><label>Email Commercial</label><input class="form-control" name="email" value="<?php echo e($saasCompany['email']); ?>"></div>
                                <div class="form-group col-md-6"><label>Adresse Siège</label><input class="form-control" name="address" value="<?php echo e($saasCompany['address']); ?>"></div>
                                <div class="form-group col-md-6"><label>Horaires Support</label><input class="form-control" name="support_hours" value="<?php echo e($saasCompany['support_hours']); ?>"></div>
                                <div class="form-group col-md-3"><label>ICE</label><input class="form-control" name="ice" value="<?php echo e($saasCompany['ice']); ?>"></div>
                                <div class="form-group col-md-3"><label>RC</label><input class="form-control" name="rc" value="<?php echo e($saasCompany['rc']); ?>"></div>
                                <div class="form-group col-md-3"><label>IF</label><input class="form-control" name="if_fiscal" value="<?php echo e($saasCompany['if_fiscal']); ?>"></div>
                                <div class="form-group col-md-3"><label>Patente</label><input class="form-control" name="patente" value="<?php echo e($saasCompany['patente']); ?>"></div>
                                <div class="form-group col-md-4"><label>Banque</label><input class="form-control" name="bank_name" value="<?php echo e($saasCompany['bank_name']); ?>"></div>
                                <div class="form-group col-md-4"><label>RIB</label><input class="form-control" name="rib" value="<?php echo e($saasCompany['rib']); ?>"></div>
                                <div class="form-group col-md-4"><label>IBAN / SWIFT</label><input class="form-control" name="iban_swift" value="<?php echo e($saasCompany['iban_swift']); ?>"></div>
                                <div class="form-group col-12"><label>Instructions de paiement affichées aux clients</label><textarea class="form-control" rows="2" name="payment_note"><?php echo e($saasCompany['payment_note']); ?></textarea></div>
                            </div>
                            <div id="saasCompMsg" class="alert d-none"></div>
                            <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-floppy-disk mr-1"></i>Enregistrer les Infos Société</button>
                        </form>
                    </div>
                </div>
                <script>
                function gpSaveSaasCompany(ev) {
                    ev.preventDefault();
                    var f = document.getElementById('saasCompanyForm');
                    var m = document.getElementById('saasCompMsg');
                    fetch('api/saas_public_requests.php', { method: 'POST', body: new FormData(f) })
                        .then(function(r){ return r.json(); })
                        .then(function(res){
                            m.className = 'alert ' + (res.ok ? 'alert-success' : 'alert-danger');
                            m.textContent = res.message || res.error || 'Terminé';
                        });
                    return false;
                }
                function gpHandleSaasReq(id, status) {
                    var fd = new FormData();
                    fd.append('action', 'handle_request');
                    fd.append('request_id', id);
                    fd.append('status', status);
                    fd.append('_csrf', '<?php echo e(gp_csrf_token()); ?>');
                    fetch('api/saas_public_requests.php', { method: 'POST', body: fd })
                        .then(function(r){ return r.json(); })
                        .then(function(res){ if (res.ok) window.location.reload(); else alert(res.error || 'Erreur'); });
                }
                </script>
                <?php endif; ?>
        </div>

        <footer class="main-footer">
            <span>&copy; <?php echo date('Y'); ?> SA Rent Car SaaS Platform — Multi-Tenant Control Plane</span>
            <span>Connecté en tant que <strong><?php echo e($ownerEmail); ?></strong></span>
        </footer>
    </div>

    <!-- MODAL: DELIVER CODE PACKAGE ZIP -->
    <div class="modal fade" id="deliverCodeModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="deliverCodeForm" enctype="multipart/form-data">
                    <?php echo gp_csrf_field(); ?>
                    <input type="hidden" name="action" value="deliver_order">
                    <input type="hidden" name="order_id" id="dcOrderId" value="0">
                    <div class="modal-header">
                        <h5 class="modal-title" style="font-weight:800;"><i class="fa-solid fa-file-zipper mr-2" style="color:var(--gp-primary);"></i>Livrer Code Source (<span id="dcRef"></span>)</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="dcFeedback" class="alert d-none"></div>
                        <div class="mb-3 p-3" style="background:var(--gp-surface-2); border-radius:12px; font-size:0.84rem;">
                            <div><strong>Tenant :</strong> <span id="dcTenant"></span></div>
                            <div><strong>Domaine cible :</strong> <code id="dcDomain"></code></div>
                            <div><strong>Montant extra :</strong> <strong id="dcPrice"></strong> MAD</div>
                        </div>
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="dcAutoGen" name="auto_generate" value="1" checked>
                            <label class="custom-control-label" for="dcAutoGen"><strong>Générer automatiquement le ZIP personnalisé</strong> depuis la page et les réglages du tenant (recommandé)</label>
                        </div>
                        <div class="form-group">
                            <label>Ou remplacer par un fichier .zip manuel (optionnel)</label>
                            <input type="file" name="package_zip" accept=".zip,.rar,.tar,.gz" class="form-control-file">
                        </div>
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="dcMarkPaid" name="mark_paid" value="1" checked>
                            <label class="custom-control-label" for="dcMarkPaid">Marquer le paiement extra comme <strong>Payé</strong> (enregistre dans Paiements SaaS)</label>
                        </div>
                        <div class="form-group mb-0">
                            <label>Message / Instructions de déploiement pour le tenant</label>
                            <textarea name="admin_notes" rows="2" class="form-control" placeholder="Ex: Décompressez dans public_html et configurez .env..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-paper-plane mr-1"></i> Envoyer au Tenant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 1: CREATE TENANT -->
    <div class="modal fade" id="createTenantModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="createTenantForm">
                    <?php echo gp_csrf_field(); ?>
                    <input type="hidden" name="action" value="create_tenant">
                    <div class="modal-header">
                        <h5 class="modal-title" style="font-weight:800;"><i class="fa-solid fa-rocket mr-2" style="color:var(--gp-primary);"></i>Provisionner un Nouveau Tenant</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="ctFeedback" class="alert d-none"></div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Nom de l'agence / Société *</label>
                                <input type="text" name="name" class="form-control" required placeholder="Ex: Atlas Car Rental">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Nom du gérant *</label>
                                <input type="text" name="owner_name" class="form-control" required placeholder="Ex: Rachid Alami">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Ville</label>
                                <input type="text" name="city" class="form-control" value="Casablanca">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Téléphone</label>
                                <input type="text" name="phone" class="form-control" placeholder="+212 6…">
                            </div>
                        </div>
                        <hr>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>E-mail Admin du Tenant *</label>
                                <input type="email" name="admin_email" class="form-control" required placeholder="admin@atlascar.ma">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Mot de passe Admin * (min. 6 car.)</label>
                                <input type="text" name="admin_pass" class="form-control" required minlength="6" value="Tenant@2026">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>Plan d'abonnement *</label>
                                <select name="plan_id" class="custom-select">
                                    <?php foreach ($plans as $p): ?>
                                        <option value="<?php echo (int)$p['id']; ?>">
                                            <?php echo e($p['name']); ?> (<?php echo number_format((float)$p['price_monthly'], 0, ',', ' '); ?> MAD/m)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Cycle de facturation</label>
                                <select name="billing_cycle" class="custom-select">
                                    <option value="monthly">Mensuel</option>
                                    <option value="yearly">Annuel</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Statut initial</label>
                                <select name="status" class="custom-select">
                                    <option value="active">Actif (Payé)</option>
                                    <option value="trial">Essai gratuit (14 jours)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label>Notes internes</label>
                            <input type="text" name="notes" class="form-control" placeholder="Source commerciale, remarques…">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-check mr-1"></i> Créer &amp; Provisionner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: EDIT TENANT -->
    <div class="modal fade" id="editTenantModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="editTenantForm">
                    <?php echo gp_csrf_field(); ?>
                    <input type="hidden" name="action" value="update_tenant">
                    <input type="hidden" name="id" id="etId">
                    <div class="modal-header">
                        <h5 class="modal-title" style="font-weight:800;">Modifier le Tenant &amp; Abonnement</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="etFeedback" class="alert d-none"></div>
                        <div class="form-group">
                            <label>Nom du Tenant</label>
                            <input type="text" name="name" id="etName" class="form-control" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Plan</label>
                                <select name="plan_id" id="etPlan" class="custom-select">
                                    <?php foreach ($plans as $p): ?>
                                        <option value="<?php echo (int)$p['id']; ?>"><?php echo e($p['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Statut</label>
                                <select name="status" id="etStatus" class="custom-select">
                                    <option value="active">Actif</option>
                                    <option value="trial">Essai</option>
                                    <option value="suspended">Suspendu</option>
                                    <option value="expired">Expiré</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Cycle</label>
                                <select name="billing_cycle" id="etCycle" class="custom-select">
                                    <option value="monthly">Mensuel</option>
                                    <option value="yearly">Annuel</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Fin d'abonnement</label>
                                <input type="date" name="subscription_end" id="etEnd" class="form-control">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Accès Site Vitrine</label>
                                <select name="override_storefront" id="etOvrStorefront" class="custom-select">
                                    <option value="">Hériter du plan</option>
                                    <option value="1">Autorisé (Forcer ON)</option>
                                    <option value="0">Bloqué (Forcer OFF)</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Accès Page de Liens (/l/slug)</label>
                                <select name="override_link_page" id="etOvrLinkPage" class="custom-select">
                                    <option value="">Hériter du plan</option>
                                    <option value="1">Autorisé (Forcer ON)</option>
                                    <option value="0">Bloqué (Forcer OFF)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label>Notes</label>
                            <input type="text" name="notes" id="etNotes" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 3: RECORD PAYMENT -->
    <div class="modal fade" id="payModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="payForm">
                    <?php echo gp_csrf_field(); ?>
                    <input type="hidden" name="action" value="record_payment">
                    <input type="hidden" name="tenant_id" id="payTenantId">
                    <div class="modal-header">
                        <h5 class="modal-title" style="font-weight:800;">Enregistrer un Paiement — <span id="payTenantName" style="color:var(--gp-primary);"></span></h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="payFeedback" class="alert d-none"></div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Plan</label>
                                <select name="plan_id" id="payPlan" class="custom-select">
                                    <?php foreach ($plans as $p): ?>
                                        <option value="<?php echo (int)$p['id']; ?>"><?php echo e($p['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Cycle (prolonge l'échéance)</label>
                                <select name="billing_cycle" id="payCycle" class="custom-select">
                                    <option value="monthly">+1 Mois (Mensuel)</option>
                                    <option value="yearly">+1 An (Annuel)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Montant (MAD) *</label>
                                <input type="number" step="0.01" name="amount" id="payAmount" class="form-control" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Méthode</label>
                                <select name="payment_method" class="custom-select">
                                    <option value="Virement">Virement bancaire</option>
                                    <option value="Carte">Carte bancaire</option>
                                    <option value="Chèque">Chèque</option>
                                    <option value="Espèces">Espèces</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label>Référence facture / reçu</label>
                            <input type="text" name="reference" id="payRef" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-check mr-1"></i> Valider &amp; Prolonger</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 4: CREATE / EDIT PLAN -->
    <div class="modal fade" id="planModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="planForm">
                    <?php echo gp_csrf_field(); ?>
                    <input type="hidden" name="action" value="save_plan">
                    <input type="hidden" name="id" id="plId" value="0">
                    <div class="modal-header">
                        <h5 class="modal-title" id="plTitle" style="font-weight:800;">Plan d'abonnement</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="plFeedback" class="alert d-none"></div>
                        <div class="form-group">
                            <label>Nom du plan *</label>
                            <input type="text" name="name" id="plName" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" name="description" id="plDesc" class="form-control">
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Prix Mensuel (MAD)</label>
                                <input type="number" step="0.01" name="price_monthly" id="plMonthly" class="form-control" value="490">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Prix Annuel (MAD)</label>
                                <input type="number" step="0.01" name="price_yearly" id="plYearly" class="form-control" value="4900">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>Max Véhicules (-1=∞)</label>
                                <input type="number" name="max_vehicles" id="plMaxV" class="form-control" value="25">
                            </div>
                            <div class="form-group col-md-4">
                                <label>Max Users (-1=∞)</label>
                                <input type="number" name="max_users" id="plMaxU" class="form-control" value="5">
                            </div>
                            <div class="form-group col-md-4">
                                <label>Max Agences (-1=∞)</label>
                                <input type="number" name="max_agencies" id="plMaxA" class="form-control" value="2">
                            </div>
                        </div>
                        <div class="form-row mb-2">
                            <div class="col-md-6">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="plCanStorefront" name="can_storefront" value="1" checked>
                                    <label class="custom-control-label" for="plCanStorefront">Site Vitrine inclus</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="plCanLinkPage" name="can_link_page" value="1" checked>
                                    <label class="custom-control-label" for="plCanLinkPage">Page de Liens (/l/slug) incluse</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label>Fonctionnalités (1 par ligne)</label>
                            <textarea name="features" id="plFeats" rows="3" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary px-4">Enregistrer Plan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/modern-ui.js?v=2026-royal2"></script>
    <script>
    $(function () {
        var csrf = <?php echo json_encode($csrf); ?>;

        // Sync sidebar links with Bootstrap tabs
        $('.js-saas-nav').on('click', function (e) {
            e.preventDefault();
            var target = $(this).data('tab');
            $('#saasTabs a[href="' + target + '"]').tab('show');
            $('.js-saas-nav').removeClass('active-page');
            $(this).addClass('active-page');
        });

        function postForm(form, fbSel) {
            var fb = $(fbSel).addClass('d-none');
            var btn = $(form).find('button[type="submit"]').prop('disabled', true);
            $.post('api/saas.php', $(form).serialize())
                .done(function (res) {
                    if (res && res.ok) {
                        fb.removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                        setTimeout(function () { window.location.reload(); }, 650);
                    } else {
                        fb.removeClass('d-none alert-success').addClass('alert-danger').text((res && res.message) || 'Erreur.');
                        btn.prop('disabled', false);
                    }
                })
                .fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Erreur serveur.';
                    fb.removeClass('d-none alert-success').addClass('alert-danger').text(msg);
                    btn.prop('disabled', false);
                });
        }

        // Modals
        $('#btnNewTenant, #btnNewTenant2').on('click', function () {
            $('#createTenantForm')[0].reset();
            $('#ctFeedback').addClass('d-none');
            $('#createTenantModal').modal('show');
        });
        $('#createTenantForm').on('submit', function (e) { e.preventDefault(); postForm(this, '#ctFeedback'); });

        $('.js-edit-tenant').on('click', function () {
            var t = $(this).data('tenant');
            $('#etId').val(t.id);
            $('#etName').val(t.name);
            $('#etPlan').val(t.plan_id);
            $('#etStatus').val(t.status);
            $('#etCycle').val(t.billing_cycle);
            $('#etEnd').val(t.subscription_end || '');
            $('#etNotes').val(t.notes || '');
            $('#etOvrStorefront').val(t.override_storefront === null || t.override_storefront === undefined ? '' : String(t.override_storefront));
            $('#etOvrLinkPage').val(t.override_link_page === null || t.override_link_page === undefined ? '' : String(t.override_link_page));
            $('#etFeedback').addClass('d-none');
            $('#editTenantModal').modal('show');
        });
        $('#editTenantForm').on('submit', function (e) { e.preventDefault(); postForm(this, '#etFeedback'); });

        $('.js-pay-tenant').on('click', function () {
            var t = $(this).data('tenant');
            $('#payTenantId').val(t.id);
            $('#payTenantName').text(t.name);
            $('#payPlan').val(t.plan_id);
            $('#payCycle').val(t.billing_cycle);
            $('#payAmount').val(t.billing_cycle === 'yearly' ? t.price_yearly : t.price_monthly);
            $('#payRef').val('INV-SAAS-' + Date.now().toString().slice(-6));
            $('#payFeedback').addClass('d-none');
            $('#payModal').modal('show');
        });
        $('#payForm').on('submit', function (e) { e.preventDefault(); postForm(this, '#payFeedback'); });

        $('.js-toggle-tenant').on('click', function () {
            var id = $(this).data('id');
            $.post('api/saas.php', { _csrf: csrf, action: 'toggle_status', id: id })
                .done(function () { window.location.reload(); })
                .fail(function (xhr) { alert((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.'); });
        });

        $('.js-impersonate').on('click', function () {
            var id = $(this).data('id');
            $.post('api/saas.php', { _csrf: csrf, action: 'impersonate_tenant', tenant_id: id })
                .done(function (res) { if (res && res.redirect) window.location.href = res.redirect; })
                .fail(function (xhr) { alert((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.'); });
        });

        $('.js-del-tenant').on('click', function () {
            var id = $(this).data('id'), name = $(this).data('name');
            if (!confirm('Supprimer le tenant « ' + name + ' » et ses comptes ?')) return;
            $.post('api/saas.php', { _csrf: csrf, action: 'delete_tenant', id: id })
                .done(function () { window.location.reload(); })
                .fail(function (xhr) { alert((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.'); });
        });

        $('#btnNewPlan, #btnNewPlanTop').on('click', function () {
            $('#planForm')[0].reset();
            $('#plId').val('0');
            $('#plTitle').text('Créer un plan d\'abonnement');
            $('#plFeedback').addClass('d-none');
            $('#planModal').modal('show');
        });
        $('.js-edit-plan').on('click', function () {
            var p = $(this).data('plan');
            $('#plId').val(p.id);
            $('#plTitle').text('Modifier le plan : ' + p.name);
            $('#plName').val(p.name);
            $('#plDesc').val(p.description);
            $('#plMonthly').val(p.price_monthly);
            $('#plYearly').val(p.price_yearly);
            $('#plMaxV').val(p.max_vehicles);
            $('#plMaxU').val(p.max_users);
            $('#plMaxA').val(p.max_agencies);
            $('#plCanStorefront').prop('checked', p.can_storefront === undefined ? true : Number(p.can_storefront) === 1);
            $('#plCanLinkPage').prop('checked', p.can_link_page === undefined ? true : Number(p.can_link_page) === 1);
            $('#plFeats').val(p.features || '');
            $('#plFeedback').addClass('d-none');
            $('#planModal').modal('show');
        });
        $('#planForm').on('submit', function (e) { e.preventDefault(); postForm(this, '#plFeedback'); });

        // SRE Actions: Flush Queue, Save Feature Flags, Retry DLQ
        $('#btnFlushQueue').on('click', function () {
            var btn = $(this).prop('disabled', true);
            $.post('api/saas.php', { _csrf: csrf, action: 'flush_queue' })
                .done(function (res) {
                    $('#sreFeedback').removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                    setTimeout(function () { window.location.reload(); }, 700);
                })
                .fail(function (xhr) {
                    $('#sreFeedback').removeClass('d-none alert-success').addClass('alert-danger').text((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.');
                    btn.prop('disabled', false);
                });
        });

        $('.js-save-flag').on('click', function () {
            var row = $(this).closest('.js-flag-row');
            $.post('api/saas.php', {
                _csrf: csrf,
                action: 'save_feature_flag',
                flag_key: row.data('key'),
                is_enabled: row.find('.js-flag-enabled').is(':checked') ? 1 : 0,
                rollout_pct: row.find('.js-flag-pct').val(),
                allowed_tenants: row.find('.js-flag-allow').val()
            }).done(function (res) {
                $('#sreFeedback').removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
            }).fail(function (xhr) {
                $('#sreFeedback').removeClass('d-none alert-success').addClass('alert-danger').text((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.');
            });
        });

        $('.js-retry-dlq').on('click', function () {
            $.post('api/saas.php', { _csrf: csrf, action: 'retry_dlq', id: $(this).data('id') })
                .done(function () { window.location.reload(); });
        });

        // Deliver Code Source Modal
        $('.js-open-deliver').on('click', function () {
            $('#dcOrderId').val($(this).data('id'));
            $('#dcRef').text($(this).data('ref'));
            $('#dcTenant').text($(this).data('tenant'));
            $('#dcDomain').text($(this).data('domain'));
            $('#dcPrice').text($(this).data('price'));
            $('#dcFeedback').addClass('d-none');
            $('#deliverCodeModal').modal('show');
        });
        $('#deliverCodeForm').on('submit', function (e) {
            e.preventDefault();
            var fb = $('#dcFeedback').addClass('d-none');
            var btn = $(this).find('button[type="submit"]').prop('disabled', true);
            $.ajax({
                url: 'api/code_orders.php',
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false
            }).done(function (res) {
                if (res && res.ok) {
                    fb.removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                    setTimeout(function () { window.location.reload(); }, 800);
                } else {
                    fb.removeClass('d-none alert-success').addClass('alert-danger').text((res && res.message) || 'Erreur.');
                    btn.prop('disabled', false);
                }
            }).fail(function (xhr) {
                fb.removeClass('d-none alert-success').addClass('alert-danger').text((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur serveur.');
                btn.prop('disabled', false);
            });
        });

        // Charts (Royal Blue & Light Palette — rendered on Dashboard page)
        if (document.getElementById('saasRevChart')) {
        var months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
        var revData = <?php echo json_encode(array_values($payMonthly)); ?>;
        var pLabels = <?php echo json_encode(array_keys($planDistribution)); ?>;
        var pCounts = <?php echo json_encode(array_values($planDistribution)); ?>;
        var tNames  = <?php echo json_encode(array_map(function($t){ return $t['name']; }, $tenants)); ?>;
        var tVehs   = <?php echo json_encode(array_map(function($t){ return (int)$t['used_vehicles']; }, $tenants)); ?>;
        var tCtrs   = <?php echo json_encode(array_map(function($t){ return (int)$t['used_contracts']; }, $tenants)); ?>;

        new Chart(document.getElementById('saasRevChart'), {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Encaissements (MAD)',
                    data: revData,
                    borderColor: '#1d4ed8',
                    backgroundColor: 'rgba(37, 99, 235, 0.16)',
                    pointBackgroundColor: '#1d4ed8',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(29, 78, 216, 0.08)' } },
                    x: { grid: { display: false } }
                }
            }
        });

        new Chart(document.getElementById('saasPlanChart'), {
            type: 'doughnut',
            data: {
                labels: pLabels,
                datasets: [{
                    data: pCounts,
                    backgroundColor: ['#1d4ed8', '#0ea5e9', '#10b981', '#f59e0b'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: { legend: { position: 'bottom' } }
            }
        });

        new Chart(document.getElementById('saasTenantUsageChart'), {
            type: 'bar',
            data: {
                labels: tNames,
                datasets: [
                    { label: 'Véhicules', data: tVehs, backgroundColor: '#1d4ed8', borderRadius: 8 },
                    { label: 'Contrats', data: tCtrs, backgroundColor: '#38bdf8', borderRadius: 8 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(29, 78, 216, 0.08)' } },
                    x: { grid: { display: false } }
                }
            }
        });

        new Chart(document.getElementById('saasStatusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Tenants Actifs', 'En Essai', 'Suspendus', 'Cmd Code Source'],
                datasets: [{
                    data: [<?php echo (int)$activeTenants; ?>, <?php echo (int)$trialTenants; ?>, <?php echo (int)$suspendedTenants; ?>, <?php echo count($codeOrders); ?>],
                    backgroundColor: ['#1d4ed8', '#0ea5e9', '#f43f5e', '#f59e0b'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: { legend: { position: 'bottom' } }
            }
        });
        }
    });
    </script>
</body>
</html>
