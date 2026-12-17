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
       <script src="function/validation/reservation.js"></script>
		

	
	
	
		
 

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
  if($reservation_session=='no')
		{
			echo"<script>window.open('error.php', '_self');</script>  ";  
		}
		
		?> 
		<!-- Header end -->

		<!-- *************
			************ Header section end *************
		************* -->


		<div class="container-fluid">
<?php include("function/Last_id/last_id_client.php");?>

			<!-- Navigation start -->
			<?php include("function/menu.php"); ?>
			<!-- Navigation end -->


			<!-- *************
				************ Main container start *************
			************* -->
			<div class="main-container">


				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
					 
						<li class="breadcrumb-item"><a href="list_reservation.php">Réservation</a></li>
						<li class="breadcrumb-item active">Nouveau Réservation</li>
					</ol>
					
				</div>
				<!-- Page header end -->

	 
						
				<!-- Content wrapper start -->
				<div class="content-wrapper">
					
								
									<div class="card-body" style="position: fixed; top: 76px; right: 22px; z-index: 9999; pointer-events: none;">
									<div class="notify-notifications clearfix" style="pointer-events: auto;">
										<div id="notes"></div>
									</div>
					    </div>
					<!-- Row start -->
					<div class="row gutters">
						
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Ajouter un nouveau Réservation</div>
								</div>
								<form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return validateForm()">
								<div class="card-body">
									<div class="row gutters">
									    
						
									    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
											<div class="form-group">
												<label for="id_vehicule_sel">Véhicule<small style="color: red;">*</small></label>
												<select class="form-control selectpicker" data-live-search="true" id="id_vehicule_sel" name="id_vehicule">
													<option value="">Spécifiez un véhicule...</option>
													<?php
													$__resTid = function_exists('gp_tenant_id') ? gp_tenant_id() : (int)($_SESSION['tenant_id'] ?? 1);
													$__preVeh = (int)($_GET['id_vehicule'] ?? 0);
													$__vStmt = $conn->prepare("SELECT id, marque, modele, matricule FROM vehicule WHERE tenant_id = ? ORDER BY marque ASC, modele ASC");
													$__vStmt->execute([$__resTid]);
													foreach ($__vStmt->fetchAll(PDO::FETCH_ASSOC) as $__vRow):
														$__vSel = ($__preVeh > 0 && $__preVeh === (int)$__vRow['id']) ? 'selected' : '';
													?>
														<option value="<?php echo (int)$__vRow['id']; ?>" <?php echo $__vSel; ?>>
															<?php echo htmlspecialchars(trim($__vRow['marque'] . ' ' . $__vRow['modele']) . ' — ' . strtoupper((string)$__vRow['matricule']), ENT_QUOTES, 'UTF-8'); ?>
														</option>
													<?php endforeach; ?>
												</select>
											</div>
										</div>

									    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
											<div class="form-group">
												<label for="etatclient">Etat Client<small style="color: red;">*</small></label>
												<select class="form-control selectpicker show-tick" id="etatclient" name="etatclient">
											    <option value="new">N'existe pas</option>
												<option value="old">Existe</option> 
												
											</select>
											</div>
										</div>
										
			
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="display:none;" id="div_id_client">
											<div class="form-group">
												<label for="Client">Client<small style="color: red;">*</small></label>
												<select class="form-control selectpicker" data-live-search="true" name="id_client" id="id_client">
												<option value="">Spécifiez...</option>
													<?php include("function/list_deroulant/deroulant_client.php"); ?>
											</select>
											</div>
										</div>
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" id="div_new_client_fields">
											<div class="row gutters">
												<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
													<div class="form-group">
														<label for="Nom">Nom<small style="color: red;">*</small></label>
														<input type="text" class="form-control form-control-lg text-uppercase" id="Nom" placeholder="Nom" name="nom">
													</div>
												</div>
												
												<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
													<div class="form-group">
														<label for="Prenom">Prénom<small style="color: red;">*</small></label>
														<input type="text" class="form-control form-control-lg" id="Prenom" placeholder="Prénom" name="prenom">
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
													<div class="form-group">
														<label for="Tel">Téléphone<small style="color: red;">*</small></label>
														<input type="tel" class="form-control form-control-lg" id="Tel" placeholder="+212 6 00 00 00 00" name="tel">
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
													<div class="form-group">
														<label for="Email">Email</label>
														<input type="email" class="form-control form-control-lg" id="Email" placeholder="client@email.com" name="email">
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
													<div class="form-group">
														<label for="Cin">CIN / Passeport</label>
														<input type="text" class="form-control form-control-lg text-uppercase" id="Cin" placeholder="Ex: AB123456" name="cin">
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
													<div class="form-group">
														<label for="Permis">N° Permis de conduire</label>
														<input type="text" class="form-control form-control-lg" id="Permis" placeholder="Ex: 47/054965" name="permis">
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
													<div class="form-group">
														<label for="DateNaissance">Date de naissance</label>
														<input type="date" class="form-control form-control-lg" id="DateNaissance" name="date_naissance">
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
													<div class="form-group">
														<label for="Sexe">Sexe</label>
														<select class="form-control form-control-lg" id="Sexe" name="sexe">
															<option value="Homme">Homme</option>
															<option value="Femme">Femme</option>
														</select>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
													<div class="form-group">
														<label for="Pays">Pays / Nationalité</label>
														<input type="text" class="form-control form-control-lg" id="Pays" placeholder="Maroc" value="Maroc" name="pays">
													</div>
												</div>

												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="form-group">
														<label for="Adresse">Adresse</label>
														<input type="text" class="form-control form-control-lg" id="Adresse" placeholder="Adresse complète (ville, quartier...)" name="adresse">
													</div>
												</div>
											</div>
										</div>
										

										
										 
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="date_livraison">Date de livraison<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg" id="date_livraison" placeholder="Date de livraison" name="date_livraison">
											</div>
										</div>
										
										
										 
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="date_reception">Date de réception<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg" id="date_reception" placeholder="Date de réception" name="date_reception">
											</div>
										</div>
										
										
									</div>
									
									
										
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="text-right">
												
												<button type="reset" class="btn btn-danger">Annuler</button>
												<button class="btn btn-primary" name="insert">Enregistrer</button>
												
											</div>
											
											
										</div>
									</div>
								</form>
								<!-- php insert -->
						
						<?php include("function/insert/insert_reservation.php"); ?>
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

		<!-- Main Js Required -->
		<script src="js/main.js"></script>		
		
		<script>  
      
             var v = document.getElementById("w");
			 v.className += " active-page";
			
				   
				     
		</script>
		
	 
			<!-- JS for rempl.derol -->
			<script>
			<?php if (!empty($_GET['date_livraison'])): ?>
			document.getElementById("date_livraison").value = <?php echo json_encode((string)$_GET['date_livraison']); ?>;
			<?php endif; ?>
			<?php if (!empty($_GET['date_reception'])): ?>
			document.getElementById("date_reception").value = <?php echo json_encode((string)$_GET['date_reception']); ?>;
			<?php endif; ?>
			</script>
			
			<script>
        function toggleClientMode(val) {
            if (val === "old") {
                document.getElementById("div_id_client").style.display = "block";
                document.getElementById("div_new_client_fields").style.display = "none";
            } else {
                document.getElementById("div_id_client").style.display = "none";
                document.getElementById("div_new_client_fields").style.display = "block";
            }
        }
        var select = document.getElementById("etatclient");
        select.addEventListener("change", function (e) { toggleClientMode(e.target.value); });
        if (window.jQuery) {
            window.jQuery('#etatclient').on('changed.bs.select', function () { toggleClientMode(this.value); });
        }
    </script> 




		
		
	</body>

</html>