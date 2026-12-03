<?php
require_once dirname(__DIR__) . '/function/security.php';
gp_start_session();

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['id_Gbutkm'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Non connecté.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !gp_verify_csrf($_POST['_csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Jeton CSRF invalide. Rechargez la page.']);
    exit;
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/saas.php';
require_once dirname(__DIR__) . '/function/rbac.php';

$currentUserId = (int)$_SESSION['id_Gbutkm'];
gp_load_permissions($conn, $currentUserId);
gp_ensure_role_templates_table($conn);

if (!gp_is_super_admin()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Action réservée au Manager d\'entreprise (Super Admin).']);
    exit;
}

$action  = trim((string)($_POST['action'] ?? ''));
$modules = array_keys(gp_permission_modules());

function gp_extract_perms(array $post, array $modules): array
{
    $p = [];
    foreach ($modules as $m) {
        $p[$m] = (isset($post['perms'][$m]) && $post['perms'][$m] === 'yes') ? 'yes' : 'no';
    }
    return $p;
}

try {
    switch ($action) {
        case 'create_account':
            $nom    = trim((string)($_POST['nom'] ?? ''));
            $prenom = trim((string)($_POST['prenom'] ?? ''));
            $sexe   = in_array($_POST['sexe'] ?? 'Homme', ['Homme', 'Femme'], true) ? $_POST['sexe'] : 'Homme';
            $tel    = trim((string)($_POST['tel'] ?? ''));
            $email  = trim((string)($_POST['email'] ?? ''));
            $pass   = (string)($_POST['pass'] ?? '');
            $role   = trim((string)($_POST['role'] ?? 'Agent de comptoir'));
            $agence = (int)($_POST['id_agence'] ?? 1);

            if ($nom === '' || $email === '' || strlen($pass) < 6) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Nom, e-mail et mot de passe (min. 6 caractères) sont obligatoires.']);
                exit;
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Adresse e-mail invalide.']);
                exit;
            }

            $dup = $conn->prepare('SELECT id FROM agent WHERE email = ? LIMIT 1');
            $dup->execute([$email]);
            if ($dup->fetchColumn()) {
                http_response_code(409);
                echo json_encode(['ok' => false, 'message' => 'Un compte existe déjà avec cet e-mail.']);
                exit;
            }

            $tenantId = gp_tenant_id();
            $quota = gp_check_quota($conn, $tenantId, 'users');
            if (!$quota['ok']) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => $quota['message']]);
                exit;
            }

            $conn->beginTransaction();
            $ins = $conn->prepare('INSERT INTO agent (nom, prenom, sexe, tel, email, pass, role, id_agence, tenant_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $ins->execute([$nom, $prenom, $sexe, $tel, $email, password_hash($pass, PASSWORD_DEFAULT), $role, $agence, $tenantId]);
            $newId = (int)$conn->lastInsertId();

            if (!empty($_POST['custom_perms']) && is_array($_POST['perms'] ?? null)) {
                gp_save_agent_permissions($conn, $newId, gp_extract_perms($_POST, $modules));
            } else {
                gp_apply_role_preset($conn, $newId, $role);
            }
            $conn->commit();
            echo json_encode(['ok' => true, 'id' => $newId, 'message' => 'Compte créé avec succès.']);
            break;

        case 'update_account':
            $id     = (int)($_POST['id'] ?? 0);
            $tid    = gp_tenant_id();
            $nom    = trim((string)($_POST['nom'] ?? ''));
            $prenom = trim((string)($_POST['prenom'] ?? ''));
            $sexe   = in_array($_POST['sexe'] ?? 'Homme', ['Homme', 'Femme'], true) ? $_POST['sexe'] : 'Homme';
            $tel    = trim((string)($_POST['tel'] ?? ''));
            $email  = trim((string)($_POST['email'] ?? ''));
            $role   = trim((string)($_POST['role'] ?? ''));
            $agence = (int)($_POST['id_agence'] ?? 1);
            $newPass = (string)($_POST['pass'] ?? '');
            $applyPreset = !empty($_POST['apply_role_preset']);

            if ($id <= 0 || $nom === '' || $email === '') {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Données invalides.']);
                exit;
            }
            $own = $conn->prepare('SELECT id FROM agent WHERE id = ? AND tenant_id = ? LIMIT 1');
            $own->execute([$id, $tid]);
            if (!$own->fetchColumn()) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'Compte hors de votre tenant.']);
                exit;
            }

            $dup = $conn->prepare('SELECT id FROM agent WHERE email = ? AND id != ? LIMIT 1');
            $dup->execute([$email, $id]);
            if ($dup->fetchColumn()) {
                http_response_code(409);
                echo json_encode(['ok' => false, 'message' => 'Cet e-mail est déjà utilisé par un autre compte.']);
                exit;
            }

            $conn->beginTransaction();
            if ($newPass !== '') {
                if (strlen($newPass) < 6) {
                    $conn->rollBack();
                    http_response_code(422);
                    echo json_encode(['ok' => false, 'message' => 'Le nouveau mot de passe doit contenir au moins 6 caractères.']);
                    exit;
                }
                $upd = $conn->prepare('UPDATE agent SET nom=?, prenom=?, sexe=?, tel=?, email=?, role=?, id_agence=?, pass=? WHERE id=?');
                $upd->execute([$nom, $prenom, $sexe, $tel, $email, $role, $agence, password_hash($newPass, PASSWORD_DEFAULT), $id]);
            } else {
                $upd = $conn->prepare('UPDATE agent SET nom=?, prenom=?, sexe=?, tel=?, email=?, role=?, id_agence=? WHERE id=?');
                $upd->execute([$nom, $prenom, $sexe, $tel, $email, $role, $agence, $id]);
            }

            if ($applyPreset) {
                gp_apply_role_preset($conn, $id, $role);
            }
            $conn->commit();
            echo json_encode(['ok' => true, 'message' => 'Compte mis à jour avec succès.']);
            break;

        case 'delete_account':
            $id = (int)($_POST['id'] ?? 0);
            $tid = gp_tenant_id();
            if ($id <= 0 || $id === $currentUserId) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Vous ne pouvez pas supprimer votre propre compte.']);
                exit;
            }
            $own = $conn->prepare('SELECT id FROM agent WHERE id = ? AND tenant_id = ? LIMIT 1');
            $own->execute([$id, $tid]);
            if (!$own->fetchColumn()) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'Compte hors de votre tenant.']);
                exit;
            }
            $conn->beginTransaction();
            $conn->prepare('DELETE FROM role WHERE code_agent = ?')->execute([$id]);
            $conn->prepare('DELETE FROM agent WHERE id = ? AND tenant_id = ?')->execute([$id, $tid]);
            $conn->commit();
            echo json_encode(['ok' => true, 'message' => 'Compte supprimé.']);
            break;

        case 'save_user_perms':
            $id = (int)($_POST['id'] ?? 0);
            $tid = gp_tenant_id();
            $own = $conn->prepare('SELECT id FROM agent WHERE id = ? AND tenant_id = ? LIMIT 1');
            $own->execute([$id, $tid]);
            if ($id <= 0 || !$own->fetchColumn()) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'Utilisateur introuvable dans votre tenant.']);
                exit;
            }
            gp_save_agent_permissions($conn, $id, gp_extract_perms($_POST, $modules));
            echo json_encode(['ok' => true, 'message' => 'Permissions personnalisées enregistrées.']);
            break;

        case 'create_role':
            if (!gp_plan_allows($conn, gp_tenant_id(), 'custom_roles')) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'La création de rôles personnalisés nécessite le plan Business Pro ou Enterprise.']);
                exit;
            }
            $name  = trim((string)($_POST['name'] ?? ''));
            $desc  = trim((string)($_POST['description'] ?? ''));
            $badge = trim((string)($_POST['badge_class'] ?? 'gp-pill-primary'));
            $allowedBadges = ['gp-pill-primary', 'gp-pill-info', 'gp-pill-success', 'gp-pill-warning', 'gp-pill-danger'];
            if (!in_array($badge, $allowedBadges, true)) $badge = 'gp-pill-primary';

            if ($name === '' || mb_strlen($name) < 2) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Le nom du rôle est obligatoire (min. 2 caractères).']);
                exit;
            }

            $dup = $conn->prepare('SELECT id FROM role_templates WHERE name = ? LIMIT 1');
            $dup->execute([$name]);
            if ($dup->fetchColumn()) {
                http_response_code(409);
                echo json_encode(['ok' => false, 'message' => 'Un rôle portant ce nom existe déjà.']);
                exit;
            }

            $perms = gp_extract_perms($_POST, $modules);
            $ins = $conn->prepare("
                INSERT INTO role_templates
                    (name, description, badge_class, is_system, vehicule, categorie, reservation, client, agence, agent, entretien, devis, contrat, facture, parametre, statistique)
                VALUES
                    (:name, :desc, :badge, 0, :vehicule, :categorie, :reservation, :client, :agence, :agent, :entretien, :devis, :contrat, :facture, :parametre, :statistique)
            ");
            $ins->execute([
                ':name' => $name, ':desc' => $desc, ':badge' => $badge,
                ':vehicule' => $perms['vehicule'], ':categorie' => $perms['categorie'], ':reservation' => $perms['reservation'],
                ':client' => $perms['client'], ':agence' => $perms['agence'], ':agent' => $perms['agent'],
                ':entretien' => $perms['entretien'], ':devis' => $perms['devis'], ':contrat' => $perms['contrat'],
                ':facture' => $perms['facture'], ':parametre' => $perms['parametre'], ':statistique' => $perms['statistique'],
            ]);
            echo json_encode(['ok' => true, 'id' => (int)$conn->lastInsertId(), 'message' => 'Nouveau rôle « ' . $name . ' » créé.']);
            break;

        case 'update_role':
            if (!gp_plan_allows($conn, gp_tenant_id(), 'custom_roles')) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'La personnalisation des rôles nécessite le plan Business Pro ou Enterprise.']);
                exit;
            }
            $id    = (int)($_POST['id'] ?? 0);
            $name  = trim((string)($_POST['name'] ?? ''));
            $desc  = trim((string)($_POST['description'] ?? ''));
            $badge = trim((string)($_POST['badge_class'] ?? 'gp-pill-primary'));
            $syncUsers = !empty($_POST['sync_users']);

            $st = $conn->prepare('SELECT * FROM role_templates WHERE id = ? LIMIT 1');
            $st->execute([$id]);
            $existing = $st->fetch(PDO::FETCH_ASSOC);
            if (!$existing) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'message' => 'Rôle introuvable.']);
                exit;
            }
            if ((int)$existing['is_system'] === 1) {
                $name = $existing['name']; // Protect Super Admin role name
            }

            $perms = gp_extract_perms($_POST, $modules);
            if ((int)$existing['is_system'] === 1) {
                foreach ($modules as $m) $perms[$m] = 'yes';
            }

            $conn->beginTransaction();
            $upd = $conn->prepare("
                UPDATE role_templates SET
                    name=:name, description=:desc, badge_class=:badge,
                    vehicule=:vehicule, categorie=:categorie, reservation=:reservation,
                    client=:client, agence=:agence, agent=:agent, entretien=:entretien,
                    devis=:devis, contrat=:contrat, facture=:facture,
                    parametre=:parametre, statistique=:statistique
                WHERE id=:id
            ");
            $upd->execute([
                ':id' => $id, ':name' => $name, ':desc' => $desc, ':badge' => $badge,
                ':vehicule' => $perms['vehicule'], ':categorie' => $perms['categorie'], ':reservation' => $perms['reservation'],
                ':client' => $perms['client'], ':agence' => $perms['agence'], ':agent' => $perms['agent'],
                ':entretien' => $perms['entretien'], ':devis' => $perms['devis'], ':contrat' => $perms['contrat'],
                ':facture' => $perms['facture'], ':parametre' => $perms['parametre'], ':statistique' => $perms['statistique'],
            ]);

            // If renamed, update existing agents referencing old role name
            if ($existing['name'] !== $name) {
                $conn->prepare('UPDATE agent SET role = ? WHERE role = ?')->execute([$name, $existing['name']]);
            }

            // Optionally sync all existing users with this role to the new permission template
            if ($syncUsers) {
                $uStmt = $conn->prepare('SELECT id FROM agent WHERE role = ?');
                $uStmt->execute([$name]);
                foreach ($uStmt->fetchAll(PDO::FETCH_COLUMN) as $uid) {
                    gp_save_agent_permissions($conn, (int)$uid, $perms);
                }
            }
            $conn->commit();
            echo json_encode(['ok' => true, 'message' => 'Rôle mis à jour' . ($syncUsers ? ' et synchronisé sur les comptes associés.' : '.')]);
            break;

        case 'delete_role':
            if (!gp_plan_allows($conn, gp_tenant_id(), 'custom_roles')) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'La suppression de rôles nécessite le plan Business Pro ou Enterprise.']);
                exit;
            }
            $id = (int)($_POST['id'] ?? 0);
            $st = $conn->prepare('SELECT id, name, is_system FROM role_templates WHERE id = ? LIMIT 1');
            $st->execute([$id]);
            $r = $st->fetch(PDO::FETCH_ASSOC);
            if (!$r) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'message' => 'Rôle introuvable.']);
                exit;
            }
            if ((int)$r['is_system'] === 1) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'message' => 'Impossible de supprimer le rôle système Super Admin.']);
                exit;
            }
            $conn->prepare('DELETE FROM role_templates WHERE id = ?')->execute([$id]);
            echo json_encode(['ok' => true, 'message' => 'Rôle supprimé.']);
            break;

        default:
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'Action inconnue.']);
    }
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
