    <!-- Unified Footer -->
    <footer class="sf-footer">
        <div class="sf-container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="sf-brand mb-3">
                        <span class="sf-brand-logo"><img src="<?php echo e($logoFile); ?>" alt="<?php echo e($companyName); ?>"></span>
                        <span><?php echo e($companyName); ?></span>
                    </div>
                    <p class="sf-muted" style="font-size:0.85rem; line-height:1.65; max-width:320px;">
                        Location de voitures récentes et entretenues. Réservation instantanée en ligne, transparence totale et assistance 24h/24.
                    </p>
                    <div class="d-flex flex-wrap mt-3" style="gap:6px;">
                        <span class="sf-pill" style="font-size:0.72rem; cursor:default;"><i class="fa-solid fa-shield-halved" style="color:var(--gp-success);"></i> Flotte Vérifiée</span>
                        <span class="sf-pill" style="font-size:0.72rem; cursor:default;"><i class="fa-solid fa-headset" style="color:var(--gp-primary);"></i> Assistance 24/7</span>
                        <span class="sf-pill" style="font-size:0.72rem; cursor:default;"><i class="fa-solid fa-rotate-left" style="color:var(--gp-warning);"></i> Annulation 48h</span>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 mb-4">
                    <h6 class="font-weight-bold mb-3" style="font-size:0.86rem;">Flotte Automobile</h6>
                    <ul class="list-unstyled" style="line-height:2.1;">
                        <li><a href="<?php echo e($sfUrl('flotte')); ?>">Tous les véhicules</a></li>
                        <?php foreach (array_slice($categories, 0, 5) as $fCat): ?>
                            <li><a href="<?php echo e($sfUrl('flotte', ['cat' => (int)$fCat['id']])); ?>"><?php echo e($fCat['categorie']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4 mb-4">
                    <h6 class="font-weight-bold mb-3" style="font-size:0.86rem;">Nos Agences</h6>
                    <ul class="list-unstyled" style="line-height:2.1;">
                        <?php foreach (array_slice($agencies, 0, 5) as $fAg): ?>
                            <li><a href="<?php echo e($sfUrl('agences') . '#ag-' . (int)$fAg['id']); ?>"><i class="fa-solid fa-location-dot mr-1" style="color:var(--gp-primary); font-size:0.75rem;"></i><?php echo e($fAg['ville']); ?></a></li>
                        <?php endforeach; ?>
                        <?php if (empty($agencies)): ?>
                            <li><span class="sf-muted" style="font-size:0.84rem;"><?php echo e($ville ?: 'Agence principale'); ?></span></li>
                        <?php endif; ?>
                        <?php if (!empty($mainCitySlug) && $mainCitySlug !== 'maroc'): ?>
                            <li><a href="/location-voiture/<?php echo e($mainCitySlug); ?>/" class="sf-muted" style="font-size:0.8rem;">Location voiture <?php echo e($mainCity); ?></a></li>
                        <?php endif; ?>
                        <li><a href="/location-voiture/" class="sf-muted" style="font-size:0.8rem;">Toutes les agences partenaires</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4 mb-4">
                    <h6 class="font-weight-bold mb-3" style="font-size:0.86rem;">Offres Privilèges</h6>
                    <p class="sf-muted mb-2" style="font-size:0.8rem;">Recevez nos tarifs exclusifs et réductions longue durée.</p>
                    <form id="sfNewsletterForm">
                        <div class="mb-2">
                            <input type="email" id="sfNewsEmail" class="sf-input" style="height:40px;" placeholder="Votre adresse e-mail" required>
                        </div>
                        <button type="submit" class="sf-btn-primary w-100" style="padding:9px 14px; font-size:0.82rem;">S'abonner</button>
                        <div id="sfNewsMsg" class="mt-2" style="font-size:0.76rem;"></div>
                    </form>
                </div>
            </div>

            <div class="pt-3 mt-2 d-flex flex-wrap justify-content-between align-items-center" style="border-top:1px solid var(--gp-border); gap:12px; font-size:0.78rem;">
                <span class="sf-muted">&copy; <?php echo date('Y'); ?> <?php echo e($companyName); ?>. Propulsé par <a href="/" style="color:var(--gp-primary); font-weight:700;">SA Rent Car</a> (logiciel de location de voitures).</span>
                <div class="d-flex flex-wrap" style="gap:16px;">
                    <?php if (!empty($siteCfg['instagram'])): ?><a href="<?php echo e($siteCfg['instagram']); ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram mr-1"></i>Instagram</a><?php endif; ?>
                    <?php if (!empty($siteCfg['facebook'])): ?><a href="<?php echo e($siteCfg['facebook']); ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook mr-1"></i>Facebook</a><?php endif; ?>
                    <?php if ($whatsappNum !== ''): ?><a href="https://wa.me/<?php echo e($whatsappNum); ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp mr-1"></i>WhatsApp</a><?php endif; ?>
                    <a href="/login.php" rel="nofollow">Connexion Agence</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
    (function () {
        var html = document.documentElement;
        var key = 'gp_sf_theme_<?php echo e($tenantSlug); ?>';
        var saved = localStorage.getItem(key);
        if (saved === 'light') html.setAttribute('data-theme', 'light');
        else if (saved === 'dark') html.removeAttribute('data-theme');

        var toggle = document.getElementById('sfThemeToggle');
        if (toggle) {
            toggle.addEventListener('click', function () {
                var isLight = html.getAttribute('data-theme') === 'light';
                if (isLight) {
                    html.removeAttribute('data-theme');
                    localStorage.setItem(key, 'dark');
                } else {
                    html.setAttribute('data-theme', 'light');
                    localStorage.setItem(key, 'light');
                }
            });
        }

        var nf = document.getElementById('sfNewsletterForm');
        if (nf) {
            nf.addEventListener('submit', function (e) {
                e.preventDefault();
                var email = document.getElementById('sfNewsEmail').value.trim();
                var msgEl = document.getElementById('sfNewsMsg');
                var body = new URLSearchParams({
                    action: 'newsletter',
                    tenant: <?php echo json_encode($tenantSlug); ?>,
                    _csrf: <?php echo json_encode($csrfToken); ?>,
                    email: email
                });
                fetch('api/storefront.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                    body: body.toString()
                }).then(function (r) { return r.json(); }).then(function (res) {
                    msgEl.style.color = res.ok ? 'var(--gp-success)' : 'var(--gp-danger)';
                    msgEl.textContent = res.message || '';
                    if (res.ok) document.getElementById('sfNewsEmail').value = '';
                }).catch(function () {
                    msgEl.style.color = 'var(--gp-danger)';
                    msgEl.textContent = 'Erreur de connexion.';
                });
            });
        }
    })();
    </script>
</body>
</html>
