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
		<!-- CSS only -->
<!-- CSS only -->
<link rel="stylesheet" href="css/bootstrap.min.css">
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css">
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css">
		
		<!-- Icomoon Font Icons css -->
		<link rel="stylesheet" href="fonts/style.css">
		<!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">

		<!-- Main css -->
		<link rel="stylesheet" href="css/main.css">
		<!-- Notify -->
		<link rel="stylesheet" href="vendor/notify/notify-flat.css" />


		<!-- *************
			************ Vendor Css Files *************
		************ -->
<style>
	.sytlecontrat{margin: 5px 5px 0 0px !important;text-align: center;border: 1px solid rgb(185, 184, 184);padding: 5px 0;}



/* Safari 11+ */
@media not all and (min-resolution:.001dpcm)
{ @supports (-webkit-appearance:none) and (stroke-color:transparent) {
    #imgsafari { 
        height:100%; 
    }
}}

/* Safari 10.1 */
@media not all and (min-resolution:.001dpcm){ 
@supports (-webkit-appearance:none) and (not (stroke-color:transparent)) {
    #imgsafari { 
        height:100%; 
    }
}}

/* Safari 6.1-10.0 (not 10.1) */
@media screen and (min-color-index:0) and(-webkit-min-device-pixel-ratio:0){ 
@media {
    #imgsafari { 
        height:100%; 
    }
}}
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

<!-- php last id facture -->
<?php include("function/Last_id/last_id_facture.php");?>
<?php include('function/select/select_contrat.php'); ?>
<?php
require_once __DIR__ . '/function/contract_signature.php';
$__sigTid = (int)($_SESSION['tenant_id'] ?? 1);
$__contractSig = !empty($num_contrat) ? gp_get_contract_signature($conn, $__sigTid, (string)$num_contrat) : null;
$__sigEvents   = ($__contractSig && !empty($__contractSig['id'])) ? gp_sig_get_events($conn, (int)$__contractSig['id'], $__sigTid) : [];
$__sigScheme = (function_exists('gp_is_https') && gp_is_https()) ? 'https' : 'http';
$__sigHost   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$__sigUrl    = ($__contractSig && !empty($__contractSig['sign_token']))
    ? ($__sigScheme . '://' . $__sigHost . '/sign_contrat.php?token=' . urlencode((string)$__contractSig['sign_token']))
    : '';
$__sigImgRel = ($__contractSig && $__contractSig['status'] === 'signed' && !empty($__contractSig['signature_file']) && is_file(__DIR__ . '/image/signatures/' . basename($__contractSig['signature_file'])))
    ? ('image/signatures/' . basename($__contractSig['signature_file']))
    : '';
$__waTelClean = preg_replace('/[^0-9]/', '', (string)($tel_client ?? ''));
$__waLink = $__sigUrl !== ''
    ? (($__waTelClean !== '' ? "https://wa.me/{$__waTelClean}?text=" : "https://wa.me/?text=") . rawurlencode("Bonjour " . trim(($prenom_client ?? '') . ' ' . ($nom_client ?? '')) . ", merci de signer votre contrat N° {$num_contrat} via ce lien sécurisé : {$__sigUrl}"))
    : '';
