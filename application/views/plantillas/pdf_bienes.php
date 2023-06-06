<?php

include 'static/fpdf/fpdf.php';


class PDF_MC_Table extends FPDF{
    protected $widths;
    protected $aligns;
    protected $NumEmp;
    protected $Nombre;
    protected $Clave;
    protected $Depto;

    function SetWidths($w)
    {
        // Set the array of column widths
        $this->widths = $w;
    }

    function SetAligns($a)
    {
        // Set the array of column alignments
        $this->aligns = $a;
    }

    function Row($data)
    {
        // Calculate the height of the row
        $nb = 0;
        for ($i = 0; $i < count($data); $i++)
            $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
        $h = 5 * $nb;
        // Issue a page break first if needed
        $this->CheckPageBreak($h);
        // Draw the cells of the row
        for ($i = 0; $i < count($data); $i++) {
            $w = $this->widths[$i];
            $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
            // Save the current position
            $x = $this->GetX();
            $y = $this->GetY();
            // Draw the border
            //$this->Rect($x,$y,$w,$h);
            // Print the text
            $this->MultiCell($w, 5, $data[$i], 0, $a);
            // Put the position to the right of the cell
            $this->SetXY($x + $w, $y);
        }
        // Go to the next line
        $this->Ln($h);
    }

    function CheckPageBreak($h)
    {
        // If the height h would cause an overflow, add a new page immediately
        if ($this->GetY() + $h > $this->PageBreakTrigger)
            $this->AddPage($this->CurOrientation);
    }

