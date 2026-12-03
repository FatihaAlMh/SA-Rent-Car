<?php
session_start();
if(!$_SESSION["id_Gbutkm"]) {
    echo '<script>window.location.href = "login.php"; </script>';
}
?>
<!doctype html>
<html lang="en">
	
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<!-- Required meta tags -->
		
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Meta -->
		<meta name="description" content="Application Gestion Location Voiture">
		<link rel="shortcut icon" href="img/fav.png" />

		<!-- *************
			************ Required JavaScript Files *************
		************* -->
		<!-- Required jQuery first, then Bootstrap Bundle JS -->
		<script src="js/jquery.min.js"></script>
		 <script>
            //1
$(document).ready(function(){
 $(document).on('change', '#file_Cartegrise', function(){
  var name = document.getElementById("file_Cartegrise").files[0].name;
  var form_data = new FormData();
  var ext = name.split('.').pop().toLowerCase();
  if(jQuery.inArray(ext, ['pdf']) == -1) 
  {
   alert("Invalid pdf File");
  }
  var oFReader = new FileReader();
  oFReader.readAsDataURL(document.getElementById("file_Cartegrise").files[0]);
  var f = document.getElementById("file_Cartegrise").files[0];
  var fsize = f.size||f.fileSize;
  
   form_data.append("file_Cartegrise", document.getElementById('file_Cartegrise').files[0]);
   $.ajax({
    url:"function/upload_live/upload_Carte_grise.php?idfolder=<?php echo $_GET['idfolder']; ?>",
    method:"POST",
    data: form_data,
    contentType: false,
    cache: false,
    processData: false,
    beforeSend:function(){
     $('#uploaded_pdf1').html("<label class='text-success'>PDF Uploading...</label>");
    },   
    success:function(data)
    {
     $('#uploaded_pdf1').html(data);
    }
   });

 });
});


//2

$(document).ready(function(){
 $(document).on('change', '#file_Assurance', function(){
  var name = document.getElementById("file_Assurance").files[0].name;
  var form_data = new FormData();
  var ext = name.split('.').pop().toLowerCase();
  if(jQuery.inArray(ext, ['pdf']) == -1) 
  {
   alert("Invalid pdf File");
  }
  var oFReader = new FileReader();
  oFReader.readAsDataURL(document.getElementById("file_Assurance").files[0]);
  var f = document.getElementById("file_Assurance").files[0];
  var fsize = f.size||f.fileSize;
  
   form_data.append("file_Assurance", document.getElementById('file_Assurance').files[0]);
   $.ajax({
    url:"function/upload_live/upload_file_Assurance.php?idfolder=<?php echo $_GET['idfolder']; ?>",
    method:"POST",
    data: form_data,
    contentType: false,
    cache: false,
    processData: false,
    beforeSend:function(){
     $('#uploaded_pdf2').html("<label class='text-success'>PDF Uploading...</label>");
    },   
    success:function(data)
    {
     $('#uploaded_pdf2').html(data);
    }
   });

 });
});


//3

$(document).ready(function(){
 $(document).on('change', '#file_Visitetechnique', function(){
  var name = document.getElementById("file_Visitetechnique").files[0].name;
  var form_data = new FormData();
  var ext = name.split('.').pop().toLowerCase();
  if(jQuery.inArray(ext, ['pdf']) == -1) 
  {
   alert("Invalid pdf File");
  }
  var oFReader = new FileReader();
  oFReader.readAsDataURL(document.getElementById("file_Visitetechnique").files[0]);
  var f = document.getElementById("file_Visitetechnique").files[0];
  var fsize = f.size||f.fileSize;
  
   form_data.append("file_Visitetechnique", document.getElementById('file_Visitetechnique').files[0]);
   $.ajax({
    url:"function/upload_live/upload_file_Visitetechnique.php?idfolder=<?php echo $_GET['idfolder']; ?>",
    method:"POST",
    data: form_data,
    contentType: false,
    cache: false,
    processData: false,
    beforeSend:function(){
     $('#uploaded_pdf3').html("<label class='text-success'>PDF Uploading...</label>");
    },   
    success:function(data)
    {
     $('#uploaded_pdf3').html(data);
    }
   });

 });
});



//4

