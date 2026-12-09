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
                  if($facture_session=='no')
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
<?php include('function/select/select_facture.php'); 
				include('function/conv_N_LT.php');
				?>

			<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Paper</li>
						<li class="breadcrumb-item"><a href="list_factures.php">Factures</a></li>
						<li class="breadcrumb-item active">Aperçu</li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">


					<!-- Row start -->
					<div class="row gutters">
						<div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-xs-12">
										<ul class="list-group">
								<li class="list-group-item active">
									<h6><i class="fa fa-bars nav-icon"></i>
									
									Menu
									</h6>
									
								</li>
								
								 
								<div class="list-group">
								<a href="list_factures.php" class="list-group-item list-group-item-action"><i class="icon-list1 nav-icon"></i> Liste des Factures</a>
								<a href="edit_facture.php?num_facture=<?php echo $num_facture; ?>" class="list-group-item list-group-item-action"><i class="icon-edit1 nav-icon"></i> Modifier facture</a>
								
								</div>
								 
						            
										</ul>
									
						</div>
						
						
						<div class="col-xl-9 col-lg-9 col-md-9 col-sm-12 col-12">
							<div class="card">
								<div class="card-body p-0">
									<div class="invoice-container">

										<div class="invoice-header">
											<!-- Row start -->
											<div class="row gutters">
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
													<div class="invoice-logo">Information sur la facture</div>
												</div>
												<div class="col-lg-6 col-md-6 col-sm-6">
													<div class="btn-group float-right">
														
														<a href="pdf/examples/details_facture.php?num_facture=<?php echo $num_facture; ?>" target="_blank" class="btn btn-secondary btn-sm ml-2">
															<i class="icon-printer"></i> Imprimer la facture
														</a>
													</div>
												</div>
											</div>
											<!-- Row end -->
										</div>
										<div id="dvContents">
										<div class="invoice-address">
											<div class="row gutters">
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
													<div class="invoice-logo"><img src="image/logo/<?php echo $image; ?>"  width="100%"></div>
												</div>
												<div class="col-lg-6 col-md-6 col-sm-6">
													<div class="btn-group float-right">
														<label>
															Facture N° : <strong style="color: red;"><?php echo $num_facture; ?></strong>
                                                            <br><label><?php echo date("d-m-Y", strtotime($date_facture)).' à '.$ville_agence.', '.$pays; ?></label>
                                                        </label>
                                                        
														
													</div>
                                                    
												</div>
											</div><br>
											<!-- Row start -->
											
											
											<div class="row gutters">
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
													<small></small><br><br>
													<h6><?php echo $nom_ste; ?></h6>
													<address>
														<?php echo $adresse_agence; ?><br>
														<?php echo $ville_agence.', '.$pays; ?><br>
														Téléphone: <?php echo $tel_agence; ?><br>
														Fax: <?php echo $fax_agence; ?><br>
														Email: <?php echo $email_agence; ?><br>
														Site web: <?php echo $siteweb; ?>
													</address>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
													
													<small>Devis pour,</small><br><br>
													<?php
													if($type_client=="Particulier")
													{
													?>
													<h6><strong style="text-transform:uppercase"><?php echo $nom_client;?></strong> <strong style="text-transform:capitalize"><?php echo $prenom_client;?></strong></h6> 
													
													<?php } else {?>
													<h6 style="text-transform:capitalize"><?php echo $nom_ste_client; ?></h6>
													<address style="text-transform:capitalize"><?php echo $adresse_ste;?>
														<br>
														 
														 <?php echo 'ICE: ' .$ice_client; ?><br>
														 
													</address>
													
													<?php } ?>
													
													
													 
													
												</div>
												
												
											</div>
											<!-- Row end -->
										</div>

										<div class="invoice-body">

											<!-- Row start -->
											<div class="row gutters">
												<div class="col-lg-6 col-md-6 col-sm-6">
													<h6><strong>Objet : </strong>Facture pour location de voiture</h5><br>
													
												</div>
												
											</div>
											<!-- Row end -->

											<!-- Row start -->
											<div class="row gutters">
												<div class="col-lg-12 col-md-12 col-sm-12">
													<div class="table-responsive">
														<table class="table" style="border: 1px solid;">
															<thead>
																<tr>
																	<th>Détails</th>
																	<th>Nombre de jour</th>
																	<th>Prix/jour</th>
																	<th>Prix total HT</th>
																</tr>
															</thead>
															<tbody>
																<tr>
																	
																	<td><?php echo $marque.' '.$modele.' ~~ ('.$Carburant.')'; ?> [<?php echo date("d-m-Y", strtotime($date_livraison)).' au '.date("d-m-Y", strtotime($date_reception));?>]</td>
																	<td><?php if($duree==1 || $duree==0){echo $duree." jour";}else{echo $duree." jours";}?></td>
																	<td><?php echo $prix_jour.' ' .$devis; ?></td>
																	<td><?php $prixJT=$prix_jour*$duree; echo number_format((float)"$prixJT",2,",",".").' '.$devis; ?></td>
																	
																</tr>
																
																<tr>
																	<td colspan="3">Frais du retard</td>
																	<td><?php echo $frais_retard.' ' .$devis; ?></td>
																</tr>
																
																<tr>
																	<td colspan="3">Frais d'assurance</td>
																	<td><?php echo $frais_assurance.' ' .$devis; ?></td>
																</tr>
																
																<tr>
																	<td colspan="3">Frais supplémentaires</td>
																	<td><?php echo $frais_supl.' ' .$devis; ?></td>
																</tr>
																
																<tr style="border-top: 2px dashed black">
																	<td colspan="3"><strong style="float: right">Total HT</strong></td>
																	<td><strong><?php $prixHT=$prixJT+$frais_retard+$frais_assurance+$frais_supl; echo number_format((float)"$prixHT",2,",",".").' '.$devis; ?></strong></td>
																</tr>
																
																<tr>
																	<td colspan="3"><label style="float: right">TVA à <?php echo $tva.'%'; ?></label></td>
																	<td><strong><?php $tva_montant=($prixHT*$tva)/100;echo number_format((float)"$tva_montant",2,",",".").' '.$devis;?></strong></td>
																</tr>
																
																<tr>
																	<td colspan="3"><h5 class="text-danger"><strong style="float: right">Total TTC</strong></h5></td>
																	<td><h5 class="text-danger"><strong><?php $PrixTTC=$prixHT+$tva_montant;echo number_format((float)"$PrixTTC",2,",",".").' '.$devis;?></strong></h5></td>
																</tr>
																
															</tbody>
														</table>
													</div>
												</div>
											</div>
											<!-- Row end -->
										

											<!-- Row start -->
												<div class="row gutters">
													
													<div class="col-lg-12 col-md-12 col-sm-12">
													<div style="display: table; min-height: 50px; width:100%; overflow: hidden;border: 2px dashed">
                                                    <div style="display: table-cell; vertical-align: middle;">
                                                    <div>
                                                            <p class="mb-0" style="padding-left:10px;">Arrête la présente facture à la somme de <strong style="font-weight:bold; font-size:16px;"><?php echo $b = NumToStr::eurosFr($PrixTTC);  ?></strong><?php echo $devis; ?></p>
    										        
                                                    </div>
                                                    </div>
                                                    </div>
                                                    </div>
													
												</div>
											
											<!-- Row end -->
											<br>
											<div class="row gutters">
												<div class="col-lg-6 col-md-6 col-sm-6">
													- La devise utilisée <strong>"<?php echo $devis; ?>"</strong> représente  <strong><?php echo $devis_represente; ?></strong>
													</div>
												
											</div>
											
											
											<?php
											require_once __DIR__ . '/function/qr_doc_helper.php';
											$__qrTid = function_exists('gp_tenant_id') ? gp_tenant_id() : (int)($_SESSION['tenant_id'] ?? 1);
											$__qrRef = (string)($num_facture ?? $_GET['num_facture'] ?? '');
											$__qrVerifyUrl = gp_doc_verify_url('facture', $__qrRef, $__qrTid);
											$__qrImgUrl    = gp_doc_qr_img_url('facture', $__qrRef, $__qrTid);
											?>
											<div class="row gutters align-items-center mt-3 mb-3">
												<div class="col-lg-6 col-md-6 col-sm-12 mb-3">
													<div class="d-inline-flex align-items-center p-2" style="background:var(--gp-surface-2,#f8fafc); border:1px solid var(--gp-border,#e2e8f0); border-radius:14px; gap:14px;">
														<img src="<?php echo e($__qrImgUrl); ?>" alt="QR Vérification Facture" style="width:92px; height:92px; border-radius:8px; background:#fff; padding:4px; border:1px solid #e2e8f0;">
														<div style="font-size:0.78rem; line-height:1.45;">
															<div style="font-weight:800; color:var(--gp-text,#0b2a52);"><i class="fa fa-qrcode mr-1"></i>QR d'authenticité Facture</div>
															<div class="text-muted mb-2">Scannez pour vérifier cette facture en ligne.</div>
															<a href="<?php echo e($__qrVerifyUrl); ?>" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2 mr-1" style="font-size:0.72rem;">Vérifier</a>
															<button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size:0.72rem;" onclick="navigator.clipboard && navigator.clipboard.writeText('<?php echo e($__qrVerifyUrl); ?>'); this.innerText='Copié !';">Copier lien</button>
														</div>
													</div>
												</div>
												<div class="col-lg-6 col-md-6 col-sm-12">
													<div class="btn-group float-right">
														Signature: <strong>&nbsp;<?php echo $nom_ste; ?></strong>
														<br><br><br><br><br><br>
													</div>
												</div>
											</div>

										</div>

										<div class="invoice-footer">
									 
											<strong><?php echo $nom_ste; ?> </strong> - BANK: <?php echo $nom_bank; ?> RIB: <?php echo $RIB; ?> - R.C.: <?php echo $rc; ?> - Patente: <?php echo $patente; ?> - IF: <?php echo $idf; ?> - CNSS: <?php echo $cnss; ?>  -ICE: <?php echo $ice; ?>

									 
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
		<!--  Js print -->
		<script src="js/print.js"></script>
		
		<!-- Main Js Required -->
		<script src="js/main.js"></script>
		<script>  
      
             var v = document.getElementById("i");
             v.className += " active-page";
		</script>

	</body>

</html>