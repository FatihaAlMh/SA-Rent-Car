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
    <style>
        .cgl-template-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 12px;
            border: 1px solid var(--gp-border);
            background: var(--gp-surface-2);
            color: var(--gp-text);
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.16s ease;
        }
        .cgl-template-pill:hover {
            border-color: var(--gp-primary);
        }
        .cgl-template-pill.is-selected {
            border-color: var(--gp-primary);
            background: rgba(201, 156, 201, 0.16);
            box-shadow: 0 0 0 2px rgba(201, 156, 201, 0.22);
        }
        .cgl-badge-active {
            font-size: 0.68rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.18);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.35);
        }
        .cgl-article-card {
            background: var(--gp-surface-2);
            border: 1px solid var(--gp-border);
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            transition: border-color 0.15s ease;
        }
        .cgl-article-card:focus-within {
            border-color: var(--gp-primary);
        }
        .cgl-var-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            border: 1px dashed var(--gp-border);
            background: var(--gp-surface-2);
            color: var(--gp-text);
            font-size: 0.74rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            cursor: pointer;
            transition: all 0.14s ease;
        }
        .cgl-var-chip:hover {
            border-color: var(--gp-primary);
            color: var(--gp-primary);
        }
        .cgl-preview-shell {
            position: sticky;
            top: 86px;
        }
        .cgl-a4-sheet {
            background: #ffffff;
            color: #111827;
            border-radius: 10px;
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.35);
            padding: 24px 26px;
            min-height: 680px;
            max-height: 78vh;
            overflow-y: auto;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
            line-height: 1.42;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }
        .cgl-a4-title {
            text-align: center;
            font-weight: 800;
            text-decoration: underline;
            letter-spacing: 0.4px;
            margin: 4px 0 8px;
            font-size: 1.25em;
        }
        .cgl-a4-intro {
            font-style: italic;
            text-align: justify;
            margin-bottom: 12px;
            color: #1f2937;
        }
        .cgl-a4-grid.two_col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 18px;
        }
        .cgl-a4-grid.one_col {
            display: block;
        }
        .cgl-a4-art {
            margin-bottom: 10px;
            break-inside: avoid;
        }
        .cgl-a4-art-title {
            font-weight: 800;
            text-decoration: underline;
            margin-bottom: 3px;
        }
        .cgl-a4-art-body {
            text-align: justify;
            white-space: pre-line;
            color: #1f2937;
        }
        .cgl-a4-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 8px;
            margin-bottom: 10px;
            border-bottom: 2px solid #1f2937;
            font-size: 0.9em;
        }
        .cgl-a4-footer {
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px solid #d1d5db;
            font-size: 0.92em;
        }
        .cgl-a4-sig-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 10px;
        }
        .cgl-a4-sig-box {
            border: 1px solid #9ca3af;
            border-radius: 4px;
            padding: 6px 8px 28px;
            text-align: center;
            font-weight: 600;
            color: #374151;
        }
        @media (max-width: 991px) {
            .cgl-preview-shell { position: static; }
            .cgl-a4-grid.two_col { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php include(__DIR__ . '/function/header.php'); ?>
    <div class="container-fluid">
        <?php include(__DIR__ . '/function/menu.php'); ?>
        <div class="main-container">
            <?php
            require_once __DIR__ . '/function/cgl.php';
            if (!gp_can_any(['parametre', 'contrat']) && !gp_is_super_admin()) {
                echo '<script>window.location.href = "error2.php";</script>';
                exit;
            }
            $tid         = gp_tenant_id();
            $templates   = gp_list_cgl_templates($conn, $tid);
            $companyVars = gp_get_tenant_company_vars($conn, $tid);
            $defaultArts = gp_default_cgl_articles();
            $csrfToken   = gp_csrf_token();
            ?>

            <div class="page-header mb-3 d-flex flex-wrap justify-content-between align-items-center" style="gap:12px;">
                <div>
                    <h4 class="mb-1" style="font-weight:800;">
                        <i class="fa-solid fa-file-contract mr-2" style="color:var(--gp-primary);"></i>Conditions Générales de Location
                    </h4>
                    <div class="text-muted" style="font-size:0.84rem;">
                        Créez, modifiez et personnalisez vos modèles de conditions générales imprimées au verso de vos contrats PDF.
                    </div>
                </div>
                <div class="d-flex flex-wrap" style="gap:8px;">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" id="btnNewTemplate">
                        <i class="fa-solid fa-plus mr-1"></i> Nouveau modèle
                    </button>
                    <a href="pdf/examples/preview_cgl.php" target="_blank" id="btnPreviewPdf" class="btn btn-primary btn-sm px-3">
                        <i class="fa-solid fa-file-pdf mr-1"></i> Aperçu PDF (A4)
                    </a>
                </div>
            </div>

            <!-- Feedback banner -->
            <div id="cglFeedback" class="alert d-none mb-3"></div>

            <!-- Template Switcher Bar -->
            <div class="card mb-3">
                <div class="card-body py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap:10px;">
                        <div class="d-flex flex-wrap align-items-center" id="templateBar" style="gap:8px;"></div>
                        <div class="d-flex flex-wrap" style="gap:6px;">
                            <button type="button" class="btn btn-sm btn-outline-success" id="btnActivateTemplate" title="Définir comme modèle actif pour les contrats PDF">
                                <i class="fa-solid fa-check-circle mr-1"></i> Activer pour PDF
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnDuplicateTemplate" title="Dupliquer ce modèle">
                                <i class="fa-regular fa-copy mr-1"></i> Dupliquer
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="btnDeleteTemplate" title="Supprimer ce modèle">
                                <i class="fa-regular fa-trash-can mr-1"></i> Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row gutters">
                <!-- LEFT: Editor & Personalization -->
                <div class="col-xl-7 col-lg-7 mb-4">
                    <form id="cglForm">
                        <input type="hidden" name="_csrf" value="<?php echo e($csrfToken); ?>">
                        <input type="hidden" name="id" id="cglId" value="0">

                        <!-- Card 1: Identity & Personalization -->
                        <div class="card mb-3">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="card-title mb-0"><i class="fa-solid fa-sliders mr-2" style="color:var(--gp-primary);"></i>Identité &amp; Mise en page</div>
                                <span id="editingModeBadge" class="badge badge-secondary">Édition</span>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Nom du modèle *</label>
                                        <input type="text" class="form-control" id="cglTemplateName" name="template_name" placeholder="Ex: Standard Location, Longue Durée..." required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Mode d'impression sur contrat PDF</label>
                                        <select class="custom-select" id="cglRenderSource" name="render_source">
                                            <option value="custom">Modèle personnalisé (Éditeur ci-dessous)</option>
                                            <option value="image">Image statique (Fichier Paramètres)</option>
                                            <option value="disabled">Ne pas imprimer de page CGL</option>
                                        </select>
                                    </div>
                                </div>

                                <div id="customConfigFields">
                                    <div class="form-group">
                                        <label>Titre du document *</label>
                                        <input type="text" class="form-control" id="cglTitle" name="title" placeholder="CONDITIONS GÉNÉRALES DE LOCATION" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Paragraphe d'introduction</label>
                                        <textarea class="form-control" id="cglIntro" name="intro_text" rows="2" placeholder="Le présent contrat engage {{COMPANY_NAME}}..."></textarea>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>Disposition A4</label>
                                            <select class="custom-select" id="cglLayout" name="layout_mode">
                                                <option value="two_col">2 colonnes (Classique A4)</option>
                                                <option value="one_col">1 colonne (Aéré)</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Taille de police</label>
                                            <select class="custom-select" id="cglFontSize" name="font_size">
                                                <option value="7">7 pt (Compact)</option>
                                                <option value="8">8 pt (Standard A4)</option>
                                                <option value="9">9 pt (Confort)</option>
                                                <option value="10">10 pt (Grand)</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Couleur d'accentuation</label>
                                            <div class="d-flex align-items-center" style="gap:8px;">
                                                <input type="color" id="cglAccent" name="accent_color" value="#1f2937" style="width:42px;height:36px;border:none;background:transparent;cursor:pointer;">
                                                <input type="text" id="cglAccentHex" class="form-control form-control-sm" value="#1f2937" readonly>
                                            </div>
                                            <div class="mt-2 d-flex" style="gap:6px;">
                                                <?php foreach (['#1f2937', '#6d28d9', '#8b5cf6', '#0f766e', '#991b1b', '#1e3a8a'] as $sw): ?>
                                                    <button type="button" class="js-cgl-swatch" data-color="<?php echo $sw; ?>" style="width:20px;height:20px;border-radius:50%;border:2px solid rgba(255,255,255,0.25);background:<?php echo $sw; ?>;cursor:pointer;"></button>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row mt-1">
                                        <div class="form-group col-md-4">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="cglShowHeader" name="show_company_header" value="1" checked>
                                                <label class="custom-control-label" for="cglShowHeader">En-tête entreprise (Logo)</label>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="cglShowSig" name="show_signature_box" value="1" checked>
                                                <label class="custom-control-label" for="cglShowSig">Zone « Lu et approuvé »</label>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="cglSetActive" name="set_active" value="1" checked>
                                                <label class="custom-control-label" for="cglSetActive">Modèle actif sur PDF</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mb-1">
                                        <label>Note de pied de page</label>
                                        <input type="text" class="form-control" id="cglFooterNote" name="footer_note" placeholder="Lu et approuvé par le locataire — Fait à {{COMPANY_CITY}}">
                                    </div>

                                    <!-- Dynamic Variables Helper -->
                                    <div class="mt-3 pt-2" style="border-top:1px solid var(--gp-border);">
                                        <div class="text-muted mb-2" style="font-size:0.76rem;">
                                            <i class="fa-solid fa-wand-magic-sparkles mr-1" style="color:var(--gp-primary);"></i>
                                            Variables dynamiques (cliquez pour insérer dans le champ actif — remplacées automatiquement par vos infos d'agence) :
                                        </div>
                                        <div class="d-flex flex-wrap" style="gap:6px;">
                                            <?php
                                            $varsHelp = [
                                                '{{COMPANY_NAME}}'    => 'Nom société',
                                                '{{COMPANY_CITY}}'    => 'Ville',
                                                '{{COMPANY_ADDRESS}}' => 'Adresse',
                                                '{{COMPANY_PHONE}}'   => 'Téléphone',
                                                '{{COMPANY_EMAIL}}'   => 'Email',
                                                '{{CURRENCY}}'        => 'Devise',
                                            ];
                                            foreach ($varsHelp as $token => $label):
                                            ?>
                                                <button type="button" class="cgl-var-chip js-insert-var" data-var="<?php echo e($token); ?>" title="Insérer <?php echo e($label); ?>">
                                                    <span><?php echo e($token); ?></span>
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Articles Builder -->
                        <div class="card mb-3" id="articlesBuilderCard">
                            <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap:8px;">
                                <div class="card-title mb-0">
                                    <i class="fa-solid fa-list-ol mr-2" style="color:var(--gp-primary);"></i>Articles &amp; Clauses
                                    <span class="badge badge-secondary ml-1" id="articlesCountBadge">0</span>
                                </div>
                                <div class="d-flex" style="gap:6px;">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="btnResetDefaultArticles" title="Charger les 8 articles standards">
                                        <i class="fa-solid fa-rotate-left mr-1"></i> Charger modèle par défaut
                                    </button>
                                    <button type="button" class="btn btn-sm btn-primary" id="btnAddArticle">
                                        <i class="fa-solid fa-plus mr-1"></i> Ajouter un article
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="articlesList"></div>
                            </div>
                        </div>

                        <!-- Save Action Bar -->
                        <div class="d-flex justify-content-end" style="gap:10px;">
                            <button type="submit" class="btn btn-primary px-4" id="btnSaveCgl">
                                <i class="fa-solid fa-floppy-disk mr-1"></i> Enregistrer les Conditions Générales
                            </button>
                        </div>
                    </form>
                </div>

                <!-- RIGHT: Live A4 Paper Preview -->
                <div class="col-xl-5 col-lg-5 mb-4">
                    <div class="cgl-preview-shell">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span style="font-size:0.82rem; font-weight:700; color:var(--gp-text-muted); text-transform:uppercase; letter-spacing:0.5px;">
                                <i class="fa-regular fa-eye mr-1" style="color:var(--gp-primary);"></i> Aperçu A4 en direct
                            </span>
                            <span class="text-muted" style="font-size:0.75rem;">Identique au verso du contrat PDF</span>
                        </div>
                        <div class="cgl-a4-sheet" id="cglPreviewSheet"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/moment.js"></script>
    <script src="js/main.js"></script>
    <script>
    (function () {
        var templates = <?php echo json_encode($templates, JSON_UNESCAPED_UNICODE); ?>;
        var companyVars = <?php echo json_encode($companyVars, JSON_UNESCAPED_UNICODE); ?>;
        var defaultArticles = <?php echo json_encode($defaultArticles, JSON_UNESCAPED_UNICODE); ?>;
        var csrfToken = <?php echo json_encode($csrfToken); ?>;

        var currentId = templates.length ? parseInt(templates[0].id, 10) : 0;
        var currentArticles = [];
        var lastFocusedInput = null;

        function escHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function resolvePlaceholders(text) {
            return String(text || '')
                .replace(/\{\{COMPANY_NAME\}\}/g, companyVars.company_name || 'GeoParc')
                .replace(/\{\{COMPANY_ADDRESS\}\}/g, companyVars.company_address || '')
                .replace(/\{\{COMPANY_CITY\}\}/g, companyVars.company_city || '')
                .replace(/\{\{COMPANY_COUNTRY\}\}/g, companyVars.company_country || 'Maroc')
                .replace(/\{\{COMPANY_PHONE\}\}/g, companyVars.company_phone || '')
                .replace(/\{\{COMPANY_EMAIL\}\}/g, companyVars.company_email || '')
                .replace(/\{\{CURRENCY\}\}/g, companyVars.currency || 'MAD');
        }

        function showFeedback(ok, msg) {
            var fb = document.getElementById('cglFeedback');
            fb.className = 'alert ' + (ok ? 'alert-success' : 'alert-danger');
            fb.textContent = msg;
            fb.classList.remove('d-none');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function renderTemplateBar() {
            var bar = document.getElementById('templateBar');
            bar.innerHTML = '';
            templates.forEach(function (tpl) {
                var tid = parseInt(tpl.id, 10);
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'cgl-template-pill' + (tid === currentId ? ' is-selected' : '');
                btn.innerHTML = '<i class="fa-regular fa-file-lines"></i><span>' + escHtml(tpl.template_name) + '</span>' +
                    (parseInt(tpl.is_active, 10) === 1 ? '<span class="cgl-badge-active">Actif PDF</span>' : '');
                btn.addEventListener('click', function () {
                    loadTemplate(tid);
                });
                bar.appendChild(btn);
            });

            var hasSaved = currentId > 0;
            document.getElementById('btnActivateTemplate').disabled = !hasSaved;
            document.getElementById('btnDuplicateTemplate').disabled = !hasSaved;
            document.getElementById('btnDeleteTemplate').disabled = !hasSaved || templates.length <= 1;

            var pdfBtn = document.getElementById('btnPreviewPdf');
            pdfBtn.href = hasSaved ? ('pdf/examples/preview_cgl.php?id=' + encodeURIComponent(currentId)) : 'pdf/examples/preview_cgl.php';
        }

        function loadTemplate(id) {
            var tpl = templates.find(function (t) { return parseInt(t.id, 10) === parseInt(id, 10); });
            if (!tpl) return;
            currentId = parseInt(tpl.id, 10);
            document.getElementById('cglId').value = currentId;
            document.getElementById('cglTemplateName').value = tpl.template_name || '';
            document.getElementById('cglTitle').value = tpl.title || 'CONDITIONS GÉNÉRALES DE LOCATION';
            document.getElementById('cglIntro').value = tpl.intro_text || '';
            document.getElementById('cglFooterNote').value = tpl.footer_note || '';
            document.getElementById('cglLayout').value = tpl.layout_mode === 'one_col' ? 'one_col' : 'two_col';
            document.getElementById('cglFontSize').value = String(tpl.font_size || 8);
            var col = tpl.accent_color || '#1f2937';
            document.getElementById('cglAccent').value = col;
            document.getElementById('cglAccentHex').value = col;
            document.getElementById('cglShowHeader').checked = parseInt(tpl.show_company_header, 10) === 1;
            document.getElementById('cglShowSig').checked = parseInt(tpl.show_signature_box, 10) === 1;
            document.getElementById('cglRenderSource').value = tpl.render_source || 'custom';
            document.getElementById('cglSetActive').checked = parseInt(tpl.is_active, 10) === 1;
            document.getElementById('editingModeBadge').textContent = 'Modèle #' + currentId;

            currentArticles = Array.isArray(tpl.articles) ? tpl.articles.map(function (a) {
                return { title: a.title || '', body: a.body || '' };
            }) : [];

            toggleRenderSourceUI();
            renderTemplateBar();
            renderArticles();
            renderPreview();
        }

        function startNewTemplate() {
            currentId = 0;
            document.getElementById('cglId').value = '0';
            document.getElementById('cglTemplateName').value = 'Nouveau modèle ' + (templates.length + 1);
            document.getElementById('cglTitle').value = 'CONDITIONS GÉNÉRALES DE LOCATION';
            document.getElementById('cglIntro').value = "Le présent contrat a été établi et prend date comme indiqué au verso. Il engage {{COMPANY_NAME}} qui sera appelé « le loueur » et la personne, société ou compagnie par qui est signé ce contrat, qui sera dénommée « le locataire ».";
            document.getElementById('cglFooterNote').value = "Lu et approuvé par le locataire — Fait à {{COMPANY_CITY}}";
            document.getElementById('cglLayout').value = 'two_col';
            document.getElementById('cglFontSize').value = '8';
            document.getElementById('cglAccent').value = '#1f2937';
            document.getElementById('cglAccentHex').value = '#1f2937';
            document.getElementById('cglShowHeader').checked = true;
            document.getElementById('cglShowSig').checked = true;
            document.getElementById('cglRenderSource').value = 'custom';
            document.getElementById('cglSetActive').checked = true;
            document.getElementById('editingModeBadge').textContent = 'Nouveau modèle';

            currentArticles = defaultArticles.map(function (a) {
                return { title: a.title, body: a.body };
            });

            toggleRenderSourceUI();
            renderTemplateBar();
            renderArticles();
            renderPreview();
            document.getElementById('cglTemplateName').focus();
        }

        function toggleRenderSourceUI() {
            var src = document.getElementById('cglRenderSource').value;
            var isCustom = src === 'custom';
            document.getElementById('customConfigFields').style.display = isCustom ? '' : 'none';
            document.getElementById('articlesBuilderCard').style.display = isCustom ? '' : 'none';
        }

        function renderArticles() {
            var list = document.getElementById('articlesList');
            document.getElementById('articlesCountBadge').textContent = String(currentArticles.length);
            list.innerHTML = '';

            if (currentArticles.length === 0) {
                list.innerHTML = '<div class="text-center text-muted py-4">Aucun article. Cliquez sur « Ajouter un article » ou « Charger modèle par défaut ».</div>';
                return;
            }

            currentArticles.forEach(function (art, idx) {
                var card = document.createElement('div');
                card.className = 'cgl-article-card';
                card.innerHTML =
                    '<div class="d-flex justify-content-between align-items-center mb-2" style="gap:8px;">' +
                        '<span class="badge badge-dark" style="font-size:0.72rem;">#' + (idx + 1) + '</span>' +
                        '<input type="text" class="form-control form-control-sm js-art-title" value="' + escHtml(art.title) + '" placeholder="Ex: Art. ' + (idx + 1) + ' - TITRE DE LA CLAUSE">' +
                        '<div class="btn-group btn-group-sm">' +
                            '<button type="button" class="btn btn-outline-secondary js-art-up" title="Monter"' + (idx === 0 ? ' disabled' : '') + '><i class="fa-solid fa-arrow-up"></i></button>' +
                            '<button type="button" class="btn btn-outline-secondary js-art-down" title="Descendre"' + (idx === currentArticles.length - 1 ? ' disabled' : '') + '><i class="fa-solid fa-arrow-down"></i></button>' +
                            '<button type="button" class="btn btn-outline-danger js-art-del" title="Supprimer"><i class="fa-solid fa-xmark"></i></button>' +
                        '</div>' +
                    '</div>' +
                    '<textarea class="form-control form-control-sm js-art-body" rows="3" placeholder="Texte de la clause...">' + escHtml(art.body) + '</textarea>';

                var titleInp = card.querySelector('.js-art-title');
                var bodyInp  = card.querySelector('.js-art-body');

                titleInp.addEventListener('focus', function () { lastFocusedInput = titleInp; });
                bodyInp.addEventListener('focus', function () { lastFocusedInput = bodyInp; });

                titleInp.addEventListener('input', function () {
                    currentArticles[idx].title = titleInp.value;
                    renderPreview();
                });
                bodyInp.addEventListener('input', function () {
                    currentArticles[idx].body = bodyInp.value;
                    renderPreview();
                });

                card.querySelector('.js-art-up').addEventListener('click', function () {
                    if (idx <= 0) return;
                    var tmp = currentArticles[idx - 1];
                    currentArticles[idx - 1] = currentArticles[idx];
                    currentArticles[idx] = tmp;
                    renderArticles();
                    renderPreview();
                });
                card.querySelector('.js-art-down').addEventListener('click', function () {
                    if (idx >= currentArticles.length - 1) return;
                    var tmp = currentArticles[idx + 1];
                    currentArticles[idx + 1] = currentArticles[idx];
                    currentArticles[idx] = tmp;
                    renderArticles();
                    renderPreview();
                });
                card.querySelector('.js-art-del').addEventListener('click', function () {
                    currentArticles.splice(idx, 1);
                    renderArticles();
                    renderPreview();
                });

                list.appendChild(card);
            });
        }

        function renderPreview() {
            var sheet = document.getElementById('cglPreviewSheet');
            var src = document.getElementById('cglRenderSource').value;

            if (src === 'disabled') {
                sheet.innerHTML = '<div class="text-center text-muted py-5"><i class="fa-regular fa-eye-slash fa-2x mb-2 d-block"></i>L\'impression des Conditions Générales est désactivée pour ce modèle.</div>';
                return;
            }
            if (src === 'image') {
                if (companyVars.condition_img) {
                    sheet.innerHTML = '<img src="image/condition_contrat/' + escHtml(companyVars.condition_img) + '" style="width:100%; height:auto; display:block;" alt="Conditions générales">';
                } else {
                    sheet.innerHTML = '<div class="text-center text-muted py-5"><i class="fa-regular fa-image fa-2x mb-2 d-block"></i>Aucune image statique configurée dans Paramètres &gt; Modifier Compte.</div>';
                }
                return;
            }

            var title   = resolvePlaceholders(document.getElementById('cglTitle').value || 'CONDITIONS GÉNÉRALES DE LOCATION');
            var intro   = resolvePlaceholders(document.getElementById('cglIntro').value || '');
            var footer  = resolvePlaceholders(document.getElementById('cglFooterNote').value || '');
            var layout  = document.getElementById('cglLayout').value;
            var fsize   = parseInt(document.getElementById('cglFontSize').value, 10) || 8;
            var accent  = document.getElementById('cglAccent').value || '#1f2937';
            var showHdr = document.getElementById('cglShowHeader').checked;
            var showSig = document.getElementById('cglShowSig').checked;

            sheet.style.fontSize = (fsize + 2.5) + 'px';

            var html = '';
            if (showHdr) {
                var logoHtml = companyVars.logo
                    ? '<img src="image/logo/' + escHtml(companyVars.logo) + '" style="max-height:34px; max-width:110px; object-fit:contain;" alt="Logo">'
                    : '';
                html += '<div class="cgl-a4-header" style="border-bottom-color:' + escHtml(accent) + ';">' +
                    '<div><strong style="color:' + escHtml(accent) + '; font-size:1.1em;">' + escHtml(companyVars.company_name) + '</strong>' +
                    (companyVars.company_city ? '<div style="color:#4b5563; font-size:0.88em;">' + escHtml(companyVars.company_address ? companyVars.company_address + ' · ' : '') + escHtml(companyVars.company_city) + '</div>' : '') +
                    '</div>' +
                    '<div>' + logoHtml + '</div>' +
                '</div>';
            }

            html += '<div class="cgl-a4-title" style="color:' + escHtml(accent) + ';">' + escHtml(title) + '</div>';
            if (intro.trim() !== '') {
                html += '<div class="cgl-a4-intro">' + escHtml(intro) + '</div>';
            }

            html += '<div class="cgl-a4-grid ' + escHtml(layout) + '">';
            currentArticles.forEach(function (art) {
                html += '<div class="cgl-a4-art">' +
                    '<div class="cgl-a4-art-title" style="color:' + escHtml(accent) + ';">' + escHtml(resolvePlaceholders(art.title)) + '</div>' +
                    '<div class="cgl-a4-art-body">' + escHtml(resolvePlaceholders(art.body)) + '</div>' +
                '</div>';
            });
            html += '</div>';

            if (footer.trim() !== '' || showSig) {
                html += '<div class="cgl-a4-footer">';
                if (footer.trim() !== '') {
                    html += '<div style="text-align:center; font-style:italic; color:#374151;">' + escHtml(footer) + '</div>';
                }
                if (showSig) {
                    html += '<div class="cgl-a4-sig-row">' +
                        '<div class="cgl-a4-sig-box">Cachet &amp; Signature Agence</div>' +
                        '<div class="cgl-a4-sig-box">Signature Locataire (Lu et approuvé)</div>' +
                    '</div>';
                }
                html += '</div>';
            }

            sheet.innerHTML = html;
        }

        // Track focus for variable chip insertion
        ['cglTitle', 'cglIntro', 'cglFooterNote'].forEach(function (id) {
            var el = document.getElementById(id);
            el.addEventListener('focus', function () { lastFocusedInput = el; });
            el.addEventListener('input', renderPreview);
        });

        ['cglLayout', 'cglFontSize', 'cglShowHeader', 'cglShowSig'].forEach(function (id) {
            document.getElementById(id).addEventListener('change', renderPreview);
        });

        document.getElementById('cglRenderSource').addEventListener('change', function () {
            toggleRenderSourceUI();
            renderPreview();
        });

        document.getElementById('cglAccent').addEventListener('input', function () {
            document.getElementById('cglAccentHex').value = this.value;
            renderPreview();
        });

        document.querySelectorAll('.js-cgl-swatch').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var c = this.getAttribute('data-color');
                document.getElementById('cglAccent').value = c;
                document.getElementById('cglAccentHex').value = c;
                renderPreview();
            });
        });

        document.querySelectorAll('.js-insert-var').forEach(function (chip) {
            chip.addEventListener('click', function () {
                var token = this.getAttribute('data-var');
                var target = lastFocusedInput || document.getElementById('cglIntro');
                if (!target) return;
                var start = target.selectionStart || target.value.length;
                var end = target.selectionEnd || target.value.length;
                target.value = target.value.substring(0, start) + token + target.value.substring(end);
                target.focus();
                target.selectionStart = target.selectionEnd = start + token.length;
                target.dispatchEvent(new Event('input', { bubbles: true }));
            });
        });

        document.getElementById('btnAddArticle').addEventListener('click', function () {
            var nextNum = currentArticles.length + 1;
            currentArticles.push({
                title: 'Art. ' + nextNum + ' - NOUVELLE CLAUSE',
                body: ''
            });
            renderArticles();
            renderPreview();
            var cards = document.querySelectorAll('#articlesList .js-art-title');
            if (cards.length) cards[cards.length - 1].focus();
        });

        document.getElementById('btnResetDefaultArticles').addEventListener('click', function () {
            if (!confirm('Remplacer les articles actuels par les 8 articles standards de location ?')) return;
            currentArticles = defaultArticles.map(function (a) { return { title: a.title, body: a.body }; });
            renderArticles();
            renderPreview();
        });

        document.getElementById('btnNewTemplate').addEventListener('click', startNewTemplate);

        function postApi(params) {
            var body = new URLSearchParams(params);
            body.set('_csrf', csrfToken);
            return fetch('api/cgl.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: body.toString()
            }).then(function (r) { return r.json(); });
        }

        document.getElementById('cglForm').addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = document.getElementById('btnSaveCgl');
            btn.disabled = true;
            postApi({
                action: 'save',
                id: document.getElementById('cglId').value,
                template_name: document.getElementById('cglTemplateName').value,
                title: document.getElementById('cglTitle').value,
                intro_text: document.getElementById('cglIntro').value,
                footer_note: document.getElementById('cglFooterNote').value,
                layout_mode: document.getElementById('cglLayout').value,
                accent_color: document.getElementById('cglAccent').value,
                font_size: document.getElementById('cglFontSize').value,
                show_company_header: document.getElementById('cglShowHeader').checked ? '1' : '0',
                show_signature_box: document.getElementById('cglShowSig').checked ? '1' : '0',
                render_source: document.getElementById('cglRenderSource').value,
                set_active: document.getElementById('cglSetActive').checked ? '1' : '0',
                articles_json: JSON.stringify(currentArticles)
            }).then(function (res) {
                btn.disabled = false;
                showFeedback(!!res.ok, res.message || 'Opération terminée.');
                if (res.ok && Array.isArray(res.templates)) {
                    templates = res.templates;
                    loadTemplate(res.id);
                }
            }).catch(function () {
                btn.disabled = false;
                showFeedback(false, 'Erreur réseau lors de l\'enregistrement.');
            });
        });

        document.getElementById('btnActivateTemplate').addEventListener('click', function () {
            if (currentId <= 0) return;
            postApi({ action: 'activate', id: currentId }).then(function (res) {
                showFeedback(!!res.ok, res.message || '');
                if (res.ok && Array.isArray(res.templates)) {
                    templates = res.templates;
                    loadTemplate(res.id);
                }
            });
        });

        document.getElementById('btnDuplicateTemplate').addEventListener('click', function () {
            if (currentId <= 0) return;
            postApi({ action: 'duplicate', id: currentId }).then(function (res) {
                showFeedback(!!res.ok, res.message || '');
                if (res.ok && Array.isArray(res.templates)) {
                    templates = res.templates;
                    loadTemplate(res.id);
                }
            });
        });

        document.getElementById('btnDeleteTemplate').addEventListener('click', function () {
            if (currentId <= 0) return;
            if (!confirm('Supprimer définitivement ce modèle de conditions générales ?')) return;
            postApi({ action: 'delete', id: currentId }).then(function (res) {
                showFeedback(!!res.ok, res.message || '');
                if (res.ok && Array.isArray(res.templates)) {
                    templates = res.templates;
                    loadTemplate(res.id);
                }
            });
        });

        if (templates.length > 0) {
            loadTemplate(templates[0].id);
        } else {
            startNewTemplate();
        }
    })();
    </script>
    <?php include(__DIR__ . '/function/footer.php'); ?>
</body>
</html>
