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

		<!-- Meta -->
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


		<!-- *************
			************ Vendor Css Files *************
		************ -->
		<!-- Bootstrap Select CSS -->
		<link rel="stylesheet" href="vendor/bs-select/bs-select.css" />
		<!-- Datepicker css -->
		<link rel="stylesheet" href="vendor/datepicker/css/classic.css" />
		<link rel="stylesheet" href="vendor/datepicker/css/classic.date.css" />
			<!-- Notify -->
		<link rel="stylesheet" href="vendor/notify/notify-flat.css" />
		<!-- Flag css -->
		<link href="css/flag-icon.css" rel="stylesheet">
		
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
 <script src="function/validation/client.js"></script>
 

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
  if($client_session=='no')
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

<?php include('function/select/select_client.php'); ?>
					<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Clients</li>
						<li class="breadcrumb-item active">Modifier Client</li>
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
						
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Modifier un client</div>
								</div>
								<div class="card-body">
									<div class="row gutters">
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Nom">Nom<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg text-uppercase" id="Nom" placeholder="Nom" name="nom" value="<?php echo $nom; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Prénom">Prénom<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="Prénom" placeholder="Prénom" name="prenom" value="<?php echo $prenom; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Sexe">Sexe<small style="color: red;">*</small></label>
												<select class="form-control selectpicker show-tick" name="sexe" id="sexe">
												<option value="Homme" data-icon="fa fa-male">Homme</option>
												<option value="Femme" data-icon="fa fa-female">Femme</option>
											</select>
											</div>
										</div>
										
											
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Date de naissance">Date de naissance<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg" placeholder="Date de naissance" name="dns" value="<?php echo $dns; ?>">  
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Téléphone">Téléphone<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="Téléphone" placeholder="Téléphone" name="tel" value="<?php echo $tel; ?>">
											</div>
										</div>
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Email">Email</label>
												<input type="email" class="form-control form-control-lg" id="Email" placeholder="Email" name="email" value="<?php echo $email; ?>">
											</div>
										</div>
										
										
									
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="Adresse">Adresse<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="Adresse" placeholder="Adresse" name="adresse" value="<?php echo $adresse; ?>">
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="ville_client">Ville<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="ville_client" placeholder="Ville" name="ville_client" value="<?php echo $ville_client; ?>">
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="codepostal_client">Code Postal<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="codepostal_client" placeholder="Code Postal" name="codepostal_client" value="<?php echo $codepostal_client; ?>">
											</div>
										</div>
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="N° Permis">N° Permis<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="N° Permis" placeholder="N° Permis" name="numpermis" value="<?php echo $numpermis; ?>">
											</div>
										</div>
										
									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Permis délivré">Permis délivré<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg" placeholder="Permis délivré" name="permisdelev" value="<?php echo $permisdelev; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Nation">Nationalité<small style="color: red;">*</small></label>
												<select class="form-control selectpicker show-tick" id="ddlnat" name="nationalite">
												<option value="Marocaine" data-icon="flag-icon flag-icon-squared flag-icon-ma">Marocaine</option>
												<option value="Etrangère" data-icon="fa fa-flag">Etrangère</option>
											</select>
											</div>
										
		
										</div>
										
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12" >
											<div class="form-group">
												<label for="CIN">CIN<small style="color: red; " id="etoilecin">*</small></label>
												<input type="text" class="form-control form-control-lg text-uppercase" id="CIN" placeholder="CIN" name="cin" value="<?php echo $cin; ?>">
											</div>
										</div>
										
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12" >
											<div class="form-group">
												<label for="CIN Fin Validée">CIN Fin Validée<small style="color: red;" id="etoilecin2">*</small></label>
												<input type="date" class="form-control form-control-lg" placeholder="CIN Fin Validée" name="cinvld" value="<?php echo $cinvld3; ?>">
											</div>
											</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group" >
												<label for="Nationalité ">Pays<small style="color: red;">*</small></label>
												<select class="form-control selectpicker show-tick" id="inputToDisplaypays" data-live-search="true" name="pays">
												<?php include("function/country.php");?>
											</select>
											</div>
										</div>
										
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12" >
											<div class="form-group">
												<label for="N° Passeport">N° Passeport<small style="color: red; display: none;" id="etoilepass">*</small></label>
												<input type="text" class="form-control form-control-lg text-uppercase" id="N° Passeport" placeholder="N° Passeport" name="passport" value="<?php echo $passport; ?>">
											</div>
										</div>
										
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12" >
											<div class="form-group">
												<label for="CIN Fin Validée">Passeport Fin Validée<small style="color: red; display: none;" id="etoilepass2">*</small></label>
												<input type="date" class="form-control form-control-lg" placeholder="CIN Fin Validée" name="passportvld" value="<?php echo $passportvld3; ?>">
											</div>
											</div>
											
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Nationalité ">Type<small style="color: red;">*</small></label>
												<select class="form-control selectpicker show-tick" id="ddltype" name="type">
												<option value="Particulier" data-icon="fa fa-users">Particulier</option>
												<option value="Professionnel" data-icon="fa fa-bank">Professionnel</option>
											</select>
											</div>
										</div>
											
											
											<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="AdresseEtr">Adresse Étranger<small style="color: red; display: none;" id="etoilepass3">*</small></label>
												<input type="text" class="form-control form-control-lg" id="AdresseEtr" placeholder="Adresse Étranger" name="adresseetr" value="<?php echo $adresseetr; ?>">
											</div>
											</div>
											
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="nom_ste_client">Raison Sociale<small style="color: red; display: none;">*</small></label>
												<input type="text" class="form-control form-control-lg text-uppercase" id="nom_ste_client" placeholder="Raison Sociale" name="nom_ste_client" value="<?php echo $nom_ste_client; ?>" readOnly>
											</div>
											</div>
											
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="ice_client">ICE<small style="color: red; display: none;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="ice_client" placeholder="ICE" name="ice_client" value="<?php echo $ice_client; ?>" readOnly> 
											</div>
											</div>
											
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="patente_client">Patente<small style="color: red; display: none;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="patente_client" placeholder="Patente" name="patente_client" value="<?php echo $patente_client; ?>"  readOnly>
											</div>
											</div>
											
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="cnss_client">CNSS<small style="color: red; display: none;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="cnss_client" placeholder="CNSS" name="cnss_client" value="<?php echo $cnss_client; ?>"  readOnly>
											</div>
											</div>
											
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="if_client">Identifiant fiscal<small style="color: red; display: none;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="if_client" placeholder="Identifiant fiscal" name="if_client" value="<?php echo $if_client; ?>" readOnly>
											</div>
											</div>
											
											<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="rc_client">Registre de commerce<small style="color: red; display: none;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="rc_client" placeholder="Registre de commerce" name="rc_client" value="<?php echo $rc_client; ?>" readOnly> 
											</div>
											</div>
											
											<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="adresse_ste">Adresse société<small style="color: red; display: none;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="adresse_ste" placeholder="Adresse société" name="adresse_ste" value="<?php echo $adresse_ste; ?>" readOnly>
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

				</div>
				<!-- Content wrapper end -->
				
					<!-- php insert -->
					
					<?php  include("function/update/update_client.php"); ?>
				
				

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
		 
			<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>	
											<!-- JS for rempl.derol -->
			<script>
											document.getElementById("sexe").value="<?php echo $sexe; ?>";
											document.getElementById("ddlnat").value="<?php echo $nationalite; ?>";
												document.getElementById("inputToDisplaypays").value="<?php echo $pays; ?>";
													document.getElementById("ddltype").value="<?php echo $type; ?>";
										
			</script>
		
			<script>  
      
             var v = document.getElementById("e");
					 
             v.className += " active-page";
			        
		</script>
		
		
		 <!--  Js display Nation -->
		  
		<script>
        
						var inputtype1 = document.getElementById( "etoilecin" );
						var inputtype12 = document.getElementById( "etoilecin2" );
						var inputtype2 = document.getElementById( "etoilepass" );
						var inputtype22 = document.getElementById( "etoilepass2" );
						var inputtype3 = document.getElementById( "etoilepass3" );
						
						 
 
            if ( document.getElementById( "ddlnat" ).value == "Marocaine" )
						{
								inputtype1.style.display = "inline-block";
								inputtype12.style.display = "inline-block";
								inputtype2.style.display = "none";
								inputtype22.style.display = "none";
								inputtype3.style.display = "none";
						}
			
            else if ( document.getElementById( "ddlnat" ).value == "Etrangère" )
						{
								inputtype1.style.display = "none";
								inputtype12.style.display = "none";
								inputtype2.style.display = "inline-block";
								inputtype22.style.display = "inline-block";
								inputtype3.style.display = "inline-block";
							
						}
           
						else 
						{
								inputtype1.style.display = "none";
								inputtype12.style.display = "none";
								inputtype2.style.display = "none";
								inputtype22.style.display = "none";
								inputtype3.style.display = "none";
								
								
						}
        
    </script>
    
    <script>
        if ( document.getElementById( "ddltype" ).value == "Professionnel" )
						{
								document.getElementById( "nom_ste_client" ).readOnly = false;
					document.getElementById( "ice_client" ).readOnly = false;
					document.getElementById( "patente_client" ).readOnly = false;
					document.getElementById( "cnss_client" ).readOnly = false;
					document.getElementById( "if_client" ).readOnly = false;
					document.getElementById( "rc_client" ).readOnly = false;
					document.getElementById( "adresse_ste" ).readOnly = false;
						}
		else
						{
						    document.getElementById( "nom_ste_client" ).readOnly = true;
					document.getElementById( "ice_client" ).readOnly = true;
					document.getElementById( "patente_client" ).readOnly = true;
					document.getElementById( "cnss_client" ).readOnly = true;
					document.getElementById( "if_client" ).readOnly = true;
					document.getElementById( "rc_client" ).readOnly = true;
					document.getElementById( "adresse_ste" ).readOnly = true;
						    
						}
						
    </script>
		
		
		<script>
        var select = document.getElementById( "ddltype" );
        select.addEventListener( "change", function ( e )
        {
					
						
						       
						
						 
 
            if ( e.target.value == "Professionnel" )
						{
						    document.getElementById( "nom_ste_client" ).readOnly = false;
					document.getElementById( "ice_client" ).readOnly = false;
					document.getElementById( "patente_client" ).readOnly = false;
					document.getElementById( "cnss_client" ).readOnly = false;
					document.getElementById( "if_client" ).readOnly = false;
					document.getElementById( "rc_client" ).readOnly = false;
					document.getElementById( "adresse_ste" ).readOnly = false;
						    
					
						
						}
			
            
           
						else 
						{
						    document.getElementById( "nom_ste_client" ).readOnly = true;
					document.getElementById( "ice_client" ).readOnly = true;
					document.getElementById( "patente_client" ).readOnly = true;
					document.getElementById( "cnss_client" ).readOnly = true;
					document.getElementById( "if_client" ).readOnly = true;
					document.getElementById( "rc_client" ).readOnly = true;
					document.getElementById( "adresse_ste" ).readOnly = true;
					
						
								
								
						}
        } );
    </script>

	
		  
		  <!--  Js display Nation -->
		  
		<script>
        var select = document.getElementById( "ddlnat" );
        select.addEventListener( "change", function ( e )
        {
						var inputtype1 = document.getElementById( "etoilecin" );
						var inputtype12 = document.getElementById( "etoilecin2" );
						var inputtype2 = document.getElementById( "etoilepass" );
						var inputtype22 = document.getElementById( "etoilepass2" );
						var inputtype3 = document.getElementById( "etoilepass3" );
						
						 
 
            if ( e.target.value == "Marocaine" )
						{
								inputtype1.style.display = "inline-block";
								inputtype12.style.display = "inline-block";
								inputtype2.style.display = "none";
								inputtype22.style.display = "none";
								inputtype3.style.display = "none";
						}
			
            else if ( e.target.value == "Etrangère" )
						{
								inputtype1.style.display = "none";
								inputtype12.style.display = "none";
								inputtype2.style.display = "inline-block";
								inputtype22.style.display = "inline-block";
								inputtype3.style.display = "inline-block";
							
						}
           
						else 
						{
								inputtype1.style.display = "none";
								inputtype12.style.display = "none";
								inputtype2.style.display = "none";
								inputtype22.style.display = "none";
								inputtype3.style.display = "none";
								
								
						}
        } );
    </script>

	</body>

</html>