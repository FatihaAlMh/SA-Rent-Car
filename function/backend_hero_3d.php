<?php
/**
 * SA Rent Car — Animated 3D Movement Top-Down Car Hero Banner for Backend Dashboards
 * Expected optional variables:
 *   $hero3dBadge, $hero3dTitle, $hero3dSub, $hero3dMetric1Label, $hero3dMetric1Val,
 *   $hero3dMetric2Label, $hero3dMetric2Val, $hero3dCtaLabel, $hero3dCtaUrl
 */
$__hBadge = $hero3dBadge ?? 'SA Rent Car · Pilotage Temps Réel';
$__hTitle = $hero3dTitle ?? 'Votre flotte en mouvement';
$__hSub   = $hero3dSub   ?? 'Suivi en direct des véhicules, contrats, clients et réservations web.';
$__m1L    = $hero3dMetric1Label ?? 'Véhicules';
$__m1V    = $hero3dMetric1Val   ?? '0';
$__m2L    = $hero3dMetric2Label ?? 'Contrats';
$__m2V    = $hero3dMetric2Val   ?? '0';
$__ctaL   = $hero3dCtaLabel ?? '';
$__ctaU   = $hero3dCtaUrl   ?? '';
?>
<style>
.gp-bhero3d {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    padding: 24px 30px;
    margin-bottom: 22px;
    background: linear-gradient(135deg, #f2f5fa 0%, #e7eef9 55%, #dbe7f8 100%);
    border: 1px solid rgba(11, 42, 82, 0.12);
    box-shadow: 0 20px 42px -24px rgba(11, 42, 82, 0.25);
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 20px;
    align-items: center;
}
[data-theme="dark"] .gp-bhero3d {
    background: linear-gradient(135deg, #0b1933 0%, #0f254a 60%, #153366 100%);
    border-color: rgba(96, 165, 250, 0.22);
}
.gp-bhero3d-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(11, 42, 82, 0.08);
    color: #0b2a52;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin-bottom: 10px;
}
[data-theme="dark"] .gp-bhero3d-badge {
    background: rgba(147, 197, 253, 0.14);
    color: #93c5fd;
}
.gp-bhero3d-title {
    margin: 0 0 6px;
    font-size: clamp(1.3rem, 2.1vw, 1.75rem);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.02em;
    color: #0b2a52;
}
[data-theme="dark"] .gp-bhero3d-title { color: #f8fafc; }
.gp-bhero3d-sub {
    margin: 0 0 16px;
    font-size: 0.82rem;
    color: #475569;
    line-height: 1.5;
    max-width: 440px;
}
[data-theme="dark"] .gp-bhero3d-sub { color: #cbd5e1; }
.gp-bhero3d-stats {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
}
.gp-bhero3d-pill {
    background: rgba(255, 255, 255, 0.85);
    border: 1px solid rgba(11, 42, 82, 0.1);
    border-radius: 14px;
    padding: 8px 14px;
    display: inline-flex;
    flex-direction: column;
}
[data-theme="dark"] .gp-bhero3d-pill {
    background: rgba(15, 23, 42, 0.55);
    border-color: rgba(148, 163, 184, 0.2);
}
.gp-bhero3d-pill small { font-size: 0.68rem; font-weight: 700; color: #64748b; text-transform: uppercase; }
.gp-bhero3d-pill strong { font-size: 1rem; font-weight: 800; color: #0b2a52; }
[data-theme="dark"] .gp-bhero3d-pill strong { color: #ffffff; }
.gp-bhero3d-stage {
    position: relative;
    min-height: 175px;
    display: flex;
    align-items: center;
    justify-content: center;
    perspective: 1100px;
}
.gp-bhero3d-ring {
    position: absolute;
    width: 320px;
    height: 110px;
    border-radius: 50%;
    border: 1.5px dashed rgba(29, 78, 216, 0.28);
    transform: rotateX(72deg);
    animation: gpHeroSpin 18s linear infinite;
    pointer-events: none;
}
.gp-bhero3d-track {
    position: absolute;
    width: 85%;
    height: 2px;
    bottom: 22px;
    background: linear-gradient(90deg, transparent 0%, rgba(29,78,216,0.45) 50%, transparent 100%);
    animation: gpRoadPulse 2.4s ease-in-out infinite;
    pointer-events: none;
}
.gp-bhero3d-car-wrap {
    transform-style: preserve-3d;
    transition: transform 0.22s ease-out;
    animation: gpCarCruise 4.6s ease-in-out infinite;
    will-change: transform;
}
.gp-bhero3d-car {
    width: 100%;
    max-width: 400px;
    max-height: 175px;
    object-fit: contain;
    filter: drop-shadow(0 24px 18px rgba(11, 42, 82, 0.34));
    user-select: none;
    pointer-events: none;
}
@keyframes gpCarCruise {
    0%, 100% { transform: translateX(0px) translateY(0px) rotateZ(-0.6deg); }
    50%      { transform: translateX(-10px) translateY(-6px) rotateZ(0.8deg); }
}
@keyframes gpHeroSpin {
    from { transform: rotateX(72deg) rotateZ(0deg); }
    to   { transform: rotateX(72deg) rotateZ(360deg); }
}
@keyframes gpRoadPulse {
    0%, 100% { opacity: 0.35; transform: scaleX(0.85); }
    50%      { opacity: 0.9;  transform: scaleX(1.05); }
}
@media (max-width: 991px) {
    .gp-bhero3d { grid-template-columns: 1fr; padding: 20px; }
    .gp-bhero3d-stage { min-height: 140px; }
}
</style>

<div class="gp-bhero3d" id="gpBackendHero3D">
    <div>
        <div class="gp-bhero3d-badge">
            <i class="fa-solid fa-cube"></i> <?php echo htmlspecialchars($__hBadge, ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <h2 class="gp-bhero3d-title"><?php echo htmlspecialchars($__hTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
        <p class="gp-bhero3d-sub"><?php echo htmlspecialchars($__hSub, ENT_QUOTES, 'UTF-8'); ?></p>
        <div class="gp-bhero3d-stats">
            <div class="gp-bhero3d-pill">
                <small><?php echo htmlspecialchars($__m1L, ENT_QUOTES, 'UTF-8'); ?></small>
                <strong><?php echo htmlspecialchars((string)$__m1V, ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
            <div class="gp-bhero3d-pill">
                <small><?php echo htmlspecialchars($__m2L, ENT_QUOTES, 'UTF-8'); ?></small>
                <strong><?php echo htmlspecialchars((string)$__m2V, ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
            <?php if ($__ctaL !== '' && $__ctaU !== ''): ?>
            <a href="<?php echo htmlspecialchars($__ctaU, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary btn-sm px-3" style="border-radius:999px; background:#0b2a52; border-color:#0b2a52;">
                <?php echo htmlspecialchars($__ctaL, ENT_QUOTES, 'UTF-8'); ?> <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="gp-bhero3d-stage">
        <div class="gp-bhero3d-ring"></div>
        <div class="gp-bhero3d-track"></div>
        <div class="gp-bhero3d-car-wrap" id="gpBackendHeroCarWrap">
            <img src="img/hero-car-topdown.png" alt="SA Rent Car 3D Fleet" class="gp-bhero3d-car">
        </div>
    </div>
</div>

<script>
(function(){
    var box = document.getElementById('gpBackendHero3D');
    var wrap = document.getElementById('gpBackendHeroCarWrap');
    if (!box || !wrap) return;
    box.addEventListener('mousemove', function(e){
        var r = box.getBoundingClientRect();
        var rx = ((e.clientY - r.top) / r.height - 0.5) * -14;
        var ry = ((e.clientX - r.left) / r.width - 0.5) * 18;
        wrap.style.animationPlayState = 'paused';
        wrap.style.transform = 'rotateX(' + rx.toFixed(1) + 'deg) rotateY(' + ry.toFixed(1) + 'deg) translateZ(18px) scale(1.03)';
    });
    box.addEventListener('mouseleave', function(){
        wrap.style.transform = '';
        wrap.style.animationPlayState = 'running';
    });
})();
</script>
