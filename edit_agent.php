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
 <script src="function/validation/agent.js"></script>
 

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
  if($agent_session=='no')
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

<?php include('function/select/select_agent.php'); ?>

						<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Agents</li>
						<li class="breadcrumb-item active">Modifier info agent</li>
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
									<div class="card-title">Les Informations d'agent</div>
								</div>
								<div class="card-body">
									<div class="row gutters">
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Nom">Nom<small style="color: red;">*</small></label>
												<input type="text" name="nom" class="form-control form-control-lg text-uppercase" id="Nom" placeholder="Nom" value="<?php echo $nom; ?>">
											</div>
										</div>
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="prenom">Prénom<small style="color: red;">*</small></label>
												<input type="text" name="prenom" class="form-control form-control-lg" id="prenom" placeholder="Prénom" value="<?php echo $prenom; ?>">
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Sexe">Sexe<small style="color: red;">*</small></label>
												<select class="form-control selectpicker show-tick" name="sexe" id="sexe">
												<option data-icon="fa fa-male" value="Homme">Homme</option>
												<option data-icon="fa fa-female" value="Femme">Femme</option>
											</select>
											</div>
										</div>
												
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Téléphone">Téléphone<small style="color: red;">*</small></label>
												<input type="text" name="tel" class="form-control form-control-lg" id="Téléphone" placeholder="Téléphone" value="<?php echo $tel; ?>">
											</div>
										</div>
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Email">Email<small style="color: red;">*</small></label>
												<input type="email" name="email" class="form-control form-control-lg" id="Email" placeholder="Email" value="<?php echo $email; ?>">
											</div>
										</div>
										
										
										
										
								
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="type">Type<small style="color: red;">*</small></label>
												<select name="type" class="form-control selectpicker show-tick" data-live-search="true" id="type">
												<?php foreach (gp_role_presets($conn) as $rKey => $rVal): ?>
												<option value="<?php echo e($rKey); ?>"><?php echo e($rKey); ?></option>
												<?php endforeach; ?>
											</select>
											</div>
										</div>
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="agence">Agence<small style="color: red;">*</small></label>
												<select name="agence" class="form-control selectpicker show-tick" data-live-search="true" id="agence">
												<?php require("function/list_deroulant/deroulant_agence.php"); ?>
											</select>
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
				
					<!-- php update -->
					
					<?php  include("function/update/update_agent.php"); ?>
				
				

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
											document.getElementById("type").value="<?php echo $role; ?>";
												document.getElementById("agence").value="<?php echo $agence; ?>";
										
			</script>
		
		<script>  
      
				 var v = document.getElementById("g");
				 v.className += " active-page";
			
		</script>

	</body>

</html>