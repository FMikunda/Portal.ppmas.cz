<?php
session_start();

include ("vendor/autoload.php");


$template   =   "podatelnasvj/templates/invoiceConfirmation.pdf";
$file       =   "files/podatelnasvj/tmp/test.pdf";
$mode       =   "F";

  // initiate FPDI
  $pdf = new \setasign\Fpdi\Fpdi();
  // add a page
  $pdf->AddPage();
  // set the source file
  $pdf->setSourceFile($template);
  // import page 1
  $tplIdx = $pdf->importPage(1);
  // use the imported page and place it at position 10,10 with a width of 100 mm
  $pdf->useTemplate($tplIdx);

    // Cislo faktury
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('Dejavu',"",16);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(70, 48);
    $pdf->Cell(100, 10, '2024-0-001', 0, 0, '');


    // Datum schvaleni
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('Dejavu',"",16);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(70, 60);
    $pdf->Cell(100, 10, '14.7.2024', 0, 0, '');

    // Dodavatel
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('Dejavu',"",14);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(70, 71);
    $pdf->Cell(130, 10, 'Prague Property Managemet a.s. (1241454)', 0, 0, '');

    // Spravce
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('Dejavu',"",14);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(70, 82);
    $pdf->Cell(130, 10, 'Zděnek Šimeček', 0, 0, '');

    // Text potvrzeni
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('Dejavu',"",10);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(70, 107);
    $pdf->MultiCell(120, 7, 'Zděnek Šimeček f fdnk,f dklhjkl hlh jkl hjkl hkjlh lkj hlkjh lkjh jklh klj hlkjh kljh lkj',0);

    
    @$pdf->Output('I', $file);
    

?>