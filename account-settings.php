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
 <script src="function/validation/setting_account.js"></script>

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
		<?php include("function/header.php"); ?>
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

				
			


				<!-- Content wrapper start -->
				<div class="content-wrapper">

					<!-- Row start -->
					<form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return validateForm()">
						<div class="card-body" style="position: absolute;">
									<div class="notify-notifications clearfix">
										<div id="notes"></div>
									</div>
					</div>
					<div class="row gutters">
						<div class="col-xl-3 col-lg-3 col-md-3 col-sm-4 col-12">
							<div class="card">
								<div class="card-body">
									<div class="account-settings">
										<div class="user-profile">
											<div class="user-avatar">
												<img src="image/user_<?php echo $sexe ?>.png" />
											</div>
											<h5 class="user-name"><?php echo $nom.' ' .$prenom;?></h5>
											<span class="badge badge-danger">
													<?php
												
												$m_entr="Manager d'entreprise";
												$m_agence="Manager d'agence";
												
												if($role===$m_entr)
												{
													echo "Mngr. d'entreprise";
												}
												else if($role===$m_agence)
												{
													echo "Mngr. d'agence";
												}
												else
												{
													echo "Utilisateur normal";
												}
											?>
											</span>
										</div>
										<div class="setting-links">
											
											<a href="account.php">
												<i class="icon-user1"></i>
												Mon Compte
											</a>
											<a href="setting_password.php">
												<i class="icon-lock_outline"></i>
												Changer Mot de Passe
											</a>
											<br>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-9 col-lg-9 col-md-9 col-sm-8 col-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Informations Compte</div>
								</div>
								<div class="card-body">
									<div class="row gutters">
										
										 
										
										
										
									
										
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="Téléphone">Téléphone<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" name="tel" id="Téléphone" value="<?php echo $tel?>">
											</div>
										</div>
										
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="Email">Email<small style="color: red;">*</small></label>
												<input type="email" class="form-control form-control-lg" id="Email" name="email" value="<?php echo $email?>">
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
					<!-- Row end -->
<!-- php update -->
					
					<?php  include("function/update/update_setting_account.php"); ?>
				</div>
					</form>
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
				document.getElementById("sexe").value="<?php echo $sexe; ?>";
			</script>

	</body>

</html>