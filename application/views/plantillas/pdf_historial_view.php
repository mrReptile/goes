<?php

//var_dump($obj[0]->id_historial);

include "static/fpdf/fpdf.php";
$pdf = new FPDF($orientation = 'Portrait', $unit = 'mm', $size = 'letter');
$pdf->addPage();

$pdf->setTitle("Historial: " . $obj[0]->id_historial);
$pdf->Image('static/images/logos/Secretaria de Turismo.jpg', 10, 20, -450);

$pdf->SetY(25);
$pdf->SetFont('Arial', 'U', 7);
$pdf->Cell(190, 4, 'FORMATO DE TRASPASO DE BIENES', 0, 1, 'C', 0);

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(190, 4, mb_convert_encoding('SECRETARÍA DE TURISMO', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C', 0);
$pdf->Cell(190, 4, 'UNIDAD DE APOYO ADMINISTRATIVO', 0, 1, 'C', 0);


////// cabecera del documento ///////
$pdf->SetFont('Arial', '', 8);
$pdf->SetFillColor(220, 220, 220, 1);
$pdf->SetY(35);
$pdf->SetX(20);
$pdf->Cell(170, 7, " ", 0, 1, 'C', 0);

$pdf->Cell(95, 6, "", 0, 0, 'C', 0);
$pdf->Cell(95, 6, "FECHA:           " . $obj[0]->fecha, 0, 1, 'L', 0);
$pdf->Cell(95, 6, "RESGUARDANTE ACTUAL", 1, 0, 'C', 1);
$pdf->Cell(95, 6, "RESGUARDANTE ANTERIOR", 1, 1, 'C', 1);
$pdf->Cell(20, 6, "Nombre:", 1, 0, 'L', 0);
$pdf->Cell(75, 6, mb_convert_encoding($obj[0]->empleado_anterior, 'ISO-8859-1', 'UTF-8'), 1, 0, 'L', 0);
$pdf->Cell(20, 6, "Nombre:", 1, 0, 'L', 0);
$pdf->Cell(75, 6, mb_convert_encoding($obj[0]->empleado_nuevo, 'ISO-8859-1', 'UTF-8'), 1, 1, 'L', 0);
$pdf->Cell(20, 6, mb_convert_encoding("Nº Empleado:", 'ISO-8859-1', 'UTF-8'), 1, 0, 'L', 0);
$pdf->Cell(75, 6, $obj[0]->NumEmp_anterior, 1, 0, 'L', 0);
$pdf->Cell(20, 6, mb_convert_encoding("Nº Empleado:", 'ISO-8859-1', 'UTF-8'), 1, 0, 'L', 0);
$pdf->Cell(75, 6, $obj[0]->NumEmp_nuevo, 1, 1, 'L', 0);
$pdf->Cell(20, 6, mb_convert_encoding('Dirección:', 'ISO-8859-1', 'UTF-8'), 1, 0, 'L', 0);
$pdf->Cell(75, 6, mb_convert_encoding($obj[0]->dir_anterior, 'ISO-8859-1', 'UTf-8'), 1, 0, 'L', 0);
$pdf->Cell(20, 6, mb_convert_encoding("Dirección", 'ISO-8859-1', 'UTF-8'), 1, 0, 'L', 0);
$pdf->Cell(75, 6, mb_convert_encoding($obj[0]->dir_nuevo, 'ISO-8859-1', 'UTF-8'), 1, 1, 'L', 0);
////// fin de cabecera //////////////

$pdf->Ln(5);

$pdf->SetFont('Arial', '', 8);
$pdf->Cell(190, 6, mb_convert_encoding('Observaciones', 'ISO-8859-1', 'UTF-8'), 1, 1, 'L', 1);
$pdf->MultiCell(190, (ceil(($pdf->GetStringWidth($obj[0]->obs_historial) / 190)) * 1.25),  mb_convert_encoding($obj[0]->obs_historial, 'ISO-8859-1', 'UTF-8'), 1, 'J', 0);

$pdf->Ln(5);

////// Inicio de bienes /////////////
$pdf->SetFont('Arial', '', 8);
$pdf->Cell(20, 7, mb_convert_encoding("Nº Inventario", 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1);
$pdf->Cell(95, 7, mb_convert_encoding('Descripción', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', 1);
$pdf->Cell(75, 7, "Observaciones", 1, 1, 'C', 1);

$w = array(20, 95, 75);

foreach($obj as $bien){
    $pdf->Cell($w[0], 7, $bien->etiqueta, 1, 0, 'L', 0);
    $pdf->Cell($w[1], 7, $bien->descripcion, 1, 0, 'L', 0);
    $pdf->Cell($w[2], 7, $bien->observaciones, 1, 0, 'L', 0);
    $pdf->Ln();
}

////// Fin de bienes   //////////////

////// Condiciones //////
$pdf->Cell(190, 6, '*LOS INTERESADOS FIRMAN DE CONFORMIDAD Y DAN POR REVISADO LAS CONDICIONES DE DICHOS BIENES*', 0, 1, 'C', 0);
////// Condiciones //////

$pdf->Ln(10);

////// firmas //////
$pdf->setFont('Arial', '', 7);
$pdf->Ln(10);
$pdf->SetX(25);
$pdf->Cell(70, 15, "Entrega", 0, 0, 'C');
$pdf->SetX($pdf->GetX() - 70);
$pdf->setFont('Arial', 'B', 7);
$pdf->Cell(70, 5, $obj[0]->empleado_anterior, 'B', 0, 'C', 0);

$pdf->setFont('Arial', '', 7);
$pdf->SetX(115);
$pdf->Cell(70, 15, "Recibe", 0, 0, 'C');
$pdf->SetX($pdf->GetX() - 70);
$pdf->setFont('Arial', 'B', 7);
$pdf->Cell(70, 5, mb_convert_encoding($obj[0]->empleado_nuevo, 'ISO-8859-1', 'UTF-8'), 'B', 0, 'C', 0);
$pdf->Ln(30);

$pdf->setFont('Arial', '', 7);
$pdf->SetX(70);
$pdf->Cell(70, 15, "VoBo. Unidad de Apoyo Administrativo", 0, 0, 'C');
$pdf->SetX($pdf->GetX() - 70);
$pdf->setFont('Arial', 'B', 7);
$pdf->Cell(70, 5, mb_convert_encoding('MTRO. CRISTOFER MERLOS MONTES', 'ISO-8859-1', 'UTF-8'), 'B', 1, 'C', 0);
////// fin firmas///

$pdf->Ln(30);

////// pie /////////
$pdf->SetFont('Arial', '', 7);
$pdf->Cell(25, 4, 'Cc. Interesados', 0, 1, 'L', 0);
$pdf->Cell(25, 4, 'Original: UAA', 0, 1, 'L', 0);
////// fin pie /////

$pdf->output();