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
		
		<!-- Bootstrap Select CSS -->
		<link rel="stylesheet" href="vendor/bs-select/bs-select.css" />
		
		
			<!-- Notify -->
		<link rel="stylesheet" href="vendor/notify/notify-flat.css" />
		<!-- Morris CSS -->
		<link rel="stylesheet" href="vendor/morris/morris.css" />	

		<!-- Main css -->
		<link rel="stylesheet" href="css/main.css">
		
		


		<!-- *************
			************ Vendor Css Files *************
		************ -->	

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
                  if($statistique_session=='no')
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
						<li class="breadcrumb-item">Statistiques</li>
						<li class="breadcrumb-item active">
							<a href="#">Forme graphique</a>
						</li>
						
					</ol>
					
				</div>
				<!-- Page header end -->

<?php
 include('function/select/stat2_Y_last.php');
$Years_Filtre=$last_Y;
$id_vehicule='%';

?>
				<!-- Content wrapper start -->
				<div class="content-wrapper">
					<div class="row gutters">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
							<div class="card">
								<div class="card-body p-0">
									<div class="invoice-container">

										<div class="invoice-header">
											<!-- Row start -->
											<div class="row gutters">
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
													<div class="invoice-logo">Paramètres statistiques</div>
												</div>
											</div>
											<!-- Row end -->
										</div>
						<div class="invoice-address">
											<!-- Row start -->
						<form method="POST" enctype="multipart/form-data" name="myForm">
											<div class="row gutters justify-content-center">
											
												<div class="col-lg-4 col-md-4 col-sm-4">
											<div class="form-group">
												<label for="id_vehicule">Voiture</label>
												<select class="form-control selectpicker" data-style="btn-info" data-live-search="true" name="id_vehicule" id="id_vehicule"> 
												<option value="%">Toutes les voitures</option>
													<?php  include("function/list_deroulant/deroulant_car.php"); ?>
											</select>
											</div>
													
												</div>
												<div class="col-lg-4 col-md-4 col-sm-4">
													
												<div class="form-group">
												<label for="Years_fil">Année</label>
												<select class="form-control selectpicker" data-style="btn-info" data-live-search="true" name="years_stat" id="Years_fil"> 
												<?php include("function/list_deroulant/deroulant_Year_stat_contrat.php"); ?>
											    </select>
											    </div>
												</div>
												<div class="col-lg-12 col-md-12 col-sm-12">
												<div class="text-center">
												<button class="btn btn-danger" name="filtrer">Filtrer</button>
												</div>
												</div>
												
											</div>
						</form>
											<!-- Row end -->
										</div>
						
								</div>
							</div>
						</div>
					
<!-- Row start -->

								    
								    
					<div class="row gutters">
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
							<div class="card">
								<div class="card-body p-0">
									<div class="invoice-container">

										<div class="invoice-header">
											<!-- Row start -->
											<div class="row gutters">
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
													<div class="invoice-logo">Nombre de contrats mensuel</div>
												</div>
											</div>
											<!-- Row end -->
										</div>
						<div class="invoice-address">

											<!-- Row start -->
											
											<!-- Row end -->

											<!-- Row start -->
											<div class="row gutters">
												<div class="col-lg-12 col-md-12 col-sm-12">
													<!-- chart c -->
													<div id="nombre_contrat" class="chart-height"></div>
												</div>
											</div>
											<!-- Row end -->

											

										</div>

										 

									</div>
								</div>
							</div>
						</div>
					
					<!-- graph recette et depense -->
					
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
							<div class="card">
								<div class="card-body p-0">
									<div class="invoice-container">

										<div class="invoice-header">
											<!-- Row start -->
											<div class="row gutters">
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
													<div class="invoice-logo">Chiffre d'affaire mensuel en <?php echo $devis;?></div>
												</div>
											</div>
											<!-- Row end -->
										</div>
						<div class="invoice-address">

											<!-- Row start -->
											
											<!-- Row end -->

											<!-- Row start -->
											<div class="row gutters">
												<div class="col-lg-12 col-md-12 col-sm-12">
													<!-- chart c -->
													<div id="chart_revenu" class="chart-height"></div>
												</div>
											</div>
											<!-- Row end -->

											

										</div>

										 

									</div>
								</div>
							</div>
						</div>
					
					
					</div>
						</div>
					
				</div>
				<!-- Content wrapper end -->


			</div>
			<!-- *************
				************ Main container end *************
			************* -->

		<?php include("function/footer.php");?>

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

		
		<!-- Morris Graphs -->
		<script src="vendor/morris/raphael-min.js"></script>
		<script src="vendor/morris/morris.min.js"></script>
		
			<?php
		include('function/Stat/select_nombre_contrat_stat2.php');
		include('function/Stat/select_revenu_avec_tva_stat2.php');
	    include('function/Stat/select_revenu_sans_tva_stat2.php');
		
		?>
		
		 <script type="text/javascript">
			
			// Morris Bar Chart
