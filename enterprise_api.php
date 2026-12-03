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
            $keys = $conn->query("SELECT * FROM saas_api_keys WHERE tenant_id = {$tid} ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
            $csrf = gp_csrf_token();
            ?>
            <div class="page-header mb-3">
                <div>
                    <h4 class="mb-1" style="font-weight:800;"><i class="fa-solid fa-code mr-2" style="color:var(--gp-primary);"></i>Exports Avancés &amp; API REST</h4>
                    <div class="text-muted" style="font-size:0.84rem;">Exportez vos données en Excel/JSON et connectez vos outils externes (BI, Comptabilité, Mobile) via clé API</div>
                </div>
                <span class="gp-pill gp-pill-primary"><i class="fa-solid fa-crown"></i> Plan Enterprise Illimité</span>
            </div>

            <!-- Direct Advanced Exports -->
            <div class="card mb-4">
                <div class="card-header"><div class="card-title">Exports complets instantanés (CSV Excel &amp; JSON)</div></div>
                <div class="card-body">
                    <div class="row">
                        <?php
                        $resList = [
                            ['key' => 'vehicles',  'label' => 'Parc Véhicules', 'icon' => 'fa-car-side'],
                            ['key' => 'clients',   'label' => 'Clients',        'icon' => 'fa-users'],
                            ['key' => 'contracts', 'label' => 'Contrats',       'icon' => 'fa-file-signature'],
                            ['key' => 'invoices',  'label' => 'Factures',       'icon' => 'fa-receipt'],
                        ];
                        foreach ($resList as $rl): ?>
                        <div class="col-md-3 mb-2">
                            <div class="p-3" style="background:var(--gp-surface-2); border:1px solid var(--gp-border); border-radius:16px;">
                                <div class="mb-2 font-weight-bold"><i class="fa-solid <?php echo $rl['icon']; ?> mr-2" style="color:var(--gp-primary);"></i><?php echo $rl['label']; ?></div>
                                <div class="d-flex" style="gap:6px;">
                                    <a href="api/v1/export.php?resource=<?php echo $rl['key']; ?>&format=csv" class="btn btn-sm btn-success flex-fill">CSV</a>
                                    <a href="api/v1/export.php?resource=<?php echo $rl['key']; ?>&format=json" target="_blank" class="btn btn-sm btn-outline-primary flex-fill">JSON</a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- API Keys -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px;">
                    <div class="card-title">Clés API REST (Header <code>X-API-Key</code>)</div>
                    <form id="apiKeyForm" class="d-inline-flex" style="gap:6px;">
                        <?php echo gp_csrf_field(); ?>
                        <input type="hidden" name="action" value="create_api_key">
                        <input type="text" name="label" class="form-control form-control-sm" placeholder="Nom clé (ex: PowerBI)" required>
                        <button type="submit" class="btn btn-sm btn-primary px-3"><i class="fa-solid fa-key mr-1"></i>Générer</button>
                    </form>
                </div>
                <div class="card-body">
                    <div id="apiFeedback" class="alert d-none"></div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead><tr><th>Libellé</th><th>Clé API</th><th>Dernière utilisation</th><th class="text-right">Action</th></tr></thead>
                            <tbody>
                                <?php if (empty($keys)): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Aucune clé API générée.</td></tr>
                                <?php else: foreach ($keys as $k): ?>
                                    <tr>
                                        <td><strong><?php echo e($k['label']); ?></strong></td>
                                        <td><code><?php echo e($k['api_key']); ?></code></td>
                                        <td><small class="text-muted"><?php echo e($k['last_used_at'] ?: 'Jamais'); ?></small></td>
                                        <td class="text-right">
                                            <button type="button" class="btn btn-sm btn-danger js-revoke-key" data-id="<?php echo (int)$k['id']; ?>">Révoquer</button>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 p-3" style="background:var(--gp-surface-2); border-radius:12px; font-size:0.8rem;">
                        <?php
                        $__apiScheme = gp_is_https() ? 'https' : 'http';
                        $__apiHost   = $_SERVER['HTTP_HOST'] ?? 'votre-domaine.com';
                        $__apiBase   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
                        $__apiSample = $__apiScheme . '://' . $__apiHost . $__apiBase . '/api/v1/export.php?resource=vehicles&format=json';
                        ?>
                        <strong>Exemple d'appel REST :</strong><br>
                        <code>GET <?php echo e($__apiSample); ?></code> avec le header <code>X-API-Key: &lt;votre_clé&gt;</code>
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
    var csrf = <?php echo json_encode($csrf); ?>;
    $('#apiKeyForm').on('submit', function(e){
        e.preventDefault();
        $.post('api/enterprise.php', $(this).serialize())
            .done(function(res){
                $('#apiFeedback').removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                setTimeout(function(){ window.location.reload(); }, 600);
            })
            .fail(function(xhr){
                $('#apiFeedback').removeClass('d-none alert-success').addClass('alert-danger').text((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.');
            });
    });
    $('.js-revoke-key').on('click', function(){
        if(!confirm('Révoquer cette clé API ?')) return;
        $.post('api/enterprise.php', { _csrf: csrf, action: 'revoke_api_key', id: $(this).data('id') })
            .done(function(){ window.location.reload(); });
    });
    </script>
</body>
</html>
