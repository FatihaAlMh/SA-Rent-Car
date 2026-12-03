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
            $tid = gp_tenant_id();
            $tickets = $conn->query("SELECT * FROM saas_tickets WHERE tenant_id = {$tid} ORDER BY id DESC LIMIT 30")->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="page-header mb-3">
                <div>
                    <h4 class="mb-1" style="font-weight:800;"><i class="fa-solid fa-headset mr-2" style="color:var(--gp-primary);"></i>Support Prioritaire Enterprise</h4>
                    <div class="text-muted" style="font-size:0.84rem;">Ligne dédiée SLA &lt; 2h directement vers l'équipe plateforme GeoParc SaaS</div>
                </div>
                <span class="gp-pill gp-pill-primary"><i class="fa-solid fa-crown"></i> Inclus Plan Enterprise Illimité</span>
            </div>

            <div class="row gutters">
                <div class="col-lg-5 mb-3">
                    <div class="card">
                        <div class="card-header"><div class="card-title">Ouvrir un ticket prioritaire</div></div>
                        <div class="card-body">
                            <div id="tktFeedback" class="alert d-none"></div>
                            <form id="ticketForm">
                                <?php echo gp_csrf_field(); ?>
                                <input type="hidden" name="action" value="create_ticket">
                                <div class="form-group">
                                    <label>Sujet *</label>
                                    <input type="text" name="subject" class="form-control" required placeholder="Ex: Assistance facturation ou import flotte">
                                </div>
                                <div class="form-group">
                                    <label>Priorité</label>
                                    <select name="priority" class="custom-select">
                                        <option value="urgent">Urgente (Intervention immédiate)</option>
                                        <option value="high" selected>Haute (Prioritaire)</option>
                                        <option value="normal">Normale</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Message *</label>
                                    <textarea name="message" rows="4" class="form-control" required placeholder="Décrivez votre besoin…"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-paper-plane mr-1"></i> Envoyer au support dédié</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header"><div class="card-title">Vos tickets (<?php echo count($tickets); ?>)</div></div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead><tr><th>Sujet</th><th>Priorité</th><th>Statut</th><th>Date</th></tr></thead>
                                    <tbody>
                                        <?php if (empty($tickets)): ?>
                                            <tr><td colspan="4" class="text-center text-muted py-4">Aucun ticket ouvert.</td></tr>
                                        <?php else: foreach ($tickets as $tk): ?>
                                            <tr>
                                                <td><strong><?php echo e($tk['subject']); ?></strong><small class="text-muted d-block"><?php echo e($tk['message']); ?></small></td>
                                                <td><span class="gp-pill <?php echo $tk['priority']==='urgent'?'gp-pill-danger':'gp-pill-warning'; ?>"><?php echo e(ucfirst($tk['priority'])); ?></span></td>
                                                <td><span class="gp-pill <?php echo $tk['status']==='resolved'?'gp-pill-success':'gp-pill-info'; ?>"><?php echo e($tk['status']); ?></span></td>
                                                <td><small class="text-muted"><?php echo e($tk['created_at']); ?></small></td>
                                            </tr>
                                        <?php endforeach; endif; ?>
                                    </tbody>
                                </table>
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
    $('#ticketForm').on('submit', function(e){
        e.preventDefault();
        var fb = $('#tktFeedback').addClass('d-none');
        $.post('api/enterprise.php', $(this).serialize())
            .done(function(res){
                fb.removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                setTimeout(function(){ window.location.reload(); }, 700);
            })
            .fail(function(xhr){
                fb.removeClass('d-none alert-success').addClass('alert-danger').text((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.');
            });
    });
    </script>
</body>
</html>
