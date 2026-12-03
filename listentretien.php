<?php session_start();
if(empty($_SESSION['auth_username'])) { header("Location: ../index.php");}
require_once ('../connection/connection.php');
include("language.php");
if(isset($_GET['l']) && !empty($_GET['l'])){
	$l=strip_tags($_GET['l']);	
	$del = "DELETE FROM chequeclient WHERE id_chequeclient='$l'";

	if ($conn->query($del) === TRUE) {
				
		header("location: listchequeclient.php?d=del");		
	} else {
		header("location: listchequeclient.php?d=n");		
	}
}
			

if(isset($_POST['loan_status']) && !empty($_POST['loan_status']) ){

	$sql = "UPDATE chequeclient SET status='$loan_statuss' where id_chequeclient='$payment_idss'";
	

	
	$conn->query($sql);	
	if($loan_statuss== 2 ){
   			$sql5 = "INSERT INTO `chequeimp`(`idcheque`, `date`, `type`) VALUES ('$payment_idss',CURDATE(),'Client')";
	
  						
   							}
   							$conn->query($sql5);
   							
   							if($loan_statuss== 1 ){
   			$sql6 = "UPDATE `chequeclient` SET `datepay`=curdate() WHERE id_chequeclient='$payment_idss'";
	
  						
   							}
   							$conn->query($sql6);
$conn->query($sql);	
	
		header("location: listchequeclient.php?s=j");		
	} 
	
?>
<!DOCTYPE html>
<html lang="en">
<head>
		<!-- Meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<meta name="description" content="">
		<meta name="author" content="">

		<!-- Title -->
		<title><?php echo $lang['Loan'];?></title>

		<!-- adaptinventory CSS -->
		<!-- adaptinventory CSS -->
		<link rel="stylesheet" href="../adaptinventory/bootstrap4/css/bootstrap.min.css">
		<link rel="stylesheet" href="../adaptinventory/themify-icons/themify-icons.css">
		<link rel="stylesheet" href="../adaptinventory/font-awesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="../adaptinventory/animate.css/animate.min.css">
		<link rel="stylesheet" href="../adaptinventory/jscrollpane/jquery.jscrollpane.css">
		<link rel="stylesheet" href="../adaptinventory/waves/waves.min.css">
		<link rel="stylesheet" href="../adaptinventory/switchery/dist/switchery.min.css">
		<link rel="stylesheet" href="../adaptinventory/nprogress/nprogress.css">
        <link rel="stylesheet" href="../adaptinventory/toastr/toastr.min.css">
        <link rel="stylesheet" href="../adaptinventory/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.css">
        <link rel="stylesheet" href="../adaptinventory/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
		<link rel="stylesheet" href="../adaptinventory/bootstrap-daterangepicker/daterangepicker.css">
        <link rel="stylesheet" href="css/jquery-ui.css">

		<!-- Neptune CSS -->
		<link rel="stylesheet" href="css/core.css">

		<!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
		<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
		<!--[if lt IE 9]>
		<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
		<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->
	</head>
	<body class="fixed-sidebar fixed-header skin-3 content-appear">
		<div class="wrapper">

			<!-- Preloader -->
			<div class="preloader"></div>

			<!-- Sidebar -->
			<div class="site-overlay"></div>
			
			<?php include("sidebar.php");?>
			<!-- Sidebar second -->
			<?php include("rightsidebar.php");?>

			<!-- Template options -->
			<?php include("template-options-menu.php");?>

			<!-- Header -->
			<?php include("headermenu.php");?>

			<div class="site-content">
				<!-- Content -->
				<div class="content-area py-1">
					<div class="container-fluid">
						<h4>List chéque Client</h4>
						<ol class="breadcrumb no-bg mb-1">
							<li class="breadcrumb-item"><a href="index.php"><?php echo $lang['Dashboard'];?></a></li>							
							<li class="breadcrumb-item active">List chéque Client</li>
						</ol>
						<div class="box box-block bg-white">
							
							<table class="table table-striped table-bordered dataTable" id="table-2">
								<thead>
									<tr>
                                    
										<th>Ref</th>
										<th>Client</th>										
										<th>Tel</th>                                        
										<th>Banque</th>										
										<th>Vehicule</th>
										<th>Date Entretien</th>
										<th>Type Entretien</th>
										<th>Montant</th>
										<th>Commentaire</th>
										<th>Date D'operation</th>
										<th>Action</th>
                                        
									</tr>
								</thead>
								<tbody>
                                <?php 
								$sql = "SELECT * FROM `entretiens` ORDER by id DESC;
