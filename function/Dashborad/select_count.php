<?php
$__tid = !empty($_SESSION['tenant_id']) ? (int)$_SESSION['tenant_id'] : 1;
$dayToday = date("Y-m-d");
$__alVid = (int)($alert_vidange ?? 1000);
$__alCh  = (int)($alert_chained ?? 1000);
$__alAss = max(1, (int)($alert_assur_visite ?? 1));

$count_reservation   = (int)$conn->query("SELECT COUNT(*) FROM contrat WHERE tenant_id = {$__tid}")->fetchColumn();
$count_client        = (int)$conn->query("SELECT COUNT(*) FROM client WHERE tenant_id = {$__tid}")->fetchColumn();
$count_car           = (int)$conn->query("SELECT COUNT(*) FROM vehicule WHERE tenant_id = {$__tid} AND etat_car = 'Park'")->fetchColumn();
$count_agent         = (int)$conn->query("SELECT COUNT(*) FROM agent WHERE tenant_id = {$__tid} AND role NOT LIKE 'Manager d''entreprise'")->fetchColumn();
$count_agence        = (int)$conn->query("SELECT COUNT(*) FROM agence WHERE tenant_id = {$__tid}")->fetchColumn();
$count_alert_vidange = (int)$conn->query("SELECT COUNT(*) FROM vehicule WHERE tenant_id = {$__tid} AND vidange > 0 AND (vidange - km_compteur) <= {$__alVid}")->fetchColumn();
$count_alert_chaineD = (int)$conn->query("SELECT COUNT(*) FROM vehicule WHERE tenant_id = {$__tid} AND chaine_distr > 0 AND (chaine_distr - km_compteur) <= {$__alCh}")->fetchColumn();
$count_alert_assurance = (int)$conn->query("SELECT COUNT(*) FROM vehicule WHERE tenant_id = {$__tid} AND assurance IS NOT NULL AND assurance != '0000-00-00' AND TIMESTAMPDIFF(MONTH, '{$dayToday}', assurance) < {$__alAss}")->fetchColumn();
$count_alert_visitT  = (int)$conn->query("SELECT COUNT(*) FROM vehicule WHERE tenant_id = {$__tid} AND visit_tech IS NOT NULL AND visit_tech != '0000-00-00' AND TIMESTAMPDIFF(MONTH, '{$dayToday}', visit_tech) < {$__alAss}")->fetchColumn();
$count_alert_autori  = (int)$conn->query("SELECT COUNT(*) FROM vehicule WHERE tenant_id = {$__tid} AND autorisation IS NOT NULL AND autorisation != '0000-00-00' AND TIMESTAMPDIFF(MONTH, '{$dayToday}', autorisation) < {$__alAss}")->fetchColumn();
$count_countcontrat  = (int)$conn->query("SELECT COUNT(*) FROM contrat WHERE tenant_id = {$__tid} AND date_reception > CURRENT_DATE()")->fetchColumn();
$count_alert_total   = $count_alert_vidange + $count_alert_chaineD + $count_alert_assurance + $count_alert_visitT + $count_alert_autori;
