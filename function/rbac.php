<?php
/**
 * GeoParc Centralized RBAC (Role-Based Access Control) Engine
 * Supports built-in + Super Admin custom roles stored in `role_templates`.
 */

if (!function_exists('gp_permission_modules')) {
    function gp_permission_modules(): array
    {
        return [
            'vehicule'    => ['label' => 'Véhicules',       'icon' => 'fa-car-side',           'desc' => 'Parc auto, fiches véhicules, traites'],
            'categorie'   => ['label' => 'Catégories',      'icon' => 'fa-tags',               'desc' => 'Catégories de véhicules'],
            'reservation' => ['label' => 'Réservations',    'icon' => 'fa-calendar-days',      'desc' => 'Réservations, planning, disponibilité, retours'],
            'client'      => ['label' => 'Clients',         'icon' => 'fa-users',              'desc' => 'Fiches clients, documents, liste noire'],
            'devis'       => ['label' => 'Devis',           'icon' => 'fa-file-lines',         'desc' => 'Création & suivi des devis'],
            'contrat'     => ['label' => 'Contrats',        'icon' => 'fa-file-signature',     'desc' => 'Contrats de location, retours, infractions'],
            'facture'     => ['label' => 'Factures',        'icon' => 'fa-receipt',            'desc' => 'Facturation & encaissements'],
            'entretien'   => ['label' => 'Entretien',       'icon' => 'fa-wrench',             'desc' => 'Réparations, vidanges, chaîne, accidents'],
            'statistique' => ['label' => 'Analytics/Stats', 'icon' => 'fa-chart-line',         'desc' => 'Rentabilité flotte, revenus & graphiques'],
            'agence'      => ['label' => 'Agences',         'icon' => 'fa-building',           'desc' => 'Gestion des agences / succursales'],
            'agent'       => ['label' => 'Agents & Rôles',  'icon' => 'fa-user-shield',        'desc' => 'Gestion des comptes et permissions'],
            'parametre'   => ['label' => 'Paramètres',      'icon' => 'fa-gear',               'desc' => 'Identité société, TVA, RIB, seuils alertes'],
        ];
    }
}

if (!function_exists('gp_default_role_presets')) {
    function gp_default_role_presets(): array
    {
        return [
            "Manager d'entreprise" => [
                'label' => "Manager d'entreprise",
                'short' => 'Super Admin',
                'badge' => 'gp-pill-primary',
                'is_system' => 1,
                'desc'  => 'Accès complet à tous les modules, gestion des comptes, rôles, paramètres société et rentabilité.',
                'perms' => [
                    'vehicule' => 'yes', 'categorie' => 'yes', 'reservation' => 'yes',
                    'client' => 'yes', 'agence' => 'yes', 'agent' => 'yes',
                    'entretien' => 'yes', 'devis' => 'yes', 'contrat' => 'yes',
                    'facture' => 'yes', 'parametre' => 'yes', 'statistique' => 'yes',
                ],
            ],
            "Manager d'agence" => [
                'label' => "Manager d'agence",
                'short' => "Chef d'agence",
                'badge' => 'gp-pill-info',
                'is_system' => 0,
                'desc'  => "Gestion opérationnelle de l'agence (flotte, clients, contrats, factures, entretien) sans accès aux paramètres globaux ni aux agents.",
                'perms' => [
                    'vehicule' => 'yes', 'categorie' => 'yes', 'reservation' => 'yes',
                    'client' => 'yes', 'agence' => 'no', 'agent' => 'no',
                    'entretien' => 'yes', 'devis' => 'yes', 'contrat' => 'yes',
                    'facture' => 'yes', 'parametre' => 'no', 'statistique' => 'no',
                ],
            ],
            "Agent de comptoir" => [
                'label' => "Agent de comptoir",
                'short' => 'Comptoir & Facturation',
                'badge' => 'gp-pill-success',
                'is_system' => 0,
                'desc'  => 'Accueil client, réservations, contrats, retours, devis, facturation et suivi financier (rôle comptable fusionné).',
                'perms' => [
                    'vehicule' => 'no', 'categorie' => 'no', 'reservation' => 'yes',
                    'client' => 'yes', 'agence' => 'no', 'agent' => 'no',
                    'entretien' => 'no', 'devis' => 'yes', 'contrat' => 'yes',
                    'facture' => 'yes', 'parametre' => 'no', 'statistique' => 'yes',
                ],
            ],
            "Commercial" => [
                'label' => "Commercial",
                'short' => 'Commercial & Portefeuille',
                'badge' => 'gp-pill-primary',
                'is_system' => 0,
                'desc'  => 'Portefeuille clients exclusif (ses propres clients invisibles aux autres commerciaux), devis, réservations, contrats et prise en charge des leads web (premier arrivé, premier servi).',
                'perms' => [
                    'vehicule' => 'no', 'categorie' => 'no', 'reservation' => 'yes',
                    'client' => 'yes', 'agence' => 'no', 'agent' => 'no',
                    'entretien' => 'no', 'devis' => 'yes', 'contrat' => 'yes',
                    'facture' => 'no', 'parametre' => 'no', 'statistique' => 'no',
                ],
            ],
            "Responsable Parc" => [
                'label' => "Responsable Parc",
                'short' => 'Parc & Entretien',
                'badge' => 'gp-pill-warning',
                'is_system' => 0,
                'desc'  => 'Gestion technique de la flotte : véhicules, catégories, réparations, vidanges, chaîne de distribution et sinistres.',
                'perms' => [
                    'vehicule' => 'yes', 'categorie' => 'yes', 'reservation' => 'no',
                    'client' => 'no', 'agence' => 'no', 'agent' => 'no',
                    'entretien' => 'yes', 'devis' => 'no', 'contrat' => 'no',
                    'facture' => 'no', 'parametre' => 'no', 'statistique' => 'no',
                ],
            ],
        ];
    }
}

