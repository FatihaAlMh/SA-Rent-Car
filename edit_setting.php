<?php
session_start();
if(empty($_SESSION["id_Gbutkm"])) {
    if (!headers_sent()) { header('Location: login.php', true, 302); }
    echo '<script>window.location.href = "login.php"; </script>';
    exit;
}
?>
<!doctype html>
<html lang="en">
	
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<!-- Required meta tags -->
		
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<meta name="description" content="Application Gestion Location Voiture">
		<link rel="shortcut icon" href="img/fav.png" />

		<!-- *************
			************ Required JavaScript Files *************
		************* -->
		<!-- Required jQuery first, then Bootstrap Bundle JS -->
		<script src="js/jquery.min.js"></script>
		<script src="js/bootstrap.bundle.min.js"></script>
		<script src="js/moment.js"></script>


		<!-- *************
			************ Vendor Js Files *************
		************* -->
		<script src="vendor/bs-select/bs-select.min.js"></script>
		
		

		<!-- Main Js Required -->
		<script src="js/main.js"></script>
		<!-- css Upload img -->
		 
		<link rel="stylesheet" href="upload/style.css">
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
			<!-- Flag css -->
		<link href="css/flag-icon.css" rel="stylesheet">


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
 <!-- validation -->
 <script src="function/validation/setting_For_edit.js"></script>

	</head>
	<body>

		<!-- Loading starts -->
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
                  if($parametre_session=='no')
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
<?php include('function/select/select_setting.php'); ?>

			<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Paramètres</li>
						<li class="breadcrumb-item active">Informations de compte</li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">
					<form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return validateForm()">
					<!-- Row start -->
							<div class="card-body" style="position: absolute;">
									<div class="notify-notifications clearfix">
										<div id="notes"></div>
									</div>
					</div>
					<div class="row gutters">
						<div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Logo d'entreprise</div>
								</div>
								<div class="card-body">
									<div class="doctor-profile">
									<div class="custom-control custom-switch">
										
										<input type="checkbox" class="custom-control-input" id="customSwitch1" name="check_changer" value="NO" >
										<label class="custom-control-label" for="customSwitch1" >Changer Logo</label>
										
								
										
									</div>
									
										<div class="input-group mb-3">
											<div class="avatar-upload rounded">
												 <div class="avatar-edit">
															<input type='file' id="imageUpload" accept=".png, .jpg, .jpeg" name="image"/>
															<label for="imageUpload" id="pencel" style="display: none;"></label>
					
													</div>
													<div class="avatar-preview rounded">
																 <div id="imagePreview" style="background-image: url('image/logo/<?php echo $image;?>'); background-size: 100%;">
																 </div>
												 </div>
				
											</div>
										</div>
										
									</div>
								
								
								</div>
							</div>
							
							
							 
							<div class="card">
								<div class="card-header">
									<div class="card-title">Fichier Condition Contrat</div>
								</div>
								<div class="card-body">
									<a href="conditions_generales.php" class="btn btn-primary btn-sm btn-block mb-3">
										<i class="fa-solid fa-file-contract mr-1"></i> Éditer &amp; Personnaliser les Conditions Générales
									</a>
									<div class="doctor-profile">
									
										<div class="input-group mb-3">
											<div class="avatar-upload rounded">
												 <div class="avatar-edit">
															<input type='file' id="imageUpload2" accept=".png, .jpg, .jpeg" name="files" />
															<label for="imageUpload2"></label>
					
													</div>
													<div class="avatar-preview rounded">
													    <?php 
													    if(empty($condition_img))
													    {
													        ?>
													         <div id="imagePreview2" style="background-image: url(img/selectpic.png); background-size: 100%;">
																 </div>
													        <?php
													    }else
													    {
													    ?>
																 <div id="imagePreview2" style="background-image: url('image/condition_contrat/<?php echo $condition_img; ?>'); background-size: 100%;">
																 </div>
																<?php } ?>
												 </div>
				
											</div>
										</div>
										
									</div>
							 
							</div>
						</div>
						</div>
					<div class="col-xl-9 col-lg-9 col-md-12 col-sm-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Les Informations d'entreprise</div>
								</div>
								<div class="card-body">
									<div class="row gutters">
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="Nom">Nom<small style="color: red;">*</small></label>
												<input type="text" name="nom_ste" class="form-control form-control-lg" id="Nom" placeholder="Nom" value="<?php echo $nom_ste;?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="nom_repre">Nom Représentant juridique<small style="color: red;">*</small></label>
												<input type="text" name="nom_repre" class="form-control form-control-lg text-uppercase" id="nom_repre" placeholder="Nom Représentant juridique" value="<?php echo $nom_repre;?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="prenom_repre">Prénom Représentant juridique<small style="color: red;">*</small></label>
												<input type="text" name="prenom_repre" class="form-control form-control-lg" id="prenom_repre" placeholder="Prénom Représentant juridique" value="<?php echo $prenom_repre;?>">
											</div>
										</div>
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="cin_repre">CIN Représentant juridique<small style="color: red;">*</small></label>
												<input type="text" name="cin_repre" class="form-control form-control-lg" id="cin_repre" placeholder="CIN Représentant juridique" value="<?php echo $cin_repre;?>">
											</div>
										</div>
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="Adresse">Adresse<small style="color: red;">*</small></label>
												<textarea class="form-control" name="adresse" style="resize: none;" id="Adresse" rows="3" placeholder="Adresse"><?php echo $adresse;?></textarea>
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group" >
												<label for="Nationalité ">Pays<small style="color: red;">*</small></label>
												<select class="form-control selectpicker show-tick" id="pays" data-live-search="true" name="pays">
												
												<?php include("function/country.php");?>
											</select>
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="codepostal">Code Postal<small style="color: red;">*</small></label>
												<input type="text" name="codepostal" class="form-control form-control-lg" id="codepostal" placeholder="Code Postal" value="<?php echo $codepostal;?>">
											</div>
										</div>
										
									
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="ville">Ville<small style="color: red;">*</small></label>
												<input type="text" name="ville" class="form-control form-control-lg" id="Ville" placeholder="Ville" value="<?php echo $ville;?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Téléphone">Téléphone<small style="color: red;">*</small></label>
												<input type="text" name="tel" class="form-control form-control-lg" id="Téléphone" placeholder="Téléphone" value="<?php echo $tel_compte;?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Fax">Fax</label>
												<input type="text" name="fax" class="form-control form-control-lg" id="Fax" placeholder="Fax" value="<?php echo $fax;?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Email">Email<small style="color: red;">*</small></label>
												<input type="email" name="email" class="form-control form-control-lg" id="Email" placeholder="Email" value="<?php echo $email_compte;?>">
											</div>
										</div>
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Site web">Site web</label>
												<input type="text" name="siteweb" class="form-control form-control-lg" id="Site web" placeholder="Site web" value="<?php echo $siteweb;?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Capital">Capital<small style="color: red;">*</small></label>
												<input type="number" name="capital" class="form-control form-control-lg" id="Capital" placeholder="Capital" value="<?php echo $capital;?>" min="0" step="0.01">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Registre de commerce">Registre de commerce<small style="color: red;">*</small></label>
												<input type="text" name="rc" class="form-control form-control-lg" id="Registre de commerce" placeholder="Registre de commerce" value="<?php echo $rc;?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Identifiant fiscal">Identifiant fiscal<small style="color: red;">*</small></label>
												<input type="text" name="idf" class="form-control form-control-lg" id="Identifiant fiscal" placeholder="Identifiant fiscal" value="<?php echo $idf;?>">
											</div>
										</div>
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="CNSS">CNSS<small style="color: red;">*</small></label>
												<input type="text" name="cnss" class="form-control form-control-lg" id="CNSS" placeholder="CNSS" value="<?php echo $cnss;?>">
											</div>
										</div>
										
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="ICE">ICE<small style="color: red;">*</small></label>
												<input type="text" name="ice" class="form-control form-control-lg" id="ICE" placeholder="ICE" value="<?php echo $ice;?>">
											</div>
										</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Patente">Patente<small style="color: red;">*</small></label>
												<input type="number" name="patente" class="form-control form-control-lg" id="Patente" placeholder="Patente" value="<?php echo $patente;?>" min="0">
											</div>
										</div>
												
													<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="TVA">TVA (%)<small style="color: red;">*</small></label>
												<input type="number" name="tva" class="form-control form-control-lg" id="TVA" placeholder="TVA (%)" value="<?php echo $tva;?>" min="0">
											</div>
										</div>
													
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="DEVISE">DEVISE<small style="color: red;">*</small></label>
												<select name="devis" class="form-control selectpicker" data-live-search="true" id="devis">
												<?php include("function/devis.php"); ?>
											</select>
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="nom_bank">Banque<small style="color: red;">*</small></label>
												<input type="text" name="nom_bank" class="form-control form-control-lg" id="nom_bank" placeholder="Banque" value="<?php echo $nom_bank;?>">
											</div>
										</div>
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="RIB">RIB<small style="color: red;">*</small></label>
												<input type="text" name="RIB" class="form-control form-control-lg" id="RIB" placeholder="RIB" value="<?php echo $RIB;?>">
											</div>
										</div>
									
											
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Alerte vidange">Alerte vidange s'il reste (KM)<small style="color: red;">*</small></label>
												<input type="number" name="alert_vidange" class="form-control form-control-lg" id="Alerte vidange" placeholder="Alerte vidange s'il reste" value="<?php echo $alert_vidange;?>" min="0">
											</div>
										</div>
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Alerte chaine">Alerte chaine de distribution s'il reste (KM)<small style="color: red;">*</small></label>
												<input type="number" name="alert_chained" class="form-control form-control-lg" id="Alerte chaine" placeholder="Alerte chaine de distribution s'il reste" value="<?php echo $alert_chained;?>" min="0">
											</div>
										</div>
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="alert_assur_visite">Alerte Assurance/ Visite Technique (Mois)<small style="color: red;">*</small></label>
												<input type="number" name="alert_assur_visite" class="form-control form-control-lg" id="alert_assur_visite" placeholder="Alerte Assurance/ Visite Technique" value="<?php echo $alert_assur_visite;?>" min="0" max="12">
											</div>
										</div>
										
									 
										
										
									</div>
									
									
										
								
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="text-right">
												
												<button type="reset" class="btn btn-danger">Annuler</button>
												<button class="btn btn-primary" name="update">Enregistrer</button>
												
											</div>
											
											
										</div>
									</div>
								</div>
							</div>
							
					</div>
					</form>
					</div>
				
					<!-- Row end -->
