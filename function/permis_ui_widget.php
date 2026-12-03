<?php
/**
 * SA Rent Car — Reusable Permis de Conduire Scan / Import / Export UI Widget
 * Usage:
 *   $permisWidgetMode = 'create';  // inside add_client.php
 *   OR
 *   $permisWidgetMode = 'detail';  // inside details_client.php (requires $permisClientId)
 */
require_once __DIR__ . '/permis_helper.php';
if (isset($conn) && $conn instanceof PDO) {
    gp_ensure_permis_schema($conn);
}
$__mode = $permisWidgetMode ?? 'create';
$__cid  = (int)($permisClientId ?? 0);
$__recto = null;
$__verso = null;
$__scannedAt = null;
$__ocrText = '';

if ($__mode === 'detail' && $__cid > 0 && isset($conn) && $conn instanceof PDO) {
    $__tid = (int)($_SESSION['tenant_id'] ?? 1);
    $__st = $conn->prepare("SELECT permis_scan_recto, permis_scan_verso, permis_scanned_at, permis_ocr_text FROM client WHERE id = :id AND tenant_id = :t LIMIT 1");
    $__st->execute([':id' => $__cid, ':t' => $__tid]);
    $__row = $__st->fetch(PDO::FETCH_ASSOC);
    if ($__row) {
        $__recto = !empty($__row['permis_scan_recto']) ? gp_permis_view_url($__cid, 'recto', $__row['permis_scan_recto'], false) : null;
        $__verso = !empty($__row['permis_scan_verso']) ? gp_permis_view_url($__cid, 'verso', $__row['permis_scan_verso'], false) : null;
        $__scannedAt = $__row['permis_scanned_at'] ?? null;
        $__ocrText = (string)($__row['permis_ocr_text'] ?? '');
    }
}
?>
<style>
.gp-permis-card {
    background: linear-gradient(135deg, #f8fbff 0%, #eef5ff 100%);
    border: 1.5px solid rgba(29, 78, 216, 0.22);
    border-radius: 14px;
    padding: 18px 20px;
    margin-bottom: 20px;
}
.gp-permis-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
}
.gp-permis-title {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}
.gp-permis-badge {
    font-size: 11px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 999px;
    background: #dbeafe;
    color: #1d4ed8;
}
.gp-permis-slot {
    background: #fff;
    border: 1.5px dashed rgba(29, 78, 216, 0.35);
    border-radius: 12px;
    padding: 12px;
    text-align: center;
    min-height: 190px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
}
.gp-permis-slot img {
    max-width: 100%;
    max-height: 165px;
    border-radius: 8px;
    object-fit: contain;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
}
.gp-permis-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: center;
    margin-top: 10px;
}
.gp-cam-box {
    display: none;
    background: #0f172a;
    border-radius: 12px;
    padding: 12px;
    margin-bottom: 14px;
    text-align: center;
}
.gp-cam-box video {
    width: 100%;
    max-width: 480px;
    border-radius: 8px;
    background: #000;
}
</style>

