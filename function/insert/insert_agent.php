<?php
if (isset($_POST['insert'])) {
    require_once dirname(__DIR__) . '/saas.php';
    require_once dirname(__DIR__) . '/rbac.php';

    $__uQuota = gp_check_quota($conn, gp_tenant_id(), 'users');
    if (!$__uQuota['ok']) {
        echo '<div class="alert alert-danger m-3" role="alert"><i class="fa-solid fa-lock mr-2"></i>' . htmlspecialchars($__uQuota['message'], ENT_QUOTES, 'UTF-8') . '</div>';
        return;
    }

    $nom    = trim((string)($_POST['nom'] ?? ''));
    $prenom = trim((string)($_POST['prenom'] ?? ''));
    $sexe   = trim((string)($_POST['sexe'] ?? 'Homme'));
    $tel    = trim((string)($_POST['tel'] ?? ''));
    $email  = trim((string)($_POST['email'] ?? ''));
    $pass   = password_hash((string)($_POST['pass'] ?? ''), PASSWORD_DEFAULT);
    $role   = trim((string)($_POST['type'] ?? 'Agent de comptoir'));
    $agence = (int)($_POST['agence'] ?? 1);

    $sql = "INSERT INTO `agent`(`nom`, `prenom`, `sexe`, `tel`, `email`, `pass`, `role`, `id_agence`)
            VALUES (:nom, :prenom, :sexe, :tel, :email, :pass, :role, :agence)";
    $statement = $conn->prepare($sql);
    $statement->bindValue(':nom', $nom);
    $statement->bindValue(':prenom', $prenom);
    $statement->bindValue(':sexe', $sexe);
    $statement->bindValue(':tel', $tel);
    $statement->bindValue(':email', $email);
    $statement->bindValue(':pass', $pass);
    $statement->bindValue(':role', $role);
    $statement->bindValue(':agence', $agence);

    if ($statement->execute()) {
        $code_agent = (int)$conn->lastInsertId();
        gp_apply_role_preset($conn, $code_agent, $role);
        echo '<script>window.location.href = "list_agent.php";</script>';
    } else {
        include('function/alerts/danger_insert.php');
    }
}
?>
<script>
function removealert() {
    var el = document.getElementById("alertbox");
    if (el) el.style.display = "none";
}
</script>
