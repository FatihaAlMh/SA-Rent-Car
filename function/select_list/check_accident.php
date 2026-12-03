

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
												<th>N° Contrat</th>
												<th>Client</th>
												<th>Véhicule</th>
												<th>Location</th>
												<th>Prix/Jour</th>
												<th>Durée</th>
												<th>Etat</th>
												<th>Actions</th>
											</tr>
										</thead>
										<tbody>
				         <tr>
	
	<?php
        $num_contrat=$_POST["num_contrat"]; 
        $date_accident=$_POST["date_accident"]; 
       
       $sql ="SELECT t.id AS tid, t.num_contrat, t.num_devis, t.lieu_livraison, t.date_livraison, t.heure_livraison,
t.lieu_reception, t.date_reception, t.heure_reception, t.prix_jour, t.caution, 
t.frais_assurance, t.reservoir, t.km_depart, t.km_retour, t.id_conducteursupl, t.mode_reglm,
t.condiction_reglm, t.date_echeance, t.prix_avance, t.note_compl, t.id_client, t.id_vehicule, t.id_agence,t.num_facture
 ,DATEDIFF(t.date_reception,t.date_livraison) AS duree,
 
c.id, UPPER(c.nom) AS nom_client, c.prenom as prenom_client, UPPER(c.cin) as cin_client,
c.date_validite as date_validite_client, c.permis as permis_client,
c.date_delivree as date_delivree_client, c.passport as passport_client,
c.passport_validite as passport_valid_client, c.adresse as adresse_client,
c.adresse_etranger as adresse_etranger_client, c.sexe as sexe_client,
c.type as type_client, c.date_naissance as dns_client, c.nationalite as nat_client,
c.pays as pays_client, c.email as email_client, c.tel as tel_client,

g.id, g.adresse as adresse_agence ,g.ville as ville_agence, g.tel as tel_agence,g.fax as fax_agence, g.email as email_agence,

f.frais_retard AS frais_retard_facture,f.frais_supl AS frais_supl_facture,
UPPER(v.matricule) AS matricule,v.marque AS marque,v.modele AS modele,v.Carburant AS Carburant

