<?php
include 'conexion.php';

$query = "SELECT * FROM habitaciones";
$resultado = $conexion->query($query);

$habitaciones = array();
while($fila = $resultado->fetch_assoc()) {
    $habitaciones[] = $fila;
}

// Esto es lo que el JavaScript leerá
header('Content-Type: application/json');
echo json_encode($habitaciones);

$conexion->close();
?>