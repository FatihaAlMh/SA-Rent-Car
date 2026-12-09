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
		
		

		<!-- Main Js Required -->
		<script src="js/main.js"></script>
		<!-- css Upload img -->
		 
		<link rel="stylesheet" href="upload/style.css">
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
		<!-- Flag css -->
		<link href="css/flag-icon.css" rel="stylesheet">
		
		<!-- Minicolor -->
		<script src="minicolors/bootstrap.min.js"></script>
		<script src="minicolors/jquery.minicolors.js"></script>
		<link rel="stylesheet" href="minicolors/jquery.minicolors.css">
		<script>
    $(document).ready( function() {

      $('.demo').each( function() {
        
        $(this).minicolors({
          control: $(this).attr('data-control') || 'hue',
          defaultValue: $(this).attr('data-defaultValue') || '',
          format: $(this).attr('data-format') || 'hex',
          keywords: $(this).attr('data-keywords') || '',
          inline: $(this).attr('data-inline') === 'true',
          letterCase: $(this).attr('data-letterCase') || 'lowercase',
          opacity: $(this).attr('data-opacity'),
          position: $(this).attr('data-position') || 'bottom',
          swatches: $(this).attr('data-swatches') ? $(this).attr('data-swatches').split('|') : [],
          change: function(value, opacity) {
            if( !value ) return;
            if( opacity ) value += ', ' + opacity;
            if( typeof console === 'object' ) {
              console.log(value);
            }
          },
          theme: 'bootstrap'
        });

      });

    });
  </script>
 <!-- validation -->
 <script src="function/validation/contrat_devis.js"></script>
 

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
<?php include('function/select/select_contrat.php');?>

			<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Paper</li>
						<li class="breadcrumb-item"><a href="list_contrats.php">Contrats</a></li>
						<li class="breadcrumb-item active">Modifier Contrat</li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">
