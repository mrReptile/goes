<?php

include "static/fpdf/fpdf.php";
$pdf = new FPDF($orientation = 'Portrait', $unit = 'mm', $size = 'letter' );
        $pdf->AddPage();
        $pdf->SetTitle("Requerimento: ");
        //logo, orden: origen, pos X, pos Y, DPI
        $pdf->Image('static/images/logos/Secretaria de Turismo.jpg',5,5,-450);

        //logo, orden: origen, pos X, pos Y, DPI
        $pdf->Image('static/images/logos/queretaro.jpg',155,10,-500);

        //////Cabecera de documento
        $pdf->setFont('Arial', '', 11);
        $pdf->SetFillColor(210, 210, 210, 1);
        $pdf->setY(25);
        $pdf->Cell(185, 7, "REQUERIMIENTO ADMINISTRATIVO", 1, 1, 'L', 1);
        $pdf->Ln(3);
        //////Fin tabla de datos 

        //////tabla de datos
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(140, 6, "Nombre: ", 'R, L , T', 0, 'L');
        $pdf->Cell(45, 6, "  Folio: ", 1, 1, 'L');
        $pdf->Cell(140, 6, "Direccion", 'R, L, B', 0, 'L');
        $pdf->Cell(45, 6, "  Fecha: ", 1, 1, 'L');
        $pdf->Cell(140, 6, "", 0, 0, 'L');
        $pdf->Cell(45, 6, "Presup. req: ", 1, 1, 'L');
        //////fin tabla de datos
        $pdf->Ln(10);

        /////////empieza la tabla de productos
        $pdf->SetFont('Arial', '', 11);
        // Header
        $pdf->Cell(185, 8, mb_convert_encoding("Descripción", 'ISO-8859-1', 'UTF-8'), 1, 1, 'L');

        $pdf->SetFont('Arial', '', 9);

        // Column widths
        $w = array(30, 155);

        // Data
        // foreach($obj as $prod){
        //     $width = $w[1];
        //     $line_height = 6;

        //     //para que las celdas se ajusten se restan las diferencias con las formulas que se hacen para el height
        //     $pdf->Cell($w[0], (ceil(($pdf->GetStringWidth($prod->descripcion) / $width)) * $line_height), $prod->cantidad, 1, 0, 'C', 0);
        //     $pdf->MultiCell($w[1], (ceil(($pdf->GetStringWidth($prod->cantidad) / $width)) * $line_height), utf8_decode($prod->descripcion), 1, 'J', 0);
      
        // }
        ////////Termina tabla de productos

        ///////Empieza tabla de observaciones

        //cabecera
        $pdf->SetFont('Arial', '', 11);
        $pdf->Ln(20);
        $pdf->Cell(185, 7, mb_convert_encoding("JUSTIFICACIÓN", 'ISO-8859-1', 'UTF-8'), 1, 1, 'L', 1);
        $width = $w[1];
        $line_height = 5;
        $pdf->SetFont('Arial', '', 10);
        // $pdf->MultiCell(185, (ceil(($pdf->GetStringWidth($obj[0]->observacion) / $width)) * $line_height), "obs", 1, 'L', 0);
        //cuerpo
        $pdf->Cell(185, 6, );
        //////Termina tabla de observaciones

        //cabecera
        $pdf->SetFont('Arial', '', 8);
        $pdf->Ln(10);
        $pdf->Cell(92, 7, mb_convert_encoding("VEGA VAZQUÉZ MELLADO ADRIANA", 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);
        $pdf->Cell(92, 7, mb_convert_encoding("JEFE DE UNIDAD DE APOYO ADMINISTRATIVO", 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);

        //cabecera
        $pdf->SetFont('Arial', '', 6);
        $pdf->Ln(60);
        $pdf->Cell(92, 7, mb_convert_encoding("RECIBIDO", 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);
        $pdf->Ln(10);
        $pdf->Cell(92, 7, mb_convert_encoding("PREAUTORIZACIÓN", 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);

        $pdf->output();
