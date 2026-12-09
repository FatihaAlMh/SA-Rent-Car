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
		
			<!-- Notify -->
		<link rel="stylesheet" href="vendor/notify/notify-flat.css" />
		<!-- validation -->
       <script src="function/validation/devis.js"></script>
		

	
	
	
		
 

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
  if($devis_session=='no')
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
<?php include('function/select/select_devis.php'); ?>

			<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Paper</li>
						<li class="breadcrumb-item"><a href="list_devis.php">Devis</a></li>
						<li class="breadcrumb-item active">Modifier devis</li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">
					
								
									<div class="card-body" style="position: absolute;">
									<div class="notify-notifications clearfix">
										<div id="notes"></div>
									</div>
					    </div>
					<!-- Row start -->
					<div class="row gutters">
						
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Modifier un devis</div>
								</div>
								<form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return validateForm()">
								<div class="card-body">
									<div class="row gutters">
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Client">Client<small style="color: red;">*</small></label>
												<select class="form-control selectpicker" data-live-search="true" id="Client" name="id_client">
												<?php include("function/list_deroulant/deroulant_client.php"); ?>
											</select>
											</div>
										</div>
						
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Véhicule">Véhicule<small style="color: red;">*</small></label>
												<select class="form-control selectpicker" data-live-search="true" id="Véhicule" name="id_vehicule">
												<?php include("function/list_deroulant/deroulant_car.php"); ?>
											</select>
											</div>
										</div>

										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Lieu de livraison">Lieu de livraison<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="Lieu de livraison" placeholder="Lieu de livraison" name="lieu_livraison" value="<?php echo $lieu_livraison;  ?>">
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Date de livraison">Date de livraison<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg" id="Date de livraison" placeholder="Date de livraison" name="date_livraison" value="<?php echo $date_livraison;  ?>">
											</div>
										</div>
										
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Lieu de réception">Lieu de réception<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="Lieu de réception" placeholder="Lieu de réception" name="lieu_reception" value="<?php echo $lieu_reception;  ?>">
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Date de réception">Date de réception<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg" id="Date de réception" placeholder="Date de réception" name="date_reception" value="<?php echo $date_reception;  ?>">
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Prixjour">Prix/jour<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg" id="Prixjour" placeholder="Prix/jour" name="prix_jour" value="<?php echo $prix_jour; ?>" min="0" step="0.01">
											</div>
										</div>

										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Duréev">Durée de validité (en jours)<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg" id="Duréev" placeholder="Durée de validité (en jours)" name="duree_validite" value="<?php echo $duree_validite; ?>" min="0">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="modereg">Mode de réglement<small style="color: red;">*</small></label>
												<select class="form-control selectpicker" name="mode_reglm" id="modereg">
													<option value="Espèce">Espèce</option>
													<option value="TIP">TIP</option>
													<option value="Virement">Virement</option>
													<option value="Prélèvement">Prélèvement</option>
													<option value="Carte bancaire">Carte bancaire</option>
													<option value="Chèque">Chèque</option>
												</select>
											</div>
										</div>
										
					
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="condreg">Conditions de réglement<small style="color: red;">*</small></label>
												<select class="form-control selectpicker" name="condiction_reglm" id="condreg">
													<option value="à la livraison">à la livraison</option>
													<option value="à la réception">à la réception</option>
													<option value="50/50">50% au départ / 50% au retour</option>
													<option value="à la fin du mois">à la fin du mois</option>
													<option value="30 jours">30 jours</option>
													<option value="60 jours">60 jours</option>
												</select>
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="agence">Agence<small style="color: red;">*</small></label>
												<select class="form-control selectpicker" data-live-search="true" id="agence" name="id_agence">
												
													<?php include("function/list_deroulant/deroulant_agence.php"); ?>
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
								</form>
								<!-- php update -->
						
						<?php include("function/update/update_devis.php"); ?>
								</div>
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
		
		<!-- Datepickers -->
		<script src="vendor/datepicker/js/picker.js"></script>
		<script src="vendor/datepicker/js/picker.date.js"></script>
		<script src="vendor/datepicker/js/custom-picker.js"></script>
			<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>
	
			<!-- JS for rempl.derol -->
			<script>
					document.getElementById("Client").value="<?php echo $id_client; ?>";
					document.getElementById("Véhicule").value="<?php echo $id_vehicule; ?>";
					document.getElementById("modereg").value="<?php echo $mode_reglm; ?>";
					document.getElementById("condreg").value="<?php echo $condiction_reglm; ?>";
					document.getElementById("agence").value="<?php echo $id_agence; ?>";
					
			</script>

		<!-- Main Js Required -->
		<script src="js/main.js"></script>		
		
		<script>  
             var v = document.getElementById("i");
             v.className += " active-page";
		</script>
		<script>
$('#Véhicule').change(function() {
var prixjour = $('#Véhicule option:selected').first().attr('data-prix');
$('#Prixjour').val(prixjour);
});
</script>
	
		
	</body>

</html>