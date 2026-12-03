<?php
setlocale(LC_ALL, 'fr_FR.utf8');

$sql ="SELECT d.id,d.num_devis,d.lieu_livraison,d.date_livraison,d.lieu_reception,d.date_reception,d.prix_jour,d.duree_validite,
d.mode_reglm,d.condiction_reglm,d.id_client,UPPER(c.nom) AS nom,c.prenom AS prenom,d.id_vehicule,UPPER(v.matricule) AS matricule,v.marque AS marque,
v.modele AS modele,v.Carburant AS Carburant,d.num_contrat,DATEDIFF(d.date_reception,d.date_livraison) AS duree
FROM devis d, vehicule v, client c
WHERE d.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND d.id_client=c.id AND d.id_vehicule=v.id";
         
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id"];
				    $num_devis=$row["num_devis"];
                                        $lieu_livraison=$row["lieu_livraison"];
                                        $date_livraison=strftime('%d %B %Y', strtotime($row["date_livraison"]));
				    $lieu_reception=$row["lieu_reception"];
                                        $date_reception=strftime('%d %B %Y', strtotime($row["date_reception"]));
				    $prix_jour=$row["prix_jour"];
                                        $duree_validite=$row["duree_validite"];
                                        $mode_reglm=$row["mode_reglm"];
                                        $condiction_reglm=$row["condiction_reglm"];
                                        $id_client=$row["id_client"];
				    $nom=$row["nom"];
                                        $prenom=$row["prenom"];
				    $id_vehicule=$row["id_vehicule"];
				    $matricule=$row["matricule"];
                                        $marque=$row["marque"];
                                        $modele=$row["modele"];
                                        $Carburant=$row["Carburant"];
                                        $num_contrat=$row["num_contrat"];
				    $duree=$row["duree"];
				    
                                       
                                        	?>
				         <tr>
					<td style="font-weight: bold;"><?php echo $num_devis; ?></td>
					<td><?php echo $date_livraison; ?></td>
					<td><?php echo $nom.' '.$prenom; ?></td>
				         <td><?php echo $marque.' '.$modele.' ~~ ' .$matricule.' ('.$Carburant.')'; ?></td>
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
                                                       <form method="POST" enctype="multipart/form-data" name="myForm" action="?id_devis=<?php echo $id;?>"> 
				         	
							<div class="btn-group btn-group-sm">
								<?php
								if($num_contrat==NULL)
								{
									?>
								<button type="button" onclick="window.location.href='cloture_devis.php?id_devis=<?php echo $id;?>';" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Clôture">
									<i class="icon-done_all"></i>
								</button>
								<?php
								}
								else
								{
									?>
								<button type="button" onclick="window.location.href='details_contrats.php?num_contrat=<?php echo $num_contrat;?>';" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Contrat">
									<i class="icon-book"></i>
								</button>
								<?php }?>
								
								<button type="button" onclick="window.location.href='details_devis.php?id_devis=<?php echo $id;?>';" class="btn btn-warning"  data-toggle="tooltip" data-placement="top" title="Consulter">
									<i class="icon-eye"></i>
								</button>
								<button onclick="window.location.href='edit_devis.php?id_devis=<?php echo $id;?>'" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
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