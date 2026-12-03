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
</head>
<body>
    <?php include(__DIR__ . '/function/header.php'); ?>

    <div class="container-fluid">
        <?php include(__DIR__ . '/function/menu.php'); ?>

        <div class="main-container">
            <?php
            include(__DIR__ . '/function/select/select_role_session.php');
            $tid = gp_tenant_id();
            $currency = !empty($devis) ? $devis : 'MAD';

            // Active or unreturned contracts (STRICTLY scoped to current tenant)
            $openContracts = $conn->query("
                SELECT t.id, t.num_contrat, t.date_livraison, t.date_reception, t.prix_jour, t.frais_assurance,
                       t.prix_avance, t.km_depart, t.km_retour,
                       GREATEST(1, DATEDIFF(t.date_reception, t.date_livraison)) AS duree,
                       DATEDIFF(CURDATE(), t.date_reception) AS days_late,
                       c.nom AS client_nom, c.prenom AS client_prenom, c.tel AS client_tel,
                       v.id AS car_id, v.marque, v.modele, v.matricule, v.km_compteur
                FROM contrat t
                LEFT JOIN client c ON c.id = t.id_client
                LEFT JOIN vehicule v ON v.id = t.id_vehicule
                WHERE t.tenant_id = {$tid} AND (t.km_retour IS NULL OR t.km_retour = 0)
                ORDER BY t.date_reception ASC
            ")->fetchAll();

            $lateList = array_filter($openContracts, fn($c) => (int)$c['days_late'] > 0);
            $activeList = array_filter($openContracts, fn($c) => (int)$c['days_late'] <= 0);
            ?>

            <div class="page-header mb-3">
                <div>
                    <h4 class="mb-1" style="font-weight:800; letter-spacing:-0.02em;">
                        <i class="fa-solid fa-rotate-left text-primary mr-2"></i>Opérations &amp; Suivi des Retours
                    </h4>
                    <div class="text-muted" style="font-size:0.84rem;">
                        Clôture rapide des contrats : saisie du kilométrage retour, solde restant et mise à jour automatique du véhicule
                    </div>
                </div>
                <div class="d-flex" style="gap:8px;">
                    <a href="add_contrat.php" class="btn btn-primary btn-sm px-3"><i class="fa-solid fa-plus mr-1"></i> Nouveau contrat</a>
                    <a href="check_vehicule.php" class="btn btn-outline-secondary btn-sm px-3" style="background:var(--gp-surface); border-color:var(--gp-border); color:var(--gp-text);">
                        <i class="fa-solid fa-magnifying-glass mr-1"></i> Disponibilité
                    </a>
                </div>
            </div>

            <div class="gp-kpi-grid">
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Contrats ouverts</div>
                        <div class="gp-kpi-value"><?php echo count($openContracts); ?></div>
                        <div class="gp-kpi-sub">En attente de clôture km retour</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-indigo"><i class="fa-solid fa-car-on"></i></div>
                </div>
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">En cours (dans les délais)</div>
                        <div class="gp-kpi-value"><?php echo count($activeList); ?></div>
                        <div class="gp-kpi-sub">Date de retour non dépassée</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-emerald"><i class="fa-solid fa-clock"></i></div>
                </div>
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">À clôturer / En retard</div>
                        <div class="gp-kpi-value text-danger"><?php echo count($lateList); ?></div>
                        <div class="gp-kpi-sub">Date retour dépassée sans km retour</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-rose"><i class="fa-solid fa-triangle-exclamation"></i></div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="card-title">Contrats en attente de retour / clôture</div>
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="gpExportTableCSV('#opsTable', 'retours-vehicules.csv')">
                        <i class="fa-solid fa-file-csv mr-1"></i> Exporter CSV
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" id="opsTable">
                            <thead>
                                <tr>
                                    <th>Contrat</th>
                                    <th>Client</th>
                                    <th>Véhicule</th>
                                    <th>Dates</th>
                                    <th>KM Départ</th>
                                    <th>Total / Reste</th>
                                    <th>Statut</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($openContracts)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-circle-check text-success mb-2 d-block" style="font-size:1.8rem;"></i>
                                            Tous les contrats sont clôturés !
                                        </td>
                                    </tr>
                                <?php else: foreach ($openContracts as $ct):
                                    $total = ((int)$ct['duree'] * (float)$ct['prix_jour']) + (float)$ct['frais_assurance'];
                                    $reste = max(0, $total - (float)$ct['prix_avance']);
                                    $daysLate = (int)$ct['days_late'];
                                    $kmBase = max((int)$ct['km_depart'], (int)$ct['km_compteur']);
                                ?>
                                <tr>
                                    <td>
                                        <a href="details_contrats.php?num_contrat=<?php echo urlencode((string)$ct['num_contrat']); ?>" class="font-weight-bold">
                                            <?php echo e($ct['num_contrat']); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <strong><?php echo e(trim(($ct['client_nom'] ?? '') . ' ' . ($ct['client_prenom'] ?? ''))); ?></strong>
                                        <?php if (!empty($ct['client_tel'])): ?>
                                            <small class="text-muted d-block"><i class="fa-solid fa-phone mr-1"></i><?php echo e($ct['client_tel']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo e($ct['marque'] . ' ' . $ct['modele']); ?></strong>
                                        <small class="text-muted d-block"><?php echo e(strtoupper((string)$ct['matricule'])); ?></small>
                                    </td>
                                    <td>
                                        <small><?php echo e($ct['date_livraison']); ?> &rarr; <strong><?php echo e($ct['date_reception']); ?></strong></small>
                                        <small class="text-muted d-block"><?php echo (int)$ct['duree']; ?> jour(s)</small>
                                    </td>
                                    <td style="font-variant-numeric:tabular-nums;">
                                        <?php echo number_format((int)$ct['km_depart'], 0, ',', ' '); ?> km
                                    </td>
                                    <td style="font-variant-numeric:tabular-nums;">
                                        <strong><?php echo number_format($total, 0, ',', ' '); ?> <?php echo e($currency); ?></strong>
                                        <small class="d-block <?php echo $reste > 0 ? 'text-danger' : 'text-success'; ?>">
                                            Reste : <?php echo number_format($reste, 0, ',', ' '); ?> <?php echo e($currency); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php if ($daysLate > 0): ?>
                                            <span class="gp-pill gp-pill-danger">Retard <?php echo $daysLate; ?> j</span>
                                        <?php else: ?>
                                            <span class="gp-pill gp-pill-info">En cours</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-right">
                                        <button type="button" class="btn btn-sm btn-primary gp-return-btn"
                                            data-num="<?php echo e($ct['num_contrat']); ?>"
                                            data-car="<?php echo e($ct['marque'] . ' ' . strtoupper((string)$ct['matricule'])); ?>"
                                            data-km="<?php echo $kmBase; ?>"
                                            data-reste="<?php echo round($reste, 2); ?>"
                                            data-date="<?php echo date('Y-m-d'); ?>">
                                            <i class="fa-solid fa-check mr-1"></i> Clôturer retour
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <?php include(__DIR__ . '/function/footer.php'); ?>
    </div>

    <!-- Return Check-in Modal -->
    <div class="modal fade" id="returnModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="returnForm">
                    <?php echo gp_csrf_field(); ?>
                    <input type="hidden" name="num_contrat" id="retNumContrat">
                    <div class="modal-header">
                        <h5 class="modal-title" style="font-weight:700;"><i class="fa-solid fa-rotate-left text-primary mr-2"></i>Clôture &amp; Retour Véhicule</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-light border mb-3" style="font-size:0.84rem;">
                            Contrat <strong id="retLabelContrat"></strong> — <span id="retLabelCar"></span>
                        </div>
                        <div id="retFeedback" class="alert d-none"></div>
                        <div class="form-group">
                            <label for="retKm">Kilométrage au retour (km) *</label>
                            <input type="number" class="form-control" name="km_retour" id="retKm" required min="0">
                            <small class="text-muted">Met automatiquement à jour le compteur du véhicule.</small>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="retDate">Date de retour effective</label>
                                <input type="date" class="form-control" name="date_reception" id="retDate" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="retRegl">Règlement solde (<?php echo e($currency); ?>)</label>
                                <input type="number" step="0.01" class="form-control" name="reglement" id="retRegl" value="0" min="0">
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label for="retNote">Remarque état véhicule (optionnel)</label>
                            <textarea class="form-control" name="note_compl" id="retNote" rows="2" placeholder="RAS, carburant plein, rayure…"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary" id="retSubmitBtn">
                            <i class="fa-solid fa-check mr-1"></i> Valider le retour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/moment.js"></script>
    <script src="js/main.js"></script>
    <script>
    $(function () {
        $('.gp-return-btn').on('click', function () {
            var b = $(this);
            $('#retNumContrat').val(b.data('num'));
            $('#retLabelContrat').text(b.data('num'));
            $('#retLabelCar').text(b.data('car'));
            $('#retKm').val(b.data('km'));
            $('#retRegl').val(b.data('reste'));
            $('#retDate').val(b.data('date'));
            $('#retNote').val('');
            $('#retFeedback').addClass('d-none');
            $('#returnModal').modal('show');
        });

        $('#returnForm').on('submit', function (e) {
            e.preventDefault();
            var btn = $('#retSubmitBtn').prop('disabled', true);
            $.post('api/return_vehicle.php', $(this).serialize())
                .done(function (res) {
                    if (res && res.ok) {
                        $('#retFeedback').removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                        setTimeout(function () { window.location.reload(); }, 700);
                    } else {
                        $('#retFeedback').removeClass('d-none alert-success').addClass('alert-danger').text((res && res.message) || 'Erreur.');
                        btn.prop('disabled', false);
                    }
                })
                .fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Erreur réseau.';
                    $('#retFeedback').removeClass('d-none alert-success').addClass('alert-danger').text(msg);
                    btn.prop('disabled', false);
                });
        });
    });
    </script>
</body>
</html>
