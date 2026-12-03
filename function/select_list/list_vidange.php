<?php
setlocale(LC_ALL, 'fr_FR.utf8');
if(isset($_GET["id_car"])) 
{
         $id_car_alert_vidange=$_GET["id_car"];
         $sql ="SELECT `id`, UPPER(`matricule`) as matricule, `marque`, `modele`, `Carburant`, `num_chas`, `date_achat`,
         `assurance`, `visit_tech`, `vidange`, `chaine_distr`, `km_compteur`, `nbr_porte_vehicule`, `prix_achat`, `couleur`,
         `prix_jour`, `id_agence`, `id_categorie`, `image`,(`vidange`-`km_compteur`)AS rest FROM `vehicule` WHERE tenant_id='".(int)($_SESSION['tenant_id']??1)."' AND id='$id_car_alert_vidange'";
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
                                        $vidange=$row["vidange"];
                                        $chaine_distr=$row["chaine_distr"];
                                        $prix_jour=$row["prix_jour"];
                                        $id_agence=$row["id_agence"];
                                        $id_categorie=$row["id_categorie"];
                                        $rest=$row["rest"];
                                        $date_achat=date("Y-m-d", strtotime($row["date_achat"]));
                                        
                                        	?>
				         <tr>
				         <td style="font-weight: bold;"><?php echo $marque.'-'.$modele.' ~~ ' .$matricule; ?></td>
				         <td><?php echo $km_compteur; ?></td>
				         <td><?php echo $vidange. ' KM'; ?></td>
				         <td><?php echo $rest. ' KM'; ?></td>
                                             <td>
                                          
                                             <?php
                                             if($rest<= $alert_vidange)
                                             {
                                               echo '<span class="badge badge-danger">Urgence</span>';     
                                             }
                                             else
                                             {
                                                  echo '<span class="badge badge-success">Good</span>';       
                                             }
                                             ?>
                                             
                                             </td>
                                            
				    
				        <td>
						<div class="btn-group btn-group-sm">
							<button type="button" class="btn btn-info" title="Modifier" data-toggle="modal" data-target="#basicModal" data-tooltip="tooltip" data-id="<?php echo $id;?>" data-compteur="<?php echo $km_compteur;?>" data-vidange="<?php echo $vidange;?>">
								<i class="icon-edit1"></i>
							</button>
							
						</div>
					</td>
				         </tr>
                                             
                                             
                                     
                                            <?php
				        
                                        
                                   }
                           
         
         
}



else
{
         $sql ="SELECT `id`, UPPER(`matricule`) as matricule, `marque`, `modele`, `Carburant`, `num_chas`, `date_achat`,
         `assurance`, `visit_tech`, `vidange`, `chaine_distr`, `km_compteur`, `nbr_porte_vehicule`, `prix_achat`, `couleur`,
         `prix_jour`, `id_agence`, `id_categorie`, `image`,(`vidange`-`km_compteur`)AS rest FROM `vehicule` WHERE tenant_id='".(int)($_SESSION['tenant_id']??1)."'";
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
                                        $vidange=$row["vidange"];
                                        $chaine_distr=$row["chaine_distr"];
                                        $prix_jour=$row["prix_jour"];
                                        $id_agence=$row["id_agence"];
                                        $id_categorie=$row["id_categorie"];
                                        $rest=$row["rest"];
                                        $date_achat=date("Y-m-d", strtotime($row["date_achat"]));
                                        
                                        	?>
				         <tr>
				         <td style="font-weight: bold;"><?php echo $marque.'-'.$modele.' ~~ ' .$matricule; ?></td>
				         <td><?php echo $km_compteur; ?></td>
				         <td><?php echo $vidange. ' KM'; ?></td>
				         <td><?php echo $rest. ' KM'; ?></td>
                                             <td>
                                          
                                             <?php
                                             if($rest<= $alert_vidange)
                                             {
                                               echo '<span class="badge badge-danger">Urgence</span>';     
                                             }
                                             else
                                             {
                                                  echo '<span class="badge badge-success">Good</span>';       
                                             }
                                             ?>
                                             
                                             </td>
                                            
				    
				        <td>
						<div class="btn-group btn-group-sm">
							<button type="button" class="btn btn-info" title="Modifier" data-toggle="modal" data-target="#basicModal" data-tooltip="tooltip" data-id="<?php echo $id;?>" data-compteur="<?php echo $km_compteur;?>" data-vidange="<?php echo $vidange;?>">
								<i class="icon-edit1"></i>
							</button>
							
						</div>
					</td>
				         </tr>
                                             
                                             
                                     
                                            <?php
				        
                                        
                                   }
}
                           
          
         
         ?>