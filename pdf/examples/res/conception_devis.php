<!-- connection DB -->
		<?php include('../../function/connection_BD/index.php');?>
<!-- info devis -->
		<?php include('../../function/select/select_devis.php'); ?>
<!-- info compte -->
		<?php include('../../function/select/select_setting.php'); ?>
<?php include('../../function/conv_N_LT.php'); ?>
<style type="text/css">
.styleth{border: 1px solid #ddd;padding: 4px;padding-top: 4px; padding-bottom: 4px; text-align: left; background-color: #074b9c; color: white;}

</style>
<page backcolor="#FEFEFE" style="font-size: 11pt;">
    <bookmark title="Lettre" level="0" ></bookmark>
    <?php
        $__logoFile = trim((string)($image ?? ''));
        $__logoDisk = dirname(__DIR__, 3) . '/image/logo/' . $__logoFile;
        $__hasLogo  = ($__logoFile !== '' && is_file($__logoDisk));
    ?>
    <table cellspacing="0" style="width: 100%; text-align: left; font-size: 13px">
        <tr>
            <td style="width: 75%; color: #444444;">
                <strong style="font-size: 16px; color: #074b9c;"><?php echo htmlspecialchars((string)($nom_ste ?? '')); ?></strong><br>
                <?php if (!empty($adresse_agence ?? $adresse ?? '')): ?><?php echo htmlspecialchars((string)($adresse_agence ?? $adresse ?? '')); ?><br><?php endif; ?>
                <?php if (!empty($ville_agence ?? $ville ?? '')): ?><?php echo htmlspecialchars((string)($ville_agence ?? $ville ?? '')); ?><?php echo !empty($pays) ? ', ' . htmlspecialchars((string)$pays) : ''; ?><br><?php endif; ?>
                <?php if (!empty($tel_agence ?? $tel_compte ?? '')): ?>Téléphone: <?php echo htmlspecialchars((string)($tel_agence ?? $tel_compte ?? '')); ?><br><?php endif; ?>
                <?php if (!empty($email_agence ?? $email_compte ?? '')): ?>Email: <?php echo htmlspecialchars((string)($email_agence ?? $email_compte ?? '')); ?><br><?php endif; ?>
                <?php if (!empty($siteweb)): ?>Site web: <?php echo htmlspecialchars((string)$siteweb); ?><?php endif; ?>
            </td>
            <td style="width: 25%; text-align: right; vertical-align: middle;">
                <?php if ($__hasLogo): ?>
                    <img style="max-width: 100%; max-height: 75px;" src="../../image/logo/<?php echo htmlspecialchars($__logoFile); ?>" alt="Logo">
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <br>
    
    <table cellspacing="0" style="width: 100%; text-align: left; font-size: 11pt;">
        <tr>
            <td style="width:50%;"><small></small></td>
            <td style="width:50%; "><small>Devis pour,</small></td>
            
        </tr>
        <tr>
            <td style="width:50%;"><strong>Devis</strong></td>
            <?php if($type=="Particulier") { ?>
            <td style="width:50%; "><strong style="text-transform:uppercase"><?php echo $nom;?></strong> <strong style="text-transform:capitalize"><?php echo $prenom;?></strong></td>
            <?php } else { ?>
            <td style="width:50%; "><strong style="text-transform:capitalize"><?php echo $nom_ste_client; ?></strong></td>
            <?php } ?>
        </tr>
        <tr>
            <td style="width:50%;"></td>
            <?php if($type!="Particulier") { ?>
            <td style="width:50%;text-transform:capitalize "><?php echo $adresse_ste;?></td> 
            <?php } ?>
        </tr>
        <tr>
            <td style="width:50%;"></td>
            <?php if($type!="Particulier") { ?>
            <td style="width:50%; text-transform:capitalize; "><strong style="text-transform:uppercase; ">ICE:</strong><?php echo  $ice_client;?></td> 
            <?php } ?>
        </tr>
        <tr>
            <td style="width:50%;"></td>
            <td style="width:50%; "></td> 
        </tr>
        <tr>
            <td style="width:50%;"></td>
            <td style="width:50%; "></td> 
        </tr>
        <tr>
            <td style="width:50%;"></td>
            <td style="width:50%; "></td> 
        </tr>
     
       
    </table>
    <hr style="border: 0;border-top: 1px solid #eee;border-bottom: 0;">
    
    
    <p>
        <b>Objet : &laquo;Devis pour location de voiture &raquo;</b><br>
        Devis N° : <strong style="color: red;"><?php echo $num_devis; ?></strong><br>
       
    </p>
    <br>
    
    
    <table style="border-collapse: collapse;width: 100%;">
				<tbody>
						<tr>
							<td style="width: 20%;" class="styleth">Vehicule</td>
							<td style="width: 16%;" class="styleth">Du</td>
							<td style="width: 16%;" class="styleth">À</td>
							<td style="width: 16%;" class="styleth">Durée</td>
							<td style="width: 16%;" class="styleth">Prix</td>
							<td style="width: 16%;" class="styleth">Prix total HT</td>
						</tr>
						<tr style="border-bottom: 1px solid #ddd;">
							<td style="width: 20%;border: 1px solid #ddd;padding: 8px;"><?php echo $marque.' '.$modele.' ~~ ' .$matricule.' ('.$Carburant.')'; ?></td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php echo date("d-m-Y", strtotime($date_livraison));?></td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php echo date("d-m-Y", strtotime($date_reception));?></td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php if($duree==1 || $duree==0){echo $duree." jour";}else{echo $duree." jours";}?>	</td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php echo $prix_jour.' ' .$devis; ?></td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php $prixTTC=$prix_jour*$duree; echo number_format("$prixTTC",2,",",".").' '.$devis;?></td>
						</tr>
							<tr>
								<td colspan="4" style="border: 1px solid #ddd; border-right:0;"></td>
								<td style="border: 1px solid #ddd; border-left:0;">Total HT</td>
								<td style="border: 1px solid #ddd;"><strong><?php echo  number_format("$prixTTC",2,",",".").' '.$devis;?></strong></td>
							</tr>
							<?php
        	    $tva_montant=($prixTTC*$tva)/100;
        	    $Total_TTC=$prixTTC+$tva_montant;
        	    ?>
							<tr>
								<td colspan="4" style="border: 1px solid #ddd; border-right:0;"></td>
								<td style="border: 1px solid #ddd; border-left:0;">TVA à <?php echo $tva.'%'; ?></td>
								<td style="border: 1px solid #ddd;"><strong><?php echo number_format("$tva_montant",2,",",".").' '.$devis;?></strong></td>
							</tr>
							
							<tr>
								<td colspan="4" style="border: 1px solid #ddd; border-right:0;"></td>
								<td style="border: 1px solid #ddd; border-left:0;">Total TTC</td>
								<td style="border: 1px solid #ddd;"><strong style="color: red;"><?php echo number_format("$Total_TTC",2,",",".").' '.$devis;?></strong></td>
							</tr>
				</tbody>
	</table>
    
    <table style="margin-bottom: 0px;margin-top: 20px; width: 100%;">
        	<tbody>
        	    
                    <tr>
                        <td style="width: 100%;border: 1px dashed; padding: 5px;">
                             Arrête le présent devis à la somme de <strong style="font-weight:bold; font-size:16px;"><?php echo $b = NumToStr::eurosFr($Total_TTC);  ?></strong><?php echo $devis; ?>
    										        
                        </td>
                         
                        
                    </tr>
            </tbody>
    </table>
    
    
   
    <br>
    - Ce devis est valable jusqu'au : <strong><?php echo date('d-m-Y', strtotime($duree_validite.' days', strtotime($dateinsert))); ?></strong><br>
    - Le mode de réglement pour ce devis est : <strong><?php echo $mode_reglm; ?></strong><br>
    - Le condition de réglement pour ce devis est : <strong><?php echo $condiction_reglm; ?></strong><br>
    - La devise utilisée <strong>"<?php echo $devis; ?>"</strong> représente: <strong><?php echo $devis_represente; ?></strong><br>
    
    <?php
    require_once dirname(__DIR__, 3) . '/function/qr_doc_helper.php';
    $__pdfQrTid = !empty($_SESSION['tenant_id']) ? (int)$_SESSION['tenant_id'] : 1;
    $__pdfQrRef = (string)($id ?? $_GET['id_devis'] ?? $num_devis ?? '');
    $__pdfQrUrl = gp_doc_verify_url('devis', $__pdfQrRef, $__pdfQrTid);
    ?>
    <br><br><br>
    <nobreak>
        <table cellspacing="0" style="width: 100%; text-align: left;">
            <tr>
                <td style="width:60%; vertical-align: top;">
                    <qrcode value="<?php echo htmlspecialchars($__pdfQrUrl, ENT_QUOTES, 'UTF-8'); ?>" ec="M" style="width: 24mm; background-color: white; color: #0b2a52;"></qrcode>
                    <br><span style="font-size: 8pt; color: #555;">Scannez pour vérifier l'authenticité du devis</span>
                </td>
                <td style="width:40%; text-align: center; vertical-align: top;">
                    Cachet et Signature résponsable de<br>
                   <strong><?php echo $nom_ste; ?></strong><br>
                </td>
            </tr>
        </table>
    </nobreak>
    
   <page_footer style="text-align: center;"> 
            <hr style="border: 0;border-top: 1px solid #eee;border-bottom: 0;">
			<strong><?php echo $nom_ste; ?> </strong> - BANK: <?php echo $nom_bank; ?> RIB: <?php echo $RIB; ?> - R.C.: <?php echo $rc; ?> - Patente: <?php echo $patente; ?> - IF: <?php echo $idf; ?> - CNSS: <?php echo $cnss; ?>  -ICE: <?php echo $ice; ?>

    </page_footer>   
</page>