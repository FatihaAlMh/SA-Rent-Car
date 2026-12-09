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
			<!-- css Upload img -->
		 
		<link rel="stylesheet" href="upload/style.css">


		<!-- *************
			************ Vendor Css Files *************
		************ -->
		<!-- select css -->
		<link rel="stylesheet" href="vendor/bs-select/bs-select.css" />
		<!-- Datepicker css -->
		<link rel="stylesheet" href="vendor/datepicker/css/classic.css" />
		<link rel="stylesheet" href="vendor/datepicker/css/classic.date.css" />
		<!-- Data Tables -->
		<link rel="stylesheet" href="vendor/datatables/dataTables.bs4.css" />
		<link rel="stylesheet" href="vendor/datatables/dataTables.bs4-custom.css" />
				<!-- Notify -->
		<link rel="stylesheet" href="vendor/notify/notify-flat.css" />
		<!-- validation -->
 <script src="function/validation/accidents.js"></script>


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
  if($entretien_session=='no')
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
<?php include('function/select/select_accident.php'); ?>

				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Accidents</li>
						<li class="breadcrumb-item active">Modifier info accident</li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">
				    <form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return validateForm()">
						<div class="card-body" style="position: absolute;">
									<div class="notify-notifications clearfix">
										<div id="notes"></div>
									</div>
					    </div>
					<div class="row gutters">
						<div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Image d'accident</div>  
								</div>
								<div class="card-body">
									<div class="doctor-profile">
									<input id="uploadBtn" type="file"  name="files[]" multiple="multiple" accept="image/*" />
									</div>
								</div>
							</div>
							
							<div class="card">
								<div class="card-header">
									<div class="card-title"><var>Devis<sup  style="color: red;font-size: small;font-size: 10px;"> PDF</sup></var></div>
								</div>
								<div class="card-body">
									<div class="doctor-profile">
										<input id="uploadBtn" type="file" name="devis_accident" accept=".pdf"/>
									</div>
								</div>
							</div>
							
							<div class="card">
								<div class="card-header">
									<div class="card-title"><var>Facture<sup  style="color: red;font-size: small;font-size: 10px;"> PDF</sup></var></div>
								</div>
								<div class="card-body">
									<div class="doctor-profile">
										<input id="uploadBtn" type="file" name="facture_accident" accept=".pdf"/>
									</div>
								</div>
							</div>
						</div>
					
					<div class="col-xl-9 col-lg-9 col-md-9 col-sm-9 col-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Info Accident</div>
								</div>
									
								<div class="card-body">
									<div class="row gutters">
									    
									    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group" >
												<label for="num_contrat">N° Contrat</label>
												<select class="form-control selectpicker" id="num_contrat" data-live-search="true" name="num_contrat" disabled>
											   <?php include("function/list_deroulant/deroulant_contrats.php");?>
											</select>
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group" >
												<label for="num_contrat">Voiture</label>
												<select class="form-control selectpicker" id="id_vehicule" data-live-search="true" name="id_vehicule" disabled>
											   <?php include("function/list_deroulant/deroulant_car.php");?>
											</select>
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="date_accident">Date d'accident<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg" id="date_accident" placeholder="Date d'accident" name="date_accident" disabled value="<?php echo $date_accident; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="lieu_accident">Lieu d'accident<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="lieu_accident" placeholder="Lieu d'accident" name="lieu_accident" value="<?php echo $lieu_accident; ?>">
											</div>
										</div>
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="heure_accident">Heure d'accident<small style="color: red;">*</small></label>
												<input type="time" class="form-control form-control-lg" id="heure_accident" placeholder="Heure d'accident" name="heure_accident" value="<?php echo $heure_accident; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group" >
												<label for="etat_accident">Etat Voiture</label>
												<select class="form-control selectpicker" id="etat_accident" data-live-search="true" name="etat_accident">
												<option value="Expertise">Expertise</option>
												<option value="Encours">En cours</option>
												<option value="Park">Reparer</option>
												<option value="Reforme">Reforme</option>
												
											</select>
											</div>
										</div>
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="note_compl_accident">Note complémentaire</label>
												<textarea class="form-control" style="resize: none;" id="note_compl_accident" rows="5" placeholder="Note complémentaire" name="note_compl_accident"><?php echo $note_compl_accident; ?></textarea>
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

					<!-- Row start -->
					<!-- Row end -->
					 
	</form>
	
		<!-- php insert -->
					
					<?php  include("function/update/update_accident.php"); ?>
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
		<!-- Select -->
		<script src="vendor/bs-select/bs-select.min.js"></script>

		<!-- Data Tables -->
		<script src="vendor/datatables/dataTables.min.js"></script>
		<script src="vendor/datatables/dataTables.bootstrap.min.js"></script>
		<!-- Datepickers -->
		<script src="vendor/datepicker/js/picker.js"></script>
		<script src="vendor/datepicker/js/picker.date.js"></script>
		<script src="vendor/datepicker/js/custom-picker.js"></script>
		
		<!-- Custom Data tables -->
		<script src="vendor/datatables/custom/custom-datatables.js"></script>
				<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>	
		<!-- JS Upload img -->
		 <script  src="upload/script.js"></script>

		<!-- Main Js Required -->
		<script src="js/main.js"></script>
		
		<script>
		document.getElementById("num_contrat").value="<?php echo $num_contrat_accident;?>";
		document.getElementById("id_vehicule").value="<?php echo $id_vehicule;?>";
	    document.getElementById("etat_accident").value="<?php echo $etat_voiture_accident;?>";
		</script>
		
		<script>  
      
             var v = document.getElementById("c");
             v.className += " active-page";
            
			
		</script>

	</body>

</html>