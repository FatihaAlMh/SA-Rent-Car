<?php
/**
 * SA Rent Car — Real Database Fleet Seeder & Secure Photo Importer
 * ------------------------------------------------------------------
 * - Replaces ALL old vehicle photos with matching high-resolution studio photos
 *   stored directly inside MySQL (`vehicule_media` LONGBLOB, never in open web folders).
 * - Adds realistic Moroccan rental vehicles across categories (Économique, Citadine,
 *   Berline, SUV, 4x4, Luxe, Pick-Up) if not already present.
 *
 * Usage (CLI):
 *   php cli/seed_fleet_media.php --tenant=1
 */

if (!function_exists('gp_run_fleet_media_seed')) {
    function gp_match_studio_photo(string $marque, string $modele, string $catName, string $seedDir): string
    {
        $hay = strtolower(trim($marque . ' ' . $modele . ' ' . $catName));
        $rules = [
            'hilux|pickup|pick-up|pikup|pick up|navara|l200|ranger' => 'toyota_hilux.jpg',
            'evoque|range rover|porsche|audi q|bmw x|touareg|4x4 luxe' => 'range_rover_evoque.jpg',
            'mercedes|classe c|class c|classe e|bmw|audi a|luxe|vip|prestige' => 'mercedes_c_class.jpg',
            'tucson|hyundai|sportage|tiguan|t-roc|qashqai|3008|suv' => 'hyundai_tucson.jpg',
            'duster|4x4|kadjar|koleos' => 'dacia_duster.jpg',
            'sandero|stepway|familiale|famillale|lodgy|jogger' => 'dacia_sandero.jpg',
            '208|peugeot|c3|corsa|polo|golf|fiesta|ibiza' => 'peugeot_208.jpg',
            'clio|renault|megane|i20|picanto|yaris|citadine' => 'renault_clio5.jpg',
            'logan|dacia|sedan|berline|accent|elantra|symbol|c-elysee' => 'dacia_logan.jpg',
        ];
        foreach ($rules as $pattern => $file) {
            if (preg_match('/' . $pattern . '/i', $hay)) {
                if (is_file($seedDir . '/' . $file)) {
                    return $seedDir . '/' . $file;
                }
            }
        }
        // Fallback by category/default
        foreach (['dacia_duster.jpg', 'dacia_logan.jpg', 'renault_clio5.jpg'] as $fb) {
            if (is_file($seedDir . '/' . $fb)) {
                return $seedDir . '/' . $fb;
            }
        }
        return '';
    }

    function gp_run_fleet_media_seed(PDO $conn, int $tenantId = 1, bool $addMissingModels = true): array
    {
        require_once dirname(__DIR__) . '/function/media.php';
        gp_ensure_vehicle_media_schema($conn);

        $seedDir = dirname(__DIR__) . '/storage/fleet_seed_photos';
        if (!is_dir($seedDir)) {
            return ['ok' => false, 'error' => 'Dossier storage/fleet_seed_photos introuvable.'];
        }

        // Stamp tenant session variable for MySQL BEFORE INSERT triggers
        try {
            $conn->exec('SET @gp_tenant_id = ' . (int)$tenantId);
        } catch (Throwable $e) {}

        // 1. Ensure clean categories exist for this tenant
        $catCatalog = ['Économique', 'Citadine', 'Berline', 'SUV', '4x4', 'Luxe', 'Pick-Up'];
        $catMap = [];
        $stCat = $conn->prepare('SELECT id, categorie FROM categorie WHERE tenant_id = ?');
        $stCat->execute([$tenantId]);
        foreach ($stCat->fetchAll(PDO::FETCH_ASSOC) as $c) {
            $catMap[strtolower(trim((string)$c['categorie']))] = (int)$c['id'];
        }
        foreach ($catCatalog as $cName) {
            $k = strtolower($cName);
            if (!isset($catMap[$k])) {
                $insC = $conn->prepare('INSERT INTO categorie (categorie, tenant_id) VALUES (?, ?)');
                $insC->execute([$cName, $tenantId]);
                $catMap[$k] = (int)$conn->lastInsertId();
            }
        }

        // Default agency for newly added vehicles
        $stAg = $conn->prepare('SELECT id FROM agence WHERE tenant_id = ? ORDER BY id ASC LIMIT 1');
        $stAg->execute([$tenantId]);
        $defaultAgId = (int)($stAg->fetchColumn() ?: 1);

        // 2. Update ALL existing vehicles with matching DB-stored studio photos
        $stExisting = $conn->prepare("
            SELECT v.id, v.marque, v.modele, COALESCE(g.categorie, '') AS cat_name
            FROM vehicule v
            LEFT JOIN categorie g ON g.id = v.id_categorie
            WHERE v.tenant_id = ?
            ORDER BY v.id ASC
        ");
        $stExisting->execute([$tenantId]);
        $existingCars = $stExisting->fetchAll(PDO::FETCH_ASSOC);

        $updatedPhotos = 0;
        $existingModels = [];
        foreach ($existingCars as $car) {
            $sig = strtolower(trim($car['marque'] . ' ' . $car['modele']));
            $existingModels[$sig] = true;
            $photoPath = gp_match_studio_photo((string)$car['marque'], (string)$car['modele'], (string)$car['cat_name'], $seedDir);
            if ($photoPath !== '') {
                $res = gp_save_vehicle_photo_db($conn, $tenantId, (int)$car['id'], $photoPath);
                if (!empty($res['ok'])) {
                    $updatedPhotos++;
                }
            }
        }

        // 3. Add curated realistic Moroccan rental models if not already in tenant's fleet
        $addedCars = 0;
        if ($addMissingModels) {
            $catalog = [
                ['marque' => 'Dacia',          'modele' => 'Logan 2024',           'cat' => 'berline',    'fuel' => 'Diesel',  'doors' => 4, 'price' => 250,  'color' => 'Gris Argent',  'photo' => 'dacia_logan.jpg'],
                ['marque' => 'Dacia',          'modele' => 'Sandero Stepway 2024', 'cat' => 'citadine',   'fuel' => 'Diesel',  'doors' => 5, 'price' => 280,  'color' => 'Orange Cuivre','photo' => 'dacia_sandero.jpg'],
                ['marque' => 'Renault',        'modele' => 'Clio 5',               'cat' => 'économique', 'fuel' => 'Diesel',  'doors' => 5, 'price' => 300,  'color' => 'Blanc Nacré',  'photo' => 'renault_clio5.jpg'],
                ['marque' => 'Peugeot',        'modele' => '208 GT',               'cat' => 'citadine',   'fuel' => 'Essence', 'doors' => 5, 'price' => 330,  'color' => 'Rouge Rubis',  'photo' => 'peugeot_208.jpg'],
                ['marque' => 'Dacia',          'modele' => 'Duster 4x4 2024',      'cat' => 'suv',        'fuel' => 'Diesel',  'doors' => 5, 'price' => 420,  'color' => 'Gris Ardoise', 'photo' => 'dacia_duster.jpg'],
                ['marque' => 'Hyundai',        'modele' => 'Tucson Auto 2024',     'cat' => 'suv',        'fuel' => 'Diesel',  'doors' => 5, 'price' => 600,  'color' => 'Gris Titane',  'photo' => 'hyundai_tucson.jpg'],
                ['marque' => 'Toyota',         'modele' => 'Hilux 4x4 Double Cab', 'cat' => 'pick-up',    'fuel' => 'Diesel',  'doors' => 4, 'price' => 750,  'color' => 'Blanc',        'photo' => 'toyota_hilux.jpg'],
                ['marque' => 'Mercedes-Benz',  'modele' => 'Classe C 2024',        'cat' => 'luxe',       'fuel' => 'Diesel',  'doors' => 4, 'price' => 1200, 'color' => 'Gris Sélénite','photo' => 'mercedes_c_class.jpg'],
                ['marque' => 'Range Rover',    'modele' => 'Evoque R-Dynamic',     'cat' => 'luxe',       'fuel' => 'Diesel',  'doors' => 5, 'price' => 1400, 'color' => 'Noir',         'photo' => 'range_rover_evoque.jpg'],
            ];

            $insV = $conn->prepare("
                INSERT INTO vehicule
                    (matricule, marque, modele, Carburant, nbr_porte_vehicule, couleur, prix_jour,
                     id_agence, id_categorie, etat_car, assurance, visit_tech, vidange, km_compteur, image, tenant_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Park', ?, ?, 15000, 5000, '', ?)
            ");
            $expDate = date('Y-m-d', strtotime('+1 year'));

            foreach ($catalog as $idx => $item) {
                $sig = strtolower($item['marque'] . ' ' . $item['modele']);
                if (isset($existingModels[$sig])) {
                    continue;
                }
                $catId = $catMap[$item['cat']] ?? reset($catMap);
                $mat   = sprintf('%05d-A-%02d', 40100 + ($tenantId * 100) + $idx, 1 + ($idx % 70));
                $insV->execute([
                    $mat, $item['marque'], $item['modele'], $item['fuel'], $item['doors'],
                    $item['color'], $item['price'], $defaultAgId, $catId, $expDate, $expDate, $tenantId,
                ]);
                $newId = (int)$conn->lastInsertId();
                $pFile = $seedDir . '/' . $item['photo'];
                if (!is_file($pFile)) {
                    $pFile = gp_match_studio_photo($item['marque'], $item['modele'], $item['cat'], $seedDir);
                }
                if ($newId > 0 && $pFile !== '' && is_file($pFile)) {
                    gp_save_vehicle_photo_db($conn, $tenantId, $newId, $pFile);
                }
                $addedCars++;
            }
        }

        return [
            'ok'             => true,
            'tenant_id'      => $tenantId,
            'updated_photos' => $updatedPhotos,
            'added_vehicles' => $addedCars,
            'total_in_db'    => (int)$conn->query("SELECT COUNT(*) FROM vehicule_media WHERE tenant_id = {$tenantId}")->fetchColumn(),
        ];
    }
}

// CLI entrypoint
if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    require_once dirname(__DIR__) . '/function/connection_BD/index.php';
    $tid = 1;
    foreach ($argv as $arg) {
        if (preg_match('/^--tenant=(\d+)$/', $arg, $m)) {
            $tid = (int)$m[1];
        }
    }
    $res = gp_run_fleet_media_seed($conn, $tid, true);
    echo json_encode($res, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
}
