<?php
// Storefront Page 2: Nos Véhicules / Flotte Automobile (Live DB + Sidebar Filters + Side-by-Side Comparator)
$fuelCounts = [];
$catCounts  = [];
$maxRate    = 500;
foreach ($vehicles as $v) {
    $f = trim((string)($v['Carburant'] ?: 'Diesel'));
    $fuelCounts[$f] = ($fuelCounts[$f] ?? 0) + 1;
    $cid = (int)$v['id_categorie'];
    $catCounts[$cid] = ($catCounts[$cid] ?? 0) + 1;
    if ((float)$v['prix_jour'] > $maxRate) {
        $maxRate = (int)ceil((float)$v['prix_jour'] / 50) * 50;
    }
}
$maxRate = max(1000, $maxRate);
$agenceFilter = isset($_GET['agence']) ? (int)$_GET['agence'] : 0;
?>
<main style="padding: 36px 0 20px;">
    <div class="sf-container">
        <!-- Breadcrumb & Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:10px; font-size:0.82rem;">
            <div class="sf-muted">
                <a href="<?php echo e($selfUrl . '&page=accueil'); ?>" class="sf-muted">Accueil</a>
                <span class="mx-2">/</span>
                <strong style="color:var(--gp-text);">Nos Véhicules</strong>
            </div>
            <span class="sf-pill" style="cursor:default; color:var(--gp-success); border-color:rgba(52,211,153,0.35);">
                <i class="fa-solid fa-circle" style="font-size:0.55rem;"></i>
                <?php echo count($vehicles); ?> véhicule(s) disponible(s) immédiatement
            </span>
        </div>

        <div class="row align-items-end mb-4" style="row-gap:16px;">
            <div class="col-lg-7">
                <div class="sf-eyebrow mb-2">Catalogue Officiel <?php echo date('Y'); ?></div>
                <h1 style="font-size:clamp(1.8rem, 3.6vw, 2.6rem); font-weight:800; letter-spacing:-0.03em; margin:0 0 8px;">Notre Flotte de Véhicules Disponibles</h1>
                <p class="sf-muted mb-0" style="font-size:0.92rem;">Modèles récents, climatisés et révisés selon les standards constructeurs avant chaque remise de clés.</p>
            </div>
            <div class="col-lg-5">
                <div class="d-flex flex-wrap justify-content-lg-end" style="gap:8px;">
                    <span class="sf-card px-3 py-2" style="border-radius:12px; font-size:0.78rem;"><i class="fa-solid fa-gauge-high mr-1" style="color:var(--gp-primary);"></i><strong>100% Illimité</strong></span>
                    <span class="sf-card px-3 py-2" style="border-radius:12px; font-size:0.78rem;"><i class="fa-solid fa-shield-halved mr-1" style="color:var(--gp-primary);"></i><strong>Option Zéro Franchise</strong></span>
                    <span class="sf-card px-3 py-2" style="border-radius:12px; font-size:0.78rem;"><i class="fa-solid fa-plane mr-1" style="color:var(--gp-primary);"></i><strong>Livraison Aéroport</strong></span>
                </div>
            </div>
        </div>

        <!-- Category Pills -->
        <div class="d-flex flex-wrap mb-4" style="gap:8px;" id="flotteCatBar">
            <button type="button" class="sf-pill <?php echo $catFilter === 0 ? 'active' : ''; ?> js-fl-cat" data-cat="0">
                Tous les modèles (<?php echo count($vehicles); ?>)
            </button>
            <?php foreach ($categories as $cat):
                $cid = (int)$cat['id'];
            ?>
            <button type="button" class="sf-pill <?php echo $catFilter === $cid ? 'active' : ''; ?> js-fl-cat" data-cat="<?php echo $cid; ?>">
                <?php echo e($cat['categorie']); ?> (<?php echo (int)($catCounts[$cid] ?? 0); ?>)
            </button>
            <?php endforeach; ?>
        </div>

        <div class="row" style="row-gap:22px;">
            <!-- Left Filter Sidebar -->
            <div class="col-lg-3">
                <div class="sf-card p-4" style="position:sticky; top:86px;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0" style="font-weight:800;"><i class="fa-solid fa-sliders mr-2" style="color:var(--gp-primary);"></i>Filtres Précis</h6>
                        <button type="button" id="btnResetFilters" class="btn btn-link btn-sm p-0" style="color:var(--gp-primary); font-size:0.78rem;">Réinitialiser</button>
                    </div>

                    <div class="mb-3">
                        <label class="sf-label">Recherche rapide</label>
                        <input type="text" id="flSearch" class="sf-input" style="height:40px;" placeholder="Marque, modèle...">
                    </div>

                    <!-- Availability Dates (Server-backed reload) -->
                    <form method="GET" action="site.php" class="mb-3 pb-3" style="border-bottom:1px solid var(--gp-border);">
                        <input type="hidden" name="tenant" value="<?php echo e($tenantSlug); ?>">
                        <input type="hidden" name="page" value="flotte">
                        <label class="sf-label">Vérifier disponibilité par dates</label>
                        <div class="mb-2">
                            <input type="date" name="from" class="sf-input" style="height:38px; font-size:0.82rem;" value="<?php echo e($dateFrom); ?>" min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="mb-2">
                            <input type="date" name="to" class="sf-input" style="height:38px; font-size:0.82rem;" value="<?php echo e($dateTo); ?>" min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <button type="submit" class="sf-btn-outline w-100" style="padding:7px 12px; font-size:0.78rem;">
                            <i class="fa-regular fa-calendar-check mr-1"></i> Filtrer disponibilité
                        </button>
                    </form>

                    <!-- Fuel Filter -->
                    <div class="mb-3 pb-3" style="border-bottom:1px solid var(--gp-border);">
                        <label class="sf-label">Motorisation &amp; Carburant</label>
                        <?php foreach ($fuelCounts as $fuelName => $fCnt): ?>
                        <label class="d-flex justify-content-between align-items-center mb-2" style="font-size:0.83rem; cursor:pointer;">
                            <span class="d-inline-flex align-items-center" style="gap:8px;">
                                <input type="checkbox" class="js-fl-fuel" value="<?php echo e(strtolower($fuelName)); ?>">
                                <?php echo e($fuelName); ?>
                            </span>
                            <span class="sf-muted" style="font-size:0.75rem;"><?php echo $fCnt; ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>

                    <!-- Max Daily Budget -->
                    <?php if ($showPrices): ?>
                    <div class="mb-3 pb-3" style="border-bottom:1px solid var(--gp-border);">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="sf-label mb-0">Budget max / jour</label>
                            <strong id="flBudgetVal" style="font-size:0.82rem; color:var(--gp-primary);"><?php echo $maxRate . ' ' . e($currency); ?></strong>
                        </div>
                        <input type="range" id="flBudget" min="150" max="<?php echo $maxRate; ?>" step="50" value="<?php echo $maxRate; ?>" class="w-100" style="accent-color:var(--gp-primary);">
                    </div>
                    <?php endif; ?>

                    <!-- Agency Filter -->
                    <div class="mb-3">
                        <label class="sf-label">Agence de prise en charge</label>
                        <select id="flAgence" class="sf-select" style="height:40px;">
                            <option value="0">Toutes les agences</option>
                            <?php foreach ($agencies as $ag): ?>
                                <option value="<?php echo (int)$ag['id']; ?>" <?php echo $agenceFilter === (int)$ag['id'] ? 'selected' : ''; ?>>
                                    <?php echo e($ag['ville']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Promo Callout -->
                    <div class="p-3" style="border-radius:14px; background:var(--gp-primary-soft); border:1px solid var(--gp-primary-ring); font-size:0.78rem;">
                        <div style="font-weight:800; color:var(--gp-primary);" class="mb-1"><i class="fa-solid fa-tag mr-1"></i>FORMULE SÉRÉNITÉ</div>
                        -15% immédiat dès 7 jours de location consécutifs dans notre tunnel de réservation.
                    </div>
                </div>
            </div>

            <!-- Right Fleet Grid -->
            <div class="col-lg-9">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:10px;">
                    <div style="font-size:0.9rem;"><strong id="flResultCount"><?php echo count($vehicles); ?></strong> modèle(s) affiché(s)</div>
                    <div class="d-flex align-items-center" style="gap:8px;">
                        <span class="sf-muted" style="font-size:0.8rem;">Trier par :</span>
                        <select id="flSort" class="sf-select" style="width:auto; height:38px; font-size:0.82rem;">
                            <option value="price_asc">Prix croissant</option>
                            <option value="price_desc">Prix décroissant</option>
                            <option value="name_asc">Marque A → Z</option>
                        </select>
                    </div>
                </div>

                <!-- Floating Comparator Bar (hidden until >= 1 selected) -->
                <div id="compareBar" class="sf-card p-3 mb-3 d-none justify-content-between align-items-center" style="border-color:var(--gp-primary); background:var(--gp-surface-2); gap:12px;">
                    <div>
                        <strong style="font-size:0.88rem;"><i class="fa-solid fa-scale-balanced mr-2" style="color:var(--gp-primary);"></i>Comparateur de Véhicules</strong>
                        <div class="sf-muted" style="font-size:0.78rem;"><span id="compareCount">0</span> véhicule(s) sélectionné(s) (max 3)</div>
                    </div>
                    <div class="d-flex" style="gap:8px;">
                        <button type="button" id="btnClearCompare" class="sf-btn-outline" style="padding:7px 14px; font-size:0.78rem;">Vider</button>
                        <button type="button" id="btnOpenCompare" class="sf-btn-primary" style="padding:7px 16px; font-size:0.78rem;">Comparer Côte à Côte <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <div class="row" id="flGrid" style="row-gap:20px;">
                    <?php foreach ($vehicles as $car):
                        $carImg = (!empty($car['image']) && file_exists(__DIR__ . '/../image/car/' . $car['image']))
                            ? 'image/car/' . $car['image']
                            : '';
                        $carName = trim($car['marque'] . ' ' . $car['modele']);
                        $bookHref = $selfUrl . '&page=reserver&vehicule=' . (int)$car['id'];
                        if ($dateFrom !== '') $bookHref .= '&from=' . urlencode($dateFrom);
                        if ($dateTo !== '') $bookHref .= '&to=' . urlencode($dateTo);
                    ?>
                    <div class="col-md-6 js-fl-card"
                         data-id="<?php echo (int)$car['id']; ?>"
                         data-name="<?php echo e(strtolower($carName)); ?>"
                         data-label="<?php echo e($carName); ?>"
                         data-cat="<?php echo (int)$car['id_categorie']; ?>"
                         data-cat-name="<?php echo e($car['cat_name'] ?: 'Standard'); ?>"
                         data-fuel="<?php echo e(strtolower(trim((string)($car['Carburant'] ?: 'Diesel')))); ?>"
                         data-fuel-label="<?php echo e($car['Carburant'] ?: 'Diesel'); ?>"
                         data-doors="<?php echo (int)($car['nbr_porte_vehicule'] ?: 5); ?>"
                         data-agence="<?php echo (int)($car['id_agence'] ?? 0); ?>"
                         data-agence-name="<?php echo e($car['agence_ville'] ?: ($ville ?: 'Centrale')); ?>"
                         data-price="<?php echo (float)$car['prix_jour']; ?>"
                         data-img="<?php echo e($carImg); ?>"
                         data-book="<?php echo e($bookHref); ?>">
                        <div class="sf-card sf-card-hover h-100 d-flex flex-column">
                            <div class="sf-car-img">
                                <?php if ($carImg !== ''): ?>
                                    <img src="<?php echo e($carImg); ?>" alt="<?php echo e($carName); ?>" loading="lazy">
                                <?php else: ?>
                                    <i class="fa-solid fa-car-side fa-4x" style="color:var(--gp-primary); opacity:0.5;"></i>
                                <?php endif; ?>
                                <span class="sf-car-badge"><?php echo e($car['cat_name'] ?: 'Standard'); ?></span>
                                <label class="sf-avail-badge mb-0" style="cursor:pointer; background:rgba(18,15,23,0.82); color:var(--gp-text); border-color:rgba(255,255,255,0.2);">
                                    <input type="checkbox" class="js-compare-chk mr-1" value="<?php echo (int)$car['id']; ?>"> Comparer
                                </label>
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h5 class="mb-0" style="font-weight:800; font-size:1.08rem;"><?php echo e($carName); ?></h5>
                                    <span class="sf-muted" style="font-size:0.74rem;"><?php echo e($car['matricule']); ?></span>
                                </div>
                                <div class="sf-muted mb-3" style="font-size:0.8rem;">
                                    Climatisation · Contrôle mécanique vérifié · Agence <?php echo e($car['agence_ville'] ?: ($ville ?: 'Centrale')); ?>
                                </div>

                                <div class="sf-specs-grid mb-3">
                                    <div><span>Portes</span><strong><?php echo (int)($car['nbr_porte_vehicule'] ?: 5); ?> Portes</strong></div>
                                    <div><span>Carburant</span><strong><?php echo e($car['Carburant'] ?: 'Diesel'); ?></strong></div>
                                    <div><span>Kilométrage</span><strong>Illimité</strong></div>
                                </div>

                                <div class="mt-auto pt-3 d-flex justify-content-between align-items-center" style="border-top:1px solid var(--gp-border); gap:10px;">
                                    <?php if ($showPrices): ?>
                                    <div>
                                        <div class="sf-muted" style="font-size:0.72rem;">À partir de</div>
                                        <div style="font-size:1.3rem; font-weight:800; color:var(--gp-primary);">
                                            <?php echo number_format((float)$car['prix_jour'], 0, ',', ' '); ?> <small style="font-size:0.75rem; color:var(--gp-text-muted);"><?php echo e($currency); ?>/j</small>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <div style="font-weight:700; color:var(--gp-primary);">Sur devis</div>
                                    <?php endif; ?>
                                    <div class="d-flex" style="gap:6px;">
                                        <?php if ($allowBooking): ?>
                                        <a href="<?php echo e($bookHref); ?>" class="sf-btn-primary" style="padding:9px 18px;">Réserver</a>
                                        <?php else: ?>
                                        <a href="<?php echo e($selfUrl . '&page=agences#quote-form'); ?>" class="sf-btn-outline" style="padding:9px 14px;">Devis</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div id="flEmptyState" class="sf-card p-5 text-center d-none">
                    <i class="fa-solid fa-car-side fa-2x mb-2" style="color:var(--gp-primary);"></i>
                    <h5 style="font-weight:800;">Aucun véhicule ne correspond à vos filtres</h5>
                    <p class="sf-muted mb-3">Essayez d'élargir votre budget ou de réinitialiser les critères.</p>
                    <button type="button" class="sf-btn-primary" id="btnResetFiltersEmpty">Afficher toute la flotte</button>
                </div>
            </div>
        </div>

        <!-- Included Guarantees Strip -->
        <section class="mt-5 pt-4">
            <div class="text-center mb-4">
                <div class="sf-eyebrow mb-2">Transparence Totale</div>
                <h3 style="font-weight:800;">Chaque Location Comprend Sans Supplément</h3>
            </div>
            <div class="row" style="row-gap:14px;">
                <?php
                $inc = [
                    ['fa-road', 'Kilométrage 100% Illimité', 'Roulez librement sans aucune limite de distance ni surfacturation.'],
                    ['fa-sparkles', 'Désinfection & Nettoyage Pro', 'Intérieur aspiré, désinfecté et carrosserie impeccable avant chaque départ.'],
                    ['fa-wrench', 'Assistance Dépannage 24/7', 'Équipe dédiée joignable à toute heure avec remplacement rapide en cas d\'imprévu.'],
                    ['fa-lock', 'Caution Transparente', 'Conditions claires et déblocage immédiat dès la restitution du véhicule.'],
                ];
                foreach ($inc as $it):
                ?>
                <div class="col-lg-3 col-sm-6">
                    <div class="sf-card p-4 h-100">
                        <i class="fa-solid <?php echo $it[0]; ?> fa-lg mb-3" style="color:var(--gp-primary);"></i>
                        <h6 style="font-weight:800;"><?php echo $it[1]; ?></h6>
                        <p class="sf-muted mb-0" style="font-size:0.82rem; line-height:1.55;"><?php echo $it[2]; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>

<!-- Side-by-Side Comparator Modal -->
<div class="modal fade" id="compareModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background:var(--gp-surface); color:var(--gp-text); border:1px solid var(--gp-border-strong); border-radius:20px;">
            <div class="modal-header" style="border-bottom:1px solid var(--gp-border);">
                <h5 class="modal-title" style="font-weight:800;"><i class="fa-solid fa-scale-balanced mr-2" style="color:var(--gp-primary);"></i>Comparateur Côte à Côte</h5>
                <button type="button" class="close" data-dismiss="modal" style="color:var(--gp-text);"><span>&times;</span></button>
            </div>
            <div class="modal-body" id="compareModalBody"></div>
        </div>
    </div>
</div>

<script>
(function () {
    var activeCat = '<?php echo (int)$catFilter; ?>';
    var currency = <?php echo json_encode($currency); ?>;
    var cards = Array.prototype.slice.call(document.querySelectorAll('.js-fl-card'));
    var grid = document.getElementById('flGrid');

    function applyFilters() {
        var q = (document.getElementById('flSearch').value || '').trim().toLowerCase();
        var fuels = Array.prototype.slice.call(document.querySelectorAll('.js-fl-fuel:checked')).map(function (c) { return c.value; });
        var budgetEl = document.getElementById('flBudget');
        var maxP = budgetEl ? parseFloat(budgetEl.value) : 999999;
        var ag = document.getElementById('flAgence').value;
        var sort = document.getElementById('flSort').value;

        var visible = [];
        cards.forEach(function (c) {
            var okCat = (activeCat === '0' || c.getAttribute('data-cat') === activeCat);
            var okQ = (q === '' || c.getAttribute('data-name').indexOf(q) !== -1 || c.getAttribute('data-cat-name').toLowerCase().indexOf(q) !== -1);
            var okFuel = (fuels.length === 0 || fuels.indexOf(c.getAttribute('data-fuel')) !== -1);
            var okPrice = (parseFloat(c.getAttribute('data-price')) <= maxP);
            var okAg = (ag === '0' || c.getAttribute('data-agence') === ag);
            var show = okCat && okQ && okFuel && okPrice && okAg;
            c.style.display = show ? '' : 'none';
            if (show) visible.push(c);
        });

        visible.sort(function (a, b) {
            if (sort === 'price_desc') return parseFloat(b.getAttribute('data-price')) - parseFloat(a.getAttribute('data-price'));
            if (sort === 'name_asc') return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
            return parseFloat(a.getAttribute('data-price')) - parseFloat(b.getAttribute('data-price'));
        });
        visible.forEach(function (c) { grid.appendChild(c); });

        document.getElementById('flResultCount').textContent = String(visible.length);
        document.getElementById('flEmptyState').classList.toggle('d-none', visible.length > 0);
    }

    document.querySelectorAll('.js-fl-cat').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.js-fl-cat').forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            activeCat = this.getAttribute('data-cat');
            applyFilters();
        });
    });

    document.getElementById('flSearch').addEventListener('input', applyFilters);
    document.querySelectorAll('.js-fl-fuel').forEach(function (c) { c.addEventListener('change', applyFilters); });
    document.getElementById('flAgence').addEventListener('change', applyFilters);
    document.getElementById('flSort').addEventListener('change', applyFilters);

    var budgetEl = document.getElementById('flBudget');
    if (budgetEl) {
        budgetEl.addEventListener('input', function () {
            document.getElementById('flBudgetVal').textContent = this.value + ' ' + currency;
            applyFilters();
        });
    }

    function resetAll() {
        activeCat = '0';
        document.querySelectorAll('.js-fl-cat').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-cat') === '0'); });
        document.getElementById('flSearch').value = '';
        document.querySelectorAll('.js-fl-fuel').forEach(function (c) { c.checked = false; });
        document.getElementById('flAgence').value = '0';
        if (budgetEl) {
            budgetEl.value = budgetEl.max;
            document.getElementById('flBudgetVal').textContent = budgetEl.max + ' ' + currency;
        }
        applyFilters();
    }
    document.getElementById('btnResetFilters').addEventListener('click', resetAll);
    document.getElementById('btnResetFiltersEmpty').addEventListener('click', resetAll);

    // Side-by-side Comparator
    var compareIds = [];
    function updateCompareBar() {
        var bar = document.getElementById('compareBar');
        document.getElementById('compareCount').textContent = String(compareIds.length);
        bar.classList.toggle('d-none', compareIds.length === 0);
        bar.classList.toggle('d-flex', compareIds.length > 0);
    }
    document.querySelectorAll('.js-compare-chk').forEach(function (chk) {
        chk.addEventListener('change', function () {
            var id = this.value;
            if (this.checked) {
                if (compareIds.length >= 3) {
                    this.checked = false;
                    alert('Vous pouvez comparer jusqu\'à 3 véhicules simultanément.');
                    return;
                }
                if (compareIds.indexOf(id) === -1) compareIds.push(id);
            } else {
                compareIds = compareIds.filter(function (x) { return x !== id; });
            }
            updateCompareBar();
        });
    });
    document.getElementById('btnClearCompare').addEventListener('click', function () {
        compareIds = [];
        document.querySelectorAll('.js-compare-chk').forEach(function (c) { c.checked = false; });
        updateCompareBar();
    });
    document.getElementById('btnOpenCompare').addEventListener('click', function () {
        var selected = cards.filter(function (c) { return compareIds.indexOf(c.getAttribute('data-id')) !== -1; });
        var html = '<div class="table-responsive"><table class="table table-bordered mb-0" style="color:var(--gp-text); border-color:var(--gp-border);"><thead><tr><th>Critère</th>';
        selected.forEach(function (c) {
            html += '<th><strong>' + c.getAttribute('data-label') + '</strong></th>';
        });
        html += '</tr></thead><tbody>';
        var rows = [
            ['Catégorie', 'data-cat-name'],
            ['Carburant', 'data-fuel-label'],
            ['Portes', 'data-doors'],
            ['Agence', 'data-agence-name'],
            ['Tarif / jour', 'data-price']
        ];
        rows.forEach(function (r) {
            html += '<tr><td class="sf-muted">' + r[0] + '</td>';
            selected.forEach(function (c) {
                var val = c.getAttribute(r[1]);
                if (r[1] === 'data-price') val = '<strong style="color:var(--gp-primary);">' + Math.round(parseFloat(val)) + ' ' + currency + '/j</strong>';
                html += '<td>' + val + '</td>';
            });
            html += '</tr>';
        });
        html += '<tr><td></td>';
        selected.forEach(function (c) {
            html += '<td><a href="' + c.getAttribute('data-book') + '" class="sf-btn-primary w-100" style="padding:7px 12px; font-size:0.8rem;">Réserver</a></td>';
        });
        html += '</tr></tbody></table></div>';
        document.getElementById('compareModalBody').innerHTML = html;
        $('#compareModal').modal('show');
    });

    applyFilters();
})();
</script>
