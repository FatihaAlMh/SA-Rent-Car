<?php
require_once dirname(__DIR__) . '/function/security.php';
require_once dirname(__DIR__) . '/function/saas.php';
gp_start_session();

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['id_Gbutkm'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Session expirée. Veuillez vous reconnecter.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !gp_verify_csrf($_POST['_csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Jeton CSRF invalide.']);
    exit;
}

require_once dirname(__DIR__) . '/function/connection_BD/index.php';
require_once dirname(__DIR__) . '/function/rbac.php';
require_once dirname(__DIR__) . '/function/cgl.php';

$tid = gp_tenant_id();
gp_load_permissions($conn, (int)$_SESSION['id_Gbutkm']);

if (!gp_can_any(['parametre', 'contrat']) && !gp_is_super_admin()) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Vous n’avez pas la permission de modifier les conditions générales.']);
    exit;
}

gp_ensure_cgl_table($conn);
$action = trim((string)($_POST['action'] ?? 'save'));

try {
    if ($action === 'save') {
        $id            = (int)($_POST['id'] ?? 0);
        $templateName  = trim((string)($_POST['template_name'] ?? ''));
        $title         = trim((string)($_POST['title'] ?? 'CONDITIONS GÉNÉRALES DE LOCATION'));
        $introText     = trim((string)($_POST['intro_text'] ?? ''));
        $footerNote    = trim((string)($_POST['footer_note'] ?? ''));
        $layoutMode    = ($_POST['layout_mode'] ?? 'two_col') === 'one_col' ? 'one_col' : 'two_col';
        $accentColor   = trim((string)($_POST['accent_color'] ?? '#1f2937'));
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $accentColor)) {
            $accentColor = '#1f2937';
        }
        $fontSize      = max(7, min(11, (int)($_POST['font_size'] ?? 8)));
        $showHeader    = !empty($_POST['show_company_header']) ? 1 : 0;
        $showSig       = !empty($_POST['show_signature_box']) ? 1 : 0;
        $renderSource  = (string)($_POST['render_source'] ?? 'custom');
        if (!in_array($renderSource, ['custom', 'image', 'disabled'], true)) {
            $renderSource = 'custom';
        }
        $setActive     = !empty($_POST['set_active']) ? 1 : 0;

        $rawArticles = json_decode((string)($_POST['articles_json'] ?? '[]'), true);
        if (!is_array($rawArticles)) {
            $rawArticles = [];
        }
        $cleanArticles = [];
        foreach ($rawArticles as $art) {
            if (!is_array($art)) {
                continue;
            }
            $aTitle = trim((string)($art['title'] ?? ''));
            $aBody  = trim((string)($art['body'] ?? ''));
            if ($aTitle === '' && $aBody === '') {
                continue;
            }
            $cleanArticles[] = [
                'title' => $aTitle !== '' ? $aTitle : 'Article',
                'body'  => $aBody,
            ];
        }

        if ($templateName === '') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Le nom du modèle est obligatoire.']);
            exit;
        }
        if ($title === '') {
            $title = 'CONDITIONS GÉNÉRALES DE LOCATION';
        }
        if ($renderSource === 'custom' && count($cleanArticles) === 0) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Ajoutez au moins un article dans les conditions générales.']);
            exit;
        }

        $articlesJson = json_encode($cleanArticles, JSON_UNESCAPED_UNICODE);

        $conn->beginTransaction();
        if ($setActive) {
            $conn->prepare("UPDATE tenant_conditions_generales SET is_active = 0 WHERE tenant_id = ?")->execute([$tid]);
        }

        if ($id > 0) {
            // Verify ownership
            $chk = $conn->prepare("SELECT id, is_active FROM tenant_conditions_generales WHERE id = ? AND tenant_id = ?");
            $chk->execute([$id, $tid]);
            $existing = $chk->fetch(PDO::FETCH_ASSOC);
            if (!$existing) {
                $conn->rollBack();
                http_response_code(404);
                echo json_encode(['ok' => false, 'message' => 'Modèle introuvable pour votre espace.']);
                exit;
            }
            $finalActive = $setActive ? 1 : (int)$existing['is_active'];
            $upd = $conn->prepare("
                UPDATE tenant_conditions_generales
                SET template_name = ?, title = ?, intro_text = ?, articles_json = ?, footer_note = ?,
                    layout_mode = ?, accent_color = ?, font_size = ?, show_company_header = ?,
                    show_signature_box = ?, render_source = ?, is_active = ?
                WHERE id = ? AND tenant_id = ?
            ");
            $upd->execute([
                $templateName, $title, $introText, $articlesJson, $footerNote,
                $layoutMode, $accentColor, $fontSize, $showHeader,
                $showSig, $renderSource, $finalActive,
                $id, $tid,
            ]);
            $savedId = $id;
            $msg = 'Modèle de conditions générales mis à jour avec succès.';
        } else {
            // Make sure name is unique for tenant
            $dupChk = $conn->prepare("SELECT COUNT(*) FROM tenant_conditions_generales WHERE tenant_id = ? AND template_name = ?");
            $dupChk->execute([$tid, $templateName]);
            if ((int)$dupChk->fetchColumn() > 0) {
                $conn->rollBack();
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Un modèle portant ce nom existe déjà. Choisissez un autre nom.']);
                exit;
            }
            $ins = $conn->prepare("
                INSERT INTO tenant_conditions_generales
                    (tenant_id, template_name, title, intro_text, articles_json, footer_note,
                     layout_mode, accent_color, font_size, show_company_header, show_signature_box, render_source, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $ins->execute([
                $tid, $templateName, $title, $introText, $articlesJson, $footerNote,
                $layoutMode, $accentColor, $fontSize, $showHeader, $showSig, $renderSource, $setActive,
            ]);
            $savedId = (int)$conn->lastInsertId();
            $msg = 'Nouveau modèle de conditions générales créé avec succès.';
        }
        $conn->commit();

        if (function_exists('gp_cache_invalidate_tenant')) {
            gp_cache_invalidate_tenant($tid);
        }
        echo json_encode([
            'ok'        => true,
            'id'        => $savedId,
            'message'   => $msg,
            'templates' => gp_list_cgl_templates($conn, $tid),
        ]);
        exit;
    }

    if ($action === 'activate') {
        $id = (int)($_POST['id'] ?? 0);
        $chk = $conn->prepare("SELECT id FROM tenant_conditions_generales WHERE id = ? AND tenant_id = ?");
        $chk->execute([$id, $tid]);
        if (!$chk->fetchColumn()) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Modèle introuvable.']);
            exit;
        }
        $conn->beginTransaction();
        $conn->prepare("UPDATE tenant_conditions_generales SET is_active = 0 WHERE tenant_id = ?")->execute([$tid]);
        $conn->prepare("UPDATE tenant_conditions_generales SET is_active = 1 WHERE id = ? AND tenant_id = ?")->execute([$id, $tid]);
        $conn->commit();
        echo json_encode([
            'ok'        => true,
            'id'        => $id,
            'message'   => 'Ce modèle est désormais actif sur tous vos nouveaux PDF de contrats.',
            'templates' => gp_list_cgl_templates($conn, $tid),
        ]);
        exit;
    }

    if ($action === 'duplicate') {
        $id = (int)($_POST['id'] ?? 0);
        $srcStmt = $conn->prepare("SELECT * FROM tenant_conditions_generales WHERE id = ? AND tenant_id = ?");
        $srcStmt->execute([$id, $tid]);
        $src = $srcStmt->fetch(PDO::FETCH_ASSOC);
        if (!$src) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Modèle source introuvable.']);
            exit;
        }
        $baseName = $src['template_name'] . ' (Copie)';
        $newName = $baseName;
        $n = 2;
        while (true) {
            $c = $conn->prepare("SELECT COUNT(*) FROM tenant_conditions_generales WHERE tenant_id = ? AND template_name = ?");
            $c->execute([$tid, $newName]);
            if ((int)$c->fetchColumn() === 0) {
                break;
            }
            $newName = $src['template_name'] . ' (Copie ' . $n++ . ')';
        }
        $ins = $conn->prepare("
            INSERT INTO tenant_conditions_generales
                (tenant_id, template_name, title, intro_text, articles_json, footer_note,
                 layout_mode, accent_color, font_size, show_company_header, show_signature_box, render_source, is_active)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)
        ");
        $ins->execute([
            $tid, $newName, $src['title'], $src['intro_text'], $src['articles_json'], $src['footer_note'],
            $src['layout_mode'], $src['accent_color'], (int)$src['font_size'],
            (int)$src['show_company_header'], (int)$src['show_signature_box'], $src['render_source'],
        ]);
        $newId = (int)$conn->lastInsertId();
        echo json_encode([
            'ok'        => true,
            'id'        => $newId,
            'message'   => 'Modèle dupliqué : ' . $newName,
            'templates' => gp_list_cgl_templates($conn, $tid),
        ]);
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $cntStmt = $conn->prepare("SELECT COUNT(*) FROM tenant_conditions_generales WHERE tenant_id = ?");
        $cntStmt->execute([$tid]);
        if ((int)$cntStmt->fetchColumn() <= 1) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Vous devez conserver au moins un modèle de conditions générales.']);
            exit;
        }
        $conn->beginTransaction();
        $del = $conn->prepare("DELETE FROM tenant_conditions_generales WHERE id = ? AND tenant_id = ?");
        $del->execute([$id, $tid]);
        // Ensure one active template remains
        $actChk = $conn->prepare("SELECT COUNT(*) FROM tenant_conditions_generales WHERE tenant_id = ? AND is_active = 1");
        $actChk->execute([$tid]);
        if ((int)$actChk->fetchColumn() === 0) {
            $firstId = $conn->prepare("SELECT id FROM tenant_conditions_generales WHERE tenant_id = ? ORDER BY id ASC LIMIT 1");
            $firstId->execute([$tid]);
            $fid = (int)$firstId->fetchColumn();
            if ($fid > 0) {
                $conn->prepare("UPDATE tenant_conditions_generales SET is_active = 1 WHERE id = ? AND tenant_id = ?")->execute([$fid, $tid]);
            }
        }
        $conn->commit();
        $list = gp_list_cgl_templates($conn, $tid);
        echo json_encode([
            'ok'        => true,
            'id'        => (int)($list[0]['id'] ?? 0),
            'message'   => 'Modèle supprimé.',
            'templates' => $list,
        ]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Action non reconnue.']);
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
