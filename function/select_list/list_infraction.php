<?php
setlocale(LC_ALL, 'fr_FR.utf8');
if(isset($_GET["idclient"])) 
{
  $idclientfilter= $_GET["idclient"];

$sql ="SELECT i.id as id_infraction,UPPER(i.num_infraction) as num_infraction,i.dateInfractions,i.id_vehicule,i.id_client,i.num_contrat,i.img_infra,
 
c.id, UPPER(c.nom) AS nom_client, c.prenom as prenom_client, UPPER(c.cin) as cin_client,
c.date_validite as date_validite_client, c.permis as permis_client,
c.date_delivree as date_delivree_client, c.passport as passport_client,
c.passport_validite as passport_valid_client, c.adresse as adresse_client,
c.adresse_etranger as adresse_etranger_client, c.sexe as sexe_client,
c.type as type_client, c.date_naissance as dns_client, c.nationalite as nat_client,
c.pays as pays_client, c.email as email_client, c.tel as tel_client,

UPPER(v.matricule) AS matricule,v.marque AS marque,v.modele AS modele,v.Carburant AS Carburant,
 t.id AS tid, t.num_contrat, t.num_devis, t.lieu_livraison, t.date_livraison, t.heure_livraison,
t.lieu_reception, t.date_reception, t.heure_reception, t.prix_jour, t.caution, 
t.frais_assurance, t.reservoir, t.km_depart, t.km_retour, t.id_conducteursupl, t.mode_reglm,
t.condiction_reglm, t.date_echeance, t.prix_avance, t.note_compl, t.id_client, t.id_vehicule, t.id_agence,t.num_facture
 ,DATEDIFF(t.date_reception,t.date_livraison) AS duree

FROM infraction i, client c,contrat t,vehicule v  WHERE
 i.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND i.id_client=c.id AND
 i.num_contrat=t.num_contrat AND
 t.id_vehicule=v.id AND i.id_client='$idclientfilter'";
         
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                    //------------- infraction
				    $id_infraction=$row["id_infraction"];
				    $num_infraction=$row["num_infraction"];
				    $dateInfractions=$row["dateInfractions"];
				    $dateInfractions2=strftime('%d %B %Y', strtotime($row["dateInfractions"]));
				    $img_infra=$row["img_infra"];
				   
				
				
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
				    <td style="font-weight: bold;"><?php echo $num_infraction; ?></td>
				    <td><?php echo $nom_client.' '.$prenom_client; ?></td>
				    <td><?php echo $marque.' '.$modele.' ~~ ' .$matricule.' ('.$Carburant.')'; ?></td>
				    <td><?php echo $dateInfractions2; ?></td>
				    <td><?php echo $num_contrat; ?></td>
				    <td> 
				    <?php if($img_infra=="NULL")
				    {
				       echo '<span class="text-danger">Pas de fichier</span>' ;
				    }
				    else
				    {
				        ?>
				    
				    <div class="baguetteBoxThree"><a href="file_infraction/<?php echo $img_infra; ?>" class="effects text-info">Voir</a></div>
				    <?php }?>
				    </td>
					
				         
					
				        
				      
		 
				         
				         <td>
                                                       <form method="POST" enctype="multipart/form-data" name="myForm" action="?id=<?php echo $id_infraction;?>"> 
				         	
							<div class="btn-group btn-group-sm">
							
							<button type="button" onclick="window.open('pdf/examples/details_infraction.php?num_contrat=<?php echo $num_contrat.'&idnfra='.$id_infraction;?>', '_blank')" class="btn btn-success"  data-toggle="tooltip" data-placement="top" title="Imprimer">
									<i class="icon-printer"></i>
								</button>
							 
								<button onclick="window.location.href='edit_infraction.php?id_vehicule=<?php echo $id_vehicule.'&dateInfractions='.$dateInfractions.'&num_contrat='.$num_contrat.'&id='.$id_client.'&p='.$img_infra.'&numinf='.$num_infraction.'&idinfr='.$id_infraction?>'" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
								<i class="icon-edit1"></i>
						        </button>
								<button name="delete" type="submit" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Supprimer" onclick="return window.confirm('Etes-vous sûr de vouloir supprimer ?');" disabled>
									<i class="icon-cancel"></i>
								</button>
								
						    
								
							
							</div>
                                                      </form>
				         </td>
				         </tr>
                                            <?php
				        
                                        
                                   }
}
else
{
  $idclientfilter= $_GET["idclient"];

$sql ="SELECT i.id as id_infraction,i.num_infraction,i.dateInfractions,i.id_vehicule,i.id_client,i.num_contrat,i.img_infra,
 
c.id, c.nom AS nom_client, c.prenom as prenom_client, c.cin as cin_client,
c.date_validite as date_validite_client, c.permis as permis_client,
c.date_delivree as date_delivree_client, c.passport as passport_client,
c.passport_validite as passport_valid_client, c.adresse as adresse_client,
c.adresse_etranger as adresse_etranger_client, c.sexe as sexe_client,
c.type as type_client, c.date_naissance as dns_client, c.nationalite as nat_client,
c.pays as pays_client, c.email as email_client, c.tel as tel_client,

v.matricule AS matricule,v.marque AS marque,v.modele AS modele,v.Carburant AS Carburant,
 t.id AS tid, t.num_contrat, t.num_devis, t.lieu_livraison, t.date_livraison, t.heure_livraison,
t.lieu_reception, t.date_reception, t.heure_reception, t.prix_jour, t.caution, 
t.frais_assurance, t.reservoir, t.km_depart, t.km_retour, t.id_conducteursupl, t.mode_reglm,
t.condiction_reglm, t.date_echeance, t.prix_avance, t.note_compl, t.id_client, t.id_vehicule, t.id_agence,t.num_facture
 ,DATEDIFF(t.date_reception,t.date_livraison) AS duree

FROM infraction i, client c,contrat t,vehicule v  WHERE
 i.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND i.id_client=c.id AND
 i.num_contrat=t.num_contrat AND
 t.id_vehicule=v.id";
         
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                    //------------- infraction
				    $id_infraction=$row["id_infraction"];
				    $num_infraction=$row["num_infraction"];
				    $dateInfractions=$row["dateInfractions"];
				    $dateInfractions2=strftime('%d %B %Y', strtotime($row["dateInfractions"]));
				    $img_infra=$row["img_infra"];
				   
				
				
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
				    <td style="font-weight: bold;"><?php echo $num_infraction; ?></td>
				    <td><?php echo $nom_client.' '.$prenom_client; ?></td>
				    <td><?php echo $marque.' '.$modele.' ~~ ' .$matricule.' ('.$Carburant.')'; ?></td>
				    <td><?php echo $dateInfractions2; ?></td>
				    <td><?php echo $num_contrat; ?></td>
				    <td> 
				    <?php if($img_infra=="NULL")
				    {
				       echo '<span class="text-danger">Pas de fichier</span>' ;
				    }
				    else
				    {
				        ?>
				    
				    <div class="baguetteBoxThree"><a href="file_infraction/<?php echo $img_infra; ?>" class="effects text-info">Voir</a></div>
				    <?php }?>
				    </td>
					
				         
					
				        
				      
		 
				         
				         <td>
                                                       <form method="POST" enctype="multipart/form-data" name="myForm" action="?id=<?php echo $id_infraction;?>"> 
				         	
							<div class="btn-group btn-group-sm">
							
							<button type="button" onclick="window.open('pdf/examples/details_infraction.php?num_contrat=<?php echo $num_contrat.'&idnfra='.$id_infraction;?>', '_blank')" class="btn btn-success"  data-toggle="tooltip" data-placement="top" title="Imprimer">
									<i class="icon-printer"></i>
								</button>
							 
								<button onclick="window.location.href='edit_infraction.php?id_vehicule=<?php echo $id_vehicule.'&dateInfractions='.$dateInfractions.'&num_contrat='.$num_contrat.'&id='.$id_client.'&p='.$img_infra.'&numinf='.$num_infraction.'&idinfr='.$id_infraction?>'" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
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
}
                           
          
         
         ?>