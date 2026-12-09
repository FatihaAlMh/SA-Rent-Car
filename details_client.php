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
	
		<!-- gallery css -->
		<link rel="stylesheet" href="vendor/gallery/gallery.css">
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
  if($client_session=='no')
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
include_once("function/short_number.php");
include_once('function/select/select_client.php');
include_once('function/select/select_count_reserv_client.php'); 
include_once('function/select/select_count_infraction_client.php'); 
include_once('function/select/select_count_accidents_client.php'); 
include_once('function/select/select_revenu_client.php'); 
?>

				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Clients</li>
						<li class="breadcrumb-item active">Informations client</li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">

					<!-- Row start -->
					<div class="row gutters">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="card">
						    <div class="card-body">
						        <div class="row gutters justify-content-center">
					
						<div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-12">
							<div class="hospital-tiles red">
								<img src="img/user333.svg" />
								<h5><strong style="font-weight: bold;" class="text-uppercase"><?php echo $nom. '</strong><strong style="font-weight: bold;" class="text-capitalize">  '.$prenom;?></strong></h5>
								<h6><span class="badge badge-success"> <?php 
								if($type=="Particulier")
								{
								    echo 'Par';
								}
								else
								{
								    echo 'Pro';
								}
								?>
								</span></h6>
							</div>
						</div>
						<div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-12">
							<div class="hospital-tiles blue">
								<img src="img/booking.svg"/>
								<h5><strong style="font-weight: bold" class="text-capitalize" >Réservations</strong></h5>
								<h5><?php echo $count_reserv;?></h5>
							</div>
						</div>
						<div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-12">
							<div class="hospital-tiles secondary">
								<img src="img/penalty.svg"  />
								<h5><strong style="font-weight: bold" class="text-capitalize" >infractions</strong></h5>
								<h5><?php echo $count_infraction;?></h5>
							</div>
						</div>
						<div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-12">
							<div class="hospital-tiles yellow">
								<img src="img/fender-bender.svg"  />
								<h5><strong style="font-weight: bold" class="text-capitalize" >accidents</strong></h5>
								<h5><?php echo $count_accident;?></h5>
							</div>
						</div>
						
						<div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-12">
							<div class="hospital-tiles green">
								<img src="img/revenue.svg"/>
								<h5><strong style="font-weight: bold" class="text-capitalize">revenus</strong></h5>
								<h5><?php echo number_format_short($Total_TTC_revenu).' '.$devis;?></h5>
							</div>
						</div>
						
						<div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-12">
							<div class="hospital-tiles primary">
								<img src="img/graphic.svg"/>
								<h5><strong style="font-weight: bold" class="text-capitalize">statistiques</strong></h5>
								<h5><a href="stat2.php?idclient=<?php echo $id_client; ?>" style="text-decoration: underline;">Voir</a></h5>
							</div>
						</div>
					 
						
						 
					</div>
							   
							</div>
						</div>
						
						
							<div class="row gutters">
						    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
						    <div class="card">
						    <div class="card-body">
						           <ul class="list-group">
								<li class="list-group-item active">
									<h6><i class="fa fa-id-card nav-icon"></i>
									Informations
									</h6>
								</li> 
								<li class="list-group-item">
									N° Permis : <strong style="font-weight: bold;"><?php echo $numpermis;?></strong>
								</li>
								<li class="list-group-item">
									Permis délivré : <strong style="font-weight: bold;"><?php echo  strftime('%d %B %Y', strtotime($permisdelev) );?></strong>
								</li>
								<li class="list-group-item">
									Téléphone : <strong style="font-weight: bold;"><?php echo $tel;?></strong>
									
								</li>
								<li class="list-group-item">
									Email : <strong style="font-weight: bold;"><?php echo $email;?></strong>
									
								</li>
								<li class="list-group-item text-capitalize">
									Adresse : <strong style="font-weight: bold;"><?php echo $adresse?> </strong>
									
								</li>
								<li class="list-group-item text-capitalize">
									Adresse Étranger  : <strong style="font-weight: bold;"><?php echo $adresseetr?> </strong>
									
								</li>
								<li class="list-group-item">
									Pays  : <strong style="font-weight: bold;"><?php echo $pays?> </strong>
									
								</li>
								<li class="list-group-item">
									Ville  : <strong style="font-weight: bold;"><?php echo $ville_client?> </strong>
									
								</li>
								<li class="list-group-item">
									Code Postal  : <strong style="font-weight: bold;"><?php echo $codepostal_client?> </strong>
									
								</li>
								<li class="list-group-item text-uppercase">
									CIN : <strong style="font-weight: bold;"><?php echo $cin;?></strong>
								</li>
								<li class="list-group-item">
									CIN Fin Validée : <strong style="font-weight: bold;"><?php echo  strftime('%d %B %Y', strtotime($cinvld) );?></strong>
								</li>
								
								
								
								
								
								<li class="list-group-item text-uppercase">
									N° Passeport : <strong style="font-weight: bold;"><?php echo $passport;?></strong>
								</li>
								<li class="list-group-item">
									Passeport Fin Validée: <strong style="font-weight: bold;"><?php echo  strftime('%d %B %Y', strtotime($passportvld) );?></strong>
								</li>
								</ul>
						    </div>
						    </div>
						    </div>
						    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
						        <div class="card">
						        <div class="card-body">
						            <ul class="list-group">
						            <li class="list-group-item active">
									<h6><i class="fa fa-id-card nav-icon"></i>
									Détails
									</h6>
								    </li>
								    <li class="list-group-item">
									Type Client : <strong style="font-weight: bold;"><?php echo $type;?></strong>
								    </li>
								<li class="list-group-item">
									Né le : <strong style="font-weight: bold;"><?php echo  strftime('%d %B %Y', strtotime($dns) );?></strong>
								</li>
								<li class="list-group-item">
									Nationalité : <strong style="font-weight: bold;"><?php echo $nationalite;?></strong>
								</li>
								
								
								<li class="list-group-item">
									Sexe : <strong style="font-weight: bold;"><?php echo $sexe;?></strong>
								</li>
								    <li class="list-group-item text-uppercase">
									Raison Sociale : <strong style="font-weight: bold;"><?php echo $nom_ste_client;?></strong>
							        </li>
								<li class="list-group-item">
									ICE : <strong style="font-weight: bold;"><?php echo $ice_client;?></strong>
									
								</li>
								<li class="list-group-item">
									Patente : <strong style="font-weight: bold;"><?php echo $patente_client;?></strong>
									
								</li>
								<li class="list-group-item">
									CNSS : <strong style="font-weight: bold;"><?php echo $cnss_client;?></strong>
									
								</li>
								<li class="list-group-item">
									Identifiant fiscal : <strong style="font-weight: bold;"><?php echo $if_client;?></strong>
									
								</li>
								<li class="list-group-item">
									Registre de commerce : <strong style="font-weight: bold;"><?php echo $rc_client;?></strong>
									
								</li>
								<li class="list-group-item text-capitalize">
									Adresse société : <strong style="font-weight: bold;"><?php echo $adresse_ste;?></strong>
								</li>
								<li class="list-group-item text-capitalize">
								    <div class="baguetteBoxThree gallery">
						<!-- Row start -->
						<div class="row gutters">
						    
						    <?php
						    $idfolder=$_GET['idclient'];
						 
						    // size folder test
						    function folderSize2($dir){
                            $count_size = 0;
                            $count = 0;
                            $dir_array = scandir($dir);
                              foreach($dir_array as $key=>$filename){
                                if($filename!=".." && $filename!="."){
                                   if(is_dir($dir."/".$filename)){
                                      $new_folderSize2 = folderSize2($dir."/".$filename);
                                      $count_size = $count_size+ $new_folderSize2;
                                    }else if(is_file($dir."/".$filename)){
                                      $count_size = $count_size + filesize($dir."/".$filename);
                                      $count++;
                                    }
                               }
                             }
                            return $count_size;
                            }
                            
                            $dir_file_ste = "file_client/$idfolder/";
                            
                             // view all pic
						    
						    
						     if(folderSize2($dir_file_ste)>0)
						    {
                             $files = glob("file_client/$idfolder/*.*");
                            for ($i = 0; $i < count($files); $i++) {
                                $image = $files[$i];
                                ?>
                            <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6">
								<a href="<?php echo $image;?>" class="effects">
									<img src="<?php echo $image;?>" class="img-fluid">
									<div class="overlay">
										<span class="expand">+</span>
									</div>
								</a>
							</div>
							<?php }}
							else
							{
							    echo '&nbsp;&nbsp;<span class="text-danger">Pas fichiers</span>';
							}
							?>
						    </div>
			            </div>
								</li>
								    </ul>
						        </div>
						        </div>
						    </div>
						</div>
						<div class="row gutters">
							<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<?php $permisWidgetMode = 'detail'; $permisClientId = (int)($_GET['idclient'] ?? 0); include('function/permis_ui_widget.php'); ?>
							</div>
						</div>
						<div class="row gutters">
						    
						    
				 	     <!-- contrats -->
				 	 	<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
				 	 	    <?php include("function/Last_id/last_id_facture.php");?>
						 <div class="table-container">
								<h5 class="table-title">Liste des contrats</h5>
								
								<div class="table-responsive">
									<table id="basicExample" class="table m-0">
										<thead>
											<tr>
												<th>N° Contrat</th>
												<th>Client</th>
												<th>Véhicule</th>
												<th>Location</th>
												<th>Prix/Jour</th>
												<th>Durée</th>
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
								<!-- Gene.Facture -->
	<?php include("function/insert/insert_facture.php"); ?>
							</div>
							
                        	<!--infraction-->
							<div class="table-container">
								<h5 class="table-title">Liste des infractions</h5>
								 
								<div class="table-responsive">
									<table id="fixedHeader" class="table">
									   	<thead>
										<tr>
											<th>N° Infraction</th>
											<th>Client</th>
											<th>Véhicule</th>
											<th>Date Infraction</th>
											<th>N° Contrat</th>
											<th>File</th>
											<th>Actions</th>
										</tr>
									</thead>
									<tbody>
										<?php include("function/select_list/list_infraction.php"); ?>
									</tbody>
						    	</table>
								</div>
							</div>
                            <!-- Accidenet -->
                            <div class="table-container">
								<h5 class="table-title">Liste des accidents</h5>
								
								<div class="table-responsive">
									<table id="rowSelection" class="table">
										<thead>
											<tr>
											    <th>N° Contrat</th>
												<th>Client</th>
												<th>Véhicule</th>
												<th>Date Accident</th>
												<th>Images</th>
												<th>Devis/Facture</th>
												<th>Note complémentaire</th>
												<th>Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php include("function/select_list/list_accident.php"); ?>
										</tbody>
						    	</table>
								</div>
							
							</div>
 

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
		<!-- Data Tables -->
		<script src="vendor/datatables/dataTables.min.js"></script>
		<script src="vendor/datatables/dataTables.bootstrap.min.js"></script>
		
		<!-- Custom Data tables -->
		<script src="vendor/datatables/custom/custom-datatables.js"></script>
		<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>	
		
 
		
					<!-- Gallery JS -->
		<script src="vendor/gallery/baguetteBox.js" async></script>
		<script src="vendor/gallery/plugins.js" async></script>
		<script src="vendor/gallery/custom-gallery.js" async></script>

		<!-- Main Js Required -->
		<script src="js/main.js"></script>		
		<script src="function/modal_GetVal/retour.js"></script>
		
		<script>
			$('[data-tooltip="tooltip"]').tooltip();
		</script>
		
		<script>  
      
             var v = document.getElementById("e");
						
             v.className += " active-page";
			      
		</script>
		
 
	 
		
		  
		

	</body>

</html>