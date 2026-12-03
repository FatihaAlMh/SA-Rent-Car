<!-- connection DB -->
		<?php include('../../function/connection_BD/index.php');?>
<!-- info compte -->
		<?php include('../../function/select/select_setting.php');?>
<style type="text/css">
.cadretitle{
    margin: 5px 5px 0 0px !important;
    text-align: center;
    border: 1px solid rgb(185, 184, 184);
    padding: 5px 0;
}
.styleth{border: 1px solid #ddd;padding: 4px;padding-top: 4px; padding-bottom: 4px; text-align: left; background-color: #074b9c; color: white;}

</style>

<page backcolor="#FEFEFE" style="font-size: 11pt;">
    <table cellspacing="0" style="width: 100%; text-align: left; font-size: 14px">
        <tr>
            
            
            <td style="width: 75%; color: #444444;">
                <strong><?php echo $nom_ste; ?></strong><br>
                <?php echo $adresse; ?><br>
                <?php echo $ville.', '.$pays; ?><br>
                Téléphone: <?php echo $tel_compte; ?><br>
                Fax: <?php echo $fax; ?><br>
                Email: <?php echo $email_compte; ?><br>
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
    <div style="text-align: center; font-weight: bold;">
     <strong style="color: red;">Liste des Véhicules</strong></div>
    
    <hr style="border: 0;border-top: 1px solid #eee;border-bottom: 0;">
    
    	<table  style="border-collapse: collapse;width: 100%;">
										<thead>
											<tr>
												<th style="width: 25%;" class="styleth">Matricule</th>
												<th style="width: 25%;" class="styleth">Marque</th>
												<th style="width: 25%;" class="styleth">Modèle</th>
												<th style="width: 25%;" class="styleth">Carburant</th>
											</tr>
										</thead>
										<tbody>
										<!-- list car -->
                                        <?php include('../../function/select_pdf/list_car_pdf.php');?>               
                                            
                                            
											
										</tbody>
									</table>
								
    
    
    
    
    
   
</page>