$(document).ready(function(){
 $(document).on('change', '#file_Autorisation', function(){
  var name = document.getElementById("file_Autorisation").files[0].name;
  var form_data = new FormData();
  var ext = name.split('.').pop().toLowerCase();
  if(jQuery.inArray(ext, ['pdf']) == -1) 
  {
   alert("Invalid pdf File");
  }
  var oFReader = new FileReader();
  oFReader.readAsDataURL(document.getElementById("file_Autorisation").files[0]);
  var f = document.getElementById("file_Autorisation").files[0];
  var fsize = f.size||f.fileSize;
  
   form_data.append("file_Autorisation", document.getElementById('file_Autorisation').files[0]);
   $.ajax({
    url:"function/upload_live/upload_file_Autorisation.php?idfolder=<?php echo $_GET['idfolder']; ?>",
    method:"POST",
    data: form_data,
    contentType: false,
    cache: false,
    processData: false,
    beforeSend:function(){
     $('#uploaded_pdf4').html("<label class='text-success'>PDF Uploading...</label>");
    },   
    success:function(data)
    {
     $('#uploaded_pdf4').html(data);
    }
   });

 });
});




//5

$(document).ready(function(){
 $(document).on('change', '#file_Vignette', function(){
  var name = document.getElementById("file_Vignette").files[0].name;
  var form_data = new FormData();
  var ext = name.split('.').pop().toLowerCase();
  if(jQuery.inArray(ext, ['pdf']) == -1) 
  {
   alert("Invalid pdf File");
  }
  var oFReader = new FileReader();
  oFReader.readAsDataURL(document.getElementById("file_Vignette").files[0]);
  var f = document.getElementById("file_Vignette").files[0];
  var fsize = f.size||f.fileSize;
  
   form_data.append("file_Vignette", document.getElementById('file_Vignette').files[0]);
   $.ajax({
    url:"function/upload_live/upload_file_Vignette.php?idfolder=<?php echo $_GET['idfolder']; ?>",
    method:"POST",
    data: form_data,
    contentType: false,
    cache: false,
    processData: false,
    beforeSend:function(){
     $('#uploaded_pdf5').html("<label class='text-success'>PDF Uploading...</label>");
    },   
    success:function(data)
    {
     $('#uploaded_pdf5').html(data);
    }
   });

 });
});
</script>

		<script src="js/bootstrap.bundle.min.js"></script>
		<script src="js/moment.js"></script>
		<script src='js/validation.min.js'></script>


		<!-- *************
			************ Vendor Js Files *************
		************* -->
		<script src="vendor/bs-select/bs-select.min.js"></script>
		
		

		<!-- Main Js Required -->
		<script src="js/main.js"></script>
		<!-- css Upload img -->
		 
		<link rel="stylesheet" href="css/upload_multiple.css">
		<!-- *************
			************ Common Css Files *************
			************ -->
		
		<!-- Bootstrap css -->
		<link rel="stylesheet" href="css/bootstrap.min.css">
		
		<!-- Icomoon Font Icons css -->
		<link rel="stylesheet" href="fonts/style.css">
		<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">


		<!-- Main css -->
		<link rel="stylesheet" href="css/main.css">
		<!-- Notify -->
		<link rel="stylesheet" href="vendor/notify/notify-flat.css" />
			<!-- Gallery css -->
		<link rel="stylesheet" href="vendor/gallery/gallery.css">


		<!-- *************
			************ Vendor Css Files *************
		************ -->
		<!-- Bootstrap Select CSS -->
		<link rel="stylesheet" href="vendor/bs-select/bs-select.css" />
		<!-- Datepicker css -->
		<link rel="stylesheet" href="vendor/datepicker/css/classic.css" />
		<link rel="stylesheet" href="vendor/datepicker/css/classic.date.css" />
		
		<!-- Minicolor -->
		<script src="minicolors/bootstrap.min.js"></script>
		<script src="minicolors/jquery.minicolors.js"></script>
		<link rel="stylesheet" href="minicolors/jquery.minicolors.css">
		<!-- Steps Wizard CSS -->
		<link rel="stylesheet" href="vendor/wizard/jquery.steps.css" />
		
	 <style>
	     .bootstrap-select:not([class*=col-]):not([class*=form-control]):not(.input-group-btn){width:100%;}
	  </style>
	 
	
	  
		
	 
		
		<script>
    $(document).ready( function() {

      $('.demo').each( function() {
        
        $(this).minicolors({
          control: $(this).attr('data-control') || 'hue',
          defaultValue: $(this).attr('data-defaultValue') || '',
          format: $(this).attr('data-format') || 'hex',
          keywords: $(this).attr('data-keywords') || '',
          inline: $(this).attr('data-inline') === 'true',
          letterCase: $(this).attr('data-letterCase') || 'lowercase',
          opacity: $(this).attr('data-opacity'),
          position: $(this).attr('data-position') || 'bottom',
          swatches: $(this).attr('data-swatches') ? $(this).attr('data-swatches').split('|') : [],
          change: function(value, opacity) {
            if( !value ) return;
            if( opacity ) value += ', ' + opacity;
            if( typeof console === 'object' ) {
              console.log(value);
            }
          },
          theme: 'bootstrap'
        });

      });

    });
  </script>
  <script>
     //$.validator.messages.required = 'remplire';
    
  </script>
 <!-- validation -->
 <script src="function/validation/car.js"></script>

	</head>
	<body>

		<!-- Loading starts-->
		<div id="loading-wrapper">
			<div class='spinner-wrapper'>
				<div class='spinner'>
					<div class='inner'></div>
				</div>
				<div class='spinner'>
					<div class='inner'></div>
				</div>
				<div class='spinner'>
					<div class='inner'></div>
				</div>
				<div class='spinner'>
					<div class='inner'></div>
				</div>
				<div class='spinner'>
					<div class='inner'></div>
				</div>
				<div class='spinner'>
					<div class='inner'></div>
				</div>
			</div>
		</div> 
		<!-- Loading ends -->


		<!-- *************
			************ Header section start *************
		************* -->


		<!-- Header start -->
				<?php include("function/header.php"); 
		include("function/select/select_role_session.php");
  if($vehicule_session=='no')
		{
			echo"<script>window.open('error.php', '_self');</script>  ";  
		}
		
		?>
		<!-- Header end -->

		<!-- *************
			************ Header section end *************
		************* -->


		<div class="container-fluid">


			<!-- Navigation start -->
			<?php include("function/menu.php"); ?>
			<!-- Navigation end -->


			<!-- *************
				************ Main container start *************
			************* -->
			<div class="main-container">
