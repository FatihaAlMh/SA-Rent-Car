<?php
$tid = (int)($_SESSION['tenant_id'] ?? 1);
$nom_2client = $prenom_2client = $cin_2client = $date_validite_2client = $permis_2client = $date_delivree_2client = $passport_2client = $passport_valid_2client = '';
$adresse_2client = $adresse_etranger_2client = $sexe_2client = $type_2client = $pays_2client = $dns_2client = $nat_2client = $email_2client = $tel_2client = '';
$num_contrat_esc = mysqli_real_escape_string($bdd, (string)($num_contrat ?? ''));

 // select 2eme condicteur
$sql2 ="SELECT t.id, t.id_conducteursupl,
c.id, UPPER(c.nom) AS nom_2client, c.prenom as prenom_2client, UPPER(c.cin) as cin_2client,
c.date_validite as date_validite_2client, c.permis as permis_2client,
c.date_delivree as date_delivree_2client, c.passport as passport_2client,
c.passport_validite as passport_valid_2client, c.adresse as adresse_2client,
c.adresse_etranger as adresse_etranger_2client, c.sexe as sexe_2client,
c.type as type_2client, c.date_naissance as dns_2client, c.nationalite as nat_2client,
c.pays as pays_2client, c.email as email_2client, c.tel as tel_2client

FROM contrat t ,client c WHERE t.id_conducteursupl=c.id AND t.num_contrat='$num_contrat_esc' AND t.tenant_id=$tid";
      $data2=mysqli_query($bdd,$sql2);

               if ($data2) {
               while($row2=mysqli_fetch_array($data2))
                                   {
                                    //-------------client
				    $nom_2client=$row2["nom_2client"];
				    $prenom_2client=$row2["prenom_2client"];
				    $cin_2client=$row2["cin_2client"];
				    $date_validite_2client=$row2["date_validite_2client"];
				    $permis_2client=$row2["permis_2client"];
				    $date_delivree_2client=$row2["date_delivree_2client"];
				    $passport_valid_2client=$row2["passport_valid_2client"];
				    $adresse_2client=$row2["adresse_2client"];
				    $adresse_etranger_2client=$row2["adresse_etranger_2client"];
				    $sexe_2client=$row2["sexe_2client"];
				    $type_2client=$row2["type_2client"];
				    $pays_2client=$row2["pays_2client"];
				    $dns_2client=$row2["dns_2client"];
				    $nat_2client=$row2["nat_2client"];
				    $email_2client=$row2["email_2client"];
				    $tel_2client=$row2["tel_2client"];
                            $passport_2client=$row2["passport_2client"];
                                   }
               }
                         
                                  
                        ?>
                        
                        
			<label>Nom & Prénom : <strong>&nbsp;<?php echo $nom_2client.' '.$prenom_2client; ?></strong></label><br>
			<label>Permis de conduire N° :<strong>&nbsp;<?php echo $permis_2client; ?></strong></label><br>
			<label>Délivré  :<strong>&nbsp;<?php if($date_delivree_2client!=""){ echo date("d-m-Y", strtotime($date_delivree_2client));} ?></strong></label><br>
			<?php  if($nat_client=="Marocaine"){echo '<label>C.I.N. N° :<strong>&nbsp;' .$cin_2client.'</strong></label><br>';}else{echo '<label>Passport N° :<strong>&nbsp;' .$passport_2client.'</strong></label><br>';}?>
			
			<?php  
			if($nat_client=="Marocaine")
			{
			    ?>
			<label>CIN Fin Validée :<strong>&nbsp; <?php if($date_validite_2client!="") { echo date("d-m-Y", strtotime($date_validite_2client));}?></strong></label><br>
			<?php
			}
			else
			{
			    ?>
			<label>Passeport Fin Validée :<strong>&nbsp; <?php if($passport_valid_2client !=""){ echo date("d-m-Y", strtotime($passport_valid_2client));}?> </strong></label><br>
			<?php
			}
			?>
														
                        
                      
                           
                           
                           
                           
                           
                                   
                             
     




