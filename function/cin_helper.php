<?php
/**
 * SA Rent Car — Moroccan CNIE (Carte Nationale d'Identité Électronique)
 * MRZ (ICAO TD1) + OCR Parser & Private Scan Storage Helper
 */

require_once __DIR__ . '/permis_helper.php';

if (!function_exists('gp_ensure_cin_schema')) {
    function gp_ensure_cin_schema(PDO $conn): void
    {
        static $done = false;
        if ($done) return;
        $done = true;

        gp_ensure_permis_schema($conn);
        $cols = [];
        try {
            foreach ($conn->query("SHOW COLUMNS FROM client")->fetchAll(PDO::FETCH_ASSOC) as $c) {
                $cols[$c['Field']] = true;
            }
        } catch (Throwable $e) {
            return;
        }
        $alters = [];
        if (empty($cols['cin_scan_recto'])) {
            $alters[] = "ADD COLUMN cin_scan_recto VARCHAR(255) NULL DEFAULT NULL";
        }
        if (empty($cols['cin_scan_verso'])) {
            $alters[] = "ADD COLUMN cin_scan_verso VARCHAR(255) NULL DEFAULT NULL";
        }
        if (!empty($alters)) {
            try {
                $conn->exec("ALTER TABLE client " . implode(', ', $alters));
            } catch (Throwable $e) {
            }
        }
    }
}

if (!function_exists('gp_agent_can_contrat')) {
    /**
     * Returns true if the authenticated agent's role allows working with Contrats
     * (Admin / Manager d'entreprise, Manager d'agence, Agent de comptoir, or custom role with contrat='yes').
     */
    function gp_agent_can_contrat(PDO $conn, array $auth): bool
    {
        $roleName = trim((string)($auth['role'] ?? ''));
        $allowedDefaults = ["Manager d'entreprise", "Manager d'agence", "Agent de comptoir", "Commercial", "Admin", "Super Admin"];
        if (in_array($roleName, $allowedDefaults, true)) {
            return true;
        }
        try {
            $st = $conn->prepare("SELECT contrat FROM role WHERE code_agent = :aid LIMIT 1");
            $st->execute([':aid' => (int)($auth['agent_id'] ?? 0)]);
            $val = strtolower(trim((string)($st->fetchColumn() ?: '')));
            if ($val === 'yes' || $val === '1') {
                return true;
            }
        } catch (Throwable $e) {
        }
        return false;
    }
}

if (!function_exists('gp_mrz_fix_digits')) {
    function gp_mrz_fix_digits(string $s): string
    {
        return strtr(strtoupper($s), ['O' => '0', 'Q' => '0', 'I' => '1', 'L' => '1', 'S' => '5', 'B' => '8', 'Z' => '2']);
    }
}

if (!function_exists('gp_mrz_yymmdd_to_iso')) {
    function gp_mrz_yymmdd_to_iso(string $yymmdd, bool $isExpiry = false): string
    {
        $d = gp_mrz_fix_digits($yymmdd);
        if (!preg_match('/^(\d{2})(\d{2})(\d{2})$/', $d, $m)) {
            return '';
        }
        $yy = (int)$m[1];
        $mm = (int)$m[2];
        $dd = (int)$m[3];
        if ($mm < 1 || $mm > 12 || $dd < 1 || $dd > 31) {
            return '';
        }
        $curYY = (int)date('y');
        if ($isExpiry) {
            $year = 2000 + $yy;
        } else {
            $year = ($yy <= $curYY) ? (2000 + $yy) : (1900 + $yy);
        }
        return sprintf('%04d-%02d-%02d', $year, $mm, $dd);
    }
}

