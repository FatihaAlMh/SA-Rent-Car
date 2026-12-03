<!-- connection DB -->
		<?php include('../../function/connection_BD/index.php');?>
<!-- info devis -->
		<?php include('../../function/select/select_contrat.php'); ?>
<!-- info compte -->
		<?php include('../../function/select/select_setting.php'); ?>
<style>
 

    .box{
        position: relative;
        display: inline-block; /* Make the width of box same as image */
    }
    
	 .box .text2{
        position: absolute;
        left:350px; 
        top: 220px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
        
		
    }
	
	 .box .text3{
        position: absolute;
        left:350px; 
        top: 240px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
    }
	 .box .text4{
        position: absolute;
        left:350px; 
        top: 270px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   .box .text5{
        position: absolute;
        left:350px; 
        top: 300px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   
	    .box .text6{
        position: absolute;
        left:150px; 
        top: 320px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   .box .text7{
        position: absolute;
        left:350px;     
        top: 340px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   .box .text8{
        position: absolute;
        left:350px; 
        top: 360px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   .box .text9{
        position: absolute;
        left:350px; 
        top: 380px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   
	   .box .text10{
        position: absolute;
        left: 150px;
        top: 400px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		      text-transform: capitalize;
       }
	   
	    .box .text11{
        position: absolute;
        left:350px;
        top: 435px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   .box .text12{
        position: absolute;
        left:350px;
        top: 475px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   
	   .box .text13{
        position: absolute;
        left:350px;
        top: 564px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   .box .text14{
        position: absolute;
        left:350px;
        top: 584px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   
	    .box .text15{
        position: absolute;
        left:350px; 
        top: 623px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   
	   .box .text16{
        position: absolute;
        left: 350px;
        top: 643px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   
	    .box .text17{
        position: absolute;
        left:350px;
        top: 690px;  /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		     text-transform: capitalize;
       }
	   
	   .box .text18{
								position: absolute;
        left:350px;
        top: 728px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   
	   
</style>

 
    <page backcolor="#FEFEFE" backbottom="0">
 		
				
				<div class="box" id="printableArea">
     	<img src="DPL_doc.png" style="width: 100%;">
 
		<div class="text2"><h5> <?php echo $nom_client; ?></h5></div>
		<div class="text3"><h5> <?php echo $prenom_client; ?> </h5></div>
		<div class="text4"><h5> <?php echo $cin_client; ?> </h5></div>
		<div class="text5"><h5> <?php echo $permis_client; ?> </h5></div>
		<div class="text6"><h5> <?php echo $adresse_client; ?> </h5></div>
		<div class="text7"><h5> <?php echo $ville_client; ?> </h5></div>
		<div class="text8"><h5> <?php echo $codepostal_client; ?>  </h5></div>
		<div class="text9"><h5> <?php echo $tel_client; ?></h5></div>
		<div class="text10"><h5> <?php echo $email_client; ?></h5></div>
		<div class="text11"><h5> <?php echo $matricule; ?> </h5></div>
		<div class="text12"><h5> <?php echo $nom_ste; ?> </h5></div>
		<div class="text13"><h5><?php echo date("d/m/Y", strtotime($date_livraison)); ?></h5></div>
		<div class="text14"><h5><?php echo $heure_livraison; ?></h5></div>
		<div class="text15"><h5><?php echo date("d/m/Y", strtotime($date_reception)); ?> </h5></div>
		<div class="text16"><h5><?php echo $heure_reception; ?></h5></div>
		<div class="text17"><h5> <?php echo $ville_agence; ?> </h5></div>
		<div class="text18"><h5> <?php echo date("d/m/Y", strtotime($dateinsert)); ?> </h5></div>
		
 
		
    </div>
      



</page>
		
		