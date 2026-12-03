<?php
// check size folder
function folderSize($dir){
$count_size = 0;
$count = 0;
$dir_array = scandir($dir);
  foreach($dir_array as $key=>$filename){
    if($filename!=".." && $filename!="."){
       if(is_dir($dir."/".$filename)){
          $new_foldersize = foldersize($dir."/".$filename);
          $count_size = $count_size+ $new_foldersize;
        }else if(is_file($dir."/".$filename)){
          $count_size = $count_size + filesize($dir."/".$filename);
          $count++;
        }
   }
 }
return $count_size;
}




setlocale(LC_ALL, 'fr_FR.utf8');

if(isset($_GET["idclient"])) 
{
    $idclientfilter= $_GET["idclient"];

$sql ="SELECT
 
c.id, UPPER(c.nom) AS nom_client, c.prenom as prenom_client, UPPER(c.cin) as cin_client,
c.date_validite as date_validite_client, c.permis as permis_client,
c.date_delivree as date_delivree_client, c.passport as passport_client,
c.passport_validite as passport_valid_client, c.adresse as adresse_client,
c.adresse_etranger as adresse_etranger_client, c.sexe as sexe_client,
c.type as type_client, c.date_naissance as dns_client, c.nationalite as nat_client,
c.pays as pays_client, c.email as email_client, c.tel as tel_client,

v.id as id_car,UPPER(v.matricule) AS matricule,v.marque AS marque,v.modele AS modele,v.Carburant AS Carburant,
 t.id AS tid, t.num_contrat, t.num_devis, t.lieu_livraison, t.date_livraison, t.heure_livraison,
t.lieu_reception, t.date_reception, t.heure_reception, t.prix_jour, t.caution, 
t.frais_assurance, t.reservoir, t.km_depart, t.km_retour, t.id_conducteursupl, t.mode_reglm,
t.condiction_reglm, t.date_echeance, t.prix_avance, t.note_compl, t.id_client, t.id_vehicule, t.id_agence,t.num_facture
 ,DATEDIFF(t.date_reception,t.date_livraison) AS duree,
 
 a.id as id_accident, a.num_contrat as num_contrat_accident, a.lieu_accident, a.date_accident, a.heure_accident, a.etat_accident, a.note_compl_accident

FROM  client c,contrat t,vehicule v,accidents a  WHERE
 a.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND a.num_contrat=t.num_contrat AND
 t.id_client=c.id AND
 t.id_vehicule=v.id  AND t.id_client='$idclientfilter'";
         
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                    //------------- Accident
				    $id_accident=$row["id_accident"];
				    $num_contrat_accident=$row["num_contrat_accident"];
				    $lieu_accident=$row["lieu_accident"];
				    $date_accident=$row["date_accident"];
				    $date_accident2=strftime('%d %B %Y', strtotime($row["date_accident"]));
				    $heure_accident=$row["heure_accident"];
				    $note_compl_accident=$row["note_compl_accident"];
		 
				   
				
				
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
				    $id_car=$row["id_car"];
				    
				    //----------- for retour select
				    $date_reception2=$row["date_reception"];
				    
				    
  

                                       
				    
                                       
                                        	?>
				         <tr>
				    <td style="font-weight: bold;"><?php echo $num_contrat_accident; ?></td>
				    <td><?php echo $nom_client.' '.$prenom_client; ?></td>
				    <td><?php echo $marque.' '.$modele.' ~~ ' .$matricule.' ('.$Carburant.')'; ?></td>
				    <td><?php echo $date_accident2; ?></td>
				    
				    <td>
				        <div class="baguetteBoxThree">
				        <?php
				                $folderimage="file_accident/image/".$num_contrat_accident."_".$id_car."/";
				                if(folderSize($folderimage)<=0)
				                {
				                    echo '<span class="text-danger">Pas des image</span>';
				                }    
				                else
				                {
                               
                                $files_image = glob("$folderimage/*.*");
                                for ($i=0; $i<count($files_image); $i++)
                                {
                                    $image = $files_image[$i];
                                    $supported_file = array('gif','jpg','jpeg','png');
                                    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                    if (in_array($ext, $supported_file)) 
                                    { ?>
                                    
                                    <a href="<?php echo $image; ?>" id="<?php echo 'id_'.$i; ?>" class="effects text-info"></a>
				         
                                        <?php
                                    }
                                }
                                    
                                    
                                }
                     ?>
                    </div>
				    </td>
				    <td>
				        <?php
				                $folderdevis="file_accident/devis/".$num_contrat_accident."_".$id_car."/";
				                // voir for devis
				                if(folderSize($folderdevis)<=0)
				                {
				                    $messagedevisfinal="no";
				                   
				                }    
				                else
				                {
                               
                                $files_devis = glob("$folderdevis/*.*");
                                for ($i=0; $i<count($files_devis); $i++)
                                {
                                    $devis = $files_devis[$i];
                                    $supported_file = array('pdf');
                                    $ext = strtolower(pathinfo($devis, PATHINFO_EXTENSION));
                                    if (in_array($ext, $supported_file)) 
                                    { 
                                        $messagedevisfinal="ok";
                                    
                                    }
                                }
                                }
                                
                                    // voir for facture
                                    
                                    $folderfacture="file_accident/facture/".$num_contrat_accident."_".$id_car."/";
                                    if(folderSize($folderfacture)<=0)
				                {
				                    $messagefacturefinal="no";
				                   
				                }    
				                else
				                {
                               
                                $files_facture = glob("$folderfacture/*.*");
                                for ($i=0; $i<count($files_facture); $i++)
                                {
                                    $facture = $files_facture[$i];
                                    $supported_file = array('pdf');
                                    $ext = strtolower(pathinfo($facture, PATHINFO_EXTENSION));
                                    if (in_array($ext, $supported_file)) 
                                    { 
                                        $messagefacturefinal="ok";
                                    
                                    }
                                }
                                }
                                
                                // Affichage final
                                
                                if($messagedevisfinal=="ok" && $messagefacturefinal=="ok")
                                {
                                    ?>
                                    <a href="<?php echo $devis; ?>"class="text-info" target="_blank">Devis</a> | <a href="<?php echo $facture; ?>" class="text-info" target="_blank">Facture</a>
                                    <?php
                                }
                                else if($messagedevisfinal=="ok" && $messagefacturefinal=="no")
                                {
                                    ?>
                                    <a href="<?php echo $devis; ?>"class="text-info" target="_blank">Devis</a> | <span class="text-danger">Pas Facture</span>
                                    <?php
                                }
                               else if($messagedevisfinal=="no" && $messagefacturefinal=="ok")
                                {
                                    ?>
                                     <span class="text-danger">Pas Devis</span> | <a href="<?php echo $facture; ?>" class="text-info" target="_blank">Facture</a> 
                                    <?php
                                }
                                else 
                                {
                                     echo '<span class="text-danger">Pas Fichier</span>';
                                }
                                    
                                    
       ?>
				    </td>
				    
				    <td>
				        <?php 
				        if($note_compl_accident=="")
				        {
				             echo '<span class="text-danger">Sans Note</span>';
				        }
				        else
				        {
				        ?>
				        <a tabindex="0" class="text-success" data-toggle="popover" data-trigger="focus" data-placement="top" data-content="<?php echo $note_compl_accident  ?>" style="cursor: pointer;">Voir</a>
						<?php } ?>	
				    </td>
				    
					
				         
					<td>
                         <form method="POST" enctype="multipart/form-data" name="myForm" action="?id=<?php echo $id_accident;?>"> 
				         	
							<div class="btn-group btn-group-sm"> 
							    <button onclick="window.location.href='edit_accident.php?num_contrat=<?php echo $num_contrat;?>&idcar=<?php echo $id_vehicule; ?>&date_accident=<?php echo $date_accident; ?>&id_accident=<?php echo $id_accident;?>'" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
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

$sql ="SELECT
 
c.id, c.nom AS nom_client, c.prenom as prenom_client, c.cin as cin_client,
c.date_validite as date_validite_client, c.permis as permis_client,
c.date_delivree as date_delivree_client, c.passport as passport_client,
c.passport_validite as passport_valid_client, c.adresse as adresse_client,
c.adresse_etranger as adresse_etranger_client, c.sexe as sexe_client,
c.type as type_client, c.date_naissance as dns_client, c.nationalite as nat_client,
c.pays as pays_client, c.email as email_client, c.tel as tel_client,

v.id as id_car,v.matricule AS matricule,v.marque AS marque,v.modele AS modele,v.Carburant AS Carburant,
 t.id AS tid, t.num_contrat, t.num_devis, t.lieu_livraison, t.date_livraison, t.heure_livraison,
t.lieu_reception, t.date_reception, t.heure_reception, t.prix_jour, t.caution, 
t.frais_assurance, t.reservoir, t.km_depart, t.km_retour, t.id_conducteursupl, t.mode_reglm,
t.condiction_reglm, t.date_echeance, t.prix_avance, t.note_compl, t.id_client, t.id_vehicule, t.id_agence,t.num_facture
 ,DATEDIFF(t.date_reception,t.date_livraison) AS duree,
 
 a.id as id_accident, a.num_contrat as num_contrat_accident, a.lieu_accident, a.date_accident, a.heure_accident, a.etat_accident, a.note_compl_accident

FROM  client c,contrat t,vehicule v,accidents a  WHERE
 a.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND a.num_contrat=t.num_contrat AND
 t.id_client=c.id AND
 t.id_vehicule=v.id";
         
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                    //------------- Accident
				    $id_accident=$row["id_accident"];
				    $num_contrat_accident=$row["num_contrat_accident"];
				    $lieu_accident=$row["lieu_accident"];
				    $date_accident=$row["date_accident"];
				    $date_accident2=strftime('%d %B %Y', strtotime($row["date_accident"]));
				    $heure_accident=$row["heure_accident"];
				    $note_compl_accident=$row["note_compl_accident"];
		 
				   
				
				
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
				    $id_car=$row["id_car"];
				    
				    //----------- for retour select
				    $date_reception2=$row["date_reception"];
				    
				    
  

                                       
				    
                                       
                                        	?>
				         <tr>
				    <td style="font-weight: bold;"><?php echo $num_contrat_accident; ?></td>
				    <td><?php echo $nom_client.' '.$prenom_client; ?></td>
				    <td><?php echo $marque.' '.$modele.' ~~ ' .$matricule.' ('.$Carburant.')'; ?></td>
				    <td><?php echo $date_accident2; ?></td>
				    
				    <td>
				        <div class="baguetteBoxThree">
				        <?php
				                $folderimage="file_accident/image/".$num_contrat_accident."_".$id_car."/";
				                if(folderSize($folderimage)<=0)
				                {
				                    echo '<span class="text-danger">Pas des image</span>';
				                }    
				                else
				                {
                               
                                $files_image = glob("$folderimage/*.*");
                                for ($i=0; $i<count($files_image); $i++)
                                {
                                    $image = $files_image[$i];
                                    $supported_file = array('gif','jpg','jpeg','png');
                                    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                    if (in_array($ext, $supported_file)) 
                                    { ?>
                                    
                                    <a href="<?php echo $image; ?>" id="<?php echo 'id_'.$i; ?>" class="effects text-info"></a>
				         
                                        <?php
                                    }
                                }
                                    
                                    
                                }
                     ?>
                    </div>
				    </td>
				    <td>
				        <?php
				                $folderdevis="file_accident/devis/".$num_contrat_accident."_".$id_car."/";
				                // voir for devis
				                if(folderSize($folderdevis)<=0)
				                {
				                    $messagedevisfinal="no";
				                   
				                }    
				                else
				                {
                               
                                $files_devis = glob("$folderdevis/*.*");
                                for ($i=0; $i<count($files_devis); $i++)
                                {
                                    $devis = $files_devis[$i];
                                    $supported_file = array('pdf');
                                    $ext = strtolower(pathinfo($devis, PATHINFO_EXTENSION));
                                    if (in_array($ext, $supported_file)) 
                                    { 
                                        $messagedevisfinal="ok";
                                    
                                    }
                                }
                                }
                                
                                    // voir for facture
                                    
                                    $folderfacture="file_accident/facture/".$num_contrat_accident."_".$id_car."/";
                                    if(folderSize($folderfacture)<=0)
				                {
				                    $messagefacturefinal="no";
				                   
				                }    
				                else
				                {
                               
                                $files_facture = glob("$folderfacture/*.*");
                                for ($i=0; $i<count($files_facture); $i++)
                                {
                                    $facture = $files_facture[$i];
                                    $supported_file = array('pdf');
                                    $ext = strtolower(pathinfo($facture, PATHINFO_EXTENSION));
                                    if (in_array($ext, $supported_file)) 
                                    { 
                                        $messagefacturefinal="ok";
                                    
                                    }
                                }
                                }
                                
                                // Affichage final
                                
                                if($messagedevisfinal=="ok" && $messagefacturefinal=="ok")
                                {
                                    ?>
                                    <a href="<?php echo $devis; ?>"class="text-info" target="_blank">Devis</a> | <a href="<?php echo $facture; ?>" class="text-info" target="_blank">Facture</a>
                                    <?php
                                }
                                else if($messagedevisfinal=="ok" && $messagefacturefinal=="no")
                                {
                                    ?>
                                    <a href="<?php echo $devis; ?>"class="text-info" target="_blank">Devis</a> | <span class="text-danger">Pas Facture</span>
                                    <?php
                                }
                               else if($messagedevisfinal=="no" && $messagefacturefinal=="ok")
                                {
                                    ?>
                                     <span class="text-danger">Pas Devis</span> | <a href="<?php echo $facture; ?>" class="text-info" target="_blank">Facture</a> 
                                    <?php
                                }
                                else 
                                {
                                     echo '<span class="text-danger">Pas Fichier</span>';
                                }
                                    
                                    
       ?>
				    </td>
				    
				     <td>
				        <?php 
				        if($note_compl_accident=="")
				        {
				             echo '<span class="text-danger">Sans Note</span>';
				        }
				        else
				        {
				        ?>
				        <a tabindex="0" class="text-success" data-toggle="popover" data-trigger="focus" data-placement="top" data-content="<?php echo $note_compl_accident  ?>" style="cursor: pointer;">Voir</a>
						<?php } ?>	
				    </td>
				    
					
				         
					<td>
                         <form method="POST" enctype="multipart/form-data" name="myForm" action="?id=<?php echo $id_accident;?>"> 
				         	
							<div class="btn-group btn-group-sm"> 
							    <button onclick="window.location.href='edit_accident.php?num_contrat=<?php echo $num_contrat;?>&idcar=<?php echo $id_vehicule; ?>&date_accident=<?php echo $date_accident; ?>&id_accident=<?php echo $id_accident;?>'" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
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