<div class="gp-permis-card" id="gpPermisWidget" data-mode="<?php echo htmlspecialchars($__mode); ?>" data-client-id="<?php echo $__cid; ?>">
    <div class="gp-permis-head">
        <div class="gp-permis-title">
            <i class="fa fa-id-card" style="color:#1d4ed8;"></i>
            <span>Permis de Conduire — Scan Caméra, Import &amp; Export</span>
            <span class="gp-permis-badge" id="gpPermisStatusBadge">
                <?php echo ($__recto || $__verso) ? 'Scanné' : 'Prêt au scan'; ?>
            </span>
        </div>
        <div class="d-flex flex-wrap" style="gap:6px;">
            <button type="button" class="btn btn-sm btn-primary" onclick="gpPermisStartCam('recto')">
                <i class="fa fa-camera"></i> Scanner Recto (Caméra)
            </button>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="gpPermisStartCam('verso')">
                <i class="fa fa-camera"></i> Scanner Verso
            </button>
            <button type="button" class="btn btn-sm btn-info" id="gpPermisOcrBtn" onclick="gpPermisRunOCR()">
                <i class="fa fa-magic"></i> Lecture Auto (OCR)
            </button>
            <?php if ($__mode === 'detail' && $__cid > 0): ?>
                <a class="btn btn-sm btn-success" href="api/permis.php?action=export_client&format=zip&client_id=<?php echo $__cid; ?>">
                    <i class="fa fa-file-archive-o"></i> Exporter ZIP
                </a>
                <a class="btn btn-sm btn-outline-secondary" href="api/permis.php?action=export_client&format=json&client_id=<?php echo $__cid; ?>">
                    <i class="fa fa-download"></i> JSON
                </a>
                <a class="btn btn-sm btn-outline-secondary" href="api/permis.php?action=export_client&format=csv&client_id=<?php echo $__cid; ?>">
                    <i class="fa fa-table"></i> CSV
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div id="gpPermisAlert" style="display:none;" class="alert alert-info py-2 px-3 mb-2"></div>

    <!-- Live Camera Box -->
    <div class="gp-cam-box" id="gpCamBox">
        <div class="text-white mb-2" style="font-size:13px;">
            Cadrez le <strong id="gpCamSideLabel">RECTO</strong> du permis de conduire puis cliquez sur <strong>Capturer</strong>
        </div>
        <video id="gpCamVideo" autoplay playsinline></video>
        <canvas id="gpCamCanvas" style="display:none;"></canvas>
        <div class="mt-2 d-flex justify-content-center" style="gap:8px;">
            <button type="button" class="btn btn-sm btn-success" onclick="gpPermisCapture()">
                <i class="fa fa-check-circle"></i> Capturer Photo
            </button>
            <button type="button" class="btn btn-sm btn-danger" onclick="gpPermisStopCam()">
                <i class="fa fa-times"></i> Fermer Caméra
            </button>
        </div>
    </div>

    <div class="row">
        <!-- RECTO -->
        <div class="col-md-6 mb-2">
            <div class="gp-permis-slot">
                <div class="text-muted mb-1" style="font-size:12px;font-weight:700;letter-spacing:.4px;">PERMIS — RECTO</div>
                <div id="gpRectoPreview">
                    <?php if ($__recto): ?>
                        <a href="<?php echo htmlspecialchars($__recto); ?>" target="_blank">
                            <img src="<?php echo htmlspecialchars($__recto); ?>" alt="Permis Recto">
                        </a>
                    <?php else: ?>
                        <div class="text-muted py-4" style="font-size:13px;">
                            <i class="fa fa-id-card-o fa-2x mb-2 d-block" style="color:#94a3b8;"></i>
                            Aucun scan recto
                        </div>
                    <?php endif; ?>
                </div>
                <div class="gp-permis-actions">
                    <label class="btn btn-xs btn-outline-primary mb-0" style="cursor:pointer;">
                        <i class="fa fa-upload"></i> Importer Recto
                        <input type="file" name="permis_recto_file" id="gpRectoFile" accept="image/*,application/pdf" capture="environment" style="display:none;" onchange="gpPermisHandleFile(this,'recto')">
                    </label>
                    <?php if ($__mode === 'detail' && $__recto): ?>
                        <button type="button" class="btn btn-xs btn-outline-danger" onclick="gpPermisDelete('recto')">
                            <i class="fa fa-trash"></i>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- VERSO -->
        <div class="col-md-6 mb-2">
            <div class="gp-permis-slot">
                <div class="text-muted mb-1" style="font-size:12px;font-weight:700;letter-spacing:.4px;">PERMIS — VERSO</div>
                <div id="gpVersoPreview">
                    <?php if ($__verso): ?>
                        <a href="<?php echo htmlspecialchars($__verso); ?>" target="_blank">
                            <img src="<?php echo htmlspecialchars($__verso); ?>" alt="Permis Verso">
                        </a>
                    <?php else: ?>
                        <div class="text-muted py-4" style="font-size:13px;">
                            <i class="fa fa-id-card-o fa-2x mb-2 d-block" style="color:#94a3b8;"></i>
                            Aucun scan verso
                        </div>
                    <?php endif; ?>
                </div>
                <div class="gp-permis-actions">
                    <label class="btn btn-xs btn-outline-primary mb-0" style="cursor:pointer;">
                        <i class="fa fa-upload"></i> Importer Verso
                        <input type="file" name="permis_verso_file" id="gpVersoFile" accept="image/*,application/pdf" capture="environment" style="display:none;" onchange="gpPermisHandleFile(this,'verso')">
                    </label>
                    <?php if ($__mode === 'detail' && $__verso): ?>
                        <button type="button" class="btn btn-xs btn-outline-danger" onclick="gpPermisDelete('verso')">
                            <i class="fa fa-trash"></i>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if ($__mode === 'create'): ?>
        <input type="hidden" name="permis_recto_b64" id="gpRectoB64" value="">
        <input type="hidden" name="permis_verso_b64" id="gpVersoB64" value="">
        <input type="hidden" name="permis_ocr_text" id="gpOcrText" value="">
    <?php elseif ($__scannedAt): ?>
        <div class="text-muted mt-1" style="font-size:12px;">
            <i class="fa fa-clock-o"></i> Dernier scan / import : <strong><?php echo htmlspecialchars($__scannedAt); ?></strong>
        </div>
    <?php endif; ?>
