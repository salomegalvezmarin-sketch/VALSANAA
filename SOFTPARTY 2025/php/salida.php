<?php
include 'conexion.php';
$id = $_POST['id'];
$hora_salida = date('Y-m-d H:i:s');

$sql = "SELECT hora_entrada FROM parqueo WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$entrada = new DateTime($row['hora_entrada']);
$salida = new DateTime($hora_salida);
$intervalo = $entrada->diff($salida);
$horas = $intervalo->h + ($intervalo->days * 24);
$pago = $horas * 1500;

$update = "UPDATE parqueo SET hora_salida = '$hora_salida', total_pago = $pago WHERE id = $id";
mysqli_query($conn, $update);
echo "Salida registrada. Total a pagar: $pago COP";
?>
