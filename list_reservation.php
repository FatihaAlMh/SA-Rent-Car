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
				<!-- Page header start -->
				<div class="page-header">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Réservations</li>
						<li class="breadcrumb-item active">Liste des Réservations</li>
					</ol>
					
				</div>
				<!-- Page header end -->


				<!-- Content wrapper start -->
				<div class="content-wrapper">
					
						 
					
			 
				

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
												 
												<th>Client</th>
												<th>Véhicule</th>
												<th>Durée</th>
												<th>Etat</th>
												<th>Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php include("function/select_list/list_reservation.php"); ?>
										
											
										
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
						</div>
					</div>
					<!-- Row end -->
<!-- delete -->
	<?php include("function/delete/delete_reservation.php"); ?>
	<!-- Annuler reservation  -->
	<?php include("function/update/update_annuler_reser.php"); ?>
				</div>
				<!-- Content wrapper end -->

			</div>
			<!-- *************
				************ Main container end *************
			************* -->

			<?php include("function/footer.php"); ?>

		</div>

		<!-- Web Reservation Details Modal -->
		<div class="modal fade" id="webResDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" style="font-weight:800;"><i class="fa-solid fa-globe mr-2 text-primary"></i>Détails Réservation Site Web (<span id="wrCode"></span>)</h5>
						<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
					</div>
					<div class="modal-body" id="wrBody" style="font-size:0.88rem;"></div>
					<div class="modal-footer">
						<button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Fermer</button>
						<a href="#" id="wrConvertBtn" class="btn btn-primary px-4"><i class="fa-solid fa-file-signature mr-1"></i> Convertir en Contrat</a>
					</div>
				</div>
			</div>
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

		<!-- Main Js Required -->
		<script src="js/main.js"></script>
		<script src="function/modal_GetVal/retour.js"></script>
		
		<script>
			$('[data-tooltip="tooltip"]').tooltip();
		</script>
		
		<script>  
      
             var v = document.getElementById("w");
			 var vv = document.getElementById("wwww"); 
             v.className += " active-page";
			 vv.className += " active-page";
		</script>

		<script>
		$(function () {
			var csrfTok = <?php echo json_encode(gp_csrf_token()); ?>;
			var insLabels = { basic: 'Pack Basique Standard', serenity: 'Pack Sérénité Tranquillité (+90/j)', allin: 'Pack Tout Inclus · Zéro Franchise (+150/j)' };
			var payLabels = { deposit_20: 'Acompte 20% en ligne', online_full: '100% en ligne (-5%)', onsite: '100% sur place à l\'agence' };

			function openWebModal(d) {
				if (!d) return;
				$('#wrCode').text(d.voucher_code || '');
				var optsHtml = (Array.isArray(d.options) && d.options.length)
					? d.options.map(function(o){ return '<span class="badge badge-light border mr-1 mb-1">' + o.label + ' (+' + Math.round(o.amount) + ' MAD)</span>'; }).join('')
					: '<span class="text-muted">Aucune option supplémentaire</span>';

				var conflictBanner = '';
				if (Number(d.is_conflict || 0) === 1) {
					var cleanPhone = String(d.client_tel || '').replace(/[^0-9]/g, '');
					var waMsg = encodeURIComponent('Bonjour ' + (d.client_name || '') + ', merci pour votre demande de réservation (' + (d.voucher_code || '') + ') du ' + d.date_livraison + ' au ' + d.date_reception + '. Le véhicule demandé (' + d.vehicle + ') est actuellement indisponible sur ces dates, mais nous avons un modèle équivalent disponible immédiatement pour vous. Souhaitez-vous que je vous le réserve ?');
					var contactBtns = '';
					if (d.client_tel) {
						contactBtns += '<a href="tel:' + encodeURIComponent(d.client_tel) + '" class="btn btn-sm btn-danger mr-2"><i class="fa-solid fa-phone mr-1"></i>Appeler ' + d.client_tel + '</a>';
					}
					if (cleanPhone.length >= 8) {
						contactBtns += '<a href="https://wa.me/' + cleanPhone + '?text=' + waMsg + '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success"><i class="fa-brands fa-whatsapp mr-1"></i>Proposer un autre véhicule (WhatsApp)</a>';
					}
					conflictBanner =
						'<div class="alert alert-danger mb-3" style="border-radius:12px;border-left:4px solid #dc2626;">' +
							'<div style="font-weight:800;font-size:0.94rem;"><i class="fa-solid fa-triangle-exclamation mr-2"></i>ALERTE STAFF : Véhicule déjà réservé / Non disponible</div>' +
							'<div class="mt-1" style="font-size:0.83rem;">' + (d.conflict_info || 'Ce véhicule présente un chevauchement avec un contrat ou une réservation existante sur cette période.') + '</div>' +
							'<div class="mt-1" style="font-size:0.8rem;opacity:0.9;">Le client n\'a pas été bloqué lors de sa demande. Contactez-le pour lui proposer une alternative disponible.</div>' +
							(contactBtns ? '<div class="mt-2">' + contactBtns + '</div>' : '') +
						'</div>';
				}

				$('#wrBody').html(
					conflictBanner +
					'<div class="row">' +
						'<div class="col-md-6 mb-3"><div class="p-3" style="background:var(--gp-surface-2);border-radius:12px;">' +
							'<div class="text-muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">Client &amp; Contact</div>' +
							'<div style="font-weight:800;font-size:1rem;" class="mt-1">' + d.client_name + '</div>' +
							'<div><i class="fa-solid fa-phone mr-1 text-primary"></i>' + (d.client_tel || '—') + '</div>' +
							'<div><i class="fa-regular fa-envelope mr-1 text-primary"></i>' + (d.client_email || '—') + '</div>' +
							'<div>Permis : <strong>' + (d.client_permis || '—') + '</strong></div>' +
							(d.flight_number ? '<div>N° Vol : <strong>' + d.flight_number + '</strong></div>' : '') +
						'</div></div>' +
						'<div class="col-md-6 mb-3"><div class="p-3" style="background:var(--gp-surface-2);border-radius:12px;">' +
							'<div class="text-muted" style="font-size:0.72rem;font-weight:700;text-transform:uppercase;">Véhicule &amp; Période demandée</div>' +
							'<div style="font-weight:800;font-size:1rem;" class="mt-1">' + d.vehicle + '</div>' +
							'<div>Du <strong>' + d.date_livraison + '</strong> au <strong>' + d.date_reception + '</strong> (' + d.days_count + ' jour(s))</div>' +
							'<div>Assurance : <strong>' + (insLabels[d.insurance_pack] || d.insurance_pack) + '</strong></div>' +
							'<div>Règlement : <strong>' + (payLabels[d.payment_mode] || d.payment_mode) + '</strong></div>' +
						'</div></div>' +
					'</div>' +
					'<div class="mb-3"><strong>Options sélectionnées :</strong><div class="mt-1">' + optsHtml + '</div></div>' +
					'<div class="p-3 d-flex flex-wrap justify-content-between align-items-center" style="background:var(--gp-primary-soft);border:1px solid var(--gp-border-strong);border-radius:12px;">' +
						'<div>Base: <strong>' + Math.round(d.subtotal) + ' MAD</strong> · Remise: <strong>-' + Math.round(d.discount) + ' MAD</strong> · Extras: <strong>+' + Math.round(d.extras) + ' MAD</strong></div>' +
						'<div style="font-size:1.25rem;font-weight:800;color:var(--gp-primary);">Total : ' + Math.round(d.total) + ' MAD</div>' +
					'</div>'
				);
				$('#wrConvertBtn').attr('href', d.convert_url || '#');
				$('#webResDetailModal').modal('show');

				if (d.voucher_id && d.is_seen === 0) {
					$.post('api/web_reservations.php', { _csrf: csrfTok, action: 'mark_seen', voucher_id: d.voucher_id });
					d.is_seen = 1;
				}
			}

			$(document).on('click', '.js-open-web-res', function () {
				var d = $(this).data('details');
				openWebModal(d);
			});

			// Auto-open modal when arriving from notification bell (?voucher=ID)
			var urlParams = new URLSearchParams(window.location.search);
			var targetVoucher = urlParams.get('voucher');
			if (targetVoucher) {
				var targetBtn = $('.js-open-web-res[data-voucher-id="' + targetVoucher + '"]').first();
				if (targetBtn.length) {
					openWebModal(targetBtn.data('details'));
				}
			}
		});
		</script>
		
		

	</body>

</html>