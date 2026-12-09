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
		<!-- Data Tables -->
		<link rel="stylesheet" href="vendor/datatables/dataTables.bs4.css" />
		<link rel="stylesheet" href="vendor/datatables/dataTables.bs4-custom.css" />
		<!-- Datepicker css -->
		<link rel="stylesheet" href="vendor/datepicker/css/classic.css" />
		<link rel="stylesheet" href="vendor/datepicker/css/classic.date.css" />
					<!-- Notify -->
		<link rel="stylesheet" href="vendor/notify/notify-flat.css" />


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


				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Véhicules</li>
						<li class="breadcrumb-item active"><a href='list_car.php'>Liste des véhicules</a></li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">
					
						<div class="row gutters">
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
							<div class="text-left">
												<button onclick="window.location.href='add_car.php?v=<?php echo $randcar; ?>';" type="button" class="btn btn-primary">
													<i class="icon-circle-with-plus"></i>
													Ajouter un nouvelle véhicule</button>
							</div>
						</div>
							<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
								<div class="text-right">
												
												<?php if (!isset($_GET["id_car"])) {
												?>
												<a href="pdf/examples/details_car.php" target="_blank" class="btn btn-secondary">
															<i class="icon-printer"></i> Imprimer
														</a>
														<?php }?>
								</div>
							</div>
						</div>
					<br>
				

									
					<!-- Row start -->
					<div class="row gutters">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
							
							<div class="table-container">
								
								<!--*************************
									*************************
									*************************
									Basic table start
								*************************
								*************************
								*************************-->
								<div class="table-responsive">
									<table id="basicExample" class="table">
										<thead>
											<tr>
												<th>Matricule</th>
												<th>Marque</th>
												<th>Modèle</th>
												<th>Carburant</th>
												<th>Couleur</th>
												<th>Prix/j</th>
												<th>Etat</th>
												<th>Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php include("function/select_list/list_car.php"); ?>
											
										</tbody>
									</table>
								</div>
								<!--*************************
									*************************
									*************************
									Basic table end
								*************************
								*************************
								*************************-->
								
								<!-- Modal Assurance-->
									<div class="modal fade" id="basicModal" tabindex="-1" role="dialog" aria-labelledby="basicModalLabel" aria-hidden="true">
										<div class="modal-dialog" role="document">
											<form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return validateForm()">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="basicModalLabel">Mise à jour d'assurance</h5>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
												
												<div class="modal-body">
													<div class="row gutters">
														
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="display: none;">
															<div class="form-group">
																<label for="id">id<small style="color: red;">*</small></label>
																<input type="number" class="form-control form-control-lg" id="id_assu" placeholder="id" name="id_assu" required>
															</div>
														</div>
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
														    <div class="form-group">
																<label for="date_debut">Date début<small style="color: red;">*</small></label>
																<input type="date" class="form-control form-control-lg" placeholder="Date début" id="date_debut" name="date_debut" required>
															</div>
														</div>
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
														<div class="form-group">
																<label for="date_fin">Date fin<small style="color: red;">*</small></label>
																<input type="date" class="form-control form-control-lg" placeholder="Date fin" id="date_fin" name="date_fin" required>
															</div>
														</div>
														
										
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
															<div class="form-group">
																<label for="prix_assurance">Prix d'assurance<small style="color: red;">*</small></label>
																<input type="number" class="form-control form-control-lg" id="prix_assurance" placeholder="Prix d'assurance" name="prix_assurance" required>
															</div>
														</div>
														
														
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-lighten" data-dismiss="modal">Close</button>
													<button type="submit" class="btn btn-primary" name="updateAssurance">Enregistrer</button>
												</div>
												
											  </div>
											</form>
										
										</div>
									</div>
									
									<!-- update Assurance -->
				<?php include("function/update/update_Assurance.php"); ?>
										
								
		<!-- Modal VisiteT-->
									<div class="modal fade" id="basicModal_2" tabindex="-1" role="dialog" aria-labelledby="basicModalLabel" aria-hidden="true">
										<div class="modal-dialog" role="document">
											<form method="POST" enctype="multipart/form-data" name="myForm">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="basicModalLabel">Mise à jour Visite Technique</h5>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
												
												<div class="modal-body">
													<div class="row gutters">
														
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="display: none;">
															<div class="form-group">
																<label for="id">id<small style="color: red;">*</small></label>
																<input type="number" class="form-control form-control-lg" id="id_visite" placeholder="id" name="id_visite" required>
															</div>
														</div>
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
														    <div class="form-group">
																<label for="date_visite">Date Visite<small style="color: red;">*</small></label>
																<input type="date" class="form-control form-control-lg" placeholder="Date Visite" id="date_visite" name="date_visite" required>
															</div>
														</div>
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
														<div class="form-group">
																<label for="date_prochaine">Date prochaine<small style="color: red;">*</small></label>
																<input type="date" class="form-control form-control-lg" placeholder="Date prochaine" id="date_prochaine" name="date_prochaine" required>
															</div>
														</div>
														
										
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
															<div class="form-group">
																<label for="prix_visite">Prix visite<small style="color: red;">*</small></label>
																<input type="number" class="form-control form-control-lg" id="prix_visite" placeholder="Prix visite" name="prix_visite" required>
															</div>
														</div>
														
														
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-lighten" data-dismiss="modal">Close</button>
													<button type="submit" class="btn btn-primary" name="updateVT">Enregistrer</button>
												</div>
												
											  </div>
											</form>
											
										</div>
									
									</div>
										
								
	<!-- update  -->
				<?php include("function/update/update_visiteT.php"); ?>
				
				
		
		<!-- Modal Trait-->
									<div class="modal fade" id="basicModal_3" tabindex="-1" role="dialog" aria-labelledby="basicModalLabel" aria-hidden="true">
										<div class="modal-dialog" role="document">
											<form method="POST" enctype="multipart/form-data" name="myForm">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="basicModalLabel">Paiement des Traites</h5>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
												
												<div class="modal-body">
													<div class="row gutters">
														
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="display: none;">
															<div class="form-group">
																<label for="id_trait">id<small style="color: red;">*</small></label>
																<input type="number" class="form-control form-control-lg" id="id_trait" placeholder="id" name="id_car" required>
															</div>
														</div>
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
														    <div class="form-group">
																<label for="date_trait">Date traite<small style="color: red;">*</small></label>
																<input type="date" class="form-control form-control-lg" placeholder="Date traite" id="date_trait" name="date_trait" required>
															</div>
														</div>
														
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
															<div class="form-group">
																<label for="prix_trait">Prix traite<small style="color: red;">*</small></label>
																<input type="number" class="form-control form-control-lg" id="prix_trait" placeholder="Prix traite" name="prix_trait" required>
															</div>
														</div>
														
														
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-lighten" data-dismiss="modal">Close</button>
													<button type="submit" class="btn btn-primary" name="updatetrait">Enregistrer</button>
												</div>
												
											  </div>
											</form>
											
										</div>
									
									</div>
										
								
	<!-- update  -->
				<?php include("function/update/update_traite.php"); ?>

								
							
							

								
							
							
							
							</div>
						</div>
					</div>
					<!-- Row end -->

				</div>
				<!-- Content wrapper end -->
	<!-- delete -->
				<?php include("function/delete/delete_car.php"); ?>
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

		<!-- Data Tables -->
		<script src="vendor/datatables/dataTables.min.js"></script>
		<script src="vendor/datatables/dataTables.bootstrap.min.js"></script>
		
		<!-- Custom Data tables -->
		<script src="vendor/datatables/custom/custom-datatables.js"></script>
		<!-- Datepickers -->
		<script src="vendor/datepicker/js/picker.js"></script>
		<script src="vendor/datepicker/js/picker.date.js"></script>
		<script src="vendor/datepicker/js/custom-picker.js"></script>
			<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>	

		
	

		 <script src="function/modal_GetVal/assurance_visiteTch.js"></script>
<!-- Main Js Required -->
		<script src="js/main.js"></script>
		
			<script>
			$('[data-tooltip="tooltip"]').tooltip();
		</script>
		<script>  
      
             var v = document.getElementById("b");
			 var vv = document.getElementById("bb"); 
             v.className += " active-page";
			 vv.className += " active-page";
		</script>

	</body>

</html>