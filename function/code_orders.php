<?php
/**
 * Paid Extra Service: Custom Domain Storefront Codebase Orders (saas_code_orders)
 * - Requires payment proof (facture / reçu) uploaded by Tenant Admin before SaaS Owner can deliver.
 * - Generates a lightweight, pure Storefront-only ZIP connected live to SA Rent Car's API
 *   (no ERP code, no DB credentials — all data stays live on SA Rent Car).
 */

if (!function_exists('gp_code_order_default_price')) {
    function gp_code_order_default_price(): float
    {
        return 2500.00;
    }
}

if (!function_exists('gp_ensure_code_orders_table')) {
    function gp_ensure_code_orders_table(PDO $conn): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $conn->exec("
            CREATE TABLE IF NOT EXISTS saas_code_orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                tenant_id INT NOT NULL,
                order_ref VARCHAR(40) NOT NULL,
                custom_domain VARCHAR(180) NOT NULL,
                notes TEXT NULL,
                price_mad DECIMAL(13,2) NOT NULL DEFAULT 2500.00,
                payment_status ENUM('pending','paid') NOT NULL DEFAULT 'pending',
                status ENUM('pending_payment','in_progress','delivered','cancelled') NOT NULL DEFAULT 'pending_payment',
                payment_proof_file VARCHAR(255) NULL,
                payment_proof_original_name VARCHAR(255) NULL,
                payment_proof_uploaded_at DATETIME NULL,
                package_file VARCHAR(255) NULL,
                package_original_name VARCHAR(255) NULL,
                admin_notes TEXT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                delivered_at DATETIME NULL,
                UNIQUE KEY uq_code_order_ref (order_ref),
                KEY idx_code_order_tenant (tenant_id, created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        $alters = [
            "ADD COLUMN IF NOT EXISTS `payment_proof_file` VARCHAR(255) NULL AFTER `status`",
            "ADD COLUMN IF NOT EXISTS `payment_proof_original_name` VARCHAR(255) NULL AFTER `payment_proof_file`",
            "ADD COLUMN IF NOT EXISTS `payment_proof_uploaded_at` DATETIME NULL AFTER `payment_proof_original_name`",
        ];
        foreach ($alters as $a) {
            try { $conn->exec("ALTER TABLE `saas_code_orders` {$a}"); } catch (Throwable $e) {}
        }
        $done = true;
    }
}

if (!function_exists('gp_list_tenant_code_orders')) {
    function gp_list_tenant_code_orders(PDO $conn, int $tenantId): array
    {
        gp_ensure_code_orders_table($conn);
        $st = $conn->prepare("SELECT * FROM saas_code_orders WHERE tenant_id = ? ORDER BY created_at DESC, id DESC");
        $st->execute([$tenantId]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}

if (!function_exists('gp_list_all_code_orders')) {
    function gp_list_all_code_orders(PDO $conn): array
    {
        gp_ensure_code_orders_table($conn);
        $sql = "
            SELECT o.*, t.name AS tenant_name, t.slug AS tenant_slug, t.email AS tenant_email
            FROM saas_code_orders o
            LEFT JOIN saas_tenants t ON t.id = o.tenant_id
            ORDER BY FIELD(o.status, 'pending_payment', 'in_progress', 'delivered', 'cancelled'), o.created_at DESC
        ";
        return $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}

if (!function_exists('gp_generate_tenant_site_zip')) {
    /**
     * Generates a pure Storefront-only ZIP connected live to SA Rent Car SaaS API.
     * Contains NO ERP files and NO DB credentials — all fleet/agencies/bookings stay live on SA Rent Car.
     */
    function gp_generate_tenant_site_zip(PDO $conn, int $tenantId, string $customDomain, string $destZipPath): bool
    {
        if (!class_exists('ZipArchive')) {
            return false;
        }
        $dir = dirname($destZipPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $zip = new ZipArchive();
        if ($zip->open($destZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return false;
        }

        $tStmt = $conn->prepare("SELECT id, name, slug, email FROM saas_tenants WHERE id = ? LIMIT 1");
        $tStmt->execute([$tenantId]);
        $tenant = $tStmt->fetch(PDO::FETCH_ASSOC) ?: ['id' => $tenantId, 'name' => 'SA Rent Car', 'slug' => 'tenant-' . $tenantId, 'email' => ''];

        $siteCfg = function_exists('gp_get_site_settings') ? gp_get_site_settings($conn, $tenantId) : [];

        $cStmt = $conn->prepare("SELECT nom_ste, ville, tel, email, devis FROM compte WHERE tenant_id = ? ORDER BY id DESC LIMIT 1");
        $cStmt->execute([$tenantId]);
        $compte = $cStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $slug        = (string)($tenant['slug'] ?: 'tenant-' . $tenantId);
        $brandName   = (string)($compte['nom_ste'] ?: $tenant['name']);
        $domainLabel = trim($customDomain) !== '' ? $customDomain : ($slug . '.votre-domaine.com');
        $accent      = $siteCfg['accent_color'] ?? '#1d4ed8';
        $theme       = ($siteCfg['default_theme'] ?? 'light') === 'dark' ? 'dark' : 'light';

        $scheme  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host    = $_SERVER['HTTP_HOST'] ?? 'localhost:8085';
        $apiBase = $scheme . '://' . $host . '/api/remote_storefront.php';

        // 1. config.js (connects purely to SA Rent Car API — zero DB credentials!)
        $configJs = "window.SARENTCAR_CONFIG = " . json_encode([
            'apiUrl'        => $apiBase,
            'tenantSlug'    => $slug,
            'brandName'     => $brandName,
            'customDomain'  => $domainLabel,
            'accentColor'   => $accent,
            'defaultTheme'  => $theme,
            'mapLat'        => $siteCfg['map_lat'] ?? '33.5731',
            'mapLng'        => $siteCfg['map_lng'] ?? '-7.5898',
            'mapZoom'       => (int)($siteCfg['map_zoom'] ?? 13),
            'mapLabel'      => $siteCfg['map_label'] ?? $brandName,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . ";\n";
        $zip->addFromString('config.js', $configJs);

        // 2. tenant-config.json metadata
        $zip->addFromString('tenant-config.json', json_encode([
            'platform'      => 'SA Rent Car SaaS (Connected Storefront Only)',
            'tenant_id'     => $tenantId,
            'tenant_name'   => $brandName,
            'tenant_slug'   => $slug,
            'custom_domain' => $domainLabel,
            'api_endpoint'  => $apiBase . '?tenant=' . urlencode($slug),
            'site_settings' => $siteCfg,
            'generated_at'  => date('c'),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // 3. Standalone index.html (4-view SPA storefront connected live to SA Rent Car API!)
        $safeBrand = htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8');
        $safeAccent = htmlspecialchars($accent, ENT_QUOTES, 'UTF-8');
        $indexHtml = <<<HTML
<!doctype html>
<html lang="fr" data-theme="{$theme}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{$safeBrand} — Location de Voitures</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <style>
    :root{--primary:{$safeAccent};--bg:#f4f7fc;--surface:#fff;--surface2:#eff5ff;--text:#0f172a;--muted:#475569;--border:rgba(29,78,216,.12)}
    [data-theme="dark"]{--bg:#091124;--surface:#0f1b36;--surface2:#162547;--text:#f1f5f9;--muted:#94a3b8;--border:rgba(148,163,184,.16)}
    *{box-sizing:border-box}body{margin:0;font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--text)}
    .wrap{max-width:1200px;margin:0 auto;padding:0 20px}
    .nav{position:sticky;top:12px;z-index:100;background:var(--surface);border:1px solid var(--border);border-radius:999px;padding:10px 20px;margin:14px auto;max-width:1200px;display:flex;align-items:center;justify-content:space-between;gap:12px;box-shadow:0 12px 30px -15px rgba(29,78,216,.2)}
    .nav a{color:var(--muted);text-decoration:none;font-weight:700;font-size:.86rem;padding:8px 14px;border-radius:999px;cursor:pointer}
    .nav a.active,.btn{background:var(--primary);color:#fff!important;border:none;border-radius:12px;padding:10px 18px;font-weight:700;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:8px}
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:18px}
    .card{background:var(--surface);border:1px solid var(--border);border-radius:20px;overflow:hidden;box-shadow:0 14px 32px -18px rgba(29,78,216,.15)}
    .card img{width:100%;height:190px;object-fit:cover;display:block;background:var(--surface2)}
    .p{padding:18px}.muted{color:var(--muted);font-size:.86rem}
    input,select,textarea{width:100%;padding:10px 12px;border-radius:10px;border:1px solid var(--border);background:var(--surface2);color:var(--text);font-family:inherit;margin-bottom:10px}
    #agencyMap{height:360px;border-radius:18px;border:1px solid var(--border);margin-top:16px}
    .hidden{display:none}
  </style>
</head>
<body>
  <nav class="nav">
    <div style="display:flex;align-items:center;gap:10px;font-weight:800;"><img id="brandLogo" style="width:34px;height:34px;border-radius:50%;object-fit:contain"><span id="brandName">{$safeBrand}</span></div>
    <div style="display:flex;gap:6px;flex-wrap:wrap">
      <a class="active" data-view="home">Accueil</a>
      <a data-view="fleet">Nos Véhicules</a>
      <a data-view="agencies">Agences &amp; Carte</a>
      <a data-view="book">Réserver</a>
    </div>
  </nav>
  <main class="wrap" style="padding:24px 20px 60px">
    <section id="v-home">
      <div class="card p" style="padding:36px;margin-bottom:24px">
        <div id="heroEyebrow" style="color:var(--primary);font-weight:800;font-size:.78rem;text-transform:uppercase;margin-bottom:8px"></div>
        <h1 id="heroTitle" style="font-size:2.2rem;margin:0 0 12px"></h1>
        <p id="heroSub" class="muted" style="max-width:620px;margin-bottom:20px"></p>
        <button class="btn" onclick="showView('book')"><i class="fa-solid fa-bolt"></i> Réserver maintenant</button>
      </div>
      <div class="grid" id="homeFleet"></div>
    </section>
    <section id="v-fleet" class="hidden"><h2 style="margin-bottom:16px">Notre Flotte Live (SA Rent Car)</h2><div class="grid" id="fullFleet"></div></section>
    <section id="v-agencies" class="hidden"><h2 style="margin-bottom:16px">Nos Agences &amp; Localisation</h2><div class="grid" id="agenciesGrid"></div><div id="agencyMap"></div></section>
    <section id="v-book" class="hidden">
      <div class="card p" style="max-width:640px;margin:0 auto">
        <h2 style="margin-top:0">Réservation en ligne instantanée</h2>
        <div id="bookMsg" style="margin-bottom:12px;font-weight:700"></div>
        <form id="bookForm">
          <select name="vehicule_id" id="bkVeh" required></select>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px"><input type="date" name="date_livraison" required><input type="date" name="date_reception" required></div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px"><input name="prenom" placeholder="Prénom *" required><input name="nom" placeholder="Nom *" required></div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px"><input type="email" name="email" placeholder="Email *" required><input name="tel" placeholder="Téléphone / WhatsApp *" required></div>
          <input name="permis" placeholder="N° Permis de conduire *" required>
          <button type="submit" class="btn" style="width:100%;justify-content:center">Confirmer &amp; Générer Voucher</button>
        </form>
      </div>
    </section>
  </main>
  <footer class="wrap muted" style="padding:20px;text-align:center;border-top:1px solid var(--border)">
    &copy; <span id="yr"></span> <span id="ftBrand">{$safeBrand}</span> · Données synchronisées en temps réel avec <strong>SA Rent Car SaaS</strong>
  </footer>
  <script src="config.js"></script>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    document.getElementById('yr').textContent = new Date().getFullYear();
    var DATA = null, mapInit = false;
    function showView(v){
      ['home','fleet','agencies','book'].forEach(function(k){document.getElementById('v-'+k).classList.toggle('hidden', k!==v);});
      document.querySelectorAll('.nav a[data-view]').forEach(function(a){a.classList.toggle('active', a.dataset.view===v);});
      if(v==='agencies' && !mapInit && DATA){
        mapInit = true;
        var lat = parseFloat(DATA.settings.map_lat)||33.5731, lng = parseFloat(DATA.settings.map_lng)||-7.5898, z = parseInt(DATA.settings.map_zoom,10)||13;
        var m = L.map('agencyMap').setView([lat,lng], z);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(m);
        L.marker([lat,lng]).addTo(m).bindPopup('<strong>'+(DATA.settings.map_label||DATA.company.name)+'</strong>').openPopup();
      }
    }
    document.querySelectorAll('.nav a[data-view]').forEach(function(a){a.onclick=function(){showView(a.dataset.view);};});
    function carCard(c, cur){
      return '<div class="card">'+(c.image_url?'<img src="'+c.image_url+'" alt="">':'')+'<div class="p"><div class="muted">'+(c.cat_name||'Standard')+' · '+(c.Carburant||'Diesel')+'</div><h3 style="margin:4px 0 8px">'+c.marque+' '+c.modele+'</h3><div style="display:flex;justify-content:space-between;align-items:center"><strong style="color:var(--primary);font-size:1.2rem">'+Math.round(c.prix_jour)+' '+cur+'/j</strong><button class="btn" onclick="selectCar('+c.id+')">Réserver</button></div></div></div>';
    }
    function selectCar(id){document.getElementById('bkVeh').value=id;showView('book');}
    fetch(window.SARENTCAR_CONFIG.apiUrl + '?tenant=' + encodeURIComponent(window.SARENTCAR_CONFIG.tenantSlug))
      .then(function(r){return r.json();})
      .then(function(res){
        if(!res.ok) return;
        DATA = res;
        document.getElementById('brandLogo').src = res.company.logo_url;
        document.getElementById('brandName').textContent = res.company.name;
        document.getElementById('ftBrand').textContent = res.company.name;
        document.getElementById('heroEyebrow').textContent = res.settings.hero_eyebrow||'';
        document.getElementById('heroTitle').textContent = res.settings.hero_title||'';
        document.getElementById('heroSub').textContent = res.settings.hero_subtitle||'';
        var cur = res.company.currency||'MAD';
        document.getElementById('homeFleet').innerHTML = res.vehicles.slice(0,6).map(function(c){return carCard(c,cur);}).join('');
        document.getElementById('fullFleet').innerHTML = res.vehicles.map(function(c){return carCard(c,cur);}).join('');
        document.getElementById('agenciesGrid').innerHTML = res.agencies.map(function(a){return '<div class="card p"><h3 style="margin:0 0 6px">'+a.ville+'</h3><div class="muted">'+(a.adresse||'')+'</div><div style="margin-top:8px;font-weight:700">'+(a.tel||'')+'</div></div>';}).join('');
        document.getElementById('bkVeh').innerHTML = res.vehicles.map(function(c){return '<option value="'+c.id+'">'+c.marque+' '+c.modele+' ('+Math.round(c.prix_jour)+' '+cur+'/j)</option>';}).join('');
      });
    document.getElementById('bookForm').onsubmit=function(e){
      e.preventDefault();
      var fd = new URLSearchParams(new FormData(this));
      fd.set('action','book'); fd.set('tenant', window.SARENTCAR_CONFIG.tenantSlug);
      fetch(window.SARENTCAR_CONFIG.apiUrl, {method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:fd.toString()})
        .then(function(r){return r.json();}).then(function(res){
          var el = document.getElementById('bookMsg');
          el.style.color = res.ok ? '#059669' : '#e11d48';
          el.textContent = res.ok ? ('Confirmé ! Voucher : ' + res.voucher_code) : (res.message||'Erreur');
        });
    };
  </script>
</body>
</html>
HTML;
        $zip->addFromString('index.html', $indexHtml);

        // 4. Deployment README
        $readme = "SA Rent Car — Code Source Site Vitrine Connecté (Domaine Personnel)\n"
            . "====================================================================\n"
            . "Agence          : {$brandName} (slug: {$slug})\n"
            . "Domaine cible   : {$domainLabel}\n"
            . "API Connectée   : {$apiBase}?tenant={$slug}\n"
            . "Généré le       : " . date('Y-m-d H:i') . "\n\n"
            . "Architecture :\n"
            . "- Ce package contient UNIQUEMENT le code du site vitrine (index.html + config.js).\n"
            . "- Aucune base de données locale n'est nécessaire : vos véhicules, tarifs, agences,\n"
            . "  carte interactive et réservations restent 100% synchronisés en temps réel avec SA Rent Car.\n\n"
            . "Déploiement en 2 étapes :\n"
            . "1. Décompressez ce ZIP dans le dossier public_html de {$domainLabel}.\n"
            . "2. Ouvrez https://{$domainLabel} — votre site vitrine est en ligne et connecté à votre ERP !\n";
        $zip->addFromString('README_DEPLOIEMENT.txt', $readme);

        $zip->close();
        return is_file($destZipPath);
    }
}
