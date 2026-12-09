<?php
$gpSidebarLogo = (!empty($image) && file_exists(dirname(__DIR__) . '/image/logo/' . $image))
    ? 'image/logo/' . $image
    : 'img/fav.png';
$gpPlanUsage = isset($conn) ? gp_tenant_usage_summary($conn, gp_tenant_id()) : null;
?>
<div class="gp-sidebar-backdrop" id="gpSidebarBackdrop"></div>

<aside class="gp-sidebar" id="gpSidebar" aria-label="Navigation principale">
    <!-- Brand -->
    <a href="index.php" class="gp-sidebar-brand">
        <span class="gp-sidebar-logo">
            <img src="<?php echo e($gpSidebarLogo); ?>" alt="<?php echo e($nom_ste ?? 'SA Rent Car'); ?>">
        </span>
        <span style="min-width:0;">
            <span class="gp-sidebar-title d-block"><?php echo e($nom_ste ?? 'SA Rent Car'); ?></span>
            <span class="gp-sidebar-sub d-block">Fleet ERP Pro</span>
        </span>
    </a>

    <!-- Main Navigation (RBAC-filtered) -->
    <nav class="gp-sidebar-nav">
        <ul class="gp-nav-list">
            <li>
                <a class="gp-nav-link" href="index.php" id="a">
                    <span class="gp-nav-link-left"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></span>
                </a>
            </li>

            <?php if (gp_can_any(['vehicule', 'categorie'])): ?>
            <li class="gp-nav-group">
                <button type="button" class="gp-nav-link gp-group-toggle" id="b">
                    <span class="gp-nav-link-left"><i class="fa-solid fa-car-side"></i><span>Véhicules</span></span>
                    <i class="fa-solid fa-chevron-right gp-nav-chevron"></i>
                </button>
                <ul class="gp-subnav">
                    <?php if (gp_can('vehicule')): ?>
                        <li><a id="bb" href="list_car.php">Liste des véhicules</a></li>
                        <li><a id="bbb" href="add_car.php?v=<?php echo e($randcar ?? ''); ?>">Nouveau véhicule</a></li>
                    <?php endif; ?>
                    <?php if (gp_can('categorie')): ?>
                        <li><a id="bbbb" href="list_catgs.php">Catégories</a></li>
                    <?php endif; ?>
                    <?php if (gp_can_any(['vehicule', 'statistique'])): ?>
                        <li><a id="bbbbb" href="list_traits.php">Liste des traites</a></li>
                    <?php endif; ?>
                </ul>
            </li>
            <?php endif; ?>

            <?php if (gp_can_any(['reservation', 'contrat', 'vehicule'])): ?>
            <li class="gp-nav-group">
                <button type="button" class="gp-nav-link gp-group-toggle" id="w">
                    <span class="gp-nav-link-left"><i class="fa-solid fa-calendar-days"></i><span>Opérations</span></span>
                    <i class="fa-solid fa-chevron-right gp-nav-chevron"></i>
                </button>
                <ul class="gp-subnav">
                    <?php if (gp_can_any(['reservation', 'contrat'])): ?>
                        <li><a href="fleet_operations.php">Retours &amp; Suivi actif</a></li>
                    <?php endif; ?>
                    <?php if (gp_can('reservation')): ?>
                        <li><a id="wwww" href="list_reservation.php">Réservations</a></li>
                    <?php endif; ?>
                    <li><a id="ww" href="planning.php">Planning flotte</a></li>
                    <li><a id="www" href="check_vehicule.php">Check disponibilité</a></li>
                </ul>
            </li>
            <?php endif; ?>

            <?php if (gp_can('client')): ?>
            <li class="gp-nav-group">
                <button type="button" class="gp-nav-link gp-group-toggle" id="e">
                    <span class="gp-nav-link-left"><i class="fa-solid fa-users"></i><span>Clients</span></span>
                    <i class="fa-solid fa-chevron-right gp-nav-chevron"></i>
                </button>
                <ul class="gp-subnav">
                    <li><a id="ee" href="list_client.php">Liste des clients</a></li>
                    <li><a id="eee" href="add_client.php">Nouveau client</a></li>
                    <li><a href="blacklist.php">Liste noire</a></li>
                </ul>
            </li>
            <?php endif; ?>

            <?php if (gp_can_any(['devis', 'contrat', 'facture'])): ?>
            <li class="gp-nav-group">
                <button type="button" class="gp-nav-link gp-group-toggle" id="i">
                    <span class="gp-nav-link-left"><i class="fa-solid fa-file-invoice-dollar"></i><span>Commercial</span></span>
                    <i class="fa-solid fa-chevron-right gp-nav-chevron"></i>
                </button>
                <ul class="gp-subnav">
                    <?php if (gp_can('devis')): ?>
                        <li><a id="ii" href="list_devis.php">Devis</a></li>
                    <?php endif; ?>
                    <?php if (gp_can('contrat')): ?>
                        <li><a id="iii" href="list_contrats.php">Contrats</a></li>
                    <?php endif; ?>
                    <?php if (gp_can_any(['contrat', 'parametre'])): ?>
                        <li><a href="conditions_generales.php">Conditions générales</a></li>
                    <?php endif; ?>
                    <?php if (gp_can('facture')): ?>
                        <li><a id="iiii" href="list_factures.php">Factures</a></li>
                    <?php endif; ?>
                    <?php if (gp_can_any(['contrat', 'vehicule'])): ?>
                        <li><a id="iiiii" href="list_infraction.php">Infractions</a></li>
                    <?php endif; ?>
                </ul>
            </li>
            <?php endif; ?>

            <?php if (gp_can('entretien')): ?>
            <li class="gp-nav-group">
                <button type="button" class="gp-nav-link gp-group-toggle" id="h">
                    <span class="gp-nav-link-left"><i class="fa-solid fa-wrench"></i><span>Entretien</span></span>
                    <i class="fa-solid fa-chevron-right gp-nav-chevron"></i>
                </button>
                <ul class="gp-subnav">
                    <li><a id="hh" href="list_Reparation.php">Réparations</a></li>
                    <li><a id="hhh" href="list_Vidange.php">Vidange</a></li>
                    <li><a id="hhhh" href="list_distribution.php">Chaîne de distribution</a></li>
                </ul>
            </li>
            <?php endif; ?>

            <?php if (gp_can_any(['entretien', 'vehicule', 'contrat'])): ?>
            <li class="gp-nav-group">
                <button type="button" class="gp-nav-link gp-group-toggle" id="c">
                    <span class="gp-nav-link-left"><i class="fa-solid fa-triangle-exclamation"></i><span>Accidents</span></span>
                    <i class="fa-solid fa-chevron-right gp-nav-chevron"></i>
                </button>
                <ul class="gp-subnav">
                    <li><a id="cc" href="list_accidents.php">Liste accidents</a></li>
                    <li><a id="ccc" href="check_accidents.php">Vérifier accident</a></li>
                    <li><a id="cccc" href="ai_damage_inspect.php"><i class="fa-solid fa-wand-magic-sparkles mr-1" style="color:var(--gp-primary);"></i>Inspection IA Dégâts</a></li>
                </ul>
            </li>
            <li>
                <a class="gp-nav-link" href="ai_damage_inspect.php" id="ai_inspect_nav">
                    <span class="gp-nav-link-left"><i class="fa-solid fa-wand-magic-sparkles"></i><span>Inspection IA</span></span>
                    <span class="badge badge-primary" style="font-size:0.62rem; border-radius:999px; padding:2px 7px;">IA</span>
                </a>
            </li>
            <?php endif; ?>

            <?php if (gp_can('statistique')): ?>
            <li class="gp-nav-group">
                <button type="button" class="gp-nav-link gp-group-toggle" id="r">
                    <span class="gp-nav-link-left"><i class="fa-solid fa-chart-line"></i><span>Analytics</span></span>
                    <i class="fa-solid fa-chevron-right gp-nav-chevron"></i>
                </button>
                <ul class="gp-subnav">
                    <?php if (!$gpPlanUsage || $gpPlanUsage['can_analytics']): ?>
                        <li><a href="fleet_analytics.php">Rentabilité &amp; ROI Flotte</a></li>
                    <?php endif; ?>
                    <li><a id="rr" href="stat1.php?Y=<?php echo e($link_Y ?? date('Y')); ?>">Revenus et dépenses</a></li>
                    <li><a id="rrr" href="stat2.php">Graphiques mensuels</a></li>
                </ul>
            </li>
            <?php endif; ?>

            <?php if (gp_can_any(['agence', 'agent'])): ?>
            <li class="gp-nav-group">
                <button type="button" class="gp-nav-link gp-group-toggle" id="f">
                    <span class="gp-nav-link-left"><i class="fa-solid fa-building"></i><span>Structure</span></span>
                    <i class="fa-solid fa-chevron-right gp-nav-chevron"></i>
                </button>
                <ul class="gp-subnav">
                    <?php if (gp_can('agence')): ?>
                        <li><a id="ff" href="list_agence.php">Agences</a></li>
                        <li><a id="fff" href="add_agence.php">Nouvelle agence</a></li>
                    <?php endif; ?>
                    <?php if (gp_is_super_admin()): ?>
                        <li><a href="admin_roles.php"><i class="fa-solid fa-crown mr-1" style="color:var(--gp-primary);"></i>Comptes, Rôles &amp; Droits</a></li>
                    <?php endif; ?>
                    <?php if (gp_can('agent')): ?>
                        <li><a id="gg" href="list_agent.php">Agents &amp; Rôles</a></li>
                        <li><a id="ggg" href="add_agent.php">Nouvel agent</a></li>
                    <?php endif; ?>
                </ul>
            </li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Bottom Pinned Utilities & Plan Quota Badge -->
    <div class="gp-sidebar-footer">
        <?php if ($gpPlanUsage): ?>
        <div class="px-2 py-2 mb-1" style="background:var(--gp-surface-2); border:1px solid var(--gp-border); border-radius:12px; font-size:0.71rem;">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <strong style="color:var(--gp-primary);"><i class="fa-solid fa-layer-group mr-1"></i><?php echo e($gpPlanUsage['plan_name']); ?></strong>
            </div>
            <div class="text-muted" style="font-variant-numeric:tabular-nums;">
                Véh: <strong><?php echo $gpPlanUsage['vehicles']['used']; ?>/<?php echo $gpPlanUsage['vehicles']['max'] < 0 ? '∞' : $gpPlanUsage['vehicles']['max']; ?></strong>
                · Users: <strong><?php echo $gpPlanUsage['users']['used']; ?>/<?php echo $gpPlanUsage['users']['max'] < 0 ? '∞' : $gpPlanUsage['users']['max']; ?></strong>
            </div>
        </div>
        <?php endif; ?>
        <?php if ($gpPlanUsage && $gpPlanUsage['can_exports_api'] && gp_is_super_admin()): ?>
        <a class="gp-nav-link" href="enterprise_api.php">
            <span class="gp-nav-link-left"><i class="fa-solid fa-code"></i><span>Exports &amp; API</span></span>
        </a>
        <?php endif; ?>
        <?php if ($gpPlanUsage && $gpPlanUsage['can_priority_support']): ?>
        <a class="gp-nav-link" href="enterprise_support.php">
            <span class="gp-nav-link-left"><i class="fa-solid fa-headset"></i><span>Support Prioritaire</span></span>
        </a>
        <?php endif; ?>
        <?php if (!$gpPlanUsage || $gpPlanUsage['can_storefront']): ?>
        <?php if (gp_is_super_admin()): ?>
        <a class="gp-nav-link" href="tenant_site_settings.php">
            <span class="gp-nav-link-left"><i class="fa-solid fa-palette"></i><span>Mon site web</span></span>
        </a>
        <?php endif; ?>
        <a class="gp-nav-link" href="/agences/<?php echo rawurlencode($gpPlanUsage['slug'] ?? 'geoparc'); ?>/" target="_blank">
            <span class="gp-nav-link-left"><i class="fa-solid fa-globe"></i><span>Voir vitrine</span></span>
        </a>
        <?php endif; ?>
        <?php if (!$gpPlanUsage || !empty($gpPlanUsage['can_link_page'])): ?>
        <?php if (gp_is_super_admin()): ?>
        <a class="gp-nav-link" href="tenant_link_page.php">
            <span class="gp-nav-link-left"><i class="fa-solid fa-link"></i><span>Ma page de liens</span></span>
        </a>
        <?php endif; ?>
        <a class="gp-nav-link" href="/l/<?php echo rawurlencode($gpPlanUsage['slug'] ?? 'geoparc'); ?>" target="_blank">
            <span class="gp-nav-link-left"><i class="fa-solid fa-qrcode"></i><span>Voir page liens</span></span>
        </a>
        <?php endif; ?>
        <?php if (gp_can('parametre')): ?>
        <a class="gp-nav-link" href="details_setting.php" id="z">
            <span class="gp-nav-link-left"><i class="fa-solid fa-gear"></i><span>Paramètres</span></span>
        </a>
        <?php endif; ?>
        <a class="gp-nav-link" href="account.php">
            <span class="gp-nav-link-left"><i class="fa-regular fa-circle-user"></i><span>Mon compte</span></span>
        </a>
        <a class="gp-nav-link" href="logout.php" style="color:var(--gp-danger) !important;">
            <span class="gp-nav-link-left"><i class="fa-solid fa-right-from-bracket"></i><span>Déconnexion</span></span>
        </a>
    </div>
</aside>
