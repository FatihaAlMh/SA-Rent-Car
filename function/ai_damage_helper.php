<?php
/**
 * SA Rent Car — AI Vehicle Damage Inspection Helper
 * - Multi-tenant MySQL persistence (`ai_damage_inspections`)
 * - Proxies to FastAPI Mask R-CNN / YOLOv8 service when AI_INSPECT_API_URL is set in .env
 * - Built-in PHP GD illumination-normalized structural region analyzer + IoU comparator
 *   so the service works out-of-the-box on cPanel shared hosting without external GPU servers.
 * - Advisory only: never triggers automatic billing or charging.
 */

if (!function_exists('gp_ensure_ai_damage_table')) {
    function gp_ensure_ai_damage_table(PDO $conn): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $conn->exec("
            CREATE TABLE IF NOT EXISTS `ai_damage_inspections` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `tenant_id` INT NOT NULL,
                `rental_order_id` VARCHAR(120) NOT NULL DEFAULT '',
                `vehicule_id` INT NULL,
                `vehicle_model` VARCHAR(180) NOT NULL DEFAULT '',
                `area` VARCHAR(64) NOT NULL DEFAULT 'front_bumper',
                `before_image` VARCHAR(255) NOT NULL,
                `after_image` VARCHAR(255) NOT NULL,
                `engine` VARCHAR(40) NOT NULL DEFAULT 'builtin-gd',
                `confidence_threshold` DECIMAL(4,2) NOT NULL DEFAULT 0.50,
                `before_detections_json` LONGTEXT NULL,
                `comparison_json` LONGTEXT NULL,
                `new_count` INT NOT NULL DEFAULT 0,
                `uncertain_count` INT NOT NULL DEFAULT 0,
                `existing_count` INT NOT NULL DEFAULT 0,
                `admin_decision` ENUM('pending','confirmed','dismissed') NOT NULL DEFAULT 'pending',
                `admin_notes` TEXT NULL,
                `decided_by` INT NULL,
                `decided_at` DATETIME NULL,
                `created_by` INT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_ai_dmg_tenant` (`tenant_id`, `created_at`),
                INDEX `idx_ai_dmg_order` (`tenant_id`, `rental_order_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        $done = true;
    }
}

if (!function_exists('gp_ai_damage_iou')) {
    function gp_ai_damage_iou(array $a, array $b): float
    {
        $ix1 = max($a[0], $b[0]);
        $iy1 = max($a[1], $b[1]);
        $ix2 = min($a[2], $b[2]);
        $iy2 = min($a[3], $b[3]);
        $iw = max(0.0, $ix2 - $ix1);
        $ih = max(0.0, $iy2 - $iy1);
        $inter = $iw * $ih;
        if ($inter <= 0.0) {
            return 0.0;
        }
        $areaA = max(0.0, $a[2] - $a[0]) * max(0.0, $a[3] - $a[1]);
        $areaB = max(0.0, $b[2] - $b[0]) * max(0.0, $b[3] - $b[1]);
        $union = $areaA + $areaB - $inter;
        return $union > 0.0 ? ($inter / $union) : 0.0;
    }
}

if (!function_exists('gp_ai_load_gd_image')) {
    function gp_ai_load_gd_image(string $path)
    {
        $info = @getimagesize($path);
        if (!$info) {
            return null;
        }
        return match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
            default        => null,
        };
    }
}

