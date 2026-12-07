<?php
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/saas.php';
gp_start_session();
require_once __DIR__ . '/function/connection_BD/index.php';
require_once __DIR__ . '/function/contract_signature.php';
require_once __DIR__ . '/function/cgl.php';

$token = trim((string)($_GET['token'] ?? ''));
$sig = $token !== '' ? gp_find_signature_by_token($conn, $token) : null;

$errorMsg = '';
$contrat  = null;
$company  = [];
$cgl      = null;

if (!$sig) {
    $errorMsg = 'Ce lien de signature est invalide ou introuvable.';
} else {
    $isExpired = !empty($sig['expires_at']) && strtotime((string)$sig['expires_at']) < time() && $sig['status'] !== 'signed';
    if ($isExpired) {
        $errorMsg = 'Ce lien de signature a expiré. Veuillez demander à votre agence de vous renvoyer un nouveau lien.';
    } else {
        $tid = (int)$sig['tenant_id'];
        $st = $conn->prepare("
            SELECT t.*, DATEDIFF(t.date_reception, t.date_livraison) AS duree,
                   c.nom AS client_nom, c.prenom AS client_prenom, c.cin AS client_cin, c.permis AS client_permis, c.tel AS client_tel, c.email AS client_email,
                   v.marque, v.modele, v.matricule, v.Carburant,
                   g.ville AS agence_ville, g.adresse AS agence_adresse, g.tel AS agence_tel
            FROM contrat t
            LEFT JOIN client c ON c.id = t.id_client
            LEFT JOIN vehicule v ON v.id = t.id_vehicule
            LEFT JOIN agence g ON g.id = t.id_agence
            WHERE t.num_contrat = ? AND t.tenant_id = ?
            LIMIT 1
        ");
        $st->execute([$sig['num_contrat'], $tid]);
        $contrat = $st->fetch(PDO::FETCH_ASSOC);
        if (!$contrat) {
            $errorMsg = 'Contrat introuvable.';
        } else {
            $company = gp_get_tenant_company_vars($conn, $tid);
            $cgl     = gp_get_active_cgl($conn, $tid);

            // Record legal open proof immediately (once per session per token, or always on fresh visit)
            $openKey = 'gp_sig_opened_' . (string)$sig['sign_token'];
            if (empty($_SESSION[$openKey])) {
                gp_sig_record_event($conn, $sig, 'link_opened');
                $_SESSION[$openKey] = time();
                $sig = gp_find_signature_by_token($conn, $token) ?: $sig;
            }
        }
    }
}

$csrf = gp_csrf_token();
$companyName = $company['company_name'] ?? 'SA Rent Car';
$currency    = $company['currency'] ?? 'MAD';
$logoFile    = (!empty($company['logo']) && is_file(__DIR__ . '/image/logo/' . basename($company['logo'])))
    ? 'image/logo/' . basename($company['logo'])
    : 'img/geoparc-logo.svg';
$otpVerified = ($sig && $contrat) ? gp_is_signature_otp_verified($sig) : false;
$maskedPhone = $contrat ? gp_mask_phone((string)($contrat['client_tel'] ?? '')) : '';
$hasPhone    = $contrat && trim((string)($contrat['client_tel'] ?? '')) !== '';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Signature Électronique — <?php echo e($companyName); ?></title>
    <link rel="shortcut icon" href="<?php echo e($logoFile); ?>" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            background: #f4f7fc;
            background-image: radial-gradient(ellipse 80% 50% at 50% 0%, rgba(29,78,216,0.12) 0%, transparent 65%);
            color: #0f172a;
            min-height: 100vh;
            padding: 28px 16px 60px;
        }
        .sig-wrap { max-width: 860px; margin: 0 auto; }
        .sig-card {
            background: #ffffff;
            border: 1px solid rgba(29, 78, 216, 0.14);
            border-radius: 22px;
            box-shadow: 0 20px 50px -18px rgba(29, 78, 216, 0.14);
            padding: 28px;
            margin-bottom: 20px;
        }
        .sig-canvas-box {
            border: 2px dashed rgba(29, 78, 216, 0.35);
            border-radius: 16px;
            background: #f8fbff;
            position: relative;
            overflow: hidden;
            touch-action: none;
        }
        #signaturePad { width: 100%; height: 200px; display: block; cursor: crosshair; }
        .btn-royal {
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #0ea5e9 100%);
            color: #fff !important;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            padding: 12px 24px;
            box-shadow: 0 12px 26px -8px rgba(29, 78, 216, 0.45);
        }
    </style>
