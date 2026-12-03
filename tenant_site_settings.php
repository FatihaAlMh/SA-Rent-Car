<?php
require_once __DIR__ . '/function/security.php';
gp_require_auth();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="img/geoparc-logo.svg" />
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="fonts/style.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>
    <?php include(__DIR__ . '/function/header.php'); ?>
    <div class="container-fluid">
        <?php include(__DIR__ . '/function/menu.php'); ?>
        <div class="main-container">
            <?php
            require_once __DIR__ . '/function/code_orders.php';
            $tid    = gp_tenant_id();
            $tInfo  = gp_get_tenant_info($conn, $tid);
            $slug   = $tInfo['slug'] ?? 'geoparc';
            $site   = gp_get_site_settings($conn, $tid);
            $publicUrl = 'site.php?tenant=' . urlencode($slug);
            $codeOrders = gp_list_tenant_code_orders($conn, $tid);
            $codePrice  = gp_code_order_default_price();
            ?>
            <div class="page-header mb-3">
                <div>
                    <h4 class="mb-1" style="font-weight:800;"><i class="fa-solid fa-palette mr-2" style="color:var(--gp-primary);"></i>Personnaliser mon Site Vitrine</h4>
                    <div class="text-muted" style="font-size:0.84rem;">
                        URL publique dédiée de votre agence :
                        <a href="<?php echo e($publicUrl); ?>" target="_blank" style="font-weight:700;"><?php echo e($publicUrl); ?> <i class="fa-solid fa-arrow-up-right-from-square ml-1"></i></a>
                    </div>
                </div>
                <div class="d-flex" style="gap:8px;">
                    <a href="<?php echo e($publicUrl); ?>" target="_blank" class="btn btn-primary btn-sm px-3">
                        <i class="fa-solid fa-eye mr-1"></i> Prévisualiser mon site
                    </a>
                </div>
            </div>

            <div class="row gutters">
                <div class="col-lg-8 mb-3">
                    <div class="card">
                        <div class="card-header"><div class="card-title">Identité, Textes &amp; Couleurs de votre Vitrine</div></div>
                        <div class="card-body">
                            <div id="siteFeedback" class="alert d-none"></div>
                            <form id="siteSettingsForm">
                                <?php echo gp_csrf_field(); ?>
                                <div class="form-group">
                                    <label>Badge / Slogan supérieur</label>
                                    <input type="text" name="hero_eyebrow" class="form-control" value="<?php echo e($site['hero_eyebrow']); ?>" placeholder="Ex: Location Premium à Casablanca">
                                </div>
                                <div class="form-group">
                                    <label>Titre principal (Hero) *</label>
                                    <input type="text" name="hero_title" class="form-control" required value="<?php echo e($site['hero_title']); ?>">
                                </div>
                                <div class="form-group">
                                    <label>Description / Sous-titre</label>
                                    <textarea name="hero_subtitle" rows="2" class="form-control"><?php echo e($site['hero_subtitle']); ?></textarea>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Couleur d'accentuation</label>
                                        <div class="d-flex align-items-center" style="gap:8px;">
                                            <input type="color" name="accent_color" id="accentPicker" value="<?php echo e($site['accent_color']); ?>" style="width:46px; height:40px; border:none; background:transparent; cursor:pointer;">
                                            <input type="text" id="accentHex" class="form-control form-control-sm" value="<?php echo e($site['accent_color']); ?>" readonly>
                                        </div>
                                        <div class="mt-2 d-flex" style="gap:6px;">
                                            <?php foreach (['#1d4ed8','#0ea5e9','#10b981','#f59e0b','#fb7185'] as $sw): ?>
                                                <button type="button" class="js-swatch" data-color="<?php echo $sw; ?>" style="width:22px;height:22px;border-radius:50%;border:2px solid rgba(255,255,255,0.2);background:<?php echo $sw; ?>;cursor:pointer;"></button>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Thème par défaut</label>
                                        <select name="default_theme" class="custom-select">
                                            <option value="dark" <?php echo $site['default_theme'] === 'dark' ? 'selected' : ''; ?>>Sombre (Obsidian)</option>
                                            <option value="light" <?php echo $site['default_theme'] === 'light' ? 'selected' : ''; ?>>Clair (Alabaster)</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Numéro WhatsApp (bouton direct)</label>
                                        <input type="text" name="whatsapp" class="form-control" value="<?php echo e($site['whatsapp']); ?>" placeholder="+212600000000">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Lien Instagram (optionnel)</label>
                                        <input type="url" name="instagram" class="form-control" value="<?php echo e($site['instagram']); ?>" placeholder="https://instagram.com/votreagence">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Lien Facebook (optionnel)</label>
                                        <input type="url" name="facebook" class="form-control" value="<?php echo e($site['facebook']); ?>" placeholder="https://facebook.com/votreagence">
                                    </div>
                                </div>

                                <hr>
                                <label class="mb-2">Options d'affichage</label>
                                <div class="d-flex flex-wrap mb-3" style="gap:18px;">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="cbPrices" name="show_prices" value="1" <?php echo !empty($site['show_prices']) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="cbPrices">Afficher les tarifs / jour</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="cbAgencies" name="show_agencies" value="1" <?php echo !empty($site['show_agencies']) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="cbAgencies">Afficher la section Agences</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="cbBooking" name="allow_booking" value="1" <?php echo !empty($site['allow_booking']) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="cbBooking">Activer la réservation en ligne</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="cbMap" name="show_map" value="1" <?php echo !empty($site['show_map']) ? 'checked' : ''; ?>>
                                        <label class="custom-control-label" for="cbMap">Afficher la carte sur la page Agences</label>
                                    </div>
                                </div>

                                <hr>
                                <div class="mb-2 d-flex flex-wrap justify-content-between align-items-center" style="gap:8px;">
                                    <label class="mb-0" style="font-weight:700;"><i class="fa-solid fa-map-location-dot mr-1" style="color:var(--gp-primary);"></i>Localisation de votre Agence sur la Carte</label>
                                    <div class="d-flex flex-wrap" style="gap:5px;">
                                        <?php
                                        $cityPresets = [
                                            ['Casablanca', 33.5731, -7.5898],
                                            ['Marrakech',  31.6295, -7.9811],
                                            ['Rabat',      34.0209, -6.8416],
                                            ['Tanger',     35.7595, -5.8340],
                                            ['Tétouan',    35.5889, -5.3626],
                                            ['Agadir',     30.4278, -9.5981],
                                            ['Fès',        34.0181, -5.0078],
                                        ];
                                        foreach ($cityPresets as $cp):
                                        ?>
                                        <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 js-map-preset"
                                                data-lat="<?php echo $cp[1]; ?>" data-lng="<?php echo $cp[2]; ?>" data-city="<?php echo e($cp[0]); ?>"
                                                style="font-size:0.72rem; border-radius:999px;">
                                            <?php echo e($cp[0]); ?>
                                        </button>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <small class="text-muted d-block mb-2">Cliquez sur la carte ou glissez le marqueur pour positionner exactement votre agence sur votre site vitrine.</small>
                                <div id="adminPickerMap" style="height:240px; border-radius:14px; border:1px solid var(--gp-border-strong); margin-bottom:14px; z-index:1;"></div>

                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Latitude</label>
                                        <input type="text" name="map_lat" id="mapLat" class="form-control form-control-sm" value="<?php echo e($site['map_lat']); ?>" placeholder="33.573100">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Longitude</label>
                                        <input type="text" name="map_lng" id="mapLng" class="form-control form-control-sm" value="<?php echo e($site['map_lng']); ?>" placeholder="-7.589800">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Zoom (5–18)</label>
                                        <input type="number" name="map_zoom" id="mapZoom" min="5" max="18" class="form-control form-control-sm" value="<?php echo (int)$site['map_zoom']; ?>">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Libellé / Adresse affichée sur la carte</label>
                                        <input type="text" name="map_label" id="mapLabel" class="form-control form-control-sm" value="<?php echo e($site['map_label']); ?>" placeholder="Ex: SA Rent Car — Centre-Ville & Aéroport">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Note de zone de couverture / livraison</label>
                                        <input type="text" name="map_coverage_note" class="form-control form-control-sm" value="<?php echo e($site['map_coverage_note']); ?>" placeholder="Ex: Livraison offerte à l'aéroport, hôtels et gares...">
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-check mr-1"></i> Enregistrer la personnalisation</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card mb-3">
                        <div class="card-header"><div class="card-title">Lien &amp; Partage</div></div>
                        <div class="card-body">
                            <p class="text-muted" style="font-size:0.83rem;">
                                Partagez ce lien sur Instagram, WhatsApp ou Google Maps. Il affiche exclusivement <strong>vos véhicules</strong>, <strong>votre logo</strong> et <strong>vos agences</strong>.
                            </p>
                            <div class="p-3 mb-3" style="background:var(--gp-surface-2); border:1px solid var(--gp-border); border-radius:14px; word-break:break-all; font-size:0.82rem;">
                                <code id="fullSiteUrl"></code>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-2" id="copyUrlBtn">
                                <i class="fa-regular fa-copy mr-1"></i> Copier l'URL de mon site
                            </button>
                            <a href="edit_setting.php" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="fa-solid fa-image mr-1"></i> Changer mon logo société
                            </a>
                        </div>
                    </div>

                    <!-- Paid Extra Task: Order Codebase for Custom Domain -->
                    <div class="card" style="border:1.5px solid var(--gp-primary);">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="card-title mb-0"><i class="fa-solid fa-file-zipper mr-2" style="color:var(--gp-primary);"></i>Exporter Code Source</div>
                            <span class="gp-pill gp-pill-primary" style="font-size:0.72rem;">Extra · <?php echo number_format($codePrice, 0, ',', ' '); ?> MAD</span>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-3" style="font-size:0.82rem; line-height:1.55;">
                                Hébergez votre <strong>site vitrine</strong> sur votre propre domaine (ex: <code>www.monagence.ma</code>) tout en gardant vos données (flotte, tarifs, réservations) <strong>100% connectées à SA Rent Car</strong>.
                                <br><strong>Étape obligatoire :</strong> joignez la facture / reçu de paiement pour que SA Rent Car vous livre le ZIP.
                            </p>
                            <div id="codeOrderFeedback" class="alert d-none" style="font-size:0.8rem;"></div>
                            <form id="codeOrderForm" enctype="multipart/form-data">
                                <?php echo gp_csrf_field(); ?>
                                <input type="hidden" name="action" value="create_order">
                                <div class="form-group">
                                    <label style="font-size:0.78rem;">Votre domaine personnel *</label>
                                    <input type="text" name="custom_domain" class="form-control form-control-sm" placeholder="Ex: www.monagence-cars.ma" required>
                                </div>
                                <div class="form-group">
                                    <label style="font-size:0.78rem;">Facture / Reçu de paiement (PDF, JPG, PNG)</label>
                                    <input type="file" name="payment_proof" accept=".pdf,.jpg,.jpeg,.png,.webp" class="form-control-file" style="font-size:0.76rem;">
                                </div>
                                <div class="form-group">
                                    <label style="font-size:0.78rem;">Notes / Besoins spécifiques</label>
                                    <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Hébergeur cible, personnalisations souhaitées..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="fa-solid fa-cart-shopping mr-1"></i> Commander le Code Source (<?php echo number_format($codePrice, 0, ',', ' '); ?> MAD)
                                </button>
                            </form>

                            <?php if (!empty($codeOrders)): ?>
                            <hr>
                            <div style="font-size:0.76rem; font-weight:700; text-transform:uppercase; color:var(--gp-text-muted);" class="mb-2">Mes Commandes Code Source</div>
                            <div class="d-flex flex-column" style="gap:8px;">
                                <?php foreach ($codeOrders as $co):
                                    $hasProof = !empty($co['payment_proof_file']);
                                    $stClass = $co['status'] === 'delivered' ? 'gp-pill-success' : ($hasProof ? 'gp-pill-info' : 'gp-pill-warning');
                                    $stText  = $co['status'] === 'delivered' ? 'Livré' : ($hasProof ? 'Facture envoyée' : 'Facture requise');
                                ?>
                                <div class="p-2 px-3" style="background:var(--gp-surface-2); border:1px solid var(--gp-border); border-radius:12px; font-size:0.78rem;">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong><?php echo e($co['order_ref']); ?></strong>
                                        <span class="gp-pill <?php echo $stClass; ?>" style="font-size:0.68rem;"><?php echo $stText; ?></span>
                                    </div>
                                    <div class="text-muted"><?php echo e($co['custom_domain']); ?> · <?php echo number_format((float)$co['price_mad'], 0, ',', ' '); ?> MAD</div>
                                    <?php if ($hasProof): ?>
                                        <div class="mt-1">
                                            <a href="api/download_code_package.php?proof_id=<?php echo (int)$co['id']; ?>" target="_blank" style="font-size:0.74rem; font-weight:600;">
                                                <i class="fa-solid fa-file-invoice mr-1"></i>Voir ma facture envoyée
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($co['status'] !== 'delivered'): ?>
                                        <form class="js-upload-proof-form mt-2" enctype="multipart/form-data">
                                            <?php echo gp_csrf_field(); ?>
                                            <input type="hidden" name="action" value="upload_proof">
                                            <input type="hidden" name="order_id" value="<?php echo (int)$co['id']; ?>">
                                            <input type="file" name="payment_proof" accept=".pdf,.jpg,.jpeg,.png,.webp" required style="font-size:0.72rem; width:100%;" class="mb-1">
                                            <button type="submit" class="btn btn-outline-primary btn-sm w-100 py-1" style="font-size:0.74rem;">
                                                <i class="fa-solid fa-upload mr-1"></i> <?php echo $hasProof ? 'Remplacer la facture' : 'Envoyer facture de paiement'; ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if (!empty($co['admin_notes'])): ?>
                                        <div class="text-muted mt-1" style="font-size:0.73rem;"><em>Note SaaS : <?php echo e($co['admin_notes']); ?></em></div>
                                    <?php endif; ?>
                                    <?php if ($co['status'] === 'delivered' && !empty($co['package_file'])): ?>
                                        <a href="api/download_code_package.php?id=<?php echo (int)$co['id']; ?>" class="btn btn-success btn-sm w-100 mt-2">
                                            <i class="fa-solid fa-download mr-1"></i> Télécharger mon Code Source (.ZIP)
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include(__DIR__ . '/function/footer.php'); ?>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/moment.js"></script>
    <script src="js/main.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
    $(function(){
        // Interactive Leaflet Location Picker for Tenant Admin
        if (window.L && document.getElementById('adminPickerMap')) {
            var initLat = parseFloat($('#mapLat').val()) || 33.5731;
            var initLng = parseFloat($('#mapLng').val()) || -7.5898;
            var initZoom = parseInt($('#mapZoom').val(), 10) || 13;
            var pickerMap = L.map('adminPickerMap').setView([initLat, initLng], initZoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(pickerMap);
            var marker = L.marker([initLat, initLng], { draggable: true }).addTo(pickerMap);

            function syncPin(lat, lng, zoom) {
                $('#mapLat').val(Number(lat).toFixed(6));
                $('#mapLng').val(Number(lng).toFixed(6));
                if (zoom) $('#mapZoom').val(zoom);
                marker.setLatLng([lat, lng]);
            }
            pickerMap.on('click', function (e) {
                syncPin(e.latlng.lat, e.latlng.lng, pickerMap.getZoom());
            });
            pickerMap.on('zoomend', function () {
                $('#mapZoom').val(pickerMap.getZoom());
            });
            marker.on('dragend', function () {
                var pos = marker.getLatLng();
                syncPin(pos.lat, pos.lng, pickerMap.getZoom());
            });
            $('.js-map-preset').on('click', function () {
                var lat = parseFloat($(this).data('lat'));
                var lng = parseFloat($(this).data('lng'));
                var city = $(this).data('city');
                pickerMap.setView([lat, lng], 13);
                syncPin(lat, lng, 13);
                if (!$('#mapLabel').val().trim()) {
                    $('#mapLabel').val(<?php echo json_encode($tInfo['name'] ?? 'SA Rent Car'); ?> + ' — ' + city);
                }
            });
            $('#mapLat, #mapLng').on('change', function () {
                var la = parseFloat($('#mapLat').val()), ln = parseFloat($('#mapLng').val());
                if (!isNaN(la) && !isNaN(ln)) {
                    marker.setLatLng([la, ln]);
                    pickerMap.setView([la, ln], parseInt($('#mapZoom').val(), 10) || 13);
                }
            });
        }
        var fullUrl = window.location.origin + '/' + <?php echo json_encode($publicUrl); ?>;
        $('#fullSiteUrl').text(fullUrl);
        $('#copyUrlBtn').on('click', function(){
            navigator.clipboard && navigator.clipboard.writeText(fullUrl);
            $(this).html('<i class="fa-solid fa-check mr-1"></i> Copié !');
        });
        $('#accentPicker').on('input', function(){ $('#accentHex').val(this.value); });
        $('.js-swatch').on('click', function(){
            var c = $(this).data('color');
            $('#accentPicker').val(c);
            $('#accentHex').val(c);
        });
        $('#siteSettingsForm').on('submit', function(e){
            e.preventDefault();
            var fb = $('#siteFeedback').addClass('d-none');
            $.post('api/site_settings.php', $(this).serialize())
                .done(function(res){
                    fb.removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                })
                .fail(function(xhr){
                    fb.removeClass('d-none alert-success').addClass('alert-danger').text((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.');
                });
        });
        $('#codeOrderForm').on('submit', function(e){
            e.preventDefault();
            var fb = $('#codeOrderFeedback').addClass('d-none');
            var btn = $(this).find('button[type="submit"]').prop('disabled', true);
            $.ajax({
                url: 'api/code_orders.php',
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false
            }).done(function(res){
                fb.removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                setTimeout(function(){ window.location.reload(); }, 900);
            }).fail(function(xhr){
                btn.prop('disabled', false);
                fb.removeClass('d-none alert-success').addClass('alert-danger').text((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.');
            });
        });
        $('.js-upload-proof-form').on('submit', function(e){
            e.preventDefault();
            var fb = $('#codeOrderFeedback').addClass('d-none');
            var btn = $(this).find('button[type="submit"]').prop('disabled', true);
            $.ajax({
                url: 'api/code_orders.php',
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false
            }).done(function(res){
                fb.removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                setTimeout(function(){ window.location.reload(); }, 900);
            }).fail(function(xhr){
                btn.prop('disabled', false);
                fb.removeClass('d-none alert-success').addClass('alert-danger').text((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur.');
            });
        });
    });
    </script>
</body>
</html>
