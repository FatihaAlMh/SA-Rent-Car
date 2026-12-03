<!-- connection DB -->
		<?php include('../../function/connection_BD/index.php');?>
<!-- info devis -->
		<?php include('../../function/select/select_contrat.php'); ?>
<!-- info compte -->
		<?php include('../../function/select/select_setting.php'); ?>
        
<style type="text/css">
.cadretitle{
    margin: 5px 5px 0 0px !important;
    text-align: center;
    border: 1px solid rgb(185, 184, 184);
    padding: 5px 0;
}
/*strong{
    font-size:12px;
}*/




.styleth{border: 1px solid #ddd;padding: 4px;padding-top: 4px; padding-bottom: 4px; text-align: left; background-color: #074b9c; color: white;}

</style>
<page backcolor="#FEFEFE" style="font-size: 11pt;">
    <table cellspacing="0" style="width: 100%; text-align: left; font-size: 14px">
        <tr>
            
            <td style="width: 75%; color: #444444;">
                <strong><?php echo $nom_ste; ?></strong><br>
                <?php echo $adresse_agence; ?><br>
                <?php echo $ville_agence.', '.$pays; ?><br>
                Téléphone: <?php echo $tel_agence; ?><br>
                Fax: <?php echo $fax_agence; ?><br>
                Email: <?php echo $email_agence; ?><br>
                Site web: <?php echo $siteweb; ?>
                
            </td>
            <td style="width: 25%; text-align: right;">
                <?php
                    $__logoFile = trim((string)($image ?? ''));
                    $__logoDisk = dirname(__DIR__, 3) . '/image/logo/' . $__logoFile;
                    if ($__logoFile !== '' && is_file($__logoDisk)):
                ?>
                <img style="width: 100%;" src="../../image/logo/<?php echo htmlspecialchars($__logoFile); ?>" alt="Logo"><br>
                <?php endif; ?>
            </td>
        </tr>
    </table><br>
    <div style="text-align: center; font-weight: bold;font-size: 11pt;">
    Contrat N° : <strong style="color: red;"><?php echo $num_contrat; ?></strong></div>
    
    <hr style="border: 0;border-top: 1px solid #eee;border-bottom: 0;">
    <label>-Documents : <strong style="font-weight:bold;">&nbsp;<?php echo $documents_car; ?></strong></label><br>
	<label>-Options : <strong style="font-weight:bold;">&nbsp;<?php echo $option_car; ?></strong></label>
    <table style="width: 100%;">
        <tr>
            <!-- content left -->
            <td style="width: 50%; vertical-align: top;">
                <div class="cadretitle">Voiture</div>
               <div>
					<label>Marque : <strong>&nbsp;<?php echo $marque.' - '.$modele.' ('.$Carburant.')'; ?></strong></label><br>
					<label>N° Matricule : <strong><?php echo $matricule; ?></strong></label><br>
					<label>Lieu de Livraison : <strong><?php echo $lieu_livraison; ?></strong></label><br>
					<label>Lieu de Reprise : <strong><?php echo $lieu_reception; ?></strong></label>
				</div>
               <div class="cadretitle">LOCATAIRE</div>
               	<div>
					<label>Nom & Prénom :<strong>&nbsp;<?php echo $nom_client.' '.$prenom_client; ?></strong></label><br>
					<label>Date de naissance :<strong>&nbsp;<?php echo date("d-m-Y", strtotime($dns_client));?></strong></label><br>
					<label>Adresse :<strong><?php if($nat_client=="Marocaine"){echo $adresse_client;}else{echo $adresse_etranger_client;}?></strong></label><br>
					<label>Permis de conduire N° :<strong>&nbsp;<?php echo $permis_client; ?></strong></label><br>
					<label>Délivré :<strong>&nbsp;<?php echo date("d-m-Y", strtotime($date_delivree_client));  ?></strong></label><br>
					<label>Nationnalité :<strong>&nbsp;<?php echo $nat_client; ?></strong></label><br>
					<?php  if($nat_client=="Marocaine"){echo '<label>C.I.N. N° :<strong>&nbsp;' .$cin_client.'</strong></label><br>';}else{echo '<label>Passport N° :<strong>&nbsp;' .$passport_client.'</strong></label><br>';}?>
					<?php  if($nat_client=="Marocaine"){echo '<label>CIN Fin Validée :<strong>&nbsp;' .date("d-m-Y", strtotime($date_validite_client)).'</strong></label><br>';}else{echo '<label>Passeport Fin Validée :<strong>&nbsp;' .date("d-m-Y", strtotime($passport_valid_client)).'</strong></label><br>';}?>
					<label>Téléphone :<strong>&nbsp;<?php echo $tel_client; ?></strong></label><br>
					<label>Email :<strong>&nbsp;<?php echo $email_client; ?></strong></label>
													
				</div>
                
                <div class="cadretitle">2ème Conducteur</div>
                <div>
														
					<?php include('../../function/select/select_2emecond.php'); ?>
														
				</div>
               
                 
            </td>
            
             <!-- content right -->
            <td style="width: 50%; vertical-align: top; text-align: justify;">
                <div class="cadretitle">DÉTAILS</div>
                <div>
					<label>Date de départ : <strong>&nbsp;<?php echo date("d-m-Y", strtotime($date_livraison)).' à '.$heure_livraison;?></strong></label><br>
					 <label>Date de retour :<strong>&nbsp;<?php echo date("d-m-Y", strtotime($date_reception)).' à '.$heure_reception;?></strong>&nbsp;
					 <?php
					 if($duree==1 || $duree==0){ $j="jour ";}else{ $j="jours ";}
					 $datetime_reception = new DateTime($date_reception.' '.$heure_reception);
					 $datetime_livraison = new DateTime($date_livraison.' '.$heure_livraison);
					 $interval = $datetime_reception->diff($datetime_livraison);
					 ?>
					 
					 ( <?php echo $interval->format('%d')." ".$j.", " .$interval->format('%h')."h" ?>  )
					 
					 </label><br>
					 <?php
					 if($_GET['drr']!="")
					 {
					 ?>
					 <label>Date réelle du retour :<strong>&nbsp;<?php echo date("d-m-Y", strtotime($_GET['drr'])).' à '.$_GET['trr'];?></strong> </label>
					 <?php } ?>
			    </div> 
                <?php if(isset($_GET['pcf'])=='yes') {
                    ?>
                  <table style="border-collapse: collapse;width: 100%;">
				<tbody>
						<tr>
							<td style="width: 40%;" class="styleth"></td>
							<td style="width: 20%;" class="styleth">Nbr jour</td>
							<td style="width: 20%;" class="styleth">Prix/jour</td>
							<td style="width: 20%;" class="styleth">Prix HT</td>
							
						</tr>
						<tr style="border-bottom: 1px solid #ddd;">
							<td style="width: 40%;border: 1px solid #ddd;padding: 8px;">Frais de la location</td>
							<td style="width: 20%;border: 1px solid #ddd;padding: 8px;"><?php if($duree==1 || $duree==0){echo $duree." jour";}else{echo $duree." jours";}?></td>
							<td style="width: 20%;border: 1px solid #ddd;padding: 8px;"><?php echo $prix_jour.' ' .$devis; ?></td>
							<td style="width: 20%;border: 1px solid #ddd;padding: 8px;"><?php $prixTTC=($prix_jour*$duree); echo number_format("$prixTTC",2,",",".").' '.$devis; ?></td>
							
						</tr>
                       
                        <?php
							if($frais_assurance>0)
							{
						?>
                        <tr style="border-bottom: 1px solid #ddd;">
							<td colspan="3" style="width: 40%;border: 1px solid #ddd;padding: 8px;">Frais d'assurance</td>
							<td style="width: 20%;border: 1px solid #ddd;padding: 8px;"><?php echo $frais_assurance.' ' .$devis; ?></td>
						</tr>
						<?php }?>
                        
                       	<?php  if($num_devis=="")
																	
																	{
																		 $tva_montant=0;
																		 $text_TTC="";
																	}
																	else
																	{
																		$text_TTC=" TTC";
																	
																	
																	?>
						<tr style="border-bottom: 1px solid #ddd;">
							<td colspan="3" style="width: 40%;border: 1px solid #ddd;padding: 8px;">TVA à <?php echo $tva.'%'; ?></td>
							<td style="width: 20%;border: 1px solid #ddd;padding: 8px;"><?php $tva_montant=($prixTTC*$tva)/100;echo number_format("$tva_montant",2,",",".").' '.$devis;?></td>
						</tr>
							<?php }?>										
                        
                         <tr style="border-bottom: 1px solid #ddd;">
							<td colspan="3" style="width: 40%;border: 1px solid #ddd;padding: 8px;">Total à payer <?php echo $text_TTC;?></td>
							<td style="width: 20%;border: 1px solid #ddd;padding: 8px;"><strong style="color: red;"><?php $Total_TTC=$prixTTC+$tva_montant+$frais_assurance;echo number_format("$Total_TTC",2,",",".").' '.$devis;?></strong></td>
						</tr>
                         
                         
                          <tr style="border-bottom: 1px solid #ddd;">
							<td colspan="3" style="width: 40%;border: 1px solid #ddd;padding: 8px;">Avance</td>
							<td style="width: 20%;border: 1px solid #ddd;padding: 8px;"><?php echo $prix_avance.' ' .$devis; ?></td>
						</tr>
						 
				</tbody>
	</table>
	<?php } ?>
                   <div class="cadretitle">ÉTAT DE LA VOITURE</div>
                  <div>
						<label>&nbsp;- Km de Départ : <strong>&nbsp;<?php if($km_depart>0){ echo $km_depart.' KM';} ?></strong></label><br>
						<label>&nbsp;- Km de Retour :<strong>&nbsp;<?php if($km_retour>0){ echo $km_retour.' KM';} ?></strong></label><br>
						<label>&nbsp;- Carburant :</label><br><img src="../../image/<?php echo $reservoir;?>"><br>
						
                  </div>
                  
                   <div class="cadretitle">Signature du client au retour</div><br>
                  <div style="border-width:1px; width: 98.5%; border-style:solid solid; border-color:black; text-align: center;">
														(avec date et heure)
                                                        <br>
                                                        <br>
                                                        <br>
                                                        <br>
                                                        <br>
													</div>
                
            </td>
            
            
        </tr>
    </table>
    <div class="cadretitle">DOMMAGES IDENTIFIÉS</div><br>
    <table style="width: 100%; height: 100px;">
        <tr>
            <td style="width: 25%;height: 100px; vertical-align: middle;"><img src="../../image/carvid2.png" style="height: 120px;"></td>
            <td style="width: 25%; height: 100px; vertical-align: top; text-align: center; border: 1px solid;"><strong>Départ</strong></td>
            <td style="width: 25%; height: 100px; vertical-align: top; text-align: center;border: 1px solid;"><strong >Retour</strong></td>
            <td style="width: 25%; height: 100px; vertical-align: middle; text-align: right;"><img src="../../image/carvid2.png" style="height: 120px;"></td>
        </tr>
    </table><br>
    <label style="font-size: 9pt; color: grey; text-align: justify; width: 100%;">* Je reconnais avoir pris connaissance
    des présentes conditions et je m'engage à respecter le règlement du contrat chez "<?php echo $nom_ste; ?>".
    </label>
    <br><br>
    <?php
    require_once __DIR__ . '/../../../function/contract_signature.php';
    $__pdfSigTid = !empty($_SESSION['tenant_id']) ? (int)$_SESSION['tenant_id'] : 1;
    $__pdfSig = !empty($num_contrat) ? gp_get_contract_signature($conn, $__pdfSigTid, (string)$num_contrat) : null;
    $__pdfSigDisk = ($__pdfSig && $__pdfSig['status'] === 'signed' && !empty($__pdfSig['signature_file']))
        ? (dirname(__DIR__, 3) . '/image/signatures/' . basename((string)$__pdfSig['signature_file']))
        : '';
    ?>
    <table style="width: 100%;">
        <tr>
            <td style="width: 50%; text-align: center; vertical-align: top;"><strong>Signature Agence</strong></td>
            <td style="width: 50%; text-align: center; vertical-align: top;">
                <strong>Signature Client*</strong>
                <?php if ($__pdfSigDisk !== '' && is_file($__pdfSigDisk)): ?>
                    <br><img src="../../image/signatures/<?php echo htmlspecialchars(basename((string)$__pdfSig['signature_file']), ENT_QUOTES, 'UTF-8'); ?>" style="max-height: 60px; max-width: 170px; margin-top: 4px;"><br>
                    <span style="font-size: 7.5pt; color: #059669;">Signé électroniquement le <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime((string)$__pdfSig['signed_at'])), ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </td>
        </tr>
    </table>
   
    
    
   
    
  
    
    
</page>