<?php
require_once('tcpdf/tcpdf.php');
include 'conexion.php';

$id = $_GET['id'];
$sql = "SELECT * FROM parqueo WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);
$html = "<h1>Factura Parqueadero</h1>
<p>Placa: {$row['placa']}</p>
<p>Hora Entrada: {$row['hora_entrada']}</p>
<p>Hora Salida: {$row['hora_salida']}</p>
<p>Total a Pagar: {$row['total_pago']} COP</p>";
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output("factura_{$row['placa']}.pdf", 'D');
?>
