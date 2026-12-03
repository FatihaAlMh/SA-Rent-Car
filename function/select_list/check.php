

<?php
setlocale(LC_ALL, 'fr_FR.utf8');
if(isset($_POST['Check'])) 

{
	
	?>
	
	<div class="row gutters">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
							
							<div class="table-container">
								
								<!--*************************
									*************************
									*************************
									Basic table start
								*************************
								*************************
								*************************-->
								<div class="table-responsive">
									<table id="basicExample" class="table">
										<thead>
											<tr>
												<th>Véhicule</th>
												<th>Couleur</th>
												<th>Prix/Jour</th>
												<th>Actions</th>
											</tr>
										</thead>
										<tbody>
				         <tr>
	
	<?php
        $date_livraison=$_POST["date_livraison"]; 
        $date_reception=$_POST["date_reception"]; 
		
        
        
    
                            $sql ="SELECT `id`, UPPER(`matricule`) as matricule, `marque`, `modele`, `Carburant`, 
                            `num_chas`, `date_achat`, `assurance`, `visit_tech`, `cartegrise`, `vignette`, `autorisation`, 
                            `vidange`, `chaine_distr`, `km_compteur`, `nbr_porte_vehicule`, `prix_achat`, `montant_avance_achat`, `mois_rester`, `date_traite`, 
                            `couleur`, `prix_jour`, `id_agence`, `id_categorie`, `image`, `etat_car`, `code_doc` FROM `vehicule` WHERE 
id NOT IN (
SELECT id_vehicule FROM contrat 
    WHERE
            date_livraison <= '$date_reception' AND date_reception >= '$date_livraison'
    ) AND tenant_id='".(int)($_SESSION['tenant_id']??1)."' AND `etat_car`='Park' ";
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
                                        $date_achat=date("Y-m-d", strtotime($row["date_achat"]));
                                        	?>
					
					
				         <td style="font-weight: bold;"><?php echo $marque.' '.$modele.' ~~ '.$matricule.' ('.$Carburant.')'; ?></td>
				         <td><span class="badge" style="width: 40%;height: 20px; background-color: <?php echo $couleur; ?>;">
					</span></td>
				         <td><?php echo $prix_jour.' ' .$devis; ?></td>
				         <td>
                                                     	<div class="btn-group btn-group-sm">
							<button onclick="window.location.href='add_contrat.php?id_vehicule=<?php echo $id.'&date_livraison='.$date_livraison.'&date_reception='.$date_reception?>';" type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Contrat">
								<i class="icon-assignment_turned_in"></i>
							
							</button>
															
							<button onclick="window.location.href='add_devis.php?id_vehicule=<?php echo $id.'&date_livraison='.$date_livraison.'&date_reception='.$date_reception?>';" type="button" class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="Devis">
								<i class="icon-file-text"></i>
							</button>
							
							<button onclick="window.location.href='add_reservation.php?id_vehicule=<?php echo $id.'&date_livraison='.$date_livraison.'&date_reception='.$date_reception?>';" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Réservation">
								<i class="fa fa-ticket "></i>
							</button>
							
						</div>
				         </td>
				         </tr>
                                             			
						
                                             
                                     
                                            <?php
				        
                                        
                                   }
			        
			        ?>
			        				</tbody>
									</table>
								</div>
								<!--*************************
									*************************
									*************************
									Basic table end
								*************************
								*************************
								*************************-->

							</div>
						</div>
					</div>
			        <?php
                           
}
          
         
         ?>