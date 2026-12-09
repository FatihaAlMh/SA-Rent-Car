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
				<?php
				if(isset($_GET["Y"]))
                  {
				   $Years_Filtre=$_GET['Y'];
				  }
				  else
				  {
					echo"<script>window.open('error2.php', '_self');</script>  ";
				  }
				   
				   ?>
<?php include("function/short_number.php");
include("function/Stat/select_reparation.php");
include("function/Stat/select_assurance.php");
include("function/Stat/select_visite_T.php");
include("function/Stat/select_contrats.php");
include("function/Stat/select_count_contrat.php");
include("function/Stat/select_trait.php");
?>

				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Statistiques</li>
						<li class="breadcrumb-item active">
							<a href="#">Revenus et dépense</a>
						</li>
						
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">

					<!-- Row start -->
					<div class="row gutters">
						<div class="col-xl-9 col-lg-9 col-md-9 col-sm-12 col-12">
							<div class="card">
								<div class="card-body p-0">
									<div class="invoice-container">

										<div class="invoice-header">
											<!-- Row start -->
											<div class="row gutters">
												<div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
													<div class="invoice-logo">Revenus et dépense</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-3">
												<form name="contacts" method="post">
												<select class="form-control selectpicker" data-style="btn-danger" name="years_stat" id="Years_fil">
												<?php include("function/list_deroulant/deroulant_Year_stat.php"); ?>
												</select>
												</form>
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
													
													<div class="table-responsive">
														<table class="table">
															<thead>
																<tr>
																	<th>Éléments</th>
																	<th>Type</th>
																	<th>Quantity</th>
																	<th>Total</th>
																</tr>
															</thead>
															<tbody>
																<tr>
																	<td>Réservations</td>
																	<th>Recettes</th>
																	<td><?php echo $count_contrat;?></td>
																	<td><?php echo $Total_TTC_reser_final.' '.$devis; ?></td>
																</tr>
																<tr>
																	<td>Assurances</td>
																	<td>Dépense</td>
																	<td><?php echo $quantite_assurance;?></td>
																	<td><?php echo $prix_total_assurance.' '.$devis; ?></td>
																</tr>
																
																<tr>
																	<td>Visite Technique</td>
																	<td>Dépense</td>
																	<td><?php echo $quantite_visiteT;?></td>
																	<td><?php echo $prix_total_visiteT.' '.$devis; ?></td>
																</tr>
																
																<tr>
																	<td>Réparation</td>
																	<td>Dépense</td>
																	<td><?php echo $quantite_repar; ?></td>
																	<td><?php echo $prix_total_repar.' '.$devis; ?></td>
																</tr>
																
																<tr>
																	<td>Traites</td>
																	<td>Dépense</td>
																	<td><?php echo $quantite_trait; ?></td>
																	<td><?php echo $prix_total_trait.' '.$devis; ?></td>
																</tr>
															
															
																
															</tbody>
														</table>
													</div>
												</div>
											</div>
											<!-- Row end -->

											<!-- Row start -->
											<div class="invoice-payment">
												<div class="row gutters">
													<div class="col-lg-6 col-md-6 col-sm-12">
													</div>
												<div class="col-lg-6 col-md-6 col-sm-12 order-last">
														<table class="table m-0">
															<tbody>
																<tr>
																	<td>
																		<p>
																			<strong class="text-success"><strong>Recettes</strong></strong><br>
																			<strong class="text-danger"><strong>Dépenses</strong></strong>
																		</p>
																		
																	</td>
																	<td>
																		<p>
																			<strong class="text-success"><strong><?php echo $Total_TTC_reser_final.' '.$devis; ?></strong></strong><br>
																			<strong class="text-danger"><strong><?php  $depense=$prix_total_assurance+$prix_total_visiteT+$prix_total_repar+$prix_total_trait; echo $depense.' '.$devis; ?></strong></strong>
																		</p>
																		
																	</td>
																</tr>
																<br>
															</tbody>
														</table>
													</div>
												</div>
											</div>
											<!-- Row end -->

										</div>

										 

									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">

							<div class="row gutters">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-4">
									
										<div class="hospital-tiles green">
											<img src="img/revenue.svg" alt="Revenus" />
											<p>Revenus</p>
											<h2><?php $revenu=$Total_TTC_reser_final-$depense; echo number_format_short($revenu);  ?><small style="font-weight: lighter;"><?php echo ' '.$devis; ?></small></h2>
										</div>
								
								</div>
								
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-4">
									
										<div class="hospital-tiles red">
											<img src="img/expenses.svg" alt="Dépenses" />
											<p>Dépenses</p>
											<h2><?php  echo number_format_short($depense);  ?> <small style="font-weight: lighter;"><?php echo ' '.$devis; ?></small></h2>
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

		<!-- Apex Charts -->
		<script src="vendor/apex/apexcharts.min.js"></script>
		<script src="vendor/apex/examples/pie/basic-donut-graph.js"></script>
		<script src="vendor/apex/examples/pie/basic-donut-graph-gradient.js"></script>
		<script src="vendor/apex/examples/pie/basic-donut-graph-monochrome-gradient.js"></script>
		<script src="vendor/apex/examples/pie/basic-donut-graph-monochrome.js"></script>
		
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
			 var vv = document.getElementById("rr"); 
             v.className += " active-page";
			 vv.className += " active-page";
		</script>
		
		<script>
			document.getElementById("Years_fil").value="<?php echo $_GET['Y'];?>";
		</script>
		<script>
			$(function() {
  // bind change event to select
  $('#Years_fil').on('change', function() {
    var url = 'stat1.php?Y=' + $(this).val(); // get selected value
    if (url) { // require a URL
      window.location = url; // redirect
    }
    return false;
  });
});
		</script>

	 

	</body>

</html>