<?php
if(isset($_POST['enregister']))
{
            
            $id=$_GET["idcar"];
            $matricule= $_POST["matricule"];
            $marque=$_POST["marque"];
            $modele=$_POST["modele"];
            $Carburant=$_POST["Carburant"];
            $km_compteur=$_POST["km_compteur"];
            $nbr_porte_vehicule=$_POST["nbr_porte_vehicule"];
            if (!empty($_POST['num_chas'])) {$num_chas=$_POST["num_chas"];} else {$num_chas = null;}
            if (!empty($_POST['date_achat'])) {$date_achat=$_POST["date_achat"];} else {$date_achat = null;} 
            $couleur=$_POST["couleur"];
            $prix_jour=$_POST["prix_jour"];
            $id_agence=$_POST["id_agence"];
            $id_categorie=$_POST["id_categorie"];
            $date_achat=$_POST["date_achat"]; 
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
            $prix_achat=$_POST["prix_achat"];
            $code_doc=$_GET["v"] ?? '';
            $file_img=$_FILES['image']['name'] ?? '';
            
            $redirect=$_GET["idcar"];

            try {
                $__vCols = $conn->query("SHOW COLUMNS FROM `vehicule`")->fetchAll(PDO::FETCH_COLUMN);
                if (!in_array('etat_achat', $__vCols, true)) {
                    $conn->exec("ALTER TABLE `vehicule` ADD COLUMN `etat_achat` VARCHAR(40) NULL DEFAULT 'Neuve (Maison)' AFTER `etat_car`");
                }
                if (!in_array('montant_traite', $__vCols, true)) {
                    $conn->exec("ALTER TABLE `vehicule` ADD COLUMN `montant_traite` DECIMAL(13,2) NULL DEFAULT 0.00 AFTER `mois_rester`");
                }
            } catch (Throwable $e) {}
            
    // update avec image  
    if(!empty($file_img))
    {
        $folder ="image/car/"; 

            $image = $_FILES['image']['name']; 
            
            $path = $folder.$image ; 
            
            $target_file=$folder.basename($_FILES["image"]["name"]);
            
            
            $imageFileType=pathinfo($target_file,PATHINFO_EXTENSION);
            
            
            $allowed=array('jpeg','png' ,'jpg'); $filename=$_FILES['image']['name']; 
            
            $ext=pathinfo($filename, PATHINFO_EXTENSION);
            
            
            
           
            
            if(move_uploaded_file( $_FILES['image'] ['tmp_name'], $path))
                    {
                      
                      $sql = "UPDATE `vehicule` SET `matricule`=:matricule,`marque`=:marque,`modele`=:modele,
                      `Carburant`=:Carburant,`num_chas`=:num_chas,`date_achat`=:date_achat,
                      `assurance`=:assurance,`visit_tech`=:visit_tech,`cartegrise`=:cartegrise, `vignette`=:vignette, `autorisation`=:autorisation,`vidange`=:vidange,`chaine_distr`=:chaine_distr,
                      `km_compteur`=:km_compteur,`nbr_porte_vehicule`=:nbr_porte_vehicule,`prix_achat`=:prix_achat,`montant_avance_achat`=:montant_avance_achat, `mois_rester`=:mois_rester, `montant_traite`=:montant_traite,
                      `date_traite`=:date_traite,`couleur`=:couleur,`prix_jour`=:prix_jour,`id_agence`=:id_agence,`id_categorie`=:id_categorie,`image`=:image,
                      `etat_car`=:etat_car,`etat_achat`=:etat_achat WHERE `id` = :id";
                      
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
                        $statement->bindValue(":id", $id);
 
                          if ($count = $statement->execute())
                                      {
                                        
                                         echo "<script>location.href = 'details_car.php?idcar=$id';</script>";
                          
                                      
                                      }
                        
                          else
                                      {
                                                  
                                          include('function/alerts/danger_insert.php');
                                      }

                      
                    
            
                    
      
    }
    }
    
    //update sans image 
    else
    {
    
    $sql = "UPDATE `vehicule` SET `matricule`=:matricule,`marque`=:marque,`modele`=:modele,
    `Carburant`=:Carburant,`num_chas`=:num_chas,`date_achat`=:date_achat,
    `assurance`=:assurance,`visit_tech`=:visit_tech,`cartegrise`=:cartegrise, `vignette`=:vignette, `autorisation`=:autorisation,`vidange`=:vidange,`chaine_distr`=:chaine_distr,
    `km_compteur`=:km_compteur,`nbr_porte_vehicule`=:nbr_porte_vehicule,`prix_achat`=:prix_achat,`montant_avance_achat`=:montant_avance_achat, `mois_rester`=:mois_rester, `montant_traite`=:montant_traite,
    `date_traite`=:date_traite,`couleur`=:couleur,`prix_jour`=:prix_jour,`id_agence`=:id_agence,`id_categorie`=:id_categorie,
    `etat_car`=:etat_car,`etat_achat`=:etat_achat WHERE `id` = :id";
                        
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
                        $statement->bindValue(":cartegrise", $cartegrise);
                        $statement->bindValue(":vignette", $vignette);
                        $statement->bindValue(":autorisation", $autorisation);
                        $statement->bindValue(":montant_avance_achat", $montant_avance_achat);
                        $statement->bindValue(":mois_rester", $mois_rester);
                        $statement->bindValue(":montant_traite", $montant_traite);
                        $statement->bindValue(":date_traite", $date_traite);
                        $statement->bindValue(":etat_car", $etat_voiture);
                        $statement->bindValue(":etat_achat", $etat_achat);
                        $statement->bindValue(":id", $id);
 
                        if ($count = $statement->execute())
                        {
                            echo "<script>location.href = 'details_car.php?idcar=$id';</script>";
                          
                            
                            
                        }
          
            else
                        {
                                    
                            include('function/alerts/danger_insert.php');
                        }

    
    
    }
}


  
?>