";
								$result = $conn->query($sql);								
								if ($result->num_rows > 0) 
								{
									// output data of each row
									$i=1;
									while($row = $result->fetch_assoc()) 
									{ ?>		
									<tr>
                                    	
										<td><?php echo $row['id'];?></td>
										<td><?php echo $row['vehicule'];?></td>
										<td><?php echo $row['date_entretien'];?></td>
										<td><?php echo $row['type_entretien'];?></td>
										<td><?php echo $row['montant'];?></td>
										<td><?php echo $row['commentaires'];?></td>
										<td><?php echo $row['created_at'];?></td>
																				
										
										
                                        
                                        </form>                                        
                                        
                                         <?php } ?>
									</tr>
                                  <?php $i++; }
								?>																	
								</tbody>loan_status
								
							</table>                          
                            <div class="modal fade large-modal" id="loanInfo" tabindex="-1" role="dialog" aria-labelledby="Loan Information" aria-hidden="true">
								<div class="modal-dialog modal-lg" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
											<h4 class="modal-title" id="exampleModalLabel"><?php echo $lang['LoanInformation'];?></h4>
										</div>
										<div class="modal-body"></div>
										<div class="modal-footer">
											<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>											
										</div>
									</div>
								</div>
							</div>
						</div>			
						
					</div>
				</div>
				<!-- Footer -->
				<?php include("footermenu.php");?>
			</div>

		</div>
	<!-- adaptinventory JS -->
		<script type="text/javascript" src="../adaptinventory/jquery/jquery-1.12.3.min.js"></script>
        <script src="js/jquery-ui.js"></script>
		<script type="text/javascript" src="../adaptinventory/tether/js/tether.min.js"></script>
		<script type="text/javascript" src="../adaptinventory/bootstrap4/js/bootstrap.min.js"></script>
		<script type="text/javascript" src="../adaptinventory/detectmobilebrowser/detectmobilebrowser.js"></script>
		<script type="text/javascript" src="../adaptinventory/jscrollpane/jquery.mousewheel.js"></script>
		<script type="text/javascript" src="../adaptinventory/jscrollpane/mwheelIntent.js"></script>
		<script type="text/javascript" src="../adaptinventory/jscrollpane/jquery.jscrollpane.min.js"></script>
		<script type="text/javascript" src="../adaptinventory/jquery-fullscreen-plugin/jquery.fullscreen-min.js"></script>
		<script type="text/javascript" src="../adaptinventory/waves/waves.min.js"></script>
		<script type="text/javascript" src="../adaptinventory/switchery/dist/switchery.min.js"></script>
		<script type="text/javascript" src="../adaptinventory/toastr/toastr.min.js"></script>
		<script type="text/javascript" src="../adaptinventory/nprogress/nprogress.js"></script>
        <script type="text/javascript" src="../adaptinventory/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js"></script>
		<script type="text/javascript" src="../adaptinventory/clockpicker/dist/jquery-clockpicker.min.js"></script>
		<script type="text/javascript" src="../adaptinventory/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
		<!-- Neptune JS -->
		<script type="text/javascript" src="js/app.js"></script>
		<script type="text/javascript" src="js/demo.js"></script>
		<script type="text/javascript" src="js/jquery.validate.min.js"></script>
        <script type="text/javascript" src="js/ui-notifications.js"></script>        
       
	</body>

</html>