?>
				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Paper</li>
						<li class="breadcrumb-item"><a href="list_contrats.php">Contrats</a></li>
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
								<a href="list_contrats.php" class="list-group-item list-group-item-action"><i class="icon-list1 nav-icon"></i> Liste des contrats</a>
								<a href="add_contrat.php" class="list-group-item list-group-item-action"><i class="icon-add_box nav-icon"></i> Ajouter contrat</a>
								
								<?php if($num_devis==NULL){?>
								 
								<a href="edit_contrat.php?num_contrat=<?php echo $num_contrat;?>" class="list-group-item list-group-item-action"><i class="icon-edit1 nav-icon"></i> Modifier contrat</a>
								
								<?php }else {?>
								
								<a href="edit_contrat_devis.php?num_contrat=<?php echo $num_contrat;?>" class="list-group-item list-group-item-action"><i class="icon-edit1 nav-icon"></i> Modifier contrat</a>
								
								<?php }?>
								<a href="conditions_generales.php" class="list-group-item list-group-item-action"><i class="fa-solid fa-file-contract nav-icon"></i> Conditions générales</a>
								
								
								</div>
								 
						            
										</ul>

										<!-- Remote Client E-Signature Card -->
										<div class="card mt-3" style="border:1.5px solid var(--gp-primary);">
											<div class="card-header d-flex justify-content-between align-items-center py-2">
												<div class="card-title mb-0" style="font-size:0.86rem;"><i class="fa-solid fa-signature mr-1" style="color:var(--gp-primary);"></i>Signature Client</div>
												<?php if ($__contractSig && $__contractSig['status'] === 'signed'): ?>
													<span class="gp-pill gp-pill-success" style="font-size:0.68rem;">Signé</span>
												<?php elseif ($__contractSig): ?>
													<span class="gp-pill gp-pill-warning" style="font-size:0.68rem;">En attente</span>
												<?php else: ?>
													<span class="gp-pill gp-pill-info" style="font-size:0.68rem;">Non envoyé</span>
												<?php endif; ?>
											</div>
											<div class="card-body p-3" style="font-size:0.8rem;">
												<div id="sigBoxFeedback" class="alert d-none py-2 px-2 mb-2" style="font-size:0.75rem;"></div>
												<?php if ($__contractSig && $__contractSig['status'] === 'signed'): ?>
													<div class="mb-2 text-success" style="font-weight:700;"><i class="fa-solid fa-circle-check mr-1"></i>Signé par <?php echo e($__contractSig['signer_name'] ?: 'Client'); ?></div>
													<div class="text-muted mb-2" style="font-size:0.73rem;">Le <?php echo e(date('d/m/Y H:i', strtotime((string)$__contractSig['signed_at']))); ?></div>
												<?php elseif ($__contractSig): ?>
													<div class="text-muted mb-2" style="font-size:0.74rem;">Envoyé <strong><?php echo (int)$__contractSig['sent_count']; ?> fois</strong> · Valide jusqu'au <?php echo e(substr((string)$__contractSig['expires_at'], 0, 10)); ?></div>
												<?php else: ?>
													<p class="text-muted mb-2" style="font-size:0.76rem;">Générez un lien sécurisé pour que le client signe ce contrat à distance depuis son téléphone.</p>
												<?php endif; ?>

												<div id="sigLinkBox" class="<?php echo $__sigUrl !== '' ? '' : 'd-none'; ?> mb-2">
													<input type="text" id="sigLinkInput" class="form-control form-control-sm mb-2" value="<?php echo e($__sigUrl); ?>" readonly style="font-size:0.72rem;">
													<div class="d-flex" style="gap:6px;">
														<button type="button" id="btnCopySigLink" class="btn btn-outline-primary btn-sm flex-fill" style="font-size:0.74rem;"><i class="fa-regular fa-copy mr-1"></i>Copier</button>
														<a href="<?php echo e($__waLink ?: '#'); ?>" id="btnWaSigLink" target="_blank" class="btn btn-success btn-sm flex-fill" style="font-size:0.74rem;"><i class="fa-brands fa-whatsapp mr-1"></i>WhatsApp</a>
													</div>
												</div>

												<?php if ($__contractSig): ?>
													<?php
													$__proofIp     = $__contractSig['signer_ip'] ?: ($__contractSig['opened_ip'] ?? '');
													$__proofDev    = $__contractSig['signer_device'] ?: ($__contractSig['opened_device'] ?? '');
													$__proofLoc    = $__contractSig['signer_location'] ?: ($__contractSig['opened_location'] ?? '');
													$__proofOpened = $__contractSig['opened_at'] ?? '';
													$__proofLat    = $__contractSig['signer_lat'] ?? null;
													$__proofLng    = $__contractSig['signer_lng'] ?? null;
													?>
													<div class="p-2 mb-2" style="background:var(--gp-surface-2,#f8fafc); border:1px solid var(--gp-border,#e2e8f0); border-radius:10px; font-size:0.72rem; line-height:1.5;">
														<div style="font-weight:800; color:var(--gp-primary,#0b2a52); margin-bottom:3px;"><i class="fa-solid fa-shield-halved mr-1"></i>Preuve &amp; Traçabilité</div>
														<div><strong>Ouvert :</strong> <?php echo $__proofOpened ? e(date('d/m/Y H:i:s', strtotime($__proofOpened))) . ' (' . (int)($__contractSig['open_count'] ?? 1) . 'x)' : '<span class="text-muted">Pas encore ouvert</span>'; ?></div>
														<?php if (!empty($__contractSig['otp_verified_at'])): ?>
														<div><strong>OTP vérifié :</strong> <?php echo e(date('d/m/Y H:i:s', strtotime($__contractSig['otp_verified_at']))); ?></div>
														<?php endif; ?>
														<?php if (!empty($__contractSig['signed_at'])): ?>
														<div><strong>Signé :</strong> <?php echo e(date('d/m/Y H:i:s', strtotime($__contractSig['signed_at']))); ?></div>
														<?php endif; ?>
														<?php if ($__proofIp !== ''): ?>
														<div><strong>IP :</strong> <code><?php echo e($__proofIp); ?></code></div>
														<?php endif; ?>
														<?php if ($__proofDev !== ''): ?>
														<div><strong>Appareil :</strong> <?php echo e($__proofDev); ?></div>
														<?php endif; ?>
														<?php if ($__proofLoc !== ''): ?>
														<div><strong>Lieu :</strong> <?php echo e($__proofLoc); ?></div>
														<?php endif; ?>
														<button type="button" class="btn btn-outline-info btn-sm w-100 mt-2 py-1" data-toggle="modal" data-target="#sigProofModal" style="font-size:0.72rem;">
															<i class="fa-solid fa-file-shield mr-1"></i>Voir Dossier de Preuve complet
														</button>
													</div>
												<?php endif; ?>

												<button type="button" id="btnGenOrResendSig" class="btn btn-primary btn-sm w-100 mt-1" data-resign="<?php echo ($__contractSig && $__contractSig['status'] === 'signed') ? '1' : '0'; ?>">
													<i class="fa-solid fa-paper-plane mr-1"></i>
													<?php
													if ($__contractSig && $__contractSig['status'] === 'signed') {
														echo 'Renvoyer pour re-signature';
													} elseif ($__contractSig) {
														echo 'Renvoyer le lien au client';
													} else {
														echo 'Envoyer lien de signature';
													}
													?>
												</button>
											</div>
										</div>
									
						</div>
						
						
						<div class="col-xl-9 col-lg-9 col-md-9 col-sm-12 col-12">
							<div class="card">
								<div class="card-body p-0">
									<div class="invoice-container">

										<div class="invoice-header">
											<!-- Row start -->
											<div class="row gutters">
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12">
													<div class="invoice-logo">Information sur le contrat</div>
												</div>
												<div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 col-12">
													<div class="btn-group float-right">
														<?php
								if($num_facture==NULL)
								{
									?>
									
								<form method="POST" enctype="multipart/form-data" name="myForm" action="?num_contrat=<?php echo $_GET["num_contrat"];?>"> 
								<button name="gen_facture" type="submit" class="btn btn-warning btn-sm" data-toggle="tooltip" data-placement="top" title="Générer la facture" onclick="return window.confirm('Etes-vous sûr de vouloir Générer la facture?');">
									<i class="icon-autorenew"></i> Générer la facture
								</button>
								</form>
								
														<?php
								}
								else
								{
									?>
														<a href="details_facture.php?num_facture=<?php echo $num_facture;?>" class="btn btn-primary btn-sm">
															<i class="icon-book"></i> Visualiser la Facture
														</a>
														<?php }?>
														<a href="javascript:void(0)" onclick="func();" target="_blank"  class="btn btn-secondary btn-sm ml-2">
															<i class="icon-printer"></i> Imprimer le Contrat
														</a>
														<a href="javascript:void(0)" onclick="func2();" target="_blank"  class="btn btn-info btn-sm ml-2">
															<i class="icon-printer"></i> Contrat Avec Réglement
														</a>
														
														
														
													</div>
												</div>
											</div>
											<!-- Row end -->
										</div>
										<div id="dvContents">
										<div class="invoice-address">
											
											<!-- Row start -->
											
											
											<div class="row gutters">
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
													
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
													<div class="btn-group float-right">
													<img  src="image/logo/<?php echo $image;?>" id="imgsafari" width="100%">
													</div>
												</div>

												
											</div>
											<div class="row gutters">
											<div class="col-lg-12 col-md-12 col-sm-12">
													<div class="custom-btn-group">
														<label>
															Contrat N° : <strong style="color: red;"><?php echo $num_contrat; ?></strong>
                                                            <br><label><?php echo $dateinsert.' à '.$ville_agence.', '.$pays; ?></label>
                                                        </label>
                                                        
														
													</div>
                                                    
												</div>
											</div>
											<!-- Row end -->
										</div>

										<div class="invoice-body">

											<!-- Row start -->
											<div class="row gutters">
											    <div class="col-lg-12 col-md-12 col-sm-12">
											        <label>-Documents : <strong style="font-weight:bold;">&nbsp;<?php echo $documents_car; ?>.</strong></label><br>
											        <label>-Options : <strong style="font-weight:bold;">&nbsp;<?php echo $option_car; ?>.</strong></label>
														
											    </div>
												<div class="col-lg-6 col-md-6 col-sm-6">
													<div class="sytlecontrat">
														Voiture
													</div>
													<div>
														<label>Marque : <strong>&nbsp;<?php echo $marque.' - '.$modele.' ('.$Carburant.')'; ?></strong></label><br>
														<label>N° Matricule : <strong><?php echo $matricule; ?></strong></label><br>
														<label>Lieu de Livraison : <strong><?php echo $lieu_livraison; ?></strong></label><br>
														<label>Lieu de Reprise : <strong><?php echo $lieu_reception; ?></strong></label>
													</div>
													
				
				    
													<div class="sytlecontrat">
														LOCATAIRE
													</div>
													
													<div>
														<label>Nom & Prénom : <strong>&nbsp;<?php echo $nom_client.' '.$prenom_client; ?></strong></label><br>
														<label>Date de naissance : <strong><?php echo date("d-m-Y", strtotime($dns_client));  ?> </strong></label><br>
														<label>Adresse :<strong><?php if($nat_client=="Marocaine"){echo $adresse_client;}else{echo $adresse_etranger_client;}?></strong></label><br>
														<label>Permis de conduire N° :<strong>&nbsp;<?php echo $permis_client; ?></strong></label><br>
														<label>Délivré  :<strong>&nbsp;<?php echo date("d-m-Y", strtotime($date_delivree_client));  ?></strong></label><br>
														<label>Nationnalité :<strong>&nbsp;<?php echo $nat_client; ?></strong></label><br>
														<?php  if($nat_client=="Marocaine"){echo '<label>C.I.N. N° :<strong>&nbsp;' .$cin_client.'</strong></label><br>';}else{echo '<label>Passport N° :<strong>&nbsp;' .$passport_client.'</strong></label><br>';}?>
														<?php  if($nat_client=="Marocaine"){echo '<label>CIN Fin Validée :<strong>&nbsp;' .date("d-m-Y", strtotime($date_validite_client)).'</strong></label><br>';}else{echo '<label>Passeport Fin Validée :<strong>&nbsp;' .date("d-m-Y", strtotime($passport_valid_client)).'</strong></label><br>';}?>
														<label>Téléphone :<strong>&nbsp;<?php echo $tel_client; ?></strong></label><br>
														<label>Email :<strong>&nbsp;<?php echo $email_client; ?></strong></label>
													</div>
													
													<div class="sytlecontrat">
														2ème Conducteur
													</div>
													
													<div>
														
														<?php include('function/select/select_2emecond.php'); ?>
														
													</div>
													 

													
												</div>
												
												<div class="col-lg-6 col-md-6 col-sm-6">
													<div class="sytlecontrat">
														DÉTAILS
													</div>
													
														<div>
														<label>Date de départ : <strong>&nbsp;<?php echo date("d-m-Y", strtotime($date_livraison)).' à '.$heure_livraison;?></strong></label><br>
														<label>Date de retour :<strong>&nbsp;<?php echo date("d-m-Y", strtotime($date_reception)).' à '.$heure_reception;?></strong></label><br>
														<?php
														 if($duree==1 || $duree==0){ $j="jour ";}else{ $j="jours ";}
														$datetime_reception = new DateTime($date_reception.' '.$heure_reception);
														$datetime_livraison = new DateTime($date_livraison.' '.$heure_livraison);
														$interval = $datetime_reception->diff($datetime_livraison);
														?>
														<label>Durée de location :<strong>&nbsp;<?php echo $interval->format('%d')." ".$j .$interval->format('%h')." heures " ?></strong></label><br>
														<label>Date réelle du retour :</label>
														
														<div class="form-inline">
										                <input type="date" class="form-control mb-2 mr-sm-2" id="drr" placeholder="Date réelle du retour" name="drr">
										                <input type="time" class="form-control mb-2 mr-sm-2" id="trr" placeholder="Heure réelle du retour" name="trr" value="<?php echo $heure_reception; ?>">
									                    </div>
										                
														
														</div>
														<div class="table-responsive">
															<table class="table">
																<thead>
																	<tr class="success">
																		<th></th>
																		<th>Nr de jours</th>
																		<th>Prix/j</th>
																		<th>Prix Total</th>
																	</tr>
																</thead>
																<tbody>
																	<tr>
																		<td>Frais de la location</td>
																		<td><?php if($duree==1 || $duree==0){echo $duree." jour";}else{echo $duree." jours";}?></td>
																		<td><?php echo $prix_jour.' ' .$devis; ?></td>
																		<td><?php $prixTTC=($prix_jour*$duree); echo number_format((float)"$prixTTC",2,",",".").' '.$devis; ?></td>
																	</tr>
																	<?php
																	if($frais_assurance>0)
																	{
																	?>
																	<tr>
																		<td colspan="3">Frais d'assurance</td>
																		<td><?php echo $frais_assurance.' ' .$devis; ?></td>
																	</tr>
																	<?php } ?>
																	
																	<?php  if($num_devis=="")
																	
																	{
																		 $tva_montant=0;
																		 $text_TTC="";
																	}
																	else
																	{
																		$text_TTC=" TTC";
																	
																	
																	?>
																	<tr>
																		<td colspan="3">TVA à <?php echo $tva.'%'; ?></td>
																		<td><?php $tva_montant=($prixTTC*$tva)/100;echo number_format((float)"$tva_montant",2,",",".").' '.$devis;?></td>
																	</tr>
																	<?php }?>
																	
																	<tr class="bg-danger text-white">
																		<th colspan="3">Total à payer <?php echo $text_TTC;?></th>
																		<th><?php $Total_TTC=$prixTTC+$tva_montant+$frais_assurance;echo number_format((float)"$Total_TTC",2,",",".").' '.$devis;?></th>
																	</tr>
																	<tr>
																		<td colspan="3">Avance</td>
																		<td><?php echo $prix_avance.' ' .$devis; ?></td>
																	</tr>
																	
																</tbody>
															</table>
														</div>
													<div class="sytlecontrat">
														ÉTAT DE LA VOITURE
													</div>
													<div>
														<label>Km de Départ : <strong><?php if($km_depart>0){ echo $km_depart.' KM';} ?></strong></label><br>
														<label>Km de Retour : <strong><?php if($km_retour>0){ echo $km_retour.' KM';} ?></strong></label><br>
														<label>Carburant : </label><br><center><img src="image/<?php echo $reservoir;?>"></center><br>
														
														</div>
													<div class="sytlecontrat">
														Signature du client au retour
													</div><br>
													<div style="border-width:1px; border-style:solid solid; border-color:black; height: 8em; text-align: center;">
														(avec date et heure)
													</div>
												</div>
											</div>
											
											<div class="row gutters">
											<div class="col-lg-12 col-md-12 col-sm-12">
												<div class="sytlecontrat">
														DOMMAGES IDENTIFIÉS
													</div><br>
												<div class="row gutters">
													<div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
														<center><img src="image/carvid2.png" class="img-responsive" height="150px"></center>
													</div>
													<div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12" style="text-align:center; border: 1px solid black; height: 130px;">
															<h4><strong>Départ</strong></h4>
													</div>
													
													<div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12" style="text-align:center; border: 1px solid black; height: 130px;">
															<h4><strong>Retour</strong></h4>
													</div>
													<div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12">
														
														<center><img src="image/carvid2.png" class="img-responsive" height="150px"></center>
														
													</div>
												</div>
											</div>
											</div><br>
											<label style="color: grey;">* Je reconnais avoir pris connaissance
    des présentes conditions et je m'engage à respecter le règlement du contrat chez "<?php echo $nom_ste; ?>".
    </label>
											<br><br>
											<div class="row gutters">
												<div class="col-6"><center><strong>Signature Agence</strong></center></div>
												<div class="col-6">
													<center>
														<strong>Signature Client*</strong>
														<?php if ($__sigImgRel !== ''): ?>
															<div class="mt-2">
																<img src="<?php echo e($__sigImgRel); ?>" alt="Signature Client" style="max-height:90px; max-width:220px; border:1px solid #e2e8f0; border-radius:8px; background:#fff; padding:4px;">
																<div style="font-size:0.72rem; color:#059669; font-weight:600; margin-top:4px;">
																	Signé électroniquement par <?php echo e($__contractSig['signer_name']); ?> le <?php echo e(date('d/m/Y H:i', strtotime((string)$__contractSig['signed_at']))); ?>
																</div>
															</div>
														<?php endif; ?>
													</center>
												</div>
												
											</div>
											<br><br><br><br><br><br><br><br>
											
											
											
											</div>
											
											<!-- Row end -->

											
											
										

										</div>

										<div class="invoice-footer">
										 </div>
								</div>
									
								 

									</div>
								</div>
							</div>
						
						</div>
					
						
					</div>
					<!-- Row end -->
