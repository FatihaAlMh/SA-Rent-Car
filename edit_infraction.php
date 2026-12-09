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
 <script src="function/validation/infraction.js"></script>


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


				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Paper</li>
						<li class="breadcrumb-item active"><a href="list_infraction.php">Infractions</a></li>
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
									<div class="card-title">File d'infraction</div>
								</div>
								<div class="card-body">
									<div class="doctor-profile">
									
										<div class="input-group mb-3">
											<div class="avatar-upload rounded">
												 <div class="avatar-edit">
															<input type='file' id="imageUpload" accept=".png, .jpg, .jpeg" name="files" />
															<label for="imageUpload"></label>
					
													</div>
													<div class="avatar-preview rounded">
													    <?php 
													    if($_GET['p']=="NULL")
													    {
													        ?>
													         <div id="imagePreview" style="background-image: url(img/selectpic.png); background-size: 100%;">
																 </div>
													        <?php
													    }else
													    {
													    ?>
																 <div id="imagePreview" style="background-image: url(file_infraction/<?php echo $_GET['p']; ?>); background-size: 100%;">
																 </div>
																<?php } ?>
												 </div>
				
											</div>
										</div>
										
									</div>
								</div>
							</div>
						</div>
					
					<div class="col-xl-9 col-lg-9 col-md-9 col-sm-9 col-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Déclaration de l’auteur de l’infraction</div>
								</div>
									
								<div class="card-body">
									<div class="row gutters">
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="num_infraction">N° de l’avis de contravention<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="num_infraction" placeholder="N° de l’avis de contravention" name="num_infraction" value="<?php echo $_GET['numinf'];?>">
											</div>
										</div>
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="dateInfractions">Date d'infraction<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg" id="dateInfractions" placeholder="Date d'infraction" name="dateInfractions" value="<?php echo $_GET['dateInfractions'];?>" disabled>
											</div>
										</div>
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group" >
												<label for="id_vehicule">Voiture</label>
												<select class="form-control selectpicker" id="id_vehicule" data-live-search="true" name="id_vehicule" disabled>
												<option value="">Spécifiez...</option>
												<?php include("function/list_deroulant/deroulant_car.php"); ?>
											</select>
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">  
											<div class="form-group" >
												<label for="id_client">Client</label>
												<select class="form-control selectpicker" id="id_client" data-live-search="true" name="id_client" disabled>
												<option value="">Spécifiez...</option>
												<?php include("function/list_deroulant/deroulant_client.php"); ?>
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

					<!-- Row start -->
					<!-- Row end -->
					 
	</form>
	
		<!-- php insert -->
					
					<?php  include("function/update/update_infraction.php"); ?>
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
		document.getElementById("id_vehicule").value="<?php echo $_GET['id_vehicule'];?>";
		document.getElementById("id_client").value="<?php echo $_GET['id'];?>";
		</script>
		
		<script>  
      
             var v = document.getElementById("i");
			 v.className += " active-page";
             
			
		</script>

	</body>

</html>