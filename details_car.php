<?php
session_start();
if(empty($_SESSION["id_Gbutkm"])) {
    if (!headers_sent()) { header('Location: login.php', true, 302); }
    echo '<script>window.location.href = "login.php"; </script>';
    exit;
}

// check size folder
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

<?php include('function/select/select_car.php'); ?>

				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">véhicules</li>
						<li class="breadcrumb-item active">Informations véhicule</li>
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
												<img src="/api/vehicle_photo.php?id=<?php echo (int)($_GET['idcar'] ?? 0); ?>" class="card-img-top"/>
											</li>
											<li>
											<div class="list-group">
											
												<a href="list_car.php" class="list-group-item list-group-item-action"><i class="icon-list1 nav-icon"></i> Liste des véhicules</a>
												<a href="add_car.php" class="list-group-item list-group-item-action"><i class="icon-add_box nav-icon"></i> Ajouter Véhicule</a>
												<a href="edit_car.php?idcar=<?php echo $id_vehicule; ?>&idfolder=<?php echo $code_doc; ?>" class="list-group-item list-group-item-action"><i class="icon-edit1 nav-icon"></i> Modifier Véhicule</a>
												</div>
											</li>
						            
										</ul>
									
						            </div>
                                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 col-xs-12">
						
							<ul class="list-group">
								<li class="list-group-item active">
									<h6><i class="fa fa-car nav-icon"></i>
									
									Informations sur véhicules
									</h6>
									
								</li>
								
								<li class="list-group-item  justify-content-between align-items-center">
									Matricule : <strong style="font-weight: bold;"><?php echo $matricule;?></strong>
									<div style="float: right;">
									    <?php if($etat_car=="reparation")
									    {?>
									<span class="badge badge-danger badge-pill">Reparation</span>
									<?php } 
									else if($etat_car=="vendu")
									{
									?>
									<span class="badge badge-danger badge-pill">Vendu</span>
									<?php } 
									else if($etat_car=="Reforme")
									{
									?>
									<span class="badge badge-danger badge-pill">Reforme</span>
									<?php } 
									else
									{
									    ?>
									   <span class="badge badge-success badge-pill">Parc</span> 
									<?php }?>
									</div>
								</li>
								
						 
												
											 
								
								
								<li class="list-group-item">
									Marque : <strong style="font-weight: bold;"><?php echo $marque;?></strong>
								</li>
								<li class="list-group-item">
									Modele : <strong style="font-weight: bold;"><?php echo $modele;?></strong>
								</li>
								<li class="list-group-item">
									Carburant : <strong style="font-weight: bold;"><?php echo $Carburant_car;?></strong>
								</li>
								<li class="list-group-item">
									Numéro du châssis : <strong style="font-weight: bold;"><?php echo $num_chas;?></strong>
								</li>
								<li class="list-group-item">
									Date d'achat : <strong style="font-weight: bold;"><?php   echo strftime('%d %B %Y', strtotime($date_achat) );?></strong>
								</li>
								
								<li class="list-group-item">
									Date Prochine d'assurance : <strong style="font-weight: bold;"><?php echo strftime('%d %B %Y', strtotime($assurance) );?></strong>
									
									<?php
				                $folderAssurance="file_vehicule/pdf_Assurance/".$code_doc."/";
				                // voir for devis
				                if(folderSize($folderAssurance)<=0)
				                {
				                    
				                    
				                  echo'  | <span class="text-danger">Pas Ficher</span>';
				                   
				                }    
				                else
				                {
                               
                                $files_Assurance = glob("$folderAssurance/*.*");
                                
                                for ($i=0; $i<count($files_Assurance); $i++)
                                {
                                    $Assurance = $files_Assurance[$i];
                                    $supported_file = array('pdf');
                                    $ext = strtolower(pathinfo($Assurance, PATHINFO_EXTENSION));
                                    if (in_array($ext, $supported_file)) 
                                    { 
                                        $messageassurance='ok';
                                    
                                    }
                                }
                                if($messageassurance=='ok')
                                {
                                echo ' | ';
                                ?>
                                    
                                     <a href="<?php echo $Assurance; ?>"class="text-info" target="_blank">Assurance</a> 
                                <?php
                                }
                                }
                                ?>
									
								</li>
								<li class="list-group-item">
									Date Prochine visite technique : <strong style="font-weight: bold;"><?php  echo strftime('%d %B %Y', strtotime($visit_tech) );?></strong>
										<?php
				                $folderVisite_technique="file_vehicule/pdf_Visite_technique/".$code_doc."/";
				                // voir for devis
				                if(folderSize($folderVisite_technique)<=0)
				                {
				                  
				                  echo'  | <span class="text-danger">Pas Ficher</span>';
				                   
				                }    
				                else
				                {
                               
                                $files_Visite_technique = glob("$folderVisite_technique/*.*");
                                for ($i=0; $i<count($files_Visite_technique); $i++)
                                {
                                    $Visite_technique = $files_Visite_technique[$i];
                                    $supported_file = array('pdf');
                                    $ext = strtolower(pathinfo($Visite_technique, PATHINFO_EXTENSION));
                                     if (in_array($ext, $supported_file)) 
                                    { 
                                        $messageassurance='ok';
                                    
                                    }
                                }
                                if($messageassurance=='ok')
                                {
                                echo ' | ';
                                ?>
                                    
                                     <a href="<?php echo $Visite_technique; ?>"class="text-info" target="_blank">Visite technique</a> 
                                <?php
                                }
                                }
                                ?>
								
								</li>
								
								<li class="list-group-item">
									Date Prochine autorisation : <strong style="font-weight: bold;"><?php  echo strftime('%d %B %Y', strtotime($autorisation) );?></strong>
									
										<?php
				                $folder_Autorisation="file_vehicule/pdf_Autorisation/".$code_doc."/";
				                // voir for devis
				                if(folderSize($folder_Autorisation)<=0)
				                {
				                  
				                  echo'  | <span class="text-danger">Pas Ficher</span>';
				                   
				                }    
				                else
				                {
                               
                                $files_Autorisation = glob("$folder_Autorisation/*.*");
                                for ($i=0; $i<count($files_Autorisation); $i++)
                                {
                                    $Autorisation = $files_Autorisation[$i];
                                    $supported_file = array('pdf');
                                    $ext = strtolower(pathinfo($Autorisation, PATHINFO_EXTENSION));
                                     if (in_array($ext, $supported_file)) 
                                    { 
                                        $messageAutorisation='ok';
                                    
                                    }
                                }
                                if($messageAutorisation=='ok')
                                {
                                echo ' | ';
                                ?>
                                    
                                     <a href="<?php echo $Autorisation; ?>"class="text-info" target="_blank">Autorisation</a> 
                                <?php
                                }
                                }
                                ?>
								</li>
								
								<li class="list-group-item">
									Date Prochine carte grise : <strong style="font-weight: bold;"><?php  echo strftime('%d %B %Y', strtotime($cartegrise) );?></strong>
								
									
										<?php
				                $folder_Carte_grise="file_vehicule/pdf_Carte_grise/".$code_doc."/";
				                // voir for devis
				                if(folderSize($folder_Carte_grise)<=0)
				                {
				                  
				                  echo'  | <span class="text-danger">Pas Ficher</span>';
				                   
				                }    
				                else
				                {
                               
                                $files_Carte_grise = glob("$folder_Carte_grise/*.*");
                                for ($i=0; $i<count($files_Carte_grise); $i++)
                                {
                                    $Carte_grise = $files_Carte_grise[$i];
                                    $supported_file = array('pdf');
                                    $ext = strtolower(pathinfo($Carte_grise, PATHINFO_EXTENSION));
                                     if (in_array($ext, $supported_file)) 
                                    { 
                                        $messageCarte_grise='ok';
                                    
                                    }
                                }
                                if($messageCarte_grise=='ok')
                                {
                                echo ' | ';
                                ?>
                                    
                                     <a href="<?php echo $Carte_grise; ?>"class="text-info" target="_blank">Carte grise</a> 
                                <?php
                                }
                                }
                                ?>
								</li>
								
								<li class="list-group-item">
									Date Prochine vignette : <strong style="font-weight: bold;"><?php  echo strftime('%d %B %Y', strtotime($vignette) );?></strong>
										<?php
				                $folder_Vignette="file_vehicule/pdf_Vignette/".$code_doc."/";
				                // voir for devis
				                if(folderSize($folder_Vignette)<=0)
				                {
				                  
				                  echo'  | <span class="text-danger">Pas Ficher</span>';
				                   
				                }    
				                else
				                {
                               
                                $files_Vignette = glob("$folder_Vignette/*.*");
                                for ($i=0; $i<count($files_Vignette); $i++)
                                {
                                    $Vignette = $files_Vignette[$i];
                                    $supported_file = array('pdf');
                                    $ext = strtolower(pathinfo($Vignette, PATHINFO_EXTENSION));
                                     if (in_array($ext, $supported_file)) 
                                    { 
                                        $messageVignette='ok';
                                    
                                    }
                                }
                                if($messageVignette=='ok')
                                {
                                echo ' | ';
                                ?>
                                    
                                     <a href="<?php echo $Vignette; ?>"class="text-info" target="_blank">Vignette</a> 
                                <?php
                                }
                                }
                                ?>
								
								</li>
								
							 
								
								<li class="list-group-item">
									État (Origine) : <strong style="font-weight: bold;"><?php echo htmlspecialchars((string)($etat_achat ?? 'Neuve (Maison)'), ENT_QUOTES, 'UTF-8'); ?></strong>
								</li>
								<li class="list-group-item">
									Prix d'achat : <strong style="font-weight: bold;"><?php echo $prix_achat.' ' .$devis;?></strong>
								</li>
								<li class="list-group-item">
									Durée du crédit : <strong style="font-weight: bold;"><?php echo (int)$mois_rester; ?> mois</strong> · Traite mensuelle : <strong style="font-weight: bold;"><?php echo number_format((float)($montant_traite ?? 0), 2, ',', ' ') . ' ' . $devis; ?></strong>
								</li>
								<li class="list-group-item">
									Modele : <strong style="font-weight: bold;"><?php echo $modele;?></strong>
								</li>
								<li class="list-group-item">
									Compteur KM : <strong style="font-weight: bold;"><?php echo $km_compteur;?>&nbsp;KM</strong>
								</li>
								<li class="list-group-item">
									Nombre Porte : <strong style="font-weight: bold;"><?php echo $nbr_porte_vehicule;?></strong>
								</li>
								
								<li class="list-group-item">
									Couleur : <span class="badge" style="width: 10%;height: 20px; background-color: <?php echo $couleur; ?>;">
											  </span>
								</li>
								<li class="list-group-item">
									Catégorie : <strong style="font-weight: bold;"><?php echo $nom_catg;?></strong>
								</li>
								<li class="list-group-item">
									Agence : <strong style="font-weight: bold;"><?php echo $nom_agence;?></strong>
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
      
             var v = document.getElementById("b");
						
             v.className += " active-page";
			      
		</script>
		
		<!--  Js display Nationalité -->
		
		  
		  
			
			
			
			
			<!--  Js display Type -->
		
		  <script>
        var select = document.getElementById( "ddltype" );
        select.addEventListener( "change", function ( e )
        {
            var inputtype1 = document.getElementById( "inputToDisplaytype1" );
						var inputtype2 = document.getElementById( "inputToDisplaytype2" );
						var inputtype3 = document.getElementById( "inputToDisplaytype3" );
						
 
            if ( e.target.value == "Professionnel" )
						{
                inputtype1.style.display = "inline-block";
								inputtype2.style.display = "inline-block";
								inputtype3.style.display = "inline-block";
						}
           
						else
						{
               inputtype1.style.display = "none";
								inputtype2.style.display = "none";
								inputtype3.style.display = "none";
								
						}
        } );
    </script>
			
			
			
			<!--  Js disabled pays -->
		
		  
		

	</body>

</html>