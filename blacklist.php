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

				
			


				<!-- Content wrapper start -->
				<div class="content-wrapper">

				<form class="mb-3" action="insert.php" method="post" enctype="multipart/form-data">
<div class="form-group">
<label for="first_name">Nom Agence</label>
<input type="text" class="form-control" id="NomAgence" name="nomagence">
</div>
<div class="form-group">
<label for="first_name">Tel Agence</label>
<input type="text" class="form-control" id="telagence" name="telagence">
</div>
<select  name ="villeagence" required  id ="villeagence" class="form-control">
																   <option value="" selected> Veuillez sélectionner votre Ville </option>
                                                                            <option value="Agadir" rel="AGA">
                                            Agadir                                        </option>
                                                                                <option value="Ait Melloul " rel="AITM">
                                            Ait Melloul                                         </option>
                                                                                <option value="Al Haouz" rel="AL ">
                                            Al Haouz                                        </option>
                                                                                <option value="Al Hoceima" rel="AL ">
                                            Al Hoceima                                        </option>
                                                                                <option value="Azilal" rel="AZI">
                                            Azilal                                        </option>
                                                                                <option value="Azrou" rel="ma1">
                                            Azrou                                        </option>
                                                                                <option value="Benguerir" rel="BER">
                                            Benguerir                                        </option>
                                                                                <option value="Beni Mellal" rel="BEN">
                                            Beni Mellal                                        </option>
                                                                                <option value="Benslimane" rel="BEN">
                                            Benslimane                                        </option>
                                                                                <option value="Berkane" rel="BER">
                                            Berkane                                        </option>
                                                                                <option value="Berrechid" rel="BRHD">
                                            Berrechid                                        </option>
                                                                                <option value="Boulemane" rel="BOU">
                                            Boulemane                                        </option>
                                                                                <option value="Bouznika" rel="BUZ">
                                            Bouznika                                        </option>
                                                                                <option value="Casablanca" rel="CAS">
                                            Casablanca                                        </option>
                                                                                <option value="Chefchaouen" rel="CHE">
                                            Chefchaouen                                        </option>
                                                                                <option value="Chtouka Ait Baha" rel="CHT">
                                            Chtouka Ait Baha                                        </option>
                                                                                <option value="El Hajeb" rel="EL ">
                                            El Hajeb                                        </option>
                                                                                <option value="El Jadida" rel="EL ">
                                            El Jadida                                        </option>
                                                                                <option value="El Kelaa Des Sraghna" rel="EL ">
                                            El Kelaa Des Sraghna                                        </option>
                                                                                <option value="El-aaiun" rel="EAN">
                                            El-aaiun                                        </option>
                                                                                <option value="Errachidia" rel="ERR">
                                            Errachidia                                        </option>
                                                                                <option value="Essaouira" rel="ESS">
                                            Essaouira                                        </option>
                                                                                <option value="Fès" rel="FÈS">
                                            Fès                                        </option>
                                                                                <option value="Figuig" rel="FIG">
                                            Figuig                                        </option>
                                                                                <option value="Ifrane" rel="IFR">
                                            Ifrane                                        </option>
                                                                                <option value="Inezgane" rel="INE">
                                            Inezgane                                        </option>
                                                                                <option value="Jerada" rel="JER">
                                            Jerada                                        </option>
                                                                                <option value="Kenitra" rel="KEN">
                                            Kenitra                                        </option>
                                                                                <option value="Khemisset" rel="KHE">
                                            Khemisset                                        </option>
                                                                                <option value="Khenifra" rel="KHE">
                                            Khenifra                                        </option>
                                                                                <option value="Khouribga" rel="KHO">
                                            Khouribga                                        </option>
                                                                                <option value="Ksar El Kebir" rel="CMN">
                                            Ksar El Kebir                                        </option>
                                                                                <option value="Larache" rel="LAR">
                                            Larache                                        </option>
                                                                                <option value="Marrakech" rel="MAR">
                                            Marrakech                                        </option>
                                                                                <option value="Mechra Bel Ksiri" rel="MEC">
                                            Mechra Bel Ksiri                                        </option>
                                                                                <option value="Mediouna" rel="MED">
                                            Mediouna                                        </option>
                                                                                <option value="Meknès" rel="MEK">
                                            Meknès                                        </option>
                                                                                <option value="Mohammedia" rel="MOH">
                                            Mohammedia                                        </option>
                                                                                <option value="Moulay Yacoub" rel="MOU">
                                            Moulay Yacoub                                        </option>
                                                                                <option value="Nador" rel="NAD">
                                            Nador                                        </option>
                                                                                <option value="Nouaceur Ben Abid" rel="NOU">
                                            Nouaceur Ben Abid                                        </option>
                                                                                <option value="Ouarzazate" rel="OUA">
                                            Ouarzazate                                        </option>
                                                                                <option value="Ouezzane" rel="OUE">
                                            Ouezzane                                        </option>
                                                                                <option value="Oujda" rel="OUJ">
                                            Oujda                                        </option>
                                                                                <option value="Rabat" rel="RAB">
                                            Rabat                                        </option>
                                                                                <option value="Safi" rel="SAF">
                                            Safi                                        </option>
                                                                                <option value="Salé" rel="SAL">
                                            Salé                                        </option>
                                                                                <option value="Sefrou" rel="SEF">
                                            Sefrou                                        </option>
                                                                                <option value="Settat Province" rel="SET">
                                            Settat Province                                        </option>
                                                                                <option value="Sidi Kacem" rel="SID">
                                            Sidi Kacem                                        </option>
                                                                                <option value="Sidi-slimane" rel="Rabat">
                                            Sidi-slimane                                        </option>
                                                                                <option value="Skhirate-temara" rel="SKH">
                                            Skhirate-temara                                        </option>
                                                                                <option value="Tan-tan" rel="TAN">
                                            Tan-tan                                        </option>
                                                                                <option value="Tangier" rel="TAN">
                                            Tangier                                        </option>
                                                                                <option value="Taounate" rel="TAO">
                                            Taounate                                        </option>
                                                                                <option value="Taourirt" rel="TAO">
                                            Taourirt                                        </option>
                                                                                <option value="Taroudannt" rel="TAR">
                                            Taroudannt                                        </option>
                                                                                <option value="Tata" rel="TAT">
                                            Tata                                        </option>
                                                                                <option value="Taza" rel="TAZ">
                                            Taza                                        </option>
                                                                                <option value="Tetouan" rel="TET">
                                            Tetouan                                        </option>
                                                                                <option value="Tiznit" rel="TIZ">
                                            Tiznit                                        </option>
                                                                                <option value="Zagora" rel="ZAG">
                                            Zagora                                        </option>
                                                                        </select>
                                                                        
                                                                        
                                                                        
                                                                        
<!--client   
-->
<div class="border border-primary" style=" 
    margin-top: 10PX;
    PADDING-TOP: 10PX;
    MARGIN-BOTTOM: inherit;
    padding-bottom: 14PX;
" ><h5>INFO CLIENT</h5>
    <div class="row">
    <div class="form-group col-sm-6">
<label for="first_name">Cin Client</label>
<input type="text" class="form-control" id="cinclient" name="cinclient">
</div>
<div class="container">
<div class="form-group col-sm-6">
<label for="first_name">Nom Client</label>
<input type="text" class="form-control" id="nomclient" name="nomclient">
</div>
</div>

<div class="form-group">
<label for="first_name">Ville Client</label>
<input type="text" class="form-control" id="villeclient" name="villeclient">
</div>

  <div class="file-field">
    <div class="btn btn-primary btn-sm float-left">
      <span>Cin Client</span>
      <input type="file" name="file">
    </div>
    
  </div></div>

<!--client   
-->

<input type="submit" class="btn btn-primary" name="submit" value="Submit">
</form>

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

	</body>

</html>