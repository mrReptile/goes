<?php

defined('BASEPATH') or exit('NO direct script access allowed');

class Pdf extends CI_Controller
{

    function __costruct()
    {
        parent::__construct();

        require_once APPPATH . 'static/fpdf/fpdf.php';
    }

    public function pdf_requerimiento()
    {
        //ruta del archivo para crear pdf
        include "static/fpdf/fpdf.php";

        $pdf = new FPDF($orientation = 'Portrait', $unit = 'mm', $size = 'letter' );
        $pdf->AddPage();
        
        //logo, orden: origen, pos X, pos Y, DPI
        $pdf->Image('static/images/logos/Secretaria de Turismo.jpg',5,5,-450);

        //////Cabecera de documento
        $pdf->setFont('Arial', '', 11);
        $pdf->SetFillColor(210, 210, 210, 1);
        $pdf->setY(25);
        $pdf->Cell(185, 7, "REQUERIMIENTO DE PAPELERIA", 1, 1, 'L', 1);
        $pdf->Ln(3);
        //////Fin tabla de datos 

        //////tabla de datos
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(140, 6, "Nombre: MEYER JACOME ANA ROSA", 'R, L , T', 0, 'L');
        $pdf->Cell(45, 6, "  Folio:", 1, 1, 'L');
        $pdf->Cell(140, 6, utf8_decode("DIRECCIÓN DE PROMOCIÓN TURISTICA DE SECTUR"), 'R, L, B', 0, 'L');
        $pdf->Cell(45, 6, "  Fecha:", 1, 1, 'L');
        //////fin tabla de datos
        $pdf->Cell(140, 10, "", 1, 1, 'L');

        /////////empieza la tabla de productos
        $pdf->SetFont('Arial', '', 11);
        // Header
        $pdf->Cell(30, 8, utf8_decode("CANTIDAD"), 1, 0, 'C');
        $pdf->Cell(155, 8, utf8_decode("DESCRIPCIÓN"), 1, 1, 'L');

        $pdf->SetFont('Arial', '', 9);
        // Array de Productos
        $products = array(
            array("3", "Producto 1"),
            array("30", "Producto 2"),
            array("100", "Producto 3"),
            array("200", "Producto 3"),
            array("2", "Producto 3"),
            array("2", "Producto 3"),
            array("0", "Producto 3"),
            array("0", "Producto 3")
        );
        // Column widths
        $w = array(30, 155);

        // Data
        foreach ($products as $row) {
            $pdf->Cell($w[0], 7, $row[0], 1, 0, 'C');
            $pdf->Cell($w[1], 7, $row[1], 1, 0, 'L');
            $pdf->Ln();
        }
        ////////Termina tabla de productos

        ///////Empieza tabla de observaciones

        //cabecera
        $pdf->SetFont('Arial', '', 11);
        $pdf->Ln(20);
        $pdf->Cell(185, 7, "OBSERVACIONES", 1, 1, 'L', 1);
        $pdf->Cell(185, 25, "", 1, 1, 'L');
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
    }
}
