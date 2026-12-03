<?php
// Storefront Page 1: DriveX-Inspired Scenic Coastal Hero + Floating Dark Booking Bar (Deep Navy #0B2A52 + Live DB)
$featuredCars = array_slice($vehicles, 0, 6);
$heroBgImg = file_exists(__DIR__ . '/../img/hero-coastal-drive.jpg') ? 'img/hero-coastal-drive.jpg' : '';
?>
<style>
    /* Full-Bleed Scenic Hero Banner */
    .dx-hero {
        position: relative;
        min-height: 490px;
        background-color: #071830;
        background-image:
            linear-gradient(95deg, rgba(7, 24, 48, 0.88) 0%, rgba(11, 42, 82, 0.62) 45%, rgba(11, 42, 82, 0.12) 100%),
            url('<?php echo e($heroBgImg); ?>');
        background-size: cover;
        background-position: center right;
        display: flex;
        align-items: center;
        padding: 58px 0 118px;
        color: #ffffff;
    }
    .dx-hero-copy { max-width: 540px; }
    .dx-hero h1 {
        font-size: clamp(2rem, 4vw, 3.1rem);
        font-weight: 800;
        line-height: 1.12;
        letter-spacing: -0.025em;
        margin: 0 0 14px;
        color: #ffffff;
    }
    .dx-hero h1 .hl { color: #60a5fa; }
    .dx-hero p {
        font-size: 0.96rem;
        line-height: 1.62;
        color: rgba(255, 255, 255, 0.88);
        margin: 0 0 26px;
        max-width: 440px;
    }
    .dx-hero-cta {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: #1d4ed8;
        color: #ffffff !important;
        text-decoration: none !important;
        padding: 13px 26px;
        border-radius: 10px;
        font-size: 0.84rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        box-shadow: 0 14px 28px -10px rgba(29, 78, 216, 0.72);
        transition: transform 0.16s ease, background 0.16s ease;
    }
    .dx-hero-cta:hover { background: #2563eb; transform: translateY(-2px); }

    /* Overlapping Floating Dark Booking Bar (DriveX Signature) */
    .dx-search-wrap {
        position: relative;
        z-index: 20;
        margin-top: -78px;
        margin-bottom: 36px;
    }
    .dx-search-shell {
        background: #08182f;
        border-radius: 18px;
        padding: 0 14px 14px;
        box-shadow: 0 26px 54px -18px rgba(7, 24, 48, 0.45);
    }
    .dx-search-tabs {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 6px 6px 0;
        overflow-x: auto;
    }
    .dx-tab {
        border: none;
        background: transparent;
        color: rgba(255, 255, 255, 0.68);
        padding: 12px 18px;
        font-size: 0.82rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        border-radius: 12px 12px 0 0;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .dx-tab.active {
        background: #0f2950;
        color: #60a5fa;
    }
    .dx-search-inner {
        background: #ffffff;
        border-radius: 12px;
        padding: 10px 12px;
        display: grid;
        grid-template-columns: 1.35fr 1fr 0.85fr 1fr 0.85fr auto;
        gap: 10px;
        align-items: center;
    }
    .dx-field {
        padding: 4px 10px;
        border-right: 1px solid #e2e8f0;
    }
    .dx-field:last-of-type { border-right: none; }
    .dx-field label {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        color: #64748b;
        margin: 0 0 3px;
    }
    .dx-field select, .dx-field input {
        width: 100%;
        border: none;
        background: transparent;
        font-size: 0.85rem;
        font-weight: 700;
        color: #0b2a52;
        outline: none;
        padding: 0;
    }
    .dx-search-btn {
        background: #0b2a52;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 14px 24px;
        font-size: 0.82rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        cursor: pointer;
        white-space: nowrap;
        transition: background 0.15s ease, transform 0.15s ease;
    }
    .dx-search-btn:hover { background: #164682; transform: translateY(-1px); }

    /* 4-Column Trust Pillars Strip */
    .dx-pillars {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        padding: 10px 0 46px;
        border-bottom: 1px solid var(--gp-border);
        margin-bottom: 46px;
    }
    .dx-pillar {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }
    .dx-pillar-ic {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: var(--gp-surface-2, #f2f5fa);
        color: #0b2a52;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .dx-pillar h4 {
        margin: 0 0 4px;
        font-size: 0.92rem;
        font-weight: 800;
        color: var(--gp-text);
    }
    .dx-pillar p {
        margin: 0;
        font-size: 0.78rem;
        color: var(--gp-text-muted);
        line-height: 1.5;
    }

    /* Live Fleet Showcase */
    .dx-sec-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }
    .dx-sec-head h2 {
        margin: 0;
        font-size: clamp(1.55rem, 2.6vw, 2.2rem);
        font-weight: 800;
        color: var(--gp-text);
        letter-spacing: -0.02em;
    }
    .dx-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 56px;
    }
    .dx-car-card {
        background: var(--gp-surface);
        border: 1px solid var(--gp-border);
        border-radius: 20px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .dx-car-card:hover { transform: translateY(-4px); box-shadow: var(--gp-shadow); }
    .dx-car-img {
        height: 170px;
        background: var(--gp-surface-2, #f2f5fa);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        padding: 12px;
    }
    .dx-car-img img { max-width: 100%; max-height: 150px; object-fit: contain; }
    .dx-car-title { font-size: 1.04rem; font-weight: 800; color: var(--gp-text); margin: 0 0 4px; }
    .dx-car-meta { font-size: 0.78rem; color: var(--gp-text-muted); margin-bottom: 14px; }
    .dx-car-foot {
        display: flex; align-items: center; justify-content: space-between;
        padding-top: 12px; border-top: 1px solid var(--gp-border);
    }
    .dx-price { font-size: 1.12rem; font-weight: 800; color: #0b2a52; }
    .dx-price small { font-size: 0.74rem; font-weight: 600; color: var(--gp-text-muted); }

    /* Rentcars-Inspired Freedom Banner + App Download + Newsletter Rewards (Deep Navy Theme) */
    .rc-band {
        background: #071830;
        color: #ffffff;
        padding: 54px 0 60px;
        margin-top: 10px;
    }
    .rc-freedom-banner {
        position: relative;
        min-height: 280px;
        border-radius: 22px;
        overflow: hidden;
        background-image:
            linear-gradient(95deg, rgba(7, 24, 48, 0.86) 0%, rgba(11, 42, 82, 0.48) 52%, rgba(7, 24, 48, 0.20) 100%),
            url('<?php echo e($heroBgImg); ?>');
        background-size: cover;
        background-position: center;
        padding: 32px 36px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        border: 1px solid rgba(147, 197, 253, 0.16);
        margin-bottom: 28px;
    }
    .rc-freedom-brand {
        font-size: 1.35rem;
        font-weight: 900;
        letter-spacing: 0.03em;
        color: #ffffff;
    }
    .rc-freedom-brand span { color: #60a5fa; }
    .rc-freedom-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 38px;
    }
    .rc-freedom-stats strong {
        display: block;
        font-size: 1.85rem;
        font-weight: 800;
        line-height: 1.1;
        color: #ffffff;
    }
    .rc-freedom-stats small {
        font-size: 0.8rem;
        color: #bfdbfe;
    }
    .rc-story-grid {
        display: grid;
        grid-template-columns: 0.95fr 1.05fr;
        gap: 32px;
        align-items: start;
        margin-bottom: 44px;
    }
    .rc-story-grid h3 {
        margin: 0;
        font-size: clamp(1.45rem, 2.5vw, 1.95rem);
        font-weight: 800;
        line-height: 1.2;
        color: #ffffff;
    }
    .rc-story-grid p {
        margin: 0;
        font-size: 0.88rem;
        line-height: 1.7;
        color: #94a3b8;
    }
    .rc-app-card {
        background: linear-gradient(135deg, #0b2345 0%, #103263 100%);
        border: 1px solid rgba(147, 197, 253, 0.16);
        border-radius: 22px;
        padding: 34px 38px 0;
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 24px;
        align-items: center;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .rc-app-left { padding-bottom: 34px; }
    .rc-app-left h3 { font-size: 1.6rem; font-weight: 800; margin: 0 0 8px; color: #ffffff; }
    .rc-app-left p { font-size: 0.9rem; color: #cbd5e1; margin: 0 0 22px; }
    .rc-store-badges { display: flex; flex-wrap: wrap; gap: 12px; }
    .rc-store-btn {
        display: inline-flex; align-items: center; gap: 10px;
        background: #020814; color: #ffffff !important; text-decoration: none !important;
        border: 1px solid rgba(255,255,255,0.22); border-radius: 10px;
        padding: 9px 16px; transition: transform 0.15s ease, border-color 0.15s ease;
    }
    .rc-store-btn:hover { transform: translateY(-2px); border-color: #60a5fa; }
    .rc-store-btn i { font-size: 1.45rem; }
    .rc-store-btn small { display: block; font-size: 0.62rem; color: #94a3b8; line-height: 1; }
    .rc-store-btn strong { display: block; font-size: 0.86rem; font-weight: 700; line-height: 1.25; }
    .rc-phones-trio {
        display: flex; align-items: flex-end; justify-content: center; gap: 0;
        padding-top: 10px;
    }
    .rc-mini-phone {
        width: 118px; background: #ffffff; color: #0b2a52;
        border: 5px solid #020814; border-bottom: none; border-radius: 22px 22px 0 0;
        padding: 10px 8px 16px; box-shadow: 0 18px 36px rgba(0,0,0,0.45);
    }
    .rc-mini-phone.center {
        width: 138px; z-index: 3; margin: 0 -18px; padding-bottom: 28px;
        background: linear-gradient(180deg, #0b2a52 0%, #0b2a52 38%, #ffffff 38%, #ffffff 100%);
    }
    .rc-news-card {
        background: #0b2345;
        border: 1px solid rgba(147, 197, 253, 0.15);
        border-radius: 22px;
        padding: 40px 28px;
        text-align: center;
    }
    .rc-news-ic {
        width: 56px; height: 56px; border-radius: 50%;
        background: linear-gradient(135deg, #1d4ed8 0%, #60a5fa 100%);
        color: #ffffff; font-size: 1.35rem;
        display: inline-flex; align-items: center; justify-content: center;
        margin-bottom: 16px;
        box-shadow: 0 0 0 8px rgba(96, 165, 250, 0.14);
    }
    .rc-news-card h3 { font-size: 1.45rem; font-weight: 800; margin: 0 0 6px; color: #ffffff; }
    .rc-news-card p { font-size: 0.86rem; color: #cbd5e1; margin: 0 0 24px; }
    .rc-news-form {
        max-width: 680px; margin: 0 auto;
        display: grid; grid-template-columns: 1fr 1fr auto; gap: 12px; align-items: end;
        text-align: left;
    }
    .rc-news-form label { display: block; font-size: 0.74rem; font-weight: 700; color: #cbd5e1; margin-bottom: 5px; }
    .rc-news-form input {
        width: 100%; height: 46px; border-radius: 10px;
        border: 1px solid rgba(147, 197, 253, 0.25); background: rgba(7, 24, 48, 0.72);
        color: #ffffff; padding: 0 14px; font-size: 0.85rem; outline: none;
    }
    .rc-news-form input:focus { border-color: #60a5fa; }
    .rc-news-btn {
        height: 46px; padding: 0 24px; border-radius: 10px; border: none;
        background: #ffffff; color: #0b2a52; font-weight: 800; font-size: 0.85rem;
        cursor: pointer; display: inline-flex; align-items: center; gap: 8px;
        transition: background 0.15s ease, transform 0.15s ease;
    }
    .rc-news-btn:hover { background: #e2e8f0; transform: translateY(-1px); }

    @media (max-width: 900px) {
        .rc-story-grid, .rc-app-card, .rc-news-form { grid-template-columns: 1fr; }
        .rc-phones-trio { display: none; }
    }

    @media (max-width: 1024px) {
        .dx-search-inner { grid-template-columns: 1fr 1fr; }
        .dx-field { border-right: none; border-bottom: 1px solid #e2e8f0; padding: 8px 6px; }
        .dx-search-btn { grid-column: span 2; width: 100%; }
        .dx-pillars { grid-template-columns: repeat(2, 1fr); }
        .dx-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .dx-hero { min-height: 360px; padding: 36px 0 88px; }
        .dx-hero h1 { font-size: clamp(1.65rem, 7vw, 2.2rem); }
        .dx-hero p { font-size: 0.88rem; margin-bottom: 20px; }
        .dx-hero-cta { padding: 12px 20px; font-size: 0.78rem; }
        .dx-search-wrap { margin-top: -64px; }
        .dx-search-shell { padding: 0 10px 10px; border-radius: 16px; }
        .dx-search-tabs { flex-wrap: wrap; gap: 4px; padding: 6px 2px 4px; overflow-x: visible; }
        .dx-tab { flex: 1 1 auto; justify-content: center; padding: 9px 10px; font-size: 0.74rem; gap: 6px; border-radius: 10px; }
        .dx-search-inner, .dx-pillars, .dx-grid { grid-template-columns: 1fr; }
        .dx-search-btn { grid-column: span 1; }
    }
</style>

<main>
    <!-- 1. Full-Bleed Scenic Coastal Highway Hero Banner -->
    <section class="dx-hero">
        <div class="sf-container" style="width:100%;">
            <div class="dx-hero-copy">
                <h1>
                    <?php echo e($siteCfg['hero_title'] ?: 'Trouvez la Voiture Parfaite'); ?><br>
                    Pour Chaque <span class="hl">Trajet</span>
                </h1>
                <p>
                    <?php echo e($siteCfg['hero_subtitle'] ?: 'Explorez notre large gamme de véhicules récents et profitez de la liberté de voyager partout au Maroc à votre rythme.'); ?>
                </p>
                <a href="<?php echo e($selfUrl . '&page=reserver'); ?>" class="dx-hero-cta">
                    <span>Réserver Maintenant</span>
                    <i class="fa-solid fa-circle-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- 2. Overlapping Dark-Frame Booking Search Bar -->
    <div class="sf-container dx-search-wrap">
        <div class="dx-search-shell">
            <div class="dx-search-tabs">
                <button type="button" class="dx-tab active" onclick="dxSwitchMode(this, 'short')"><i class="fa-solid fa-car-side"></i> Louer une voiture</button>
                <button type="button" class="dx-tab" onclick="dxSwitchMode(this, 'long')"><i class="fa-regular fa-calendar-check"></i> Location Longue Durée</button>
                <button type="button" class="dx-tab" onclick="dxSwitchMode(this, 'corp')"><i class="fa-solid fa-briefcase"></i> Location Entreprise</button>
            </div>
            <form action="site.php" method="GET" class="dx-search-inner">
                <input type="hidden" name="tenant" value="<?php echo e($tenantSlug); ?>">
                <input type="hidden" name="page" value="flotte">
                <input type="hidden" name="mode" id="dxRentMode" value="short">

                <div class="dx-field">
                    <label><i class="fa-solid fa-location-dot mr-1" style="color:#0b2a52;"></i> Lieu de prise en charge</label>
                    <select name="agence">
                        <option value="">Toutes les agences / Aéroports</option>
                        <?php foreach ($agencies as $ag): ?>
                            <option value="<?php echo (int)$ag['id']; ?>"><?php echo e($ag['ville']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="dx-field">
                    <label>Date de départ</label>
                    <input type="date" name="from" value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="dx-field">
                    <label>Heure départ</label>
                    <input type="time" name="h_from" value="10:00">
                </div>

                <div class="dx-field">
                    <label>Date de retour</label>
                    <input type="date" name="to" value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>" min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="dx-field">
                    <label>Heure retour</label>
                    <input type="time" name="h_to" value="10:00">
                </div>

                <button type="submit" class="dx-search-btn">Rechercher</button>
            </form>
        </div>
    </div>

    <!-- 3. 4-Column Trust Pillars -->
    <div class="sf-container">
        <div class="dx-pillars">
            <div class="dx-pillar">
                <div class="dx-pillar-ic"><i class="fa-solid fa-shield-halved"></i></div>
                <div>
                    <h4>Meilleur Prix Garanti</h4>
                    <p>Des tarifs clairs et compétitifs sans aucun frais caché dès la réservation.</p>
                </div>
            </div>
            <div class="dx-pillar">
                <div class="dx-pillar-ic"><i class="fa-regular fa-calendar-xmark"></i></div>
                <div>
                    <h4>Annulation Gratuite</h4>
                    <p>Modifiez ou annulez votre réservation facilement et en toute flexibilité.</p>
                </div>
            </div>
            <div class="dx-pillar">
                <div class="dx-pillar-ic"><i class="fa-solid fa-car"></i></div>
                <div>
                    <h4>Large Choix (<?php echo count($vehicles); ?> véh.)</h4>
                    <p>Citadines, SUV, berlines et prestige entretenus et contrôlés avant chaque départ.</p>
                </div>
            </div>
            <div class="dx-pillar">
                <div class="dx-pillar-ic"><i class="fa-solid fa-headset"></i></div>
                <div>
                    <h4>Assistance 24/7</h4>
                    <p>Notre équipe reste disponible à tout moment par téléphone ou WhatsApp.</p>
                </div>
            </div>
        </div>

        <!-- 4. Live Popular Fleet Grid -->
        <div class="dx-sec-head">
            <div>
                <h2>Nos Véhicules Populaires</h2>
                <div style="font-size:0.86rem; color:var(--gp-text-muted); margin-top:4px;">Disponibilité en temps réel · Réservation immédiate avec contrat officiel</div>
            </div>
            <a href="<?php echo e($selfUrl . '&page=flotte'); ?>" style="font-weight:800; color:#0b2a52; text-decoration:none; font-size:0.88rem;">
                Voir toute la flotte <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="dx-grid">
            <?php foreach ($featuredCars as $car):
                $cImg = (!empty($car['image']) && file_exists(__DIR__ . '/../image/car/' . $car['image']))
                    ? 'image/car/' . $car['image']
                    : 'img/hero-car-topdown.png';
            ?>
            <div class="dx-car-card">
                <div>
                    <div class="dx-car-img">
                        <img src="<?php echo e($cImg); ?>" alt="<?php echo e($car['marque'] . ' ' . $car['modele']); ?>">
                    </div>
                    <h3 class="dx-car-title"><?php echo e(trim(($car['marque'] ?? '') . ' ' . ($car['modele'] ?? ''))); ?></h3>
                    <div class="dx-car-meta">
                        <?php echo e($car['cat_name'] ?: 'Confort'); ?> · <?php echo e($car['Carburant'] ?: 'Diesel'); ?> · <?php echo e($car['agence_ville'] ?: 'Agence'); ?>
                    </div>
                </div>
                <div class="dx-car-foot">
                    <div class="dx-price">
                        <?php echo number_format((float)$car['prix_jour'], 0, ',', ' '); ?> <?php echo e($currency); ?> <small>/ jour</small>
                    </div>
                    <a href="<?php echo e($selfUrl . '&page=reserver&car=' . (int)$car['id']); ?>" class="dx-search-btn" style="padding: 9px 16px; font-size: 0.74rem; text-decoration:none;">
                        Réserver
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 5. Rentcars-Inspired Dark Navy Band: Freedom Banner + Mobile App Download + Email Rewards -->
    <section class="rc-band">
        <div class="sf-container">
            <!-- Scenic Freedom Banner -->
            <div class="rc-freedom-banner">
                <div class="rc-freedom-brand"><?php echo e($companyName); ?> <span>· Maroc</span></div>
                <div class="rc-freedom-stats">
                    <div>
                        <strong><?php echo max(1, count($agencies)); ?>+ agences &amp; villes</strong>
                        <small>pour choisir votre point de départ</small>
                    </div>
                    <div>
                        <strong>Plus de <?php echo max(1, count($vehicles)); ?> véhicules</strong>
                        <small>récents, assurés et prêts à partir</small>
                    </div>
                </div>
            </div>

            <!-- Split Story Row -->
            <div class="rc-story-grid">
                <h3>La liberté qu'il vous faut pour explorer le Maroc</h3>
                <p>
                    <strong><?php echo e($companyName); ?></strong> vous accompagne pour transformer chaque déplacement en une expérience fluide et sereine — avec la liberté de rouler en toute sécurité, des véhicules contrôlés avant chaque remise des clés et un service client disponible 24/7. Recherchez, comparez et réservez votre voiture en quelques secondes, au meilleur tarif garanti.
                </p>
            </div>

            <!-- Download Our App Banner with 3 Overlapping iPhones -->
            <div class="rc-app-card">
                <div class="rc-app-left">
                    <h3>Téléchargez notre application maintenant</h3>
                    <p>Comparez les tarifs et réservez votre véhicule où que vous soyez. Rapide, fluide et connecté en temps réel.</p>
                    <div class="rc-store-badges">
                        <a href="<?php echo e($selfUrl . '&page=reserver'); ?>" class="rc-store-btn">
                            <i class="fa-brands fa-google-play" style="color:#60a5fa;"></i>
                            <div><small>DISPONIBLE SUR</small><strong>Google Play</strong></div>
                        </a>
                        <a href="<?php echo e($selfUrl . '&page=reserver'); ?>" class="rc-store-btn">
                            <i class="fa-brands fa-apple"></i>
                            <div><small>TÉLÉCHARGER SUR</small><strong>App Store</strong></div>
                        </a>
                    </div>
                </div>
                <div class="rc-phones-trio" aria-hidden="true">
                    <div class="rc-mini-phone">
                        <div style="font-size:0.55rem; font-weight:800; color:#0b2a52; margin-bottom:6px;">Mes locations</div>
                        <div style="background:#dcfce7; color:#166534; font-size:0.48rem; font-weight:700; padding:3px 5px; border-radius:4px; margin-bottom:5px;">Confirmée ✓</div>
                        <div style="height:26px; background:#f2f5fa; border-radius:5px; margin-bottom:5px;"></div>
                        <div style="height:26px; background:#f2f5fa; border-radius:5px;"></div>
                    </div>
                    <div class="rc-mini-phone center">
                        <div style="font-size:0.62rem; font-weight:900; color:#ffffff; text-align:center; margin-bottom:10px;"><?php echo e($companyName); ?></div>
                        <div style="background:#ffffff; border-radius:8px; padding:6px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:6px;">
                            <div style="font-size:0.5rem; color:#64748b; margin-bottom:4px;">Rechercher une voiture</div>
                            <div style="background:#1d4ed8; color:#fff; text-align:center; font-size:0.52rem; font-weight:700; padding:4px; border-radius:5px;">Rechercher</div>
                        </div>
                        <img src="img/hero-car-topdown.png" alt="" style="width:100%; height:44px; object-fit:contain;">
                    </div>
                    <div class="rc-mini-phone">
                        <div style="font-size:0.55rem; font-weight:800; color:#0b2a52; margin-bottom:6px;">Tarifs Live</div>
                        <div style="height:24px; background:#f2f5fa; border-radius:5px; margin-bottom:5px;"></div>
                        <div style="background:#0b2a52; color:#fff; font-size:0.5rem; font-weight:700; text-align:center; padding:4px; border-radius:5px;">Réserver</div>
                    </div>
                </div>
            </div>

            <!-- Email Rewards / Newsletter Subscription Card (Live Connected to DB) -->
            <div class="rc-news-card">
                <div class="rc-news-ic"><i class="fa-regular fa-envelope"></i></div>
                <h3>Les meilleures offres arrivent d'abord par e-mail</h3>
                <p>Inscrivez-vous pour débloquer nos remises exclusives, codes promo et offres longue durée.</p>
                <form id="rcNewsForm" class="rc-news-form" onsubmit="return rcSubmitNewsletter(event)">
                    <input type="hidden" name="action" value="newsletter">
                    <input type="hidden" name="tenant" value="<?php echo e($tenantSlug); ?>">
                    <input type="hidden" name="_csrf" value="<?php echo e(gp_csrf_token()); ?>">
                    <div>
                        <label>Nom</label>
                        <input type="text" name="name" placeholder="Ex : Karim Bennani">
                    </div>
                    <div>
                        <label>Email *</label>
                        <input type="email" name="email" required placeholder="exemple@email.com">
                    </div>
                    <button type="submit" class="rc-news-btn">
                        <span>S'inscrire</span>
                        <i class="fa-regular fa-envelope"></i>
                    </button>
                </form>
                <div id="rcNewsMsg" style="display:none; max-width:680px; margin:12px auto 0; font-size:0.82rem; padding:8px 12px; border-radius:8px;"></div>
                <div style="font-size:0.72rem; color:#94a3b8; margin-top:14px;">
                    Vous recevrez les offres exclusives de <?php echo e($companyName); ?>. Désinscription en 1 clic à tout moment.
                </div>
            </div>
        </div>
    </section>
</main>

<script>
function dxSwitchMode(btn, mode) {
    document.querySelectorAll('.dx-tab').forEach(function(t){ t.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    var inp = document.getElementById('dxRentMode');
    if (inp) inp.value = mode;
}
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
