<?php

include "static/fpdf/fpdf.php";
$pdf = new FPDF($orientation = 'Portrait', $unit = 'mm', $size = 'letter');
$pdf->AddPage();
$pdf->SetTitle("Requerimento: " . $obj[0]->idExterno);
//logo, orden: origen, pos X, pos Y, DPI
$pdf->Image('static/images/logos/Secretaria de Turismo.jpg', 5, 5, -450);

//logo, orden: origen, pos X, pos Y, DPI
$pdf->Image('static/images/logos/queretaro.jpg', 155, 10, -500);

//////Cabecera de documento
$pdf->setFont('Arial', '', 11);
$pdf->SetFillColor(210, 210, 210, 1);
$pdf->setY(25);
$pdf->Cell(185, 7, "REQUERIMIENTO ADMINISTRATIVO", 1, 1, 'L', 1);
$pdf->Ln(3);
//////Fin tabla de datos 

//////tabla de datos
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(140, 6, "Nombre: " . mb_convert_encoding($obj[0]->nombre_empleado, 'ISO-8859-1', 'UTF-8'), 'R, L , T', 0, 'L');
$pdf->Cell(45, 6, "  Folio: " . $obj[0]->idExterno, 1, 1, 'L');
$pdf->Cell(140, 6, mb_convert_encoding($obj[0]->direccion, 'ISO-8859-1', 'UTF-8'), 'R, L, B', 0, 'L');
$pdf->Cell(45, 6, "  Fecha: " . $obj[0]->fecha_recibido_formato, 1, 1, 'L');
$pdf->Cell(140, 6, mb_convert_encoding('Asignado a: ' . $obj[0]->area_designada, 'ISO-8859-1', 'UTF-8'), 'R, L, B', 0, 'L');

$pdf->Cell(45, 6, " Presupuesto: " . $obj[0]->presupuesto_formato, 1, 1, 'L');
//////fin tabla de datos
$pdf->Ln(10);

/////////empieza la tabla de descripciones
$pdf->SetFont('Arial', '', 11);
// Header
$pdf->Cell(185, 8, mb_convert_encoding("Descripción", 'ISO-8859-1', 'UTF-8'), 1, 1, 'L', 1);

$pdf->SetFont('Arial', '', 9);

// Column widths
$w = array(30, 185);

// Data
foreach ($obj as $prod) {
        $width = 185;
        $line_height = 6;
        
        $pdf->MultiCell($w[1], (ceil(($pdf->GetStringWidth(1) / $width)) * $line_height), mb_convert_encoding($prod->descripcion, 'ISO-8859-1', 'UTF-8'), 1, 'J', 0);
}
////////Termina tabla de descripciones

///////Empieza tabla de justificacion

///////contacto
$pdf->SetFont('Arial', '', 9);
$pdf->Ln(5);
$pdf->MultiCell(185, (ceil(($pdf->GetStringWidth(1) / $width)) * $line_height), mb_convert_encoding('Contacto: ' . $obj[0]->nombre_contacto . ' | ' . $obj[0]->numero_contacto, 'ISO-8859-1', 'UTF-8'), 1, 'L', 0);
/////fin contacto

//cabecera
$pdf->SetFont('Arial', '', 11);
$pdf->Ln(10);
$pdf->Cell(185, 7, mb_convert_encoding("Justificación", 'ISO-8859-1', 'UTF-8'), 1, 1, 'L', 1);
$width = $w[1];
$line_height = 6;
$pdf->SetFont('Arial', '', 9);
$pdf->MultiCell(185, (ceil(($pdf->GetStringWidth(1) / $width)) * $line_height), mb_convert_encoding($obj[0]->justificacion, 'ISO-8859-1', 'UTF-8'), 1, 'L', 0);
//cuerpo
$pdf->Cell(185, 6,'', 0, 1);
//////Termina tabla de justificacion


/////////empieza la tabla de cuentas
$pdf->Ln(5);
$pdf->SetFont('Arial', '', 11);
// Header
$pdf->Cell(25, 8, mb_convert_encoding("Monto", 'ISO-8859-1', 'UTF-8'), 1, 0, 'L', 1);
$pdf->Cell(160, 8, mb_convert_encoding("Cuenta", 'ISO-8859-1', 'UTF-8'), 1, 1, 'L', 1);

$pdf->SetFont('Arial', '', 9);

// Column widths
$w = array(25, 160);

// Data
foreach ($cuentas as $cuenta) {
        $width = $w[1];
        $line_height = 5;

        $pdf->Cell($w[0], (ceil(($pdf->GetStringWidth($cuenta->cuenta) / $width)) * $line_height), mb_convert_encoding($cuenta->monto, 'windows-1252', 'UTF-8'), 1, 0, 'L', 0);
        $pdf->MultiCell($w[1], (ceil(($pdf->GetStringWidth($cuenta->monto) / $width)) * $line_height), mb_convert_encoding($cuenta->cuenta, 'ISO-8859-1', 'UTF-8'), 1, 'J', 0);
        
}
////////Termina tabla de cuentas

//cabecera
$pdf->SetFont('Arial', '', 8);
$pdf->Ln(10);
$pdf->Cell(92, 7, mb_convert_encoding(($obj[0]->direccion), 'windows-1252', 'UTF-8'), 0, 0, 'L', 0);
$pdf->Cell(92, 7, mb_convert_encoding("Unidad de Apoyo Administrativo", 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);

//cabecera
$pdf->SetFont('Arial', '', 6);
$pdf->Ln(40);
$pdf->Cell(92, 7, mb_convert_encoding("RECIBIDO: " . $obj[0]->fecha_recibido, 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);
$pdf->Ln(5);
$pdf->Cell(92, 7, mb_convert_encoding("PREAUTORIZACIÓN: " . $obj[0]->fecha_revisado, 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);
$pdf->Ln(5);
$pdf->Cell(92, 7, mb_convert_encoding("AUTORIZADO: " . $obj[0]->fecha_aprobado, 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);

$pdf->output();
