<?php
if (isset($_POST["insert"])) {
    require_once dirname(__DIR__) . '/media.php';
    $idfol = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
    if ($idfol <= 0) {
        include('function/alerts/danger_insert.php');
        return;
    }
    $targetDir = 'file_client/' . $idfol;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0750, true);
    }

    if (isset($_FILES['files']) && !empty($_FILES['files']['name'])) {
        $no_files = count($_FILES["files"]['name']);
        $uploadedAny = false;
        for ($i = 0; $i < $no_files; $i++) {
            if (($_FILES["files"]["error"][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                continue;
            }
            $check = gp_media_validate_document($_FILES["files"]["tmp_name"][$i]);
            if (!$check['ok']) {
                echo '<div class="alert alert-danger m-3">' . htmlspecialchars($check['error'], ENT_QUOTES, 'UTF-8') . '</div>';
                continue;
            }
            if (move_uploaded_file($_FILES["files"]["tmp_name"][$i], $targetDir . '/' . $check['safe_name'])) {
                $uploadedAny = true;
            }
        }
        if ($uploadedAny) {
            echo '<script>window.location.href = "details_client.php?idclient=' . $idfol . '";</script>';
        } else {
            include('function/alerts/danger_insert.php');
        }
    }
}
