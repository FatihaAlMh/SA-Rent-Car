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
    <style>
        .iam-perm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(185px, 1fr));
            gap: 10px;
        }
        .iam-perm-tile {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 14px;
            background: var(--gp-surface-2);
            border: 1px solid var(--gp-border);
            cursor: pointer;
            transition: border-color 0.15s ease, background 0.15s ease;
            margin: 0;
        }
        .iam-perm-tile:hover {
            border-color: var(--gp-primary);
        }
        .iam-perm-tile input[type="checkbox"] {
            margin-top: 3px;
            accent-color: var(--gp-primary-strong);
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }
        .iam-role-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 16px;
        }
        .iam-role-card {
            background: var(--gp-surface);
            background-image: var(--gp-card-glow);
            border: 1px solid var(--gp-border);
            border-radius: 22px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
        }
        .iam-mod-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .iam-mod-chip {
            font-size: 0.71rem;
            padding: 3px 9px;
            border-radius: 999px;
            background: var(--gp-surface-2);
            border: 1px solid var(--gp-border);
            color: var(--gp-text-muted);
            font-weight: 600;
        }
        .iam-mod-chip.on {
            background: var(--gp-primary-soft);
            border-color: var(--gp-pill-active-border);
            color: var(--gp-primary);
        }
    </style>
