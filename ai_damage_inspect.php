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
    <title>Inspection IA Dégâts — SA Rent Car</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="fonts/style.css">
    <link rel="stylesheet" href="css/main.css">
    <style>
        .ai-upload-zone {
            border: 1.5px dashed var(--gp-border-strong);
            background: var(--gp-surface-2);
            border-radius: 14px;
            padding: 16px;
            transition: border-color 0.15s ease;
        }
        .ai-upload-zone:hover { border-color: var(--gp-primary); }
        .ai-canvas-box {
            background: var(--gp-surface-2);
            border: 1px solid var(--gp-border);
            border-radius: 14px;
            overflow: hidden;
        }
        .ai-canvas-head {
            padding: 10px 14px;
            font-weight: 700;
            font-size: 0.82rem;
            border-bottom: 1px solid var(--gp-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .ai-canvas-el {
            width: 100%;
            height: auto;
            display: block;
            max-height: 460px;
            object-fit: contain;
        }
        .ai-legend-dot {
            display: inline-block;
            width: 11px;
            height: 11px;
            border-radius: 3px;
            margin-right: 6px;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <?php include(__DIR__ . '/function/header.php'); ?>

    <div class="container-fluid">
        <?php include(__DIR__ . '/function/menu.php'); ?>

        <div class="main-container">
            <?php
            require_once __DIR__ . '/function/ai_damage_helper.php';
            gp_ensure_ai_damage_table($conn);

            $tid = gp_tenant_id();
            $csrf = gp_csrf_token();

            // Load tenant vehicles & recent contracts for 1-click selection
            $vehicleRows = [];
            $contractRows = [];
            $historyRows = [];
            try {
                $vehicles = $conn->prepare("SELECT id, marque, modele, matricule FROM vehicule WHERE tenant_id = ? ORDER BY marque ASC, modele ASC");
                $vehicles->execute([$tid]);
                $vehicleRows = $vehicles->fetchAll(PDO::FETCH_ASSOC);

                $contracts = $conn->prepare("
                    SELECT c.num_contrat, c.id_vehicule, v.marque, v.modele, v.matricule
                    FROM contrat c
                    LEFT JOIN vehicule v ON v.id = c.id_vehicule
                    WHERE c.tenant_id = ?
                    ORDER BY c.id DESC
                    LIMIT 40
                ");
                $contracts->execute([$tid]);
                $contractRows = $contracts->fetchAll(PDO::FETCH_ASSOC);

                $historyStmt = $conn->prepare("
                    SELECT id, rental_order_id, vehicle_model, area, engine, new_count, uncertain_count, existing_count, admin_decision, created_at
                    FROM ai_damage_inspections
                    WHERE tenant_id = ?
                    ORDER BY id DESC
                    LIMIT 15
                ");
                $historyStmt->execute([$tid]);
                $historyRows = $historyStmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Throwable $e) {
                gp_log('error', 'ai_damage_page_load_error', ['error' => $e->getMessage()]);
            }

            $areas = [
                'front_bumper'    => 'Pare-chocs avant',
                'rear_bumper'     => 'Pare-chocs arrière',
                'left_side'       => 'Côté gauche',
                'right_side'      => 'Côté droit',
                'hood_windshield' => 'Capot & Pare-brise',
                'roof_trunk'      => 'Toit & Coffre',
            ];
            $geminiActive  = trim((string)gp_env('GEMINI_API_KEY', '')) !== '';
            $fastApiActive = trim((string)gp_env('AI_INSPECT_API_URL', '')) !== '';
            $engineBadgeClass = ($geminiActive || $fastApiActive) ? 'badge-success' : 'badge-warning';
            $engineBadgeLabel = $geminiActive
                ? 'IA Vision Active (Gemini Vision)'
                : ($fastApiActive ? 'IA Vision Active (FastAPI Mask R-CNN)' : 'Mode Local Basique (Ajoutez GEMINI_API_KEY dans .env pour IA Vision)');
            ?>

            <div class="page-header d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item">Services IA</li>
                        <li class="breadcrumb-item active">Inspection IA Dégâts (Avant / Après)</li>
                    </ol>
                </div>
                <span class="badge <?php echo $engineBadgeClass; ?> px-3 py-2" style="border-radius:999px; font-size:0.75rem;">
                    <i class="fa-solid fa-microchip mr-1"></i>
                    <?php echo e($engineBadgeLabel); ?>
                </span>
            </div>

            <div class="content-wrapper">
                <!-- Advisory Banner -->
                <div class="alert alert-warning d-flex align-items-center mb-3" style="border-radius:14px; font-size:0.84rem;">
                    <i class="fa-solid fa-shield-halved mr-2" style="font-size:1.1rem;"></i>
                    <div>
                        <strong>Aide à la décision uniquement :</strong> photographiez la <strong>même zone du véhicule</strong> avant et après la location. L'IA détecte les dégâts suspectés par comparaison IoU sans aucune facturation automatique — la validation finale appartient à l'administrateur.
                    </div>
                </div>

                <!-- Upload & Comparison Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <div class="card-title"><i class="fa-solid fa-camera-retro mr-2" style="color:var(--gp-primary);"></i>Nouvelle Inspection Avant / Après</div>
                    </div>
                    <div class="card-body">
                        <form id="aiDamageForm" enctype="multipart/form-data">
                            <input type="hidden" name="_csrf" value="<?php echo e($csrf); ?>">
                            <input type="hidden" name="action" value="analyze">
                            <input type="hidden" name="vehicule_id" id="aiVehId" value="">

                            <div class="row">
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <label class="font-weight-bold" style="font-size:0.78rem;">Contrat associé (optionnel)</label>
                                    <select class="form-control" id="aiContractSelect">
                                        <option value="">-- Sélectionner un contrat --</option>
                                        <?php foreach ($contractRows as $c): ?>
                                            <?php $vLabel = trim(($c['marque'] ?? '') . ' ' . ($c['modele'] ?? '')); ?>
                                            <option value="<?php echo e($c['num_contrat']); ?>"
                                                    data-vid="<?php echo (int)($c['id_vehicule'] ?? 0); ?>"
                                                    data-model="<?php echo e($vLabel); ?>">
                                                <?php echo e($c['num_contrat'] . ($vLabel ? " — $vLabel" : '')); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <label class="font-weight-bold" style="font-size:0.78rem;">N° Contrat / Commande</label>
                                    <input type="text" class="form-control" name="rental_order_id" id="aiOrderId" placeholder="Ex: CTR-2026-001">
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <label class="font-weight-bold" style="font-size:0.78rem;">Modèle du véhicule *</label>
                                    <input type="text" class="form-control" name="vehicle_model" id="aiVehicleModel" list="aiVehicleModelsList" placeholder="Ex: Dacia Duster 2024" required>
                                    <datalist id="aiVehicleModelsList">
                                        <?php foreach ($vehicleRows as $v): ?>
                                            <option value="<?php echo e(trim(($v['marque'] ?? '') . ' ' . ($v['modele'] ?? ''))); ?>">
                                        <?php endforeach; ?>
                                    </datalist>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <label class="font-weight-bold" style="font-size:0.78rem;">Zone photographiée (identique) *</label>
                                    <select class="form-control" name="area" id="aiArea">
                                        <?php foreach ($areas as $k => $lbl): ?>
                                            <option value="<?php echo e($k); ?>"><?php echo e($lbl); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="ai-upload-zone">
                                        <label class="font-weight-bold d-block mb-2"><i class="fa-solid fa-image mr-1 text-primary"></i> 1. Photo AVANT location *</label>
                                        <input type="file" name="before_image" id="aiBeforeFile" accept="image/jpeg,image/png,image/webp" class="form-control-file" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="ai-upload-zone">
                                        <label class="font-weight-bold d-block mb-2"><i class="fa-solid fa-image mr-1 text-danger"></i> 2. Photo APRÈS location *</label>
                                        <input type="file" name="after_image" id="aiAfterFile" accept="image/jpeg,image/png,image/webp" class="form-control-file" required>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="confidence_threshold" value="0.50">
                            <div class="d-flex flex-wrap align-items-center justify-content-between pt-2" style="gap:12px;">
                                <small class="text-muted">
                                    <i class="fa-solid fa-robot mr-1 text-primary"></i>
                                    L'IA analyse automatiquement les deux photos et explique toutes les différences constatées.
                                </small>
                                <button type="submit" id="aiSubmitBtn" class="btn btn-primary px-4">
                                    <i class="fa-solid fa-wand-magic-sparkles mr-2"></i>Analyser &amp; Comparer (IA)
                                </button>
                            </div>
                        </form>
                        <div id="aiFeedback" class="alert d-none mt-3 mb-0"></div>
                    </div>
                </div>

                <!-- Side-by-Side Canvas Comparison -->
                <div class="card mb-4">
                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between" style="gap:10px;">
                        <div class="card-title"><i class="fa-solid fa-object-group mr-2" style="color:var(--gp-primary);"></i>Comparaison Visuelle IA</div>
                        <div style="font-size:0.78rem; font-weight:600;">
                            <span class="mr-3"><i class="ai-legend-dot" style="background:#dc2626;"></i>Nouveau dégât (IoU &lt; 0.30)</span>
                            <span class="mr-3"><i class="ai-legend-dot" style="background:#eab308;"></i>Incertain (0.30 - 0.50)</span>
                            <span><i class="ai-legend-dot" style="background:#64748b;"></i>Préexistant (IoU &gt; 0.50)</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="ai-canvas-box">
                                    <div class="ai-canvas-head"><span>Avant Location (Référence)</span><span id="aiBeforeBadge" class="text-muted">—</span></div>
                                    <canvas id="aiBeforeCanvas" class="ai-canvas-el"></canvas>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="ai-canvas-box">
                                    <div class="ai-canvas-head"><span>Après Location (Zones Détectées)</span><span id="aiAfterBadge" class="text-muted">—</span></div>
                                    <canvas id="aiAfterCanvas" class="ai-canvas-el"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- AI Diagnostic Summary Card (Explains what happened) -->
                        <div id="aiSummaryCard" class="d-none p-3 mb-3" style="border-radius:14px; border:1px solid var(--gp-border); background:var(--gp-surface-2);">
                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-1" style="gap:8px;">
                                <strong style="font-size:0.92rem;"><i class="fa-solid fa-robot mr-2 text-primary"></i>Rapport d'Analyse IA — Ce qui a changé</strong>
                                <span id="aiVerdictBadge" class="badge badge-info px-2 py-1" style="border-radius:999px;">—</span>
                            </div>
                            <p id="aiSummaryText" class="mb-0" style="font-size:0.88rem; line-height:1.55;"></p>
                        </div>

                        <!-- Detection Results Table -->
                        <div id="aiResultsWrap" class="d-none mt-3">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm mb-3">
                                    <thead>
                                        <tr>
                                            <th>Type de dégât</th>
                                            <th>Description &amp; Gravité (IA)</th>
                                            <th>Confiance</th>
                                            <th>Résultat IA</th>
                                        </tr>
                                    </thead>
                                    <tbody id="aiResultsBody"></tbody>
                                </table>
                            </div>

                            <!-- Human-in-the-Loop Admin Decision -->
                            <div class="p-3" style="background:var(--gp-surface-2); border:1px solid var(--gp-border); border-radius:14px;">
                                <h6 class="font-weight-bold mb-2"><i class="fa-solid fa-user-check mr-1 text-primary"></i>Décision finale de l'administrateur (Revue humaine obligatoire)</h6>
                                <form id="aiDecisionForm" class="row align-items-end">
                                    <input type="hidden" name="_csrf" value="<?php echo e($csrf); ?>">
                                    <input type="hidden" name="action" value="decision">
                                    <input type="hidden" name="inspection_id" id="aiDecisionInspId" value="">
                                    <div class="col-md-3 mb-2">
                                        <label style="font-size:0.78rem; font-weight:700;">Verdict</label>
                                        <select name="admin_decision" id="aiDecisionSelect" class="form-control">
                                            <option value="pending">En attente de revue</option>
                                            <option value="confirmed">Dégât confirmé</option>
                                            <option value="dismissed">Fausse alerte / Ignoré</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label style="font-size:0.78rem; font-weight:700;">Notes administrateur</label>
                                        <input type="text" name="admin_notes" id="aiDecisionNotes" class="form-control" placeholder="Ex: Rayure légère pare-chocs constatée avec le client...">
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <button type="submit" class="btn btn-success btn-block"><i class="fa-solid fa-check mr-1"></i>Enregistrer décision</button>
                                    </div>
                                </form>
                                <div id="aiDecisionMsg" class="small mt-2 d-none"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inspection History -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title"><i class="fa-solid fa-clock-rotate-left mr-2" style="color:var(--gp-primary);"></i>Historique des Inspections IA</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Contrat</th>
                                        <th>Véhicule</th>
                                        <th>Zone</th>
                                        <th>Nouveaux</th>
                                        <th>Incertains</th>
                                        <th>Décision Admin</th>
                                        <th class="text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="aiHistoryBody">
                                    <?php if (empty($historyRows)): ?>
                                        <tr><td colspan="9" class="text-center text-muted py-4">Aucune inspection IA enregistrée pour le moment.</td></tr>
                                    <?php else: foreach ($historyRows as $h): ?>
                                        <tr>
                                            <td>#<?php echo (int)$h['id']; ?></td>
                                            <td><?php echo e(date('d/m/Y H:i', strtotime($h['created_at']))); ?></td>
                                            <td><strong><?php echo e($h['rental_order_id'] ?: '—'); ?></strong></td>
                                            <td><?php echo e($h['vehicle_model']); ?></td>
                                            <td><?php echo e($areas[$h['area']] ?? $h['area']); ?></td>
                                            <td><span class="badge badge-danger"><?php echo (int)$h['new_count']; ?></span></td>
                                            <td><span class="badge badge-warning"><?php echo (int)$h['uncertain_count']; ?></span></td>
                                            <td>
                                                <?php
                                                $decBadge = $h['admin_decision'] === 'confirmed' ? 'badge-danger' : ($h['admin_decision'] === 'dismissed' ? 'badge-secondary' : 'badge-info');
                                                $decLabel = $h['admin_decision'] === 'confirmed' ? 'Confirmé' : ($h['admin_decision'] === 'dismissed' ? 'Ignoré' : 'En attente');
                                                ?>
                                                <span class="badge <?php echo $decBadge; ?>"><?php echo $decLabel; ?></span>
                                            </td>
                                            <td class="text-right">
                                                <button type="button" class="btn btn-sm btn-outline-primary js-load-insp" data-id="<?php echo (int)$h['id']; ?>">
                                                    <i class="fa-solid fa-eye mr-1"></i>Voir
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
        </div>
        <?php include(__DIR__ . '/function/footer.php'); ?>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script>
    (function(){
        var COLORS = { new_damage: '#dc2626', uncertain: '#eab308', existing: '#64748b' };

        $('#aiConfRange').on('input', function(){
            $('#aiConfVal').text(parseFloat(this.value).toFixed(2));
        });

        $('#aiContractSelect').on('change', function(){
            var opt = $(this).find('option:selected');
            $('#aiOrderId').val($(this).val());
            $('#aiVehId').val(opt.data('vid') || '');
            if (opt.data('model')) $('#aiVehicleModel').val(opt.data('model'));
        });

        function drawOnCanvas(canvasId, imgSrc, boxes) {
            var canvas = document.getElementById(canvasId);
            if (!canvas || !imgSrc) return;
            var ctx = canvas.getContext('2d');
            var img = new Image();
            img.onload = function(){
                canvas.width = img.naturalWidth;
                canvas.height = img.naturalHeight;
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0);

                var lw = Math.max(2, Math.round(canvas.width / 300));
                var fs = Math.max(13, Math.round(canvas.width / 52));
                ctx.font = '700 ' + fs + 'px Plus Jakarta Sans, sans-serif';

                (boxes || []).forEach(function(item){
                    if (!item.box || item.box.length < 4) return;
                    var x1 = item.box[0], y1 = item.box[1], x2 = item.box[2], y2 = item.box[3];
                    var col = COLORS[item.status] || COLORS.existing;
                    ctx.strokeStyle = col;
                    ctx.lineWidth = lw;
                    ctx.strokeRect(x1, y1, x2 - x1, y2 - y1);

                    var conf = item.after_score != null ? item.after_score : (item.score || 0);
                    var tag = (item.label || 'degat') + ' ' + Math.round(conf * 100) + '%';
                    var tw = ctx.measureText(tag).width + 10;
                    var th = fs + 8;
                    var ty = Math.max(th, y1);
                    ctx.fillStyle = col;
                    ctx.fillRect(x1, ty - th, tw, th);
                    ctx.fillStyle = item.status === 'uncertain' ? '#0f172a' : '#ffffff';
                    ctx.fillText(tag, x1 + 5, ty - 5);
                });
            };
            img.src = imgSrc;
        }

        $('#aiBeforeFile').on('change', function(){
            if (this.files && this.files[0]) drawOnCanvas('aiBeforeCanvas', URL.createObjectURL(this.files[0]), []);
        });
        $('#aiAfterFile').on('change', function(){
            if (this.files && this.files[0]) drawOnCanvas('aiAfterCanvas', URL.createObjectURL(this.files[0]), []);
        });

        function renderInspection(res) {
            var beforeBoxes = (res.before_detections || []).map(function(d){ return Object.assign({}, d, { status: 'existing' }); });
            var afterBoxes = [].concat(res.new_damages || [], res.uncertain || [], res.existing || []);

            drawOnCanvas('aiBeforeCanvas', res.before_image, beforeBoxes);
            drawOnCanvas('aiAfterCanvas', res.after_image, afterBoxes);

            $('#aiBeforeBadge').text(beforeBoxes.length + ' zone(s)');
            $('#aiAfterBadge').text((res.new_damages || []).length + ' nouveau(x) · ' + (res.uncertain || []).length + ' incertain(s)');

            // Show AI Diagnostic Summary
            var verdict = res.verdict || ((res.new_damages || []).length > 0 ? 'new_damage_detected' : 'no_new_damage');
            var vCls = verdict === 'new_damage_detected' ? 'badge-danger' : (verdict === 'needs_review' ? 'badge-warning' : 'badge-success');
            var vTxt = verdict === 'new_damage_detected' ? 'Nouveau(x) dégât(s) détecté(s)' : (verdict === 'needs_review' ? 'Vérification recommandée' : 'Aucun nouveau dégât');
            $('#aiVerdictBadge').removeClass('badge-danger badge-warning badge-success badge-info').addClass(vCls).text(vTxt);
            $('#aiSummaryText').text(res.summary || 'Analyse terminée. Consultez les zones encadrées ci-dessous.');
            $('#aiSummaryCard').removeClass('d-none');

            var $body = $('#aiResultsBody').empty();
            if (!afterBoxes.length) {
                $body.append('<tr><td colspan="4" class="text-center text-muted py-3">Aucun dégât détecté entre avant et après location.</td></tr>');
            } else {
                afterBoxes.forEach(function(r){
                    var badgeCls = r.status === 'new_damage' ? 'badge-danger' : (r.status === 'uncertain' ? 'badge-warning' : 'badge-secondary');
                    var badgeTxt = r.status === 'new_damage' ? 'Nouveau dégât suspecté' : (r.status === 'uncertain' ? 'Incertain (Revue manuelle)' : 'Préexistant');
                    var desc = r.description ? $('<div>').text(r.description).html() : 'Zone détectée par comparaison structurelle';
                    var sev = r.severity ? ' <span class="badge badge-light border">' + $('<div>').text(r.severity).html() + '</span>' : '';
                    $body.append(
                        '<tr>' +
                        '<td><strong>' + $('<div>').text(r.label).html() + '</strong>' + sev + '</td>' +
                        '<td>' + desc + '</td>' +
                        '<td>' + (Number(r.after_score || 0) * 100).toFixed(0) + '%</td>' +
                        '<td><span class="badge ' + badgeCls + '">' + badgeTxt + '</span></td>' +
                        '</tr>'
                    );
                });
            }

            $('#aiDecisionInspId').val(res.inspection_id || '');
            $('#aiDecisionSelect').val(res.admin_decision || 'pending');
            $('#aiDecisionNotes').val(res.admin_notes || '');
            $('#aiResultsWrap').removeClass('d-none');
        }

        $('#aiDamageForm').on('submit', function(e){
            e.preventDefault();
            var $btn = $('#aiSubmitBtn');
            var $fb = $('#aiFeedback').addClass('d-none').removeClass('alert-danger alert-success');
            $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin mr-2"></i>Analyse IA en cours...');

            $.ajax({
                url: 'api/ai_damage.php',
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                dataType: 'json'
            }).done(function(res){
                if (res && res.ok) {
                    renderInspection(res);
                    $fb.removeClass('d-none').addClass('alert-success')
                       .text('Analyse terminée (' + res.engine + '). Vérifiez les zones encadrées ci-dessous et enregistrez votre décision.');
                } else {
                    $fb.removeClass('d-none').addClass('alert-danger').text((res && res.message) || 'Erreur lors de l\'analyse.');
                }
            }).fail(function(xhr){
                var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Erreur serveur lors de l\'analyse.';
                $fb.removeClass('d-none').addClass('alert-danger').text(msg);
            }).always(function(){
                $btn.prop('disabled', false).html('<i class="fa-solid fa-wand-magic-sparkles mr-2"></i>Analyser &amp; Comparer (IA)');
            });
        });

        $('#aiDecisionForm').on('submit', function(e){
            e.preventDefault();
            var $m = $('#aiDecisionMsg').addClass('d-none');
            $.post('api/ai_damage.php', $(this).serialize(), function(res){
                $m.removeClass('d-none text-danger').addClass('text-success font-weight-bold').text(res.message || 'Enregistré.');
            }, 'json').fail(function(xhr){
                $m.removeClass('d-none text-success').addClass('text-danger font-weight-bold').text((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.');
            });
        });

        $(document).on('click', '.js-load-insp', function(){
            var id = $(this).data('id');
            $.getJSON('api/ai_damage.php', { action: 'detail', id: id }, function(res){
                if (res && res.ok) {
                    renderInspection(res);
                    $('html, body').animate({ scrollTop: $('#aiBeforeCanvas').offset().top - 110 }, 300);
                }
            });
        });
    })();
    </script>
</body>
</html>
