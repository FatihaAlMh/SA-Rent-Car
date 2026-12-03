<?php
require_once __DIR__ . '/function/security.php';
gp_require_auth();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Application Gestion Location Voiture">
    <link rel="shortcut icon" href="img/fav.png" />
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="fonts/style.css">
    <link rel="stylesheet" href="css/main.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body>
    <?php include(__DIR__ . '/function/header.php'); ?>

    <div class="container-fluid">
        <?php include(__DIR__ . '/function/menu.php'); ?>

        <div class="main-container">
            <?php
            include(__DIR__ . '/function/select/select_role_session.php');
            include(__DIR__ . '/function/Dashborad/select_count.php');

            $tid      = gp_tenant_id();
            $currency = !empty($devis) ? $devis : 'MAD';
            $tvaRate  = (float)($tva ?? 20);
            $yearNow  = (int)date('Y');
            $yearPrev = $yearNow - 1;

            // Total fleet vs Park (STRICTLY scoped to current tenant)
            $totalCars = (int)$conn->query("SELECT COUNT(*) FROM vehicule WHERE tenant_id = {$tid}")->fetchColumn();
            $parkCars  = (int)$conn->query("SELECT COUNT(*) FROM vehicule WHERE tenant_id = {$tid} AND etat_car = 'Park'")->fetchColumn();
            $activeContracts = (int)$conn->query("SELECT COUNT(*) FROM contrat WHERE tenant_id = {$tid} AND date_reception >= CURDATE()")->fetchColumn();
            $overdueReturns  = (int)$conn->query("SELECT COUNT(*) FROM contrat WHERE tenant_id = {$tid} AND (km_retour IS NULL OR km_retour = 0) AND date_reception < CURDATE()")->fetchColumn();

            // Revenue helper (current year vs previous year, monthly)
            $revByMonthNow  = array_fill(1, 12, 0.0);
            $revByMonthPrev = array_fill(1, 12, 0.0);

            $revStmt = $conn->prepare("
                SELECT YEAR(t.date_livraison) AS yr, MONTH(t.date_livraison) AS mo,
                       SUM(
                           (GREATEST(1, DATEDIFF(t.date_reception, t.date_livraison)) * COALESCE(t.prix_jour, 0))
                           + COALESCE(t.frais_assurance, 0)
                           + COALESCE(f.frais_retard, 0)
                           + COALESCE(f.frais_supl, 0)
                       ) AS total_ht,
                       SUM(CASE WHEN t.num_facture IS NOT NULL AND t.num_facture != '' THEN
                           ((GREATEST(1, DATEDIFF(t.date_reception, t.date_livraison)) * COALESCE(t.prix_jour, 0))
                           + COALESCE(t.frais_assurance, 0)
                           + COALESCE(f.frais_retard, 0)
                           + COALESCE(f.frais_supl, 0)) * (1 + :tva / 100)
                       ELSE
                           (GREATEST(1, DATEDIFF(t.date_reception, t.date_livraison)) * COALESCE(t.prix_jour, 0))
                           + COALESCE(t.frais_assurance, 0)
                       END) AS total_ttc
                FROM contrat t
                LEFT JOIN facture f ON f.num_facture = t.num_facture
                WHERE t.tenant_id = :tid AND YEAR(t.date_livraison) IN (:yNow, :yPrev)
                GROUP BY YEAR(t.date_livraison), MONTH(t.date_livraison)
            ");
            $revStmt->execute([':tid' => $tid, ':tva' => $tvaRate, ':yNow' => $yearNow, ':yPrev' => $yearPrev]);
            foreach ($revStmt->fetchAll() as $row) {
                $m = (int)$row['mo'];
                if ($m >= 1 && $m <= 12) {
                    if ((int)$row['yr'] === $yearNow)  $revByMonthNow[$m]  = round((float)$row['total_ttc'], 2);
                    if ((int)$row['yr'] === $yearPrev) $revByMonthPrev[$m] = round((float)$row['total_ttc'], 2);
                }
            }
            $totalRevNow  = array_sum($revByMonthNow);
            $totalRevPrev = array_sum($revByMonthPrev);

            // Expenses (all-time & current year)
            $repairsYear = (float)$conn->query("SELECT COALESCE(SUM(frais_reparation), 0) FROM reparation WHERE tenant_id = {$tid} AND YEAR(date_reparation) = {$yearNow}")->fetchColumn();
            $repairsAll  = (float)$conn->query("SELECT COALESCE(SUM(frais_reparation), 0) FROM reparation WHERE tenant_id = {$tid}")->fetchColumn();
            $assurYear   = (float)$conn->query("SELECT COALESCE(SUM(prix_assurance), 0) FROM assurance WHERE tenant_id = {$tid} AND YEAR(date_debut) = {$yearNow}")->fetchColumn();
            $totalExpNow = $repairsYear + $assurYear;

            // Fleet breakdown by Brand (top 6)
            $brandRows = $conn->query("SELECT marque, COUNT(*) AS cnt FROM vehicule WHERE tenant_id = {$tid} GROUP BY marque ORDER BY cnt DESC LIMIT 6")->fetchAll();
            $brandLabels = array_map(fn($r) => $r['marque'] ?: 'Autre', $brandRows);
            $brandCounts = array_map(fn($r) => (int)$r['cnt'], $brandRows);

            // Recent contracts
            $recentContracts = $conn->query("
                SELECT t.num_contrat, t.date_livraison, t.date_reception, t.prix_jour, t.frais_assurance,
                       t.km_retour, t.num_facture,
                       GREATEST(1, DATEDIFF(t.date_reception, t.date_livraison)) AS duree,
                       c.nom AS client_nom, c.prenom AS client_prenom,
                       v.marque, v.modele, v.matricule
                FROM contrat t
                LEFT JOIN client c ON c.id = t.id_client
                LEFT JOIN vehicule v ON v.id = t.id_vehicule
                WHERE t.tenant_id = {$tid}
                ORDER BY t.id DESC
                LIMIT 8
            ")->fetchAll();

            // Alert lists
            $today = date('Y-m-d');
            $alMonths = max(1, (int)($alert_assur_visite ?? 1));
            $alVid    = (int)($alert_vidange ?? 1000);
            $alCh     = (int)($alert_chained ?? 1000);

            $alertsVidange = $conn->query("SELECT id, matricule, marque, modele, Carburant, (vidange - km_compteur) AS rest FROM vehicule WHERE tenant_id = {$tid} AND vidange > 0 AND (vidange - km_compteur) <= {$alVid} ORDER BY rest ASC LIMIT 8")->fetchAll();
            $alertsChaine  = $conn->query("SELECT id, matricule, marque, modele, Carburant, (chaine_distr - km_compteur) AS rest FROM vehicule WHERE tenant_id = {$tid} AND chaine_distr > 0 AND (chaine_distr - km_compteur) <= {$alCh} ORDER BY rest ASC LIMIT 8")->fetchAll();
            $alertsAssur   = $conn->query("SELECT id, matricule, marque, modele, assurance FROM vehicule WHERE tenant_id = {$tid} AND assurance IS NOT NULL AND assurance != '0000-00-00' AND TIMESTAMPDIFF(MONTH, '{$today}', assurance) < {$alMonths} ORDER BY assurance ASC LIMIT 8")->fetchAll();
            $alertsVisite  = $conn->query("SELECT id, matricule, marque, modele, visit_tech FROM vehicule WHERE tenant_id = {$tid} AND visit_tech IS NOT NULL AND visit_tech != '0000-00-00' AND TIMESTAMPDIFF(MONTH, '{$today}', visit_tech) < {$alMonths} ORDER BY visit_tech ASC LIMIT 8")->fetchAll();

            $totalAlertsAll = count($alertsVidange) + count($alertsChaine) + count($alertsAssur) + count($alertsVisite);
            $utilPct = $totalCars > 0 ? round((($totalCars - $parkCars + $activeContracts) / $totalCars) * 100) : 0;
            $utilPct = min(100, max(0, $utilPct));

            // Role-Specific Visualization Datasets (strictly tenant-scoped)
            $roleKeyDash = function_exists('gp_role_key') ? gp_role_key() : 'super_admin';

            // Monthly Expenses (Repairs) for current year
            $expByMonth = array_fill(1, 12, 0.0);
            $expRows = $conn->query("SELECT MONTH(date_reparation) AS m, COALESCE(SUM(frais_reparation), 0) AS tot FROM reparation WHERE tenant_id = {$tid} AND YEAR(date_reparation) = {$yearNow} GROUP BY MONTH(date_reparation)")->fetchAll();
            foreach ($expRows as $er) {
                $em = (int)$er['m'];
                if ($em >= 1 && $em <= 12) $expByMonth[$em] = round((float)$er['tot'], 2);
            }

            // Top 5 Vehicles by Revenue (for Super Admin / Manager)
            $topVehRows = $conn->query("
                SELECT CONCAT(v.marque, ' ', v.modele) AS label,
                       ROUND(COALESCE(SUM(GREATEST(1, DATEDIFF(t.date_reception, t.date_livraison)) * t.prix_jour), 0), 2) AS rev
                FROM vehicule v
                LEFT JOIN contrat t ON t.id_vehicule = v.id AND t.tenant_id = {$tid}
                WHERE v.tenant_id = {$tid}
                GROUP BY v.id
                ORDER BY rev DESC
                LIMIT 5
            ")->fetchAll();
            $topVehLabels = array_map(fn($r) => $r['label'], $topVehRows);
            $topVehRevs   = array_map(fn($r) => (float)$r['rev'], $topVehRows);

            // Monthly Contracts vs Reservations (for Agent de Comptoir)
            $ctrByMonth = array_fill(1, 12, 0);
            $rsvByMonth = array_fill(1, 12, 0);
            $cmRows = $conn->query("SELECT MONTH(date_livraison) AS m, COUNT(*) AS cnt FROM contrat WHERE tenant_id = {$tid} AND YEAR(date_livraison) = {$yearNow} GROUP BY MONTH(date_livraison)")->fetchAll();
            foreach ($cmRows as $cr) { $m = (int)$cr['m']; if ($m >= 1 && $m <= 12) $ctrByMonth[$m] = (int)$cr['cnt']; }
            $rmRows = $conn->query("SELECT MONTH(date_livraison) AS m, COUNT(*) AS cnt FROM reservation WHERE tenant_id = {$tid} AND YEAR(date_livraison) = {$yearNow} GROUP BY MONTH(date_livraison)")->fetchAll();
            foreach ($rmRows as $rr) { $m = (int)$rr['m']; if ($m >= 1 && $m <= 12) $rsvByMonth[$m] = (int)$rr['cnt']; }

            $totalContracts = (int)$conn->query("SELECT COUNT(*) FROM contrat WHERE tenant_id = {$tid}")->fetchColumn();
            $closedContracts = max(0, $totalContracts - (int)$activeContracts - (int)$overdueReturns);
            $rentedCars = max(0, (int)$totalCars - (int)$parkCars);
            ?>

            <!-- Helios Pill Quick-Tabs Strip -->
            <div class="page-header mb-3">
                <div class="gp-pill-tabs">
                    <a href="index.php" class="gp-pill-tab active"><i class="fa-solid fa-sparkles"></i> Vue globale</a>
                    <?php if (gp_can_any(['reservation', 'contrat'])): ?>
                    <a href="fleet_operations.php" class="gp-pill-tab">
                        <i class="fa-solid fa-rotate-left"></i> Retours
                        <?php if ($overdueReturns > 0): ?><span class="gp-pill gp-pill-danger py-0 px-2"><?php echo $overdueReturns; ?></span><?php endif; ?>
                    </a>
                    <?php endif; ?>
                    <?php if (gp_can('statistique')): ?>
                    <a href="fleet_analytics.php" class="gp-pill-tab"><i class="fa-solid fa-chart-line"></i> Rentabilité</a>
                    <?php endif; ?>
                    <?php if (gp_can_any(['reservation', 'contrat', 'vehicule'])): ?>
                    <a href="planning.php" class="gp-pill-tab"><i class="fa-solid fa-calendar-days"></i> Planning</a>
                    <?php endif; ?>
                </div>
                <div class="d-flex flex-wrap" style="gap:8px;">
                    <?php if (gp_can('contrat')): ?>
                    <a href="add_contrat.php" class="btn btn-primary btn-sm px-3">
                        <i class="fa-solid fa-plus mr-1"></i> Nouveau contrat
                    </a>
                    <?php endif; ?>
                    <?php if (gp_can_any(['reservation', 'contrat', 'vehicule'])): ?>
                    <a href="check_vehicule.php" class="btn btn-outline-primary btn-sm px-3">
                        <i class="fa-solid fa-magnifying-glass mr-1"></i> Disponibilité
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <?php
            $hero3dBadge = ($nom_ste ?? 'SA Rent Car') . ' · Espace Gestion 3D';
            $hero3dTitle = 'Pilotage de votre flotte en temps réel';
            $hero3dSub   = 'Contrôlez vos véhicules, contrats, réservations web et alertes depuis un seul cockpit moderne.';
            $hero3dMetric1Label = 'Véhicules Dispo';
            $hero3dMetric1Val   = $parkCars . ' / ' . $totalCars;
            $hero3dMetric2Label = 'Taux d\'utilisation';
            $hero3dMetric2Val   = $utilPct . '%';
            $hero3dCtaLabel = gp_can('contrat') ? 'Nouveau contrat' : 'Voir le parc';
            $hero3dCtaUrl   = gp_can('contrat') ? 'add_contrat.php' : 'list_car.php';
            include __DIR__ . '/function/backend_hero_3d.php';
            ?>

            <!-- 6 KPI Cards -->
            <div class="gp-kpi-grid">
                <a href="stat1.php?Y=<?php echo $yearNow; ?>" class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Chiffre d'affaires <?php echo $yearNow; ?></div>
                        <div class="gp-kpi-value"><?php echo number_format($totalRevNow, 0, ',', ' '); ?> <small style="font-size:0.75rem;font-weight:600;"><?php echo e($currency); ?></small></div>
                        <div class="gp-kpi-sub"><?php echo $yearPrev; ?> : <?php echo number_format($totalRevPrev, 0, ',', ' '); ?> <?php echo e($currency); ?></div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-emerald"><i class="fa-solid fa-sack-dollar"></i></div>
                </a>

                <a href="list_car.php" class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Parc Automobile</div>
                        <div class="gp-kpi-value"><?php echo $parkCars; ?> <small style="font-size:0.8rem;color:var(--gp-text-muted);">/ <?php echo $totalCars; ?></small></div>
                        <div class="gp-kpi-sub">Disponibles au parc · <?php echo (int)$count_agence; ?> agence(s)</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-indigo"><i class="fa-solid fa-car-side"></i></div>
                </a>

                <a href="list_contrats.php" class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Contrats</div>
                        <div class="gp-kpi-value"><?php echo (int)$count_reservation; ?></div>
                        <div class="gp-kpi-sub">
                            <?php echo $activeContracts; ?> en cours
                            <?php if ($overdueReturns > 0): ?>
                                · <span class="text-danger font-weight-bold"><?php echo $overdueReturns; ?> à clôturer</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-sky"><i class="fa-solid fa-file-signature"></i></div>
                </a>

                <a href="list_client.php" class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Portefeuille Clients</div>
                        <div class="gp-kpi-value"><?php echo (int)$count_client; ?></div>
                        <div class="gp-kpi-sub">Particuliers &amp; Sociétés</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-indigo"><i class="fa-solid fa-users"></i></div>
                </a>

                <a href="list_Reparation.php" class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Dépenses <?php echo $yearNow; ?></div>
                        <div class="gp-kpi-value"><?php echo number_format($totalExpNow, 0, ',', ' '); ?> <small style="font-size:0.75rem;font-weight:600;"><?php echo e($currency); ?></small></div>
                        <div class="gp-kpi-sub">Total réparations : <?php echo number_format($repairsAll, 0, ',', ' '); ?> <?php echo e($currency); ?></div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-amber"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                </a>

                <a href="#alertsSection" class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Alertes Maintenance</div>
                        <div class="gp-kpi-value"><?php echo $totalAlertsAll; ?></div>
                        <div class="gp-kpi-sub">Vidanges, assurances &amp; visites</div>
                    </div>
                    <div class="gp-kpi-icon <?php echo $totalAlertsAll > 0 ? 'gp-ic-rose' : 'gp-ic-emerald'; ?>">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                </a>
            </div>

            <!-- Charts Row -->
            <div class="row gutters mb-4">
                <div class="col-xl-8 col-lg-8 col-md-12 mb-3 mb-lg-0">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div>
                                <div class="card-title">Évolution des recettes (<?php echo $yearPrev; ?> vs <?php echo $yearNow; ?>)</div>
                                <small class="text-muted">Chiffre d'affaires mensuel TTC en <?php echo e($currency); ?></small>
                            </div>
                            <a href="stat2.php" class="btn btn-sm btn-outline-primary">Détails &rarr;</a>
                        </div>
                        <div class="card-body">
                            <div style="height: 290px; position: relative;">
                                <canvas id="gpRevenueChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-12">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div>
                                <div class="card-title">Répartition du parc</div>
                                <small class="text-muted">Top marques (<?php echo $totalCars; ?> véhicules)</small>
                            </div>
                            <a href="fleet_analytics.php" class="btn btn-sm btn-outline-primary">ROI &rarr;</a>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-center">
                            <div style="height: 270px; width: 100%; position: relative;">
                                <canvas id="gpFleetChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role-Tailored Extra Visualization Diagrams -->
            <div class="row gutters mb-4">
                <?php if ($roleKeyDash === 'agent_comptoir'): ?>
                <div class="col-xl-8 col-lg-8 col-md-12 mb-3 mb-lg-0">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div>
                                <div class="card-title"><i class="fa-solid fa-chart-column mr-2" style="color:var(--gp-primary);"></i>Activité Comptoir : Contrats vs Réservations (<?php echo $yearNow; ?>)</div>
                                <small class="text-muted">Volume mensuel des dossiers traités au comptoir</small>
                            </div>
                            <span class="gp-pill gp-pill-primary">Agent de Comptoir</span>
                        </div>
                        <div class="card-body">
                            <div style="height: 250px; position: relative;"><canvas id="gpRoleChart1"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12">
                    <div class="card h-100">
                        <div class="card-header">
                            <div class="card-title"><i class="fa-solid fa-chart-pie mr-2" style="color:var(--gp-primary);"></i>Statut des Contrats</div>
                            <small class="text-muted">En cours, à clôturer &amp; clôturés</small>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-center">
                            <div style="height: 250px; width: 100%; position: relative;"><canvas id="gpRoleChart2"></canvas></div>
                        </div>
                    </div>
                </div>
                <?php elseif ($roleKeyDash === 'responsable_parc'): ?>
                <div class="col-xl-8 col-lg-8 col-md-12 mb-3 mb-lg-0">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div>
                                <div class="card-title"><i class="fa-solid fa-wrench mr-2" style="color:var(--gp-primary);"></i>Coûts d'Entretien &amp; Réparations (<?php echo $yearNow; ?>)</div>
                                <small class="text-muted">Suivi mensuel des dépenses techniques en <?php echo e($currency); ?></small>
                            </div>
                            <span class="gp-pill gp-pill-info">Responsable Parc</span>
                        </div>
                        <div class="card-body">
                            <div style="height: 250px; position: relative;"><canvas id="gpRoleChart1"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12">
                    <div class="card h-100">
                        <div class="card-header">
                            <div class="card-title"><i class="fa-solid fa-car-side mr-2" style="color:var(--gp-primary);"></i>État Opérationnel du Parc</div>
                            <small class="text-muted">Disponibles, en location &amp; alertes</small>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-center">
                            <div style="height: 250px; width: 100%; position: relative;"><canvas id="gpRoleChart2"></canvas></div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="col-xl-7 col-lg-7 col-md-12 mb-3 mb-lg-0">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div>
                                <div class="card-title"><i class="fa-solid fa-scale-balanced mr-2" style="color:var(--gp-primary);"></i>Recettes vs Dépenses Entretien (<?php echo $yearNow; ?>)</div>
                                <small class="text-muted">Vue financière mensuelle en <?php echo e($currency); ?></small>
                            </div>
                            <span class="gp-pill gp-pill-primary">Direction &amp; Gestion</span>
                        </div>
                        <div class="card-body">
                            <div style="height: 250px; position: relative;"><canvas id="gpRoleChart1"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-5 col-md-12">
                    <div class="card h-100">
                        <div class="card-header">
                            <div class="card-title"><i class="fa-solid fa-trophy mr-2" style="color:var(--gp-primary);"></i>Top 5 Véhicules par Chiffre d'Affaires</div>
                            <small class="text-muted">Revenus cumulés (<?php echo e($currency); ?>)</small>
                        </div>
                        <div class="card-body">
                            <div style="height: 250px; position: relative;"><canvas id="gpRoleChart2"></canvas></div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Operational Row: Recent Contracts + Priority Alerts -->
            <div class="row gutters">
                <div class="col-xl-7 col-lg-7 col-md-12 mb-3 mb-lg-0">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div class="card-title"><i class="fa-solid fa-file-contract text-primary mr-2"></i>Derniers contrats</div>
                            <a href="list_contrats.php" class="btn btn-sm btn-outline-primary">Voir tout</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Contrat</th>
                                            <th>Client</th>
                                            <th>Véhicule</th>
                                            <th>Période</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($recentContracts)): ?>
                                            <tr><td colspan="6" class="text-center text-muted py-4">Aucun contrat enregistré.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($recentContracts as $ct):
                                                $montant = ((int)$ct['duree'] * (float)$ct['prix_jour']) + (float)$ct['frais_assurance'];
                                                $isReturned = !empty($ct['km_retour']);
                                                $isLate = !$isReturned && $ct['date_reception'] < date('Y-m-d');
                                            ?>
                                            <tr>
                                                <td>
                                                    <a href="details_contrats.php?num_contrat=<?php echo urlencode((string)$ct['num_contrat']); ?>" class="font-weight-bold">
                                                        <?php echo e($ct['num_contrat']); ?>
                                                    </a>
                                                </td>
                                                <td><?php echo e(trim(($ct['client_nom'] ?? '') . ' ' . ($ct['client_prenom'] ?? ''))); ?></td>
                                                <td>
                                                    <span class="font-weight-semibold"><?php echo e($ct['marque']); ?></span>
                                                    <small class="text-muted d-block"><?php echo e(strtoupper((string)$ct['matricule'])); ?></small>
                                                </td>
                                                <td>
                                                    <small><?php echo e($ct['date_livraison']); ?> &rarr; <?php echo e($ct['date_reception']); ?></small>
                                                    <small class="text-muted d-block"><?php echo (int)$ct['duree']; ?> jour(s)</small>
                                                </td>
                                                <td style="font-variant-numeric:tabular-nums; font-weight:700;">
                                                    <?php echo number_format($montant, 0, ',', ' ') . ' ' . e($currency); ?>
                                                </td>
                                                <td>
                                                    <?php if ($isReturned): ?>
                                                        <span class="gp-pill gp-pill-success">Clôturé</span>
                                                    <?php elseif ($isLate): ?>
                                                        <span class="gp-pill gp-pill-danger">À clôturer</span>
                                                    <?php else: ?>
                                                        <span class="gp-pill gp-pill-info">En cours</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5 col-lg-5 col-md-12" id="alertsSection">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div class="card-title"><i class="fa-solid fa-bell text-danger mr-2"></i>Alertes prioritaires</div>
                            <span class="gp-pill <?php echo $totalAlertsAll > 0 ? 'gp-pill-danger' : 'gp-pill-success'; ?>">
                                <?php echo $totalAlertsAll; ?> alerte(s)
                            </span>
                        </div>
                        <div class="card-body">
                            <ul class="nav nav-pills mb-3" id="alertTabs" role="tablist" style="gap:6px;">
                                <li class="nav-item"><a class="nav-link active py-1 px-2" data-toggle="tab" href="#tabAssur" style="font-size:0.78rem;">Assurance (<?php echo count($alertsAssur); ?>)</a></li>
                                <li class="nav-item"><a class="nav-link py-1 px-2" data-toggle="tab" href="#tabVisite" style="font-size:0.78rem;">Visite Tech (<?php echo count($alertsVisite); ?>)</a></li>
                                <li class="nav-item"><a class="nav-link py-1 px-2" data-toggle="tab" href="#tabVidange" style="font-size:0.78rem;">Vidange (<?php echo count($alertsVidange); ?>)</a></li>
                                <li class="nav-item"><a class="nav-link py-1 px-2" data-toggle="tab" href="#tabChaine" style="font-size:0.78rem;">Chaîne (<?php echo count($alertsChaine); ?>)</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="tabAssur">
                                    <?php if (empty($alertsAssur)): ?>
                                        <div class="text-center text-muted py-4"><i class="fa-solid fa-circle-check text-success mr-1"></i> Toutes les assurances sont valides.</div>
                                    <?php else: foreach ($alertsAssur as $item): ?>
                                        <a href="list_car.php?idcar=<?php echo (int)$item['id']; ?>" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none" style="color:var(--gp-text);">
                                            <span><strong><?php echo e($item['marque'] . ' ' . $item['modele']); ?></strong> <small class="text-muted">(<?php echo e(strtoupper((string)$item['matricule'])); ?>)</small></span>
                                            <span class="gp-pill gp-pill-danger"><?php echo e($item['assurance']); ?></span>
                                        </a>
                                    <?php endforeach; endif; ?>
                                </div>
                                <div class="tab-pane fade" id="tabVisite">
                                    <?php if (empty($alertsVisite)): ?>
                                        <div class="text-center text-muted py-4"><i class="fa-solid fa-circle-check text-success mr-1"></i> Toutes les visites techniques sont à jour.</div>
                                    <?php else: foreach ($alertsVisite as $item): ?>
                                        <a href="list_car.php?idcar=<?php echo (int)$item['id']; ?>" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none" style="color:var(--gp-text);">
                                            <span><strong><?php echo e($item['marque'] . ' ' . $item['modele']); ?></strong> <small class="text-muted">(<?php echo e(strtoupper((string)$item['matricule'])); ?>)</small></span>
                                            <span class="gp-pill gp-pill-warning"><?php echo e($item['visit_tech']); ?></span>
                                        </a>
                                    <?php endforeach; endif; ?>
                                </div>
                                <div class="tab-pane fade" id="tabVidange">
                                    <?php if (empty($alertsVidange)): ?>
                                        <div class="text-center text-muted py-4"><i class="fa-solid fa-circle-check text-success mr-1"></i> Aucune vidange urgente.</div>
                                    <?php else: foreach ($alertsVidange as $item): ?>
                                        <a href="list_Vidange.php?idcar=<?php echo (int)$item['id']; ?>" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none" style="color:var(--gp-text);">
                                            <span><strong><?php echo e($item['marque'] . ' ' . $item['modele']); ?></strong> <small class="text-muted">(<?php echo e(strtoupper((string)$item['matricule'])); ?>)</small></span>
                                            <span class="gp-pill gp-pill-warning"><?php echo (int)$item['rest']; ?> km</span>
                                        </a>
                                    <?php endforeach; endif; ?>
                                </div>
                                <div class="tab-pane fade" id="tabChaine">
                                    <?php if (empty($alertsChaine)): ?>
                                        <div class="text-center text-muted py-4"><i class="fa-solid fa-circle-check text-success mr-1"></i> Aucune chaîne de distribution à changer.</div>
                                    <?php else: foreach ($alertsChaine as $item): ?>
                                        <a href="list_distribution.php?idcar=<?php echo (int)$item['id']; ?>" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none" style="color:var(--gp-text);">
                                            <span><strong><?php echo e($item['marque'] . ' ' . $item['modele']); ?></strong> <small class="text-muted">(<?php echo e(strtoupper((string)$item['matricule'])); ?>)</small></span>
                                            <span class="gp-pill gp-pill-danger"><?php echo (int)$item['rest']; ?> km</span>
                                        </a>
                                    <?php endforeach; endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <?php include(__DIR__ . '/function/footer.php'); ?>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/moment.js"></script>
    <script src="js/main.js"></script>
    <script>
    (function () {
        var months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
        var revNow  = <?php echo json_encode(array_values($revByMonthNow)); ?>;
        var revPrev = <?php echo json_encode(array_values($revByMonthPrev)); ?>;
        var currency = <?php echo json_encode($currency); ?>;

        var revChart = null;
        var fleetChart = null;
        var roleChart1 = null;
        var roleChart2 = null;
        var roleKeyDash = <?php echo json_encode($roleKeyDash); ?>;
        var expNow = <?php echo json_encode(array_values($expByMonth)); ?>;
        var topVehLabels = <?php echo json_encode($topVehLabels); ?>;
        var topVehRevs = <?php echo json_encode($topVehRevs); ?>;
        var ctrByMonth = <?php echo json_encode(array_values($ctrByMonth)); ?>;
        var rsvByMonth = <?php echo json_encode(array_values($rsvByMonth)); ?>;

        function buildCharts() {
            var isLight = document.documentElement.getAttribute('data-theme') === 'light';
            var tickColor = isLight ? '#475569' : '#94a3b8';
            var gridColor = isLight ? 'rgba(29,78,216,0.08)' : 'rgba(148,163,184,0.10)';
            var accent = isLight ? '#1d4ed8' : '#3b82f6';
            var sky = isLight ? '#0ea5e9' : '#38bdf8';
            var prevStroke = isLight ? 'rgba(71,85,105,0.45)' : 'rgba(148,163,184,0.45)';

            if (revChart) revChart.destroy();
            if (fleetChart) fleetChart.destroy();
            if (roleChart1) roleChart1.destroy();
            if (roleChart2) roleChart2.destroy();

            var ctxRev = document.getElementById('gpRevenueChart');
            if (ctxRev) {
                var c2d = ctxRev.getContext('2d');
                var grad = c2d.createLinearGradient(0, 0, 0, 290);
                grad.addColorStop(0, isLight ? 'rgba(29,78,216,0.24)' : 'rgba(59,130,246,0.32)');
                grad.addColorStop(1, 'rgba(59,130,246,0.0)');

                revChart = new Chart(ctxRev, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [
                            {
                                label: '<?php echo $yearNow; ?>',
                                data: revNow,
                                borderColor: accent,
                                backgroundColor: grad,
                                borderWidth: 2.6,
                                fill: true,
                                tension: 0.42,
                                pointRadius: 3.5,
                                pointHoverRadius: 7,
                                pointBackgroundColor: '#ffffff',
                                pointBorderColor: accent,
                                pointBorderWidth: 2.5
                            },
                            {
                                label: '<?php echo $yearPrev; ?>',
                                data: revPrev,
                                borderColor: prevStroke,
                                backgroundColor: 'transparent',
                                borderWidth: 1.8,
                                borderDash: [5, 5],
                                fill: false,
                                tension: 0.42,
                                pointRadius: 0,
                                pointHoverRadius: 5
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { position: 'top', align: 'end', labels: { color: tickColor, usePointStyle: true } },
                            tooltip: {
                                backgroundColor: isLight ? '#0f172a' : '#162547',
                                borderColor: 'rgba(59,130,246,0.35)',
                                borderWidth: 1,
                                padding: 12,
                                cornerRadius: 12,
                                callbacks: {
                                    label: function (ctx) {
                                        return ctx.dataset.label + ': ' + Number(ctx.raw).toLocaleString('fr-FR') + ' ' + currency;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } },
                            x: { grid: { display: false }, ticks: { color: tickColor } }
                        }
                    }
                });
            }

            var ctxFleet = document.getElementById('gpFleetChart');
            if (ctxFleet) {
                fleetChart = new Chart(ctxFleet, {
                    type: 'doughnut',
                    data: {
                        labels: <?php echo json_encode($brandLabels); ?>,
                        datasets: [{
                            data: <?php echo json_encode($brandCounts); ?>,
                            backgroundColor: ['#1d4ed8', '#0ea5e9', '#10b981', '#f59e0b', '#60a5fa', '#0284c7'],
                            borderWidth: 0,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { position: 'bottom', labels: { color: tickColor, usePointStyle: true, padding: 14 } }
                        }
                    }
                });
            }

            // Role-specific extra charts
            var ctxR1 = document.getElementById('gpRoleChart1');
            var ctxR2 = document.getElementById('gpRoleChart2');
            if (ctxR1 && ctxR2) {
                if (roleKeyDash === 'agent_comptoir') {
                    roleChart1 = new Chart(ctxR1, {
                        type: 'bar',
                        data: {
                            labels: months,
                            datasets: [
                                { label: 'Contrats', data: ctrByMonth, backgroundColor: accent, borderRadius: 6 },
                                { label: 'Réservations', data: rsvByMonth, backgroundColor: sky, borderRadius: 6 }
                            ]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: { legend: { position: 'bottom', labels: { color: tickColor, usePointStyle: true } } },
                            scales: { y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } }, x: { grid: { display: false }, ticks: { color: tickColor } } }
                        }
                    });
                    roleChart2 = new Chart(ctxR2, {
                        type: 'doughnut',
                        data: {
                            labels: ['En cours', 'À clôturer', 'Clôturés'],
                            datasets: [{ data: [<?php echo (int)$activeContracts; ?>, <?php echo (int)$overdueReturns; ?>, <?php echo (int)$closedContracts; ?>], backgroundColor: ['#1d4ed8', '#f43f5e', '#10b981'], borderWidth: 0 }]
                        },
                        options: { responsive: true, maintainAspectRatio: false, cutout: '64%', plugins: { legend: { position: 'bottom', labels: { color: tickColor, usePointStyle: true } } } }
                    });
                } else if (roleKeyDash === 'responsable_parc') {
                    roleChart1 = new Chart(ctxR1, {
                        type: 'bar',
                        data: {
                            labels: months,
                            datasets: [{ label: 'Réparations (' + currency + ')', data: expNow, backgroundColor: '#0ea5e9', borderRadius: 7 }]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } }, x: { grid: { display: false }, ticks: { color: tickColor } } }
                        }
                    });
                    roleChart2 = new Chart(ctxR2, {
                        type: 'doughnut',
                        data: {
                            labels: ['Disponibles', 'En location', 'Alertes entretien'],
                            datasets: [{ data: [<?php echo (int)$parkCars; ?>, <?php echo (int)$rentedCars; ?>, <?php echo (int)$totalAlertsAll; ?>], backgroundColor: ['#10b981', '#1d4ed8', '#f59e0b'], borderWidth: 0 }]
                        },
                        options: { responsive: true, maintainAspectRatio: false, cutout: '64%', plugins: { legend: { position: 'bottom', labels: { color: tickColor, usePointStyle: true } } } }
                    });
                } else {
                    roleChart1 = new Chart(ctxR1, {
                        type: 'bar',
                        data: {
                            labels: months,
                            datasets: [
                                { label: 'Recettes (' + currency + ')', data: revNow, backgroundColor: accent, borderRadius: 6 },
                                { label: 'Dépenses (' + currency + ')', data: expNow, backgroundColor: '#f43f5e', borderRadius: 6 }
                            ]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: { legend: { position: 'bottom', labels: { color: tickColor, usePointStyle: true } } },
                            scales: { y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } }, x: { grid: { display: false }, ticks: { color: tickColor } } }
                        }
                    });
                    roleChart2 = new Chart(ctxR2, {
                        type: 'bar',
                        data: {
                            labels: topVehLabels,
                            datasets: [{ label: 'CA (' + currency + ')', data: topVehRevs, backgroundColor: ['#1d4ed8', '#2563eb', '#0ea5e9', '#38bdf8', '#60a5fa'], borderRadius: 7 }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true, maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { x: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } }, y: { grid: { display: false }, ticks: { color: tickColor } } }
                        }
                    });
                }
            }
        }

        buildCharts();
        window.addEventListener('gp:themechange', buildCharts);
    })();
    </script>
</body>
</html>
