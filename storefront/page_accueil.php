<?php
// Storefront Page 1: Executive Moroccan Agency Feeling (inspired by horentcar.com/fr)
// 100% dynamic per tenant: uses $companyName, $mainCity, $minPrice, $vehicles, $categories, $agencies, $whatsappNum
$featuredCars = $vehicles;
$heroBgImg    = file_exists(__DIR__ . '/../img/hero-coastal-drive.jpg') ? 'img/hero-coastal-drive.jpg' : '';
$cityLabel    = !empty($mainCity) ? $mainCity : 'Maroc';
$inCity       = (strtolower($cityLabel) === 'maroc') ? 'au Maroc' : ('à ' . $cityLabel);
$minPriceFmt  = (!empty($showPrices) && !empty($minPrice) && $minPrice > 0)
    ? number_format((float)$minPrice, 0, ',', ' ') . ' ' . $currency
    : '';
$waClean      = preg_replace('/[^0-9]/', '', (string)($whatsappNum ?? ''));

$localFaq = [
    [
        'q' => "Quel est le prix d'une location de voiture {$inCity} ?",
        'a' => $minPriceFmt !== ''
            ? "Chez {$companyName}, nos tarifs démarrent dès {$minPriceFmt} / jour selon la catégorie (citadine économique, berline, SUV ou prestige) et la durée de location."
            : "Chez {$companyName}, nos tarifs varient selon la catégorie choisie (citadine, berline, SUV ou prestige) et la durée de location, avec devis gratuit et transparent.",
    ],
    [
        'q' => "Peut-on récupérer ou restituer le véhicule à l'aéroport ou en centre-ville ?",
        'a' => "Oui. {$companyName} assure la livraison et la récupération en agence, à l'aéroport, à la gare ou directement à votre hôtel pour vous faire gagner du temps dès votre arrivée.",
    ],
    [
        'q' => "Quels documents sont nécessaires pour louer une voiture ?",
        'a' => "Une pièce d'identité valide (CIN ou passeport), un permis de conduire en cours de validité et la caution prévue au contrat (restituée au retour du véhicule).",
    ],
    [
        'q' => "Proposez-vous des SUV, boîtes automatiques et locations longue durée ?",
        'a' => "Oui, notre flotte de " . max(1, count($vehicles)) . " véhicules récents inclut des citadines, berlines, SUV et modèles familiaux disponibles en courte, moyenne ou longue durée avec tarifs dégressifs.",
    ],
    [
        'q' => "Comment confirmer rapidement ma réservation ?",
        'a' => "Sélectionnez vos dates et votre véhicule directement en ligne ou contactez-nous sur WhatsApp : vous recevez une confirmation rapide et votre contrat officiel prêt au départ.",
    ],
];
?>
<style>
    /* Clean Minimal Executive Hero */
    .ho-hero {
        position: relative;
        min-height: 455px;
        background-color: #09182e;
        background-image:
            linear-gradient(100deg, rgba(7, 19, 38, 0.88) 0%, rgba(11, 32, 62, 0.68) 54%, rgba(11, 32, 62, 0.25) 100%),
            url('<?php echo e($heroBgImg); ?>');
        background-size: cover;
        background-position: center right;
        display: flex;
        align-items: center;
        padding: 64px 0 116px;
        color: #ffffff;
    }
    .ho-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.85);
        margin-bottom: 14px;
    }
    .ho-price-pill {
        background: rgba(245, 158, 11, 0.18);
        border: 1px solid rgba(245, 158, 11, 0.45);
        color: #fcd34d;
        padding: 4px 12px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.76rem;
    }
    .ho-hero-copy { max-width: 540px; }
    .ho-hero h1 {
        font-size: clamp(1.9rem, 3.4vw, 2.75rem);
        font-weight: 700;
        line-height: 1.16;
        letter-spacing: -0.025em;
        margin: 0 0 14px;
        color: #ffffff;
    }
    .ho-hero p {
        font-size: 0.96rem;
        line-height: 1.7;
        color: rgba(241, 245, 249, 0.84);
        margin: 0 0 26px;
        max-width: 470px;
        font-weight: 400;
    }
    .ho-hero-actions { display: flex; flex-wrap: wrap; gap: 12px; }
    .ho-btn-gold {
        display: inline-flex; align-items: center; gap: 9px;
        background: var(--gp-primary, #1d4ed8); color: #ffffff !important;
        text-decoration: none !important; padding: 12px 24px; border-radius: 999px;
        font-size: 0.86rem; font-weight: 600;
        box-shadow: 0 12px 26px -10px rgba(0, 0, 0, 0.45);
        transition: transform 0.16s ease, filter 0.16s ease;
    }
    .ho-btn-gold:hover { transform: translateY(-2px); filter: brightness(1.08); }
    .ho-btn-wa {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff !important; text-decoration: none !important;
        padding: 12px 20px; border-radius: 999px; font-size: 0.86rem; font-weight: 600;
        backdrop-filter: blur(8px); transition: transform 0.16s ease, background 0.16s ease;
    }
    .ho-btn-wa:hover { background: rgba(22, 163, 74, 0.9); border-color: transparent; transform: translateY(-2px); }

    /* Sleek Light Elevated Search Card (less heavy, more breathable) */
    .dx-search-wrap { position: relative; z-index: 20; margin-top: -64px; margin-bottom: 56px; }
    .dx-search-shell {
        background: #ffffff;
        border: 1px solid rgba(11, 42, 82, 0.08);
        border-radius: 20px;
        padding: 14px 18px 16px;
        box-shadow: 0 24px 56px -22px rgba(11, 42, 82, 0.22);
    }
    .dx-search-tabs { display: flex; align-items: center; gap: 6px; padding: 0 0 12px; border-bottom: 1px solid #f1f5f9; margin-bottom: 12px; overflow-x: auto; }
    .dx-tab {
        border: none; background: transparent; color: #64748b;
        padding: 7px 14px; font-size: 0.8rem; font-weight: 600;
        display: inline-flex; align-items: center; gap: 7px; cursor: pointer;
        border-radius: 999px; white-space: nowrap; transition: all 0.15s ease;
    }
    .dx-tab.active { background: #f1f5f9; color: #0b2a52; }
    .dx-search-inner {
        background: transparent;
        padding: 2px 0;
        display: grid;
        grid-template-columns: 1.4fr 1fr 0.8fr 1fr 0.8fr auto;
        gap: 12px;
        align-items: center;
    }
    .dx-field { padding: 2px 12px 2px 4px; border-right: 1px solid #eef2f6; }
    .dx-field:last-of-type { border-right: none; }
    .dx-field label { display: block; font-size: 0.68rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 4px; }
    .dx-field select, .dx-field input {
        width: 100%; border: none; background: transparent; font-size: 0.86rem; font-weight: 600; color: #0b2a52; outline: none;
    }
    .dx-search-btn {
        background: var(--gp-primary, #1d4ed8); color: #ffffff !important; border: none;
        border-radius: 12px; padding: 13px 22px; font-size: 0.84rem; font-weight: 600;
        cursor: pointer; white-space: nowrap; text-decoration: none !important;
        transition: filter 0.15s ease, transform 0.15s ease;
    }
    .dx-search-btn:hover { filter: brightness(1.08); transform: translateY(-1px); }

    /* Airy Section Headers */
    .ho-sec { padding: 56px 0; }
    .ho-sec-head {
        display: flex; justify-content: space-between; align-items: flex-end;
        flex-wrap: wrap; gap: 18px; margin-bottom: 28px;
    }
    .ho-kicker {
        font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.09em;
        color: var(--gp-primary, #1d4ed8); margin-bottom: 6px;
    }
    .ho-sec-head h2 { margin: 0; font-size: clamp(1.4rem, 2.4vw, 1.9rem); font-weight: 700; color: var(--gp-text); line-height: 1.25; }
    .ho-sec-head p { margin: 8px 0 0; color: var(--gp-text-muted); font-size: 0.92rem; max-width: 560px; line-height: 1.65; }

    /* Category Filter Pills */
    .ho-cat-pills { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
    .ho-cat-pill {
        border: 1px solid var(--gp-border-strong); background: var(--gp-surface); color: var(--gp-text);
        padding: 8px 16px; border-radius: 999px; font-size: 0.82rem; font-weight: 700; cursor: pointer;
        transition: all 0.15s ease;
    }
    .ho-cat-pill.active, .ho-cat-pill:hover {
        background: var(--gp-primary, #1d4ed8); color: #ffffff; border-color: transparent;
    }

    /* Horizontal Moving Fleet Carousel */
    .ho-carousel-head-actions { display: flex; align-items: center; gap: 8px; }
    .ho-nav-arrow {
        width: 42px; height: 42px; border-radius: 50%;
        border: 1px solid var(--gp-border-strong); background: var(--gp-surface); color: var(--gp-text);
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 0.92rem; transition: all 0.16s ease;
    }
    .ho-nav-arrow:hover { background: var(--gp-primary, #1d4ed8); color: #ffffff; border-color: transparent; }
    .ho-fleet-grid {
        display: flex;
        flex-wrap: nowrap;
        gap: 20px;
        overflow-x: auto;
        padding: 8px 2px 18px;
        scrollbar-width: none;
        -ms-overflow-style: none;
        cursor: grab;
    }
    .ho-fleet-grid::-webkit-scrollbar { display: none; }
    .ho-fleet-grid:active { cursor: grabbing; }
    .ho-car-card {
        flex: 0 0 calc(33.333% - 14px);
        min-width: 290px;
        scroll-snap-align: start;
        background: var(--gp-surface);
        border: 1px solid var(--gp-border);
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: var(--gp-shadow);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .ho-car-card:hover { transform: translateY(-4px); }
    .ho-car-media {
        position: relative;
        height: 190px;
        background: linear-gradient(180deg, rgba(11,42,82,0.03) 0%, rgba(11,42,82,0.08) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 14px;
    }
    .ho-car-media img { max-width: 100%; max-height: 162px; object-fit: contain; }
    .ho-car-badge {
        position: absolute; top: 12px; left: 12px;
        background: rgba(8, 24, 47, 0.88); color: #ffffff;
        font-size: 0.7rem; font-weight: 800; padding: 4px 10px; border-radius: 999px;
    }
    .ho-car-body { padding: 18px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
    .ho-car-title { margin: 0 0 8px; font-size: 1.08rem; font-weight: 800; color: var(--gp-text); }
    .ho-car-specs {
        display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px;
        font-size: 0.76rem; font-weight: 600; color: var(--gp-text-muted);
    }
    .ho-spec-chip {
        background: var(--gp-surface-2); padding: 4px 9px; border-radius: 8px;
        display: inline-flex; align-items: center; gap: 5px;
    }
    .ho-car-foot {
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        padding-top: 14px; border-top: 1px solid var(--gp-border);
    }
    .ho-price { font-size: 1.18rem; font-weight: 800; color: var(--gp-text); }
    .ho-price small { display: block; font-size: 0.7rem; font-weight: 600; color: var(--gp-text-muted); }
    .ho-car-btns { display: flex; gap: 7px; align-items: center; }
    .ho-wa-mini {
        width: 38px; height: 38px; border-radius: 10px;
        background: rgba(22, 163, 74, 0.12); color: #16a34a !important;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.05rem; text-decoration: none !important;
    }
    .ho-wa-mini:hover { background: #16a34a; color: #ffffff !important; }

    /* Cities / Pickup Locations Strip */
    .ho-cities-band { background: var(--gp-surface-2); border-top: 1px solid var(--gp-border); border-bottom: 1px solid var(--gp-border); padding: 46px 0; }
    .ho-city-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; }
    .ho-city-card {
        background: var(--gp-surface); border: 1px solid var(--gp-border); border-radius: 16px;
        padding: 20px; display: flex; flex-direction: column; justify-content: space-between; gap: 10px;
        text-decoration: none !important; color: var(--gp-text); transition: transform 0.16s ease, border-color 0.16s ease;
    }
    .ho-city-card:hover { transform: translateY(-3px); border-color: var(--gp-primary); }
    .ho-city-ic {
        width: 40px; height: 40px; border-radius: 12px;
        background: var(--gp-primary-soft); color: var(--gp-primary);
        display: inline-flex; align-items: center; justify-content: center; font-size: 1rem;
    }

    /* 4 Values Grid (HO Rent Car signature) */
    .ho-values-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
    .ho-value-card {
        background: var(--gp-surface); border: 1px solid var(--gp-border); border-radius: 16px;
        padding: 22px; box-shadow: var(--gp-shadow);
    }
    .ho-value-ic {
        width: 46px; height: 46px; border-radius: 14px; margin-bottom: 14px;
        background: var(--gp-primary-soft); color: var(--gp-primary);
        display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem;
    }
    .ho-value-card h3 { margin: 0 0 8px; font-size: 1.02rem; font-weight: 800; }
    .ho-value-card p { margin: 0; font-size: 0.85rem; line-height: 1.6; color: var(--gp-text-muted); }

    /* Local Story + FAQ + Newsletter Band */
    .ho-dark-band { background: #08182f; color: #f8fafc; padding: 54px 0; margin-top: 24px; }
    .ho-faq-wrap { max-width: 820px; margin: 0 auto; }
    .ho-faq-item {
        background: var(--gp-surface); border: 1px solid var(--gp-border);
        border-radius: 14px; margin-bottom: 10px; overflow: hidden;
    }
    .ho-faq-item summary {
        padding: 16px 20px; font-weight: 800; font-size: 0.94rem; cursor: pointer;
        list-style: none; display: flex; justify-content: space-between; align-items: center;
    }
    .ho-faq-item summary::-webkit-details-marker { display: none; }
    .ho-faq-item p { margin: 0; padding: 0 20px 16px; color: var(--gp-text-muted); font-size: 0.88rem; line-height: 1.65; }

    .ho-news-card {
        background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 20px; padding: 32px 26px; text-align: center;
    }
    .ho-news-form {
        display: grid; grid-template-columns: 1fr 1fr auto; gap: 10px;
        max-width: 680px; margin: 18px auto 0;
    }
    .ho-news-form input {
        height: 46px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.22);
        background: rgba(255,255,255,0.10); color: #ffffff; padding: 0 14px; font-size: 0.88rem; outline: none;
    }
    .ho-news-form input::placeholder { color: rgba(255,255,255,0.65); }

    /* Floating WhatsApp Button */
    .ho-wa-fab {
        position: fixed; right: 20px; bottom: 20px; z-index: 990;
        background: #16a34a; color: #ffffff !important; text-decoration: none !important;
        padding: 12px 18px; border-radius: 999px; font-weight: 800; font-size: 0.84rem;
        display: inline-flex; align-items: center; gap: 8px;
        box-shadow: 0 14px 32px -8px rgba(22, 163, 74, 0.65);
    }
    .ho-wa-fab:hover { background: #15803d; transform: translateY(-2px); }

    @media (max-width: 991px) {
        .dx-search-inner { grid-template-columns: 1fr 1fr; }
        .dx-field { border-right: none; border-bottom: 1px solid #e2e8f0; }
        .ho-car-card { flex: 0 0 calc(50% - 10px); min-width: 270px; }
        .ho-values-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .dx-search-inner, .ho-values-grid, .ho-news-form { grid-template-columns: 1fr; }
        .ho-car-card { flex: 0 0 86%; min-width: 260px; }
        .ho-hero { padding: 40px 0 110px; min-height: 440px; }
    }
</style>

<main>
    <!-- 1. Executive Hero Banner (HO Rent Car feeling) -->
    <section class="ho-hero">
        <div class="sf-container" style="width:100%;">
            <div class="ho-hero-copy">
                <div class="ho-eyebrow">
                    <i class="fa-solid fa-location-dot" style="color:#f59e0b;"></i>
                    <span><?php echo e($siteCfg['hero_eyebrow'] ?: ("Location de voiture {$inCity}")); ?></span>
                    <?php if ($minPriceFmt !== ''): ?>
                        <span class="ho-price-pill">Dès <?php echo e($minPriceFmt); ?> / jour</span>
                    <?php endif; ?>
                </div>
                <h1>
                    <?php echo e($siteCfg['hero_title'] ?: "Location de voiture {$inCity}"); ?>
                </h1>
                <p>
                    <?php echo e($siteCfg['hero_subtitle'] ?: "Véhicules récents, entretenus et assurés avec {$companyName}. Livraison aéroport et centre-ville, réservation rapide en ligne ou sur WhatsApp au meilleur tarif."); ?>
                </p>
                <div class="ho-hero-actions">
                    <a href="<?php echo e($sfUrl('reserver')); ?>" class="ho-btn-gold">
                        <span>Réserver ma voiture</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <?php if ($waClean !== ''): ?>
                    <a href="https://wa.me/<?php echo e($waClean); ?>?text=<?php echo rawurlencode("Bonjour {$companyName}, je souhaite réserver une voiture à {$cityLabel}."); ?>" target="_blank" rel="noopener noreferrer" class="ho-btn-wa">
                        <i class="fa-brands fa-whatsapp" style="font-size:1.05rem;"></i>
                        <span>WhatsApp</span>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Overlapping Elevated Booking Bar -->
    <div class="sf-container dx-search-wrap">
        <div class="dx-search-shell">
            <div class="dx-search-tabs">
                <button type="button" class="dx-tab active" onclick="dxSwitchMode(this, 'short')"><i class="fa-solid fa-car-side"></i> Courte Durée</button>
                <button type="button" class="dx-tab" onclick="dxSwitchMode(this, 'long')"><i class="fa-regular fa-calendar-check"></i> Longue Durée</button>
                <button type="button" class="dx-tab" onclick="dxSwitchMode(this, 'corp')"><i class="fa-solid fa-briefcase"></i> Entreprises &amp; Pro</button>
            </div>
            <form action="site.php" method="GET" class="dx-search-inner">
                <input type="hidden" name="tenant" value="<?php echo e($tenantSlug); ?>">
                <input type="hidden" name="page" value="flotte">
                <input type="hidden" name="mode" id="dxRentMode" value="short">

                <div class="dx-field">
                    <label>Agence / Aéroport</label>
                    <select name="agence">
                        <option value="">Toutes les agences (<?php echo e($cityLabel); ?>)</option>
                        <?php foreach ($agencies as $ag): ?>
                            <option value="<?php echo (int)$ag['id']; ?>"><?php echo e($ag['ville']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="dx-field">
                    <label>Date départ</label>
                    <input type="date" name="from" value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="dx-field">
                    <label>Heure</label>
                    <input type="time" name="h_from" value="10:00">
                </div>
                <div class="dx-field">
                    <label>Date retour</label>
                    <input type="date" name="to" value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>" min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="dx-field">
                    <label>Heure</label>
                    <input type="time" name="h_to" value="10:00">
                </div>
                <button type="submit" class="dx-search-btn"><i class="fa-solid fa-magnifying-glass mr-1"></i> Rechercher</button>
            </form>
        </div>
    </div>

    <!-- 3. Exclusive Fleet Showcase with Live Category Filter -->
    <section class="sf-container ho-sec" style="padding-top:10px;">
        <div class="ho-sec-head">
            <div>
                <div class="ho-kicker"><?php echo e($companyName); ?> · Location de voitures au Maroc</div>
                <h2>Notre flotte disponible <?php echo e($inCity); ?></h2>
                <p>Choisissez parmi nos <?php echo max(1, count($vehicles)); ?> véhicules récents et assurés — tarifs transparents et réservation immédiate.</p>
            </div>
            <div class="ho-carousel-head-actions">
                <button type="button" class="ho-nav-arrow" onclick="hoSlideFleet(-1)" aria-label="Véhicules précédents" title="Précédent">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" class="ho-nav-arrow" onclick="hoSlideFleet(1)" aria-label="Véhicules suivants" title="Suivant">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
                <a href="<?php echo e($sfUrl('flotte')); ?>" class="sf-btn-outline" style="font-size:0.84rem;">
                    Voir toute la flotte <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <?php if (!empty($categories)): ?>
        <div class="ho-cat-pills" role="tablist">
            <button type="button" class="ho-cat-pill active" onclick="hoFilterCat(this, 'all')">Tous les modèles</button>
            <?php foreach (array_slice($categories, 0, 7) as $cat): ?>
                <button type="button" class="ho-cat-pill" onclick="hoFilterCat(this, '<?php echo (int)$cat['id']; ?>')"><?php echo e($cat['categorie']); ?></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="ho-fleet-grid" id="hoFleetGrid">
            <?php foreach ($featuredCars as $car):
                $cImg = gp_vehicle_photo_url((int)$car['id'], (string)($car['image'] ?? ''));
                $carTitle = trim(($car['marque'] ?? '') . ' ' . ($car['modele'] ?? ''));
            ?>
            <article class="ho-car-card" data-cat="<?php echo (int)($car['id_categorie'] ?? 0); ?>">
                <div class="ho-car-media">
                    <span class="ho-car-badge"><?php echo e($car['cat_name'] ?: 'Disponible'); ?></span>
                    <img src="<?php echo e($cImg); ?>" alt="<?php echo e($carTitle); ?>" loading="lazy">
                </div>
                <div class="ho-car-body">
                    <div>
                        <h3 class="ho-car-title"><?php echo e($carTitle); ?></h3>
                        <div class="ho-car-specs">
                            <span class="ho-spec-chip"><i class="fa-solid fa-gas-pump"></i> <?php echo e($car['Carburant'] ?: 'Diesel'); ?></span>
                            <?php if (!empty($car['nbr_porte_vehicule'])): ?>
                            <span class="ho-spec-chip"><i class="fa-solid fa-door-open"></i> <?php echo (int)$car['nbr_porte_vehicule']; ?> portes</span>
                            <?php endif; ?>
                            <span class="ho-spec-chip"><i class="fa-solid fa-location-dot"></i> <?php echo e($car['agence_ville'] ?: $cityLabel); ?></span>
                        </div>
                    </div>
                    <div class="ho-car-foot">
                        <div class="ho-price">
                            <?php if (!empty($showPrices) && (float)$car['prix_jour'] > 0): ?>
                                <?php echo number_format((float)$car['prix_jour'], 0, ',', ' ') . ' ' . e($currency); ?>
                                <small>par jour</small>
                            <?php else: ?>
                                Sur devis
                                <small>tarif personnalisé</small>
                            <?php endif; ?>
                        </div>
                        <div class="ho-car-btns">
                            <?php if ($waClean !== ''): ?>
                            <a href="https://wa.me/<?php echo e($waClean); ?>?text=<?php echo rawurlencode("Bonjour {$companyName}, je souhaite réserver la {$carTitle}."); ?>" target="_blank" rel="noopener noreferrer" class="ho-wa-mini" title="Réserver sur WhatsApp">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                            <?php endif; ?>
                            <a href="<?php echo e($sfUrl('reserver', ['car' => (int)$car['id']])); ?>" class="dx-search-btn" style="padding:10px 16px; font-size:0.78rem;">
                                Réserver
                            </a>
                        </div>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 4. Pickup Locations / Cities Strip (HO Rent Car signature) -->
    <?php if (!empty($agencies)): ?>
    <section class="ho-cities-band">
        <div class="sf-container">
            <div class="ho-sec-head">
                <div>
                    <div class="ho-kicker">Réseau &amp; Points de Retrait</div>
                    <h2>Louez votre voiture dans nos agences &amp; villes</h2>
                    <p>Récupérez votre véhicule en agence, à l'aéroport ou demandez une livraison rapide.</p>
                </div>
                <?php if (!empty($showAgencies)): ?>
                <a href="<?php echo e($sfUrl('agences')); ?>" class="sf-btn-outline" style="font-size:0.84rem;">Toutes nos adresses</a>
                <?php endif; ?>
            </div>
            <div class="ho-city-grid">
                <?php foreach (array_slice($agencies, 0, 6) as $ag): ?>
                <a href="<?php echo e($sfUrl('flotte', ['agence' => (int)$ag['id']])); ?>" class="ho-city-card">
                    <div class="d-flex align-items-center" style="gap:12px;">
                        <span class="ho-city-ic"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <strong style="font-size:1.02rem;"><?php echo e($ag['ville'] ?: $cityLabel); ?></strong>
                            <div style="font-size:0.78rem; color:var(--gp-text-muted);"><?php echo e($ag['adresse'] ?: 'Agence & livraison aéroport'); ?></div>
                        </div>
                    </div>
                    <div style="font-size:0.8rem; font-weight:700; color:var(--gp-primary);">Voir les véhicules <i class="fa-solid fa-arrow-right ml-1"></i></div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- 5. Our 4 Core Values (Transparence, Professionnalisme, Disponibilité, Qualité) -->
    <section class="sf-container ho-sec">
        <div class="ho-sec-head">
            <div>
                <div class="ho-kicker">Pourquoi choisir <?php echo e($companyName); ?> ?</div>
                <h2>Les valeurs qui accompagnent chaque location</h2>
            </div>
        </div>
        <div class="ho-values-grid">
            <div class="ho-value-card">
                <div class="ho-value-ic"><i class="fa-solid fa-tags"></i></div>
                <h3>Transparence</h3>
                <p>Tarifs clairs affichés dès le départ, contrat officiel détaillé et aucun frais caché au comptoir.</p>
            </div>
            <div class="ho-value-card">
                <div class="ho-value-ic"><i class="fa-solid fa-user-shield"></i></div>
                <h3>Professionnalisme</h3>
                <p>Équipe dédiée, remise rapide des clés et accompagnement personnalisé pour particuliers et entreprises.</p>
            </div>
            <div class="ho-value-card">
                <div class="ho-value-ic"><i class="fa-solid fa-clock"></i></div>
                <h3>Disponibilité 24/7</h3>
                <p>Réservation en ligne continue, support WhatsApp réactif et livraisons aéroport, gare ou hôtel.</p>
            </div>
            <div class="ho-value-card">
                <div class="ho-value-ic"><i class="fa-solid fa-award"></i></div>
                <h3>Qualité &amp; Sécurité</h3>
                <p>Flotte récente de <?php echo max(1, count($vehicles)); ?> véhicules régulièrement révisés, nettoyés et assurés avant chaque départ.</p>
            </div>
        </div>
    </section>

    <!-- 6. Local SEO FAQ Accordion -->
    <section class="sf-container ho-sec" style="padding-top:10px;">
        <div class="ho-sec-head" style="justify-content:center; text-align:center;">
            <div>
                <div class="ho-kicker">Questions Fréquentes</div>
                <h2>Tout savoir sur la location de voiture <?php echo e($inCity); ?></h2>
            </div>
        </div>
        <div class="ho-faq-wrap">
            <?php foreach ($localFaq as $idx => $fq): ?>
            <details class="ho-faq-item" <?php echo $idx === 0 ? 'open' : ''; ?>>
                <summary><?php echo e($fq['q']); ?> <i class="fa-solid fa-chevron-down" style="font-size:0.78rem; color:var(--gp-text-muted);"></i></summary>
                <p><?php echo e($fq['a']); ?></p>
            </details>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 7. Dark Navy Offres Privilèges / Newsletter Band -->
    <section class="ho-dark-band">
        <div class="sf-container">
            <div class="ho-news-card">
                <h2 style="margin:0 0 8px; font-size:1.5rem; font-weight:800; color:#fff;">Recevez les offres exclusives de <?php echo e($companyName); ?></h2>
                <p style="margin:0 auto; max-width:540px; color:rgba(226,232,240,0.82); font-size:0.9rem;">Codes promo saisonniers, tarifs longue durée et nouveautés de notre flotte partout au Maroc.</p>
                <form id="rcNewsForm" class="ho-news-form" onsubmit="return rcSubmitNewsletter(event)">
                    <input type="hidden" name="action" value="newsletter">
                    <input type="hidden" name="tenant" value="<?php echo e($tenantSlug); ?>">
                    <input type="hidden" name="_csrf" value="<?php echo e(gp_csrf_token()); ?>">
                    <input type="text" name="name" placeholder="Votre nom">
                    <input type="email" name="email" required placeholder="Votre adresse email *">
                    <button type="submit" class="dx-search-btn">S'inscrire</button>
                </form>
                <div id="rcNewsMsg" style="display:none; max-width:680px; margin:12px auto 0; font-size:0.82rem; padding:8px 12px; border-radius:8px;"></div>
            </div>
        </div>
    </section>
</main>

<?php if ($waClean !== ''): ?>
<a href="https://wa.me/<?php echo e($waClean); ?>?text=<?php echo rawurlencode("Bonjour {$companyName}, je souhaite un devis pour louer une voiture à {$cityLabel}."); ?>" target="_blank" rel="noopener noreferrer" class="ho-wa-fab">
    <i class="fa-brands fa-whatsapp" style="font-size:1.2rem;"></i>
    <span>WhatsApp Direct</span>
</a>
<?php endif; ?>

<script>
function dxSwitchMode(btn, mode) {
    document.querySelectorAll('.dx-tab').forEach(function(t){ t.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    var inp = document.getElementById('dxRentMode');
    if (inp) inp.value = mode;
}
function hoSlideFleet(dir) {
    var track = document.getElementById('hoFleetGrid');
    if (!track) return;
    var firstVisible = Array.from(track.querySelectorAll('.ho-car-card')).find(function(c){ return c.style.display !== 'none'; });
    var step = firstVisible ? (firstVisible.offsetWidth + 20) : 340;
    if (dir > 0 && (track.scrollLeft + track.clientWidth >= track.scrollWidth - 10)) {
        track.scrollTo({ left: 0, behavior: 'smooth' });
    } else if (dir < 0 && track.scrollLeft <= 10) {
        track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
    } else {
        track.scrollBy({ left: dir * step, behavior: 'smooth' });
    }
}
function hoFilterCat(btn, catId) {
    document.querySelectorAll('.ho-cat-pill').forEach(function(p){ p.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    document.querySelectorAll('#hoFleetGrid .ho-car-card').forEach(function(card){
        if (catId === 'all' || card.getAttribute('data-cat') === String(catId)) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
    var track = document.getElementById('hoFleetGrid');
    if (track) track.scrollTo({ left: 0, behavior: 'smooth' });
}
(function(){
    var track = document.getElementById('hoFleetGrid');
    if (!track) return;
    var paused = false;
    var resumeTimer = null;
    function pauseTemp(ms) {
        paused = true;
        clearTimeout(resumeTimer);
        if (ms) { resumeTimer = setTimeout(function(){ paused = false; }, ms); }
    }
    track.addEventListener('mouseenter', function(){ paused = true; });
    track.addEventListener('mouseleave', function(){ paused = false; });
    track.addEventListener('touchstart', function(){ pauseTemp(0); }, { passive: true });
    track.addEventListener('touchend', function(){ pauseTemp(3000); }, { passive: true });
    track.addEventListener('wheel', function(){ pauseTemp(2500); }, { passive: true });

    // Smooth continuous horizontal auto-glide (pauses on hover/touch/reduced-motion)
    var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduced) {
        var speed = 0.65;
        function tick() {
            if (!paused && !document.hidden && track.scrollWidth > track.clientWidth + 10) {
                track.scrollLeft += speed;
                if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 2) {
                    track.scrollLeft = 0;
                }
            }
            requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }
})();
function rcSubmitNewsletter(ev) {
    ev.preventDefault();
    var form = document.getElementById('rcNewsForm');
    var msg = document.getElementById('rcNewsMsg');
    msg.style.display = 'block';
    msg.style.background = 'rgba(96, 165, 250, 0.16)';
    msg.style.color = '#bfdbfe';
    msg.textContent = 'Inscription en cours...';
    fetch('api/storefront.php', { method: 'POST', body: new FormData(form) })
        .then(function(r){ return r.json(); })
        .then(function(res){
            if (res && res.ok) {
                msg.style.background = 'rgba(16, 185, 129, 0.2)';
                msg.style.color = '#6ee7b7';
                msg.textContent = res.message || 'Merci ! Vous êtes inscrit à nos offres exclusives.';
                form.reset();
            } else {
                msg.style.background = 'rgba(244, 63, 94, 0.2)';
                msg.style.color = '#fda4af';
                msg.textContent = (res && res.message) ? res.message : 'Erreur lors de l\'inscription.';
            }
        })
        .catch(function(){
            msg.style.background = 'rgba(244, 63, 94, 0.2)';
            msg.style.color = '#fda4af';
            msg.textContent = 'Erreur réseau.';
        });
    return false;
}
</script>
<script src="/js/scroll-reveal.js" defer></script>
