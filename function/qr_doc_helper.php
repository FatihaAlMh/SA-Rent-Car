<?php
/**
 * SA Rent Car — QR Code & Cryptographic Document Verification Helper (Devis & Factures)
 * - Tamper-proof HMAC-SHA256 signed verification URLs (supports APP_KEY + APP_KEY_PREV)
 * - 100% offline PNG QR generation via bundled TCPDF2DBarcode + PHP GD (no external API)
 */

if (!function_exists('gp_doc_base_url')) {
    function gp_doc_base_url(): string
    {
        $isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
            || (int)($_SERVER['SERVER_PORT'] ?? 0) === 443
            || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
        $scheme = $isHttps ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
        $dir = dirname($script);
        // Strip /api or /pdf/examples if called from sub-endpoints
        $dir = preg_replace('#(?:/api|/pdf/examples)$#', '', rtrim($dir, '/'));
        return $scheme . '://' . $host . ($dir === '/' ? '' : $dir);
    }
}

if (!function_exists('gp_doc_qr_sign')) {
    function gp_doc_qr_sign(string $type, string $ref, int $tenantId, string $envVar = 'APP_KEY'): string
    {
        $type = strtolower(trim($type));
        $ref  = trim($ref);
        $key  = function_exists('gp_crypto_key')
            ? gp_crypto_key($envVar)
            : hash('sha256', 'geoparc-qr:' . (string)(function_exists('gp_env') ? gp_env($envVar, 'geoparc') : 'geoparc'), true);
        if ($key === '') {
            return '';
        }
        $payload = "{$type}|{$tenantId}|{$ref}";
        return substr(hash_hmac('sha256', $payload, $key), 0, 20);
    }
}

if (!function_exists('gp_doc_qr_verify')) {
    function gp_doc_qr_verify(string $type, string $ref, int $tenantId, string $sig): bool
    {
        $sig = strtolower(trim($sig));
        if (!in_array(strtolower(trim($type)), ['devis', 'facture'], true) || $ref === '' || $tenantId <= 0 || strlen($sig) !== 20) {
            return false;
        }
        foreach (['APP_KEY', 'APP_KEY_PREV'] as $envVar) {
            $expected = gp_doc_qr_sign($type, $ref, $tenantId, $envVar);
            if ($expected !== '' && hash_equals($expected, $sig)) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('gp_doc_verify_url')) {
    function gp_doc_verify_url(string $type, string $ref, int $tenantId): string
    {
        $type = strtolower(trim($type));
        $ref  = trim($ref);
        $sig  = gp_doc_qr_sign($type, $ref, $tenantId);
        return gp_doc_base_url() . '/verify_doc.php?' . http_build_query([
            'type' => $type,
            'ref'  => $ref,
            't'    => $tenantId,
            'sig'  => $sig,
        ]);
    }
}

if (!function_exists('gp_doc_qr_img_url')) {
    function gp_doc_qr_img_url(string $type, string $ref, int $tenantId): string
    {
        $type = strtolower(trim($type));
        $ref  = trim($ref);
        $sig  = gp_doc_qr_sign($type, $ref, $tenantId);
        return 'api/qr_doc.php?' . http_build_query([
            'type' => $type,
            'ref'  => $ref,
            't'    => $tenantId,
            'sig'  => $sig,
        ]);
    }
}

if (!function_exists('gp_render_qr_png')) {
    function gp_render_qr_png(string $text, int $scale = 5, int $margin = 2): string
    {
        $tcpdf2d = dirname(__DIR__) . '/pdf/vendor/tecnickcom/tcpdf/tcpdf_barcodes_2d.php';
        if (!class_exists('TCPDF2DBarcode') && is_file($tcpdf2d)) {
            require_once $tcpdf2d;
        }
        if (!class_exists('TCPDF2DBarcode') || !function_exists('imagecreatetruecolor')) {
            return '';
        }

        $barcode = new TCPDF2DBarcode($text, 'QRCODE,M');
        $arr = $barcode->getBarcodeArray();
        if (empty($arr['bcode']) || empty($arr['num_rows']) || empty($arr['num_cols'])) {
            return '';
        }

        $rows = (int)$arr['num_rows'];
        $cols = (int)$arr['num_cols'];
        $imgW = ($cols + $margin * 2) * $scale;
        $imgH = ($rows + $margin * 2) * $scale;

        $im = imagecreatetruecolor($imgW, $imgH);
        $white = imagecolorallocate($im, 255, 255, 255);
        $navy  = imagecolorallocate($im, 11, 42, 82); // GeoParc Royal Navy
        imagefilledrectangle($im, 0, 0, $imgW - 1, $imgH - 1, $white);

        for ($r = 0; $r < $rows; $r++) {
            for ($c = 0; $c < $cols; $c++) {
                if (!empty($arr['bcode'][$r][$c])) {
                    $x1 = ($c + $margin) * $scale;
                    $y1 = ($r + $margin) * $scale;
                    imagefilledrectangle($im, $x1, $y1, $x1 + $scale - 1, $y1 + $scale - 1, $navy);
                }
            }
        }

        ob_start();
        imagepng($im);
        $png = (string)ob_get_clean();
        imagedestroy($im);
        return $png;
    }
}