var browsersChart =Morris.Bar({
	element: 'chart_revenu',
	data: [
	
		{x: '<?php echo $Janvier_m2; ?>', y: <?php echo str_replace(',', '.', $Janvier4+$Janvier5); ?>},       
		{x: '<?php echo $Février_m2; ?>', y: <?php echo str_replace(',', '.', $Février4+$Février5); ?>},
		{x: '<?php echo $Mars_m2; ?>', y: <?php echo str_replace(',', '.', $Mars4+$Mars5); ?>},
		{x: '<?php echo $Avril_m2; ?>', y: <?php echo str_replace(',', '.', $Avril4+$Avril5); ?>},
		{x: '<?php echo $Mai_m2; ?>', y: <?php echo str_replace(',', '.', $Mai4+$Mai5); ?>},
		{x: '<?php echo $Juin_m2; ?>', y: <?php echo str_replace(',', '.', $Juin4+$Juin5); ?>},
		{x: '<?php echo $Juillet_m2; ?>', y: <?php echo str_replace(',', '.', $Juillet4+$Juillet5); ?>},
		{x: '<?php echo $Août_m2; ?>', y: <?php echo str_replace(',', '.', $Août4+$Août5); ?>},
		{x: '<?php echo $Septembre_m2; ?>', y: <?php echo str_replace(',', '.', $Septembre4+$Septembre5); ?>},
		{x: '<?php echo $Octobre_m2; ?>', y: <?php echo str_replace(',', '.', $Octobre4+$Octobre5); ?>},
		{x: '<?php echo $Novembre_m2; ?>', y: <?php echo str_replace(',', '.', $Novembre4+$Novembre5); ?>},
		{x: '<?php echo $Décembre_m2; ?>', y: <?php echo str_replace(',', '.', $Décembre4+$Décembre5); ?>},
	],
	xkey: 'x',
	ykeys: ['y'],
	labels: ['Nombre'],
	resize: true,
	hideHover: "auto",
	gridLineColor: "#e4e6f2",
	barColors:['#00a9e2', '#ec4842', '#fc9709'],
	  
});
</script>
		
		
		
		
		
 	<script>
			// Morris Bar Colors
Morris.Bar({
	element: 'nombre_contrat',
	data: [
		{x: '<?php echo $Janvier_m; ?>', Nombre: <?php echo $Janvier; ?>},
		{x: '<?php echo $Février_m; ?>', Nombre: <?php echo $Février; ?>},
		{x: '<?php echo $Mars_m; ?>', Nombre: <?php echo $Mars; ?>},
		{x: '<?php echo $Avril_m; ?>', Nombre: <?php echo $Avril; ?>},
		{x: '<?php echo $Mai_m; ?>', Nombre: <?php echo $Mai; ?>},
		{x: '<?php echo $Juin_m; ?>', Nombre: <?php echo $Juin; ?>},
		{x: '<?php echo $Juillet_m; ?>', Nombre: <?php echo $Juillet; ?>},
		{x: '<?php echo $Août_m; ?>', Nombre: <?php echo $Août; ?>},
		{x: '<?php echo $Septembre_m; ?>', Nombre: <?php echo $Septembre; ?>},
		{x: '<?php echo $Octobre_m; ?>', Nombre: <?php echo $Octobre; ?>},
		{x: '<?php echo $Novembre_m; ?>', Nombre: <?php echo $Novembre; ?>},
		{x: '<?php echo $Décembre_m; ?>', Nombre: <?php echo $Décembre; ?>},
	],
	xkey: 'x',
	ykeys: ['Nombre'],
	labels: ['Nombre'],
	resize: true,
	gridLineColor: "#e4e6f2",
	hideHover: "auto",
	barColors:['#ec4842'],
	
});
		</script> 
		
		

		
		
		
		
		<!-- Bootstrap Select JS -->
		<script src="vendor/bs-select/bs-select.min.js"></script>
			<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>
		

		<!-- Main Js Required -->
		<script src="js/main.js"></script>
		<script>  
      
             var v = document.getElementById("r");
			 var vv = document.getElementById("rrr"); 
             v.className += " active-page";
			 vv.className += " active-page";
		</script>
		
		
		

	 

	</body>

</html>