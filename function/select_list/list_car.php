<?php
setlocale(LC_ALL, 'fr_FR.utf8');
    if(isset($_GET["id_car"])) 
{
         $id_car_alert_assur_vTCH=$_GET["id_car"];
	$sql ="SELECT `id`, UPPER(`matricule`) as matricule, `marque`, `modele`, `Carburant`, `num_chas`,
	`date_achat`, `assurance`, `visit_tech`, `cartegrise`, `vignette`, `autorisation`, `vidange`,
	`chaine_distr`, `km_compteur`, `nbr_porte_vehicule`, `prix_achat`, `montant_avance_achat`, `mois_rester`,
	`date_traite`, `couleur`, `prix_jour`, `id_agence`, `id_categorie`, `image`, `etat_car`, `code_doc` FROM `vehicule` WHERE tenant_id='".(int)($_SESSION['tenant_id']??1)."' AND id='$id_car_alert_assur_vTCH'";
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
                                        $assurance=$row["assurance"];
                                        $visit_tech=$row["visit_tech"];
                                        $id_agence=$row["id_agence"];
                                        $id_categorie=$row["id_categorie"];
                                        $date_achat=$row["date_achat"];
                                        $cartegrise=$row["cartegrise"];
                                        $vignette=$row["vignette"];
                                        $autorisation=$row["autorisation"];
                                        $montant_avance_achat=$row["montant_avance_achat"];
                                        $mois_rester=$row["mois_rester"];
                                        $date_traite=$row["date_traite"];
                                        $etat_car=$row["etat_car"];
                                        $code_doc=$row["code_doc"];
                                        
                                      
                                        	?>
				         <tr>
				         <td style="font-weight: bold;"><?php echo $matricule;?></td>
				         <td><?php echo $marque; ?></td>
				         <td><?php echo $modele; ?></td>
				         <td><?php echo $Carburant; ?></td>
                                             <td><span class="badge" style="width: 40%;height: 20px; background-color: <?php echo $couleur; ?>;">
					</span></td>
				         <td><?php echo $prix_jour.' ' .$devis; ?></td>
				         <td>
				              <?php if($etat_car=="reparation")
									    {?>
									<span class="badge badge-danger badge-pill">Reparation</span>
									<?php } 
									else if($etat_car=="vendu")
									{
									?>
									<span class="badge badge-danger badge-pill">Vendu</span>
									<?php } 
									else if($etat_car=="Reforme")
									{
									?>
									<span class="badge badge-danger badge-pill">Reforme</span>
									<?php } 
									else
									{
									    ?>
									   <span class="badge badge-success badge-pill">Parc</span> 
									<?php }?>
				         </td>
				         <td>
                            
                            <form method="POST" enctype="multipart/form-data" name="myForm" action="?idcar=<?php echo $id;?>" > 
				         	<div class="btn-group btn-group-sm">
                                                               <button onclick="window.location.href='details_car.php?idcar=<?php echo $id;?>'" type="button" class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="DÉTAILS">
                                                               <i class="icon-eye"></i>
                                                               </button>
				         		<button onclick="window.location.href='edit_car.php?idcar=<?php echo $id;?>&idfolder=<?php echo $code_doc; ?>';" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
				         			<i class="icon-edit1"></i>
				         		</button>
				         		<button name="delete" type="submit" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Supprimer" onclick="return window.confirm('Etes-vous sûr de vouloir supprimer ?');">
                                                               <i class="icon-cancel"></i>
                                                               </button>
                                                               
                                                               <button type="button" class="btn btn-secondary" title="Assurance" data-toggle="modal" data-target="#basicModal"  data-tooltip="tooltip"  data-id="<?php echo $id;?>" data-assurancefin="<?php echo $assurance;?>">
								<i class="fa fa-shield"></i>
							</button>
                                                               <button type="button" class="btn btn-success" title="Visite Technique" data-toggle="modal" data-target="#basicModal_2"  data-tooltip="tooltip"  data-id="<?php echo $id;?>" data-visit_tech="<?php echo $visit_tech;?>">
								<i class="icon-beenhere"></i>
							</button>
							
							<?php 
							  if($montant_avance_achat>=$prix_achat)
							  {
							      ?>
							 <button type="button" class="btn btn-info" title="Traite" data-toggle="modal" data-target="#basicModal_3"  data-tooltip="tooltip"  data-id="<?php echo $id;?>" disabled>
								<i class="icon-attach_money"></i>
							 </button>
							      <?php
							  }else
							  {
							      ?>
							 <button type="button" class="btn btn-info" title="Traite" data-toggle="modal" data-target="#basicModal_3"  data-tooltip="tooltip"  data-id="<?php echo $id;?>">
								<i class="icon-attach_money"></i>
							 </button>
							      <?php
							  }
							?>
							
						
							
							
							
                                                      
                                                      </div>
                                                      </form>
				         </td>
				         </tr>
                                             
                                             
                                     
                                            <?php
				        
                                        
                                   }
	
}