if (!function_exists('gp_parse_moroccan_cnie')) {
    /**
     * Parse Moroccan CNIE OCR / MRZ text (ICAO TD1 3-line MRZ + Adresse/N° lines).
     */
    function gp_parse_moroccan_cnie(string $rawText): array
    {
        $text = str_replace(["\r\n", "\r"], "\n", $rawText);
        $lines = array_values(array_filter(array_map('trim', explode("\n", $text)), fn($l) => $l !== ''));

        $result = [
            'cin'            => '',
            'nom'            => '',
            'prenom'         => '',
            'date_naissance' => '',
            'date_validite'  => '',
            'sexe'           => '',
            'nationalite'    => 'Marocaine',
            'pays'           => 'Maroc',
            'adresse'        => '',
            'mrz_detected'   => false,
            'raw_mrz'        => [],
        ];

        // 1. Locate 3-line TD1 MRZ (Line1 starts with IDMAR or I<MAR or 1DMAR)
        $mrzIdx = -1;
        foreach ($lines as $i => $line) {
            $compact = strtoupper(preg_replace('/\s+/', '', $line));
            if (preg_match('/^(I|1|L)(D|<)MAR/', $compact) && strlen($compact) >= 18) {
                $mrzIdx = $i;
                break;
            }
        }

        if ($mrzIdx >= 0) {
            $l1 = strtoupper(preg_replace('/\s+/', '', $lines[$mrzIdx] ?? ''));
            $l2 = strtoupper(preg_replace('/\s+/', '', $lines[$mrzIdx + 1] ?? ''));
            $l3 = strtoupper(preg_replace('/\s+/', '', $lines[$mrzIdx + 2] ?? ''));

            $result['mrz_detected'] = true;
            $result['raw_mrz'] = [$l1, $l2, $l3];

            // Line 1: IDMAROPIDY003<3X436763<<<<<<<<
            // Optional data after char 15 holds Moroccan CIN (e.g. X436763, AB123456)
            $tail = substr($l1, 14);
            if (preg_match('/([A-Z]{1,2}\d{4,7})/', $tail, $mCin)) {
                $result['cin'] = $mCin[1];
            } elseif (preg_match('/<(\d?[A-Z]{1,2}\d{4,7})/', $l1, $mCin2)) {
                $result['cin'] = preg_replace('/^\d/', '', $mCin2[1]);
            }

            // Line 2: 0506063F3506042MAR<<<<<<<<<<<6
            if (strlen($l2) >= 18) {
                $dobRaw = substr($l2, 0, 6);
                $sexChar = substr($l2, 7, 1);
                $expRaw = substr($l2, 8, 6);
                $natRaw = substr($l2, 15, 3);

                $dob = gp_mrz_yymmdd_to_iso($dobRaw, false);
                $exp = gp_mrz_yymmdd_to_iso($expRaw, true);
                if ($dob !== '') $result['date_naissance'] = $dob;
                if ($exp !== '') $result['date_validite'] = $exp;
                if ($sexChar === 'F') $result['sexe'] = 'Femme';
                elseif ($sexChar === 'M') $result['sexe'] = 'Homme';
                if ($natRaw === 'MAR') {
                    $result['nationalite'] = 'Marocaine';
                    $result['pays'] = 'Maroc';
                }
            }

            // Line 3: ALAOUI<MHAMDI<<FATIHA<<<<<<<<<
            if ($l3 !== '') {
                $parts = explode('<<', $l3, 2);
                $nomRaw = trim(str_replace('<', ' ', $parts[0] ?? ''));
                $prenomRaw = trim(str_replace('<', ' ', $parts[1] ?? ''));
                $nomClean = trim(preg_replace('/[^A-Z\s\-]/', '', $nomRaw));
                $prenomClean = trim(preg_replace('/[^A-Z\s\-]/', '', $prenomRaw));
                $nomClean = preg_replace('/\s+/', ' ', $nomClean);
                $prenomClean = preg_replace('/\s+/', ' ', $prenomClean);
                if ($nomClean !== '') $result['nom'] = $nomClean;
                if ($prenomClean !== '') $result['prenom'] = ucwords(strtolower($prenomClean));
            }
        }

        // 2. Fallback CIN extraction from "N° X436763" if MRZ missed it
        if ($result['cin'] === '') {
            if (preg_match('/\bN[°o]?\s*[:\-]?\s*([A-Z]{1,2}\d{5,7})\b/i', $text, $m)) {
                $result['cin'] = strtoupper($m[1]);
            } elseif (preg_match('/\b([A-Z]{1,2}\d{5,7})\b/', $text, $m)) {
                $result['cin'] = strtoupper($m[1]);
            }
        }

        // 3. Fallback Sexe extraction ("Sexe F" / "Sexe M")
        if ($result['sexe'] === '' && preg_match('/Sexe\s*[:\-]?\s*(F|M)\b/i', $text, $m)) {
            $result['sexe'] = (strtoupper($m[1]) === 'F') ? 'Femme' : 'Homme';
        }

        // 4. Extract Adresse line (e.g. "Adresse DOUAR AIT BOUJAMAA ...")
        foreach ($lines as $line) {
            if (preg_match('/Adresse\s*[:\-]?\s*(.+)$/i', $line, $m)) {
                $adr = trim($m[1]);
                if (strlen($adr) >= 4) {
                    $result['adresse'] = $adr;
                    break;
                }
            }
        }

        return $result;
    }
}

if (!function_exists('gp_ocr_image_remote_fallback')) {
    /**
     * Best-effort free OCR fallback using OCR.space public engine when mobile sends
     * only a photo without on-device OCR text.
     */
    function gp_ocr_image_remote_fallback(string $base64DataUrl): string
    {
        if (!function_exists('curl_init') || trim($base64DataUrl) === '') {
            return '';
        }
        if (!str_starts_with($base64DataUrl, 'data:')) {
            $base64DataUrl = 'data:image/jpeg;base64,' . $base64DataUrl;
        }
        $ch = curl_init('https://api.ocr.space/parse/image');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 12,
            CURLOPT_HTTPHEADER     => ['apikey: helloworld'],
            CURLOPT_POSTFIELDS     => [
                'base64Image'       => $base64DataUrl,
                'language'          => 'fre',
                'OCREngine'         => '2',
                'isOverlayRequired' => 'false',
                'scale'             => 'true',
            ],
        ]);
        $raw = curl_exec($ch);
        curl_close($ch);
        if (!is_string($raw) || $raw === '') {
            return '';
        }
        $json = json_decode($raw, true);
        if (!empty($json['ParsedResults'][0]['ParsedText'])) {
            return (string)$json['ParsedResults'][0]['ParsedText'];
        }
        return '';
    }
}