<form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return validateForm()">
					<!-- Row start -->
					<div class="card-body" style="position: absolute;">
									<div class="notify-notifications clearfix">
										<div id="notes"></div>
									</div>
					</div>  					
					<div class="row gutters">
						<div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">1- Informations sur Locataire</div>
								</div>
								<div class="card-body">
									<div class="row gutters">
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Client">N° devis<small style="color: red;">*</small></label>
												
												<input type="text" class="form-control form-control-lg" id="Lieu de livraison" placeholder="Lieu de livraison" name="num_devis" readonly value="<?php echo $num_devis; ?>">
											
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Client">Client<small style="color: red;">*</small></label>
												<input type="text" value="<?php echo $id_client; ?>" readonly name="id_client2" style="display: none;">
												<input type="text" class="form-control form-control-lg" id="Lieu de livraison" placeholder="Lieu de livraison" name="id_client" readonly value="<?php echo $nom_client.' ' .$prenom_client; ?>">
											
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Véhicule">Véhicule<small style="color: red;">*</small></label>
												<input type="text" value="<?php echo $id_vehicule; ?>" readonly name="id_vehicule2" style="display: none;">
												<input type="text" class="form-control form-control-lg" id="Lieu de livraison" placeholder="Lieu de livraison" name="id_vehicule"readonly value="<?php echo $marque.'-'.$modele.' ~~ ' .$matricule; ?>">
											
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="id_agence">Agence<small style="color: red;">*</small></label>
												<input type="text" value="<?php echo $id_agence; ?>" readonly name="id_agence2" style="display: none;">
												<input type="text" class="form-control form-control-lg" id="Lieu de livraison" placeholder="Lieu de livraison" name="id_agence"readonly value="<?php echo $ville_agence; ?>">
											
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Lieu de livraison">Lieu de livraison<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="Lieu de livraison" placeholder="Lieu de livraison" name="lieu_livraison" value="<?php echo $lieu_livraison; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Date de livraison">Date de livraison<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg" id="Date de livraison" placeholder="Date de livraison" name="date_livraison" value="<?php echo $date_livraison; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Heure de livraison">Heure de livraison</label>
												<input type="time"  class="form-control form-control-lg" id="Heure de livraison" placeholder="Heure de livraison" name="heure_livraison" value="<?php echo $heure_livraison; ?>">
											</div>
										</div>
										
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Lieu de réception">Lieu de réception<small style="color: red;">*</small></label>
												<input type="text" class="form-control form-control-lg" id="Lieu de réception" placeholder="Lieu de réception" name="lieu_reception" value="<?php echo $lieu_reception; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Date de réception">Date de réception<small style="color: red;">*</small></label>
												<input type="date" class="form-control form-control-lg" id="Date de réception" placeholder="Date de réception" name="date_reception" value="<?php echo $date_reception; ?>">
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Heure de réception">Heure de réception</label>
												<input type="time"  class="form-control form-control-lg" id="Heure de réception" placeholder="Heure de réception" name="heure_reception" value="<?php echo $heure_reception; ?>">
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Prixjour">Prix/jour<small style="color: red;">*</small></label>
												<input type="number" class="form-control form-control-lg" id="Prixjour" placeholder="Prix/jour" name="prix_jour" value="<?php echo $prix_jour; ?>" min="0" step="0.01">
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="Caution">Caution</label>
												<input type="text" class="form-control form-control-lg" id="Caution" placeholder="Caution" name="caution" value="<?php echo $caution; ?>">
											</div>
										</div>
										
										
									
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12"  id="inputToDisplayassurance">
											<div class="form-group">
												<label for="Frais d'assurance">Frais d'assurance</label>
												<input type="number" class="form-control form-control-lg" id="Frais d'assurance" placeholder="Frais d'assurance" name="frais_assurance" value="<?php echo $frais_assurance; ?>" min="0" step="0.01">
											</div>
										</div>
											<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12" id="inputToDisplaytype1">
											<div class="form-group">
												<label for="ConducteurSuppl">Conducteur Supplémentaire</label>
												<select class="form-control selectpicker" data-live-search="true" id="ConducteurSuppl" name="id_conducteursupl">
												<option value="">Spécifiez...</option>
												<?php  include("function/list_deroulant/deroulant_client.php"); ?>
                                                </select>
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="reservoir">Réservoir<small style="color: red;">*</small></label>
												<select class="form-control selectpicker" name="reservoir" id="reservoir">
												  <option value="">Spécifiez...</option>
														<option value="niv1.png">25%</option>
														<option value="niv2.png">50%</option>
														<option value="niv3.png">75%</option>
														<option value="niv4.png">100%</option>
											</select>
											</div>
										</div>
										
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Km de départ">Km de départ</label>
												<input type="number" class="form-control form-control-lg" id="Km de départ" placeholder="Km de départ" name="km_depart" value="<?php echo $km_depart; ?>" min="0">
											</div>
										</div>
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="form-group">
												<label for="Km de départ">Km de retour</label>
												<input type="number" class="form-control form-control-lg" id="Km de retour" placeholder="Km de retour" name="km_retour" value="<?php echo $km_retour; ?>" min="0">
											</div>
										</div>
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="documents_car">Documents</label>
												<select class="form-control selectpicker"  id="documents_car" data-actions-box="true" name="documents_car[]" multiple>
												<option value="Carte grise">Carte grise</option>
                                                <option value="Assurance">Assurance</option>
                                                <option value="Vignette">Vignette</option>
                                                <option value="Visite technique">Visite technique</option>
                                                <option value="Autorisation">Autorisation</option>
                                                <option value="Contrat">Contrat</option>
												</select>
											</div>
										</div>
										
										<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
											<div class="form-group">
												<label for="option_car">Options</label>
												<select class="form-control selectpicker" data-actions-box="true"  id="option_car" name="option_car[]" multiple>
												<option value="Climatisation">Climatisation</option>
                                                <option value="Extincteur">Extincteur</option>
                                                <option value="Gilet">Gilet</option>
                                                <option value="Post Radio">Post Radio</option>
                                                <option value="Roue Secours">Roue Secours</option>
                                                <option value="Siege Bebe">Siege Bebe</option>
												</select>
											</div>
										</div>
										
										
										
										
							
										
									
										
										
									</div>
								</div>
							</div>
						</div>
						
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
							<div class="card">
								<div class="card-header">
									<div class="card-title">2- Informations sur le Paiement</div>
								</div>
								<div class="card-body">
									<div class="row gutters">
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="mode_reglm">Mode de réglement</label>
												<select class="form-control selectpicker" name="mode_reglm" id="mode_reglm">
												        <option value="">Spécifiez...</option>
														<option value="TIP">TIP</option>
														<option value="Virement">Virement</option>
														<option value="Prélèvement">Prélèvement</option>
														<option value="Espèce">Espèce</option>
														<option value="Carte bancaire">Carte bancaire</option>
														<option value="Chèque">Chèque</option>
											</select>
											</div>
										</div>
											
			
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="condiction_reglm">Conditions de réglement</label>
												<select class="form-control selectpicker" name="condiction_reglm" id="condiction_reglm">
													<option value="">Spécifiez...</option>
												        <option value="à la livraison">à la livraison</option>
														<option value="à la réception">à la réception</option>
														<option value="50/50">50% au départ / 50% au retour</option>
														<option value="à la fin du mois">à la fin du mois</option>
														<option value="30 jours">30 jours</option>
														<option value="60 jours">60 jours</option>
											</select>
											</div>
										</div>
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="Date d'échéance">Date d'échéance</label>
												<input type="date" class="form-control form-control-lg" id="Date d'échéance" placeholder="Date d'échéance" name="date_echeance" value="<?php echo $date_echeance; ?>">
											</div>
										</div>
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="Avance">Avance</label>
												<input type="number" class="form-control form-control-lg" id="Avance" placeholder="Avance"  name="prix_avance" value="<?php echo $prix_avance; ?>" min="0" step="0.01">
											</div>
										</div>
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label for="Note complémentaire">Note complémentaire</label>
												<textarea class="form-control" style="resize: none;" id="Note complémentaire" rows="12" placeholder="Note complémentaire" name="note_compl"><?php echo$note_compl; ?></textarea>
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
					
						
					
				</div>
						
					
