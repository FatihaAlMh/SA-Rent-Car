<!-- connection DB -->
		<?php include('../../function/connection_BD/index.php');?>
<!-- info facture -->
		<?php include('../../function/select/select_facture.php'); ?>
<!-- info compte -->
		<?php include('../../function/select/select_setting.php'); ?>


<?php include('../../function/conv_N_LT.php'); ?>
<style type="text/css">
.styleth{border: 1px solid #ddd;padding: 4px;padding-top: 4px; padding-bottom: 4px; text-align: left; background-color: #074b9c; color: white;}

</style>

<page backcolor="#FEFEFE" style="font-size: 11pt;">
    <bookmark title="Lettre" level="0" ></bookmark>
    <table cellspacing="0" style="width: 100%; text-align: center; font-size: 14px">
        
            
            <?php echo $nom_ste; ?>
           
       
        
    </table>
    <br>
    <table>
    <tr>
        <td style="width:75%;"><small></small></td>
        <td style="width: 25%; text-align: right;">
                Fait le : <?php echo date("d-m-Y", strtotime($date_facture)).' à '.$ville_agence.', '.$pays; ?>
            </td>
            </tr>
            </table>
    <br>
    
    <table cellspacing="0" style="width: 100%; text-align: left; font-size: 11pt;">
        <tr>
            <td style="width:50%;"><small></small></td>
            <td style="width:50%; "><small>Facture pour,</small></td>
            
        </tr>
        <tr>
            <td style="width:50%;"><strong>Facture</strong></td>
            <?php if($type_client=="Particulier") { ?>
            <td style="width:50%; "><strong style="text-transform:uppercase"><?php echo $nom_client;?></strong> <strong style="text-transform:capitalize"><?php echo $prenom_client;?></strong></td>
            <?php } else { ?>
            <td style="width:50%; "><strong style="text-transform:capitalize"><?php echo $nom_ste_client; ?></strong></td>
            <?php } ?>
        </tr>
        <tr>
            <td style="width:50%;"><br></td>
            <?php if($type_client!="Particulier") { ?>
            <td style="width:50%;text-transform:capitalize "><?php echo $adresse_ste;?></td> 
            <?php } ?>
        </tr>
        <tr>
            <td style="width:50%;"></td>
            <?php if($type_client!="Particulier") { ?>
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
        <b>Objet : &laquo;Facture pour location de voiture &raquo;</b><br>
        Facture N° : <strong style="color: red;"><?php echo $num_facture; ?></strong><br>
       
    </p>
    <br>
    
    
    <table style="border-collapse: collapse;width: 100%;">
				<tbody>
						<tr>
							<td style="width: 52%;" class="styleth">Détails</td>
							<td style="width: 16%;" class="styleth">Nombre de jour</td>
							<td style="width: 16%;" class="styleth">Prix/jour</td>
							<td style="width: 16%;" class="styleth">Total</td>
							
						</tr>
						<tr style="border-bottom: 1px solid #ddd;">
							<td style="width: 52%;border: 1px solid #ddd;padding: 8px;"><?php echo $marque.' '.$modele.' ~~ ('.$Carburant.')'; ?> [<?php echo date("d-m-Y", strtotime($date_livraison)).' au '.date("d-m-Y", strtotime($date_reception));?>]</td> 
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php if($duree==1 || $duree==0){echo $duree." jour";}else{echo $duree." jours";}?></td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php echo $prix_jour.' ' .$devis; ?></td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php $prixJT=$prix_jour*$duree; echo number_format("$prixJT",2,",",".").' '.$devis; ?></td>
							
						</tr>
                        <tr style="border-bottom: 1px solid #ddd;">
							<td colspan="3" style="width: 52%;border: 1px solid #ddd;padding: 8px;">Frais du retard</td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php echo $frais_retard.' ' .$devis; ?></td>
						</tr>
                        
                        <tr style="border-bottom: 1px solid #ddd;">
							<td colspan="3" style="width: 52%;border: 1px solid #ddd;padding: 8px;">Frais d'assurance</td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php echo $frais_assurance.' ' .$devis; ?></td>
						</tr>
                        
                        <tr style="border-bottom: 1px solid #ddd;">
							<td colspan="3" style="width: 52%;border: 1px solid #ddd;padding: 8px;">Frais supplémentaires2</td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php echo $frais_supl.' ' .$devis; ?></td>
						</tr>
						
						 <tr style="border-bottom: 1px solid #ddd;">
							<td colspan="3" style="width: 52%;border: 1px solid #ddd;padding: 8px;">Total HT</td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php $prixHT=$prixJT+$frais_retard+$frais_assurance+$frais_supl; echo number_format("$prixHT",2,",",".").' '.$devis; ?></td>
						</tr>
						
						<tr style="border-bottom: 1px solid #ddd;">
							<td colspan="3" style="width: 52%;border: 1px solid #ddd;padding: 8px;">TVA à <?php echo $tva.'%'; ?></td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><?php $tva_montant=($prixHT*$tva)/100;echo number_format("$tva_montant",2,",",".").' '.$devis;?></td>
						</tr>
						<tr style="border-bottom: 1px solid #ddd;">
							<td colspan="3" style="width: 52%;border: 1px solid #ddd;padding: 8px;"><strong style="color: red;">Total TTC</strong></td>
							<td style="width: 16%;border: 1px solid #ddd;padding: 8px;"><strong style="color: red;"><?php $PrixTTC=$prixHT+$tva_montant;echo number_format("$PrixTTC",2,",",".").' '.$devis;?></strong></td>
						</tr>
				</tbody>
	</table>
    
    
      <table style="margin-bottom: 0px;margin-top: 20px; width: 100%;">
        	<tbody>
        	    
                    <tr>
                        <td style="width: 100%;border: 1px dashed; padding: 5px;">
                             Arrête la présente facture à la somme de <strong style="font-weight:bold; font-size:16px;"><?php echo $b = NumToStr::eurosFr($PrixTTC);  ?> </strong><?php echo $devis; ?>
    										        
                        </td>
                         
                        
                    </tr>
            </tbody>
    </table>
     <br>
    - La devise utilisée <strong>"<?php echo $devis; ?>"</strong> représente: <strong><?php echo $devis_represente; ?></strong><br>
   
    
    <?php
    require_once dirname(__DIR__, 3) . '/function/qr_doc_helper.php';
    $__pdfQrTid = !empty($_SESSION['tenant_id']) ? (int)$_SESSION['tenant_id'] : 1;
    $__pdfQrRef = (string)($num_facture ?? $_GET['num_facture'] ?? '');
    $__pdfQrUrl = gp_doc_verify_url('facture', $__pdfQrRef, $__pdfQrTid);
    ?>
    <br><br><br>
    <nobreak>
        <table cellspacing="0" style="width: 100%; text-align: left;">
            <tr>
                <td style="width:60%; vertical-align: top;">
                    <qrcode value="<?php echo htmlspecialchars($__pdfQrUrl, ENT_QUOTES, 'UTF-8'); ?>" ec="M" style="width: 24mm; background-color: white; color: #0b2a52;"></qrcode>
                    <br><span style="font-size: 8pt; color: #555;">Scannez pour vérifier l'authenticité de la facture</span>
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