</div>

<script>
(function(){
    var gpStream = null;
    var gpCamSide = 'recto';
    var gpRectoDataUrl = null;
    var gpVersoDataUrl = null;
    var widget = document.getElementById('gpPermisWidget');
    var mode = widget ? widget.getAttribute('data-mode') : 'create';
    var clientId = widget ? parseInt(widget.getAttribute('data-client-id') || '0', 10) : 0;

    function showMsg(text, cls) {
        var box = document.getElementById('gpPermisAlert');
        if (!box) return;
        box.className = 'alert alert-' + (cls || 'info') + ' py-2 px-3 mb-2';
        box.innerHTML = text;
        box.style.display = 'block';
    }

    function setPreview(side, dataUrl) {
        var el = document.getElementById(side === 'verso' ? 'gpVersoPreview' : 'gpRectoPreview');
        if (el) {
            el.innerHTML = '<img src="' + dataUrl + '" alt="Permis ' + side + '">';
        }
        if (side === 'verso') {
            gpVersoDataUrl = dataUrl;
            var hV = document.getElementById('gpVersoB64');
            if (hV) hV.value = dataUrl;
        } else {
            gpRectoDataUrl = dataUrl;
            var hR = document.getElementById('gpRectoB64');
            if (hR) hR.value = dataUrl;
        }
        var badge = document.getElementById('gpPermisStatusBadge');
        if (badge) badge.textContent = 'Scanné';
    }

    function uploadToServer(side, dataUrl, extra) {
        if (mode !== 'detail' || !clientId) return;
        showMsg('<i class="fa fa-spinner fa-spin"></i> Enregistrement du permis (' + side + ')...', 'info');
        var body = { client_id: clientId };
        body[side === 'verso' ? 'verso_base64' : 'recto_base64'] = dataUrl;
        if (extra && extra.ocr_text) body.ocr_text = extra.ocr_text;
        fetch('api/permis.php?action=upload', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        })
        .then(function(r){ return r.json(); })
        .then(function(res){
            if (res.ok) {
                showMsg('<i class="fa fa-check-circle"></i> ' + (res.message || 'Permis enregistré.'), 'success');
            } else {
                showMsg('<i class="fa fa-exclamation-triangle"></i> ' + (res.error || 'Erreur d\'enregistrement.'), 'danger');
            }
        })
        .catch(function(err){
            showMsg('Erreur réseau : ' + err.message, 'danger');
        });
    }

    window.gpPermisStartCam = function(side) {
        gpCamSide = side || 'recto';
        var lbl = document.getElementById('gpCamSideLabel');
        if (lbl) lbl.textContent = gpCamSide.toUpperCase();
        var camBox = document.getElementById('gpCamBox');
        var video = document.getElementById('gpCamVideo');
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showMsg('Caméra non disponible sur ce navigateur. Utilisez <strong>Importer Recto/Verso</strong> ou l\'application mobile.', 'warning');
            return;
        }
        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false })
            .then(function(stream){
                gpStream = stream;
                video.srcObject = stream;
                camBox.style.display = 'block';
            })
            .catch(function(err){
                showMsg('Accès caméra refusé ou indisponible : ' + err.message, 'warning');
            });
    };

    window.gpPermisStopCam = function() {
        if (gpStream) {
            gpStream.getTracks().forEach(function(t){ t.stop(); });
            gpStream = null;
        }
        var camBox = document.getElementById('gpCamBox');
        if (camBox) camBox.style.display = 'none';
    };

    window.gpPermisCapture = function() {
        var video = document.getElementById('gpCamVideo');
        var canvas = document.getElementById('gpCamCanvas');
        if (!video || !canvas) return;
        canvas.width = video.videoWidth || 960;
        canvas.height = video.videoHeight || 600;
        var ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        var dataUrl = canvas.toDataURL('image/jpeg', 0.88);
        setPreview(gpCamSide, dataUrl);
        window.gpPermisStopCam();
        if (mode === 'detail') {
            uploadToServer(gpCamSide, dataUrl);
        } else {
            showMsg('<i class="fa fa-check"></i> Photo ' + gpCamSide.toUpperCase() + ' capturée ! Vous pouvez lancer la <strong>Lecture Auto (OCR)</strong> ou enregistrer le client.', 'success');
        }
    };

    window.gpPermisHandleFile = function(input, side) {
        if (!input.files || !input.files[0]) return;
        var file = input.files[0];
        var reader = new FileReader();
        reader.onload = function(e) {
            var dataUrl = e.target.result;
            setPreview(side, dataUrl);
            if (mode === 'detail') {
                uploadToServer(side, dataUrl);
            } else {
                showMsg('<i class="fa fa-check"></i> Fichier ' + side.toUpperCase() + ' importé (' + file.name + ').', 'success');
            }
        };
        reader.readAsDataURL(file);
    };

    window.gpPermisDelete = function(side) {
        if (!confirm('Supprimer le scan ' + side + ' de ce client ?')) return;
        fetch('api/permis.php?action=delete_scan', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ client_id: clientId, side: side })
        })
        .then(function(r){ return r.json(); })
        .then(function(res){
            if (res.ok) window.location.reload();
            else showMsg(res.error || 'Erreur suppression', 'danger');
        });
    };

    function parsePermisText(text) {
        var clean = (text || '').replace(/\r/g, '\n');
        var found = {};
        // Moroccan Permis pattern e.g. 05/123456 or 12/345678
        var mPermis = clean.match(/\b\d{2}\s*[\/\-]\s*\d{5,7}\b/);
        if (mPermis) found.permis = mPermis[0].replace(/\s+/g, '');
        // Moroccan CIN pattern e.g. AB123456 or K123456
        var mCin = clean.match(/\b[A-Z]{1,2}\d{5,6}\b/);
        if (mCin) found.cin = mCin[0];
        // Date pattern DD/MM/YYYY or DD.MM.YYYY
        var mDates = clean.match(/\b(\d{2})[\/\.\-](\d{2})[\/\.\-](\d{4})\b/g);
        if (mDates && mDates.length > 0) {
            var p = mDates[0].split(/[\/\.\-]/);
            found.date_naissance = p[2] + '-' + p[1] + '-' + p[0];
        }
        return found;
    }

    window.gpPermisRunOCR = function() {
        var imgSrc = gpRectoDataUrl || (document.querySelector('#gpRectoPreview img') ? document.querySelector('#gpRectoPreview img').src : null);
        if (!imgSrc) {
            showMsg('Veuillez d\'abord scanner ou importer le <strong>Recto</strong> du permis.', 'warning');
            return;
        }
        showMsg('<i class="fa fa-spinner fa-spin"></i> Analyse OCR du permis en cours...', 'info');
        function runTesseract() {
            window.Tesseract.recognize(imgSrc, 'fra+eng')
                .then(function(res){
                    var txt = (res && res.data && res.data.text) ? res.data.text.trim() : '';
                    var hOcr = document.getElementById('gpOcrText');
                    if (hOcr) hOcr.value = txt;
                    var parsed = parsePermisText(txt);
                    var filled = [];
                    if (parsed.permis && document.querySelector('input[name="numpermis"]')) {
                        document.querySelector('input[name="numpermis"]').value = parsed.permis;
                        filled.push('N° Permis: ' + parsed.permis);
                    }
                    if (parsed.cin && document.querySelector('input[name="cin"]')) {
                        document.querySelector('input[name="cin"]').value = parsed.cin;
                        filled.push('CIN: ' + parsed.cin);
                    }
                    if (parsed.date_naissance && document.querySelector('input[name="dns"]')) {
                        document.querySelector('input[name="dns"]').value = parsed.date_naissance;
                        filled.push('Date naissance: ' + parsed.date_naissance);
                    }
                    if (filled.length > 0) {
                        showMsg('<i class="fa fa-magic"></i> Champs détectés et remplis : <strong>' + filled.join(' · ') + '</strong>', 'success');
                    } else {
                        showMsg('<i class="fa fa-info-circle"></i> OCR terminé. Vérifiez et complétez les champs manuellement si besoin.', 'info');
                    }
                })
                .catch(function(err){
                    showMsg('OCR indisponible : ' + err.message, 'warning');
                });
        }
        if (window.Tesseract) {
            runTesseract();
        } else {
            var s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js';
            s.onload = runTesseract;
            s.onerror = function(){ showMsg('Impossible de charger Tesseract OCR (hors-ligne). Vous pouvez quand même enregistrer les photos du permis.', 'warning'); };
            document.head.appendChild(s);
        }
    };
})();
</script>
