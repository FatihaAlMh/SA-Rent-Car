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
                  if($parametre_session=='no')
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
						<li class="breadcrumb-item">Paramètres</li>
						<li class="breadcrumb-item active">Informations de compte</li>
					</ol>
					
				</div>
				<!-- Page header end -->
                   
									

				<!-- Content wrapper start -->
				<div class="content-wrapper">

					<!-- Row start -->
					<div class="row gutters">
						<div class="col-xl-12">
							
								<div class="card-body">
									<!-- Row start -->
									<div class="row gutters">
									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-xs-12">
										<ul class="list-group">
											<li class="list-group-item active">
												<h6><i class="fa fa-car nav-icon"></i>
												
												Aperçu
												</h6>
												
											</li>
											<li class="list-group-item  justify-content-between align-items-center">
												<img src="image/logo/<?php echo $image;?>" class="card-img-top"/>
											</li>
											<li>
											<div class="list-group">
											
											
												<a href="edit_setting.php" class="list-group-item list-group-item-action"><i class="icon-add_box nav-icon"></i> Modifier Compte</a>
												<a href="conditions_generales.php" class="list-group-item list-group-item-action"><i class="fa-solid fa-file-contract nav-icon"></i> Conditions générales</a>
												<a href="#" class="list-group-item list-group-item-action" data-toggle="modal" data-target="#basicModal"><i class="icon-upload-to-cloud"></i> Pi&egrave;ce d'identit&eacute;</a>
						
												</div>
											</li>
											
											<li>
										 
						            
										</ul>
									
						            </div>
                                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 col-xs-12">
						
							<ul class="list-group">
								<li class="list-group-item active">
									<h6><i class="fa fa-building-o nav-icon"></i>
									
									Informations Compte
									</h6>
									
								</li>
								
								<li class="list-group-item">
									Raison Sociale : <strong style="font-weight: bold;"><?php echo $nom_ste; ?></strong>
								</li>
								<li class="list-group-item">
									Représentant juridique : <strong style="font-weight: bold;"><?php echo $nom_repre.' '.$prenom_repre; ?></strong>
								</li>
								<li class="list-group-item">
									CIN Représentant juridique : <strong style="font-weight: bold;"><?php echo $cin_repre; ?></strong>
								</li>
								<li class="list-group-item">
									Adresse : <strong style="font-weight: bold;"><?php echo $adresse; ?></strong>
								</li>
								<li class="list-group-item">
									Ville : <strong style="font-weight: bold;"><?php echo $ville; ?></strong>
								</li>
								<li class="list-group-item">
									Pays : <strong style="font-weight: bold;"><?php echo $pays; ?></strong>
								</li>
								<li class="list-group-item">
									Code Postal : <strong style="font-weight: bold;"><?php echo $codepostal; ?></strong>
								</li>
								<li class="list-group-item">
									Téléphone : <strong style="font-weight: bold;"><?php echo $tel_compte; ?></strong>
								</li>
								<li class="list-group-item">
									Fax : <strong style="font-weight: bold;"><?php echo $fax; ?></strong>
								</li>
								<li class="list-group-item">
									Email : <strong style="font-weight: bold;"><?php echo $email_compte; ?></strong>
								</li>
								<li class="list-group-item">
									Site Web : <strong style="font-weight: bold;"><?php echo $siteweb; ?></strong>
								</li>
								
								<li class="list-group-item">
									Banque/RIB : <strong style="font-weight: bold;"><?php echo $nom_bank.' ['.$RIB.']'; ?></strong>
								</li>
								
								<li class="list-group-item">
									Capital : <strong style="font-weight: bold;"><?php echo number_format((float)"$capital",0,",",".").' ' .$devis; ?> </strong>
								</li>
								
								<li class="list-group-item">
									Registre de commerce : <strong style="font-weight: bold;"><?php echo $rc; ?></strong>
								</li>
								<li class="list-group-item">
									Identifiant fiscal : <strong style="font-weight: bold;"><?php echo $idf; ?></strong>
								</li>
								<li class="list-group-item">
									CNSS : <strong style="font-weight: bold;"><?php echo $cnss; ?></strong>
								</li>
								<li class="list-group-item">
									ICE : <strong style="font-weight: bold;"><?php echo $ice; ?></strong>
								</li>
								<li class="list-group-item">
									Patente : <strong style="font-weight: bold;"><?php echo $patente; ?></strong>
								</li>
								<li class="list-group-item">
									TVA : <strong style="font-weight: bold;"><?php echo $tva; ?>&nbsp;%</strong>
								</li>
								<li class="list-group-item">
									DEVISE : <strong style="font-weight: bold;"><?php echo $devis; ?></strong>
								</li>
								<li class="list-group-item">
									Alerte vidange : <strong style="font-weight: bold;"><?php echo $alert_vidange; ?>&nbsp;KM</strong>
								</li>
								<li class="list-group-item">
									Alerte chaine de distribution : <strong style="font-weight: bold;"><?php echo $alert_chained; ?>&nbsp;KM</strong>
								</li>
								<li class="list-group-item">
									Alerte Assurance/ Viste Technique : <strong style="font-weight: bold;"><?php echo $alert_assur_visite; ?>&nbsp;Mois</strong>
								</li>
								
								<li class="list-group-item text-capitalize">
								    <div class="baguetteBoxThree gallery">
						<!-- Row start -->
						<div class="row gutters">
						    
						    
						    
						    <?php
						    // size folder test
						    function folderSize($dir){
                            $count_size = 0;
                            $count = 0;
                            $dir_array = scandir($dir);
                              foreach($dir_array as $key=>$filename){
                                if($filename!=".." && $filename!="."){
                                   if(is_dir($dir."/".$filename)){
                                      $new_foldersize = foldersize($dir."/".$filename);
                                      $count_size = $count_size+ $new_foldersize;
                                    }else if(is_file($dir."/".$filename)){
                                      $count_size = $count_size + filesize($dir."/".$filename);
                                      $count++;
                                    }
                               }
                             }
                            return $count_size;
                            }
                            
                            $dir_file_ste = "file_ste/1/";
                            if(folderSize($dir_file_ste)>0)
						    {
						    
						    // view all pic
						  
                             $files = glob("file_ste/1/*.*");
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
							<?php } }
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
									<!-- Row end -->
								</div>
							
						</div>
					</div>
					<!-- Row end -->
					
					
					
							<!-- Modal -->
									<div class="modal fade" id="basicModal" tabindex="-1" role="dialog" aria-labelledby="basicModalLabel" aria-hidden="true">
										<div class="modal-dialog" role="document">
											<form method="POST" enctype="multipart/form-data" name="myForm">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title" id="basicModalLabel">Fichier client</h5>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
												
												<div class="modal-body">
													<div class="row gutters">
														 <div class="col-xl-12 col-lg lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
											    <label>Pièce d'identité</label>
												<div class="input-group">
												    <div class="input-group-prepend">
														<span class="input-group-text" id="inputGroupFileAddon01">Upload</span>
													</div>
													<div class="custom-file">
														<input type="file" class="custom-file-input" id="multiFiles" name="files[]" multiple="multiple" accept="image/*" aria-describedby="inputGroupFileAddon01" required>
														<label class="custom-file-label" for="multiFiles">Choisir les fichier</label>
													</div>
												</div>
											</div>
										</div>
														 
										
													 
														
													 
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-lighten" data-dismiss="modal">Close</button>
													<button type="submit" class="btn btn-primary" name="insert">Enregistrer</button>
												</div>
												
											  </div>
											</form>
										
										</div>
									</div>
										<?php  include("function/insert/file_ste.php"); ?>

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

		<!-- Main Js Required -->
		<script src="js/main.js"></script>		
		
		<script>  
      
             var v = document.getElementById("z");
						
             v.className += " active-page";
			      
		</script>
		
		
		
		  
		  
			
			
			
			
			
		
		  
		

	</body>

</html>