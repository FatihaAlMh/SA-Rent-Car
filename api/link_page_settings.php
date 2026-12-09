<?php
/**
 * SA Rent Car — Save Tenant Link-in-Bio Page Settings
 */
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['id_Gbutkm'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Non autorisé.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !gp_verify_csrf($_POST['_csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Jeton CSRF invalide. Rechargez la page.']);
    exit;
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/rbac.php';

$tid = gp_tenant_id();
gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);

if (!gp_is_super_admin() || !gp_plan_allows($conn, $tid, 'link_page')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'La personnalisation de la Page de Liens nécessite le rôle Admin et l\'autorisation activée par le SaaS Owner.']);
    exit;
}

// Ensure table exists
gp_get_link_page_settings($conn, $tid);

$displayName = mb_substr(trim((string)($_POST['display_name'] ?? '')), 0, 160);
$bio         = mb_substr(trim((string)($_POST['bio'] ?? '')), 0, 360);
$theme       = in_array($_POST['theme_preset'] ?? 'navy', ['light', 'dark', 'navy', 'gradient'], true) ? $_POST['theme_preset'] : 'navy';
$accent      = trim((string)($_POST['accent_color'] ?? '#1d4ed8'));
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $accent)) {
    $accent = '#1d4ed8';
}
$btnStyle    = in_array($_POST['button_style'] ?? 'pill', ['pill', 'rounded', 'outline'], true) ? $_POST['button_style'] : 'pill';

$showWa      = !empty($_POST['show_whatsapp']) ? 1 : 0;
$whatsapp    = preg_replace('/[^0-9+]/', '', (string)($_POST['whatsapp'] ?? ''));
$waLabel     = mb_substr(trim((string)($_POST['whatsapp_label'] ?? 'Réserver sur WhatsApp')), 0, 80);

$showPhone   = !empty($_POST['show_phone']) ? 1 : 0;
$phone       = preg_replace('/[^0-9+\s-]/', '', (string)($_POST['phone'] ?? ''));
$phoneLabel  = mb_substr(trim((string)($_POST['phone_label'] ?? "Appeler l'agence")), 0, 80);

$showMaps    = !empty($_POST['show_maps']) ? 1 : 0;
$mapsUrl     = mb_substr(trim((string)($_POST['maps_url'] ?? '')), 0, 400);
if ($mapsUrl !== '' && !preg_match('#^https?://#i', $mapsUrl)) {
    $mapsUrl = '';
}
$mapsLabel   = mb_substr(trim((string)($_POST['maps_label'] ?? 'Itinéraire Google Maps')), 0, 80);

$showSf      = !empty($_POST['show_storefront']) ? 1 : 0;
$sfLabel     = mb_substr(trim((string)($_POST['storefront_label'] ?? 'Voir nos véhicules & Réserver')), 0, 80);

$cleanUrl = static function (string $u): string {
    $u = mb_substr(trim($u), 0, 220);
    return ($u !== '' && preg_match('#^https?://#i', $u)) ? $u : '';
};
$instagram = $cleanUrl((string)($_POST['instagram'] ?? ''));
$facebook  = $cleanUrl((string)($_POST['facebook'] ?? ''));
$tiktok    = $cleanUrl((string)($_POST['tiktok'] ?? ''));
$youtube   = $cleanUrl((string)($_POST['youtube'] ?? ''));

if ($displayName === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Le nom affiché de votre agence est obligatoire.']);
    exit;
}

try {
    $sql = "
        INSERT INTO saas_link_page_settings
            (tenant_id, display_name, bio, theme_preset, accent_color, button_style,
             show_whatsapp, whatsapp, whatsapp_label,
             show_phone, phone, phone_label,
             show_maps, maps_url, maps_label,
             show_storefront, storefront_label,
             instagram, facebook, tiktok, youtube)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            display_name=VALUES(display_name), bio=VALUES(bio), theme_preset=VALUES(theme_preset),
            accent_color=VALUES(accent_color), button_style=VALUES(button_style),
            show_whatsapp=VALUES(show_whatsapp), whatsapp=VALUES(whatsapp), whatsapp_label=VALUES(whatsapp_label),
            show_phone=VALUES(show_phone), phone=VALUES(phone), phone_label=VALUES(phone_label),
            show_maps=VALUES(show_maps), maps_url=VALUES(maps_url), maps_label=VALUES(maps_label),
            show_storefront=VALUES(show_storefront), storefront_label=VALUES(storefront_label),
            instagram=VALUES(instagram), facebook=VALUES(facebook), tiktok=VALUES(tiktok), youtube=VALUES(youtube)
    ";
    $conn->prepare($sql)->execute([
        $tid, $displayName, $bio, $theme, $accent, $btnStyle,
        $showWa, $whatsapp, $waLabel,
        $showPhone, $phone, $phoneLabel,
        $showMaps, $mapsUrl, $mapsLabel,
        $showSf, $sfLabel,
        $instagram, $facebook, $tiktok, $youtube,
    ]);
    echo json_encode(['ok' => true, 'message' => 'Votre Page de Liens a été enregistrée et publiée en temps réel !']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
