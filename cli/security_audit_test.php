<?php
/**
 * SA Rent Car — Automated Data & Upload Security Verification Suite
 * Run via CLI: php cli/security_audit_test.php
 */
require_once dirname(__DIR__) . '/function/media.php';

$pass = 0;
$fail = 0;
$check = static function (string $label, bool $ok, string $detail = '') use (&$pass, &$fail): void {
    if ($ok) {
        $pass++;
        echo "[PASS] {$label}" . ($detail !== '' ? " — {$detail}" : '') . PHP_EOL;
    } else {
        $fail++;
        echo "[FAIL] {$label}" . ($detail !== '' ? " — {$detail}" : '') . PHP_EOL;
    }
};

$root = dirname(__DIR__);
$tmpDir = sys_get_temp_dir();

// 1. PHP script disguised as .jpg must be REJECTED
$phpFake = $tmpDir . '/fake_script.jpg';
file_put_contents($phpFake, '<?php echo "not-an-image"; ?>');
$r1 = gp_media_validate_image($phpFake);
$check('Reject PHP script disguised as .jpg (image validator)', !$r1['ok'], $r1['error'] ?? '');
$r1d = gp_media_validate_document($phpFake);
$check('Reject PHP script disguised as .jpg (document validator)', !$r1d['ok'], $r1d['error'] ?? '');
@unlink($phpFake);

// 2. SVG with embedded script must be REJECTED
$svgFake = $tmpDir . '/fake_vector.svg';
file_put_contents($svgFake, '<svg xmlns="http://www.w3.org/2000/svg"><text>svg</text></svg>');
$r2 = gp_media_validate_image($svgFake);
$check('Reject SVG upload (image validator)', !$r2['ok'], $r2['error'] ?? '');
$r2d = gp_media_validate_document($svgFake);
$check('Reject SVG upload (document validator)', !$r2d['ok'], $r2d['error'] ?? '');
@unlink($svgFake);

// 3. All 9 studio JPEG photos must be ACCEPTED
$seedPhotos = glob($root . '/storage/fleet_seed_photos/*.jpg');
$validCount = 0;
foreach ($seedPhotos as $sp) {
    $res = gp_media_validate_image($sp);
    if (!empty($res['ok']) && $res['mime'] === 'image/jpeg') {
        $validCount++;
    }
}
$check('Validate all 9 studio vehicle JPEGs', $validCount === 9, "{$validCount}/9 valid JPEGs");

// 4. All 8 private upload/document directories locked down with Require all denied
$lockedDirs = ['file_client', 'file_vehicule', 'file_accident', 'file_infraction', 'file_ste', 'file_car', 'upload', 'image/car'];
foreach ($lockedDirs as $d) {
    $ht = $root . '/' . $d . '/.htaccess';
    $txt = is_file($ht) ? (string)file_get_contents($ht) : '';
    $check("Directory lockdown: {$d}/.htaccess", str_contains($txt, 'Require all denied'));
}

// 5. Root .htaccess blocks storage/, content/, cli/, .env
$rootHt = (string)file_get_contents($root . '/.htaccess');
$check('Root .htaccess blocks storage/content/cli', str_contains($rootHt, 'storage|cli|migrations') && str_contains($rootHt, 'content'));
$check('Root .htaccess blocks .env', str_contains($rootHt, '^\.env'));

// 6. Zero ERP PHP files with unguarded JS-only login redirect
$unguarded = [];
foreach (glob($root . '/*.php') as $phpFile) {
    $c = (string)file_get_contents($phpFile);
    if (preg_match('/if\s*\(\s*!\$_SESSION\["id_Gbutkm"\]\s*\)\s*\{\s*echo\s+\'<script>window\.location\.href/', $c)) {
        $unguarded[] = basename($phpFile);
    }
}
$check('Zero unguarded JS-only ERP login redirects', count($unguarded) === 0, count($unguarded) . ' found');

echo PHP_EOL . "SUMMARY: {$pass} passed, {$fail} failed." . PHP_EOL;
exit($fail === 0 ? 0 : 1);