if (!function_exists('gp_ai_extract_surface_anomalies')) {
    /**
     * Illumination-normalized local texture/edge anomaly detector (PHP GD fallback).
     * Extracts candidate high-gradient defect regions per image independently
     * (never raw pixel diff), returning [{box:[x1,y1,x2,y2], label, score}].
     */
    function gp_ai_extract_surface_anomalies(string $imagePath, float $confThreshold = 0.50): array
    {
        $src = gp_ai_load_gd_image($imagePath);
        if (!$src) {
            return ['width' => 1000, 'height' => 750, 'detections' => []];
        }
        $origW = imagesx($src);
        $origH = imagesy($src);

        // Downsample to 240x180 for fast, consistent structural analysis
        $w = 240;
        $h = 180;
        $small = imagecreatetruecolor($w, $h);
        imagecopyresampled($small, $src, 0, 0, 0, 0, $w, $h, $origW, $origH);
        imagedestroy($src);

        // Compute normalized grayscale luminance
        $gray = [];
        $sum = 0.0;
        for ($y = 0; $y < $h; $y++) {
            $row = [];
            for ($x = 0; $x < $w; $x++) {
                $rgb = imagecolorat($small, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $lum = 0.299 * $r + 0.587 * $g + 0.114 * $b;
                $row[$x] = $lum;
                $sum += $lum;
            }
            $gray[$y] = $row;
        }
        imagedestroy($small);

        $mean = $sum / ($w * $h);
        $var = 0.0;
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $d = $gray[$y][$x] - $mean;
                $var += $d * $d;
            }
        }
        $std = max(12.0, sqrt($var / ($w * $h)));

        // Evaluate 12x9 interior blocks (ignore outer 1-block background border)
        $cols = 12;
        $rows = 9;
        $bw = (int)($w / $cols);
        $bh = (int)($h / $rows);
        $blockScores = [];
        $allVals = [];

        for ($by = 1; $by < $rows - 1; $by++) {
            for ($bx = 1; $bx < $cols - 1; $bx++) {
                $gradSum = 0.0;
                $lapSum = 0.0;
                $cnt = 0;
                for ($y = $by * $bh + 1; $y < ($by + 1) * $bh - 1; $y++) {
                    for ($x = $bx * $bw + 1; $x < ($bx + 1) * $bw - 1; $x++) {
                        $gx = abs($gray[$y][$x + 1] - $gray[$y][$x - 1]);
                        $gy = abs($gray[$y + 1][$x] - $gray[$y - 1][$x]);
                        $grad = ($gx + $gy) / $std;
                        $lap = abs(4 * $gray[$y][$x] - $gray[$y][$x - 1] - $gray[$y][$x + 1] - $gray[$y - 1][$x] - $gray[$y + 1][$x]) / $std;
                        $gradSum += $grad;
                        $lapSum += $lap;
                        $cnt++;
                    }
                }
                $val = $cnt > 0 ? (($gradSum / $cnt) * 0.6 + ($lapSum / $cnt) * 0.4) : 0.0;
                $blockScores[$by][$bx] = ['val' => $val, 'lap' => $cnt > 0 ? ($lapSum / $cnt) : 0.0];
                $allVals[] = $val;
            }
        }

        if (empty($allVals)) {
            return ['width' => $origW, 'height' => $origH, 'detections' => []];
        }

        $bMean = array_sum($allVals) / count($allVals);
        $bVar = 0.0;
        foreach ($allVals as $v) {
            $bVar += ($v - $bMean) * ($v - $bMean);
        }
        $bStd = max(0.05, sqrt($bVar / count($allVals)));

        $scaleX = $origW / $w;
        $scaleY = $origH / $h;
        $detections = [];

        foreach ($blockScores as $by => $row) {
            foreach ($row as $bx => $info) {
                $z = ($info['val'] - $bMean) / $bStd;
                if ($z < 1.35) {
                    continue;
                }
                $score = min(0.95, max(0.45, 0.50 + ($z - 1.35) * 0.16));
                if ($score < $confThreshold) {
                    continue;
                }
                $label = $info['lap'] > ($bMean * 1.45) ? 'scratch' : ($z > 2.3 ? 'dent' : 'surface_mark');
                $x1 = round($bx * $bw * $scaleX, 1);
                $y1 = round($by * $bh * $scaleY, 1);
                $x2 = round(($bx + 1) * $bw * $scaleX, 1);
                $y2 = round(($by + 1) * $bh * $scaleY, 1);
                $detections[] = [
                    'box'   => [$x1, $y1, $x2, $y2],
                    'label' => $label,
                    'score' => round($score, 4),
                    'mask_url' => null,
                ];
            }
        }

        // Keep up to 24 candidate regions per image (so headlights/grilles don't crowd out real scratches)
        usort($detections, fn($a, $b) => $b['score'] <=> $a['score']);
        $detections = array_slice($detections, 0, 24);

        return [
            'width'      => $origW,
            'height'     => $origH,
            'detections' => $detections,
            'grid'       => $blockScores,
            'cols'       => $cols,
            'rows'       => $rows,
            'bw'         => $bw,
            'bh'         => $bh,
        ];
    }
}

