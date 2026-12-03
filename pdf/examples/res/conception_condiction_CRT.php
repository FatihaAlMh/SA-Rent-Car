<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($conn) || !isset($bdd)) {
    include(__DIR__ . '/../../../function/connection_BD/index.php');
}
require_once __DIR__ . '/../../../function/cgl.php';

$__cglTid = !empty($_SESSION['tenant_id']) ? (int)$_SESSION['tenant_id'] : 1;
$__cglTplId = isset($__cglPreviewId) ? (int)$__cglPreviewId : null;
$__cgl = gp_get_active_cgl($conn, $__cglTid, $__cglTplId);
$__cglVars = gp_get_tenant_company_vars($conn, $__cglTid);
$__cglSource = $__cgl['render_source'] ?? 'custom';

if ($__cglSource === 'disabled') {
    return;
}

if ($__cglSource === 'image') {
    $__imgFile = $__cglVars['condition_img'] ?? ($condition_img ?? '');
    $__imgDisk = dirname(__DIR__, 3) . '/image/condition_contrat/' . $__imgFile;
    if ($__imgFile !== '' && is_file($__imgDisk)) {
        ?>
        <page backcolor="#FEFEFE">
            <img src="../../image/condition_contrat/<?php echo htmlspecialchars($__imgFile, ENT_QUOTES, 'UTF-8'); ?>" style="width: 100%;">
        </page>
        <?php
    }
    return;
}

$__cglAccent = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($__cgl['accent_color'] ?? '')) ? $__cgl['accent_color'] : '#1f2937';
$__cglFontPt = max(7, min(11, (int)($__cgl['font_size'] ?? 8)));
$__cglLayout = ($__cgl['layout_mode'] ?? 'two_col') === 'one_col' ? 'one_col' : 'two_col';
$__cglTitle  = gp_render_cgl_placeholders((string)($__cgl['title'] ?? 'CONDITIONS GÉNÉRALES DE LOCATION'), $__cglVars);
$__cglIntro  = gp_render_cgl_placeholders((string)($__cgl['intro_text'] ?? ''), $__cglVars);
$__cglFooter = gp_render_cgl_placeholders((string)($__cgl['footer_note'] ?? ''), $__cglVars);
$__cglShowHeader = !empty($__cgl['show_company_header']);
$__cglShowSig    = !empty($__cgl['show_signature_box']);
$__cglArticles   = is_array($__cgl['articles'] ?? null) ? $__cgl['articles'] : [];