<!-- php update -->
					
					<?php  include("function/update/update_setting.php"); ?>
				</div>
				<!-- Content wrapper end -->

			</div>
			<!-- *************
				************ Main container end *************
			************* -->

			<?php include("function/footer.php"); ?>

		</div>
		<!-- Datepickers -->
		<script src="vendor/datepicker/js/picker.js"></script>
		<script src="vendor/datepicker/js/picker.date.js"></script>
		<script src="vendor/datepicker/js/custom-picker.js"></script>
		<!-- JS Upload img -->
		 <script  src="upload/script.js"></script>
		 <script  src="upload/script2.js"></script>
		 	<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>	
				<!-- JS for rempl.derol -->
			<script>
											document.getElementById("pays").value="<?php echo $pays; ?>";
											document.getElementById("devis").value="<?php echo $devis2; ?>";
										
			</script>
		
		<script>  
      
             var v = document.getElementById("z");
						 v.className += " active-page";
			
		</script>
<script>
        const checkbox = document.getElementById('customSwitch1')

checkbox.addEventListener('change', (event) => {
  if (event.target.checked) {
    document.getElementById( "pencel" ).style.display = "inline-block";
  } else {
    document.getElementById( "pencel" ).style.display = "none";
  }
})
</script>
	</body>

</html>