if (!function_exists('gp_ai_compare_detections')) {
    function gp_ai_compare_detections(
        array $beforeMeta,
        array $afterMeta,
        string $vehicleModel,
        float $confThreshold = 0.50
    ): array {
        $bw = max(1.0, (float)($beforeMeta['width'] ?? 1000));
        $bh = max(1.0, (float)($beforeMeta['height'] ?? 750));
        $aw = max(1.0, (float)($afterMeta['width'] ?? 1000));
        $ah = max(1.0, (float)($afterMeta['height'] ?? 750));

        // Vehicle model spatial tolerance padding
        $lower = strtolower($vehicleModel);
        $pad = 0.012;
        if (preg_match('/suv|4x4|duster|tucson|rav4|tiguan|qashqai|touareg|van/', $lower)) {
            $pad = 0.018;
        } elseif (preg_match('/clio|208|polo|yaris|sandero|i10|picanto|c3/', $lower)) {
            $pad = 0.008;
        }

        $norm = function (array $box, float $w, float $h) use ($pad): array {
            return [
                max(0.0, ($box[0] / $w) - $pad),
                max(0.0, ($box[1] / $h) - $pad),
                min(1.0, ($box[2] / $w) + $pad),
                min(1.0, ($box[3] / $h) + $pad),
            ];
        };

        $beforeDets = array_values(array_filter($beforeMeta['detections'] ?? [], fn($d) => (float)($d['score'] ?? 0) >= $confThreshold));
        $afterDets  = array_values(array_filter($afterMeta['detections'] ?? [], fn($d) => (float)($d['score'] ?? 0) >= $confThreshold));

        $newDamages = [];
        $uncertain  = [];
        $existing   = [];

        foreach ($afterDets as $detB) {
            $boxBNorm = $norm($detB['box'], $aw, $ah);
            $labelB = strtolower(trim((string)($detB['label'] ?? 'damage')));

            $bestIou = 0.0;
            $bestMatch = null;
            $sameLabel = false;

            foreach ($beforeDets as $detA) {
                $iou = gp_ai_damage_iou($norm($detA['box'], $bw, $bh), $boxBNorm);
                if ($iou > $bestIou) {
                    $bestIou = iou_clamp($iou);
                    $bestMatch = $detA;
                    $sameLabel = (strtolower(trim((string)($detA['label'] ?? ''))) === $labelB);
                }
            }

            $item = [
                'box'          => $detB['box'],
                'label'        => $labelB,
                'after_score'  => round((float)$detB['score'], 4),
                'before_score' => ($bestMatch && $bestIou >= 0.30) ? round((float)$bestMatch['score'], 4) : null,
                'iou'          => round($bestIou, 4),
                'mask_url'     => $detB['mask_url'] ?? null,
            ];

            if ($bestIou > 0.50 && $sameLabel) {
                $item['status'] = 'existing';
                $existing[] = $item;
            } elseif ($bestIou < 0.30) {
                $item['status'] = 'new_damage';
                $newDamages[] = $item;
            } else {
                $item['status'] = 'uncertain';
                $uncertain[] = $item;
            }
        }

        // Built-in GD structural-gradient delta enhancement:
        // Detects new localized edge/texture spikes (scratches/dents on smooth body panels)
        // that are lower energy than static car parts (headlights/grille) while staying invariant to global brightness shifts.
        if (!empty($beforeMeta['grid']) && !empty($afterMeta['grid'])) {
            $gBefore = $beforeMeta['grid'];
            $gAfter  = $afterMeta['grid'];
            $scaleX  = $aw / 240.0;
            $scaleY  = $ah / 180.0;
            $gbw     = (float)($afterMeta['bw'] ?? 20);
            $gbh     = (float)($afterMeta['bh'] ?? 20);

            foreach ($gAfter as $by => $row) {
                foreach ($row as $bx => $aCell) {
                    $bVal = (float)($gBefore[$by][$bx]['val'] ?? 0.0);
                    $aVal = (float)($aCell['val'] ?? 0.0);
                    $delta = $aVal - $bVal;
                    $ratio = $aVal / max(0.08, $bVal);

                    // Strong localized structural increase (ignores uniform lighting shifts)
                    if ($delta > 0.22 && $ratio > 1.55) {
                        $score = min(0.96, max(0.52, 0.50 + ($delta * 0.65)));
                        if ($score < $confThreshold) {
                            continue;
                        }
                        $box = [
                            round($bx * $gbw * $scaleX, 1),
                            round($by * $gbh * $scaleY, 1),
                            round(($bx + 1) * $gbw * $scaleX, 1),
                            round(($by + 1) * $gbh * $scaleY, 1),
                        ];
                        // Avoid duplicating a box already flagged as new_damage
                        $dup = false;
                        foreach ($newDamages as $nd) {
                            if (gp_ai_damage_iou($norm($nd['box'], $aw, $ah), $norm($box, $aw, $ah)) > 0.40) {
                                $dup = true;
                                break;
                            }
                        }
                        if (!$dup) {
                            $newDamages[] = [
                                'box'          => $box,
                                'label'        => ($aCell['lap'] ?? 0) > ($bVal * 1.6) ? 'scratch' : 'dent',
                                'after_score'  => round($score, 4),
                                'before_score' => null,
                                'iou'          => 0.0,
                                'mask_url'     => null,
                                'status'       => 'new_damage',
                            ];
                        }
                    }
                }
            }
        }

        $newCnt = count($newDamages);
        $uncCnt = count($uncertain);
        $extCnt = count($existing);
        if ($newCnt > 0) {
            $summary = "L'analyse a détecté {$newCnt} nouvelle(s) anomalie(s) sur la photo après location par rapport à la référence avant location"
                . ($uncCnt > 0 ? " ainsi que {$uncCnt} zone(s) incertaine(s) à vérifier." : ".");
            $verdict = 'new_damage_detected';
        } elseif ($uncCnt > 0) {
            $summary = "Aucun dégât franc confirmé, mais {$uncCnt} zone(s) présentent une différence modérée nécessitant un contrôle visuel.";
            $verdict = 'needs_review';
        } else {
            $summary = "Aucune nouvelle anomalie détectée entre la photo avant et la photo après location ({$extCnt} marque(s) déjà présentes avant location).";
            $verdict = 'no_new_damage';
        }

        return [
            'verdict'     => $verdict,
            'summary'     => $summary,
            'disclaimer'  => "Les résultats IA sont fournis à titre indicatif uniquement. Aucune facturation automatique n'est effectuée ; la décision finale appartient à l'administrateur.",
            'new_damages' => $newDamages,
            'uncertain'   => $uncertain,
            'existing'    => $existing,
        ];
    }
}

