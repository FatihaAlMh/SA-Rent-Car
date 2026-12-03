<?php
                            $sql ="SELECT * FROM `vehicule`";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id"];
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
                                        $assurance=date("d F, Y", strtotime($row["assurance"]));
                                        $visit_tech=date("d F, Y", strtotime($row["visit_tech"]));
                                        $id_agence=$row["id_agence"];
                                        $id_categorie=$row["id_categorie"];
                                        $date_achat=date("Y-m-d", strtotime($row["date_achat"]));
                                        	?>
				         	<tr>
							<td style="width: 25%;border: 1px solid #ddd;padding: 8px;"><?php echo $matricule; ?></td>
							<td style="width: 25%;border: 1px solid #ddd;padding: 8px;"><?php echo $marque; ?></td>
							<td style="width: 25%;border: 1px solid #ddd;padding: 8px;"><?php echo $modele; ?></td>
							<td style="width: 25%;border: 1px solid #ddd;padding: 8px;"><?php echo $Carburant; ?></td>
							                   
						</tr> 
                                             
                                             
                                     
                                            <?php
				        
                                        
                                   }
                           
          
         
         ?>