    function NbLines($w, $txt)
    {
        // Compute the number of lines a MultiCell of width w will take
        if (!isset($this->CurrentFont))
            $this->Error('No font has been set');
        $cw = $this->CurrentFont['cw'];
        if ($w == 0)
            $w = $this->w - $this->rMargin - $this->x;
        $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', (string)$txt);
        $nb = strlen($s);
        if ($nb > 0 && $s[$nb - 1] == "\n")
            $nb--;
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if ($c == ' ')
                $sep = $i;
            $l += $cw[$c];
            if ($l > $wmax) {
                if ($sep == -1) {
                    if ($i == $j)
                        $i++;
                } else
                    $i = $sep + 1;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            } else
                $i++;
        }
        return $nl;
    }

    function setData($obj){
        $this->NumEmp = $obj[0]->NumEmp;
        $this->Nombre = $obj[0]->empleado;
        $this->Clave  = $obj[0]->CLAVE;
        $this->Depto  = $obj[0]->nombre_depto;
    }
    
    function Header()
    {
        $this->SetTitle('Bienes_' . $this->NumEmp . ' - ' . date("d/m/y"));
        $this->Image('static/images/logos/Secretaria de Turismo.jpg', 5, 10, -450);

        $this->SetY(10);
        $this->setFont('Arial', 'B', 11);
        $this->Cell(200, 6, mb_convert_encoding('PODER EJECUTIVO DEL ESTADO DE QUERÉTARO', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C', 0);

        $this->SetFont('Arial', '', 8);
        $this->Cell(200, 4, mb_convert_encoding('OFICIALÍA MAYOR', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C', 0);
        $this->Cell(200, 4, mb_convert_encoding('DIRECCIÓN DE CONTROL PATRIMONIAL', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C', 0);
        $this->Cell(200, 4, mb_convert_encoding('CONTROL DE INVENTARIOS', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C', 0);
        $this->Cell(200, 4, mb_convert_encoding("Resguardo de bienes muebles y equipo al : " . date("d/m/y"), 'ISO-8859-1', 'UTF-8'), 0, 1, 'C', 0);
        $this->Cell(200, 4, mb_convert_encoding('Página ' . $this->PageNo() . ' de {nb}', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', 0);

        $this->SetFont('Arial', '', 7);
        $this->SetY(40);
        $this->Cell(25, 4, mb_convert_encoding('Empleado:', 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);
        $this->Cell(15, 4, $this->NumEmp, 0, 0, 'L', 0);
        $this->Cell(100, 4, mb_convert_encoding($this->Nombre, 'ISO-8859-1', 'UTF-8'), 0, 1, 'L', 0);
        $this->Cell(25, 4, mb_convert_encoding('Organización:', 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);
        $this->Cell(15, 4, $this->Clave, 0, 0, 'L', 0);
        $this->Cell(100, 4, mb_convert_encoding(strtoupper($this->Depto), 'ISO-8859-1', 'UTF-8'), 0, 1, 'L', 0);
        $this->Cell(25, 4, '', 0, 0, 'L', 0);
        $this->Cell(15, 4, '1MTU', 0, 0, 'L', 0);
        $this->Cell(100, 4, mb_convert_encoding('SECRETARÍA DE TURISMO', 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', 0);

        $this->Ln(10);

        $this->SetFont('Arial', '', 7);
        $this->MultiCell(195, 4, mb_convert_encoding(
            "El resguardo de un bien propiedad del Poder Ejecutivo del Estado, ímplica para un funcionario público, la guarda " .
                "y custodia para el buen uso, conservación y mantenimiento de los recursos de la Hacienda Pública Estatal, con fundamento en la Ley General de " .
                "Responsabilidades Administrativas en sus artículos 7 fracción VI, y 9 fracción III. Así también como la normatividad o reglamentación que regule el caso concreto",
            'ISO-8859-1',
            'UTF-8'
        ), 0, 'J', 0);

        $this->Ln(5);
        
        $this->SetFont('Arial', '', 7);

        $this->Ln(5);
        $this->Cell(20, 4, "No. Etiqueta", 'B', 0, 'L', 0);
        $this->Cell(1, 4, '', 0, 0, 'L', 0);
        $this->Cell(45, 4, mb_convert_encoding("Descripción", 'ISO-8859-1', 'UTF-8'), 'B', 0, 'L', 0);
        $this->Cell(1, 4, '', 0, 0, 'L', 0);
        $this->Cell(30, 4, "No. serie", 'B', 0, 'L', 0);
        $this->Cell(1, 4, '', 0, 0, 'L', 0);
        $this->Cell(20, 4, 'Marca', 'B', 0, 'L', 0);
        $this->Cell(1, 4, '', 0, 0, 'L', 0);
        $this->Cell(25, 4, 'Modelo', 'B', 0, 'L', 0);
        $this->Cell(1, 4, '', 0, 0, 'L', 0);
        $this->Cell(45, 4, "Comentarios", 'B', 1, 'L', 0);
    }
}

$pdf = new PDF_MC_Table($orientation = 'portrait', $unit = 'mm', $size = 'letter');
$pdf->setData($obj);
$pdf->AddPage();
$pdf->AliasNbPages();


$pdf->SetWidths(array(20, 1, 45, 1, 30, 1, 20, 1, 25, 1, 45));

foreach ($obj as $bien) {
    $pdf->Row(array($bien->etiqueta, '', mb_convert_encoding($bien->descripcion, 'ISO-8859-1', 'UTF-8'), '', mb_convert_encoding($bien->serie, 'ISO-8859-1', 'UTF-8'), '', mb_convert_encoding($bien->fabricante, 'ISO-8859-1', 'UTF-8'), '', $bien->modelo, '', mb_convert_encoding($bien->comentarios, 'ISO-8859-1', 'UTF-8')));
}

$pdf->Ln(4);

$pdf->SetFont('Arial', '', 9);
$pdf->Cell(200, 6, "Total de bienes: " . sizeof($obj), 'T', 1, 'L', 0);

$pdf->Ln(25);

$pdf->SetX(15);
$pdf->SetFont('Arial', '', 7);
$pdf->Cell(60, 5, mb_convert_encoding($obj[0]->empleado, 'ISO-8859-1', 'UTF-8'), 'B', 0, 'C', 0);
$pdf->Cell(5, 5, '', 0, 0, 'L', 0);
$pdf->Cell(60, 5, mb_convert_encoding('MERLOS MONTES, CRISTOFER', 'ISO-8859-1', 'UTF-8'), 'B', 0, 'C', 0);
$pdf->Cell(5, 5, '', 0, 0, 'L', 0);
$pdf->Cell(60, 5, mb_convert_encoding('MERLOS MONTES, CRISTOFER', 'ISO-8859-1', 'UTF-8'), 'B', 0, 'C', 0);

$pdf->Ln();

$pdf->SetX(15);
$pdf->Cell(60, 5, mb_convert_encoding('RESGUARDANTE', 'ISO-8859-1', 'UTF-8'), 0, 0, 'C', 0);
$pdf->Cell(5, 5, '', 0, 0, 'L', 0);
$pdf->Cell(60, 5, mb_convert_encoding('JEFE UAA', 'ISO-8859-1', 'UTF-8'), 0, 0, 'C', 0);
$pdf->Cell(5, 5, '', 0, 0, 'L', 0);
$pdf->Cell(60, 5, mb_convert_encoding('JEFE UNIDAD APOYO ADMINISTRATIVO', 'ISO-8859-1', 'UTF-8'), 0, 0, 'C', 0);

$pdf->output();