<?php include('function/select/select_car.php'); ?>

				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Véhicules</li>
						<li class="breadcrumb-item active">Modifier véhicule</li>
					</ol>
					
				</div>
				<!-- Page header end -->



				<!-- Content wrapper start -->
				<div class="content-wrapper">
				    <div class="row gutters">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<form method="POST" enctype="multipart/form-data" id="contact" action="#"   role="form">
    <div>
   <h3>Info Géneral</h3>
        
								<section>
									<div class="row gutters">
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="marque">Marque<small style="color: red;">*</small></label>
											<select class="form-control form-control-lg required" data-live-search="true" name="marque" style="border: 1px solid #c4c9da;" id="marque">
												    <option value="">Spécifiez...</option>
												<?php include("function/marquecar.php"); ?>
											</select>
											</div>                                                                                     
										</div>
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Matricule">Matricule<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg required" id="Matricule" placeholder="Matricule" name="matricule" value="<?php echo $matricule;?>">
											</div>
										
										</div>
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Modèle">Modèle<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg required" id="Modèle" placeholder="Modèle" name="modele" value="<?php echo $modele; ?>">
											</div>
										</div>
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="châssis">Numéro du châssis</label>
												<input type="text" class="form-control form-control-lg" id="châssis" placeholder="Numéro du châssis" name="num_chas" value="<?php echo $num_chas; ?>">
											</div>
										</div>
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="id_agence">Agence<small style="color: red;">*</small></label>
												<select class="form-control form-control-lg required" style="border: 1px solid #c4c9da;" data-live-search="true" name="id_agence" id="id_agence">
												<option value="">Spécifiez...</option>
													<?php  include("function/list_deroulant/deroulant_agence.php"); ?>
											</select>
											</div>
										</div>
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
											<label for="id_categorie">Catégorie<small style="color: red;">*</small></label>
											<select class="form-control form-control-lg required" style="border: 1px solid #c4c9da;" data-live-search="true" name="id_categorie" id="id_categorie">
												    <option value="">Spécifiez...</option>
													<?php  include("function/list_deroulant/deroulant_catgs.php"); ?>
											</select>
											</div>                                                                                     
										</div>
										
										
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="hue-demo">Couleur<small style="color: red;">*</small></label>
												 <input type="text" id="hue-demo" class="form-control form-control-lg demo" data-control="hue"  name="couleur" value="<?php echo $couleur; ?>">
											</div>
										 </div>
										 <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="nbrporte">Nombre Porte<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg required" id="nbrporte" placeholder="Nombre Porte" min="0" name="nbr_porte_vehicule" value="<?php echo $nbr_porte_vehicule; ?>">
											</div>
										</div>
										 
										 <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Carburantmoteur">Carburant moteur<small style="color: red;">*</small></label>
												<select class="form-control selectpicker required" data-live-search="true" name="Carburant" id="Carburant">
												<option value="">Spécifiez...</option>
												<option>Diesel</option>
												<option>Essence</option>
												<option>Electrique</option>
											</select>
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="CompteurKM">Compteur KM</label>
												<input type="number" class="form-control form-control-lg" id="CompteurKM" placeholder="Compteur KM" min="0" name="km_compteur" value="<?php echo $km_compteur; ?>">
											</div>
										</div>
										
									 
										
										
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Prix/jour">Prix/jour<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg required" id="Prix/jour" placeholder="Prix/jour" name="prix_jour" min="0"  value="<?php echo $prix_jour; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group" >
												<label for="etat_voiture">Etat Voiture</label>
												<select class="form-control selectpicker required" id="etat_voiture" data-live-search="true" name="etat_voiture">
												<option value="Park">Parc</option>
												<option value="reparation">Reparation</option>
												<option value="vendu">Vendu</option>
												<option value="Reforme">Reforme</option>
												
											</select>
											</div>
										</div>
										
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group" >
												<label for="imageUpload">Image Voiture</small></label>
												<div class="upload">
                                                <input class="upload__input" type="file" name="image"  accept="image/*"  id="multiFiles"/>
									            <div class="upload__files">
									                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											            <img src="image/car/<?php echo $image;?>" class="effects img-fluid"/>
											        </div>
									            </div>
                                            </div>
										
											</div>
											
										</div>
										
						 
									
									</div>
									</section>
         <h3>Alertes</h3>
								<section>
									<div class="row gutters">
							            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="assurance">Assurance<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg required" placeholder="Assurance" id="assurance" name="assurance" value="<?php echo $assurance; ?>">
											</div>
										</div>
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Visitetechnique">Visite technique<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg required" placeholder="Visite technique" id="visit_tech" name="visit_tech" value="<?php echo $visit_tech; ?>">
											</div>
										</div>
										
										 
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="cartegrise">Carte grise<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg required" placeholder="Carte grise" id="cartegrise" name="cartegrise" value="<?php echo $cartegrise;?>">
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="vignette">Vignette<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg required" placeholder="Vignette" id="vignette" name="vignette" value="<?php echo $vignette;?>">
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="autorisation">Autorisation<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg required" placeholder="Autorisation" id="autorisation" name="autorisation" value="<?php echo $autorisation;?>">
											</div>
										</div>
										
										
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="vidange">Vidange</label>
												<input type="number" class="form-control form-control-lg"  min="0" placeholder="Vidange" id="vidange" name="vidange" value="<?php echo $vidange;?>">
											</div>
										</div>
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="chaine_distr">Chaine de distribution</label>
												<input type="number" class="form-control form-control-lg" min="0" placeholder="Chaine de distribution" min="0"  id="chaine_distr"  name="chaine_distr" value="<?php echo $chaine_distr;?>">
											</div>
										</div>
									</div>
								</section>
								
								<h3>Traite</h3>
								<section>
								    
									<div class="row gutters">
									    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Date dachat">Date d'achat</label>
												
										        <input type="date" class="form-control form-control-lg" placeholder="Date d'achat" id="Date dachat" name="date_achat" value="<?php echo $date_achat; ?>">
											</div>
									    </div>
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="prixd">Prix d'achat<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg required" id="prixd" placeholder="Prix d'achat" name="prix_achat" min="0" value="<?php echo $prix_achat; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="montant_avance_achat">Montant avance<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg required" id="montant_avance_achat" placeholder="Montant avance" name="montant_avance_achat" min="0" value="<?php echo $montant_avance_achat; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="mois_rester">Mois rester<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg required" id="mois_rester" placeholder="Mois rester" name="mois_rester" min="0" step="1" value="<?php echo $mois_rester; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="montant_mois_rester">Montant de chaque mois</label>
												<input type="number" class="form-control form-control-lg" id="montant_mois_rester" placeholder="Montant de chaque mois" name="montant_mois_rester" min="0"  disabled>
											</div>
										</div>
										
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="date_traite">Jour de traite</label>
												<input type="number" class="form-control form-control-lg" placeholder="Date de traite" id="date_traite" name="date_traite" min="1" max="31" value="<?php echo $date_traite; ?>">
											</div>
										</div>
										
										
										
									</div>
								</section>
								
								
        			<h3>Chargement Docuements</h3>
	<section>
								    <div class="row gutters">
									    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group" >
												<label for="file_Cartegrise"><var>Carte grise<sup style="color:red;font-weight: bold;"> Pdf</sup></var></label>
												<div class="upload">
                                                <input class="upload__input" type="file" name="file_Cartegrise"  accept=".pdf"  id="file_Cartegrise"/>
									            <br />
                                                <span id="uploaded_pdf1"></span>
                                                </div>
										    </div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group" >
												<label for="file_Assurance"><var>Assurance<sup style="color:red;font-weight: bold;"> Pdf</sup></var></label>
												<div class="upload">
                                                <input class="upload__input" type="file" name="file_Assurance"  accept=".pdf"  id="file_Assurance"/>
									            <br />
                                                <span id="uploaded_pdf2"></span>
                                                </div>
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group" >
												<label for="file_Visitetechnique"><var>Visite technique<sup style="color:red;font-weight: bold;"> Pdf</sup></var></label>
												<div class="upload">
                                                <input class="upload__input" type="file" name="file_Visitetechnique"  accept=".pdf"  id="file_Visitetechnique"/>
									            <br />
                                                <span id="uploaded_pdf3"></span>
                                                </div>
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group" >
												<label for="file_Autorisation"><var>Autorisation<sup style="color:red;font-weight: bold;"> Pdf</sup></var></label>
												<div class="upload">
                                                <input class="upload__input" type="file" name="file_Autorisation"  accept=".pdf"  id="file_Autorisation"/>
									            <br />
                                                <span id="uploaded_pdf4"></span>
                                                </div>
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group" >
												<label for="file_Vignette"><var>Vignette<sup style="color:red;font-weight: bold;"> Pdf</sup></var></label>
												<div class="upload">
                                                <input class="upload__input" type="file" name="file_Vignette"  accept=".pdf"  id="file_Vignette"/>
									            <br />
                                                <span id="uploaded_pdf5"></span>
                                                </div>
											</div>
										</div>
										
										
									 
									
    </div>
   
	</section>
    </div>
    