FROM contrat t  
LEFT JOIN client c ON t.id_client=c.id
LEFT JOIN agence g ON t.id_agence=g.id
LEFT JOIN vehicule v ON t.id_vehicule=v.id
LEFT JOIN facture f ON t.num_contrat=f.num_contrat
WHERE t.num_contrat='$num_contrat' AND ('$date_accident' BETWEEN t.date_livraison AND t.date_reception)";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                         //------------- facture
				    $frais_retard=$row["frais_retard_facture"];
				    $frais_supl=$row["frais_supl_facture"];
				   
				
				
				 //------------- contrat
				    
				   
                    $id=$row["tid"];
				    $num_contrat=$row["num_contrat"];
				    $num_devis=$row["num_devis"];
				    $lieu_livraison=$row["lieu_livraison"];
                    $date_livraison=strftime('%d %B %Y', strtotime($row["date_livraison"]));
				    $heure_livraison=$row["heure_livraison"];
				    $lieu_reception=$row["lieu_reception"];
                    $date_reception=strftime('%d %B %Y', strtotime($row["date_reception"]));
				    $heure_reception=$row["heure_reception"];
				    $prix_jour=$row["prix_jour"];
				    $caution=$row["caution"];
				    $frais_assurance=$row["frais_assurance"];
				    $reservoir=$row["reservoir"];
				    $km_depart=$row["km_depart"];
				    $km_retour=$row["km_retour"];
                                        $id_conducteursupl=$row["id_conducteursupl"];
				     $mode_reglm=$row["mode_reglm"];
                                        $condiction_reglm=$row["condiction_reglm"];
				    $date_echeance=strftime('%d %B %Y', strtotime($row["date_echeance"]));
				    $prix_avance=$row["prix_avance"];
				    $note_compl=$row["note_compl"];
                                        $id_client=$row["id_client"];
				    $id_vehicule=$row["id_vehicule"];
				    $duree=$row["duree"];
				    $num_facture=$row["num_facture"];
				    
				    //-------------client
				    $nom_client=$row["nom_client"];
				    $prenom_client=$row["prenom_client"];
				    $cin_client=$row["cin_client"];
				    $date_validite_client=$row["date_validite_client"];
				    $npermis_client=$row["permis_client"];
				    $date_delivree_client=$row["date_delivree_client"];
				    $passport_valid_client=$row["passport_valid_client"];
				    $adresse_client=$row["adresse_client"];
				    $adresse_etranger_client=$row["adresse_etranger_client"];
				    $sexe_client=$row["sexe_client"];
				    $type_client=$row["type_client"];
				    $pays_client=$row["pays_client"];
				    $dns_client=$row["dns_client"];
				    $nat_client=$row["nat_client"];
				    $email_client=$row["email_client"];
				    $tel_client=$row["tel_client"];
				    
				    //---------- agence
				    $adresse_agence=$row["adresse_agence"];
				    $ville_agence=$row["ville_agence"];
				    $tel_agence=$row["tel_agence"];
				    $fax_agence=$row["fax_agence"];
				    $email_agence=$row["email_agence"];
				    
				    //---------------car
				    
				    $matricule=$row["matricule"];
				    $marque=$row["marque"];
				    $modele=$row["modele"];
				    $Carburant=$row["Carburant"];
				    
				    //----------- for retour select
				    $date_reception2=$row["date_reception"];
                                       
				   
                                        	?>
					
					
				         <tr>
					<td style="font-weight: bold;"><?php echo $num_contrat; ?></td>
					<td><?php echo $nom_client.' '.$prenom_client; ?></td>
				         <td><?php echo $marque.' '.$modele.' ~~ ' .$matricule.' ('.$Carburant.')'; ?></td>
					<td><?php echo 'Du '.$date_livraison.' ('.$heure_livraison.') À '.$date_reception.' ('.$heure_reception.')'; ?></td>
				         <td><?php echo $prix_jour.' ' .$devis; ?></td>
				         <td><?php 
					if($duree==1 || $duree==0)
					{
						echo $duree." jour";
					}
					else
					{
						echo $duree." jours";
					}
					
					
					?>
					</td>
					<td>
					    <?php
					     
					    if($num_facture=="")
							{
									 $tva_montant=0;
									 $frais_retard_montant=0; 
									 $frais_supl_montant=0;
									 $prixTTC=($prix_jour*$duree)+$frais_assurance;
									 
									  
							}
						else
							{
							        $frais_montant=$frais_retard+$frais_supl;
									$prixTTC=($prix_jour*$duree)+$frais_assurance+$frais_montant;
									$tva_montant=($prixTTC*$tva)/100;
								 
									
							}
							
						$Total_TTC=$prixTTC+$tva_montant;
						$prixNET=$Total_TTC-$prix_avance;
						
									
					    
					    
					    if($prixNET==0)
					    {
					        echo' <span class="badge badge-success">Pay&eacute;e</span>';  
					    }
					    else if($prixNET>0)
					    {
					        echo' <span class="badge badge-danger">'.number_format((float)"$prixNET",2,",",".").' '.$devis.'</span>'; 
					    }
					    else
					    {
					        echo' <span class="badge badge-warning">'.number_format((float)"$prixNET",2,",",".").' '.$devis.'</span>';
					        
					         
					    }
					    ?>
					    </td>
				         
				         <td>
                                                       <form method="POST" enctype="multipart/form-data" name="myForm" action="?num_contrat=<?php echo $num_contrat;?>"> 
				         	
							<div class="btn-group btn-group-sm">
								
								
								<button type="button" onclick="window.location.href='add_accident.php?num_contrat=<?php echo $num_contrat;?>&idcar=<?php echo $id_vehicule; ?>&date_accident=<?php echo $date_accident; ?>'" class="btn btn-secondary"  data-toggle="tooltip" data-placement="top" title="Info Accident">
									<i class="icon-circle-with-plus"></i>
								</button>
								
							</div>
                                                      </form>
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