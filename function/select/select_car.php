<?php
setlocale(LC_ALL, 'fr_FR.utf8');
         if(isset($_GET["idcar"]))
                  {
                          
                           
                            try {
                                $__vCols = $conn->query("SHOW COLUMNS FROM `vehicule`")->fetchAll(PDO::FETCH_COLUMN);
                                if (!in_array('etat_achat', $__vCols, true)) {
                                    $conn->exec("ALTER TABLE `vehicule` ADD COLUMN `etat_achat` VARCHAR(40) NULL DEFAULT 'Neuve (Maison)' AFTER `etat_car`");
                                }
                                if (!in_array('montant_traite', $__vCols, true)) {
                                    $conn->exec("ALTER TABLE `vehicule` ADD COLUMN `montant_traite` DECIMAL(13,2) NULL DEFAULT 0.00 AFTER `mois_rester`");
                                }
                            } catch (Throwable $e) {}

                            $idcar = $_GET["idcar"];
                            $sql = "SELECT v.id,UPPER(v.matricule) as matricule,v.marque,v.marque as marque_car,v.modele,v.Carburant as Carburant_car,v.num_chas,v.date_achat,v.assurance,v.visit_tech,v.vidange,v.chaine_distr,v.km_compteur,
                            v.nbr_porte_vehicule,v.prix_achat,v.couleur,v.prix_jour,v.cartegrise,v.vignette,v.autorisation,v.montant_avance_achat,v.mois_rester,v.montant_traite,v.date_traite,v.etat_car,v.etat_achat,v.code_doc,
                            v.id_agence,an.ville AS nom_agence,v.id_categorie,g.categorie AS nom_catg,
                            v.image FROM vehicule v, categorie g, agence an WHERE
                            v.id_agence=an.id AND v.id_categorie=g.id AND v.id='$idcar'";
                            $data=mysqli_query($bdd,$sql);
                            if (mysqli_num_rows($data) > 0)
                            {
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id_vehicule= $row["id"];
                                        $matricule= $row["matricule"];
                                        $marque=$row["marque"];
                                        $marque_car=$row["marque_car"];
                                        $modele=$row["modele"];
                                        $Carburant=$row["Carburant"];
                                        $Carburant_car=$row["Carburant_car"];
                                        $num_chas=$row["num_chas"];
                                        $km_compteur=$row["km_compteur"];
                                        $nbr_porte_vehicule=$row["nbr_porte_vehicule"];
                                        $prix_achat=$row["prix_achat"];
                                        $couleur=$row["couleur"];
                                        $prix_jour=$row["prix_jour"];
                                        $id_agence=$row["id_agence"];
                                        $id_agence_car=$row["id_agence"];
                                        $id_categorie=$row["id_categorie"];
                                        $id_categorie_car=$row["id_categorie"];
                                        $date_achat=$row["date_achat"];
                                        $image=$row["image"];
                                        $nom_agence=$row["nom_agence"];
                                        $nom_catg=$row["nom_catg"];
                                        $assurance=$row["assurance"];
                                        $visit_tech=$row["visit_tech"];
                                        $vidange=$row["vidange"];
                                        $chaine_distr=$row["chaine_distr"];
                                        
                                        $cartegrise=$row["cartegrise"];
                                        $vignette=$row["vignette"];
                                        $autorisation=$row["autorisation"];
                                        $montant_avance_achat=$row["montant_avance_achat"];
                                        $mois_rester=$row["mois_rester"];
                                        $montant_traite=$row["montant_traite"] ?? '0.00';
                                        $date_traite=$row["date_traite"];
                                        $etat_car=$row["etat_car"];
                                        $etat_achat=$row["etat_achat"] ?? 'Neuve (Maison)';
                                        $code_doc=$row["code_doc"];
                                        
                                   }
                                  
                            }
                            else
                            {
                                 echo"<script>window.open('error2.php', '_self');</script>  ";   
                            }
                         
                          
                            
                            
                           
                            
                  }
         else
                  {
                           
                           echo"<script>window.open('error2.php', '_self');</script>  ";
                  }
                  
                  
                                        
                                   
                           

                             
                             
          
         
         ?>