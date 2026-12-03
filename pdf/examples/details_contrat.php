<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/**
 * Html2Pdf Library - example
 *
 * HTML => PDF converter
 * distributed under the OSL-3.0 License
 *
 * @package   Html2pdf
 * @author    Laurent MINGUET <webmaster@html2pdf.fr>
 * @copyright 2017 Laurent MINGUET
 */
 


require_once dirname(__FILE__).'/../vendor/autoload.php';

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;

try {
    
   
    // get the HTML
    ob_start();
    include dirname(__FILE__).'/res/conception_contrat.php';
    include dirname(__FILE__).'/res/conception_condiction_CRT.php';
    include dirname(__FILE__).'/res/conception_DPL.php';
    $content = ob_get_clean();
    $num_contart = $_GET['num_contrat'] ?? '';

    $html2pdf = new Html2Pdf('P', 'A4', 'fr');
    $html2pdf->setTestTdInOnePage(false);
    $html2pdf->pdf->SetDisplayMode('fullpage');
    $html2pdf->writeHTML($content);
    $html2pdf->output('Num_contrat'.$num_contart.'.pdf');
} catch (Html2PdfException $e) {
    $html2pdf->clean();

    $formatter = new ExceptionFormatter($e);
    echo $formatter->getHtmlMessage();
}
