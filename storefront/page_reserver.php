<?php
// Storefront Page 4: Réservation Rapide & Devis Garanti (Full Interactive Checkout -> Real ERP Reservation & Voucher)
$selectedVehId = isset($_GET['vehicule']) ? (int)$_GET['vehicule'] : 0;
if ($selectedVehId <= 0 && !empty($vehicles)) {
    $selectedVehId = (int)$vehicles[0]['id'];
}
$selectedVeh = null;
foreach ($vehicles as $v) {
    if ((int)$v['id'] === $selectedVehId) {
        $selectedVeh = $v;
        break;
    }
}
if (!$selectedVeh && !empty($vehicles)) {
    $selectedVeh = $vehicles[0];
    $selectedVehId = (int)$selectedVeh['id'];
}

$bkFrom = ($dateFrom !== '') ? $dateFrom : date('Y-m-d', strtotime('+1 day'));
$bkTo   = ($dateTo !== '' && $dateTo >= $bkFrom) ? $dateTo : date('Y-m-d', strtotime($bkFrom . ' +4 days'));

$vehiclesJson = [];
foreach ($vehicles as $v) {
    $img = (!empty($v['image']) && file_exists(__DIR__ . '/../image/car/' . $v['image'])) ? 'image/car/' . $v['image'] : '';
    $vehiclesJson[(int)$v['id']] = [
        'id'       => (int)$v['id'],
        'name'     => trim($v['marque'] . ' ' . $v['modele']),
        'cat'      => $v['cat_name'] ?: 'Standard',
        'fuel'     => $v['Carburant'] ?: 'Diesel',
        'doors'    => (int)($v['nbr_porte_vehicule'] ?: 5),
        'price'    => (float)$v['prix_jour'],
        'agence'   => $v['agence_ville'] ?: ($ville ?: 'Centrale'),
        'agenceId' => (int)($v['id_agence'] ?? 0),
        'img'      => $img,
    ];
}

