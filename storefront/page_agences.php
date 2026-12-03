<?php
// Storefront Page 3: Agences & Points de Retrait + Livraison + Demande de Devis (Connected to Live DB)
$uniqueCities = [];
foreach ($agencies as $ag) {
    $c = trim((string)($ag['ville'] ?: 'Principale'));
    if (!in_array($c, $uniqueCities, true)) {
        $uniqueCities[] = $c;
    }
}
?>
<main style="padding: 36px 0 20px;">
    <div class="sf-container">
        <!-- Hero Header -->
        <div class="row align-items-end mb-4" style="row-gap:16px;">
            <div class="col-lg-8">
                <div class="sf-eyebrow mb-2"><i class="fa-solid fa-map-pin"></i> Réseau d'Agences · <?php echo count($agencies); ?> Point(s) Stratégique(s)</div>
                <h1 style="font-size:clamp(1.8rem, 3.6vw, 2.75rem); font-weight:800; letter-spacing:-0.03em; margin:0 0 10px;">
                    Nos Agences de Location &amp; Points de Prise en Charge
                </h1>
                <p class="sf-muted mb-0" style="font-size:0.94rem; max-width:650px;">
                    Retrouvez nos agences et services de livraison rapide aux aéroports, gares, hôtels et centres-villes.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="d-flex flex-column" style="gap:8px;">
                    <div class="sf-card px-3 py-2 d-flex align-items-center" style="border-radius:14px; gap:10px; font-size:0.8rem;">
                        <i class="fa-solid fa-plane-arrival" style="color:var(--gp-primary);"></i>
                        <span><strong>Meet &amp; Greet 24/7</strong> — Accueil arrivées</span>
                    </div>
                    <div class="sf-card px-3 py-2 d-flex align-items-center" style="border-radius:14px; gap:10px; font-size:0.8rem;">
                        <i class="fa-solid fa-bolt" style="color:var(--gp-success);"></i>
                        <span><strong>Formalités Clés en Main</strong> &lt; 3 min chrono</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- City Filter Pills -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap:12px;">
            <div>
                <div class="sf-muted" style="font-size:0.75rem; font-weight:700; text-transform:uppercase;">Annuaire Interactif</div>
                <h4 class="mb-0" style="font-weight:800;">Sélectionnez votre ville de destination</h4>
            </div>
            <div class="d-flex flex-wrap" style="gap:8px;">
                <button type="button" class="sf-pill active js-city-tab" data-city="all">Toutes (<?php echo count($agencies); ?>)</button>
                <?php foreach ($uniqueCities as $city): ?>
                    <button type="button" class="sf-pill js-city-tab" data-city="<?php echo e(strtolower($city)); ?>"><?php echo e($city); ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Agencies Grid (Live DB) -->
        <div class="row mb-5" style="row-gap:18px;">
            <?php if (empty($agencies)): ?>
                <div class="col-12">
                    <div class="sf-card p-5 text-center">
                        <h5 style="font-weight:800;"><?php echo e($companyName); ?> — <?php echo e($ville ?: 'Agence Principale'); ?></h5>
                        <p class="sf-muted mb-3"><?php echo e($compRow['adresse'] ?? 'Contactez notre équipe pour organiser votre prise en charge.'); ?></p>
                        <a href="<?php echo e($selfUrl . '&page=reserver'); ?>" class="sf-btn-primary">Réserver maintenant</a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($agencies as $idx => $ag):
                    $cityLower = strtolower(trim((string)($ag['ville'] ?: 'Principale')));
                ?>
                <div class="col-lg-6 js-agency-card" id="ag-<?php echo (int)$ag['id']; ?>" data-city="<?php echo e($cityLower); ?>">
                    <div class="sf-card sf-card-hover p-4 h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="sf-pill" style="font-size:0.72rem; cursor:default; color:var(--gp-primary); border-color:var(--gp-primary-ring);">
                                <i class="fa-solid fa-building mr-1"></i><?php echo $idx === 0 ? 'Hub Principal' : 'Agence Officielle'; ?>
                            </span>
                            <span style="font-size:0.78rem; font-weight:700; color:var(--gp-success);">
                                <i class="fa-solid fa-circle mr-1" style="font-size:0.5rem;"></i>Ouvert 7j/7
                            </span>
                        </div>

                        <h4 style="font-weight:800; font-size:1.2rem; margin-bottom:4px;"><?php echo e($companyName . ' — ' . $ag['ville']); ?></h4>
                        <p class="sf-muted mb-3" style="font-size:0.86rem;"><?php echo e($ag['adresse'] ?: 'Centre-ville & livraison aéroport / hôtel'); ?></p>

                        <div class="p-3 mb-3" style="border-radius:14px; background:var(--gp-surface-2); border:1px solid var(--gp-border); font-size:0.82rem;">
                            <div style="font-weight:700; color:var(--gp-primary);" class="mb-1"><i class="fa-solid fa-concierge-bell mr-1"></i> Service VIP Meet &amp; Greet Inclus</div>
                            <div class="sf-muted">Remise rapide des clés, inspection numérique sur tablette et assistance multilingue FR / AR / EN.</div>
                        </div>

                        <div class="row mb-3 sf-muted" style="font-size:0.8rem; row-gap:6px;">
                            <div class="col-6"><i class="fa-solid fa-check mr-1" style="color:var(--gp-success);"></i>Livraison aéroport &amp; hôtel</div>
                            <div class="col-6"><i class="fa-solid fa-check mr-1" style="color:var(--gp-success);"></i>Sièges bébé certifiés</div>
                            <div class="col-6"><i class="fa-solid fa-check mr-1" style="color:var(--gp-success);"></i>Contrat officiel immédiat</div>
                            <div class="col-6"><i class="fa-solid fa-check mr-1" style="color:var(--gp-success);"></i>Véhicules contrôlés</div>
                        </div>

                        <div class="mt-auto pt-3 d-flex flex-wrap justify-content-between align-items-center" style="border-top:1px solid var(--gp-border); gap:10px;">
                            <div style="font-size:0.84rem; font-weight:700;">
                                <?php if (!empty($ag['tel'])): ?>
                                    <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $ag['tel'])); ?>" style="color:var(--gp-text); text-decoration:none;">
                                        <i class="fa-solid fa-phone mr-1" style="color:var(--gp-primary);"></i><?php echo e($ag['tel']); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <a href="<?php echo e($selfUrl . '&page=flotte&agence=' . (int)$ag['id']); ?>" class="sf-btn-primary" style="padding:8px 16px; font-size:0.82rem;">
                                Réserver cette agence <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (!empty($siteCfg['show_map'])):
            $sfMapLat  = is_numeric($siteCfg['map_lat'] ?? '') ? (float)$siteCfg['map_lat'] : 33.5731;
            $sfMapLng  = is_numeric($siteCfg['map_lng'] ?? '') ? (float)$siteCfg['map_lng'] : -7.5898;
            $sfMapZoom = max(5, min(18, (int)($siteCfg['map_zoom'] ?? 13)));
            $sfMapLabel = trim((string)($siteCfg['map_label'] ?? '')) ?: ($companyName . ($ville ? ' — ' . $ville : ' — Agence Principale'));
            $sfMapCov   = trim((string)($siteCfg['map_coverage_note'] ?? '')) ?: 'Livraison offerte à l\'aéroport, aux hôtels et en centre-ville dans un rayon de 25 km.';
            $gmapsUrl   = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($sfMapLat . ',' . $sfMapLng);
        ?>
        <!-- Interactive Agency Localization Map (driven by Tenant Admin Personalization) -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <div class="sf-card mb-5" style="overflow:hidden; position:relative;">
            <div id="sfAgencyMap" style="height:380px; width:100%; z-index:1;"></div>
            <div style="position:absolute; left:18px; bottom:18px; z-index:400; max-width:390px; background:var(--gp-nav-bg); backdrop-filter:blur(14px); border:1px solid var(--gp-border-strong); border-radius:16px; padding:14px 16px; box-shadow:var(--gp-shadow);">
                <div class="d-flex align-items-center mb-1" style="gap:8px;">
                    <i class="fa-solid fa-location-dot" style="color:var(--gp-primary);"></i>
                    <strong style="font-size:0.88rem; color:var(--gp-text);"><?php echo e($sfMapLabel); ?></strong>
                </div>
                <p class="sf-muted mb-2" style="font-size:0.78rem; line-height:1.45;"><?php echo e($sfMapCov); ?></p>
                <a href="<?php echo e($gmapsUrl); ?>" target="_blank" rel="noopener" class="sf-btn-primary" style="padding:6px 12px; font-size:0.76rem; border-radius:10px;">
                    <i class="fa-solid fa-diamond-turn-right"></i> Itinéraire Google Maps
                </a>
            </div>
        </div>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
        (function () {
            if (!window.L || !document.getElementById('sfAgencyMap')) return;
            var lat = <?php echo json_encode($sfMapLat); ?>;
            var lng = <?php echo json_encode($sfMapLng); ?>;
            var zoom = <?php echo json_encode($sfMapZoom); ?>;
            var map = L.map('sfAgencyMap', { scrollWheelZoom: false }).setView([lat, lng], zoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            var pinIcon = L.divIcon({
                className: 'sf-custom-pin',
                html: '<div style="width:36px;height:36px;border-radius:50% 50% 50% 0;background:var(--gp-primary);transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;border:3px solid #fff;box-shadow:0 8px 20px rgba(29,78,216,0.45);"><i class="fa-solid fa-car-side" style="transform:rotate(45deg);color:#fff;font-size:13px;"></i></div>',
                iconSize: [36, 36],
                iconAnchor: [18, 36],
                popupAnchor: [0, -34]
            });
            L.marker([lat, lng], { icon: pinIcon }).addTo(map).bindPopup(
                '<div style="font-family:Plus Jakarta Sans,sans-serif;min-width:180px;">' +
                '<strong style="font-size:13px;"><?php echo e($sfMapLabel); ?></strong><br>' +
                '<span style="font-size:11px;color:#475569;"><?php echo e($tel_compte ?: ''); ?></span><br>' +
                '<a href="<?php echo e($gmapsUrl); ?>" target="_blank" style="display:inline-block;margin-top:6px;font-weight:700;color:#1d4ed8;font-size:11px;">Ouvrir dans Google Maps &rarr;</a>' +
                '</div>'
            ).openPopup();
        })();
        </script>
        <?php endif; ?>

        <!-- Hotel / Riad Free Delivery Eligibility Checker -->
        <div class="sf-card p-4 p-lg-5 mb-5">
            <div class="row align-items-center" style="row-gap:24px;">
                <div class="col-lg-6">
                    <div class="sf-eyebrow mb-2"><i class="fa-solid fa-truck-fast"></i> Service Conciergerie Sur-Mesure</div>
                    <h2 style="font-size:clamp(1.45rem, 2.8vw, 2.05rem); font-weight:800; margin-bottom:12px;">
                        Livraison Directement à Votre Hôtel, Riad ou Résidence
                    </h2>
                    <p class="sf-muted mb-3" style="font-size:0.9rem; line-height:1.65;">
                        Pas envie de vous déplacer en agence après un vol ? Notre équipe achemine votre véhicule directement à votre adresse dans un rayon de 25 km autour de chaque agence.
                    </p>
                    <ul class="list-unstyled sf-muted mb-0" style="font-size:0.86rem; line-height:2;">
                        <li><i class="fa-solid fa-circle-check mr-2" style="color:var(--gp-success);"></i><strong>Ponctualité garantie :</strong> votre voiture livrée à l'heure convenue.</li>
                        <li><i class="fa-solid fa-circle-check mr-2" style="color:var(--gp-success);"></i><strong>Inspection numérique :</strong> état des lieux clair et transparent.</li>
                        <li><i class="fa-solid fa-circle-check mr-2" style="color:var(--gp-success);"></i><strong>Restitution flexible :</strong> retour en agence, hôtel ou aéroport.</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="p-4" style="border-radius:18px; background:var(--gp-surface-2); border:1px solid var(--gp-border-strong);">
                        <h6 style="font-weight:800; margin-bottom:4px;">Vérificateur d'éligibilité à la livraison</h6>
                        <p class="sf-muted mb-3" style="font-size:0.8rem;">Indiquez votre hébergement pour confirmer et planifier le convoyage.</p>
                        <div id="deliveryFeedback" class="alert d-none" style="font-size:0.82rem; border-radius:12px;"></div>
                        <form id="deliveryForm">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="sf-label">Ville de séjour *</label>
                                    <select name="city" class="sf-select" required>
                                        <?php foreach ($uniqueCities as $city): ?>
                                            <option value="<?php echo e($city); ?>"><?php echo e($city); ?></option>
                                        <?php endforeach; ?>
                                        <?php if (empty($uniqueCities)): ?><option value="<?php echo e($ville ?: 'Casablanca'); ?>"><?php echo e($ville ?: 'Casablanca'); ?></option><?php endif; ?>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="sf-label">Hôtel, Riad ou Résidence *</label>
                                    <input type="text" name="address_note" class="sf-input" placeholder="Ex: Hôtel, Résidence, Quartier..." required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="sf-label">Date souhaitée</label>
                                    <input type="date" name="desired_date" class="sf-input" min="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="sf-label">Téléphone / WhatsApp *</label>
                                    <input type="text" name="phone" class="sf-input" placeholder="+212 6 XX XX XX XX" required>
                                </div>
                            </div>
                            <button type="submit" class="sf-btn-primary w-100">
                                <i class="fa-solid fa-paper-plane"></i> Tester l'éligibilité &amp; planifier ma livraison
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- 24/7 Road Assistance Callout -->
        <div class="sf-card p-4 p-lg-5 mb-5" style="background:linear-gradient(135deg, color-mix(in srgb, var(--gp-primary) 24%, var(--gp-surface)), var(--gp-surface-2)); border-color:var(--gp-primary-ring);">
            <div class="row align-items-center" style="row-gap:16px;">
                <div class="col-lg-8">
                    <div class="sf-eyebrow mb-2"><i class="fa-solid fa-life-ring"></i> Urgence &amp; Dépannage Immédiat</div>
                    <h3 style="font-weight:800; margin-bottom:8px;">Une assistance routière 24h/24 et 7j/7</h3>
                    <p class="sf-muted mb-0" style="font-size:0.9rem;">Crevaison, panne mécanique ou aléa de circulation : une équipe de dépanneurs agréés intervient rapidement pour assurer la continuité de votre trajet.</p>
                </div>
                <div class="col-lg-4 d-flex flex-column" style="gap:10px;">
                    <?php if ($tel_compte !== ''): ?>
                    <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $tel_compte)); ?>" class="sf-btn-primary w-100">
                        <i class="fa-solid fa-phone"></i> Ligne d'urgence : <?php echo e($tel_compte); ?>
                    </a>
                    <?php endif; ?>
                    <?php if ($whatsappNum !== ''): ?>
                    <a href="https://wa.me/<?php echo e($whatsappNum); ?>" target="_blank" class="sf-btn-outline w-100">
                        <i class="fa-brands fa-whatsapp" style="color:var(--gp-success);"></i> WhatsApp Support Direct
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Required Documents 3-Card Strip -->
        <div class="mb-5">
            <div class="sf-muted" style="font-size:0.74rem; font-weight:700; text-transform:uppercase;">Formalités Simplifiées</div>
            <h4 style="font-weight:800; margin-bottom:18px;">Documents requis pour la prise en charge</h4>
            <div class="row" style="row-gap:14px;">
                <div class="col-md-4">
                    <div class="sf-card p-4 h-100">
                        <i class="fa-regular fa-id-card fa-lg mb-3" style="color:var(--gp-primary);"></i>
                        <h6 style="font-weight:800;">1. Pièce d'Identité ou Passeport</h6>
                        <p class="sf-muted mb-0" style="font-size:0.83rem;">Carte Nationale d'Identité (CNIE) en cours de validité pour les résidents, ou passeport valide pour les voyageurs internationaux.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="sf-card p-4 h-100">
                        <i class="fa-solid fa-address-card fa-lg mb-3" style="color:var(--gp-primary);"></i>
                        <h6 style="font-weight:800;">2. Permis de Conduire Valide</h6>
                        <p class="sf-muted mb-0" style="font-size:0.83rem;">Permis physique en cours de validité (minimum 1 an d'ancienneté). Permis nationaux, européens et internationaux acceptés.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="sf-card p-4 h-100">
                        <i class="fa-regular fa-credit-card fa-lg mb-3" style="color:var(--gp-primary);"></i>
                        <h6 style="font-weight:800;">3. Caution &amp; Contrat</h6>
                        <p class="sf-muted mb-0" style="font-size:0.83rem;">Pré-autorisation carte bancaire ou dépôt sécurisé selon la catégorie, restitué immédiatement au retour du véhicule.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- B2B & Custom Quote Request Form -->
        <div class="sf-card p-4 p-lg-5" id="quote-form">
            <div class="row" style="row-gap:24px;">
                <div class="col-lg-5">
                    <div class="sf-eyebrow mb-2"><i class="fa-solid fa-briefcase"></i> Service Commercial B2B &amp; Particuliers</div>
                    <h2 style="font-size:1.8rem; font-weight:800; margin-bottom:12px;">Demande de Devis ou Requête Particulière</h2>
                    <p class="sf-muted mb-4" style="font-size:0.88rem; line-height:1.65;">
                        Besoin d'une Location Longue Durée (LLD) pour votre entreprise, d'une mise à disposition avec chauffeur VIP ou de plusieurs véhicules pour un événement ?
                    </p>
                    <div class="sf-muted" style="font-size:0.84rem; line-height:2.1;">
                        <?php if (!empty($compRow['adresse'])): ?><div><i class="fa-solid fa-location-dot mr-2" style="color:var(--gp-primary);"></i><?php echo e($compRow['adresse'] . ($ville ? ', ' . $ville : '')); ?></div><?php endif; ?>
                        <?php if (!empty($compRow['email'])): ?><div><i class="fa-regular fa-envelope mr-2" style="color:var(--gp-primary);"></i><?php echo e($compRow['email']); ?></div><?php endif; ?>
                        <div><i class="fa-regular fa-clock mr-2" style="color:var(--gp-success);"></i>Réponse commerciale garantie sous 2h ouvrées</div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div id="quoteFeedback" class="alert d-none" style="font-size:0.84rem; border-radius:12px;"></div>
                    <form id="customQuoteForm">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="sf-label">Nom &amp; Prénom *</label>
                                <input type="text" name="full_name" class="sf-input" placeholder="Ex: Karim Bennani" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="sf-label">Société / Entité (Optionnel)</label>
                                <input type="text" name="company_name" class="sf-input" placeholder="Nom de votre entreprise">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="sf-label">Adresse e-mail *</label>
                                <input type="email" name="email" class="sf-input" placeholder="nom@entreprise.com" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="sf-label">Numéro de téléphone *</label>
                                <input type="text" name="phone" class="sf-input" placeholder="+212 6 00 00 00 00" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="sf-label">Type de prestation</label>
                                <select name="service_type" class="sf-select">
                                    <option value="Location Longue Durée (LLD Entreprise)">Location Longue Durée (LLD Entreprise)</option>
                                    <option value="Location Courte Durée / Vacances">Location Courte Durée / Vacances</option>
                                    <option value="Mise à disposition avec Chauffeur VIP">Mise à disposition avec Chauffeur VIP</option>
                                    <option value="Transferts Aéroportuaires Multi-Destinations">Transferts Aéroportuaires Multi-Destinations</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="sf-label">Ville de mise à disposition</label>
                                <select name="city" class="sf-select">
                                    <?php foreach ($uniqueCities as $city): ?>
                                        <option value="<?php echo e($city); ?>"><?php echo e($city); ?></option>
                                    <?php endforeach; ?>
                                    <?php if (empty($uniqueCities)): ?><option value="<?php echo e($ville ?: 'Casablanca'); ?>"><?php echo e($ville ?: 'Casablanca'); ?></option><?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group col-12">
                                <label class="sf-label">Précisez vos besoins particuliers</label>
                                <textarea name="message" rows="3" class="sf-textarea" placeholder="Nombre de véhicules, dates estimées, modèles souhaités..."></textarea>
                            </div>
                        </div>
                        <button type="submit" class="sf-btn-primary w-100 py-3">
                            <i class="fa-solid fa-paper-plane"></i> Envoyer ma demande de devis
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
(function () {
    // City filter tabs
    document.querySelectorAll('.js-city-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.js-city-tab').forEach(function (t) { t.classList.remove('active'); });
            this.classList.add('active');
            var city = this.getAttribute('data-city');
            document.querySelectorAll('.js-agency-card').forEach(function (card) {
                card.style.display = (city === 'all' || card.getAttribute('data-city') === city) ? '' : 'none';
            });
        });
    });

    function wireQuoteForm(formId, fbId, reqType) {
        var form = document.getElementById(formId);
        if (!form) return;
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var fd = new URLSearchParams(new FormData(form));
            fd.set('action', 'quote');
            fd.set('request_type', reqType);
            fd.set('tenant', <?php echo json_encode($tenantSlug); ?>);
            fd.set('_csrf', <?php echo json_encode($csrfToken); ?>);
            var fb = document.getElementById(fbId);
            fetch('api/storefront.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: fd.toString()
            }).then(function (r) { return r.json(); }).then(function (res) {
                fb.className = 'alert ' + (res.ok ? 'alert-success' : 'alert-danger');
                fb.textContent = res.message || '';
                fb.classList.remove('d-none');
                if (res.ok) form.reset();
            }).catch(function () {
                fb.className = 'alert alert-danger';
                fb.textContent = 'Erreur réseau. Veuillez réessayer.';
                fb.classList.remove('d-none');
            });
        });
    }

    wireQuoteForm('deliveryForm', 'deliveryFeedback', 'delivery');
    wireQuoteForm('customQuoteForm', 'quoteFeedback', 'quote');
})();
</script>
