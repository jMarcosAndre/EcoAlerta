<?php
require __DIR__ . "/vendor/autoload.php";

use Spipu\Html2Pdf\Html2Pdf;

$html2pdf = new Html2Pdf("P", "A4", "pt");
$html2pdf->writeHTML("<h1>Teste MENTALITY</h1><p>SE VC TÁ LENDO ISSO É PQ FOI CARAIO.</p>");
$html2pdf->output("teste.pdf");
?>