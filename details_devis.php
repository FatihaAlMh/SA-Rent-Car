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
  if($devis_session=='no')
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
        <?php include('function/select/select_devis.php'); 
				include('function/conv_N_LT.php'); 
				
				?>

				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Paper</li>
						<li class="breadcrumb-item"><a href="list_devis.php">Devis</a></li>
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
								<a href="list_devis.php" class="list-group-item list-group-item-action"><i class="icon-list1 nav-icon"></i> Liste des devis</a>
								<a href="add_devis.php" class="list-group-item list-group-item-action"><i class="icon-add_box nav-icon"></i> Ajouter devis</a>
								<a href="edit_devis.php?id_devis=<?php echo $id; ?>" class="list-group-item list-group-item-action"><i class="icon-edit1 nav-icon"></i> Modifier devis</a>
								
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
													<div class="invoice-logo">Information sur le devis</div>
												</div>
												<div class="col-lg-6 col-md-6 col-sm-6">
													<div class="btn-group float-right">
														<?php
								if($num_contrat==NULL)
								{
									?>
									<a href="cloture_devis.php?id_devis=<?php echo $id;?>" class="btn btn-warning btn-sm">
															<i class="icon-done_all"></i> Génerate Contrat
														</a>
									<?php } else {?>
														<a href="details_contrats.php?num_contrat=<?php echo $num_contrat;?>" class="btn btn-primary btn-sm">
															<i class="icon-book"></i> Visualiser le contrat
														</a>
														<?php }?>
														
														<a href="pdf/examples/details_devis.php?id_devis=<?php echo $id; ?>&num_devis=<?php echo $num_devis; ?>" target="_blank" class="btn btn-secondary btn-sm ml-2">
															<i class="icon-printer"></i> Imprimer le devis
														</a>
													</div>
												</div>
											</div>
											<!-- Row end -->
										</div>
										<div id="printElement">
										<div class="invoice-address">
											<div class="row gutters">
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
													<div class="invoice-logo"><img src="image/logo/<?php echo $image; ?>" width="100%"></div>
												</div>
												<div class="col-lg-6 col-md-6 col-sm-6">
													<div class="btn-group float-right">
														<label>
															Devis N° : <strong style="color: red;"><?php echo $num_devis; ?></strong>
                                                            <br><label><?php echo date("d-m-Y", strtotime($dateinsert) ).' à '.$ville_agence.', '.$pays; ?></label>
															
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
														<?php
														echo $adresse_agence; ?><br>
														<?php echo $codepostal.' '.$ville_agence.', '.$pays;?><br>
													    Téléphone: <?php echo $tel_agence; ?><br>
														Fax: <?php echo $fax_agence; ?><br>
														Email: <?php echo $email_agence; ?><br>
														Site web: <?php echo $siteweb; ?>
													</address>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
													
													<small>Devis pour,</small><br><br>
													<?php
													if($type=="Particulier")
													{
													?>
													<h6><strong style="text-transform:uppercase"><?php echo $nom;?></strong> <strong style="text-transform:capitalize"><?php echo $prenom;?></strong></h6> 
													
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
													<h6><strong>Objet : </strong>Devis pour location de voiture</h5><br>
													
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
																	<th>Vehicule</th>
																	<th>Du</th>
																	<th>À</th>
																	<th>Durée</th>
																	<th>Prix/jour</th>
																	<th>Prix total HT</th>
																</tr>
															</thead>
															<tbody>
																<tr>
																	<td><?php echo $marque.' '.$modele.' ~~ ' .$matricule.' ('.$Carburant.')'; ?></td>
																	<td><?php echo date("d-m-Y", strtotime($date_livraison));?></td>
																	<td><?php echo date("d-m-Y", strtotime($date_reception));?></td>
																	<td><?php if($duree==1 || $duree==0){echo $duree." jour";}else{echo $duree." jours";}?></td>
																	<td><?php echo $prix_jour.' ' .$devis; ?></td>
																	<td><?php
																	$prixTTC=$prix_jour*$duree;
																	echo number_format((float)"$prixTTC",2,",",".").' '.$devis;
																	?></td>
																	
																</tr>
																
																<tr style="border-top: 2px dashed">
																    <td colspan="4"></td>
																	<td><strong>Total HT</strong></td>
																	<td><strong><?php echo  number_format((float)"$prixTTC",2,",",".").' '.$devis;?></strong></td>
																</tr>
																
																<tr>
																    <td colspan="4"></td>
																	<td><strong>TVA à <?php echo $tva.'%'; ?></strong></td>
																	<td><strong><?php $tva_montant=($prixTTC*$tva)/100;echo number_format((float)"$tva_montant",2,",",".").' '.$devis;?></strong></td>
																</tr>
																
																<tr>
																    <td colspan="4"></td>
																	<td><h5 class="text-danger"><strong>Total TTC</strong></h5></td>
																	<td><h5 class="text-danger">
																			<strong>
																		<?php $Total_TTC=$prixTTC+$tva_montant;
																			echo number_format((float)"$Total_TTC",2,",",".").' '.$devis;
																			?>
																			</strong>
																		</h5></td>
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
                                                            <p class="mb-0" style="padding-left:10px;"> Arrête le présent devis à la somme de <strong style="font-weight:bold; font-size:16px;"><?php echo $b = NumToStr::eurosFr($Total_TTC);  ?></strong><?php echo $devis; ?></p>
    										        
                                                    </div>
                                                    </div>
                                                    </div>
                                                    </div>
													
												</div>
										
											<!-- Row end -->
											
											<div class="row gutters">
												<div class="col-lg-12 col-md-12 col-sm-12">
													<div class="table-responsive">
														<table class="table">
															
															<tbody>
																<tr>
																	<td>- Ce devis est valable jusqu'au : <strong><?php echo date('d-m-Y', strtotime($duree_validite.' days', strtotime($dateinsert))); ?></strong></td>
																</tr>
																	<tr>
																	<td>- Le mode de réglement pour ce devis est : <strong><?php echo $mode_reglm; ?></strong></td>
																	</tr>
																	<tr>
																	<td>- Le condition de réglement pour ce devis est : <strong><?php echo $condiction_reglm; ?></strong></td>
																	</tr>
																	<tr>
																	<td>- La devise utilisée <strong>"<?php echo $devis; ?>"</strong> représente: <strong><?php echo $devis_represente; ?></strong></td>
																	</tr>
																
																
																
															</tbody>
														</table>
													</div>
												</div>
												
											</div>
											
											
											<?php
											require_once __DIR__ . '/function/qr_doc_helper.php';
											$__qrTid = function_exists('gp_tenant_id') ? gp_tenant_id() : (int)($_SESSION['tenant_id'] ?? 1);
											$__qrRef = (string)($id ?? $_GET['id_devis'] ?? $num_devis ?? '');
											$__qrVerifyUrl = gp_doc_verify_url('devis', $__qrRef, $__qrTid);
											$__qrImgUrl    = gp_doc_qr_img_url('devis', $__qrRef, $__qrTid);
											?>
											<div class="row gutters align-items-center mt-3 mb-3">
												<div class="col-lg-6 col-md-6 col-sm-12 mb-3">
													<div class="d-inline-flex align-items-center p-2" style="background:var(--gp-surface-2,#f8fafc); border:1px solid var(--gp-border,#e2e8f0); border-radius:14px; gap:14px;">
														<img src="<?php echo e($__qrImgUrl); ?>" alt="QR Vérification Devis" style="width:92px; height:92px; border-radius:8px; background:#fff; padding:4px; border:1px solid #e2e8f0;">
														<div style="font-size:0.78rem; line-height:1.45;">
															<div style="font-weight:800; color:var(--gp-text,#0b2a52);"><i class="fa fa-qrcode mr-1"></i>QR d'authenticité Devis</div>
															<div class="text-muted mb-2">Scannez pour vérifier ce devis en ligne.</div>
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