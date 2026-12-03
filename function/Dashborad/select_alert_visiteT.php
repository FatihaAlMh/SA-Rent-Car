<?php
        
                          
                           $dayToday=date("Y-m-d");
                          
                            $sql = "SELECT * FROM vehicule WHERE TIMESTAMPDIFF(MONTH,'$dayToday',`visit_tech`)<'$alert_assur_visite'";
                            $data=mysqli_query($bdd,$sql);
                            if (mysqli_num_rows($data) > 0)
                            {
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id_car_alert_visiteTech= $row["id"];
                                        $matricule= $row["matricule"];
                                        $marque=$row["marque"];
                                        $modele=$row["modele"];
                                        $Carburant=$row["Carburant"];
                                        $num_chas=$row["num_chas"];
                                        $km_compteur=$row["km_compteur"];
                                        $nbr_porte_vehicule=$row["nbr_porte_vehicule"];
                                        $prix_achat=$row["prix_achat"];
                                        $couleur=$row["couleur"];
                                        $prix_jour=$row["prix_jour"];
                                        $date_achat=date("d F, Y", strtotime($row["date_achat"]));
                                        $assurance=strftime('%d %B %Y', strtotime($row["assurance"]));
                                        $visit_tech=strftime('%d %B %Y', strtotime($row["visit_tech"]));
                                        $vidange=$row["vidange"];
                                        $chaine_distr=$row["chaine_distr"];
                                         
                                        
                                        ?>
                                        <a href="list_car.php?id_car=<?php echo $id_car_alert_visiteTech; ?>"><?php echo $marque.' '.$modele.' ['.$matricule.'] ~~ '.$Carburant.' - ['.$visit_tech.']';  ?></a>
                                        
                                        <?php
                                        
                                   }
                                  
                            }
                            
                         
                          
                            
                            
                           
                            
            
         
                                        
                                   
                           

                             
                             
          
         
         ?>