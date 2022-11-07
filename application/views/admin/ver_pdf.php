<?php
    
include "static/fpdf/fpdf.php";
$pdf = new FPDF($orientation = 'Portrait', $unit = 'mm', $size = 'letter' );
        $pdf->AddPage();
        
        //logo, orden: origen, pos X, pos Y, DPI
        $pdf->Image('static/images/logos/Secretaria de Turismo.jpg',5,5,-450);

        //logo, orden: origen, pos X, pos Y, DPI
        $pdf->Image('static/images/logos/queretaro.jpg',155,10,-500);

        //////Cabecera de documento
        $pdf->setFont('Arial', '', 11);
        $pdf->SetFillColor(210, 210, 210, 1);
        $pdf->setY(25);
        $pdf->Cell(185, 7, "REQUERIMIENTO DE PAPELERIA", 1, 1, 'L', 1);
        $pdf->Ln(3);
        //////Fin tabla de datos 

        //////tabla de datos
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(140, 6, "Nombre: " . $obj[0]->Apaterno . " ". $obj[0]->Amaterno . " " . $obj[0]->Nombre, 'R, L , T', 0, 'L');
        $pdf->Cell(45, 6, "  Folio: ". $obj[0]->id_req, 1, 1, 'L');
        $pdf->Cell(140, 6, utf8_decode("DIRECCIÓN DE PROMOCIÓN TURISTICA DE SECTUR"), 'R, L, B', 0, 'L');
        $pdf->Cell(45, 6, "  Fecha: " . $obj[0]->fecha , 1, 1, 'L');
        //////fin tabla de datos
        $pdf->Ln(10);

        /////////empieza la tabla de productos
        $pdf->SetFont('Arial', '', 11);
        // Header
        $pdf->Cell(30, 8, utf8_decode("CANTIDAD"), 1, 0, 'C');
        $pdf->Cell(155, 8, utf8_decode("DESCRIPCIÓN"), 1, 1, 'L');

        $pdf->SetFont('Arial', '', 9);

        // Column widths
        $w = array(30, 155);

        // Data
        foreach($obj as $prod){

            $pdf->Cell($w[0], 7, $prod->cantidad, 1, 0, 'C');
            $pdf->Cell($w[1], 7, utf8_decode($prod->descripcion), 1, 0, 'L');
            $pdf->Ln();
        }
        ////////Termina tabla de productos

        ///////Empieza tabla de observaciones

        //cabecera
        $pdf->SetFont('Arial', '', 11);
        $pdf->Ln(20);
        $pdf->Cell(185, 7, "OBSERVACIONES", 1, 1, 'L', 1);
        $pdf->Cell(185, 25, $obj[0]->observacion, 1, 1, 'L');
        //cuerpo
        $pdf->Cell(185, 6, );
        //////Termina tabla de observaciones

        //////Empieza tabla de firma
        $pdf->setFont('Arial', '', 10);
        $pdf->Ln(30);
        $pdf->SetX(130);
        $pdf->Cell(65, 7, "Recibido", 1, 1, 'L', 1);
        $pdf->SetX(130);
        $pdf->Cell(65, 45, "", 1, 1, 'L');
        //////Termina tabla de firma

        $pdf->output();
?>