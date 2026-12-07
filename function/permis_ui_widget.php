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
            showMsg('<i class="fa fa-check"></i> Photo ' + gpCamSide.toUpperCase() + ' capturée ! Extraction automatique en cours...', 'info');
            window.gpPermisRunOCR();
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
                showMsg('<i class="fa fa-check"></i> Fichier ' + side.toUpperCase() + ' importé (' + file.name + '). Extraction automatique en cours...', 'info');
                window.gpPermisRunOCR();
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

    function parseMoroccanPermis(rectoText, versoText) {
        var rClean = (rectoText || '').replace(/\r/g, '\n');
        var vClean = (versoText || '').replace(/\r/g, '\n');
        var combined = rClean + '\n' + vClean;
        var found = {};

        // 1. Verso MRZ line (gold standard on Moroccan Permis: e.g. D1LMA47<054965210607ELQMACHE<3)
        var mrzCompact = vClean.replace(/\s+/g, '').toUpperCase();
        var mMrz = mrzCompact.match(/D1(?:LMA|MAR)(\d{2})[<\-\/]?(\d{5,7})(\d{2})(\d{2})(\d{2})([A-Z<]{2,25})/);
        if (mMrz) {
            found.numpermis = mMrz[1] + '/' + mMrz[2];
            var dd = mMrz[3], mm = mMrz[4], yy = parseInt(mMrz[5], 10);
            var yyyy = (yy <= 40 ? (2000 + yy) : (1900 + yy));
            if (parseInt(dd, 10) >= 1 && parseInt(dd, 10) <= 31 && parseInt(mm, 10) >= 1 && parseInt(mm, 10) <= 12) {
                found.permisdelev = yyyy + '-' + mm + '-' + dd;
            }
            var mrzNom = mMrz[6].replace(/<+/g, ' ').replace(/\d+$/g, '').trim();
            if (mrzNom.length >= 2) found.nom = mrzNom;
            found.nationalite = 'Marocaine';
            found.pays = 'Maroc';
        }

        // 2. Detect Moroccan card -> default nationalite / pays
        if (/ROYAUME\s+DU\s+MAROC|PERMIS\s+DE\s+CONDUIRE|D1LMA|D1MAR/i.test(combined)) {
            if (!found.nationalite) found.nationalite = 'Marocaine';
            if (!found.pays) found.pays = 'Maroc';
        }

        // 3. Moroccan Permis N° (e.g. 47/054965)
        if (!found.numpermis) {
            var mPermis = combined.match(/\b(\d{2})\s*[\/\-]\s*(\d{5,7})\b/);
            if (mPermis) found.numpermis = mPermis[1] + '/' + mPermis[2];
        }

        // 4. Moroccan CIN (e.g. X291532, AB123456)
        var mCin = combined.match(/\b([A-Z]{1,2})\s*(\d{5,6})\b/);
        if (mCin) found.cin = mCin[1] + mCin[2];

        // 5. Extract all DD/MM/YYYY dates from Recto first, then Verso
        function extractIsoDates(txt) {
            var list = [];
            var m = txt.match(/\b(\d{2})[\/\.\-](\d{2})[\/\.\-](\d{4})\b/g) || [];
            m.forEach(function(d) {
                var p = d.split(/[\/\.\-]/);
                var yr = parseInt(p[2], 10), mo = parseInt(p[1], 10), dy = parseInt(p[0], 10);
                if (yr >= 1930 && yr <= 2045 && mo >= 1 && mo <= 12 && dy >= 1 && dy <= 31) {
                    var iso = p[2] + '-' + p[1] + '-' + p[0];
                    if (list.indexOf(iso) === -1) list.push(iso);
                }
            });
            return list;
        }
        var rDates = extractIsoDates(rClean);
        var vDates = extractIsoDates(vClean);
        var allDates = rDates.concat(vDates.filter(function(d){ return rDates.indexOf(d) === -1; })).sort();

        if (rDates.length > 0) {
            var rSorted = rDates.slice().sort();
            // Earliest date on Recto is Date de naissance (dns)
            if (parseInt(rSorted[0].slice(0, 4), 10) <= 2012) {
                found.dns = rSorted[0];
            }
            // Second date on Recto (after birth date, <= current year) is Délivré le (permisdelev)
            if (!found.permisdelev && rSorted.length > 1) {
                for (var di = 1; di < rSorted.length; di++) {
                    var yv = parseInt(rSorted[di].slice(0, 4), 10);
                    if (yv >= 1970 && yv <= new Date().getFullYear()) {
                        found.permisdelev = rSorted[di];
                        break;
                    }
                }
            }
        } else if (allDates.length > 0) {
            if (!found.dns) found.dns = allDates[0];
            if (!found.permisdelev && allDates.length > 1) found.permisdelev = allDates[1];
        }

        // 6. Moroccan cities dictionary (Lieu de naissance on Recto)
        var cities = [
            'CASABLANCA','RABAT','SALE','MARRAKECH','TANGER','FES','MEKNES','AGADIR','OUJDA',
            'KENITRA','TETOUAN','MOHAMMEDIA','EL JADIDA','SAFI','NADOR','BENI MELLAL','KHOURIBGA',
            'SETTAT','BERRECHID','TAZA','LARACHE','KHEMISSET','OUARZAZATE','ERRACHIDIA','LAAYOUNE',
            'DAKHLA','ESSAOUIRA','AL HOCEIMA','BERKANE','GUELMIM','TIZNIT','TAROUDANT','TEMARA',
            'SKHIRAT','BENSLIMANE','INEZGANE','AIT MELLOUL','MIDELT','AZROU','IFRANE','CHEFCHAOUEN'
        ];
        var upperRecto = rClean.toUpperCase();
        for (var ci = 0; ci < cities.length; ci++) {
            if (upperRecto.indexOf(cities[ci]) !== -1) {
                found.ville_client = cities[ci];
                break;
            }
        }

        // 7. Positional extraction of Prénom (above Nom) & Nom (above Date de naissance) on Moroccan Permis Recto
        var ignoreRe = /ROYAUME|MAROC|PERMIS|CONDUIRE|PRENOM|NOM|DATE|NAISSANCE|LIEU|DELIVRE|VALABLE|CATEGORIE|SIGNATURE|CIN|KINGDOM|MOROCCO/i;
        var lines = rClean.split('\n').map(function(l){ return l.trim(); }).filter(Boolean);

        // Explicit label match first (if OCR read labels cleanly)
        for (var i = 0; i < lines.length; i++) {
            var mPre = lines[i].match(/(?:Pr[eé]nom|Given\s*name)\s*[:\.\-]?\s*([A-ZÀ-Ÿ][A-Za-zÀ-ÿ\-\s]{1,28})/i);
            if (mPre && !found.prenom && !ignoreRe.test(mPre[1])) found.prenom = mPre[1].trim();
            var mNom = lines[i].match(/\b(?:Nom|Surname)\s*[:\.\-]?\s*([A-ZÀ-Ÿ][A-Za-zÀ-ÿ\-\s]{1,32})/i);
            if (mNom && !found.nom && !ignoreRe.test(mNom[1])) found.nom = mNom[1].trim().toUpperCase();
        }

        // Positional fallback: find the line with birth date, then look at clean uppercase Latin name lines right above it
        if (!found.prenom || !found.nom) {
            var dobLineIdx = -1;
            for (var li = 0; li < lines.length; li++) {
                if (/\b\d{2}[\/\.\-]\d{2}[\/\.\-]\d{4}\b/.test(lines[li])) {
                    dobLineIdx = li;
                    break;
                }
            }
            var searchEnd = dobLineIdx > 0 ? dobLineIdx : lines.length;
            var nameCandidates = [];
            for (var k = 0; k < searchEnd; k++) {
                // Keep only Latin letters & spaces/hyphens (strips Arabic OCR noise)
                var latin = lines[k].replace(/[^A-Za-zÀ-ÿ\-\s]/g, ' ').replace(/\s+/g, ' ').trim();
                if (latin.length < 2 || latin.length > 32) continue;
                if (ignoreRe.test(latin)) continue;
                if (found.ville_client && latin.toUpperCase() === found.ville_client) continue;
                // Must be mostly uppercase words (Moroccan Permis prints PRENOM and NOM in ALL CAPS)
                if (/^[A-ZÀ-Ÿ][A-ZÀ-Ÿ\-\s]{1,30}$/.test(latin)) {
                    nameCandidates.push(latin);
                }
            }
            // On Moroccan Permis Recto: Prénom is printed ABOVE Nom (e.g. [ASMAA, EL QMACHE])
            if (nameCandidates.length >= 2) {
                if (!found.prenom) found.prenom = nameCandidates[nameCandidates.length - 2];
                if (!found.nom)    found.nom    = nameCandidates[nameCandidates.length - 1];
            } else if (nameCandidates.length === 1) {
                if (!found.nom) found.nom = nameCandidates[0];
                else if (!found.prenom && nameCandidates[0].replace(/\s+/g,'') !== found.nom.replace(/\s+/g,'')) {
                    found.prenom = nameCandidates[0];
                }
            }
        }

        // Format Prénom nicely (Title Case) and Nom in UPPERCASE
        if (found.nom) found.nom = found.nom.toUpperCase();
        if (found.prenom) {
            found.prenom = found.prenom.toLowerCase().replace(/(?:^|\s|-)\S/g, function(c){ return c.toUpperCase(); });
        }

        return found;
    }

    function applyExtractedFields(fields) {
        if (!fields || typeof fields !== 'object') return [];
        var filled = [];
        var map = [
            ['nom',          'input[name="nom"]',          'Nom'],
            ['prenom',       'input[name="prenom"]',       'Prénom'],
            ['numpermis',    'input[name="numpermis"]',    'N° Permis'],
            ['permisdelev',  'input[name="permisdelev"]',  'Permis délivré'],
            ['cin',          'input[name="cin"]',          'CIN'],
            ['dns',          'input[name="dns"]',          'Date naissance'],
            ['ville_client', 'input[name="ville_client"]', 'Ville'],
            ['adresse',      'input[name="adresse"]',      'Adresse']
        ];
        map.forEach(function(item) {
            var key = item[0], sel = item[1], label = item[2];
            var val = fields[key] ? String(fields[key]).trim() : '';
            if (!val) return;
            var el = document.querySelector(sel);
            if (el) {
                el.value = val;
                el.dispatchEvent(new Event('change', { bubbles: true }));
                filled.push(label + ': ' + val);
            }
        });

        // Select fields (sexe, nationalite, pays)
        [['sexe', 'Sexe'], ['nationalite', 'Nationalité'], ['pays', 'Pays']].forEach(function(pair) {
            var selName = pair[0], lbl = pair[1];
            var val = fields[selName] ? String(fields[selName]).trim() : '';
            if (!val) return;
            var el = document.querySelector('select[name="' + selName + '"]');
            if (el) {
                for (var i = 0; i < el.options.length; i++) {
                    if (el.options[i].value.toLowerCase() === val.toLowerCase() || el.options[i].text.toLowerCase() === val.toLowerCase()) {
                        el.value = el.options[i].value;
                        el.dispatchEvent(new Event('change', { bubbles: true }));
                        if (window.jQuery && window.jQuery.fn && typeof window.jQuery.fn.selectpicker === 'function') {
                            window.jQuery(el).selectpicker('refresh');
                        }
                        filled.push(lbl + ': ' + el.options[i].value);
                        break;
                    }
                }
            }
        });

        if (fields.raw_text) {
            var hOcr = document.getElementById('gpOcrText');
            if (hOcr) hOcr.value = fields.raw_text;
        }
        return filled;
    }

    function preprocessImageForOcr(src) {
        return new Promise(function(resolve) {
            if (!src) return resolve(null);
            var img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = function() {
                try {
                    var scale = Math.min(2.0, Math.max(1.0, 1400 / Math.max(img.naturalWidth || 1, img.naturalHeight || 1)));
                    var c = document.createElement('canvas');
                    c.width = Math.round(img.naturalWidth * scale);
                    c.height = Math.round(img.naturalHeight * scale);
                    var ctx = c.getContext('2d');
                    ctx.filter = 'grayscale(100%) contrast(145%) brightness(105%)';
                    ctx.drawImage(img, 0, 0, c.width, c.height);
                    resolve(c.toDataURL('image/png'));
                } catch (e) {
                    resolve(src);
                }
            };
            img.onerror = function() { resolve(src); };
            img.src = src;
        });
    }

    window.gpPermisRunOCR = function() {
        var imgSrc = gpRectoDataUrl || (document.querySelector('#gpRectoPreview img') ? document.querySelector('#gpRectoPreview img').src : null);
        var versoSrc = gpVersoDataUrl || (document.querySelector('#gpVersoPreview img') ? document.querySelector('#gpVersoPreview img').src : null);
        if (!imgSrc && !versoSrc) {
            showMsg('Veuillez d\'abord scanner ou importer le <strong>Recto</strong> (et idéalement le <strong>Verso</strong>) du permis.', 'warning');
            return;
        }
        showMsg('<i class="fa fa-spinner fa-spin"></i> Lecture automatique du permis (Recto + Verso) en cours...', 'info');

        function runTesseractFallback() {
            function execTess() {
                Promise.all([
                    imgSrc ? preprocessImageForOcr(imgSrc).then(function(p){ return window.Tesseract.recognize(p, 'fra+eng'); }) : Promise.resolve(null),
                    versoSrc ? preprocessImageForOcr(versoSrc).then(function(p){ return window.Tesseract.recognize(p, 'eng'); }) : Promise.resolve(null)
                ]).then(function(results) {
                    var rTxt = (results[0] && results[0].data && results[0].data.text) ? results[0].data.text.trim() : '';
                    var vTxt = (results[1] && results[1].data && results[1].data.text) ? results[1].data.text.trim() : '';
                    var parsed = parseMoroccanPermis(rTxt, vTxt);
                    parsed.raw_text = (rTxt + '\n--- VERSO ---\n' + vTxt).trim();
                    var filled = applyExtractedFields(parsed);
                    if (filled.length > 0) {
                        showMsg('<i class="fa fa-magic"></i> Champs détectés et remplis : <strong>' + filled.join(' · ') + '</strong>', 'success');
                    } else {
                        showMsg('<i class="fa fa-info-circle"></i> OCR terminé. Vérifiez et complétez les champs manuellement si besoin.', 'info');
                    }
                }).catch(function(err) {
                    showMsg('OCR indisponible : ' + err.message, 'warning');
                });
            }
            if (window.Tesseract) {
                execTess();
            } else {
                var s = document.createElement('script');
                s.src = 'https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js';
                s.onload = execTess;
                s.onerror = function(){ showMsg('Impossible de charger Tesseract OCR (hors-ligne). Vous pouvez quand même enregistrer les photos du permis.', 'warning'); };
                document.head.appendChild(s);
            }
        }

        // 1. Try fast server-side Gemini Vision OCR first (reads Recto + Verso with ~99% accuracy when GEMINI_API_KEY is in .env)
        if ((imgSrc && imgSrc.indexOf('data:image/') === 0) || (versoSrc && versoSrc.indexOf('data:image/') === 0)) {
            fetch('api/permis.php?action=ocr_extract', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'same-origin',
                body: JSON.stringify({
                    recto_base64: (imgSrc && imgSrc.indexOf('data:image/') === 0) ? imgSrc : '',
                    verso_base64: (versoSrc && versoSrc.indexOf('data:image/') === 0) ? versoSrc : ''
                })
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
                if (res && res.ok && res.ai_used && res.fields) {
                    var filled = applyExtractedFields(res.fields);
                    if (filled.length > 0) {
                        showMsg('<i class="fa fa-wand-magic-sparkles"></i> Permis lu par IA et rempli : <strong>' + filled.join(' · ') + '</strong>', 'success');
                        return;
                    }
                }
                runTesseractFallback();
            })
            .catch(function(){ runTesseractFallback(); });
        } else {
            runTesseractFallback();
        }
    };
})();
</script>