</head>
<body>
    <div class="sig-wrap">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center" style="gap:12px;">
                <img src="<?php echo e($logoFile); ?>" alt="<?php echo e($companyName); ?>" style="width:44px;height:44px;border-radius:12px;object-fit:contain;background:#fff;padding:4px;border:1px solid rgba(29,78,216,0.16);">
                <div>
                    <div style="font-weight:800; font-size:1.1rem;"><?php echo e($companyName); ?></div>
                    <div class="text-muted" style="font-size:0.8rem;"><i class="fa-solid fa-lock mr-1 text-primary"></i>Signature Électronique Sécurisée</div>
                </div>
            </div>
            <?php if ($contrat && $otpVerified): ?>
                <div class="d-flex align-items-center" style="gap:8px;">
                    <span class="badge badge-success px-3 py-2" style="border-radius:999px; font-size:0.74rem;"><i class="fa-solid fa-shield-check mr-1"></i>OTP Vérifié</span>
                    <span class="badge badge-primary px-3 py-2" style="border-radius:999px; font-size:0.8rem;">Contrat N° <?php echo e($contrat['num_contrat']); ?></span>
                </div>
            <?php elseif ($contrat): ?>
                <span class="badge badge-primary px-3 py-2" style="border-radius:999px; font-size:0.8rem;"><i class="fa-solid fa-lock mr-1"></i>Accès Protégé OTP</span>
            <?php endif; ?>
        </div>

        <?php if ($errorMsg !== ''): ?>
            <div class="sig-card text-center py-5">
                <i class="fa-solid fa-circle-exclamation fa-3x text-danger mb-3"></i>
                <h4 style="font-weight:800;">Lien indisponible</h4>
                <p class="text-muted mb-0"><?php echo e($errorMsg); ?></p>
            </div>
        <?php elseif (!$otpVerified):
            $autoWaConfigured = function_exists('gp_has_auto_whatsapp_gateway') && gp_has_auto_whatsapp_gateway();
            $hasPreSentOtp = !empty($sig['otp_code_hash']) && (empty($sig['otp_expires_at']) || strtotime((string)$sig['otp_expires_at']) > time());
        ?>
            <!-- Mandatory WhatsApp OTP Verification Gate (Contract stays locked until verified) -->
            <div class="sig-card mx-auto" style="max-width:520px; padding:34px 28px;">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width:68px;height:68px;border-radius:20px;background:linear-gradient(135deg,#128c7e 0%,#25d366 100%);color:#fff;box-shadow:0 14px 30px -10px rgba(37,211,102,0.45);">
                        <i class="fa-brands fa-whatsapp fa-2x"></i>
                    </div>
                    <h4 style="font-weight:800; color:#0a1d42;">Vérification par Code OTP WhatsApp</h4>
                    <p class="text-muted mb-0" style="font-size:0.88rem; line-height:1.5;">
                        <?php if ($hasPreSentOtp && !$autoWaConfigured): ?>
                            Saisissez le code de vérification à 6 chiffres envoyé par <strong><?php echo e($companyName); ?></strong> sur votre WhatsApp
                            <strong style="color:#128c7e;"><?php echo e($maskedPhone); ?></strong> pour ouvrir et signer votre contrat.
                        <?php else: ?>
                            Pour protéger vos données personnelles, recevez et saisissez le code de vérification à 6 chiffres sur votre WhatsApp
                            <strong style="color:#128c7e;"><?php echo e($maskedPhone); ?></strong> afin d'ouvrir et signer votre contrat.
                        <?php endif; ?>
                    </p>
                </div>

                <?php if (!$hasPhone): ?>
                    <div class="alert alert-warning mb-0" style="border-radius:14px; font-size:0.86rem;">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                        Aucun numéro WhatsApp n'est associé à votre dossier client. Veuillez contacter <strong><?php echo e($companyName); ?></strong> pour mettre à jour votre numéro.
                    </div>
                <?php else: ?>
                    <div id="otpFeedback" class="alert d-none" style="border-radius:14px; font-size:0.84rem;"></div>

                    <?php if ($autoWaConfigured || !$hasPreSentOtp): ?>
                    <div class="mb-3">
                        <button type="button" id="btnSendOtp" class="btn w-100" style="border-radius:14px; font-weight:700; padding:12px; background:#ecfdf5; color:#047857; border:1.5px solid #a7f3d0;">
                            <i class="fa-brands fa-whatsapp mr-2"></i>Envoyer le code OTP sur WhatsApp (<?php echo e($maskedPhone); ?>)
                        </button>
                    </div>
                    <?php endif; ?>

                    <form id="otpVerifyForm">
                        <input type="hidden" name="_csrf" value="<?php echo e($csrf); ?>">
                        <input type="hidden" name="action" value="verify_otp">
                        <input type="hidden" name="token" value="<?php echo e($token); ?>">

                        <div class="form-group">
                            <label style="font-weight:700; font-size:0.84rem; color:#0a1d42;">Code OTP WhatsApp (6 chiffres) *</label>
                            <input
                                type="text"
                                name="otp"
                                id="otpCodeInput"
                                class="form-control text-center"
                                inputmode="numeric"
                                autocomplete="one-time-code"
                                maxlength="6"
                                placeholder="• • • • • •"
                                style="font-size:1.55rem; font-weight:800; letter-spacing:0.45em; border-radius:14px; padding:14px; background:#f4f7fc; border:1.5px solid #cbd5e1;"
                                required
                            >
                        </div>

                        <button type="submit" id="btnVerifyOtp" class="btn btn-royal w-100 mt-2">
                            <i class="fa-solid fa-unlock-keyhole mr-2"></i>Vérifier &amp; Ouvrir le Contrat
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php else:
            $duree = max(1, (int)($contrat['duree'] ?? 1));
            $totalLoc = ((float)$contrat['prix_jour'] * $duree) + (float)$contrat['frais_assurance'];
            $clientFullName = trim(($contrat['client_prenom'] ?? '') . ' ' . ($contrat['client_nom'] ?? ''));
            $alreadySigned = ($sig['status'] === 'signed' && !empty($sig['signature_file']));
        ?>
            <!-- Contract Summary -->
            <div class="sig-card">
                <h5 style="font-weight:800;" class="mb-3"><i class="fa-solid fa-file-contract mr-2 text-primary"></i>Récapitulatif de votre Contrat de Location</h5>
                <div class="row" style="font-size:0.88rem; row-gap:12px;">
                    <div class="col-md-6">
                        <div class="p-3 h-100" style="background:#f1f6ff; border-radius:14px;">
                            <div class="text-muted" style="font-size:0.72rem; font-weight:700; text-transform:uppercase;">Véhicule &amp; Période</div>
                            <div style="font-weight:800; font-size:1rem;" class="mt-1"><?php echo e(trim($contrat['marque'] . ' ' . $contrat['modele'])); ?></div>
                            <div class="text-muted">Matricule : <strong><?php echo e($contrat['matricule']); ?></strong> · <?php echo e($contrat['Carburant']); ?></div>
                            <hr class="my-2">
                            <div>Départ : <strong><?php echo e($contrat['date_livraison'] . ' à ' . $contrat['heure_livraison']); ?></strong> (<?php echo e($contrat['lieu_livraison']); ?>)</div>
                            <div>Retour : <strong><?php echo e($contrat['date_reception'] . ' à ' . $contrat['heure_reception']); ?></strong> (<?php echo e($contrat['lieu_reception']); ?>)</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 h-100" style="background:#f1f6ff; border-radius:14px;">
                            <div class="text-muted" style="font-size:0.72rem; font-weight:700; text-transform:uppercase;">Locataire &amp; Tarification</div>
                            <div style="font-weight:800; font-size:1rem;" class="mt-1"><?php echo e($clientFullName); ?></div>
                            <div class="text-muted">Permis : <strong><?php echo e($contrat['client_permis'] ?: '—'); ?></strong> · Tél : <?php echo e($contrat['client_tel'] ?: '—'); ?></div>
                            <hr class="my-2">
                            <div>Location : <strong><?php echo $duree; ?> jour(s)</strong> × <?php echo number_format((float)$contrat['prix_jour'], 2, ',', ' '); ?> <?php echo e($currency); ?></div>
                            <div style="font-size:1.05rem; color:#1d4ed8; font-weight:800;" class="mt-1">Total : <?php echo number_format($totalLoc, 2, ',', ' '); ?> <?php echo e($currency); ?></div>
                        </div>
                    </div>
                </div>

                <?php if ($cgl && !empty($cgl['articles'])): ?>
                <div class="mt-3">
                    <a class="btn btn-sm btn-outline-primary" data-toggle="collapse" href="#cglCollapse">
                        <i class="fa-solid fa-book-open mr-1"></i> Lire les Conditions Générales de Location (<?php echo count($cgl['articles']); ?> articles)
                    </a>
                    <div class="collapse mt-3" id="cglCollapse">
                        <div class="p-3" style="max-height:240px; overflow-y:auto; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; font-size:0.8rem; line-height:1.55;">
                            <h6 style="font-weight:800;"><?php echo e(gp_render_cgl_placeholders((string)$cgl['title'], $company)); ?></h6>
                            <?php foreach ($cgl['articles'] as $art): ?>
                                <p class="mb-2"><strong><?php echo e(gp_render_cgl_placeholders((string)$art['title'], $company)); ?></strong><br><?php echo nl2br(e(gp_render_cgl_placeholders((string)$art['body'], $company))); ?></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Signed Confirmation OR Interactive Canvas Pad -->
            <div class="sig-card" id="signedSuccessCard" style="<?php echo $alreadySigned ? '' : 'display:none;'; ?> border-color:#10b981;">
                <div class="text-center py-3">
                    <i class="fa-solid fa-circle-check fa-3x text-success mb-2"></i>
                    <h4 style="font-weight:800;">Contrat Signé Électroniquement !</h4>
                    <p class="text-muted mb-3">
                        Signé par <strong id="doneSignerName"><?php echo e($sig['signer_name'] ?? $clientFullName); ?></strong>
                        le <strong id="doneSignedAt"><?php echo !empty($sig['signed_at']) ? e(date('d/m/Y H:i', strtotime($sig['signed_at']))) : ''; ?></strong>.
                        Votre signature a été transmise à <strong><?php echo e($companyName); ?></strong>.
                    </p>
                    <div class="d-inline-block p-3" style="background:#f8fafc; border:1px solid #cbd5e1; border-radius:14px;">
                        <img id="doneSigImg" src="<?php echo $alreadySigned ? ('image/signatures/' . e($sig['signature_file'])) : ''; ?>" alt="Signature Client" style="max-height:120px; max-width:300px;">
                    </div>
                </div>
            </div>

            <?php if (!$alreadySigned): ?>
            <div class="sig-card" id="signPadCard">
                <h5 style="font-weight:800;" class="mb-1"><i class="fa-solid fa-pen-nib mr-2 text-primary"></i>Apposer votre Signature</h5>
                <p class="text-muted mb-3" style="font-size:0.84rem;">Dessinez votre signature ci-dessous avec votre souris ou votre doigt sur mobile, puis cliquez sur « Signer et Renvoyer le Contrat ».</p>

                <div id="sigError" class="alert alert-danger d-none" style="border-radius:12px; font-size:0.84rem;"></div>

                <form id="clientSignForm">
                    <input type="hidden" name="_csrf" value="<?php echo e($csrf); ?>">
                    <input type="hidden" name="action" value="submit_signature">
                    <input type="hidden" name="token" value="<?php echo e($token); ?>">

                    <div class="form-group">
                        <label style="font-weight:700; font-size:0.84rem;">Nom complet du signataire *</label>
                        <input type="text" name="signer_name" id="signerNameInput" class="form-control" value="<?php echo e($clientFullName); ?>" required>
                    </div>

                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="mb-0" style="font-weight:700; font-size:0.84rem;">Zone de signature *</label>
                            <button type="button" id="btnClearPad" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eraser mr-1"></i>Effacer</button>
                        </div>
                        <div class="sig-canvas-box">
                            <canvas id="signaturePad"></canvas>
                        </div>
                    </div>

                    <div class="custom-control custom-checkbox mb-4">
                        <input type="checkbox" class="custom-control-input" id="acceptCglChk" name="accept_cgl" value="1" required>
                        <label class="custom-control-label" for="acceptCglChk" style="font-size:0.86rem;">
                            Je reconnais avoir pris connaissance du contrat N° <strong><?php echo e($contrat['num_contrat']); ?></strong> et j'accepte les Conditions Générales de Location de <strong><?php echo e($companyName); ?></strong>.
                        </label>
                    </div>

                    <button type="submit" id="btnSubmitSig" class="btn btn-royal w-100">
                        <i class="fa-solid fa-signature mr-2"></i>Signer et Renvoyer le Contrat à l'Agence
                    </button>
                </form>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
    (function () {
        // OTP Request & Verification Gate Logic
        var btnSendOtp = document.getElementById('btnSendOtp');
        var otpForm = document.getElementById('otpVerifyForm');
        var otpFeedback = document.getElementById('otpFeedback');
        var otpInput = document.getElementById('otpCodeInput');
        var csrfVal = <?php echo json_encode($csrf); ?>;
        var tokenVal = <?php echo json_encode($token); ?>;
        var cooldownTimer = null;

        function showOtpMsg(msg, type) {
            if (!otpFeedback) return;
            otpFeedback.className = 'alert alert-' + type;
            otpFeedback.style.borderRadius = '14px';
            otpFeedback.style.fontSize = '0.84rem';
            otpFeedback.innerHTML = msg;
            otpFeedback.classList.remove('d-none');
        }

        function startCooldown(sec) {
            if (!btnSendOtp) return;
            var left = sec;
            btnSendOtp.disabled = true;
            if (cooldownTimer) clearInterval(cooldownTimer);
            btnSendOtp.innerHTML = '<i class="fa-solid fa-clock mr-2"></i>Renvoyer le code (' + left + 's)';
            cooldownTimer = setInterval(function () {
                left--;
                if (left <= 0) {
                    clearInterval(cooldownTimer);
                    btnSendOtp.disabled = false;
                    btnSendOtp.innerHTML = '<i class="fa-solid fa-rotate-right mr-2"></i>Renvoyer un nouveau code OTP';
                } else {
                    btnSendOtp.innerHTML = '<i class="fa-solid fa-clock mr-2"></i>Renvoyer le code (' + left + 's)';
                }
            }, 1000);
        }

        if (btnSendOtp) {
            btnSendOtp.addEventListener('click', function () {
                btnSendOtp.disabled = true;
                btnSendOtp.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Envoi du code OTP...';
                var fd = new URLSearchParams();
                fd.set('_csrf', csrfVal);
                fd.set('action', 'request_otp');
                fd.set('token', tokenVal);

                fetch('api/contract_signature.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                    body: fd.toString()
                }).then(function (r) { return r.json(); }).then(function (res) {
                    if (!res.ok) {
                        btnSendOtp.disabled = false;
                        btnSendOtp.innerHTML = '<i class="fa-solid fa-paper-plane mr-2"></i>Envoyer le code OTP';
                        showOtpMsg(res.message || 'Impossible d\'envoyer le code OTP.', 'danger');
                        if (res.wait) startCooldown(res.wait);
                        return;
                    }
                    var msg = '<i class="fa-solid fa-circle-check mr-1"></i>' + (res.message || 'Code OTP envoyé !');
                    if (res.dev_otp) {
                        msg += '<div class="mt-2 p-2" style="background:#eef2ff;border-radius:10px;color:#1e3a8a;font-weight:700;">Mode Test Local (sans passerelle SMS) — Code OTP : <span style="letter-spacing:0.2em;font-size:1rem;">' + res.dev_otp + '</span></div>';
                    }
                    showOtpMsg(msg, 'success');
                    startCooldown(30);
                    if (otpInput) otpInput.focus();
                }).catch(function () {
                    btnSendOtp.disabled = false;
                    btnSendOtp.innerHTML = '<i class="fa-solid fa-paper-plane mr-2"></i>Envoyer le code OTP';
                    showOtpMsg('Erreur réseau. Veuillez réessayer.', 'danger');
                });
            });
        }

        if (otpForm) {
            otpForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var btnVerify = document.getElementById('btnVerifyOtp');
                btnVerify.disabled = true;
                btnVerify.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Vérification...';
                var fd = new URLSearchParams(new FormData(otpForm));

                fetch('api/contract_signature.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                    body: fd.toString()
                }).then(function (r) { return r.json(); }).then(function (res) {
                    if (!res.ok) {
                        btnVerify.disabled = false;
                        btnVerify.innerHTML = '<i class="fa-solid fa-unlock-keyhole mr-2"></i>Vérifier &amp; Ouvrir le Contrat';
                        showOtpMsg('<i class="fa-solid fa-circle-xmark mr-1"></i>' + (res.message || 'Code OTP invalide.'), 'danger');
                        return;
                    }
                    showOtpMsg('<i class="fa-solid fa-circle-check mr-1"></i>' + (res.message || 'Vérifié !'), 'success');
                    window.location.reload();
                }).catch(function () {
                    btnVerify.disabled = false;
                    btnVerify.innerHTML = '<i class="fa-solid fa-unlock-keyhole mr-2"></i>Vérifier &amp; Ouvrir le Contrat';
                    showOtpMsg('Erreur réseau. Veuillez réessayer.', 'danger');
                });
            });
        }
    })();

    (function () {
        var canvas = document.getElementById('signaturePad');
        if (!canvas) return;
        var ctx = canvas.getContext('2d');
        var drawing = false, hasDrawn = false;

        function resizeCanvas() {
            var rect = canvas.getBoundingClientRect();
            canvas.width = rect.width;
            canvas.height = 200;
            ctx.strokeStyle = '#0f172a';
            ctx.lineWidth = 2.6;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
        }
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        function getPos(e) {
            var rect = canvas.getBoundingClientRect();
            var t = e.touches ? e.touches[0] : e;
            return { x: t.clientX - rect.left, y: t.clientY - rect.top };
        }
        function start(e) {
            drawing = true; hasDrawn = true;
            var p = getPos(e);
            ctx.beginPath(); ctx.moveTo(p.x, p.y);
            if (e.cancelable) e.preventDefault();
        }
        function move(e) {
            if (!drawing) return;
            var p = getPos(e);
            ctx.lineTo(p.x, p.y); ctx.stroke();
            if (e.cancelable) e.preventDefault();
        }
        function end() { drawing = false; }

        canvas.addEventListener('mousedown', start);
        canvas.addEventListener('mousemove', move);
        window.addEventListener('mouseup', end);
        canvas.addEventListener('touchstart', start, { passive: false });
        canvas.addEventListener('touchmove', move, { passive: false });
        canvas.addEventListener('touchend', end);

        document.getElementById('btnClearPad').addEventListener('click', function () {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            hasDrawn = false;
        });

        document.getElementById('clientSignForm').addEventListener('submit', function (e) {
            e.preventDefault();
            var err = document.getElementById('sigError');
            err.classList.add('d-none');
            if (!hasDrawn) {
                err.textContent = 'Veuillez dessiner votre signature dans le cadre avant de valider.';
                err.classList.remove('d-none');
                return;
            }
            var btn = document.getElementById('btnSubmitSig');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Envoi en cours...';

            var fd = new URLSearchParams(new FormData(this));
            fd.set('signature_data', canvas.toDataURL('image/png'));
            if (window.__gpClientProof) {
                fd.set('client_screen', window.__gpClientProof.screen || '');
                fd.set('client_timezone', window.__gpClientProof.timezone || '');
                fd.set('client_language', window.__gpClientProof.language || '');
                if (window.__gpClientProof.lat != null) fd.set('client_lat', String(window.__gpClientProof.lat));
                if (window.__gpClientProof.lng != null) fd.set('client_lng', String(window.__gpClientProof.lng));
                if (window.__gpClientProof.geo_accuracy != null) fd.set('client_geo_accuracy', String(window.__gpClientProof.geo_accuracy));
            }

            fetch('api/contract_signature.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: fd.toString()
            }).then(function (r) { return r.json(); }).then(function (res) {
                if (!res.ok) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-signature mr-2"></i>Signer et Renvoyer le Contrat à l\'Agence';
                    err.textContent = res.message || 'Erreur lors de la signature.';
                    err.classList.remove('d-none');
                    return;
                }
                document.getElementById('doneSignerName').textContent = document.getElementById('signerNameInput').value;
                document.getElementById('doneSignedAt').textContent = res.signed_at || '';
                document.getElementById('doneSigImg').src = res.signature_file;
                document.getElementById('signPadCard').style.display = 'none';
                document.getElementById('signedSuccessCard').style.display = '';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }).catch(function () {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-signature mr-2"></i>Signer et Renvoyer le Contrat à l\'Agence';
                err.textContent = 'Erreur réseau. Veuillez réessayer.';
                err.classList.remove('d-none');
            });
        });
    })();
    </script>
    <?php if ($sig && $contrat): ?>
    <script>
    (function () {
        var proof = {
            screen: (window.screen ? (window.screen.width + 'x' + window.screen.height + (window.devicePixelRatio ? ' @' + window.devicePixelRatio + 'x' : '')) : ''),
            timezone: (Intl && Intl.DateTimeFormat ? (Intl.DateTimeFormat().resolvedOptions().timeZone || '') : ''),
            language: navigator.language || '',
            lat: null,
            lng: null,
            geo_accuracy: null
        };
        window.__gpClientProof = proof;

        function sendTelemetry() {
            var fd = new URLSearchParams();
            fd.set('_csrf', <?php echo json_encode($csrf); ?>);
            fd.set('action', 'capture_client_info');
            fd.set('token', <?php echo json_encode($token); ?>);
            fd.set('client_screen', proof.screen);
            fd.set('client_timezone', proof.timezone);
            fd.set('client_language', proof.language);
            if (proof.lat !== null) fd.set('client_lat', String(proof.lat));
            if (proof.lng !== null) fd.set('client_lng', String(proof.lng));
            if (proof.geo_accuracy !== null) fd.set('client_geo_accuracy', String(proof.geo_accuracy));
            fetch('api/contract_signature.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: fd.toString()
            }).catch(function () {});
        }

        // Send device/screen/timezone proof immediately, then upgrade with exact GPS if client allows
        sendTelemetry();
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    proof.lat = pos.coords.latitude;
                    proof.lng = pos.coords.longitude;
                    proof.geo_accuracy = Math.round(pos.coords.accuracy || 0);
                    sendTelemetry();
                },
                function () {},
                { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
            );
        }
    })();
    </script>
    <?php endif; ?>
</body>
</html>
