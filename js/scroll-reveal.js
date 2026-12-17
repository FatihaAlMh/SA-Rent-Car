/**
 * SA Rent Car — Lightweight 60fps Scroll-Reveal ("Pop-In") Engine
 * Automatically animates sections and staggered cards as they enter the viewport.
 * Respects prefers-reduced-motion and never leaves elements invisible.
 */
(function () {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    var style = document.createElement('style');
    style.textContent =
        '.gp-reveal{opacity:0;transform:translateY(26px) scale(0.985);' +
        'transition:opacity 0.62s cubic-bezier(0.22,1,0.36,1),transform 0.62s cubic-bezier(0.22,1,0.36,1);' +
        'will-change:opacity,transform;}' +
        '.gp-reveal.gp-in{opacity:1;transform:translateY(0) scale(1);}' +
        '@keyframes gpFloatSlow{0%,100%{transform:translateY(0)}50%{transform:translateY(-7px)}}' +
        '.gp-float-slow{animation:gpFloatSlow 5.5s ease-in-out infinite;}';
    document.head.appendChild(style);

    function initReveal() {
        var selectors = [
            // SaaS Homepage elements
            '.cb-sec-head', '.cb-demo-card', '.cb-card', '.cb-plan', '.cb-banner',
            '.cb-faq-item', '.cb-orbit-wrap', '.gp-erp-browser', '.gp-srv-item',
            // Storefront elements
            '.dx-search-shell', '.ho-sec-head', '.ho-city-card', '.ho-value-card',
            '.ho-faq-item', '.ho-news-card'
        ];
        var nodes = document.querySelectorAll(selectors.join(','));
        if (!nodes.length) return;

        // Assign subtle stagger within the same parent grid
        var parentCounters = new WeakMap();
        nodes.forEach(function (el) {
            var rect = el.getBoundingClientRect();
            // Elements already visible above the fold pop in gently immediately
            el.classList.add('gp-reveal');
            var parent = el.parentElement;
            var idx = parent ? (parentCounters.get(parent) || 0) : 0;
            if (parent) parentCounters.set(parent, idx + 1);
            var delay = Math.min(idx, 5) * 75;
            el.style.transitionDelay = delay + 'ms';
            if (rect.top < window.innerHeight * 0.92) {
                requestAnimationFrame(function () { el.classList.add('gp-in'); });
            }
        });

        // Subtle float on hero device mockups if present
        document.querySelectorAll('.cb-phone-left, .cb-phone-right').forEach(function (p, i) {
            p.classList.add('gp-float-slow');
            p.style.animationDelay = (i * 1.4) + 's';
        });

        if (!('IntersectionObserver' in window)) {
            nodes.forEach(function (el) { el.classList.add('gp-in'); });
            return;
        }

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('gp-in');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -36px 0px' });

        nodes.forEach(function (el) {
            if (!el.classList.contains('gp-in')) {
                io.observe(el);
            }
        });

        // Safety fallback: ensure nothing stays hidden after 2.5s if observer is throttled
        setTimeout(function () {
            nodes.forEach(function (el) {
                if (el.getBoundingClientRect().top < window.innerHeight) {
                    el.classList.add('gp-in');
                }
            });
        }, 1200);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initReveal);
    } else {
        initReveal();
    }
})();