</form>
					</div>
					<!-- Row end -->

				</div>
				<!-- Content wrapper end -->
				
					<!-- php insert -->
					
					<?php  include("function/update/update_contrat_devis.php"); ?>
				
				

			</div>
			<!-- *************
				************ Main container end *************
			************* -->

			<?php include("function/footer.php"); ?>

		</div>
		<!-- Datepickers -->
		<script src="vendor/datepicker/js/picker.js"></script>
		<script src="vendor/datepicker/js/picker.date.js"></script>
		<script src="vendor/datepicker/js/custom-picker.js"></script>
		<!-- JS Upload img -->
		 <script  src="upload/script.js"></script>
		 
			<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>	
		
		
			<script>  
      
             var v = document.getElementById("i");
             v.className += " active-page";
			     
		</script>
				
								<!-- JS for rempl.derol -->
			<script>
			
											document.getElementById("mode_reglm").value="<?php echo $mode_reglm; ?>";
											document.getElementById("condiction_reglm").value="<?php echo $condiction_reglm; ?>";
											document.getElementById("ConducteurSuppl").value="<?php echo $id_conducteursupl; ?>";
											document.getElementById("reservoir").value="<?php echo $reservoir; ?>";
											 
            </script>
					
		<script type="text/javascript">
		
var string = "<?php echo $option_car; ?>";
var optionsToSelect = string.split(",");
var select = document.getElementById( 'option_car' );

for ( var i = 0, l = select.options.length, o; i < l; i++ )
{
  o = select.options[i];
  if ( optionsToSelect.indexOf( o.text ) != -1 )
  {
    o.selected = true;
  }
}

</script>

<script type="text/javascript">

var string2 = "<?php echo $documents_car; ?>";
var optionsToSelect2 = string2.split(",");
var select2 = document.getElementById( 'documents_car' );

for ( var i = 0, l = select2.options.length, oo; i < l; i++ )
{
  oo = select2.options[i];
  if ( optionsToSelect2.indexOf( oo.text ) != -1 )
  {
    oo.selected = true;
  }
}

</script>
										

	</body>

</html>