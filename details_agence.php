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
  if($agence_session=='no')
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

<?php include('function/select/select_agence.php'); ?>

				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Agences</li>
						<li class="breadcrumb-item active">Informations Agence</li>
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
								
									<a href="list_agence.php" class="list-group-item list-group-item-action"><i class="icon-list1 nav-icon"></i> Liste des agences</a>
									<a href="add_agence.php" class="list-group-item list-group-item-action"><i class="icon-add_box nav-icon"></i> Ajouter agence</a>
									<a href="edit_agence.php?idagence=<?php echo $id_agence; ?>" class="list-group-item list-group-item-action"><i class="icon-edit1 nav-icon"></i> Modifier agence</a>
									</div>
								 
						            
										</ul>
									
						</div>
						
						<div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 col-12">
						
							<ul class="list-group">
								<li class="list-group-item active">
									<h6><i class="fa fa-building-o nav-icon"></i>
									
									Informations sur l'agence
									</h6>
									
								</li>
								<li class="list-group-item  justify-content-between align-items-center">
									Ville : <strong style="font-weight: bold;"><?php echo $ville;?></strong>
									<div style="float: right;">
									<span class="badge badge-danger badge-pill"><?php
									
									 if($nbr>1)
									{
										echo $nbr.' Employeurs';
									}
									else
									{
										echo $nbr.' Employeur';
									}
									?>
									
									</span>
									
									</div>
								</li>
								
								<li class="list-group-item">
									Adresse : <strong style="font-weight: bold;"><?php echo $adresse;?></strong>
								</li>
								<li class="list-group-item">
									Téléphone : <strong style="font-weight: bold;"><?php echo $tel;?></strong>
								</li>
								<li class="list-group-item">
									Fax : <strong style="font-weight: bold;"><?php echo $fax;?></strong>
								</li>
								<li class="list-group-item">
									Email : <strong style="font-weight: bold;"><?php echo $email;?></strong>
								</li>
								
								
							</ul>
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
      
             var v = document.getElementById("f");
						
             v.className += " active-page";
			      
		</script>
		
		<!--  Js display Nationalité -->
		
		  <script>
        var select = document.getElementById( "ddl" );
        select.addEventListener( "change", function ( e )
        {
            var input = document.getElementById( "inputToDisplay" );
						var input2 = document.getElementById( "inputToDisplay2" );
						var input3 = document.getElementById( "inputToDisplay3" );
						var input4 = document.getElementById( "inputToDisplay4" );
						
   
    
             	
 
            if ( e.target.value == "Etrangère" )
						{
                input.style.display = "inline-block";
								input2.style.display = "inline-block";
								input3.style.display = "none";
								input4.style.display = "none";
								
								 
								 
								 
								
						}
            else if ( e.target.value == "Marocaine" )
						{
                input3.style.display = "inline-block";
								input4.style.display = "inline-block";
								input.style.display = "none";
								input2.style.display = "none";
								
						}
						else
						{
               input3.style.display = "none";
								input4.style.display = "none";
								input.style.display = "none";
								input2.style.display = "none";
								
						}
        } );
    </script>
		  
		  
			
			
			
			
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