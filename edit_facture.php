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
       <script src="function/validation/facture.js"></script>

	
	
	
		
 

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
                  if($facture_session=='no')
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
<?php include('function/select/select_facture.php'); ?>

				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Paper</li>
						<li class="breadcrumb-item"><a href="list_factures.php">Factures</a></li>
						<li class="breadcrumb-item active">Modifier</li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">

					<!-- Row start -->
					<div class="row gutters">
						
							
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
							<div class="card-body" style="position: absolute;">
									<div class="notify-notifications clearfix">
										<div id="notes"></div>
									</div>
					    </div>
							<div class="card">
								<div class="card-header">
									<div class="card-title">Modifier un Facture</div>
								</div>
								
									<form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return validateForm()">
								<div class="card-body">
									<div class="row gutters">
										

										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="Datefacture">Date de la facture<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg" id="Datefacture" placeholder="Date de la facture" name="date_facture" value="<?php echo $date_facture; ?>">
											</div>
										</div>
										
										
										
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Prix/jours">Prix/jours<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg" id="Prix/jours" placeholder="Prix/jours" name="prix_jours" value="<?php echo $prix_jour; ?>" min="0" step="0.01"> 
											</div>
										</div>
										
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Fraisderetard">Frais de retard<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg" id="Fraisderetard" placeholder="Frais de retard" name="frais_retard" value="<?php echo $frais_retard; ?>" min="0" step="0.01">								
 
    
											</div>
										</div>
										
										
										
									
										
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="FraisSupplémentaire">Frais Supplémentaire<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg" id="FraisSupplémentaire" placeholder="Frais Supplémentaire" name="frais_supl" value="<?php echo $frais_supl; ?>" min="0" step="0.01">
											</div>
										</div>
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Montantpayé">Montant payé<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg" id="Montantpayé" placeholder="Montant payé" name="prix_avence" value="<?php echo $prix_avance; ?>" min="0" step="0.01">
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
								</div>
							</div>
						</div>
					</div>
					<!-- Row end -->
		<!-- php update -->
						
						<?php include("function/update/update_facture.php"); ?>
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

		<!-- Main Js Required -->
		<script src="js/main.js"></script>		
		
		<script>  
      
             var v = document.getElementById("i");
             v.className += " active-page";
		</script>
		
	</body>

</html>