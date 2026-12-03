<!-- connection DB -->
		<?php include('../../function/connection_BD/index.php');?>
<!-- info devis -->
		<?php include('../../function/select/select_infraction.php'); ?>
<!-- info compte -->
		<?php include('../../function/select/select_setting.php'); ?>
<style>
 

    .box{
        position: relative;
        display: inline-block; /* Make the width of box same as image */
    }
    .box .text1{
        position: absolute;
        left:350px; 
        top: 120px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       
    }
	 .box .text2{
        position: absolute;
        left:250px; 
        top: 183px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
        
		
    }
	
	 .box .text3{
        position: absolute;
        left:250px; 
        top: 204px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
    }
	 .box .text4{
        position: absolute;
        left:250px; 
        top: 235px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   .box .text5{
        position: absolute;
        left:250px; 
        top: 275px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   
	    .box .text6{
        position: absolute;
        left:250px; 
        top: 295px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   .box .text7{
        position: absolute;
        left:250px;     
        top: 315px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   .box .text8{
        position: absolute;
        left:250px; 
        top: 337px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   .box .text9{
        position: absolute;
        left:130px; 
        top: 357px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   
	   .box .text10{
        position: absolute;
        left: 80px;
        top: 392px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		      text-transform: capitalize;
       }
	   
	    .box .text11{
        position: absolute;
        left:320px;
        top: 392px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   .box .text12{
        position: absolute;
        left:390px;
        top: 430px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   
	   .box .text13{
        position: absolute;
        left:250px;
        top: 485px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   .box .text14{
        position: absolute;
        left:250px;
        top: 504px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   
	    .box .text15{
        position: absolute;
        left:130px; 
        top: 525px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   
	   .box .text16{
        position: absolute;
        left: 80px;
        top: 560px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
       }
	   
	    .box .text17{
        position: absolute;
        left:320px;
        top: 560px;  /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		     text-transform: capitalize;
       }
	   
	   .box .text18{
								position: absolute;
        left:300px;
        top: 595px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   
	    .box .text19{
        position: absolute;
        left:300px;
        top: 640px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: uppercase;
       }
	   
	    .box .text20{
        position: absolute;
        left:260px;
        top: 672px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		      text-transform: capitalize;
       }
	   
	    .box .text21{
        position: absolute;
        left:260px;
        top: 693px; /* Adjust this value to move the positioned div up and down */
        font-family: Arial,sans-serif;
        color: #000;
		text-transform: capitalize;
        
       }
 
</style>

 
    <page backcolor="#FEFEFE">
 		
				
				<div class="box" id="printableArea">
     	<img src="infraction_doc.png" style="width: 100%;">
  <div class="text1"><h5> <?php echo $num_infraction;?></h5></div>
		<div class="text2"><h5> <?php echo  $nom_repre; ?></h5></div>
		<div class="text3"><h5> <?php echo $prenom_repre?> </h5></div>
		<div class="text4"><h5> <?php echo  $cin_repre; ?> </h5></div>
		<div class="text5"><h5> <?php echo  $tel_compte; ?> </h5></div>
		<div class="text6"><h5> <?php echo  $email_compte; ?> </h5></div>
		<div class="text7"><h5> <?php echo  $nom_repre.' '.$prenom_repre; ?></h5></div>
		<div class="text8"><h5> <?php  echo  $nom_ste; ?>  </h5></div>
		<div class="text9"><h5> <?php  echo  $adresse; ?> </h5></div>
		<div class="text10"><h5> <?php  echo  $ville; ?></h5></div>
		<div class="text11"><h5> <?php  echo  $codepostal; ?> </h5></div>
		<div class="text12"><h5> <?php echo $matricule; ?> </h5></div>
		<div class="text13"><h5> <?php echo $nom_client; ?> </h5></div>
		<div class="text14"><h5> <?php echo $prenom_client; ?> </h5></div>
		<div class="text15"><h5> <?php echo $adresse_client; ?> </h5></div>
		<div class="text16"><h5> <?php echo  $ville_client; ?></h5></div>
		<div class="text17"><h5> <?php echo  $codepostal_client; ?> </h5></div>
		<div class="text18"><h5> <?php echo  $cin_client; ?> </h5></div>
		<div class="text19"><h5> <?php echo  $npermis_client; ?> </h5></div>
	    <div class="text20"><h5> <?php echo $ville_agence; ?> </h5></div>
		<div class="text21"><h5> <?php echo  $dateinsert; ?>  </h5></div>
	 
		
    </div>
      



</page>
		
		