<!-- Gene.Facture -->
	<?php include("function/insert/insert_facture.php"); ?>

				</div>
				<!-- Content wrapper end -->


			</div>
			<!-- *************
				************ Main container end *************
			************* -->

			<?php if ($__contractSig): ?>
			<!-- Legal Audit Trail & Signature Proof Modal -->
			<div class="modal fade" id="sigProofModal" tabindex="-1" role="dialog" aria-hidden="true">
				<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
					<div class="modal-content" style="border-radius:18px; overflow:hidden;">
						<div class="modal-header" style="background:var(--gp-primary,#0b2a52); color:#fff;">
							<h5 class="modal-title" style="font-weight:800; font-size:1rem;">
								<i class="fa-solid fa-file-shield mr-2"></i>Dossier de Preuve — Contrat N° <?php echo e($num_contrat); ?>
							</h5>
							<button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
						</div>
						<div class="modal-body" style="font-size:0.84rem;">
							<div class="row mb-3">
								<div class="col-md-6 mb-2">
									<div class="p-3 h-100" style="background:var(--gp-surface-2,#f8fafc); border:1px solid var(--gp-border,#e2e8f0); border-radius:12px;">
										<div class="text-muted text-uppercase font-weight-bold mb-2" style="font-size:0.7rem;">Chronologie &amp; Identité</div>
										<div><strong>Signataire :</strong> <?php echo e($__contractSig['signer_name'] ?: trim(($prenom_client ?? '') . ' ' . ($nom_client ?? ''))); ?></div>
										<div><strong>Lien envoyé :</strong> <?php echo !empty($__contractSig['last_sent_at']) ? e(date('d/m/Y H:i:s', strtotime($__contractSig['last_sent_at']))) . ' (' . (int)$__contractSig['sent_count'] . ' envoi(s))' : '—'; ?></div>
										<div><strong>1ère ouverture :</strong> <?php echo !empty($__contractSig['opened_at']) ? e(date('d/m/Y H:i:s', strtotime($__contractSig['opened_at']))) . ' (' . (int)($__contractSig['open_count'] ?? 0) . ' ouverture(s))' : 'Non ouvert'; ?></div>
										<div><strong>OTP WhatsApp vérifié :</strong> <?php echo !empty($__contractSig['otp_verified_at']) ? e(date('d/m/Y H:i:s', strtotime($__contractSig['otp_verified_at']))) : 'En attente'; ?></div>
										<div><strong>Signé le :</strong> <?php echo !empty($__contractSig['signed_at']) ? e(date('d/m/Y H:i:s', strtotime($__contractSig['signed_at']))) : 'Non signé'; ?></div>
									</div>
								</div>
								<div class="col-md-6 mb-2">
									<div class="p-3 h-100" style="background:var(--gp-surface-2,#f8fafc); border:1px solid var(--gp-border,#e2e8f0); border-radius:12px;">
										<div class="text-muted text-uppercase font-weight-bold mb-2" style="font-size:0.7rem;">Appareil, IP &amp; Localisation</div>
										<div><strong>Adresse IP :</strong> <code><?php echo e($__contractSig['signer_ip'] ?: ($__contractSig['opened_ip'] ?: '—')); ?></code></div>
										<div><strong>Téléphone / Appareil :</strong> <?php echo e($__contractSig['signer_device'] ?: ($__contractSig['opened_device'] ?: '—')); ?></div>
										<div><strong>Écran / Langue / Fuseau :</strong> <?php echo e(implode(' · ', array_filter([$__contractSig['signer_screen'] ?? '', $__contractSig['signer_language'] ?? '', $__contractSig['signer_timezone'] ?? ''])) ?: '—'); ?></div>
										<div><strong>Localisation :</strong> <?php echo e($__contractSig['signer_location'] ?: ($__contractSig['opened_location'] ?: '—')); ?></div>
										<?php if (!empty($__contractSig['signer_lat']) && !empty($__contractSig['signer_lng'])): ?>
											<div class="mt-1">
												<a href="https://www.google.com/maps?q=<?php echo e($__contractSig['signer_lat'] . ',' . $__contractSig['signer_lng']); ?>" target="_blank" class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size:0.74rem;">
													<i class="fa-solid fa-location-dot mr-1"></i>Voir GPS sur Google Maps (<?php echo e($__contractSig['signer_lat'] . ', ' . $__contractSig['signer_lng']); ?><?php echo !empty($__contractSig['signer_geo_accuracy']) ? ' ±' . (int)$__contractSig['signer_geo_accuracy'] . 'm' : ''; ?>)
												</a>
											</div>
										<?php endif; ?>
									</div>
								</div>
							</div>

							<?php if (!empty($__contractSig['proof_hash'])): ?>
							<div class="p-2 mb-3" style="background:#ecfdf5; border:1px solid #a7f3d0; border-radius:10px; font-size:0.76rem; color:#065f46;">
								<strong><i class="fa-solid fa-fingerprint mr-1"></i>Empreinte cryptographique (SHA-256) :</strong>
								<code style="word-break:break-all;"><?php echo e($__contractSig['proof_hash']); ?></code>
							</div>
							<?php endif; ?>

							<h6 style="font-weight:800; font-size:0.86rem;" class="mb-2"><i class="fa-solid fa-list-check mr-1 text-primary"></i>Journal Chronologique des Événements</h6>
							<div class="table-responsive">
								<table class="table table-sm table-bordered mb-0" style="font-size:0.76rem;">
									<thead>
										<tr>
											<th>Date &amp; Heure</th>
											<th>Événement</th>
											<th>IP</th>
											<th>Appareil / Téléphone</th>
											<th>Localisation</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$evLabels = [
											'link_sent'     => ['Lien envoyé (WhatsApp)', 'badge-info'],
											'link_opened'   => ['Lien ouvert par le client', 'badge-primary'],
											'otp_requested' => ['Code OTP demandé', 'badge-warning'],
											'otp_verified'  => ['Code OTP vérifié', 'badge-success'],
											'geo_captured'  => ['Appareil / GPS capturé', 'badge-secondary'],
											'signed'        => ['Contrat signé', 'badge-success'],
										];
										if (empty($__sigEvents)): ?>
											<tr><td colspan="5" class="text-center text-muted">Aucun événement détaillé enregistré pour le moment.</td></tr>
										<?php else: foreach ($__sigEvents as $ev):
											$metaLbl = $evLabels[$ev['event_type']] ?? [$ev['event_type'], 'badge-light'];
										?>
											<tr>
												<td style="white-space:nowrap;"><?php echo e(date('d/m/Y H:i:s', strtotime((string)$ev['created_at']))); ?></td>
												<td><span class="badge <?php echo $metaLbl[1]; ?>"><?php echo e($metaLbl[0]); ?></span></td>
												<td><code><?php echo e($ev['ip_address'] ?: '—'); ?></code></td>
												<td><?php echo e($ev['device_label'] ?: '—'); ?><?php if (!empty($ev['screen_info'])): ?><br><small class="text-muted"><?php echo e($ev['screen_info'] . ($ev['timezone'] ? ' · ' . $ev['timezone'] : '')); ?></small><?php endif; ?></td>
												<td>
													<?php echo e($ev['location_label'] ?: '—'); ?>
													<?php if (!empty($ev['lat']) && !empty($ev['lng'])): ?>
														<br><a href="https://www.google.com/maps?q=<?php echo e($ev['lat'] . ',' . $ev['lng']); ?>" target="_blank" style="font-size:0.7rem;"><i class="fa-solid fa-map-pin"></i> Maps</a>
													<?php endif; ?>
												</td>
											</tr>
										<?php endforeach; endif; ?>
									</tbody>
								</table>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Fermer</button>
						</div>
					</div>
				</div>
			</div>
			<?php endif; ?>

			<?php include("function/footer.php"); ?>

		</div>

		<!-- *************
			************ Required JavaScript Files *************
		************* -->
		<!-- Required jQuery first, then Bootstrap Bundle JS -->
		<!-- CSS only -->