if (!function_exists('gp_ensure_role_templates_table')) {
    function gp_ensure_role_templates_table(PDO $conn): void
    {
        static $checked = false;
        if ($checked) return;
        $checked = true;

        $conn->exec("
            CREATE TABLE IF NOT EXISTS `role_templates` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(100) NOT NULL UNIQUE,
                `description` VARCHAR(255) DEFAULT '',
                `badge_class` VARCHAR(40) DEFAULT 'gp-pill-primary',
                `is_system` TINYINT(1) DEFAULT 0,
                `vehicule` VARCHAR(5) DEFAULT 'no',
                `categorie` VARCHAR(5) DEFAULT 'no',
                `reservation` VARCHAR(5) DEFAULT 'no',
                `client` VARCHAR(5) DEFAULT 'no',
                `agence` VARCHAR(5) DEFAULT 'no',
                `agent` VARCHAR(5) DEFAULT 'no',
                `entretien` VARCHAR(5) DEFAULT 'no',
                `devis` VARCHAR(5) DEFAULT 'no',
                `contrat` VARCHAR(5) DEFAULT 'no',
                `facture` VARCHAR(5) DEFAULT 'no',
                `parametre` VARCHAR(5) DEFAULT 'no',
                `statistique` VARCHAR(5) DEFAULT 'no',
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $count = (int)$conn->query('SELECT COUNT(*) FROM role_templates')->fetchColumn();
        if ($count === 0) {
            $ins = $conn->prepare("
                INSERT IGNORE INTO role_templates
                    (name, description, badge_class, is_system, vehicule, categorie, reservation, client, agence, agent, entretien, devis, contrat, facture, parametre, statistique)
                VALUES
                    (:name, :desc, :badge, :sys, :vehicule, :categorie, :reservation, :client, :agence, :agent, :entretien, :devis, :contrat, :facture, :parametre, :statistique)
            ");
            foreach (gp_default_role_presets() as $name => $r) {
                $p = $r['perms'];
                $ins->execute([
                    ':name' => $name, ':desc' => $r['desc'], ':badge' => $r['badge'], ':sys' => $r['is_system'],
                    ':vehicule' => $p['vehicule'], ':categorie' => $p['categorie'], ':reservation' => $p['reservation'],
                    ':client' => $p['client'], ':agence' => $p['agence'], ':agent' => $p['agent'],
                    ':entretien' => $p['entretien'], ':devis' => $p['devis'], ':contrat' => $p['contrat'],
                    ':facture' => $p['facture'], ':parametre' => $p['parametre'], ':statistique' => $p['statistique'],
                ]);
            }
        }
    }
}

if (!function_exists('gp_role_presets')) {
    function gp_role_presets(?PDO $conn = null): array
    {
        $db = $conn ?? ($GLOBALS['conn'] ?? null);
        if (!$db instanceof PDO) {
            return gp_default_role_presets();
        }
        try {
            gp_ensure_role_templates_table($db);
            $rows = $db->query('SELECT * FROM role_templates ORDER BY is_system DESC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
            if (empty($rows)) {
                return gp_default_role_presets();
            }
            $out = [];
            $mods = array_keys(gp_permission_modules());
            foreach ($rows as $r) {
                $perms = [];
                foreach ($mods as $m) {
                    $perms[$m] = strtolower((string)($r[$m] ?? 'no')) === 'yes' ? 'yes' : 'no';
                }
                $out[$r['name']] = [
                    'id'        => (int)$r['id'],
                    'label'     => $r['name'],
                    'short'     => $r['name'],
                    'badge'     => $r['badge_class'] ?: 'gp-pill-primary',
                    'is_system' => (int)$r['is_system'],
                    'desc'      => (string)($r['description'] ?? ''),
                    'perms'     => $perms,
                ];
            }
            return $out;
        } catch (Throwable $e) {
            return gp_default_role_presets();
        }
    }
}

if (!function_exists('gp_save_agent_permissions')) {
    function gp_save_agent_permissions(PDO $conn, int $agentId, array $perms): void
    {
        $mods = array_keys(gp_permission_modules());
        $clean = [];
        foreach ($mods as $m) {
            $clean[':' . $m] = (isset($perms[$m]) && strtolower((string)$perms[$m]) === 'yes') ? 'yes' : 'no';
        }
        $clean[':code_agent'] = $agentId;

        $check = $conn->prepare('SELECT id_role FROM role WHERE code_agent = ? LIMIT 1');
        $check->execute([$agentId]);
        $exists = $check->fetchColumn();

        if ($exists) {
            $sql = 'UPDATE role SET
                        vehicule=:vehicule, categorie=:categorie, reservation=:reservation,
                        client=:client, agence=:agence, agent=:agent, entretien=:entretien,
                        devis=:devis, contrat=:contrat, facture=:facture,
                        parametre=:parametre, statistique=:statistique
                    WHERE code_agent=:code_agent';
        } else {
            $sql = 'INSERT INTO role (code_agent, vehicule, categorie, reservation, client, agence, agent, entretien, devis, contrat, facture, parametre, statistique)
                    VALUES (:code_agent, :vehicule, :categorie, :reservation, :client, :agence, :agent, :entretien, :devis, :contrat, :facture, :parametre, :statistique)';
        }
        $conn->prepare($sql)->execute($clean);
    }
}

if (!function_exists('gp_apply_role_preset')) {
    function gp_apply_role_preset(PDO $conn, int $agentId, string $roleName): void
    {
        $presets = gp_role_presets($conn);
        $perms = $presets[$roleName]['perms'] ?? gp_default_role_presets()["Agent de comptoir"]['perms'];
        gp_save_agent_permissions($conn, $agentId, $perms);
    }
}

if (!function_exists('gp_load_permissions')) {
    function gp_load_permissions(PDO $conn, int $agentId): array
    {
        static $cache = [];
        if (isset($cache[$agentId])) {
            return $cache[$agentId];
        }

        $st = $conn->prepare('
            SELECT a.role AS role_name,
                   r.vehicule, r.categorie, r.reservation, r.client, r.agence,
                   r.agent, r.entretien, r.devis, r.contrat, r.facture,
                   r.parametre, r.statistique
            FROM agent a
            LEFT JOIN role r ON r.code_agent = a.id
            WHERE a.id = ?
            LIMIT 1
        ');
        $st->execute([$agentId]);
        $row = $st->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return $cache[$agentId] = ['role_name' => '', 'perms' => []];
        }

        $roleName = (string)($row['role_name'] ?? '');
        $modules = array_keys(gp_permission_modules());
        $perms = [];
        foreach ($modules as $m) {
            if ($roleName === "Manager d'entreprise") {
                $perms[$m] = 'yes';
            } else {
                $perms[$m] = strtolower((string)($row[$m] ?? 'no')) === 'yes' ? 'yes' : 'no';
            }
        }

        $GLOBALS['GP_USER_ROLE'] = $roleName;
        $GLOBALS['GP_USER_PERMS'] = $perms;

        return $cache[$agentId] = ['role_name' => $roleName, 'perms' => $perms];
    }
}

if (!function_exists('gp_is_super_admin')) {
    function gp_is_super_admin(): bool
    {
        return ($GLOBALS['GP_USER_ROLE'] ?? '') === "Manager d'entreprise";
    }
}

if (!function_exists('gp_can')) {
    function gp_can(string $module): bool
    {
        if (gp_is_super_admin()) {
            return true;
        }
        return ($GLOBALS['GP_USER_PERMS'][$module] ?? 'no') === 'yes';
    }
}

if (!function_exists('gp_can_any')) {
    function gp_can_any(array $modules): bool
    {
        foreach ($modules as $m) {
            if (gp_can($m)) return true;
        }
        return false;
    }
}

if (!function_exists('gp_page_permission_map')) {
    function gp_page_permission_map(): array
    {
        return [
            'list_car.php'           => ['vehicule'],
            'add_car.php'            => ['vehicule'],
            'add-voiture.php'        => ['vehicule'],
            'edit_car.php'           => ['vehicule'],
            'details_car.php'        => ['vehicule'],
            'list_traits.php'        => ['vehicule', 'statistique'],
            'list_catgs.php'         => ['categorie'],
            'edit_catg.php'          => ['categorie'],

            'fleet_operations.php'   => ['reservation', 'contrat'],
            'list_reservation.php'   => ['reservation'],
            'add_reservation.php'    => ['reservation'],
            'add_ctreservation.php'  => ['reservation', 'contrat'],
            'planning.php'           => ['reservation', 'contrat', 'vehicule'],
            'check_vehicule.php'     => ['reservation', 'contrat', 'vehicule'],
            'ai_damage_inspect.php'  => ['vehicule', 'contrat', 'entretien'],

            'list_client.php'        => ['client'],
            'add_client.php'         => ['client'],
            'edit_client.php'        => ['client'],
            'details_client.php'     => ['client'],
            'blacklist.php'          => ['client'],

            'list_devis.php'         => ['devis'],
            'add_devis.php'          => ['devis'],
            'edit_devis.php'         => ['devis'],
            'details_devis.php'      => ['devis'],
            'cloture_devis.php'      => ['devis', 'contrat'],
            'list_contrats.php'      => ['contrat'],
            'add_contrat.php'        => ['contrat'],
            'edit_contrat.php'       => ['contrat'],
            'edit_contrat_devis.php' => ['contrat'],
            'details_contrats.php'   => ['contrat'],
            'filter_contrat.php'     => ['contrat'],
            'list_factures.php'      => ['facture'],
            'edit_facture.php'       => ['facture'],
            'details_facture.php'    => ['facture'],
            'list_infraction.php'    => ['contrat', 'vehicule'],
            'add_infraction.php'     => ['contrat', 'vehicule'],
            'edit_infraction.php'    => ['contrat', 'vehicule'],
            'check_infraction.php'   => ['contrat', 'vehicule'],

            'list_reparation.php'    => ['entretien'],
            'add_reparation.php'     => ['entretien'],
            'edit_reparation.php'    => ['entretien'],
            'list_vidange.php'       => ['entretien'],
            'list_distribution.php'  => ['entretien'],
            'listentretien.php'      => ['entretien'],
            'ajouterentretien.php'   => ['entretien'],
            'list_accidents.php'     => ['entretien', 'vehicule', 'contrat'],
            'add_accident.php'       => ['entretien', 'vehicule', 'contrat'],
            'edit_accident.php'      => ['entretien', 'vehicule', 'contrat'],
            'check_accidents.php'    => ['entretien', 'vehicule', 'contrat'],

            'fleet_analytics.php'    => ['statistique'],
            'stat1.php'              => ['statistique'],
            'stat2.php'              => ['statistique'],

            'list_agence.php'        => ['agence'],
            'add_agence.php'         => ['agence'],
            'edit_agence.php'        => ['agence'],
            'details_agence.php'     => ['agence'],
            'list_agent.php'         => ['agent'],
            'add_agent.php'          => ['agent'],
            'edit_agent.php'         => ['agent'],
            'edit_role.php'          => ['agent'],
            'admin_roles.php'        => ['__super_admin__'],
            'details_setting.php'    => ['parametre'],
            'edit_setting.php'       => ['parametre'],
            'setting.php'            => ['parametre'],
        ];
    }
}

if (!function_exists('gp_enforce_current_page')) {
    function gp_enforce_current_page(PDO $conn): void
    {
        if (empty($_SESSION['id_Gbutkm'])) {
            return;
        }
        gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);

        $page = strtolower(basename($_SERVER['PHP_SELF'] ?? ''));
        $map = gp_page_permission_map();
        if (!isset($map[$page])) {
            return;
        }

        $allowed = false;
        if (in_array('__super_admin__', $map[$page], true)) {
            $allowed = gp_is_super_admin();
        } else {
            $allowed = gp_can_any($map[$page]);
        }

        if (!$allowed) {
            http_response_code(403);
            if (!headers_sent()) {
                header('Location: error2.php?denied=' . urlencode($page));
                exit;
            }
            echo '<script>window.location.href="error2.php?denied=' . htmlspecialchars($page, ENT_QUOTES) . '";</script>';
            exit;
        }
    }
}
