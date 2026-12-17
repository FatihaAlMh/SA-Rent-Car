<?php
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/seo.php';
gp_require_auth();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="noindex, nofollow">
    <link rel="shortcut icon" href="img/geoparc-logo.svg" />
    <title>Ma Page de Liens — SA Rent Car</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="fonts/style.css">
    <link rel="stylesheet" href="css/main.css">
    <style>
        .lp-phone-frame {
            max-width: 340px;
            margin: 0 auto;
            border-radius: 34px;
            padding: 14px;
            background: #0f172a;
            box-shadow: 0 24px 54px -18px rgba(11, 42, 82, 0.35);
        }
        .lp-phone-screen {
            border-radius: 24px;
            min-height: 540px;
            padding: 28px 18px 20px;
            text-align: center;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .lp-phone-screen.theme-navy { background: radial-gradient(circle at 50% 0%, #163a70 0%, #091830 75%); color: #f8fafc; }
        .lp-phone-screen.theme-dark { background: radial-gradient(circle at 50% 0%, #1f2937 0%, #0b0f17 75%); color: #f9fafb; }
        .lp-phone-screen.theme-light { background: linear-gradient(180deg, #f3f6fb 0%, #ffffff 70%); color: #0b2a52; border: 1px solid rgba(11,42,82,.08); }
        .lp-phone-screen.theme-gradient { background: linear-gradient(155deg, var(--prev-accent, #1d4ed8) 0%, #0b2a52 100%); color: #ffffff; }
        .lp-prev-avatar { width: 68px; height: 68px; border-radius: 18px; object-fit: contain; background: #fff; padding: 7px; margin-bottom: 10px; box-shadow: 0 10px 22px -10px rgba(0,0,0,.35); }
        .lp-prev-btn {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 11px 14px; margin-bottom: 9px; font-size: 0.84rem; font-weight: 700;
            border: 1.5px solid rgba(255,255,255,0.22); background: rgba(255,255,255,0.12); color: inherit;
        }
        .lp-phone-screen.theme-light .lp-prev-btn { background: #fff; border-color: rgba(11,42,82,0.16); color: #0b2a52; }
        .lp-phone-screen .lp-prev-btn.is-primary { background: var(--prev-accent, #1d4ed8); color: #ffffff !important; border-color: transparent; }
        .lp-phone-screen.style-pill .lp-prev-btn { border-radius: 999px; }
        .lp-phone-screen.style-rounded .lp-prev-btn { border-radius: 12px; }
        .lp-phone-screen.style-outline .lp-prev-btn { background: transparent !important; border: 2px solid var(--prev-accent, #1d4ed8) !important; color: inherit !important; border-radius: 999px; }
        .lp-phone-screen.theme-light.style-outline .lp-prev-btn.is-primary { color: var(--prev-accent, #1d4ed8) !important; }
        .lp-prev-socials { display: flex; justify-content: center; gap: 10px; margin-top: 14px; }
        .lp-prev-socials span { width: 34px; height: 34px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.14); font-size: 0.9rem; }
        .lp-phone-screen.theme-light .lp-prev-socials span { background: rgba(11,42,82,0.08); }
    </style>
</head>
<body>
    <?php include(__DIR__ . '/function/header.php'); ?>
    <div class="container-fluid">
        <?php include(__DIR__ . '/function/menu.php'); ?>
        <div class="main-container">
            <?php
            $tid           = gp_tenant_id();
            $tInfo         = gp_get_tenant_info($conn, $tid);
            $slug          = $tInfo['slug'] ?? 'geoparc';
            $canLinkPage   = gp_plan_allows($conn, $tid, 'link_page');
            $canStorefront = gp_plan_allows($conn, $tid, 'storefront');
            $lp            = gp_get_link_page_settings($conn, $tid);
            $publicPath    = '/l/' . rawurlencode($slug);
            $publicFullUrl = gp_abs_url($publicPath);

            $stC = $conn->prepare('SELECT image, ville FROM compte WHERE tenant_id = ? ORDER BY id DESC LIMIT 1');
            $stC->execute([$tid]);
            $cRow = $stC->fetch(PDO::FETCH_ASSOC) ?: [];
            $logoFile = (!empty($cRow['image']) && file_exists(__DIR__ . '/image/logo/' . $cRow['image']))
                ? 'image/logo/' . $cRow['image']
                : 'img/geoparc-logo.svg';
            $cityLabel = trim((string)($cRow['ville'] ?: ($tInfo['city'] ?? '')));
            ?>

            <?php if (!$canLinkPage): ?>
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-lock fa-3x mb-3 text-muted"></i>
                        <h4 style="font-weight:800;">Page de Liens non activée sur votre compte</h4>
                        <p class="text-muted mb-0">Cette fonctionnalité est contrôlée par le SaaS Owner. Contactez le support SA Rent Car pour activer votre lien court <code>/l/<?php echo e($slug); ?></code>.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="page-header mb-3 d-flex flex-wrap justify-content-between align-items-center" style="gap:10px;">
                    <div>
                        <h4 class="mb-1" style="font-weight:800;"><i class="fa-solid fa-link mr-2" style="color:var(--gp-primary);"></i>Personnaliser ma Page de Liens</h4>
                        <div class="text-muted" style="font-size:0.84rem;">
                            Lien court à partager sur Instagram, TikTok, WhatsApp &amp; cartes de visite :
                            <a href="<?php echo e($publicPath); ?>" target="_blank" style="font-weight:700;"><?php echo e($publicFullUrl); ?> <i class="fa-solid fa-arrow-up-right-from-square ml-1"></i></a>
                        </div>
                    </div>
                    <div class="d-flex" style="gap:8px;">
                        <button type="button" id="btnCopyLinkUrl" class="btn btn-outline-primary btn-sm px-3">
                            <i class="fa-regular fa-copy mr-1"></i> Copier le lien
                        </button>
                        <a href="<?php echo e($publicPath); ?>" target="_blank" class="btn btn-primary btn-sm px-3">
                            <i class="fa-solid fa-eye mr-1"></i> Ouvrir ma page
                        </a>
                    </div>
                </div>

                <div class="row gutters">
                    <div class="col-lg-7 mb-3">
                        <div class="card">
                            <div class="card-header"><div class="card-title">Identité, Thème &amp; Boutons Intelligents</div></div>
                            <div class="card-body">
                                <div id="lpFeedback" class="alert d-none"></div>
                                <form id="linkPageForm">
                                    <?php echo gp_csrf_field(); ?>
                                    <div class="form-group">
                                        <label>Nom affiché de l'agence *</label>
                                        <input type="text" name="display_name" id="fDisplayName" class="form-control" required maxlength="160" value="<?php echo e($lp['display_name']); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label>Bio / Slogan court</label>
                                        <textarea name="bio" id="fBio" rows="2" class="form-control" maxlength="360"><?php echo e($lp['bio']); ?></textarea>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>Thème de fond</label>
                                            <select name="theme_preset" id="fTheme" class="custom-select">
                                                <option value="navy" <?php echo $lp['theme_preset'] === 'navy' ? 'selected' : ''; ?>>Bleu Marine (Premium)</option>
                                                <option value="dark" <?php echo $lp['theme_preset'] === 'dark' ? 'selected' : ''; ?>>Sombre (Dark)</option>
                                                <option value="light" <?php echo $lp['theme_preset'] === 'light' ? 'selected' : ''; ?>>Clair (Light)</option>
                                                <option value="gradient" <?php echo $lp['theme_preset'] === 'gradient' ? 'selected' : ''; ?>>Dégradé Couleur</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Style des boutons</label>
                                            <select name="button_style" id="fBtnStyle" class="custom-select">
                                                <option value="pill" <?php echo $lp['button_style'] === 'pill' ? 'selected' : ''; ?>>Pilule (arrondi complet)</option>
                                                <option value="rounded" <?php echo $lp['button_style'] === 'rounded' ? 'selected' : ''; ?>>Arrondi moderne</option>
                                                <option value="outline" <?php echo $lp['button_style'] === 'outline' ? 'selected' : ''; ?>>Contour (Outline)</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Couleur d'accent</label>
                                            <input type="color" name="accent_color" id="fAccent" class="form-control" style="height:38px; padding:4px;" value="<?php echo e($lp['accent_color']); ?>">
                                        </div>
                                    </div>

                                    <hr>
                                    <h6 class="font-weight-bold mb-3">Boutons d'action de votre agence</h6>

                                    <!-- Storefront Button -->
                                    <div class="p-3 mb-2 rounded" style="background:rgba(11,42,82,.04); border:1px solid rgba(11,42,82,.08);">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="fShowSf" name="show_storefront" value="1" <?php echo !empty($lp['show_storefront']) ? 'checked' : ''; ?> <?php echo !$canStorefront ? 'disabled' : ''; ?>>
                                                <label class="custom-control-label font-weight-bold" for="fShowSf"><i class="fa-solid fa-car-side mr-1"></i> Bouton Site Vitrine / Réserver</label>
                                            </div>
                                            <?php if (!$canStorefront): ?>
                                                <span class="badge badge-secondary">Site Vitrine désactivé par le SaaS Owner</span>
                                            <?php endif; ?>
                                        </div>
                                        <input type="text" name="storefront_label" id="fSfLabel" class="form-control form-control-sm" value="<?php echo e($lp['storefront_label']); ?>" placeholder="Voir nos véhicules & Réserver" <?php echo !$canStorefront ? 'disabled' : ''; ?>>
                                    </div>

                                    <!-- WhatsApp Button -->
                                    <div class="p-3 mb-2 rounded" style="background:rgba(11,42,82,.04); border:1px solid rgba(11,42,82,.08);">
                                        <div class="custom-control custom-switch mb-2">
                                            <input type="checkbox" class="custom-control-input" id="fShowWa" name="show_whatsapp" value="1" <?php echo !empty($lp['show_whatsapp']) ? 'checked' : ''; ?>>
                                            <label class="custom-control-label font-weight-bold" for="fShowWa"><i class="fa-brands fa-whatsapp text-success mr-1"></i> Bouton WhatsApp Direct</label>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-md-6 mb-2 mb-md-0">
                                                <input type="text" name="whatsapp" id="fWaNum" class="form-control form-control-sm" value="<?php echo e($lp['whatsapp']); ?>" placeholder="+2126XXXXXXXX">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="whatsapp_label" id="fWaLabel" class="form-control form-control-sm" value="<?php echo e($lp['whatsapp_label']); ?>" placeholder="Réserver sur WhatsApp">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Phone Button -->
                                    <div class="p-3 mb-2 rounded" style="background:rgba(11,42,82,.04); border:1px solid rgba(11,42,82,.08);">
                                        <div class="custom-control custom-switch mb-2">
                                            <input type="checkbox" class="custom-control-input" id="fShowPhone" name="show_phone" value="1" <?php echo !empty($lp['show_phone']) ? 'checked' : ''; ?>>
                                            <label class="custom-control-label font-weight-bold" for="fShowPhone"><i class="fa-solid fa-phone mr-1"></i> Bouton Appeler l'agence</label>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-md-6 mb-2 mb-md-0">
                                                <input type="text" name="phone" id="fPhoneNum" class="form-control form-control-sm" value="<?php echo e($lp['phone']); ?>" placeholder="+212 6 XX XX XX XX">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="phone_label" id="fPhoneLabel" class="form-control form-control-sm" value="<?php echo e($lp['phone_label']); ?>" placeholder="Appeler l'agence">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Google Maps Button -->
                                    <div class="p-3 mb-3 rounded" style="background:rgba(11,42,82,.04); border:1px solid rgba(11,42,82,.08);">
                                        <div class="custom-control custom-switch mb-2">
                                            <input type="checkbox" class="custom-control-input" id="fShowMaps" name="show_maps" value="1" <?php echo !empty($lp['show_maps']) ? 'checked' : ''; ?>>
                                            <label class="custom-control-label font-weight-bold" for="fShowMaps"><i class="fa-solid fa-map-location-dot mr-1"></i> Bouton Itinéraire Google Maps</label>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-md-7 mb-2 mb-md-0">
                                                <input type="url" name="maps_url" id="fMapsUrl" class="form-control form-control-sm" value="<?php echo e($lp['maps_url']); ?>" placeholder="https://maps.google.com/...">
                                            </div>
                                            <div class="col-md-5">
                                                <input type="text" name="maps_label" id="fMapsLabel" class="form-control form-control-sm" value="<?php echo e($lp['maps_label']); ?>" placeholder="Itinéraire Google Maps">
                                            </div>
                                        </div>
                                    </div>

                                    <h6 class="font-weight-bold mb-2">Réseaux Sociaux (icônes)</h6>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label class="small mb-1"><i class="fa-brands fa-instagram mr-1"></i> Instagram</label>
                                            <input type="url" name="instagram" id="fInsta" class="form-control form-control-sm" value="<?php echo e($lp['instagram']); ?>" placeholder="https://instagram.com/monagence">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="small mb-1"><i class="fa-brands fa-facebook mr-1"></i> Facebook</label>
                                            <input type="url" name="facebook" id="fFb" class="form-control form-control-sm" value="<?php echo e($lp['facebook']); ?>" placeholder="https://facebook.com/monagence">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="small mb-1"><i class="fa-brands fa-tiktok mr-1"></i> TikTok</label>
                                            <input type="url" name="tiktok" id="fTiktok" class="form-control form-control-sm" value="<?php echo e($lp['tiktok']); ?>" placeholder="https://tiktok.com/@monagence">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="small mb-1"><i class="fa-brands fa-youtube mr-1"></i> YouTube</label>
                                            <input type="url" name="youtube" id="fYt" class="form-control form-control-sm" value="<?php echo e($lp['youtube']); ?>" placeholder="https://youtube.com/@monagence">
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="fa-solid fa-floppy-disk mr-1"></i> Enregistrer &amp; Publier
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5 mb-3">
                        <!-- Live Mobile Preview -->
                        <div class="card mb-3">
                            <div class="card-header"><div class="card-title"><i class="fa-solid fa-mobile-screen-button mr-1"></i> Aperçu Mobile en Direct</div></div>
                            <div class="card-body">
                                <div class="lp-phone-frame">
                                    <div id="lpPreviewScreen" class="lp-phone-screen theme-<?php echo e($lp['theme_preset']); ?> style-<?php echo e($lp['button_style']); ?>" style="--prev-accent: <?php echo e($lp['accent_color']); ?>;">
                                        <img src="<?php echo e($logoFile); ?>" alt="Logo" class="lp-prev-avatar">
                                        <div id="prevName" style="font-weight:800; font-size:1.1rem; margin-bottom:4px;"><?php echo e($lp['display_name']); ?></div>
                                        <?php if ($cityLabel !== ''): ?>
                                            <div style="font-size:0.72rem; opacity:.8; margin-bottom:8px;"><i class="fa-solid fa-location-dot"></i> <?php echo e($cityLabel); ?></div>
                                        <?php endif; ?>
                                        <div id="prevBio" style="font-size:0.78rem; opacity:.82; margin-bottom:16px; line-height:1.45;"><?php echo e($lp['bio']); ?></div>

                                        <div id="prevBtnSf" class="lp-prev-btn is-primary" style="<?php echo (!$canStorefront || empty($lp['show_storefront'])) ? 'display:none;' : ''; ?>">
                                            <i class="fa-solid fa-car-side"></i> <span id="prevSfTxt"><?php echo e($lp['storefront_label']); ?></span>
                                        </div>
                                        <div id="prevBtnWa" class="lp-prev-btn" style="<?php echo (empty($lp['show_whatsapp']) || trim((string)$lp['whatsapp']) === '') ? 'display:none;' : ''; ?>">
                                            <i class="fa-brands fa-whatsapp" style="color:#25d366;"></i> <span id="prevWaTxt"><?php echo e($lp['whatsapp_label']); ?></span>
                                        </div>
                                        <div id="prevBtnPhone" class="lp-prev-btn" style="<?php echo (empty($lp['show_phone']) || trim((string)$lp['phone']) === '') ? 'display:none;' : ''; ?>">
                                            <i class="fa-solid fa-phone"></i> <span id="prevPhoneTxt"><?php echo e($lp['phone_label']); ?></span>
                                        </div>
                                        <div id="prevBtnMaps" class="lp-prev-btn" style="<?php echo (empty($lp['show_maps']) || trim((string)$lp['maps_url']) === '') ? 'display:none;' : ''; ?>">
                                            <i class="fa-solid fa-map-location-dot"></i> <span id="prevMapsTxt"><?php echo e($lp['maps_label']); ?></span>
                                        </div>

                                        <div class="lp-prev-socials">
                                            <span id="prevSocInsta" style="<?php echo empty($lp['instagram']) ? 'display:none;' : ''; ?>"><i class="fa-brands fa-instagram"></i></span>
                                            <span id="prevSocFb" style="<?php echo empty($lp['facebook']) ? 'display:none;' : ''; ?>"><i class="fa-brands fa-facebook-f"></i></span>
                                            <span id="prevSocTiktok" style="<?php echo empty($lp['tiktok']) ? 'display:none;' : ''; ?>"><i class="fa-brands fa-tiktok"></i></span>
                                            <span id="prevSocYt" style="<?php echo empty($lp['youtube']) ? 'display:none;' : ''; ?>"><i class="fa-brands fa-youtube"></i></span>
                                        </div>
                                        <div style="font-size:0.65rem; opacity:.55; margin-top:18px;">Propulsé par SA Rent Car</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Downloadable QR Code Card -->
                        <div class="card">
                            <div class="card-header"><div class="card-title"><i class="fa-solid fa-qrcode mr-1"></i> QR Code à Imprimer (Comptoir / Véhicules)</div></div>
                            <div class="card-body text-center">
                                <div id="lpQrBox" class="d-inline-block p-3 bg-white rounded border mb-3"></div>
                                <div class="text-muted small mb-3"><?php echo e($publicFullUrl); ?></div>
                                <div class="d-flex justify-content-center" style="gap:8px;">
                                    <button type="button" id="btnDownloadQrPng" class="btn btn-primary btn-sm px-3">
                                        <i class="fa-solid fa-download mr-1"></i> Télécharger PNG
                                    </button>
                                    <button type="button" id="btnDownloadQrSvg" class="btn btn-outline-primary btn-sm px-3">
                                        <i class="fa-solid fa-vector-square mr-1"></i> Télécharger SVG
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <?php if ($canLinkPage): ?>
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
    <script>
    (function () {
        var publicUrl = <?php echo json_encode($publicFullUrl); ?>;
        var canStorefront = <?php echo $canStorefront ? 'true' : 'false'; ?>;
        var slug = <?php echo json_encode($slug); ?>;

        // Live preview sync
        function syncPreview() {
            var screen = document.getElementById('lpPreviewScreen');
            var theme = document.getElementById('fTheme').value;
            var style = document.getElementById('fBtnStyle').value;
            var accent = document.getElementById('fAccent').value;
            screen.className = 'lp-phone-screen theme-' + theme + ' style-' + style;
            screen.style.setProperty('--prev-accent', accent);

            document.getElementById('prevName').textContent = document.getElementById('fDisplayName').value || 'Mon Agence';
            document.getElementById('prevBio').textContent = document.getElementById('fBio').value || '';

            document.getElementById('prevSfTxt').textContent = document.getElementById('fSfLabel').value || 'Voir nos véhicules & Réserver';
            document.getElementById('prevBtnSf').style.display = (canStorefront && document.getElementById('fShowSf').checked) ? 'flex' : 'none';

            document.getElementById('prevWaTxt').textContent = document.getElementById('fWaLabel').value || 'Réserver sur WhatsApp';
            document.getElementById('prevBtnWa').style.display = (document.getElementById('fShowWa').checked && document.getElementById('fWaNum').value.trim() !== '') ? 'flex' : 'none';

            document.getElementById('prevPhoneTxt').textContent = document.getElementById('fPhoneLabel').value || "Appeler l'agence";
            document.getElementById('prevBtnPhone').style.display = (document.getElementById('fShowPhone').checked && document.getElementById('fPhoneNum').value.trim() !== '') ? 'flex' : 'none';

            document.getElementById('prevMapsTxt').textContent = document.getElementById('fMapsLabel').value || 'Itinéraire Google Maps';
            document.getElementById('prevBtnMaps').style.display = (document.getElementById('fShowMaps').checked && document.getElementById('fMapsUrl').value.trim() !== '') ? 'flex' : 'none';

            document.getElementById('prevSocInsta').style.display = document.getElementById('fInsta').value.trim() !== '' ? 'inline-flex' : 'none';
            document.getElementById('prevSocFb').style.display = document.getElementById('fFb').value.trim() !== '' ? 'inline-flex' : 'none';
            document.getElementById('prevSocTiktok').style.display = document.getElementById('fTiktok').value.trim() !== '' ? 'inline-flex' : 'none';
            document.getElementById('prevSocYt').style.display = document.getElementById('fYt').value.trim() !== '' ? 'inline-flex' : 'none';
        }

        document.getElementById('linkPageForm').addEventListener('input', syncPreview);
        document.getElementById('linkPageForm').addEventListener('change', syncPreview);

        // Save via AJAX
        $('#linkPageForm').on('submit', function (e) {
            e.preventDefault();
            var fb = $('#lpFeedback').addClass('d-none');
            var btn = $(this).find('button[type="submit"]').prop('disabled', true);
            $.post('api/link_page_settings.php', $(this).serialize())
                .done(function (res) {
                    if (res && res.ok) {
                        fb.removeClass('d-none alert-danger').addClass('alert-success').text(res.message);
                    } else {
                        fb.removeClass('d-none alert-success').addClass('alert-danger').text((res && res.message) || 'Erreur.');
                    }
                    btn.prop('disabled', false);
                })
                .fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Erreur serveur.';
                    fb.removeClass('d-none alert-success').addClass('alert-danger').text(msg);
                    btn.prop('disabled', false);
                });
        });

        // Copy URL
        document.getElementById('btnCopyLinkUrl').addEventListener('click', function () {
            var btn = this;
            if (navigator.clipboard) {
                navigator.clipboard.writeText(publicUrl).then(function () {
                    btn.innerHTML = '<i class="fa-solid fa-check mr-1"></i> Copié !';
                    setTimeout(function () { btn.innerHTML = '<i class="fa-regular fa-copy mr-1"></i> Copier le lien'; }, 1600);
                });
            }
        });

        // Generate crisp SVG & PNG QR Code
        if (typeof qrcode === 'function') {
            var qr = qrcode(0, 'M');
            qr.addData(publicUrl);
            qr.make();
            var svgStr = qr.createSvgTag({ cellSize: 6, margin: 2, scalable: true });
            var box = document.getElementById('lpQrBox');
            box.innerHTML = svgStr;
            var svgEl = box.querySelector('svg');
            if (svgEl) { svgEl.style.width = '180px'; svgEl.style.height = '180px'; }

            document.getElementById('btnDownloadQrSvg').addEventListener('click', function () {
                var blob = new Blob([svgStr], { type: 'image/svg+xml;charset=utf-8' });
                var a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = 'qr-' + slug + '.svg';
                a.click();
            });

            document.getElementById('btnDownloadQrPng').addEventListener('click', function () {
                var dataUrl = qr.createDataURL(10, 4);
                var a = document.createElement('a');
                a.href = dataUrl;
                a.download = 'qr-' + slug + '.png';
                a.click();
            });
        }
    })();
    </script>
    <?php endif; ?>
</body>
</html>
