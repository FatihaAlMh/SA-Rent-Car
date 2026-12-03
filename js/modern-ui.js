/**
 * GeoParc Helios UI Interactions
 * - Dark (default) / Light theme toggle & persistence
 * - Sidebar accordion & active route highlighting
 * - Mobile sidebar drawer
 * - Global Command Palette (Ctrl+K)
 * - CSV table export helper
 */
(function () {
    'use strict';

    // 1. Theme (Royal Blue Light by default; Dark Royal Navy when 'dark')
    function isLight() {
        return document.documentElement.getAttribute('data-theme') === 'light';
    }

    if (localStorage.getItem('gp_theme') !== 'dark') {
        document.documentElement.setAttribute('data-theme', 'light');
    } else {
        document.documentElement.removeAttribute('data-theme');
    }

    function updateThemeIcon() {
        var btn = document.getElementById('gpThemeToggle');
        if (!btn) return;
        if (isLight()) {
            btn.innerHTML = '<i class="fa-solid fa-moon"></i>';
            btn.title = 'Passer en mode sombre';
        } else {
            btn.innerHTML = '<i class="fa-solid fa-sun"></i>';
            btn.title = 'Passer en mode clair';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // 0b. Immediately initialize Bootstrap-Select (.selectpicker) on DOMContentLoaded
        // so selects never stay hidden waiting for external CDN window.load
        if (window.jQuery && window.jQuery.fn && typeof window.jQuery.fn.selectpicker === 'function') {
            window.jQuery('select.selectpicker').each(function () {
                var $el = window.jQuery(this);
                if (!$el.data('selectpicker')) {
                    $el.selectpicker();
                }
            });
        } else {
            document.querySelectorAll('select.selectpicker').forEach(function (sel) {
                sel.classList.remove('selectpicker', 'bs-select-hidden');
                sel.style.display = 'block';
            });
        }

        // 0. Ultra-fluid non-blocking top progress bar (replaces slow #loading-wrapper)
        var oldLoader = document.getElementById('loading-wrapper');
        if (oldLoader) oldLoader.remove();

        var bar = document.createElement('div');
        bar.id = 'gpProgressBar';
        document.body.appendChild(bar);

        document.addEventListener('click', function (e) {
            var a = e.target.closest('a[href]');
            if (!a) return;
            var href = a.getAttribute('href') || '';
            if (
                href === '' || href.charAt(0) === '#' ||
                href.indexOf('javascript:') === 0 ||
                a.target === '_blank' ||
                a.hasAttribute('download') ||
                a.getAttribute('data-toggle') ||
                e.ctrlKey || e.metaKey || e.shiftKey
            ) return;
            bar.classList.add('active');
            bar.style.width = '72%';
        });

        window.addEventListener('pageshow', function () {
            bar.classList.remove('active');
            bar.style.width = '0%';
        });

        updateThemeIcon();

        var themeBtn = document.getElementById('gpThemeToggle');
        if (themeBtn) {
            themeBtn.addEventListener('click', function () {
                if (isLight()) {
                    document.documentElement.removeAttribute('data-theme');
                    localStorage.setItem('gp_theme', 'dark');
                } else {
                    document.documentElement.setAttribute('data-theme', 'light');
                    localStorage.setItem('gp_theme', 'light');
                }
                updateThemeIcon();
                window.dispatchEvent(new CustomEvent('gp:themechange', { detail: { light: isLight() } }));
            });
        }

        // 2. Sidebar Accordion & Active Highlighting (exact path + query match)
        var hasServerActive = !!document.querySelector('.gp-sidebar .gp-nav-link.active-page');
        var currentFile = (window.location.pathname.split('/').pop() || 'index.php').toLowerCase();
        var currentParams = new URLSearchParams(window.location.search);
        var currentView = (currentParams.get('view') || '').toLowerCase();
        var sidebarLinks = document.querySelectorAll('.gp-sidebar a[href]');
        if (!hasServerActive) {
            sidebarLinks.forEach(function (a) {
                var rawHref = (a.getAttribute('href') || '').trim();
                if (!rawHref || rawHref.charAt(0) === '#') return;
                var parts = rawHref.split('?');
                var hrefFile = parts[0].toLowerCase();
                if (!hrefFile || hrefFile !== currentFile) return;
                var linkView = '';
                if (parts[1]) {
                    linkView = (new URLSearchParams(parts[1]).get('view') || '').toLowerCase();
                }
                if (linkView !== currentView) return;
                a.classList.add('active-page');
                var grp = a.closest('.gp-nav-group');
                if (grp) {
                    grp.classList.add('open', 'has-active');
                }
            });
        } else {
            document.querySelectorAll('.gp-sidebar a.active-page').forEach(function (a) {
                var grp = a.closest('.gp-nav-group');
                if (grp) grp.classList.add('open', 'has-active');
            });
        }

        document.querySelectorAll('.gp-group-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var grp = btn.closest('.gp-nav-group');
                if (!grp) return;
                var wasOpen = grp.classList.contains('open');
                document.querySelectorAll('.gp-nav-group.open').forEach(function (other) {
                    if (other !== grp) other.classList.remove('open');
                });
                grp.classList.toggle('open', !wasOpen);
            });
        });

        // 3. Mobile Sidebar Drawer
        var sidebar = document.getElementById('gpSidebar');
        var sbBackdrop = document.getElementById('gpSidebarBackdrop');
        var mobileBtn = document.getElementById('gpMobileMenuBtn');

        function closeSidebar() {
            if (sidebar) sidebar.classList.remove('open');
            if (sbBackdrop) sbBackdrop.classList.remove('open');
        }
        if (mobileBtn) {
            mobileBtn.addEventListener('click', function () {
                if (sidebar) sidebar.classList.toggle('open');
                if (sbBackdrop) sbBackdrop.classList.toggle('open');
            });
        }
        if (sbBackdrop) sbBackdrop.addEventListener('click', closeSidebar);

        // 4. Command Palette (Ctrl+K)
        var backdrop = document.getElementById('gpCmdBackdrop');
        var cmdInput = document.getElementById('gpCmdInput');
        var cmdResults = document.getElementById('gpCmdResults');
        var searchTrigger = document.getElementById('gpSearchTrigger');
        var debounceTimer = null;

        function openCmd() {
            if (!backdrop) return;
            backdrop.classList.add('open');
            if (cmdInput) {
                cmdInput.value = '';
                cmdInput.focus();
            }
            renderQuickActions();
        }

        function closeCmd() {
            if (backdrop) backdrop.classList.remove('open');
        }

        function renderQuickActions() {
            if (!cmdResults) return;
            cmdResults.innerHTML =
                '<div class="gp-cmd-group-title">Actions rapides</div>' +
                '<a class="gp-cmd-item" href="add_contrat.php"><span><i class="fa-solid fa-file-signature mr-2"></i>Nouveau contrat de location</span><span class="gp-pill gp-pill-primary">Créer</span></a>' +
                '<a class="gp-cmd-item" href="check_vehicule.php"><span><i class="fa-solid fa-calendar-check mr-2"></i>Vérifier disponibilité d\'un véhicule</span><span class="gp-pill gp-pill-success">Dispo</span></a>' +
                '<a class="gp-cmd-item" href="fleet_operations.php"><span><i class="fa-solid fa-rotate-left mr-2"></i>Suivi des retours &amp; contrats en cours</span><span class="gp-pill gp-pill-warning">Ops</span></a>' +
                '<a class="gp-cmd-item" href="fleet_analytics.php"><span><i class="fa-solid fa-chart-line mr-2"></i>Rentabilité &amp; ROI par véhicule</span><span class="gp-pill gp-pill-info">Analytics</span></a>' +
                '<a class="gp-cmd-item" href="add_client.php"><span><i class="fa-solid fa-user-plus mr-2"></i>Ajouter un client</span><span class="gp-pill gp-pill-primary">Client</span></a>';
        }

        function escapeHtml(s) {
            return String(s || '').replace(/[&<>"']/g, function (c) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
            });
        }

        if (searchTrigger) searchTrigger.addEventListener('click', openCmd);
        if (backdrop) {
            backdrop.addEventListener('click', function (e) {
                if (e.target === backdrop) closeCmd();
            });
        }

        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                if (backdrop && backdrop.classList.contains('open')) closeCmd();
                else openCmd();
            } else if (e.key === 'Escape') {
                closeCmd();
                closeSidebar();
            }
        });

        if (cmdInput) {
            cmdInput.addEventListener('input', function () {
                var q = cmdInput.value.trim();
                clearTimeout(debounceTimer);
                if (q.length < 2) {
                    renderQuickActions();
                    return;
                }
                cmdResults.innerHTML = '<div class="gp-cmd-empty"><i class="fa-solid fa-spinner fa-spin mr-2"></i>Recherche en cours…</div>';
                debounceTimer = setTimeout(function () {
                    fetch('api/global_search.php?q=' + encodeURIComponent(q), { credentials: 'same-origin' })
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            var html = '';
                            var groups = [
                                { key: 'vehicules', title: 'Véhicules', icon: 'fa-car' },
                                { key: 'clients', title: 'Clients', icon: 'fa-user' },
                                { key: 'contrats', title: 'Contrats', icon: 'fa-file-contract' },
                                { key: 'factures', title: 'Factures', icon: 'fa-file-invoice-dollar' }
                            ];
                            var total = 0;
                            groups.forEach(function (g) {
                                var list = data[g.key] || [];
                                if (list.length > 0) {
                                    total += list.length;
                                    html += '<div class="gp-cmd-group-title">' + g.title + '</div>';
                                    list.forEach(function (item) {
                                        html += '<a class="gp-cmd-item" href="' + escapeHtml(item.url) + '">' +
                                            '<span><i class="fa-solid ' + g.icon + ' mr-2"></i><strong>' + escapeHtml(item.title) + '</strong> <small class="text-muted ml-1">' + escapeHtml(item.subtitle) + '</small></span>' +
                                            (item.badge ? '<span class="gp-pill gp-pill-primary">' + escapeHtml(item.badge) + '</span>' : '') +
                                            '</a>';
                                    });
                                }
                            });
                            if (total === 0) {
                                html = '<div class="gp-cmd-empty">Aucun résultat pour « ' + escapeHtml(q) + ' »</div>';
                            }
                            cmdResults.innerHTML = html;
                        })
                        .catch(function () {
                            cmdResults.innerHTML = '<div class="gp-cmd-empty text-danger">Erreur lors de la recherche.</div>';
                        });
                }, 180);
            });
        }
    });

    // 5. Global CSV Export helper
    window.gpExportTableCSV = function (tableSelector, filename) {
        var table = document.querySelector(tableSelector);
        if (!table) return;
        var rows = table.querySelectorAll('tr');
        var csv = [];
        rows.forEach(function (row) {
            var cols = row.querySelectorAll('th, td');
            var line = [];
            cols.forEach(function (col) {
                var txt = (col.innerText || '').replace(/\s+/g, ' ').trim().replace(/"/g, '""');
                line.push('"' + txt + '"');
            });
            csv.push(line.join(';'));
        });
        var blob = new Blob(['\uFEFF' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = filename || 'export-geoparc.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    };
})();