<link rel="stylesheet" href="css/bootstrap.min.css">
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
	<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
	<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
	<script>  
      
             var v = document.getElementById("i");
			 var vv = document.getElementById("iii"); 
             v.className += " active-page";
			 vv.className += " active-page";
		</script>

		<script >
			$(document).ready(function() {
    var table = $('#basicExample').DataTable( {
        responsive: true
    } );
 
    new $.fn.dataTable.FixedHeader( table );
} );</script> 	<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap4.min.js"></script>
		<script src="js/bootstrap.bundle.min.js"></script>
		<script src="js/moment.js"></script>
		<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>	


		<!-- *************
				************ Vendor Js Files *************
			************* -->
		<!--  Js print -->
		
		<!-- Main Js Required -->
		<script src="js/main.js"></script>
		<script>  
      
             var v = document.getElementById("i");
             v.className += " active-page";
		</script>
		
		<script>
		   
		    function func()
		    {	
                 var drr = document.getElementById("drr").value;
		         var trr = document.getElementById("trr").value;  
		        
		        window.open("pdf/examples/details_contrat.php?num_contrat=<?php echo $num_contrat;?>&drr=" + drr+"&trr="+trr);
            }
                        
            function func2()
		    {	
                var drr = document.getElementById("drr").value;
		        var trr = document.getElementById("trr").value;       	 
                window.open("pdf/examples/details_contrat.php?num_contrat=<?php echo $num_contrat;?>&pcf=yes&drr=" + drr+"&trr="+trr);
            }

            $(function(){
                $('#btnCopySigLink').on('click', function(){
                    var v = $('#sigLinkInput').val();
                    if (navigator.clipboard && v) navigator.clipboard.writeText(v);
                    $(this).html('<i class="fa-solid fa-check mr-1"></i>Copié');
                });
                $('#btnGenOrResendSig').on('click', function(){
                    var isResign = $(this).data('resign') === 1 || $(this).data('resign') === '1';
                    if (isResign && !confirm('Générer un nouveau lien et demander au client de re-signer ce contrat ?')) return;
                    var btn = $(this).prop('disabled', true);
                    var fb = $('#sigBoxFeedback').addClass('d-none');
                    $.post('api/contract_signature.php', {
                        _csrf: <?php echo json_encode(gp_csrf_token()); ?>,
                        action: 'generate_or_resend',
                        num_contrat: <?php echo json_encode((string)($num_contrat ?? '')); ?>,
                        force_resign: isResign ? '1' : '0'
                    }).done(function(res){
                        btn.prop('disabled', false);
                        if (res && res.ok) {
                            fb.removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                            $('#sigLinkInput').val(res.sign_url);
                            $('#btnWaSigLink').attr('href', res.wa_url);
                            $('#sigLinkBox').removeClass('d-none');
                            btn.html('<i class="fa-solid fa-paper-plane mr-1"></i> Renvoyer le lien au client');
                            btn.data('resign', 0);
                        } else {
                            fb.removeClass('d-none alert-success').addClass('alert-danger').text((res && res.message) || 'Erreur.');
                        }
                    }).fail(function(xhr){
                        btn.prop('disabled', false);
                        fb.removeClass('d-none alert-success').addClass('alert-danger').text((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur serveur.');
                    });
                });
            });
		     
		</script>

	</body>

</html>