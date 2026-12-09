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
  if($contrat_session=='no')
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

<!-- php last id facture -->
<?php include("function/Last_id/last_id_facture.php");?>
				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Paper</li>
						<li class="breadcrumb-item active">Liste des contrats</li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">
					
						
							<div class="text-left">
												<button onclick="window.location.href='add_contrat.php';" type="button" class="btn btn-primary">
													<i class="icon-circle-with-plus"></i>
													Nouveau Contrat</button>
												
												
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
											<tr><th>N° ID</th>
												<th>N° Contrat</th>
												<th>Client</th>
												<th>Véhicule</th>
												<th>Location</th>
												<th>Prix/Jour</th>
												<th>Durée</th>
												<th>Etat</th>
												<th>Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php include("function/select_list/list_contrats.php"); ?>
										
											
										
										</tbody>
									</table>
								</div>
								
								<!-- Modal -->
									<div class="modal fade" id="basicModal" tabindex="-1" role="dialog" aria-labelledby="basicModalLabel" aria-hidden="true">
										<div class="modal-dialog" role="document">
											<form method="POST" enctype="multipart/form-data" name="myForm">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="basicModalLabel">Retour</h5>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
												
												<div class="modal-body">
													<div class="row gutters">
													    
													<div class="col-lg-12 col-md-12 col-sm-12">
													    <div class="form-group">
													   <small>N° Contrat - <span class="badge badge-info" id="numcontrat2" name="numcontrat2"></span></small> 
													   </div>
													</div>
												
												  <div class="col-lg-6 col-md-6 col-sm-6">
													<div class="form-group">
														<small>Montant Payée - <span class="badge badge-success" id="prixttc"></span></small> 
													</div>
												</div>
												
												<div class="col-lg-6 col-md-6 col-sm-6">
												<div class="form-group">
														<small>Reste - <span class="badge badge-danger" id="prixrest"></span></small> 
												</div>	 
												
												</div>
														
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" >
															<div class="form-group">
															
																<input type="hidden" class="form-control form-control-lg" id="numcontrat"  name="numcontrat" required>
															 
															</div>
														</div>
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
															<div class="form-group">
																<label for="avance">Règlement<small style="color: red;">*</small></label>
																<input type="number" class="form-control form-control-lg" id="avance" placeholder="Prix Avance" name="avance" step="0.01" required>
															</div>
														</div>
														
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
															<div class="form-group">
																<label for="datereception">Date Retour<small style="color: red;">*</small></label>
																<input type="date" class="form-control form-control-lg" id="datereception" placeholder="Date Retour" name="datereception" required>
															</div>
														</div>
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-lighten" data-dismiss="modal">Close</button>
													<button type="submit" class="btn btn-primary" name="update_retour">Enregistrer</button>
												</div>
												
												
												
											  </div>
											</form>
											
											<?php include('function/update/update_retour.php');?>
										
										</div>
									</div>
									
								<!--*************************
									*************************
									*************************
									Basic table end
								*************************
								*************************
								*************************-->

							</div>
						</div>
					</div>
					<!-- Row end -->
<!-- delete -->
	<?php include("function/delete/delete_contrat.php"); ?>
	<!-- Gene.Facture -->
	<?php include("function/insert/insert_facture.php"); ?>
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

		<!-- Data Tables -->
		<script src="vendor/datatables/dataTables.min.js"></script>
		<script src="vendor/datatables/dataTables.bootstrap.min.js"></script>
		
		<!-- Custom Data tables -->
		<script src="vendor/datatables/custom/custom-datatables.js"></script>
		<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>	

		<!-- Main Js Required -->
		<script src="js/main.js"></script>
		<script src="function/modal_GetVal/retour.js"></script>
		
		<script>
			$('[data-tooltip="tooltip"]').tooltip();
		</script>
		
		<script>  
      
             var v = document.getElementById("i");
			 var vv = document.getElementById("iii"); 
             v.className += " active-page";
			 vv.className += " active-page";
		</script>

	</body>

</html>