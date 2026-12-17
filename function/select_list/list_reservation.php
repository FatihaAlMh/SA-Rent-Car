<?php
setlocale(LC_ALL, 'fr_FR.utf8');

$__resTid = (int)($_SESSION["tenant_id"] ?? 1);
$__hasPbv = false;
$__chkPbv = @mysqli_query($bdd, "SHOW TABLES LIKE 'public_booking_vouchers'");
if ($__chkPbv && mysqli_num_rows($__chkPbv) > 0) {
    $__hasPbv = true;
    @mysqli_query($bdd, "ALTER TABLE public_booking_vouchers ADD COLUMN IF NOT EXISTS is_seen TINYINT(1) NOT NULL DEFAULT 0");
    @mysqli_query($bdd, "ALTER TABLE public_booking_vouchers ADD COLUMN IF NOT EXISTS is_conflict TINYINT(1) NOT NULL DEFAULT 0");
    @mysqli_query($bdd, "ALTER TABLE public_booking_vouchers ADD COLUMN IF NOT EXISTS conflict_info VARCHAR(255) NULL");
}

$__pbvSelect = $__hasPbv
    ? ", pbv.id AS voucher_id, pbv.voucher_code, pbv.days_count, pbv.insurance_pack, pbv.options_json, pbv.payment_mode, pbv.flight_number, pbv.subtotal_amount, pbv.discount_amount, pbv.extras_amount, pbv.total_amount, pbv.is_seen, pbv.is_conflict, pbv.conflict_info, pbv.created_at AS voucher_created"
    : ", NULL AS voucher_id, NULL AS voucher_code, NULL AS days_count, NULL AS insurance_pack, NULL AS options_json, NULL AS payment_mode, NULL AS flight_number, NULL AS subtotal_amount, NULL AS discount_amount, NULL AS extras_amount, NULL AS total_amount, 1 AS is_seen, 0 AS is_conflict, NULL AS conflict_info, NULL AS voucher_created";
$__pbvJoin = $__hasPbv
    ? "LEFT JOIN public_booking_vouchers pbv ON pbv.reservation_id = r.id AND pbv.tenant_id = r.tenant_id"
    : "";

$sql ="SELECT r.id as id_reservation,r.id_client,r.id_vehicule,r.date_livraison,r.date_reception,r.num_contrat,
 DATEDIFF( r.date_livraison,CURDATE()) as etat_rater,LEFT(r.num_contrat , 3) as etat_valider,
