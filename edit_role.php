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
					<!-- Notify -->
		<link rel="stylesheet" href="vendor/notify/notify-flat.css" />


		<!-- *************
			************ Vendor Css Files *************
		************ -->
		<!-- Bootstrap Select CSS -->
		<link rel="stylesheet" href="vendor/bs-select/bs-select.css" />
		<!-- Datepicker css -->
		<link rel="stylesheet" href="vendor/datepicker/css/classic.css" />
		<link rel="stylesheet" href="vendor/datepicker/css/classic.date.css" />
		

	
	
	
		
 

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
  if($agent_session=='no')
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

<?php include('function/select/select_agent.php');
include('function/select/select_agent_role.php'); 
?>

				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Agents</li>
						<li class="breadcrumb-item active">Rôle d'autorisation</li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">

					<!-- Row start -->
					<div class="row gutters">
						<div class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-xs-12">
										<ul class="list-group">
								<li class="list-group-item active">
									<h6><i class="fa fa-bars nav-icon"></i>
									
									Menu
									</h6>
									
								</li>
								
								 
								<div class="list-group">
								
									<a href="list_agent.php" class="list-group-item list-group-item-action"><i class="icon-list1 nav-icon"></i> Liste des agents</a>
									<a href="add_agent.php" class="list-group-item list-group-item-action"><i class="icon-add_box nav-icon"></i> Ajouter agent</a>
									<a href="edit_agent.php?idagent=<?php echo $id_agent; ?>" class="list-group-item list-group-item-action"><i class="icon-edit1 nav-icon"></i> Modifier agent</a>
									</div>
								 
						            
										</ul>
									
						</div>
						
						<div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 col-12">
							<div class="card">
								<div class="card-header d-flex align-items-center justify-content-between flex-wrap" style="gap:8px;">
									<div class="card-title">Les droits d'utilisateur</div>
									<div class="d-flex flex-wrap" style="gap:6px;">
										<button type="button" class="btn btn-sm btn-outline-primary gp-role-preset" data-preset="Manager d'entreprise">Admin</button>
										<button type="button" class="btn btn-sm btn-outline-primary gp-role-preset" data-preset="Manager d'agence">Manager d'agence</button>
										<button type="button" class="btn btn-sm btn-outline-primary gp-role-preset" data-preset="Agent de comptoir">Agent de comptoir</button>
										<button type="button" class="btn btn-sm btn-outline-primary gp-role-preset" data-preset="Responsable Parc">Responsable Parc</button>
									</div>
								</div>
								<script>
								document.addEventListener('DOMContentLoaded', function(){
									var presets = <?php echo json_encode(array_map(fn($p) => $p['perms'], gp_role_presets())); ?>;
									document.querySelectorAll('.gp-role-preset').forEach(function(btn){
										btn.addEventListener('click', function(){
											var p = presets[this.getAttribute('data-preset')];
											if (!p) return;
											Object.keys(p).forEach(function(k){
												var cb = document.getElementById(k);
												if (cb) cb.checked = (p[k] === 'yes');
											});
										});
									});
								});
								</script>
								<div class="card-body">
									<form method="POST" enctype="multipart/form-data" name="myForm">
									<div class="row gutters">
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Nom">Nom : <strong style="font-weight: bold;"><?php echo $nom; ?></strong></label>
												
											</div>
										</div>
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Nom">Prénom : <strong style="font-weight: bold;"><?php echo $prenom; ?></strong></label>
												
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Nom">Email : <strong style="font-weight: bold;"><?php echo $email; ?></strong></label>
												
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Nom">Poste : <strong style="font-weight: bold;"><?php echo $role; ?></strong></label>
												
											</div>
										</div>
										
										
									</div>
									<br>
									<div class="row gutters">
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="vehicule" value="yes" name="vehicule">
											<label class="custom-control-label" for="vehicule">Le droit d'accès aux Voitures</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="client" value="yes" name="client">
											<label class="custom-control-label" for="client">Le droit d'accès aux Clients</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="contrat" value="yes" name="contrat">
											<label class="custom-control-label" for="contrat">Le droit d'accès aux Contrats</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="devis" value="yes" name="devis">
											<label class="custom-control-label" for="devis">Le droit d'accès aux Devis</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="facture" value="yes" name="facture">
											<label class="custom-control-label" for="facture">Le droit d'accès aux Factures</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="categorie" value="yes" name="categorie">
											<label class="custom-control-label" for="categorie">Le droit d'accès aux Catégorie</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="reservation" value="yes" name="reservation">
											<label class="custom-control-label" for="reservation">Le droit d'accès aux Réservation</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="agence" value="yes" name="agence">
											<label class="custom-control-label" for="agence">Le droit d'accès aux Agence</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="agent" value="yes" name="agent">
											<label class="custom-control-label" for="agent">Le droit d'accès aux Agent</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="entretien" value="yes" name="entretien">
											<label class="custom-control-label" for="entretien">Le droit d'accès aux Entretien</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="parametre" value="yes" name="parametre">
											<label class="custom-control-label" for="parametre">Le droit d'accès aux Paramétre</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
										<div class="custom-control custom-switch">
											<input type="checkbox" class="custom-control-input" id="statistique" value="yes" name="statistique">
											<label class="custom-control-label" for="statistique">Le droit d'accès aux Statistiques</label>
										</div>
										
										<div class="mb-3"></div>
										</div>
										
										
										
										
										
										
									</div>
											<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="text-right">
												
												 
												<button class="btn btn-primary" name="update">Enregistrer</button>
												
											</div>
											
											
										</div>
									

									
									</form>
									<!-- php insert -->
					
					<?php  include("function/update/update_role.php"); ?>
								</div>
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
      
             var v = document.getElementById("g");
						
             v.className += " active-page";
			      
		</script>
		
		<script>
	
	
			var vehicule = document.getElementById('vehicule');
			var categorie = document.getElementById('categorie');
			var reservation = document.getElementById('reservation');
			var client = document.getElementById('client');
			var agence = document.getElementById('agence');
			var agent = document.getElementById('agent');
			var entretien = document.getElementById('entretien');
			var devis = document.getElementById('devis');
			var contrat = document.getElementById('contrat');
			var facture = document.getElementById('facture');
			var parametre = document.getElementById('parametre');
			var statistique = document.getElementById('statistique');
			
		
			var vehicule_base= '<?php echo $vehicule;?>';
			var categorie_base= '<?php echo $categorie;?>';
			var reservation_base= '<?php echo $reservation;?>';
			var client_base= '<?php echo $client;?>';
			var agence_base= '<?php echo $agence;?>';
			var agent_base= '<?php echo $agent;?>';
			var entretien_base= '<?php echo $entretien;?>';
			var devis_base= '<?php echo $devis;?>';
			var contrat_base= '<?php echo $contrat;?>';
			var facture_base= '<?php echo $facture;?>';
			var parametre_base= '<?php echo $parametre;?>';
			var statistique_base= '<?php echo $statistique;?>';
			
		
		
			
			if(vehicule_base=='yes')
			{
				vehicule.checked=true;
			}
			else
			{
				vehicule.checked=false;
			}
			
			
			if(categorie_base=='yes')
			{
				categorie.checked=true;
			}
			else
			{
				categorie.checked=false;
			}
			
				if(reservation_base=='yes')
			{
				reservation.checked=true;
			}
			else
			{
				reservation.checked=false;
			}
            
            
            if(client_base=='yes')
			{
				client.checked=true;
			}
			else
			{
				client.checked=false;
			}
			
			if(agence_base=='yes')
			{
				agence.checked=true;
			}
			else
			{
				agence.checked=false;
			}
            
            
            if(agent_base=='yes')
			{
				agent.checked=true;
			}
			else
			{
				agent.checked=false;
			}
			
			 
			if(entretien_base=='yes')
			{
				entretien.checked=true;
			}
			else
			{
				entretien.checked=false;
			}
            
            
            if(devis_base=='yes')
			{
				devis.checked=true;
			}
			else
			{
				devis.checked=false;
			}
			if(contrat_base=='yes')
			{
				contrat.checked=true;
			}
			else
			{
				contrat.checked=false;
			}
            
            
            if(facture_base=='yes')
			{
				facture.checked=true;
			}
			else
			{
				facture.checked=false;
			}
			if(parametre_base=='yes')
			{
				parametre.checked=true;
			}
			else
			{
				parametre.checked=false;
			}
            
            
            if(statistique_base=='yes')
			{
				statistique.checked=true;
			}
			else
			{
				statistique.checked=false;
			}

   
		</script>
		

	</body>

</html>