// Load all active/upcoming out-of-service (booked/reserved) date ranges per vehicle for this tenant
$bookedRangesByVeh = [];
$todayIso = date('Y-m-d');
$stBlk1 = $conn->prepare("SELECT id_vehicule, date_livraison, date_reception FROM contrat WHERE tenant_id = ? AND date_reception >= ? ORDER BY date_livraison ASC");
$stBlk1->execute([$activeTenantId, $todayIso]);
foreach ($stBlk1->fetchAll(PDO::FETCH_ASSOC) as $br) {
    $vid = (int)$br['id_vehicule'];
    $bookedRangesByVeh[$vid][] = ['from' => (string)$br['date_livraison'], 'to' => (string)$br['date_reception'], 'type' => 'Contrat'];
}
$stBlk2 = $conn->prepare("SELECT id_vehicule, date_livraison, date_reception FROM reservation WHERE tenant_id = ? AND COALESCE(num_contrat, '') != 'close' AND date_reception >= ? ORDER BY date_livraison ASC");
$stBlk2->execute([$activeTenantId, $todayIso]);
foreach ($stBlk2->fetchAll(PDO::FETCH_ASSOC) as $br) {
    $vid = (int)$br['id_vehicule'];
    $bookedRangesByVeh[$vid][] = ['from' => (string)$br['date_livraison'], 'to' => (string)$br['date_reception'], 'type' => 'Réservé'];
}
?>
<main style="padding: 32px 0 20px;">
    <div class="sf-container">
        <!-- Tunnel Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:12px;">
            <div>
                <div class="sf-eyebrow mb-2"><i class="fa-solid fa-lock"></i> Tunnel Sécurisé <?php echo e($companyName); ?></div>
                <h1 style="font-size:clamp(1.6rem, 3.2vw, 2.3rem); font-weight:800; margin:0;">Réservation Rapide &amp; Devis Garanti</h1>
            </div>
            <div class="d-flex flex-wrap" style="gap:8px; font-size:0.78rem;">
                <span class="sf-card px-3 py-2" style="border-radius:12px;"><i class="fa-solid fa-shield-halved mr-1" style="color:var(--gp-success);"></i>Connexion Chiffrée 256-bit</span>
                <span class="sf-card px-3 py-2" style="border-radius:12px;"><i class="fa-regular fa-clock mr-1" style="color:var(--gp-primary);"></i>Tarif garanti immédiat</span>
            </div>
        </div>

        <!-- 4-Step Progress Bar -->
        <div class="row mb-4" style="row-gap:10px;">
            <div class="col-md-3 col-6">
                <div class="sf-card p-3 d-flex align-items-center" style="gap:10px; border-radius:14px; border-color:var(--gp-success);">
                    <span style="width:28px;height:28px;border-radius:8px;background:rgba(52,211,153,0.18);color:var(--gp-success);display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:0.8rem;"><i class="fa-solid fa-check"></i></span>
                    <div style="font-size:0.78rem;"><div class="sf-muted" style="font-size:0.68rem;">ÉTAPE 1</div><strong>Dates &amp; Véhicule</strong></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="sf-card p-3 d-flex align-items-center" style="gap:10px; border-radius:14px; border-color:var(--gp-primary); background:var(--gp-primary-soft);">
                    <span style="width:28px;height:28px;border-radius:8px;background:var(--gp-primary);color:#140f19;display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:0.8rem;">2</span>
                    <div style="font-size:0.78rem;"><div style="font-size:0.68rem; color:var(--gp-primary); font-weight:700;">ÉTAPE 2</div><strong>Options &amp; Assurances</strong></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="sf-card p-3 d-flex align-items-center" style="gap:10px; border-radius:14px;">
                    <span style="width:28px;height:28px;border-radius:8px;background:var(--gp-surface-2);color:var(--gp-text-muted);display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:0.8rem;">3</span>
                    <div style="font-size:0.78rem;"><div class="sf-muted" style="font-size:0.68rem;">ÉTAPE 3</div><strong>Coordonnées Chauffeur</strong></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="sf-card p-3 d-flex align-items-center" id="step4Card" style="gap:10px; border-radius:14px;">
                    <span style="width:28px;height:28px;border-radius:8px;background:var(--gp-surface-2);color:var(--gp-text-muted);display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:0.8rem;">4</span>
                    <div style="font-size:0.78rem;"><div class="sf-muted" style="font-size:0.68rem;">ÉTAPE 4</div><strong>Confirmation &amp; Voucher</strong></div>
                </div>
            </div>
        </div>

        <!-- Confirmation Voucher Container (shown after real DB booking!) -->
        <div id="voucherSuccessBox" class="sf-card p-4 p-lg-5 mb-4 d-none" style="border-color:var(--gp-success); background:linear-gradient(135deg, rgba(52,211,153,0.12), var(--gp-surface));">
            <div class="text-center mb-4">
                <span style="width:62px;height:62px;border-radius:50%;background:rgba(52,211,153,0.2);color:var(--gp-success);display:inline-flex;align-items:center;justify-content:center;font-size:1.8rem;" class="mb-3">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
                <h2 style="font-weight:800;">Réservation Confirmée &amp; Enregistrée !</h2>
                <p class="sf-muted mb-0">Votre dossier a été transmis instantanément à l'agence <?php echo e($companyName); ?>.</p>
            </div>
            <div class="p-4 mx-auto" style="max-width:680px; border-radius:16px; background:var(--gp-surface-2); border:1px dashed var(--gp-primary);">
                <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-3" style="border-bottom:1px solid var(--gp-border); gap:10px;">
                    <div>
                        <div class="sf-muted" style="font-size:0.74rem; text-transform:uppercase;">Code Voucher Officiel</div>
                        <div id="vchCode" style="font-size:1.35rem; font-weight:800; color:var(--gp-primary); letter-spacing:0.04em;"></div>
                    </div>
                    <span class="sf-pill" style="color:var(--gp-success); border-color:rgba(52,211,153,0.4); cursor:default;">Statut : Confirmée</span>
                </div>
                <div class="row" style="font-size:0.88rem; row-gap:10px;">
                    <div class="col-sm-6"><span class="sf-muted d-block" style="font-size:0.74rem;">Véhicule</span><strong id="vchCar"></strong></div>
                    <div class="col-sm-6"><span class="sf-muted d-block" style="font-size:0.74rem;">Période</span><strong id="vchDates"></strong></div>
                    <div class="col-sm-6"><span class="sf-muted d-block" style="font-size:0.74rem;">N° Réservation ERP</span><strong id="vchResId"></strong></div>
                    <div class="col-sm-6"><span class="sf-muted d-block" style="font-size:0.74rem;">Montant Total Garanti</span><strong id="vchTotal" style="color:var(--gp-primary); font-size:1.1rem;"></strong></div>
                </div>
                <div class="mt-4 d-flex flex-wrap justify-content-center" style="gap:10px;">
                    <button type="button" onclick="window.print()" class="sf-btn-primary"><i class="fa-solid fa-print"></i> Imprimer le Voucher</button>
                    <a href="<?php echo e($selfUrl . '&page=flotte'); ?>" class="sf-btn-outline"><i class="fa-solid fa-car-side"></i> Retour à la flotte</a>
                </div>
            </div>
        </div>

        <?php if (empty($vehicles)): ?>
            <div class="sf-card p-5 text-center">
                <h5 style="font-weight:800;">Aucun véhicule disponible actuellement</h5>
                <p class="sf-muted mb-3">Contactez notre agence pour une demande personnalisée.</p>
                <a href="<?php echo e($selfUrl . '&page=agences#quote-form'); ?>" class="sf-btn-primary">Demander un devis</a>
            </div>
        <?php else: ?>
        <form id="bookingCheckoutForm">
            <div class="row" style="row-gap:22px;">
                <!-- LEFT COLUMN: Steps 1, 2, 3 -->
                <div class="col-lg-8">
                    <!-- Step 1: Vehicle & Dates Selection -->
                    <div class="sf-card p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0" style="font-weight:800;"><i class="fa-solid fa-car-side mr-2" style="color:var(--gp-primary);"></i>1. Véhicule &amp; Dates de Location</h5>
                            <a href="<?php echo e($selfUrl . '&page=flotte'); ?>" style="font-size:0.8rem; color:var(--gp-primary); font-weight:700;">Changer via catalogue</a>
                        </div>
                        <div class="row" style="row-gap:12px;">
                            <div class="col-md-6">
                                <label class="sf-label">Véhicule sélectionné *</label>
                                <select name="vehicule_id" id="bkVehicle" class="sf-select" required>
                                    <?php foreach ($vehicles as $v): ?>
                                        <option value="<?php echo (int)$v['id']; ?>" <?php echo (int)$v['id'] === $selectedVehId ? 'selected' : ''; ?>>
                                            <?php echo e(trim($v['marque'] . ' ' . $v['modele']) . ' — ' . number_format((float)$v['prix_jour'], 0, ',', ' ') . ' ' . $currency . '/j'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="sf-label">Agence de prise en charge</label>
                                <select name="agence_id" id="bkAgence" class="sf-select">
                                    <?php foreach ($agencies as $ag): ?>
                                        <option value="<?php echo (int)$ag['id']; ?>"><?php echo e($ag['ville'] . ($ag['adresse'] ? ' — ' . $ag['adresse'] : '')); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="sf-label">Date de départ *</label>
                                <input type="date" name="date_livraison" id="bkFrom" class="sf-input" value="<?php echo e($bkFrom); ?>" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="sf-label">Date de retour *</label>
                                <input type="date" name="date_reception" id="bkTo" class="sf-input" value="<?php echo e($bkTo); ?>" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <!-- Out-of-Service / Reserved Dates Indicator -->
                        <div id="bkBookedDatesWrap" class="mt-3 p-3 d-none" style="border-radius:14px; background:rgba(244,63,94,0.08); border:1px solid rgba(244,63,94,0.28); font-size:0.8rem;">
                            <div style="font-weight:700; color:var(--gp-danger);" class="mb-2">
                                <i class="fa-solid fa-ban mr-1"></i>Dates hors service / déjà réservées pour ce véhicule :
                            </div>
                            <div id="bkBookedDatesList" class="d-flex flex-wrap" style="gap:6px;"></div>
                        </div>
                        <div id="bkDateConflictAlert" class="alert alert-danger mt-3 mb-0 d-none" style="border-radius:12px; font-size:0.83rem;"></div>
                    </div>

                    <!-- Step 2A: Insurance Formula -->
                    <div class="sf-card p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="sf-muted" style="font-size:0.72rem; font-weight:700; text-transform:uppercase;">Couverture &amp; Sérénité</div>
                                <h5 class="mb-0" style="font-weight:800;">Choisissez votre formule d'assurance</h5>
                            </div>
                            <span class="sf-muted" style="font-size:0.78rem;">Modifiable sans frais</span>
                        </div>

                        <div class="d-flex flex-column" style="gap:12px;">
                            <label class="p-3 mb-0 js-ins-card" style="border-radius:16px; border:1px solid var(--gp-border-strong); background:var(--gp-surface-2); cursor:pointer;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="d-flex" style="gap:10px;">
                                        <input type="radio" name="insurance_pack" value="basic" data-rate="0" class="mt-1 js-recalc">
                                        <div>
                                            <div style="font-weight:800;">Pack Basique Standard</div>
                                            <div class="sf-muted" style="font-size:0.8rem;">Protection légale minimale · Responsabilité civile tiers · Vol &amp; Incendie standard</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <strong style="color:var(--gp-success);">Inclus</strong>
                                        <div class="sf-muted" style="font-size:0.74rem;">0 <?php echo e($currency); ?>/j</div>
                                    </div>
                                </div>
                            </label>

                            <label class="p-3 mb-0 js-ins-card" style="border-radius:16px; border:2px solid var(--gp-primary); background:var(--gp-primary-soft); cursor:pointer;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="d-flex" style="gap:10px;">
                                        <input type="radio" name="insurance_pack" value="serenity" data-rate="90" checked class="mt-1 js-recalc">
                                        <div>
                                            <div class="d-flex align-items-center" style="gap:8px;">
                                                <span style="font-weight:800;">Pack Sérénité Tranquillité</span>
                                                <span class="badge" style="background:var(--gp-primary); color:#140f19; font-size:0.68rem;">RECOMMANDÉ</span>
                                            </div>
                                            <div class="sf-muted" style="font-size:0.8rem;">Franchise réduite · Bris de glace &amp; optiques 100% couverts · Véhicule de remplacement sous 2h</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <strong style="color:var(--gp-primary);">+90 <?php echo e($currency); ?></strong>
                                        <div class="sf-muted" style="font-size:0.74rem;">/ jour</div>
                                    </div>
                                </div>
                            </label>

                            <label class="p-3 mb-0 js-ins-card" style="border-radius:16px; border:1px solid var(--gp-border-strong); background:var(--gp-surface-2); cursor:pointer;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="d-flex" style="gap:10px;">
                                        <input type="radio" name="insurance_pack" value="allin" data-rate="150" class="mt-1 js-recalc">
                                        <div>
                                            <div class="d-flex align-items-center" style="gap:8px;">
                                                <span style="font-weight:800;">Pack Tout Inclus · Zéro Franchise</span>
                                                <span class="badge" style="background:rgba(251,191,36,0.2); color:var(--gp-warning); font-size:0.68rem;">VIP</span>
                                            </div>
                                            <div class="sf-muted" style="font-size:0.8rem;">0 <?php echo e($currency); ?> de franchise · 2ème conducteur offert · Annulation sans frais jusqu'à H-2</div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <strong>+150 <?php echo e($currency); ?></strong>
                                        <div class="sf-muted" style="font-size:0.74rem;">/ jour</div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Step 2B: Add-on Options -->
                    <div class="sf-card p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="sf-muted" style="font-size:0.72rem; font-weight:700; text-transform:uppercase;">Personnalisation</div>
                                <h5 class="mb-0" style="font-weight:800;">Options &amp; Équipements complémentaires</h5>
                            </div>
                        </div>
                        <div class="row" style="row-gap:12px;">
                            <?php
                            $opts = [
                                ['isofix', 'fa-baby-carriage', 'Siège Enfant / Bébé ISOFIX', 'Homologué ECE R44/04 (0 à 36kg)', 50, true],
                                ['gps', 'fa-location-crosshairs', 'GPS & Radars', 'Cartographie hors-ligne préchargée', 40, true],
                                ['driver2', 'fa-user-plus', 'Conducteur Additionnel', 'Mêmes droits d\'assurance garantis', 30, true],
                                ['wifi', 'fa-wifi', 'Boîtier WiFi 4G Illimité', 'Jusqu\'à 8 appareils connectés', 45, true],
                                ['clean', 'fa-soap', 'Forfait Nettoyage Restitution', 'Restituez sans souci de lavage', 150, false],
                            ];
                            foreach ($opts as $o):
                            ?>
                            <div class="col-md-6">
                                <label class="p-3 mb-0 d-flex justify-content-between align-items-center h-100" style="border-radius:14px; border:1px solid var(--gp-border-strong); background:var(--gp-surface-2); cursor:pointer; gap:10px;">
                                    <div class="d-flex align-items-center" style="gap:10px;">
                                        <span style="width:36px;height:36px;border-radius:10px;background:var(--gp-primary-soft);color:var(--gp-primary);display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <i class="fa-solid <?php echo $o[1]; ?>"></i>
                                        </span>
                                        <div>
                                            <div style="font-weight:700; font-size:0.85rem;"><?php echo $o[2]; ?></div>
                                            <div class="sf-muted" style="font-size:0.73rem;"><?php echo $o[3]; ?></div>
                                            <div style="font-size:0.76rem; font-weight:700; color:var(--gp-primary);">+<?php echo $o[4] . ' ' . e($currency) . ($o[5] ? '/jour' : ' fixe'); ?></div>
                                        </div>
                                    </div>
                                    <input type="checkbox" name="options[]" value="<?php echo $o[0]; ?>" data-rate="<?php echo $o[4]; ?>" data-perday="<?php echo $o[5] ? '1' : '0'; ?>" data-label="<?php echo e($o[2]); ?>" class="js-recalc" style="width:18px; height:18px; accent-color:var(--gp-primary);">
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Step 3: Driver Profile Form -->
                    <div class="sf-card p-4">
                        <div class="mb-3">
                            <div class="sf-muted" style="font-size:0.72rem; font-weight:700; text-transform:uppercase;">Étape 3 · Profil Conducteur</div>
                            <h5 class="mb-0" style="font-weight:800;">Informations du conducteur principal</h5>
                        </div>
                        <div id="bkErrorAlert" class="alert alert-danger d-none" style="border-radius:12px; font-size:0.84rem;"></div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="sf-label">Prénom *</label>
                                <input type="text" name="prenom" class="sf-input" placeholder="Ex: Youssef" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="sf-label">Nom de famille *</label>
                                <input type="text" name="nom" class="sf-input" placeholder="Ex: El Alami" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="sf-label">Adresse Email *</label>
                                <input type="email" name="email" class="sf-input" placeholder="youssef@email.com" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="sf-label">Téléphone (WhatsApp actif) *</label>
                                <input type="text" name="tel" class="sf-input" placeholder="+212 6 00 00 00 00" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="sf-label">Date de naissance *</label>
                                <input type="date" name="date_naissance" class="sf-input" value="1992-06-15" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="sf-label">N° Permis de conduire *</label>
                                <input type="text" name="permis" class="sf-input" placeholder="Ex: B 459802" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="sf-label">Pays d'émission *</label>
                                <select name="pays" class="sf-select">
                                    <option value="Maroc">Maroc (MA)</option>
                                    <option value="France">France (FR)</option>
                                    <option value="Espagne">Espagne (ES)</option>
                                    <option value="Belgique">Belgique (BE)</option>
                                    <option value="Autre">Autre</option>
                                </select>
                            </div>
                            <div class="form-group col-12 mb-0">
                                <label class="sf-label">Numéro de vol d'arrivée (Optionnel)</label>
                                <input type="text" name="flight_number" class="sf-input" placeholder="Ex: AT 780 — Notre agent suit votre vol en direct">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Sticky Live Quote Summary -->
                <div class="col-lg-4">
                    <div class="sf-card p-4" style="position:sticky; top:86px; border-color:var(--gp-primary-ring);">
                        <div class="d-flex align-items-center pb-3 mb-3" style="border-bottom:1px solid var(--gp-border); gap:12px;">
                            <div id="sumImgWrap" style="width:74px;height:54px;border-radius:12px;overflow:hidden;background:var(--gp-surface-2);display:flex;align-items:center;justify-content:center;flex-shrink:0;"></div>
                            <div>
                                <div class="sf-muted" style="font-size:0.7rem; font-weight:700; text-transform:uppercase;">Récapitulatif Devis</div>
                                <div id="sumCarName" style="font-weight:800; font-size:0.98rem;"></div>
                                <div id="sumMeta" class="sf-muted" style="font-size:0.76rem;"></div>
                            </div>
                        </div>

                        <div id="sumLines" style="font-size:0.84rem; line-height:2;"></div>

                        <div class="pt-3 mt-2 mb-3 d-flex justify-content-between align-items-end" style="border-top:1px solid var(--gp-border);">
                            <div>
                                <div style="font-weight:800; font-size:0.85rem;">TOTAL GARANTI NET</div>
                                <div class="sf-muted" style="font-size:0.73rem;">Kilométrage illimité &amp; TVA inclus</div>
                            </div>
                            <div class="text-right">
                                <div id="sumGrandTotal" style="font-size:1.7rem; font-weight:800; color:var(--gp-primary); line-height:1;"></div>
                            </div>
                        </div>

                        <!-- Payment Mode -->
                        <div class="mb-3">
                            <div class="sf-label">Modalités de règlement</div>
                            <div class="d-flex flex-column" style="gap:8px; font-size:0.8rem;">
                                <label class="p-2 px-3 mb-0 d-flex justify-content-between align-items-center" style="border-radius:10px; border:1px solid var(--gp-border-strong); background:var(--gp-surface-2); cursor:pointer;">
                                    <span><input type="radio" name="payment_mode" value="deposit_20" class="mr-2 js-recalc"> Acompte 20% maintenant</span>
                                    <strong id="payDepositVal"></strong>
                                </label>
                                <label class="p-2 px-3 mb-0 d-flex justify-content-between align-items-center" style="border-radius:10px; border:1px solid var(--gp-border-strong); background:var(--gp-surface-2); cursor:pointer;">
                                    <span><input type="radio" name="payment_mode" value="online_full" class="mr-2 js-recalc"> 100% en ligne <span style="color:var(--gp-success); font-weight:700;">-5%</span></span>
                                    <strong id="payOnlineVal"></strong>
                                </label>
                                <label class="p-2 px-3 mb-0 d-flex justify-content-between align-items-center" style="border-radius:10px; border:1px solid var(--gp-primary); background:var(--gp-primary-soft); cursor:pointer;">
                                    <span><input type="radio" name="payment_mode" value="onsite" checked class="mr-2 js-recalc"> 100% sur place à l'agence</span>
                                    <span style="color:var(--gp-success); font-weight:700;">Sans frais</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" id="btnConfirmBooking" class="sf-btn-primary w-100 py-3" style="font-size:0.92rem;">
                            Confirmer &amp; Générer Voucher <i class="fa-solid fa-arrow-right"></i>
                        </button>

                        <div class="mt-3 pt-3 sf-muted" style="border-top:1px solid var(--gp-border); font-size:0.76rem; line-height:1.9;">
                            <div><i class="fa-solid fa-check mr-2" style="color:var(--gp-success);"></i>Annulation gratuite jusqu'à 48h avant la prise</div>
                            <div><i class="fa-solid fa-check mr-2" style="color:var(--gp-success);"></i>Contrat officiel &amp; facture délivrés</div>
                            <div><i class="fa-solid fa-check mr-2" style="color:var(--gp-success);"></i>Assistance dépannage 24h/24 incluse</div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php endif; ?>
    </div>
</main>

<script>
(function () {
    var vehiclesMap = <?php echo json_encode($vehiclesJson, JSON_UNESCAPED_UNICODE); ?>;
    var bookedRangesByVeh = <?php echo json_encode($bookedRangesByVeh, JSON_UNESCAPED_UNICODE); ?>;
    var currency = <?php echo json_encode($currency); ?>;
    var form = document.getElementById('bookingCheckoutForm');
    if (!form) return;

    function fmt(n) {
        return Math.round(n).toLocaleString('fr-FR') + ' ' + currency;
    }

    function checkOutOfServiceDates(vid) {
        var ranges = bookedRangesByVeh[vid] || [];
        var wrap = document.getElementById('bkBookedDatesWrap');
        var list = document.getElementById('bkBookedDatesList');
        var conflictBox = document.getElementById('bkDateConflictAlert');
        var submitBtn = document.getElementById('btnConfirmBooking');

        if (ranges.length > 0) {
            list.innerHTML = ranges.map(function (r) {
                return '<span style="padding:4px 10px;border-radius:999px;background:rgba(244,63,94,0.14);color:var(--gp-danger);font-weight:700;font-size:0.74rem;">' +
                    '<i class="fa-solid fa-calendar-xmark mr-1"></i>' + r.from + ' &rarr; ' + r.to + ' (Hors service)</span>';
            }).join('');
            wrap.classList.remove('d-none');
        } else {
            wrap.classList.add('d-none');
        }

        var fromVal = document.getElementById('bkFrom').value;
        var toVal   = document.getElementById('bkTo').value;
        var conflict = null;
        if (fromVal && toVal) {
            for (var i = 0; i < ranges.length; i++) {
                if (ranges[i].from <= toVal && ranges[i].to >= fromVal) {
                    conflict = ranges[i];
                    break;
                }
            }
        }
        if (conflict) {
            conflictBox.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-1"></i><strong>Véhicule hors service sur cette période :</strong> déjà réservé du <strong>' + conflict.from + '</strong> au <strong>' + conflict.to + '</strong>. Choisissez d\'autres dates ou un autre véhicule.';
            conflictBox.classList.remove('d-none');
            if (submitBtn) submitBtn.disabled = true;
        } else {
            conflictBox.classList.add('d-none');
            if (submitBtn) submitBtn.disabled = false;
        }
    }

    function recalc() {
        var vid = document.getElementById('bkVehicle').value;
        var v = vehiclesMap[vid];
        if (!v) return;
        checkOutOfServiceDates(vid);

        var d1 = new Date(document.getElementById('bkFrom').value);
        var d2 = new Date(document.getElementById('bkTo').value);
        var days = 1;
        if (!isNaN(d1.getTime()) && !isNaN(d2.getTime()) && d2 > d1) {
            days = Math.max(1, Math.round((d2 - d1) / 86400000));
        }

        // Update vehicle preview
        var imgWrap = document.getElementById('sumImgWrap');
        imgWrap.innerHTML = v.img
            ? '<img src="' + v.img + '" style="width:100%;height:100%;object-fit:cover;">'
            : '<i class="fa-solid fa-car-side" style="color:var(--gp-primary);"></i>';
        document.getElementById('sumCarName').textContent = v.name;
        document.getElementById('sumMeta').textContent = days + ' jour(s) · ' + v.fuel + ' · ' + v.agence;

        var subtotal = v.price * days;
        var weeklyDisc = days >= 7 ? Math.round(subtotal * 0.15) : 0;

        var insEl = document.querySelector('input[name="insurance_pack"]:checked');
        var insRate = insEl ? parseFloat(insEl.getAttribute('data-rate') || '0') : 0;
        var insCost = insRate * days;
        document.querySelectorAll('.js-ins-card').forEach(function (card) {
            var r = card.querySelector('input[name="insurance_pack"]');
            var active = r && r.checked;
            card.style.border = active ? '2px solid var(--gp-primary)' : '1px solid var(--gp-border-strong)';
            card.style.background = active ? 'var(--gp-primary-soft)' : 'var(--gp-surface-2)';
        });

        var lines = [];
        lines.push('<div class="d-flex justify-content-between"><span class="sf-muted">Location (' + days + ' j × ' + Math.round(v.price) + ')</span><strong>' + fmt(subtotal) + '</strong></div>');
        if (weeklyDisc > 0) {
            lines.push('<div class="d-flex justify-content-between" style="color:var(--gp-success);"><span><i class="fa-solid fa-tag mr-1"></i>Remise Semaine (-15%)</span><strong>-' + fmt(weeklyDisc) + '</strong></div>');
        }
        if (insCost > 0) {
            lines.push('<div class="d-flex justify-content-between"><span class="sf-muted">Assurance (' + days + ' j × ' + insRate + ')</span><strong>+' + fmt(insCost) + '</strong></div>');
        }

        var optCost = 0;
        document.querySelectorAll('input[name="options[]"]:checked').forEach(function (chk) {
            var rate = parseFloat(chk.getAttribute('data-rate') || '0');
            var perDay = chk.getAttribute('data-perday') === '1';
            var c = perDay ? rate * days : rate;
            optCost += c;
            lines.push('<div class="d-flex justify-content-between"><span class="sf-muted">' + chk.getAttribute('data-label') + '</span><strong>+' + fmt(c) + '</strong></div>');
        });

        var prePay = Math.max(0, (subtotal - weeklyDisc) + insCost + optCost);
        var payEl = document.querySelector('input[name="payment_mode"]:checked');
        var payMode = payEl ? payEl.value : 'onsite';
        var onlineDisc = payMode === 'online_full' ? Math.round(prePay * 0.05) : 0;
        if (onlineDisc > 0) {
            lines.push('<div class="d-flex justify-content-between" style="color:var(--gp-success);"><span>Remise Paiement en ligne (-5%)</span><strong>-' + fmt(onlineDisc) + '</strong></div>');
        }
        var grand = Math.max(0, prePay - onlineDisc);

        document.getElementById('sumLines').innerHTML = lines.join('');
        document.getElementById('sumGrandTotal').textContent = fmt(grand);
        document.getElementById('payDepositVal').textContent = fmt(Math.round(prePay * 0.20));
        document.getElementById('payOnlineVal').textContent = fmt(Math.round(prePay * 0.95));
    }

    document.getElementById('bkVehicle').addEventListener('change', recalc);
    document.getElementById('bkFrom').addEventListener('change', recalc);
    document.getElementById('bkTo').addEventListener('change', recalc);
    document.querySelectorAll('.js-recalc').forEach(function (el) {
        el.addEventListener('change', recalc);
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var btn = document.getElementById('btnConfirmBooking');
        var errBox = document.getElementById('bkErrorAlert');
        errBox.classList.add('d-none');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Validation en cours...';

        var fd = new URLSearchParams();
        new FormData(form).forEach(function (val, key) {
            fd.append(key, val);
        });
        fd.set('action', 'book');
        fd.set('tenant', <?php echo json_encode($tenantSlug); ?>);
        fd.set('_csrf', <?php echo json_encode($csrfToken); ?>);

        fetch('api/storefront.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
            body: fd.toString()
        }).then(function (r) { return r.json(); }).then(function (res) {
            btn.disabled = false;
            btn.innerHTML = 'Confirmer &amp; Générer Voucher <i class="fa-solid fa-arrow-right"></i>';
            if (!res.ok) {
                errBox.textContent = res.message || 'Impossible de finaliser la réservation.';
                errBox.classList.remove('d-none');
                errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            document.getElementById('vchCode').textContent = res.voucher_code;
            document.getElementById('vchCar').textContent = res.vehicle;
            document.getElementById('vchDates').textContent = res.date_livraison + ' → ' + res.date_reception + ' (' + res.days + ' j)';
            document.getElementById('vchResId').textContent = '#' + res.reservation_id;
            document.getElementById('vchTotal').textContent = fmt(res.total_amount);

            form.classList.add('d-none');
            document.getElementById('voucherSuccessBox').classList.remove('d-none');
            document.getElementById('step4Card').style.borderColor = 'var(--gp-success)';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }).catch(function () {
            btn.disabled = false;
            btn.innerHTML = 'Confirmer &amp; Générer Voucher <i class="fa-solid fa-arrow-right"></i>';
            errBox.textContent = 'Erreur réseau. Veuillez réessayer.';
            errBox.classList.remove('d-none');
        });
    });

    recalc();
})();
</script>