c.id, UPPER(c.nom) AS nom_client, c.prenom as prenom_client, UPPER(c.cin) as cin_client,
c.date_validite as date_validite_client, c.permis as permis_client,
c.date_delivree as date_delivree_client, c.passport as passport_client,
c.passport_validite as passport_valid_client, c.adresse as adresse_client,
c.adresse_etranger as adresse_etranger_client, c.sexe as sexe_client,
c.type as type_client, c.date_naissance as dns_client, c.nationalite as nat_client,
c.pays as pays_client, c.email as email_client, c.tel as tel_client,
UPPER(v.matricule) AS matricule,v.prix_jour,v.marque AS marque,v.modele AS modele,v.Carburant AS Carburant
{$__pbvSelect}
FROM reservation r
LEFT JOIN client c ON r.id_client=c.id
LEFT JOIN vehicule v ON r.id_vehicule=v.id
{$__pbvJoin}
WHERE r.tenant_id={$__resTid}
ORDER BY r.id DESC
";
         
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                  
				   
				//-------------reservation
				    $id_reservation=$row["id_reservation"];
				    $id_client=$row["id_client"];
				    $id_vehicule=$row["id_vehicule"];
				    $date_livraison=$row["date_livraison"];
				    $date_reception=$row["date_reception"];
				    $num_contrat=$row["num_contrat"];
				    $etat_rater = $row["etat_rater"];
				    $etat_valider= $row["etat_valider"];
				    $date_livraison2=strftime('%d %B %Y', strtotime($row["date_livraison"]));
				    $date_reception2=strftime('%d %B %Y', strtotime($row["date_reception"]));
				    
				    
				 
				    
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
				    
				     
				    
				    //---------------car
				    
				    $matricule=$row["matricule"];
				    $marque=$row["marque"];
				    $modele=$row["modele"];
				    $Carburant=$row["Carburant"];
				    $prix_jour=$row["prix_jour"];
				    
			 
                                       
				    
                                       
                                        	?>
					<?php
					$isWebRes = !empty($row['voucher_id']);
					$convertUrl = 'add_ctreservation.php?id_vehicule=' . $id_vehicule . '&date_livraison=' . urlencode((string)$date_livraison) . '&date_reception=' . urlencode((string)$date_reception) . '&id_client=' . $id_client . '&prx=' . $prix_jour . '&idrsv=' . $id_reservation;
					$webDetailJson = $isWebRes ? htmlspecialchars(json_encode([
						'voucher_id'     => (int)$row['voucher_id'],
						'voucher_code'   => (string)$row['voucher_code'],
						'client_name'    => trim($nom_client . ' ' . $prenom_client),
						'client_tel'     => (string)$tel_client,
						'client_email'   => (string)$email_client,
						'client_permis'  => (string)$npermis_client,
						'vehicle'        => trim($marque . ' ' . $modele) . ' (' . $matricule . ')',
						'date_livraison' => (string)$date_livraison,
						'date_reception' => (string)$date_reception,
						'days_count'     => (int)$row['days_count'],
						'insurance_pack' => (string)$row['insurance_pack'],
						'options'        => json_decode((string)$row['options_json'], true) ?: [],
						'payment_mode'   => (string)$row['payment_mode'],
						'flight_number'  => (string)$row['flight_number'],
						'subtotal'       => (float)$row['subtotal_amount'],
						'discount'       => (float)$row['discount_amount'],
						'extras'         => (float)$row['extras_amount'],
						'total'          => (float)$row['total_amount'],
						'created_at'     => (string)$row['voucher_created'],
						'convert_url'    => $convertUrl,
						'is_seen'        => (int)$row['is_seen'],
						'is_conflict'    => (int)($row['is_conflict'] ?? 0),
						'conflict_info'  => (string)($row['conflict_info'] ?? ''),
					], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') : '';
					$isConflictRow = $isWebRes && ((int)($row['is_conflict'] ?? 0) === 1);
					$rowBgStyle = $isConflictRow
						? 'style="background:rgba(220,38,38,0.07);"'
						: (($isWebRes && (int)$row['is_seen'] === 0) ? 'style="background:rgba(29,78,216,0.06);"' : '');
					?>
				         <tr <?php echo $rowBgStyle; ?>>
				 
					<td style="font-weight: bold;">
						<?php echo htmlspecialchars($nom_client.' '.$prenom_client, ENT_QUOTES, 'UTF-8'); ?>
						<?php if ($isWebRes): ?>
							<div class="mt-1">
								<span class="badge badge-primary" style="font-size:0.68rem;"><i class="fa-solid fa-globe mr-1"></i>Site Web · <?php echo htmlspecialchars((string)$row['voucher_code'], ENT_QUOTES, 'UTF-8'); ?></span>
								<?php if ((int)$row['is_seen'] === 0): ?>
									<span class="badge badge-danger" style="font-size:0.65rem;">NOUVEAU</span>
								<?php endif; ?>
								<?php if ($isConflictRow): ?>
									<span class="badge badge-danger" style="font-size:0.66rem;" title="<?php echo htmlspecialchars((string)($row['conflict_info'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"><i class="fa-solid fa-triangle-exclamation mr-1"></i>Véhicule déjà réservé</span>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</td>
				         <td><?php echo $marque.' '.$modele.' ~~ ' .$matricule.' ('.$Carburant.')'; ?></td>
					<td><?php echo 'Du '.$date_livraison2.' À '.$date_reception2; ?></td>
				         
				          
					<td>
					    <?php
					     
					    if($num_contrat=="close" && $etat_rater>=0 && $etat_valider!="CTR")
							{
								$situation="Annuler";
								echo' <span class="badge badge-warning">Annuler</span>';	 
									  
							}
						else if(empty($num_contrat) && $etat_rater>=0  && $etat_valider!="CTR")
							{
								$situation="Encore";	
								echo' <span class="badge badge-info">Encore...</span>';	 
									  
							}
							
						
						
						else if(empty($num_contrat) && $etat_rater<0  && $etat_valider!="CTR")
							{
								$situation="Rater";	
								echo' <span class="badge badge-danger">Rater</span>';	 
									  
							}
							
						else  
							{
								$situation="Valider";		
								echo' <span class="badge badge-success">Valider</span>';	 
									  
							}
							
						
						
						?>
						
						 
					    </td>
				         
				         <td>
                            <form method="POST" enctype="multipart/form-data" name="myForm" action="?idrser=<?php echo $id_reservation;?>">
                                <div class="btn-group btn-group-sm">
                                <?php if ($isWebRes): ?>
                                <button type="button" class="btn btn-primary js-open-web-res" data-voucher-id="<?php echo (int)$row['voucher_id']; ?>" data-details="<?php echo $webDetailJson; ?>" title="Voir détails réservation Site Web">
                                    <i class="fa-solid fa-circle-info"></i>
                                </button>
                                <?php endif; ?>
                                <?php if($situation=="Valider")  
                                {
                                ?>    
                                
                                
                                <button type="button" onclick="window.location.href='details_contrats.php?num_contrat=<?php echo $num_contrat;?>';" class="btn btn-warning"  data-toggle="tooltip" data-placement="top" title="Consulter">
									<i class="icon-eye"></i>
								</button>    
                                <button type="button"  onclick="window.location.href='add_ctreservation.php?id_vehicule=<?php echo $id_vehicule.'&date_livraison='.$date_livraison.'&date_reception='.$date_reception.'&id_client='.$id_client.'&prx='.$prix_jour.'&idrsv='.$id_reservation?>';" class="btn btn-success"  data-toggle="tooltip" data-placement="top" title="Valider" style="display:none;">
									<i class="icon-check"></i>
								</button>
								<button name="annuler_reser" type="submit" class="btn btn-secondary"  data-toggle="tooltip" data-placement="top" title="Annuler" onclick="return window.confirm('Etes-vous sûr de vouloir Annuler ?');" disabled>
									<i class="icon-block"></i>
								</button>
								<?php }
								else if($situation=="Rater")
								{
								?>
								<button type="button" onclick="window.location.href='details_contrats.php?num_contrat=<?php echo $num_contrat;?>';" class="btn btn-warning"  data-toggle="tooltip" data-placement="top" title="Consulter" style="display:none;">
									<i class="icon-eye"></i>
								</button>    
                                <button type="button"  onclick="window.location.href='add_ctreservation.php?id_vehicule=<?php echo $id_vehicule.'&date_livraison='.$date_livraison.'&date_reception='.$date_reception.'&id_client='.$id_client.'&prx='.$prix_jour.'&idrsv='.$id_reservation?>';" class="btn btn-success"  data-toggle="tooltip" data-placement="top" title="Valider" disabled>
									<i class="icon-check"></i>
								</button>
								<button name="annuler_reser" type="submit" class="btn btn-secondary"  data-toggle="tooltip" data-placement="top" title="Annuler" onclick="return window.confirm('Etes-vous sûr de vouloir Annuler ?');" disabled>
									<i class="icon-block"></i>
								</button>
								 
								<?php }
								else if($situation=="Encore")
								{
								?>
								
								<button type="button" onclick="window.location.href='details_contrats.php?num_contrat=<?php echo $num_contrat;?>';" class="btn btn-warning"  data-toggle="tooltip" data-placement="top" title="Consulter" style="display:none;">
									<i class="icon-eye"></i>
								</button>    
                                <button type="button"  onclick="window.location.href='add_ctreservation.php?id_vehicule=<?php echo $id_vehicule.'&date_livraison='.$date_livraison.'&date_reception='.$date_reception.'&id_client='.$id_client.'&prx='.$prix_jour.'&idrsv='.$id_reservation?>';" class="btn btn-success"  data-toggle="tooltip" data-placement="top" title="Valider">
									<i class="icon-check"></i>
								</button>
								<button name="annuler_reser" type="submit" class="btn btn-secondary"  data-toggle="tooltip" data-placement="top" title="Annuler" onclick="return window.confirm('Etes-vous sûr de vouloir Annuler ?');">
									<i class="icon-block"></i>
								</button>
								
								<?php }
								else if($situation=="Annuler")
								{
								    ?>
								<button type="button" onclick="window.location.href='details_contrats.php?num_contrat=<?php echo $num_contrat;?>';" class="btn btn-warning"  data-toggle="tooltip" data-placement="top" title="Consulter" style="display:none;">
									<i class="icon-eye"></i>
								</button>    
                                <button type="button"  onclick="window.location.href='add_ctreservation.php?id_vehicule=<?php echo $id_vehicule.'&date_livraison='.$date_livraison.'&date_reception='.$date_reception.'&id_client='.$id_client.'&prx='.$prix_jour.'&idrsv='.$id_reservation?>';" class="btn btn-success"  data-toggle="tooltip" data-placement="top" title="Valider" disabled>
									<i class="icon-check"></i>
								</button>
								<button name="annuler_reser" type="submit" class="btn btn-secondary"  data-toggle="tooltip" data-placement="top" title="Annuler" onclick="return window.confirm('Etes-vous sûr de vouloir Annuler ?');" disabled>
									<i class="icon-block"></i>
								</button>
							    <?php } ?>
								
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