else
{
                            $sql ="SELECT `id`, UPPER(`matricule`) as matricule, `marque`, `modele`, `Carburant`, 
                            `num_chas`, `date_achat`, `assurance`, `visit_tech`, `cartegrise`, `vignette`, `autorisation`, 
                            `vidange`, `chaine_distr`, `km_compteur`, `nbr_porte_vehicule`, `prix_achat`, `montant_avance_achat`, `mois_rester`, `date_traite`, 
                            `couleur`, `prix_jour`, `id_agence`, `id_categorie`, `image`, 
                            `etat_car`, `code_doc` FROM `vehicule` WHERE tenant_id='".(int)($_SESSION['tenant_id']??1)."'";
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
                                        $assurance=$row["assurance"];
                                        $visit_tech=$row["visit_tech"];
                                        $id_agence=$row["id_agence"];
                                        $id_categorie=$row["id_categorie"];
                                        $date_achat=$row["date_achat"];
                                         $cartegrise=$row["cartegrise"];
                                        $vignette=$row["vignette"];
                                        $autorisation=$row["autorisation"];
                                        $montant_avance_achat=$row["montant_avance_achat"];
                                        $mois_rester=$row["mois_rester"];
                                        $date_traite=$row["date_traite"];
                                        $etat_car=$row["etat_car"];
                                        $code_doc=$row["code_doc"];
                                        	?>
				         <tr>
				         <td style="font-weight: bold;"><?php echo $matricule;?></td>
				         <td><?php echo $marque; ?></td>
				         <td><?php echo $modele; ?></td>
				         <td><?php echo $Carburant; ?></td>
				    
                                             <td><span class="badge" style="width: 40%;height: 20px; background-color: <?php echo $couleur; ?>;">
					</span></td>
				         <td><?php echo $prix_jour.' ' .$devis; ?></td>
				               <td>
				              <?php if($etat_car=="reparation")
									    {?>
									<span class="badge badge-danger badge-pill">Reparation</span>
									<?php } 
									else if($etat_car=="vendu")
									{
									?>
									<span class="badge badge-danger badge-pill">Vendu</span>
									<?php } 
									else if($etat_car=="Reforme")
									{
									?>
									<span class="badge badge-danger badge-pill">Reforme</span>
									<?php } 
									else
									{
									    ?>
									   <span class="badge badge-success badge-pill">Parc</span> 
									<?php }?>
				         </td>
				         <td>
                                                       <form method="POST" enctype="multipart/form-data" name="myForm" action="?idcar=<?php echo $id;?>" > 
				         	<div class="btn-group btn-group-sm">
                                                               <button onclick="window.location.href='details_car.php?idcar=<?php echo $id;?>'" type="button" class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="DÉTAILS">
                                                               <i class="icon-eye"></i>
                                                               </button>
				         		<button onclick="window.location.href='edit_car.php?idcar=<?php echo $id;?>&idfolder=<?php echo $code_doc; ?>';" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
				         			<i class="icon-edit1"></i>
				         		</button>
				         		<button name="delete" type="submit" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Supprimer" onclick="return window.confirm('Etes-vous sûr de vouloir supprimer ?');">
                                                               <i class="icon-cancel"></i>
                                                               </button>
                                                               
                                                               <button type="button" class="btn btn-secondary" title="Assurance" data-toggle="modal" data-target="#basicModal" data-tooltip="tooltip" data-id="<?php echo $id;?>" data-assurancefin="<?php echo $assurance;?>">
								<i class="fa fa-shield"></i>
							</button>
                                                               <button type="button" class="btn btn-success" title="Visite Technique" data-toggle="modal" data-target="#basicModal_2" data-tooltip="tooltip" data-id="<?php echo $id;?>" data-visit_tech="<?php echo $visit_tech;?>">
								<i class="icon-beenhere"></i>
							</button>
								<?php 
							  if($montant_avance_achat>=$prix_achat)
							  {
							      ?>
							 <button type="button" class="btn btn-info" title="Traite" data-toggle="modal" data-target="#basicModal_3"  data-tooltip="tooltip"  data-id="<?php echo $id;?>" disabled>
								<i class="icon-attach_money"></i>
							 </button>
							      <?php
							  }else
							  {
							      ?>
							 <button type="button" class="btn btn-info" title="Traite" data-toggle="modal" data-target="#basicModal_3"  data-tooltip="tooltip"  data-id="<?php echo $id;?>">
								<i class="icon-attach_money"></i>
							 </button>
							      <?php
							  }
							?>
							
                                                      
                                                      </div>
                                                      </form>
				         </td>
				         </tr>
                                             
                                             
                                     
                                            <?php
				        
                                        
                                   }
}
                           
          
         
         ?>