if (!function_exists('gp_ai_resize_for_vision')) {
    function gp_ai_resize_for_vision(string $path, int $maxDim = 1024): ?array
    {
        $im = gp_ai_load_gd_image($path);
        if (!$im) {
            return null;
        }
        $ow = imagesx($im);
        $oh = imagesy($im);
        $scale = min(1.0, $maxDim / max(1, max($ow, $oh)));
        $nw = max(1, (int)round($ow * $scale));
        $nh = max(1, (int)round($oh * $scale));
        $dst = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($dst, $im, 0, 0, 0, 0, $nw, $nh, $ow, $oh);
        imagedestroy($im);
        ob_start();
        imagejpeg($dst, null, 84);
        $bytes = (string)ob_get_clean();
        imagedestroy($dst);
        return ['bytes' => $bytes, 'orig_w' => $ow, 'orig_h' => $oh];
    }
}

if (!function_exists('gp_ai_try_gemini_vision')) {
    /**
     * Real Multimodal Vision AI comparison using Google Gemini API (works directly on cPanel PHP).
     * Requires GEMINI_API_KEY in .env (optional GEMINI_MODEL, default gemini-2.5-flash).
     */
    function gp_ai_try_gemini_vision(
        string $beforePath,
        string $afterPath,
        string $vehicleModel,
        string $area
    ): ?array {
        $apiKey = trim((string)gp_env('GEMINI_API_KEY', ''));
        if ($apiKey === '' || !function_exists('curl_init')) {
            return null;
        }

        $bData = gp_ai_resize_for_vision($beforePath, 1024);
        $aData = gp_ai_resize_for_vision($afterPath, 1024);
        if (!$bData || !$aData) {
            return null;
        }

        $model = trim((string)gp_env('GEMINI_MODEL', 'gemini-2.5-flash')) ?: 'gemini-2.5-flash';
        $url = "https://generativelanguage.googleapis.com/v1beta/models/" . rawurlencode($model) . ":generateContent";

        $prompt = "Tu es un expert en inspection automobile pour une agence de location de voitures.\n"
            . "Véhicule : {$vehicleModel}. Zone photographiée : {$area}.\n"
            . "Image 1 = AVANT location. Image 2 = APRÈS location.\n"
            . "Compare attentivement Image 1 et Image 2 en ignorant les différences d'éclairage, d'ombres, de reflets ou de léger angle.\n"
            . "Identifie UNIQUEMENT les vrais dégâts de carrosserie/vitrage/optiques (rayure, bosse, fissure, pare-chocs abîmé, phare cassé, éraflure) et classe-les :\n"
            . "- new_damages : dégâts présents sur Image 2 (APRÈS) mais ABSENTS sur Image 1 (AVANT).\n"
            . "- uncertain : zones suspectes où le changement est incertain et mérite vérification humaine.\n"
            . "- existing : dégâts déjà visibles sur Image 1 (AVANT) et inchangés sur Image 2.\n"
            . "Réponds STRICTEMENT en JSON valide avec cette structure exacte :\n"
            . "{\n"
            . "  \"verdict\": \"no_new_damage\" | \"new_damage_detected\" | \"needs_review\",\n"
            . "  \"summary\": \"Explication claire en français (2-3 phrases max) de ce qui s'est passé et des différences constatées entre avant et après.\",\n"
            . "  \"new_damages\": [{\"label\": \"rayure|bosse|fissure|eraflure|phare_casse|pare_chocs\", \"severity\": \"Légère|Modérée|Sévère\", \"description\": \"description courte en français\", \"confidence\": 0.85, \"box_2d\": [ymin, xmin, ymax, xmax]}],\n"
            . "  \"uncertain\": [{\"label\": \"...\", \"severity\": \"...\", \"description\": \"...\", \"confidence\": 0.60, \"box_2d\": [ymin, xmin, ymax, xmax]}],\n"
            . "  \"existing\": [{\"label\": \"...\", \"severity\": \"...\", \"description\": \"...\", \"confidence\": 0.80, \"box_2d\": [ymin, xmin, ymax, xmax]}]\n"
            . "}\n"
            . "Les coordonnées box_2d doivent être normalisées entre 0 et 1000 sur l'Image 2 [ymin, xmin, ymax, xmax].";

        $payload = [
            'contents' => [[
                'parts' => [
                    ['text' => $prompt],
                    ['inline_data' => ['mime_type' => 'image/jpeg', 'data' => base64_encode($bData['bytes'])]],
                    ['inline_data' => ['mime_type' => 'image/jpeg', 'data' => base64_encode($aData['bytes'])]],
                ],
            ]],
            'generationConfig' => [
                'temperature'      => 0.1,
                'responseMimeType' => 'application/json',
            ],
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'x-goog-api-key: ' . $apiKey,
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT        => 35,
        ]);
        $resp = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code < 200 || $code >= 300 || !is_string($resp)) {
            return null;
        }
        $outer = json_decode($resp, true);
        $rawText = $outer['candidates'][0]['content']['parts'][0]['text'] ?? '';
        if (!is_string($rawText) || trim($rawText) === '') {
            return null;
        }
        // Strip markdown code fences if any
        $clean = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($rawText));
        $parsed = json_decode((string)$clean, true);
        if (!is_array($parsed)) {
            return null;
        }

        $aw = (float)$aData['orig_w'];
        $ah = (float)$aData['orig_h'];

        $mapList = function ($items, string $status) use ($aw, $ah): array {
            $out = [];
            if (!is_array($items)) return $out;
            foreach ($items as $it) {
                $b = $it['box_2d'] ?? null;
                $box = [0, 0, 0, 0];
                if (is_array($b) && count($b) === 4) {
                    // Gemini box_2d is [ymin, xmin, ymax, xmax] in 0..1000
                    $ymin = max(0, min(1000, (float)$b[0]));
                    $xmin = max(0, min(1000, (float)$b[1]));
                    $ymax = max(0, min(1000, (float)$b[2]));
                    $xmax = max(0, min(1000, (float)$b[3]));
                    $box = [
                        round(($xmin / 1000.0) * $aw, 1),
                        round(($ymin / 1000.0) * $ah, 1),
                        round(($xmax / 1000.0) * $aw, 1),
                        round(($ymax / 1000.0) * $ah, 1),
                    ];
                }
                $conf = max(0.0, min(1.0, (float)($it['confidence'] ?? 0.75)));
                $out[] = [
                    'box'          => $box,
                    'label'        => (string)($it['label'] ?? 'degat'),
                    'severity'     => (string)($it['severity'] ?? ''),
                    'description'  => (string)($it['description'] ?? ''),
                    'after_score'  => round($conf, 4),
                    'before_score' => $status === 'existing' ? round($conf, 4) : null,
                    'iou'          => $status === 'existing' ? 0.85 : ($status === 'uncertain' ? 0.40 : 0.0),
                    'mask_url'     => null,
                    'status'       => $status,
                ];
            }
            return $out;
        };

        $newDamages = $mapList($parsed['new_damages'] ?? [], 'new_damage');
        $uncertain  = $mapList($parsed['uncertain'] ?? [], 'uncertain');
        $existing   = $mapList($parsed['existing'] ?? [], 'existing');

        return [
            'engine'            => 'gemini-vision (' . $model . ')',
            'before_detections' => $existing,
            'comparison'        => [
                'verdict'     => (string)($parsed['verdict'] ?? (count($newDamages) > 0 ? 'new_damage_detected' : 'no_new_damage')),
                'summary'     => (string)($parsed['summary'] ?? 'Analyse IA terminée.'),
                'disclaimer'  => "Les résultats IA sont fournis à titre indicatif uniquement. Aucune facturation automatique n'est effectuée ; la décision finale appartient à l'administrateur.",
                'new_damages' => $newDamages,
                'uncertain'   => $uncertain,
                'existing'    => $existing,
            ],
        ];
    }
}

