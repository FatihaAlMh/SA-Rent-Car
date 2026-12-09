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


				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Clients</li>
						<li class="breadcrumb-item active">Liste des Clients</li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">
						<div class="card-body" style="position: absolute;">
									<div class="notify-notifications clearfix">
										<div id="notes"></div>
									</div>
					</div>
						
							<div class="d-flex flex-wrap align-items-center justify-content-between" style="gap:10px;">
								<div class="d-flex flex-wrap" style="gap:8px;">
									<button onclick="window.location.href='add_client.php';" type="button" class="btn btn-primary">
										<i class="icon-circle-with-plus"></i>
										Ajouter un nouveau client</button>
									<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#importPermisModal">
										<i class="fa fa-upload"></i> Importer Permis (CSV / JSON)
									</button>
								</div>
								<div class="d-flex flex-wrap" style="gap:8px;">
									<a href="api/permis.php?action=export_all&format=zip" class="btn btn-success">
										<i class="fa fa-file-archive-o"></i> Exporter Tous les Permis (ZIP)
									</a>
									<a href="api/permis.php?action=export_all&format=csv" class="btn btn-outline-secondary">
										<i class="fa fa-table"></i> Exporter CSV
									</a>
									<a href="api/permis.php?action=export_all&format=json" class="btn btn-outline-secondary">
										<i class="fa fa-code"></i> JSON
									</a>
								</div>
							</div>

							<!-- Modal Import Permis CSV/JSON -->
							<div class="modal fade" id="importPermisModal" tabindex="-1" role="dialog" aria-hidden="true">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title"><i class="fa fa-id-card text-primary"></i> Importer des Permis Clients (CSV / JSON)</h5>
											<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
										</div>
										<div class="modal-body">
											<p class="text-muted" style="font-size:13px;">
												Colonnes reconnues : <code>nom</code>, <code>prenom</code>, <code>cin</code>, <code>permis</code>, <code>date_delivree</code>, <code>date_naissance</code>, <code>nationalite</code>, <code>tel</code>, <code>email</code>.
											</p>
											<input type="file" id="gpImportPermisFile" class="form-control" accept=".csv,.json">
											<div id="gpImportPermisResult" class="mt-3" style="display:none;"></div>
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-light" data-dismiss="modal">Fermer</button>
											<button type="button" class="btn btn-primary" onclick="gpSubmitImportPermis()">
												<i class="fa fa-check"></i> Lancer l'import
											</button>
										</div>
									</div>
								</div>
							</div>
							<script>
							function gpSubmitImportPermis() {
								var inp = document.getElementById('gpImportPermisFile');
								var out = document.getElementById('gpImportPermisResult');
								if (!inp || !inp.files || !inp.files[0]) {
									out.className = 'mt-3 alert alert-warning';
									out.textContent = 'Veuillez choisir un fichier CSV ou JSON.';
									out.style.display = 'block';
									return;
								}
								var fd = new FormData();
								fd.append('file', inp.files[0]);
								out.className = 'mt-3 alert alert-info';
								out.textContent = 'Importation en cours...';
								out.style.display = 'block';
								fetch('api/permis.php?action=import_csv', { method: 'POST', body: fd })
									.then(function(r){ return r.json(); })
									.then(function(res){
										if (res.ok) {
											out.className = 'mt-3 alert alert-success';
											out.textContent = res.message;
											setTimeout(function(){ window.location.reload(); }, 1100);
										} else {
											out.className = 'mt-3 alert alert-danger';
											out.textContent = res.error || 'Erreur d\'import.';
										}
									})
									.catch(function(e){
										out.className = 'mt-3 alert alert-danger';
										out.textContent = 'Erreur réseau : ' + e.message;
									});
							}
							</script>
					
					<br>
				

					<?php
						require_once __DIR__ . '/function/commercial_helper.php';
						if (isset($conn) && $conn instanceof PDO) {
							gp_ensure_commercial_schema($conn);
							$__tidLeads = (int)($_SESSION['tenant_id'] ?? 1);
							$__stLeads = $conn->prepare("SELECT id, nom, prenom, tel, email, permis, COALESCE(web_created_at, NOW()) AS created_at FROM client WHERE tenant_id = :t AND lead_source = 'web' AND owner_agent_id IS NULL ORDER BY id DESC LIMIT 10");
							$__stLeads->execute([':t' => $__tidLeads]);
							$__unclaimedLeads = $__stLeads->fetchAll(PDO::FETCH_ASSOC);
							if (!empty($__unclaimedLeads)):
					?>
					<div class="card mb-3" style="border:1.5px solid #0ea5e9; background:linear-gradient(135deg,#f0f9ff 0%,#e0f2fe 100%); border-radius:14px;">
						<div class="card-body py-3">
							<div class="d-flex align-items-center justify-content-between mb-2">
								<strong style="color:#0369a1; font-size:15px;">
									<i class="fa fa-bell mr-1"></i> Nouveaux Clients inscrits depuis le Site Web (<?php echo count($__unclaimedLeads); ?>) — Premier arrivé, premier servi
								</strong>
							</div>
							<div class="row">
								<?php foreach ($__unclaimedLeads as $__ld): ?>
								<div class="col-md-4 mb-2">
									<div class="p-2 bg-white rounded border d-flex flex-column justify-content-between h-100">
										<div>
											<div style="font-weight:700; color:#0f172a;"><?php echo htmlspecialchars(($__ld['prenom'] ?? '') . ' ' . ($__ld['nom'] ?? '')); ?></div>
											<div class="text-muted" style="font-size:12px;"><?php echo htmlspecialchars($__ld['tel'] ?? ''); ?> · <?php echo htmlspecialchars($__ld['email'] ?? ''); ?></div>
										</div>
										<button type="button" class="btn btn-primary btn-sm mt-2" onclick="gpClaimWebLead(<?php echo (int)$__ld['id']; ?>, this)">
											<i class="fa fa-hand-pointer-o"></i> Prendre en charge
										</button>
									</div>
								</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
					<?php endif; } ?>

					<!-- Row start -->
					<div class="row gutters">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
							

							<div class="table-container">
								
								<!--*************************
									*************************
									*************************
									Basic table start
								*************************
								*************************
								*************************-->
								<div class="table-responsive">
									<table id="basicExample" class="table">
										<thead>
											<tr>
												
												<th>Nom</th>
												<th>Nationalité</th>
												<th>Téléphone</th>
												<th>N° Permis</th>
												<th>N° CIN </th>
												<th>N° Passport</th>
												<th>Adresse</th>
												<th>Actions</th>
											</tr>
											




										</thead>
										<tbody>
									<?php include("function/select_list/list_client.php"); ?>
											
										</tbody>
									</table>
								</div>
								<!--*************************
									*************************
									*************************
									Basic table end
								*************************
								*************************
								*************************-->

							</div>
							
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
														
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="display: none;">
															<div class="form-group">
															
																<input type="number" class="form-control form-control-lg" id="id" placeholder="id" name="id" required min="0">
															</div>
														</div>
													 
														
														<div class="col-xl-12 col-lg lg-12 col-md-12 col-sm-12 col-12">
											<div class="form-group">
											    <label>Fichier client</label>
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
										<?php  include("function/insert/file_client.php"); ?>

						</div>
					</div>
					
					
					<!-- Row end -->

				</div>
				<!-- Content wrapper end -->
				<!-- delete -->
				<?php include("function/delete/delete_client.php"); ?>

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

		<!-- Data Tables -->
		<script src="vendor/datatables/dataTables.min.js"></script>
		<script src="vendor/datatables/dataTables.bootstrap.min.js"></script>
		
		<!-- Custom Data tables -->
		<script src="vendor/datatables/custom/custom-datatables.js"></script>
			<!-- Notify js -->
		<script src="js/jquery.easing.1.3.js"></script>
		<script src="vendor/notify/notify.js"></script>
		<script src="vendor/notify/notify-custom.js"></script>	
		
		<script src="function/modal_GetVal/file_client.js"></script>
			<script>
			$('[data-tooltip="tooltip"]').tooltip();
		</script>

		<!-- Main Js Required -->
		<script src="js/main.js"></script>
		
		<script>  
      
             var v = document.getElementById("e");
			 var vv = document.getElementById("ee"); 
             v.className += " active-page";
			 vv.className += " active-page";
		</script>

	</body>

</html>