<?php
if (isset($_POST['insert'])) {
            require_once dirname(__DIR__) . '/saas.php';
            $__carQuota = gp_check_quota($conn, gp_tenant_id(), 'vehicles');
            if (!$__carQuota['ok']) {
                echo '<div class="alert alert-danger m-3" role="alert"><i class="fa-solid fa-lock mr-2"></i>' . htmlspecialchars($__carQuota['message'], ENT_QUOTES, 'UTF-8') . '</div>';
                return;
            }
            include_once('function/Last_id/last_id_car.php');
            
            $matricule= $_POST["matricule"];
            $marque=$_POST["marque"];
            $modele=$_POST["modele"];
            $Carburant=$_POST["Carburant"];
            if (!empty($_POST['num_chas'])) {$num_chas=$_POST["num_chas"];} else {$num_chas = null;}
            $km_compteur=$_POST["km_compteur"];
            $nbr_porte_vehicule=$_POST["nbr_porte_vehicule"];
            $prix_achat=$_POST["prix_achat"];
            $couleur=$_POST["couleur"];
            $prix_jour=$_POST["prix_jour"];
            $id_agence=$_POST["id_agence"];
            $id_categorie=$_POST["id_categorie"];
            if (!empty($_POST['date_achat'])) {$date_achat=$_POST["date_achat"];} else {$date_achat = null;} 
            $assurance=$_POST["assurance"]; 
            $visit_tech=$_POST["visit_tech"]; 
            $vidange=$_POST["vidange"];
            $chaine_distr=$_POST["chaine_distr"];
            $etat_voiture=$_POST["etat_voiture"] ?? 'Park';
            $etat_achat=$_POST["etat_achat"] ?? 'Neuve (Maison)';
            $cartegrise=$_POST["cartegrise"];
            $vignette=$_POST["vignette"];
            $autorisation=$_POST["autorisation"];
            $montant_avance_achat=$_POST["montant_avance_achat"];
            $mois_rester=$_POST["mois_rester"];
            $montant_traite=(float)($_POST["montant_mois_rester"] ?? 0);
            $date_traite=$_POST["date_traite"];
            $code_doc=$_GET["v"] ?? '';
            $redirect=$LastAutoIncrement_vehicule;

            // Ensure etat_achat & montant_traite columns exist (idempotent)
            try {
                $__vCols = $conn->query("SHOW COLUMNS FROM `vehicule`")->fetchAll(PDO::FETCH_COLUMN);
                if (!in_array('etat_achat', $__vCols, true)) {
                    $conn->exec("ALTER TABLE `vehicule` ADD COLUMN `etat_achat` VARCHAR(40) NULL DEFAULT 'Neuve (Maison)' AFTER `etat_car`");
                }
                if (!in_array('montant_traite', $__vCols, true)) {
                    $conn->exec("ALTER TABLE `vehicule` ADD COLUMN `montant_traite` DECIMAL(13,2) NULL DEFAULT 0.00 AFTER `mois_rester`");
                }
            } catch (Throwable $e) {}
            
             
    
            require_once dirname(__DIR__) . '/media.php';
            $__imgTmp = $_FILES['image']['tmp_name'] ?? '';
            $__imgCheck = gp_media_validate_image($__imgTmp);
            if (!$__imgCheck['ok']) {
                echo '<div class="alert alert-danger m-3" role="alert"><i class="fa-solid fa-shield-halved mr-2"></i>' . htmlspecialchars($__imgCheck['error'], ENT_QUOTES, 'UTF-8') . '</div>';
                return;
            }
            $image = 'db:' . substr($__imgCheck['sha256'], 0, 12) . '.' . $__imgCheck['ext'];
            if (true)
                    {
                       
                        
            $sql = "INSERT INTO `vehicule`(`matricule`, `marque`, `modele`, `Carburant`, `num_chas`, `date_achat`, 
            `assurance`, `visit_tech`, `cartegrise`, `vignette`, `autorisation`, `vidange`, `chaine_distr`, `km_compteur`,
            `nbr_porte_vehicule`, `prix_achat`, `montant_avance_achat`, `mois_rester`, `montant_traite`,
             `date_traite`, `couleur`, `prix_jour`, `id_agence`, `id_categorie`, `image`, `etat_car`, `etat_achat`, `code_doc`) 
             VALUES (:matricule, :marque, :modele, :Carburant, :num_chas, :date_achat, 
            :assurance, :visit_tech, :cartegrise, :vignette, :autorisation, :vidange, :chaine_distr, :km_compteur,
            :nbr_porte_vehicule, :prix_achat, :montant_avance_achat, :mois_rester, :montant_traite,
             :date_traite, :couleur, :prix_jour, :id_agence, :id_categorie, :image, :etat_car, :etat_achat, :code_doc)";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":matricule", $matricule);
            $statement->bindValue(":marque", $marque);
            $statement->bindValue(":modele", $modele);
            $statement->bindValue(":Carburant", $Carburant);
            $statement->bindValue(":num_chas", $num_chas);
            $statement->bindValue(":date_achat", $date_achat);
            $statement->bindValue(":assurance", $assurance);
            $statement->bindValue(":visit_tech", $visit_tech);
            $statement->bindValue(":vidange", $vidange);
            $statement->bindValue(":chaine_distr", $chaine_distr);
            $statement->bindValue(":km_compteur", $km_compteur);
            $statement->bindValue(":nbr_porte_vehicule", $nbr_porte_vehicule);
            $statement->bindValue(":prix_achat", $prix_achat);
            $statement->bindValue(":couleur", $couleur);
            $statement->bindValue(":prix_jour", $prix_jour);
            $statement->bindValue(":id_agence", $id_agence);
            $statement->bindValue(":id_categorie", $id_categorie);
            $statement->bindValue(":image", $image);
            $statement->bindValue(":cartegrise", $cartegrise);
            $statement->bindValue(":vignette", $vignette);
            $statement->bindValue(":autorisation", $autorisation);
            $statement->bindValue(":montant_avance_achat", $montant_avance_achat);
            $statement->bindValue(":mois_rester", $mois_rester);
            $statement->bindValue(":montant_traite", $montant_traite);
            $statement->bindValue(":date_traite", $date_traite);
            $statement->bindValue(":etat_car", $etat_voiture);
            $statement->bindValue(":etat_achat", $etat_achat);
            $statement->bindValue(":code_doc", $code_doc);
             
            
            
            if ($count = $statement->execute())
                        {
                            $__newCarId = (int)$conn->lastInsertId();
                            if ($__newCarId > 0) {
                                gp_save_vehicle_photo_db($conn, gp_tenant_id(), $__newCarId, $__imgTmp);
                                $redirect = $__newCarId;
                            }
                            ?>
                            <script>window.location.href ="details_car.php?idcar=<?php echo $redirect; ?>";</script> 
                            
                            <?php
                            
                        }
          
            else
                        {
                                    
                            include('function/alerts/danger_insert.php');
                        }
                        
                    
                        
                    }
}
?>

<script>
function removealert() {
  document.getElementById("alertbox").style.display = "none";
}
</script>