</head>
<body>
    <?php include(__DIR__ . '/function/header.php'); ?>

    <div class="container-fluid">
        <?php include(__DIR__ . '/function/menu.php'); ?>

        <div class="main-container">
            <?php
            gp_ensure_role_templates_table($conn);
            $tid       = gp_tenant_id();
            $modules   = gp_permission_modules();
            $roles     = gp_role_presets($conn);
            $agencies  = $conn->query("SELECT id, ville FROM agence WHERE tenant_id = {$tid} ORDER BY ville ASC")->fetchAll(PDO::FETCH_ASSOC);
            $myId      = (int)$_SESSION['id_Gbutkm'];
            $canCustomRoles = gp_plan_allows($conn, $tid, 'custom_roles');

            $users = $conn->query("
                SELECT a.id, a.nom, a.prenom, a.sexe, a.tel, a.email, a.role, a.id_agence,
                       an.ville AS agence_ville,
                       r.vehicule, r.categorie, r.reservation, r.client, r.agence, r.agent,
                       r.entretien, r.devis, r.contrat, r.facture, r.parametre, r.statistique
                FROM agent a
                LEFT JOIN agence an ON an.id = a.id_agence
                LEFT JOIN role r ON r.code_agent = a.id
                WHERE a.tenant_id = {$tid}
                ORDER BY a.id ASC
            ")->fetchAll(PDO::FETCH_ASSOC);

            // Count users per role
            $roleUserCounts = [];
            foreach ($users as $u) {
                $rn = $u['role'] ?: '';
                $roleUserCounts[$rn] = ($roleUserCounts[$rn] ?? 0) + 1;
            }
            ?>

            <!-- Header -->
            <div class="page-header mb-3">
                <div>
                    <h4 class="mb-1" style="font-weight:800; letter-spacing:-0.02em;">
                        <i class="fa-solid fa-user-shield mr-2" style="color:var(--gp-primary);"></i>Administration Comptes, Rôles &amp; Permissions
                    </h4>
                    <div class="text-muted" style="font-size:0.84rem;">
                        Espace Super Admin : créez des comptes, concevez des rôles sur mesure et personnalisez les permissions par module
                    </div>
                </div>
                <div class="d-flex flex-wrap" style="gap:8px;">
                    <button type="button" class="btn btn-primary btn-sm px-3" id="btnOpenCreateUser">
                        <i class="fa-solid fa-user-plus mr-1"></i> Nouveau compte
                    </button>
                    <?php if ($canCustomRoles): ?>
                    <button type="button" class="btn btn-outline-primary btn-sm px-3" id="btnOpenCreateRole">
                        <i class="fa-solid fa-shield-plus mr-1"></i> Nouveau rôle
                    </button>
                    <?php else: ?>
                    <span class="gp-pill gp-pill-warning align-self-center" title="Passez au plan Business Pro pour créer des rôles personnalisés">
                        <i class="fa-solid fa-lock"></i> Rôles personnalisés (Plan Pro)
                    </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- KPIs -->
            <div class="gp-kpi-grid">
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Comptes actifs</div>
                        <div class="gp-kpi-value"><?php echo count($users); ?></div>
                        <div class="gp-kpi-sub">Utilisateurs enregistrés</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-indigo"><i class="fa-solid fa-users"></i></div>
                </div>
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Rôles configurés</div>
                        <div class="gp-kpi-value"><?php echo count($roles); ?></div>
                        <div class="gp-kpi-sub">Système &amp; personnalisés</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-emerald"><i class="fa-solid fa-id-badge"></i></div>
                </div>
                <div class="gp-kpi-card">
                    <div>
                        <div class="gp-kpi-label">Modules protégés</div>
                        <div class="gp-kpi-value"><?php echo count($modules); ?></div>
                        <div class="gp-kpi-sub">Contrôle serveur + UI + API</div>
                    </div>
                    <div class="gp-kpi-icon gp-ic-sky"><i class="fa-solid fa-lock"></i></div>
                </div>
            </div>

            <!-- Pill Tabs -->
            <ul class="nav nav-pills mb-3" id="iamTabs" role="tablist" style="gap:8px;">
                <li class="nav-item">
                    <a class="nav-link active px-4 py-2" data-toggle="tab" href="#tabAccounts" role="tab">
                        <i class="fa-solid fa-users mr-2"></i>Comptes Utilisateurs (<?php echo count($users); ?>)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-4 py-2" data-toggle="tab" href="#tabRoles" role="tab">
                        <i class="fa-solid fa-shield-halved mr-2"></i>Rôles &amp; Modèles (<?php echo count($roles); ?>)
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                <!-- TAB 1: ACCOUNTS -->
                <div class="tab-pane fade show active" id="tabAccounts" role="tabpanel">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div class="card-title">Liste complète des comptes</div>
                            <small class="text-muted">Cliquez sur « Permissions » pour personnaliser les accès d'un compte individuel</small>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Utilisateur</th>
                                            <th>E-mail &amp; Tél</th>
                                            <th>Agence</th>
                                            <th>Rôle</th>
                                            <th>Accès actifs</th>
                                            <th class="text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $u):
                                            $isAdminRole = ($u['role'] === "Manager d'entreprise");
                                            $uPerms = [];
                                            $onCount = 0;
                                            foreach ($modules as $mk => $mv) {
                                                $v = $isAdminRole ? 'yes' : (strtolower((string)($u[$mk] ?? 'no')) === 'yes' ? 'yes' : 'no');
                                                $uPerms[$mk] = $v;
                                                if ($v === 'yes') $onCount++;
                                            }
                                            $badge = $roles[$u['role']]['badge'] ?? 'gp-pill-primary';
                                            $uPayload = htmlspecialchars(json_encode([
                                                'id' => (int)$u['id'],
                                                'nom' => $u['nom'],
                                                'prenom' => $u['prenom'],
                                                'sexe' => $u['sexe'] ?: 'Homme',
                                                'tel' => $u['tel'],
                                                'email' => $u['email'],
                                                'role' => $u['role'],
                                                'id_agence' => (int)$u['id_agence'],
                                                'perms' => $uPerms,
                                            ]), ENT_QUOTES, 'UTF-8');
                                        ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo e(trim($u['nom'] . ' ' . $u['prenom'])); ?></strong>
                                                <?php if ((int)$u['id'] === $myId): ?>
                                                    <span class="gp-pill gp-pill-primary ml-1">Vous</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div><?php echo e($u['email']); ?></div>
                                                <?php if (!empty($u['tel'])): ?>
                                                    <small class="text-muted"><?php echo e($u['tel']); ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo e($u['agence_ville'] ?: '—'); ?></td>
                                            <td><span class="gp-pill <?php echo e($badge); ?>"><?php echo e($u['role'] ?: 'Non défini'); ?></span></td>
                                            <td>
                                                <span class="gp-pill <?php echo $onCount === count($modules) ? 'gp-pill-success' : 'gp-pill-info'; ?>">
                                                    <?php echo $onCount; ?> / <?php echo count($modules); ?> modules
                                                </span>
                                            </td>
                                            <td class="text-right" style="white-space:nowrap;">
                                                <button type="button" class="btn btn-sm btn-outline-primary mr-1 js-edit-perms" data-user="<?php echo $uPayload; ?>">
                                                    <i class="fa-solid fa-sliders mr-1"></i>Permissions
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-primary mr-1 js-edit-user" data-user="<?php echo $uPayload; ?>">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button>
                                                <?php if ((int)$u['id'] !== $myId): ?>
                                                <button type="button" class="btn btn-sm btn-danger js-del-user" data-id="<?php echo (int)$u['id']; ?>" data-name="<?php echo e($u['email']); ?>">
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

                <!-- TAB 2: ROLES & TEMPLATES -->
                <div class="tab-pane fade" id="tabRoles" role="tabpanel">
                    <div class="iam-role-grid">
                        <?php foreach ($roles as $rName => $r):
                            $rPayload = htmlspecialchars(json_encode([
                                'id' => (int)($r['id'] ?? 0),
                                'name' => $rName,
                                'description' => $r['desc'],
                                'badge_class' => $r['badge'],
                                'is_system' => (int)($r['is_system'] ?? 0),
                                'perms' => $r['perms'],
                            ]), ENT_QUOTES, 'UTF-8');
                            $uCnt = $roleUserCounts[$rName] ?? 0;
                        ?>
                        <div class="iam-role-card">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="gp-pill <?php echo e($r['badge']); ?>"><?php echo e($rName); ?></span>
                                    <small class="text-muted font-weight-bold"><?php echo $uCnt; ?> compte(s)</small>
                                </div>
                                <p class="text-muted mb-3" style="font-size:0.82rem; line-height:1.5;">
                                    <?php echo e($r['desc'] ?: 'Rôle personnalisé.'); ?>
                                </p>
                                <div class="iam-mod-pills">
                                    <?php foreach ($modules as $mk => $mv):
                                        $on = ($r['perms'][$mk] ?? 'no') === 'yes';
                                    ?>
                                        <span class="iam-mod-chip <?php echo $on ? 'on' : ''; ?>">
                                            <?php echo e($mv['label']); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <button type="button" class="btn btn-sm btn-outline-primary js-edit-role" data-role="<?php echo $rPayload; ?>">
                                    <i class="fa-solid fa-sliders mr-1"></i> Personnaliser
                                </button>
                                <?php if ((int)($r['is_system'] ?? 0) === 0): ?>
                                    <button type="button" class="btn btn-sm btn-danger js-del-role" data-id="<?php echo (int)$r['id']; ?>" data-name="<?php echo e($rName); ?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                <?php else: ?>
                                    <small class="text-muted"><i class="fa-solid fa-lock mr-1"></i>Système</small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php include(__DIR__ . '/function/footer.php'); ?>
    </div>

    <!-- MODAL 1: CREATE ACCOUNT -->
    <div class="modal fade" id="createUserModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="createUserForm">
                    <?php echo gp_csrf_field(); ?>
                    <input type="hidden" name="action" value="create_account">
                    <input type="hidden" name="custom_perms" value="1">
                    <div class="modal-header">
                        <h5 class="modal-title" style="font-weight:800;"><i class="fa-solid fa-user-plus mr-2" style="color:var(--gp-primary);"></i>Créer un compte utilisateur</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="cuFeedback" class="alert d-none"></div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>Nom *</label>
                                <input type="text" name="nom" class="form-control" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Prénom</label>
                                <input type="text" name="prenom" class="form-control">
                            </div>
                            <div class="form-group col-md-4">
                                <label>Sexe</label>
                                <select name="sexe" class="custom-select">
                                    <option value="Homme">Homme</option>
                                    <option value="Femme">Femme</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>E-mail *</label>
                                <input type="email" name="email" class="form-control" required placeholder="agent@agence.com">
                            </div>
                            <div class="form-group col-md-4">
                                <label>Téléphone</label>
                                <input type="text" name="tel" class="form-control" placeholder="+212 6…">
                            </div>
                            <div class="form-group col-md-4">
                                <label>Mot de passe * <a href="#" id="genPassBtn" class="ml-1" style="font-size:0.74rem;">Générer</a></label>
                                <input type="text" name="pass" id="cuPass" class="form-control" required minlength="6" placeholder="Min. 6 caractères">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Rôle *</label>
                                <select name="role" id="cuRoleSelect" class="custom-select" required>
                                    <?php foreach ($roles as $rName => $r): ?>
                                        <option value="<?php echo e($rName); ?>"><?php echo e($rName); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Agence *</label>
                                <select name="id_agence" class="custom-select" required>
                                    <?php foreach ($agencies as $ag): ?>
                                        <option value="<?php echo (int)$ag['id']; ?>"><?php echo e($ag['ville']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="mb-0">Permissions du compte (pré-remplies par le rôle, personnalisables)</label>
                        </div>
                        <div class="iam-perm-grid" id="cuPermGrid">
                            <?php foreach ($modules as $mk => $mv): ?>
                            <label class="iam-perm-tile">
                                <input type="checkbox" name="perms[<?php echo e($mk); ?>]" value="yes" data-mod="<?php echo e($mk); ?>">
                                <div>
                                    <div style="font-weight:700; font-size:0.81rem;"><i class="fa-solid <?php echo e($mv['icon']); ?> mr-1"></i><?php echo e($mv['label']); ?></div>
                                    <div class="text-muted" style="font-size:0.7rem;"><?php echo e($mv['desc']); ?></div>
                                </div>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-check mr-1"></i> Créer le compte</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: EDIT ACCOUNT -->
    <div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="editUserForm">
                    <?php echo gp_csrf_field(); ?>
                    <input type="hidden" name="action" value="update_account">
                    <input type="hidden" name="id" id="euId">
                    <div class="modal-header">
                        <h5 class="modal-title" style="font-weight:800;">Modifier le compte</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="euFeedback" class="alert d-none"></div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Nom *</label>
                                <input type="text" name="nom" id="euNom" class="form-control" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Prénom</label>
                                <input type="text" name="prenom" id="euPrenom" class="form-control">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>E-mail *</label>
                                <input type="email" name="email" id="euEmail" class="form-control" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Téléphone</label>
                                <input type="text" name="tel" id="euTel" class="form-control">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Rôle</label>
                                <select name="role" id="euRole" class="custom-select">
                                    <?php foreach ($roles as $rName => $r): ?>
                                        <option value="<?php echo e($rName); ?>"><?php echo e($rName); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Agence</label>
                                <select name="id_agence" id="euAgence" class="custom-select">
                                    <?php foreach ($agencies as $ag): ?>
                                        <option value="<?php echo (int)$ag['id']; ?>"><?php echo e($ag['ville']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nouveau mot de passe (laisser vide pour conserver l'actuel)</label>
                            <input type="password" name="pass" id="euPass" class="form-control" placeholder="••••••••">
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="euApplyPreset" name="apply_role_preset" value="1">
                            <label class="custom-control-label" for="euApplyPreset">Appliquer les permissions par défaut du rôle sélectionné</label>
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

    <!-- MODAL 3: CUSTOMIZE USER PERMISSIONS -->
    <div class="modal fade" id="userPermsModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="userPermsForm">
                    <?php echo gp_csrf_field(); ?>
                    <input type="hidden" name="action" value="save_user_perms">
                    <input type="hidden" name="id" id="upId">
                    <div class="modal-header">
                        <h5 class="modal-title" style="font-weight:800;">Permissions personnalisées — <span id="upName" style="color:var(--gp-primary);"></span></h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="upFeedback" class="alert d-none"></div>
                        <div class="d-flex align-items-center justify-content-between flex-wrap mb-3" style="gap:8px;">
                            <small class="text-muted">Charger rapidement un modèle de rôle :</small>
                            <div class="d-flex flex-wrap" style="gap:6px;">
                                <?php foreach ($roles as $rName => $r): ?>
                                    <button type="button" class="btn btn-sm btn-outline-primary js-fill-up" data-role="<?php echo e($rName); ?>"><?php echo e($rName); ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="iam-perm-grid" id="upPermGrid">
                            <?php foreach ($modules as $mk => $mv): ?>
                            <label class="iam-perm-tile">
                                <input type="checkbox" name="perms[<?php echo e($mk); ?>]" value="yes" data-mod="<?php echo e($mk); ?>">
                                <div>
                                    <div style="font-weight:700; font-size:0.81rem;"><i class="fa-solid <?php echo e($mv['icon']); ?> mr-1"></i><?php echo e($mv['label']); ?></div>
                                    <div class="text-muted" style="font-size:0.7rem;"><?php echo e($mv['desc']); ?></div>
                                </div>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-check mr-1"></i> Enregistrer permissions</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 4: CREATE / EDIT ROLE TEMPLATE -->
    <div class="modal fade" id="roleModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="roleForm">
                    <?php echo gp_csrf_field(); ?>
                    <input type="hidden" name="action" id="rmAction" value="create_role">
                    <input type="hidden" name="id" id="rmId" value="0">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rmTitle" style="font-weight:800;">Créer un nouveau rôle</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="rmFeedback" class="alert d-none"></div>
                        <div class="form-row">
                            <div class="form-group col-md-7">
                                <label>Nom du rôle *</label>
                                <input type="text" name="name" id="rmName" class="form-control" required placeholder="Ex: Commercial Terrain, Assistant Flotte…">
                            </div>
                            <div class="form-group col-md-5">
                                <label>Couleur du badge</label>
                                <select name="badge_class" id="rmBadge" class="custom-select">
                                    <option value="gp-pill-primary">Mauve (Principal)</option>
                                    <option value="gp-pill-info">Violet (Info)</option>
                                    <option value="gp-pill-success">Émeraude (Succès)</option>
                                    <option value="gp-pill-warning">Ambre (Attention)</option>
                                    <option value="gp-pill-danger">Corail (Critique)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" name="description" id="rmDesc" class="form-control" placeholder="Décrivez brièvement les responsabilités de ce rôle">
                        </div>
                        <label class="mb-2">Permissions par défaut de ce rôle</label>
                        <div class="iam-perm-grid mb-3" id="rmPermGrid">
                            <?php foreach ($modules as $mk => $mv): ?>
                            <label class="iam-perm-tile">
                                <input type="checkbox" name="perms[<?php echo e($mk); ?>]" value="yes" data-mod="<?php echo e($mk); ?>">
                                <div>
                                    <div style="font-weight:700; font-size:0.81rem;"><i class="fa-solid <?php echo e($mv['icon']); ?> mr-1"></i><?php echo e($mv['label']); ?></div>
                                    <div class="text-muted" style="font-size:0.7rem;"><?php echo e($mv['desc']); ?></div>
                                </div>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <div class="custom-control custom-checkbox d-none" id="rmSyncWrap">
                            <input type="checkbox" class="custom-control-input" id="rmSync" name="sync_users" value="1" checked>
                            <label class="custom-control-label" for="rmSync">Appliquer immédiatement ces permissions à tous les comptes existants de ce rôle</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-check mr-1"></i> Enregistrer le rôle</button>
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
        var rolePresets = <?php echo json_encode(array_map(fn($r) => $r['perms'], $roles)); ?>;
        var csrfToken = <?php echo json_encode(gp_csrf_token()); ?>;

        function fillGrid(gridSelector, perms) {
            $(gridSelector + ' input[type="checkbox"]').each(function () {
                var m = $(this).data('mod');
                $(this).prop('checked', perms && perms[m] === 'yes');
            });
        }

        function submitForm(formEl, feedbackEl) {
            var fb = $(feedbackEl).addClass('d-none');
            var btn = $(formEl).find('button[type="submit"]').prop('disabled', true);
            $.post('api/iam.php', $(formEl).serialize())
                .done(function (res) {
                    if (res && res.ok) {
                        fb.removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                        setTimeout(function () { window.location.reload(); }, 600);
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

        // 1. Create User Modal
        $('#btnOpenCreateUser').on('click', function () {
            $('#createUserForm')[0].reset();
            $('#cuFeedback').addClass('d-none');
            var r = $('#cuRoleSelect').val();
            fillGrid('#cuPermGrid', rolePresets[r] || {});
            $('#createUserModal').modal('show');
        });
        $('#cuRoleSelect').on('change', function () {
            fillGrid('#cuPermGrid', rolePresets[$(this).val()] || {});
        });
        $('#genPassBtn').on('click', function (e) {
            e.preventDefault();
            var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789@#';
            var pw = '';
            for (var i = 0; i < 10; i++) pw += chars.charAt(Math.floor(Math.random() * chars.length));
            $('#cuPass').val(pw);
        });
        $('#createUserForm').on('submit', function (e) { e.preventDefault(); submitForm(this, '#cuFeedback'); });

        // 2. Edit User Modal
        $('.js-edit-user').on('click', function () {
            var u = $(this).data('user');
            $('#euId').val(u.id);
            $('#euNom').val(u.nom);
            $('#euPrenom').val(u.prenom);
            $('#euEmail').val(u.email);
            $('#euTel').val(u.tel);
            $('#euRole').val(u.role);
            $('#euAgence').val(u.id_agence);
            $('#euPass').val('');
            $('#euApplyPreset').prop('checked', false);
            $('#euFeedback').addClass('d-none');
            $('#editUserModal').modal('show');
        });
        $('#editUserForm').on('submit', function (e) { e.preventDefault(); submitForm(this, '#euFeedback'); });

        // 3. Customize User Permissions Modal
        $('.js-edit-perms').on('click', function () {
            var u = $(this).data('user');
            $('#upId').val(u.id);
            $('#upName').text((u.nom + ' ' + (u.prenom || '')).trim() + ' (' + u.role + ')');
            fillGrid('#upPermGrid', u.perms);
            $('#upFeedback').addClass('d-none');
            $('#userPermsModal').modal('show');
        });
        $('.js-fill-up').on('click', function () {
            fillGrid('#upPermGrid', rolePresets[$(this).data('role')] || {});
        });
        $('#userPermsForm').on('submit', function (e) { e.preventDefault(); submitForm(this, '#upFeedback'); });

        // Delete User
        $('.js-del-user').on('click', function () {
            var id = $(this).data('id'), name = $(this).data('name');
            if (!confirm('Supprimer définitivement le compte ' + name + ' ?')) return;
            $.post('api/iam.php', { _csrf: csrfToken, action: 'delete_account', id: id })
                .done(function () { window.location.reload(); })
                .fail(function (xhr) { alert((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.'); });
        });

        // 4. Create / Edit Role Modal
        $('#btnOpenCreateRole').on('click', function () {
            $('#roleForm')[0].reset();
            $('#rmAction').val('create_role');
            $('#rmId').val('0');
            $('#rmTitle').text('Créer un nouveau rôle');
            $('#rmName').prop('readonly', false);
            $('#rmSyncWrap').addClass('d-none');
            $('#rmFeedback').addClass('d-none');
            fillGrid('#rmPermGrid', {});
            $('#roleModal').modal('show');
        });
        $('.js-edit-role').on('click', function () {
            var r = $(this).data('role');
            $('#rmAction').val('update_role');
            $('#rmId').val(r.id);
            $('#rmTitle').text('Personnaliser le rôle : ' + r.name);
            $('#rmName').val(r.name).prop('readonly', r.is_system === 1);
            $('#rmDesc').val(r.description);
            $('#rmBadge').val(r.badge_class);
            fillGrid('#rmPermGrid', r.perms);
            $('#rmSyncWrap').removeClass('d-none');
            $('#rmFeedback').addClass('d-none');
            $('#roleModal').modal('show');
        });
        $('#roleForm').on('submit', function (e) { e.preventDefault(); submitForm(this, '#rmFeedback'); });

        // Delete Role
        $('.js-del-role').on('click', function () {
            var id = $(this).data('id'), name = $(this).data('name');
            if (!confirm('Supprimer le modèle de rôle « ' + name + ' » ?')) return;
            $.post('api/iam.php', { _csrf: csrfToken, action: 'delete_role', id: id })
                .done(function () { window.location.reload(); })
                .fail(function (xhr) { alert((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.'); });
        });
    });
    </script>
</body>
</html>
