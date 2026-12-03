<?php
require_once __DIR__ . '/function/security.php';
gp_require_auth();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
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
            $tid      = gp_tenant_id();
            $currency = !empty($devis) ? $devis : 'MAD';
            $tvaRate  = (float)($tva ?? 20);
            $selectedYear = isset($_GET['year']) && $_GET['year'] !== 'all' ? (int)$_GET['year'] : 0;

            $years = $conn->query("SELECT DISTINCT YEAR(date_livraison) AS y FROM contrat WHERE tenant_id = {$tid} AND date_livraison IS NOT NULL ORDER BY y DESC")->fetchAll(PDO::FETCH_COLUMN);

            // Build per-vehicle revenue & costs (STRICTLY scoped to tenant)
            $yearWhereContrat = $selectedYear > 0 ? "AND YEAR(t.date_livraison) = {$selectedYear}" : "";
            $yearWhereRep     = $selectedYear > 0 ? "AND YEAR(r.date_reparation) = {$selectedYear}" : "";
            $yearWhereAssur   = $selectedYear > 0 ? "AND YEAR(a.date_debut) = {$selectedYear}" : "";

            $sql = "
                SELECT
                    v.id, v.matricule, v.marque, v.modele, v.Carburant, v.prix_jour, v.prix_achat, v.etat_car, v.km_compteur,
                    COALESCE(c_agg.nb_contrats, 0) AS nb_contrats,
                    COALESCE(c_agg.total_jours, 0) AS total_jours,
                    COALESCE(c_agg.revenu_ttc, 0)  AS revenu_ttc,
                    COALESCE(r_agg.total_rep, 0)   AS total_rep,
                    COALESCE(a_agg.total_assur, 0) AS total_assur
                FROM vehicule v
                LEFT JOIN (
                    SELECT t.id_vehicule,
                           COUNT(*) AS nb_contrats,
                           SUM(GREATEST(1, DATEDIFF(t.date_reception, t.date_livraison))) AS total_jours,
                           SUM(CASE WHEN t.num_facture IS NOT NULL AND t.num_facture != '' THEN
                               ((GREATEST(1, DATEDIFF(t.date_reception, t.date_livraison)) * COALESCE(t.prix_jour, 0))
                                + COALESCE(t.frais_assurance, 0)
                                + COALESCE(f.frais_retard, 0)
                                + COALESCE(f.frais_supl, 0)) * (1 + {$tvaRate} / 100)
                           ELSE
                               (GREATEST(1, DATEDIFF(t.date_reception, t.date_livraison)) * COALESCE(t.prix_jour, 0))
                               + COALESCE(t.frais_assurance, 0)
                           END) AS revenu_ttc
                    FROM contrat t
                    LEFT JOIN facture f ON f.num_facture = t.num_facture
                    WHERE t.tenant_id = {$tid} {$yearWhereContrat}
                    GROUP BY t.id_vehicule
                ) c_agg ON c_agg.id_vehicule = v.id
                LEFT JOIN (
                    SELECT r.id_vehicule, SUM(COALESCE(r.frais_reparation, 0)) AS total_rep
                    FROM reparation r
                    WHERE r.tenant_id = {$tid} {$yearWhereRep}
                    GROUP BY r.id_vehicule
                ) r_agg ON r_agg.id_vehicule = v.id
                LEFT JOIN (
                    SELECT a.id_car, SUM(COALESCE(a.prix_assurance, 0)) AS total_assur
                    FROM assurance a
                    WHERE a.tenant_id = {$tid} {$yearWhereAssur}
                    GROUP BY a.id_car
                ) a_agg ON a_agg.id_car = v.id
                WHERE v.tenant_id = {$tid}
                ORDER BY revenu_ttc DESC, v.id DESC
            ";

            $rows = $conn->query($sql)->fetchAll();

            $sumRevenue = 0.0;
            $sumCosts   = 0.0;
            $sumDays    = 0;
            $sumContracts = 0;

            foreach ($rows as &$r) {
                $r['total_costs'] = (float)$r['total_rep'] + (float)$r['total_assur'];
                $r['net_profit']  = (float)$r['revenu_ttc'] - $r['total_costs'];
                $r['roi_pct']     = ((float)$r['prix_achat'] > 0) ? round(($r['net_profit'] / (float)$r['prix_achat']) * 100, 1) : null;
                $sumRevenue   += (float)$r['revenu_ttc'];
                $sumCosts     += $r['total_costs'];
                $sumDays      += (int)$r['total_jours'];
                $sumContracts += (int)$r['nb_contrats'];
            }
            unset($r);

            $netTotal = $sumRevenue - $sumCosts;
            $marginPct = $sumRevenue > 0 ? round(($netTotal / $sumRevenue) * 100, 1) : 0;

            $top10 = array_slice($rows, 0, 10);
            $chartLabels = array_map(fn($x) => $x['marque'] . ' (' . strtoupper((string)$x['matricule']) . ')', $top10);
            $chartRev    = array_map(fn($x) => round((float)$x['revenu_ttc'], 2), $top10);
            $chartCost   = array_map(fn($x) => round((float)$x['total_costs'], 2), $top10);
            ?>

            <div class="page-header mb-3">
                <div>
                    <h4 class="mb-1" style="font-weight:800; letter-spacing:-0.02em;">
                        <i class="fa-solid fa-chart-line text-primary mr-2"></i>Rentabilité &amp; ROI de la Flotte
                    </h4>
                    <div class="text-muted" style="font-size:0.84rem;">
                        Analyse financière par véhicule : revenus générés, coûts de maintenance et bénéfice net
                    </div>
                </div>
                <div class="d-flex align-items-center flex-wrap" style="gap:8px;">
                    <form method="get" class="d-inline-flex align-items-center" style="gap:6px;">
                        <select name="year" class="custom-select custom-select-sm" onchange="this.form.submit()" style="min-width:155px;">
                            <option value="all" <?php echo $selectedYear === 0 ? 'selected' : ''; ?>>Toutes les années</option>
                            <?php foreach ($years as $y): ?>
                                <option value="<?php echo (int)$y; ?>" <?php echo $selectedYear === (int)$y ? 'selected' : ''; ?>>
                                    Année <?php echo (int)$y; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                    <button type="button" class="btn btn-success btn-sm px-3" onclick="gpExportTableCSV('#analyticsTable', 'rentabilite-flotte.csv')">
                        <i class="fa-solid fa-file-csv mr-1"></i> Exporter Excel (CSV)
                    </button>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="gp-kpi-grid">
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Revenu Brut TTC</div>
                        <div class="gp-kpi-value"><?php echo number_format($sumRevenue, 0, ',', ' '); ?> <small style="font-size:0.75rem;"><?php echo e($currency); ?></small></div>
                        <div class="gp-kpi-sub"><?php echo $sumContracts; ?> contrats · <?php echo $sumDays; ?> jours loués</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-emerald"><i class="fa-solid fa-coins"></i></div>
                </div>
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Coûts Flotte</div>
                        <div class="gp-kpi-value"><?php echo number_format($sumCosts, 0, ',', ' '); ?> <small style="font-size:0.75rem;"><?php echo e($currency); ?></small></div>
                        <div class="gp-kpi-sub">Réparations + Assurances</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-rose"><i class="fa-solid fa-wrench"></i></div>
                </div>
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Bénéfice Net</div>
                        <div class="gp-kpi-value <?php echo $netTotal >= 0 ? 'text-success' : 'text-danger'; ?>">
                            <?php echo number_format($netTotal, 0, ',', ' '); ?> <small style="font-size:0.75rem;"><?php echo e($currency); ?></small>
                        </div>
                        <div class="gp-kpi-sub">Marge nette : <strong><?php echo $marginPct; ?>%</strong></div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-indigo"><i class="fa-solid fa-arrow-trend-up"></i></div>
                </div>
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Revenu / Jour Loué</div>
                        <div class="gp-kpi-value">
                            <?php echo $sumDays > 0 ? number_format($sumRevenue / $sumDays, 0, ',', ' ') : '0'; ?>
                            <small style="font-size:0.75rem;"><?php echo e($currency); ?></small>
                        </div>
                        <div class="gp-kpi-sub">Sur <?php echo count($rows); ?> véhicules au parc</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-sky"><i class="fa-solid fa-gauge"></i></div>
                </div>
            </div>

            <!-- Top 10 Chart -->
            <div class="card mb-4">
                <div class="card-header">
                    <div class="card-title">Top 10 Véhicules — Revenu TTC vs Coûts (<?php echo e($currency); ?>)</div>
                </div>
                <div class="card-body">
                    <div style="height:310px; position:relative;">
                        <canvas id="topVehiclesChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Detailed Table -->
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="card-title">Performance détaillée par véhicule (<?php echo count($rows); ?>)</div>
                    <small class="text-muted">Trié par revenu généré</small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" id="analyticsTable">
                            <thead>
                                <tr>
                                    <th>Véhicule</th>
                                    <th>Matricule</th>
                                    <th>Tarif / J</th>
                                    <th>Contrats</th>
                                    <th>Jours loués</th>
                                    <th>Revenu TTC</th>
                                    <th>Coûts</th>
                                    <th>Bénéfice Net</th>
                                    <th>ROI</th>
                                    <th>État</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $v): ?>
                                <tr>
                                    <td>
                                        <a href="details_car.php?idcar=<?php echo (int)$v['id']; ?>" class="font-weight-bold">
                                            <?php echo e($v['marque'] . ' ' . $v['modele']); ?>
                                        </a>
                                        <small class="text-muted d-block"><?php echo e($v['Carburant']); ?> · <?php echo number_format((int)$v['km_compteur'], 0, ',', ' '); ?> km</small>
                                    </td>
                                    <td><strong><?php echo e(strtoupper((string)$v['matricule'])); ?></strong></td>
                                    <td style="font-variant-numeric:tabular-nums;"><?php echo number_format((float)$v['prix_jour'], 0, ',', ' '); ?> <?php echo e($currency); ?></td>
                                    <td><?php echo (int)$v['nb_contrats']; ?></td>
                                    <td><?php echo (int)$v['total_jours']; ?> j</td>
                                    <td style="font-variant-numeric:tabular-nums; font-weight:700; color:var(--gp-success);">
                                        <?php echo number_format((float)$v['revenu_ttc'], 0, ',', ' '); ?> <?php echo e($currency); ?>
                                    </td>
                                    <td style="font-variant-numeric:tabular-nums; color:var(--gp-danger);">
                                        <?php echo number_format((float)$v['total_costs'], 0, ',', ' '); ?> <?php echo e($currency); ?>
                                    </td>
                                    <td style="font-variant-numeric:tabular-nums; font-weight:800;" class="<?php echo $v['net_profit'] >= 0 ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo number_format((float)$v['net_profit'], 0, ',', ' '); ?> <?php echo e($currency); ?>
                                    </td>
                                    <td>
                                        <?php if ($v['roi_pct'] !== null): ?>
                                            <span class="gp-pill <?php echo $v['roi_pct'] >= 20 ? 'gp-pill-success' : ($v['roi_pct'] > 0 ? 'gp-pill-info' : 'gp-pill-danger'); ?>">
                                                <?php echo $v['roi_pct']; ?>%
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="gp-pill <?php echo strtolower((string)$v['etat_car']) === 'park' ? 'gp-pill-success' : 'gp-pill-warning'; ?>">
                                            <?php echo e($v['etat_car'] ?: 'Park'); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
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
    new Chart(document.getElementById('topVehiclesChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($chartLabels); ?>,
            datasets: [
                { label: 'Revenu TTC', data: <?php echo json_encode($chartRev); ?>, backgroundColor: '#4f46e5', borderRadius: 6, maxBarThickness: 26 },
                { label: 'Coûts (Réparations + Assur.)', data: <?php echo json_encode($chartCost); ?>, backgroundColor: '#ef4444', borderRadius: 6, maxBarThickness: 26 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top', align: 'end' } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,0.15)' } },
                x: { grid: { display: false } }
            }
        }
    });
    </script>
</body>
</html>
