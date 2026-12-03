<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['id_Gbutkm'])) {
    header('Location: ../../login.php');
    exit;
}

require_once dirname(__FILE__) . '/../vendor/autoload.php';

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;

try {
    $__cglPreviewId = isset($_GET['id']) ? (int)$_GET['id'] : null;
    ob_start();
    include dirname(__FILE__) . '/res/conception_condiction_CRT.php';
    $content = trim(ob_get_clean());

    if ($content === '') {
        header('Content-Type: text/html; charset=utf-8');
        echo '<p style="font-family:sans-serif;padding:24px;">Ce modèle est configuré comme désactivé ou sans image statique.</p>';
        exit;
    }

    $html2pdf = new Html2Pdf('P', 'A4', 'fr');
    $html2pdf->setTestTdInOnePage(false);
    $html2pdf->pdf->SetDisplayMode('fullpage');
    $html2pdf->writeHTML($content);
    $html2pdf->output('Conditions_Generales_Location.pdf');
} catch (Html2PdfException $e) {
    if (isset($html2pdf)) {
        $html2pdf->clean();
    }
    $formatter = new ExceptionFormatter($e);
    echo $formatter->getHtmlMessage();
}
