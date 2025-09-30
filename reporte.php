<?php
include "config.php";
require "fpdf/fpdf.php";

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,"Reporte de Encuestas",0,1,'C');

$sql = "SELECT p.texto, AVG(r.respuesta) as promedio
        FROM respuestas r
        JOIN preguntas p ON r.pregunta_id = p.id
        GROUP BY p.id";
$res = $conn->query($sql);

$pdf->SetFont('Arial','',12);
while($row=$res->fetch_assoc()){
    $nivel = round($row['promedio'],1);
    $pdf->Cell(0,10,$row['texto']." → Promedio: ".$nivel,0,1);
}

$pdf->Output();
?>
