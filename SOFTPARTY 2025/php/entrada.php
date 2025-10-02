<?php
include 'conexion.php';
$placa = $_POST['placa'];
$hora_entrada = date('Y-m-d H:i:s');

$sql = "INSERT INTO parqueo (placa, hora_entrada) VALUES ('$placa', '$hora_entrada')";
mysqli_query($conn, $sql);
echo "Entrada registrada correctamente.";
?>
