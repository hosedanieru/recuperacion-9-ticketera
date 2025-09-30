<?php
require('fpdf/fpdf.php');
include 'config.php';

$sql = "SELECT tickets.*, usuarios.nombre AS usuario 
        FROM tickets 
        LEFT JOIN usuarios ON tickets.usuario_id = usuarios.id
        WHERE tickets.estado='Cerrado'";
$tickets = $conexion->query($sql);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(190,10,'Reporte de Tickets Cerrados',0,1,'C');

$pdf->SetFont('Arial','B',10);
$pdf->Cell(20,10,'ID',1);
$pdf->Cell(40,10,'Titulo',1);
$pdf->Cell(30,10,'Usuario',1);
$pdf->Cell(30,10,'Prioridad',1);
$pdf->Cell(30,10,'Cerrado el',1);
$pdf->Ln();

$pdf->SetFont('Arial','',9);
while($row = $tickets->fetch_assoc()){
    $pdf->Cell(20,10,$row['id'],1);
    $pdf->Cell(40,10,$row['titulo'],1);
    $pdf->Cell(30,10,$row['usuario'],1);
    $pdf->Cell(30,10,$row['prioridad'],1);
    $pdf->Cell(30,10,$row['fecha_cierre'],1);
    $pdf->Ln();
}

$pdf->Output();
?>
