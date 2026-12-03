<?php
if (isset($_POST['insert'])) {
    $id = (int)($_GET["id_devis"] ?? 0);
    $tid = (int)($_SESSION['tenant_id'] ?? 1);
    $idplus1 = (int)($LastAutoIncrement_contrat ?? 0) + 1;
    $num_contrat = 'CTR' . date("dmY") . '00' . $idplus1;
    $num_devis = trim((string)($_POST["num_devis"] ?? ''));
    $lieu_livraison = trim((string)($_POST["lieu_livraison"] ?? ''));
    $date_livraison = trim((string)($_POST["date_livraison"] ?? ''));
    $heure_livraison = trim((string)($_POST["heure_livraison"] ?? ''));
    $lieu_reception = trim((string)($_POST["lieu_reception"] ?? ''));
    $date_reception = trim((string)($_POST["date_reception"] ?? ''));
    $heure_reception = trim((string)($_POST["heure_reception"] ?? ''));
    $prix_jour = is_numeric($_POST["prix_jour"] ?? '') ? (float)$_POST["prix_jour"] : 0.0;
    $caution = trim((string)($_POST["caution"] ?? ''));
    $frais_assurance = is_numeric($_POST["frais_assurance"] ?? '') ? (float)$_POST["frais_assurance"] : 0.0;
    $reservoir = trim((string)($_POST["reservoir"] ?? ''));
    $km_depart = (!empty($_POST['km_depart']) && is_numeric($_POST['km_depart'])) ? (int)$_POST['km_depart'] : null;
    $km_retour = (!empty($_POST['km_retour']) && is_numeric($_POST['km_retour'])) ? (int)$_POST['km_retour'] : null;
    $id_conducteursupl = (!empty($_POST['id_conducteursupl']) && (int)$_POST['id_conducteursupl'] > 0) ? (int)$_POST['id_conducteursupl'] : null;
    $mode_reglm = trim((string)($_POST["mode_reglm"] ?? ''));
    $condiction_reglm = trim((string)($_POST["condiction_reglm"] ?? ''));
    $date_echeance = trim((string)($_POST["date_echeance"] ?? ''));
    $prix_avance = is_numeric($_POST["prix_avance"] ?? '') ? (float)$_POST["prix_avance"] : 0.0;
    $note_compl = trim((string)($_POST["note_compl"] ?? ''));
    $dateinsert = date("Y-m-d");

    $id_client2 = !empty($_POST["id_client2"]) ? (int)$_POST["id_client2"] : (int)($_POST["id_client"] ?? 0);
    $id_vehicule2 = !empty($_POST["id_vehicule2"]) ? (int)$_POST["id_vehicule2"] : (int)($_POST["id_vehicule"] ?? 0);
    $id_agence2 = !empty($_POST["id_agence2"]) ? (int)$_POST["id_agence2"] : (int)($_POST["id_agence"] ?? 0);

    $rawDocs = $_POST['documents_car'] ?? [];
    $documents_car = is_array($rawDocs) ? implode(',', $rawDocs) : (string)$rawDocs;
    $rawOpts = $_POST['option_car'] ?? [];
    $option_car = is_array($rawOpts) ? implode(',', $rawOpts) : (string)$rawOpts;

    if ($id_client2 <= 0 || $id_vehicule2 <= 0 || $id_agence2 <= 0 || $date_livraison === '' || $date_reception === '') {
        include('function/alerts/danger_insert.php');
    } else {
        $sql = "INSERT INTO `contrat`(`num_contrat`, `num_devis`,`lieu_livraison`, `date_livraison`,`heure_livraison`,
         `lieu_reception`, `date_reception`, `heure_reception`, `prix_jour`, `caution`,
          `frais_assurance`, `reservoir`, `km_depart`, `km_retour`, `id_conducteursupl`,
         `mode_reglm`, `condiction_reglm`, `date_echeance`,`prix_avance`, `note_compl`,
         `id_client`, `id_vehicule`, `id_agence`, `dateinsert`,`documents_car`, `option_car`)
         VALUES (:num_contrat, :num_devis, :lieu_livraison, :date_livraison, :heure_livraison,
         :lieu_reception, :date_reception, :heure_reception, :prix_jour, :caution,
          :frais_assurance, :reservoir, :km_depart, :km_retour, :id_conducteursupl,
         :mode_reglm, :condiction_reglm, :date_echeance,:prix_avance, :note_compl,
         :id_client, :id_vehicule, :id_agence, :dateinsert, :documents_car, :option_car)";

        try {
            $statement = $conn->prepare($sql);
            $statement->bindValue(":num_contrat", $num_contrat);
            $statement->bindValue(":num_devis", $num_devis);
            $statement->bindValue(":lieu_livraison", $lieu_livraison);
            $statement->bindValue(":date_livraison", $date_livraison);
            $statement->bindValue(":heure_livraison", $heure_livraison);
            $statement->bindValue(":lieu_reception", $lieu_reception);
            $statement->bindValue(":date_reception", $date_reception);
            $statement->bindValue(":heure_reception", $heure_reception);
            $statement->bindValue(":prix_jour", (string)$prix_jour);
            $statement->bindValue(":caution", $caution);
            $statement->bindValue(":frais_assurance", (string)$frais_assurance);
            $statement->bindValue(":reservoir", $reservoir);
            $statement->bindValue(":km_depart", $km_depart, $km_depart === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $statement->bindValue(":km_retour", $km_retour, $km_retour === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $statement->bindValue(":id_conducteursupl", $id_conducteursupl, $id_conducteursupl === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $statement->bindValue(":mode_reglm", $mode_reglm);
            $statement->bindValue(":condiction_reglm", $condiction_reglm);
            $statement->bindValue(":date_echeance", $date_echeance);
            $statement->bindValue(":prix_avance", (string)$prix_avance);
            $statement->bindValue(":note_compl", $note_compl);
            $statement->bindValue(":id_client", $id_client2, PDO::PARAM_INT);
            $statement->bindValue(":id_vehicule", $id_vehicule2, PDO::PARAM_INT);
            $statement->bindValue(":id_agence", $id_agence2, PDO::PARAM_INT);
            $statement->bindValue(":dateinsert", $dateinsert);
            $statement->bindValue(":documents_car", $documents_car);
            $statement->bindValue(":option_car", $option_car);

            if ($count = $statement->execute()) {
                $sql2 = "UPDATE `devis` SET `num_contrat`=:num_contrat WHERE `id` = :id AND `tenant_id` = :tid";
                $statement2 = $conn->prepare($sql2);
                $statement2->bindValue(":num_contrat", $num_contrat);
                $statement2->bindValue(":id", $id, PDO::PARAM_INT);
                $statement2->bindValue(":tid", $tid, PDO::PARAM_INT);

                if ($count = $statement2->execute()) {
                    ?>
                    <script>window.location.href = <?php echo json_encode('details_contrats.php?num_contrat=' . urlencode($num_contrat)); ?>;</script>
                    <?php
                } else {
                    include('function/alerts/danger_insert.php');
                }
            } else {
                include('function/alerts/danger_insert.php');
            }
        } catch (Throwable $e) {
            include('function/alerts/danger_insert.php');
        }
    }
}
?>

<script>
function removealert() {
  var el = document.getElementById("alertbox");
  if (el) el.style.display = "none";
}
</script>