</form>
<?php include('function/update/update_car.php'); ?>





						</div>
					</div>
					
			    
			    </div>
				
					<!-- Row end -->

				</div>
				<!-- Content wrapper end -->
				
				

			</div>
			<!-- *************
				************ Main container end *************
			************* -->

			<?php include("function/footer.php"); ?>

		</div>
 
 
 
 
		<!-- Steps wizard JS -->
		<script src="vendor/wizard/jquery.steps.min.js"></script>
		<script src="vendor/wizard/jquery.steps.custom.js"></script>
		<!-- JS Upload img -->
		 
		 	<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>
		<script>
		    
var first = document.getElementById('prixd');
var second = document.getElementById('montant_avance_achat');
var thred = document.getElementById('mois_rester');

var result = document.getElementById('montant_mois_rester');

first.addEventListener("input", sum);
second.addEventListener("input", sum);
thred.addEventListener("input", sum);

function sum() {
  
 var one = parseFloat(first.value) || 0;
var two = parseFloat(second.value) || 0;
var three = parseFloat(thred.value) || 0;
 
  var prixrest=one-two;
var add = prixrest/three;

result.value =  add;

}

		</script>
		
<script>
		    
var first = document.getElementById('prixd');
var second = document.getElementById('montant_avance_achat');
var thred = document.getElementById('mois_rester');

var result = document.getElementById('montant_mois_rester');

first.addEventListener("input", sum);
second.addEventListener("input", sum);
thred.addEventListener("input", sum);


  
 var one = parseFloat(first.value) || 0;
var two = parseFloat(second.value) || 0;
var three = parseFloat(thred.value) || 0;
 
  var prixrest=one-two;
var add = prixrest/three;

result.value =  add;



		</script>
		<!-- JS for rempl.derol -->
<script>
document.getElementById("marque").value="<?php echo $marque_car; ?>";
document.getElementById("Carburant").value="<?php echo $Carburant_car; ?>";
document.getElementById("id_categorie").value="<?php echo $id_categorie_car; ?>";
document.getElementById("id_agence").value="<?php echo $id_agence_car; ?>";
document.getElementById("etat_voiture").value="<?php echo $etat_car; ?>";

</script>
		
 
		
		<script>  
      
             var v = document.getElementById("b");
 
             v.className += " active-page";
		 
		</script>
		

<script>
function removealert() {
  document.getElementById("alertbox").style.display = "none";

}
</script>		 



	</body>
</html>