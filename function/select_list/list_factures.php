<?php
setlocale(LC_ALL, 'fr_FR.utf8');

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

f.id AS id_facture,f.num_facture AS num_facture,f.date_facture AS date_facture,f.frais_retard AS frais_retard,f.frais_supl AS frais_supl,
UPPER(v.matricule) AS matricule,v.marque AS marque,v.modele AS modele,v.Carburant AS Carburant

FROM contrat t,client c,agence g,vehicule v, facture f
WHERE f.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND t.id_client=c.id AND t.id_agence=g.id AND t.id_vehicule=v.id AND t.num_contrat=f.num_contrat";
         
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
				
				//------------- facture
				    $id_facture=$row["id_facture"];
				    $num_facture=$row["num_facture"];
                                        $date_facture=strftime('%d %B %Y', strtotime($row["date_facture"]));
				    $frais_retard=$row["frais_retard"];
				    $frais_supl=$row["frais_supl"];
				
				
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
                                       
				    
                                       
                                        	?>
				         <tr>
					<td style="font-weight: bold;"><?php echo $num_facture; ?></td>
					<td><?php echo $date_facture; ?></td>
					<td><?php echo $nom_client.' '.$prenom_client; ?></td>
				         <td><?php echo $marque.' '.$modele.' ~~ ' .$matricule.' ('.$Carburant.')'; ?></td>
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
					<td><?php
					$prixTTC=($prix_jour*$duree)+$frais_assurance+$frais_retard+$frais_supl;
					$tva_montant=($prixTTC*$tva)/100;
					$Total_TTC=$prixTTC+$tva_montant;echo number_format((float)"$Total_TTC",2,",",".").' '.$devis;?></td>
					
					<td><?php  $rest=$Total_TTC-$prix_avance;
						if($rest==0)
						{
						 echo'<span class="badge badge-success">Pay&eacute;e</span>';	
						}
						else if($rest>0)
						{
							echo'<span class="badge badge-danger">'.number_format((float)"$rest",2,",",".").' '.$devis.'</span>';
						}
						else
						{
						    echo'<span class="badge badge-warning">'.number_format((float)"$rest",2,",",".").' '.$devis.'</span>';
						}
					?>
					</td>
				         
				         <td>
                                                       <form method="POST" enctype="multipart/form-data" name="myForm" action="?num_facture=<?php echo $num_facture;?>"> 
				         	
							<div class="btn-group btn-group-sm">
								
								
								<button type="button" onclick="window.location.href='details_facture.php?num_facture=<?php echo $num_facture;?>';" class="btn btn-warning"  data-toggle="tooltip" data-placement="top" title="Consulter">
									<i class="icon-eye"></i>
								</button>
								
								
								<button onclick="window.location.href='edit_facture.php?num_facture=<?php echo $num_facture;?>'" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
								<i class="icon-edit1"></i>
								
				</button>
								<button name="delete" type="submit" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Supprimer" onclick="return window.confirm('Etes-vous sûr de vouloir supprimer ?');">
									<i class="icon-cancel"></i>
								</button>
							</div>
                                                      </form>
				         </td>
				         </tr>
                                            <?php
				        
                                        
                                   }
                           
          
         
         ?>