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
		<!-- validation -->
 <script src="function/validation/password.js"></script>

<style>
	.message {
color: #FF0000;
text-align: center;
width: 100%;
}
.txtField {
padding: 5px;
border:#fedc4d 1px solid;
border-radius:4px;
}
.required {
color: #FF0000;
font-size:11px;
font-weight:italic;
padding-left:10px;
}
</style>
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
		<?php include("function/header.php"); ?>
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


if (count($_POST) > 0) {
    $result = mysqli_query($bdd, "SELECT * from agent WHERE id='" . $_SESSION["id_Gbutkm"] . "'");
    $row = mysqli_fetch_array($result);
    if (MD5($_POST["currentPassword"]) == $row["pass"])
				{
        mysqli_query($bdd, "UPDATE agent set pass='" . MD5($_POST["newPassword"]) . "' WHERE id='" . $_SESSION["id_Gbutkm"]. "'");
								
        $message = '<div class="notify-notifications clearfix" id="alertbox">
	<div id="notes" class="notify notify-notes">
	<div class="note note-success">
		<span class="image"><i class="icon-sentiment_satisfied"></i></span>
		<button type="button" class="remove" onclick="removealert();"><i class="icon-close"></i></button>
		<div class="content">
			<strong class="title">Succès</strong>
			Mot de passe changé.
		</div>
	</div>
	</div>
</div>';

echo "
<script>
function logout() {
        window.location.href = 'logout.php';  
    }
var t;



  clearTimeout(t);
  t = setTimeout(logout, 0);


</script>";


    }
				else
       {
								$message = '<div class="notify-notifications clearfix" id="alertbox">
      <div id="notes" class="notify notify-notes">
	<div class="note note-danger">
		<span class="image"><i class="icon-sentiment_satisfied"></i></span>
		<button type="button" class="remove" onclick="removealert();"><i class="icon-close"></i></button>
		<div class="content">
			<strong class="title">Danger</strong>
			Le mot de passe actuel n&rsquo;est pas correct
		</div>
	</div>
	</div>
</div>';

}
}
 
?>
				
			


				<!-- Content wrapper start -->
				<div class="content-wrapper">
  <?php if(isset($message)) { echo $message; } ?> 
					<!-- Row start -->
				<form name="frmChange" method="post" action=""onSubmit="return validatePassword()">
			
					 
					<div class="row gutters">
						<div class="col-xl-3 col-lg-3 col-md-3 col-sm-4 col-12">
							<div class="card">
								<div class="card-body">
									<div class="account-settings">
										<div class="user-profile">
											<div class="user-avatar">
												<img src="image/user_<?php echo $sexe ?>.png" />
											</div>
											<h5 class="user-name"><?php echo $nom.' ' .$prenom;?></h5>
											<span class="badge badge-danger">
													<?php
												
												$m_entr="Manager d'entreprise";
												$m_agence="Manager d'agence";
												
												if($role===$m_entr)
												{
													echo "Mngr. d'entreprise";
												}
												else if($role===$m_agence)
												{
													echo "Mngr. d'agence";
												}
												else
												{
													echo "Utilisateur normal";
												}
											?>
											</span>
										</div>
										<div class="setting-links">
											
											<a href="account.php">
												<i class="icon-user1"></i>
												Mon Compte
											</a>
											<a href="account-settings.php">
												<i class="icon-settings"></i>
												Paramètres Compte
											</a>
										
											<br>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-9 col-lg-9 col-md-9 col-sm-8 col-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Informations Compte</div>
								</div>
								<div class="card-body">
									<div class="row gutters">
										
										 
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label>Mot de passe actuel<small style="color: red;">*</small></label>
												<input type="password" class="form-control form-control-lg" placeholder="Mot de passe actuel" name="currentPassword">
												<span id="currentPassword" class="required"></span>
											</div>
										</div>
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label>Nouveau mot de passe<small style="color: red;">*</small></label>
												<input type="password" class="form-control form-control-lg" placeholder="Nouveau mot de passe"  name="newPassword" >
												<span id="newPassword" class="required"></span>
											</div>
										</div>
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
												<label>Retaper le nouveau mot de passe<small style="color: red;">*</small></label>
												<input type="password" class="form-control form-control-lg" placeholder="Retaper le nouveau mot de passe"  name="confirmPassword">
												<span id="confirmPassword" class="required"></span>
											</div>
										</div>
									
									</div>
									
									
										
										
										<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
											<div class="text-right">
												
												 
												<button class="btn btn-primary" name="submit">Enregistrer</button>
												
											</div>
											
											
										</div>
									</div>
								
						</div>
					</div>
					<!-- Row end -->
<!-- php update -->
					
					<?php  include("function/update/update_setting_account.php"); ?>
				</div>
					</form>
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
function removealert() {
  document.getElementById("alertbox").style.display = "none";
}
</script>
			
			

	</body>

</html>