$__logoFile = $__cglVars['logo'] ?? '';
$__logoDisk = dirname(__DIR__, 3) . '/image/logo/' . $__logoFile;
$__hasLogo  = ($__logoFile !== '' && is_file($__logoDisk));
?>
<page backcolor="#FEFEFE" backtop="8mm" backbottom="8mm" backleft="9mm" backright="9mm" style="font-size: <?php echo $__cglFontPt; ?>pt; color: #111827;">
    <?php if ($__cglShowHeader): ?>
    <table cellspacing="0" cellpadding="0" style="width: 100%; border-bottom: 1.5px solid <?php echo $__cglAccent; ?>; padding-bottom: 5px; margin-bottom: 8px;">
        <tr>
            <td style="width: 75%; vertical-align: middle;">
                <strong style="font-size: <?php echo ($__cglFontPt + 2); ?>pt; color: <?php echo $__cglAccent; ?>;"><?php echo htmlspecialchars($__cglVars['company_name'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                <span style="color: #4b5563; font-size: <?php echo max(6, $__cglFontPt - 1); ?>pt;">
                    <?php
                    $addrParts = array_filter([$__cglVars['company_address'], $__cglVars['company_city'], $__cglVars['company_phone']]);
                    echo htmlspecialchars(implode(' — ', $addrParts), ENT_QUOTES, 'UTF-8');
                    ?>
                </span>
            </td>
            <td style="width: 25%; text-align: right; vertical-align: middle;">
                <?php if ($__hasLogo): ?>
                    <img src="../../image/logo/<?php echo htmlspecialchars($__logoFile, ENT_QUOTES, 'UTF-8'); ?>" style="max-height: 36px; max-width: 110px;">
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <?php endif; ?>

    <div style="text-align: center; font-weight: bold; text-decoration: underline; font-size: <?php echo ($__cglFontPt + 3); ?>pt; color: <?php echo $__cglAccent; ?>; margin-bottom: 6px;">
        <?php echo htmlspecialchars($__cglTitle, ENT_QUOTES, 'UTF-8'); ?>
    </div>

    <?php if (trim($__cglIntro) !== ''): ?>
    <div style="font-style: italic; text-align: justify; margin-bottom: 10px; line-height: 1.35; color: #1f2937;">
        <?php echo nl2br(htmlspecialchars($__cglIntro, ENT_QUOTES, 'UTF-8')); ?>
    </div>
    <?php endif; ?>

    <?php if ($__cglLayout === 'two_col' && count($__cglArticles) > 1): ?>
        <?php
        $__half = (int)ceil(count($__cglArticles) / 2);
        $__leftArts  = array_slice($__cglArticles, 0, $__half);
        $__rightArts = array_slice($__cglArticles, $__half);
        ?>
        <table cellspacing="0" cellpadding="0" style="width: 100%;">
            <tr>
                <td style="width: 48.5%; vertical-align: top;">
                    <?php foreach ($__leftArts as $__art):
                        $__at = gp_render_cgl_placeholders((string)($__art['title'] ?? ''), $__cglVars);
                        $__ab = gp_render_cgl_placeholders((string)($__art['body'] ?? ''), $__cglVars);
                    ?>
                        <div style="margin-bottom: 8px; line-height: 1.35;">
                            <div style="font-weight: bold; text-decoration: underline; color: <?php echo $__cglAccent; ?>; margin-bottom: 2px;">
                                <?php echo htmlspecialchars($__at, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            <div style="text-align: justify; color: #1f2937;">
                                <?php echo nl2br(htmlspecialchars($__ab, ENT_QUOTES, 'UTF-8')); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </td>
                <td style="width: 3%;"></td>
                <td style="width: 48.5%; vertical-align: top;">
                    <?php foreach ($__rightArts as $__art):
                        $__at = gp_render_cgl_placeholders((string)($__art['title'] ?? ''), $__cglVars);
                        $__ab = gp_render_cgl_placeholders((string)($__art['body'] ?? ''), $__cglVars);
                    ?>
                        <div style="margin-bottom: 8px; line-height: 1.35;">
                            <div style="font-weight: bold; text-decoration: underline; color: <?php echo $__cglAccent; ?>; margin-bottom: 2px;">
                                <?php echo htmlspecialchars($__at, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            <div style="text-align: justify; color: #1f2937;">
                                <?php echo nl2br(htmlspecialchars($__ab, ENT_QUOTES, 'UTF-8')); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </td>
            </tr>
        </table>
    <?php else: ?>
        <?php foreach ($__cglArticles as $__art):
            $__at = gp_render_cgl_placeholders((string)($__art['title'] ?? ''), $__cglVars);
            $__ab = gp_render_cgl_placeholders((string)($__art['body'] ?? ''), $__cglVars);
        ?>
            <div style="margin-bottom: 9px; line-height: 1.4;">
                <div style="font-weight: bold; text-decoration: underline; color: <?php echo $__cglAccent; ?>; margin-bottom: 2px;">
                    <?php echo htmlspecialchars($__at, ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <div style="text-align: justify; color: #1f2937;">
                    <?php echo nl2br(htmlspecialchars($__ab, ENT_QUOTES, 'UTF-8')); ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (trim($__cglFooter) !== '' || $__cglShowSig): ?>
    <div style="margin-top: 10px; padding-top: 6px; border-top: 1px solid #d1d5db;">
        <?php if (trim($__cglFooter) !== ''): ?>
            <div style="text-align: center; font-style: italic; color: #374151; margin-bottom: 6px;">
                <?php echo htmlspecialchars($__cglFooter, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>
        <?php if ($__cglShowSig): ?>
            <table cellspacing="0" cellpadding="4" style="width: 100%; margin-top: 4px;">
                <tr>
                    <td style="width: 48%; border: 1px solid #9ca3af; text-align: center; height: 42px; vertical-align: top;">
                        <strong>Cachet &amp; Signature Agence</strong>
                    </td>
                    <td style="width: 4%;"></td>
                    <td style="width: 48%; border: 1px solid #9ca3af; text-align: center; height: 42px; vertical-align: top;">
                        <strong>Signature Locataire (Lu et approuvé)</strong>
                    </td>
                </tr>
            </table>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</page>
