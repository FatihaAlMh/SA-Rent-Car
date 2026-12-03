<?php
require_once __DIR__ . '/function/security.php';
gp_start_session();

if (!empty($_SESSION['saas_owner_id'])) {
    unset($_SESSION['id_Gbutkm'], $_SESSION['tenant_id'], $_SESSION['saas_impersonating']);
    header('Location: saas_dashboard.php');
    exit;
}
header('Location: login.php');
exit;
