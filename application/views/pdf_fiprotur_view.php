<?php
////////////////// variables definidad en caso de////////////////////////////////////
//unicamente para el año dinamico del folio
$year = date("Y");
$sesion_celebrada = '1a';
$fecha_sesion = '31 de enero del 2023';
////////////////////////////////////////////////////////////////////////////////////

include "static/fpdf/fpdf.php";
$pdf = new FPDF($orientation = 'Portrait', $unit = 'mm', $size = 'letter');
$pdf->AddPage();
$pdf->SetTitle("Requerimento: " . $obj[0]->idExterno);
//logo, orden: origen, pos X, pos Y, DPI
$pdf->Image('static/images/logos/fiprotur.jpg', 7, 5, 30);

//////Cabecera de documento
$pdf->setFont('Arial', '', 11);
$pdf->SetFillColor(210, 210, 210, 1);
$pdf->setY(25);
$pdf->Cell(185, 7, "REQUERIMIENTO ADMINISTRATIVO", 1, 1, 'L', 1);
$pdf->Ln(3);
//////Fin tabla de datos 

//////tabla de datos
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(140, 6, "Nombre: " . mb_convert_encoding($obj[0]->nombre_empleado , 'ISO-8859-1', 'UTF-8'), 'R, L , T', 0, 'L');
$pdf->Cell(45, 6,  '  ST/FIPROTUR/' . $obj[0]->idExterno . '/' .  $year, 1, 1, 'L');
$pdf->Cell(140, 6, mb_convert_encoding($obj[0]->direccion, 'ISO-8859-1', 'UTF-8'), 'R, L, B', 0, 'L');
$pdf->Cell(45, 6, "  Fecha: " . $obj[0]->fecha_recibido_formato, 1, 1, 'L');
$pdf->Cell(140, 6, mb_convert_encoding('Asignado a: ' . strtolower($obj[0]->area_designada), 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
$pdf->Cell(45, 6, "  Presupuesto: " . $obj[0]->presupuesto_formato, 1, 1, 'L');
//////fin tabla de datos
$pdf->Ln(5);

$pdf->SetFont('Arial', '', 9);
$pdf->Cell(185, 6, "A QUIEN CORRESPONDA", 0, 1);
$pdf->Cell(185, 6, "Presente", 0, 1);
$pdf->MultiCell(190, 6, mb_convert_encoding("Con base en la " . $sesion_celebrada . " sesión ordinaria del Comité Técnico del Fideicomiso Promotor de Turismo en el Estado de Querétaro, celebrada el día " . $fecha_sesion . ", solicito amablemente lo siguiente:", 'ISO-8859-1', 'UTF-8'), 0, 1);

$pdf->Ln(5);

/////////empieza la tabla de descripciones
$pdf->SetFont('Arial', '', 11);
// Header
$pdf->Cell(185, 8, mb_convert_encoding("Descripción", 'ISO-8859-1', 'UTF-8'), 1, 1, 'L', 1);

$pdf->SetFont('Arial', '', 9);

// Column widths
$w = array(30, 185);

// Data
foreach ($obj as $desc) {
        $width = 185;
        $line_height = 6;
        
        $pdf->MultiCell($w[1], (ceil(($pdf->GetStringWidth(1) / $width)) * $line_height), mb_convert_encoding($desc->descripcion, 'ISO-8859-1', 'UTF-8'), 1, 'J', 0);
}
////////Termina tabla de descripciones

///////contacto
$pdf->SetFont('Arial', '', 9);
$pdf->Ln(5);
$pdf->MultiCell(185, (ceil(($pdf->GetStringWidth(1) / $width)) * $line_height), mb_convert_encoding('Contacto: ' . $obj[0]->nombre_contacto . ' | ' . $obj[0]->numero_contacto, 'ISO-8859-1', 'UTF-8'), 1, 'L', 0);/////fin contacto

///////Empieza tabla de justificacion
//cabecera
$pdf->SetFont('Arial', '', 11);
$pdf->Ln(5);
$pdf->Cell(185, 7, mb_convert_encoding("Justificación", 'ISO-8859-1', 'UTF-8'), 1, 1, 'L', 1);
$width = $w[1];
$line_height = 6;
$pdf->SetFont('Arial', '', 9);
$pdf->MultiCell(185, (ceil(($pdf->GetStringWidth(1) / $width)) * $line_height), mb_convert_encoding($obj[0]->justificacion, 'ISO-8859-1', 'UTF-8'), 1, 'L', 0);
//cuerpo
$pdf->Cell(185, 6,);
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


$pdf->SetFont('Arial', '', 9);
$pdf->Ln(5);
$pdf->Cell(185, 7, 'Lo anterior alineado al Plan Estatal de Desarrollo 2021-2027', 0, 1);
$pdf->Cell(185, 7, 'Proyecto: ' . mb_convert_encoding($obj[0]->nombre_proyecto, 'ISO-8859-1', 'UTF-8') );

//cabecera
$pdf->SetFont('Arial', '', 8);
$pdf->Ln(15);
$pdf->Cell(92, 7, mb_convert_encoding("Sin más por el momento quedo de usted.", 'ISO-8859-1', 'UTF-8'), 0, 1, 'L', 0);
$pdf->Ln(5);
$pdf->Cell(92, 7, mb_convert_encoding("A T E N T A M E N T E", 'ISO-8859-1', 'UTF-8'), 0, 1, 'L', 0);
$pdf->Cell(92, 7, mb_convert_encoding('"Querétaro juntos adelante"', 'ISO-8859-1', 'UTF-8'), 0, 1, 'L', 0);
$pdf->Ln(10);
$pdf->MultiCell(65, 7, mb_convert_encoding("C. Adriana Vega Vazquez Mellado", 'ISO-8859-1','UTF-8'));
$pdf->MultiCell(70, 7, mb_convert_encoding("Secretario Suplente del Comité Técnico", 'ISO-8859-1','UTF-8'));
//$pdf->Cell(92, 7, mb_convert_encoding('c.c.p. Lic. Adriana Vega Vazquez Mellado  / Minutario', 'ISO-8859-1', 'UTF-8'), 0, 1, 'L', 0);
$pdf->Cell(92, 7, mb_convert_encoding('c.c.p. Minutario', 'ISO-8859-1', 'UTF-8'), 0, 1, 'L', 0);

//cabecera
$pdf->SetFont('Arial', '', 6);
$pdf->Ln(10);
$pdf->Cell(50, 7, mb_convert_encoding("RECIBIDO: " . $obj[0]->fecha_recibido, 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);
$pdf->Cell(50, 7, mb_convert_encoding("PREAUTORIZACIÓN: " . $obj[0]->fecha_revisado, 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);
$pdf->Cell(50, 7, mb_convert_encoding("AUTORIZADO: " . $obj[0]->fecha_aprobado, 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);

$pdf->output();