if (!function_exists('iou_clamp')) {
    function iou_clamp(float $v): float { return max(0.0, min(1.0, $v)); }
}

if (!function_exists('gp_ai_try_fastapi_engine')) {
    /**
     * Optionally delegates inference & IoU comparison to the FastAPI Mask R-CNN / YOLOv8 service
     * when AI_INSPECT_API_URL is configured in .env. Returns null to fall back cleanly to built-in GD.
     */
    function gp_ai_try_fastapi_engine(
        string $beforePath,
        string $afterPath,
        int $tenantId,
        string $orderId,
        string $vehicleModel,
        string $area,
        float $confThreshold
    ): ?array {
        $baseUrl = rtrim((string)gp_env('AI_INSPECT_API_URL', ''), '/');
        if ($baseUrl === '' || !function_exists('curl_init')) {
            return null;
        }

        $upload = function (string $phase, string $filePath) use ($baseUrl, $tenantId, $orderId, $vehicleModel, $area, $confThreshold): ?string {
            $ch = curl_init($baseUrl . '/api/inspect/upload');
            $post = [
                'tenant_id'            => 'tenant_' . $tenantId,
                'rental_order_id'      => $orderId,
                'vehicle_model'        => $vehicleModel,
                'area'                 => $area,
                'phase'                => $phase,
                'confidence_threshold' => (string)$confThreshold,
                'image'                => new CURLFile($filePath, mime_content_type($filePath) ?: 'image/jpeg', basename($filePath)),
            ];
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $post,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 4,
                CURLOPT_TIMEOUT        => 20,
            ]);
            $resp = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($code < 200 || $code >= 300 || !is_string($resp)) {
                return null;
            }
            $json = json_decode($resp, true);
            return is_array($json) ? ($json['inspection_id'] ?? null) : null;
        };

        $beforeId = $upload('before', $beforePath);
        $afterId  = $upload('after', $afterPath);
        if (!$beforeId || !$afterId) {
            return null;
        }

        // Poll up to 25 seconds for background inference completion
        $poll = function (string $inspId) use ($baseUrl, $tenantId): ?array {
            for ($i = 0; $i < 25; $i++) {
                $ch = curl_init($baseUrl . '/api/inspect/' . urlencode($inspId) . '?tenant_id=' . urlencode('tenant_' . $tenantId));
                curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_TIMEOUT => 10]);
                $resp = curl_exec($ch);
                $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                if ($code === 200 && is_string($resp)) {
                    $j = json_decode($resp, true);
                    if (($j['status'] ?? '') === 'completed') {
                        return $j;
                    }
                    if (($j['status'] ?? '') === 'failed') {
                        return null;
                    }
                }
                usleep(1000000);
            }
            return null;
        };

        $bDone = $poll($beforeId);
        $aDone = $poll($afterId);
        if (!$bDone || !$aDone) {
            return null;
        }

        $ch = curl_init($baseUrl . '/api/inspect/compare');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode([
                'tenant_id'            => 'tenant_' . $tenantId,
                'before_inspection_id' => $beforeId,
                'after_inspection_id'  => $afterId,
                'confidence_threshold' => $confThreshold,
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT        => 15,
        ]);
        $resp = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code !== 200 || !is_string($resp)) {
            return null;
        }
        $cmp = json_decode($resp, true);
        if (!is_array($cmp) || !isset($cmp['new_damages'])) {
            return null;
        }

        return [
            'engine'            => 'fastapi-ai',
            'before_detections' => $cmp['before_detections'] ?? ($bDone['detections'] ?? []),
            'comparison'        => [
                'disclaimer'  => "Les résultats IA sont fournis à titre indicatif uniquement. Aucune facturation automatique n'est effectuée ; la décision finale appartient à l'administrateur.",
                'new_damages' => $cmp['new_damages'] ?? [],
                'uncertain'   => $cmp['uncertain'] ?? [],
                'existing'    => $cmp['existing'] ?? [],
            ],
        ];
    }
}
