<?php
include 'conexion.php';

// Contamos los registros de cada tabla
$total_pacientes = $conexion->query("SELECT COUNT(*) as total FROM pacientes")->fetch_assoc()['total'];
$citas_mes       = $conexion->query("SELECT COUNT(*) as total FROM citas WHERE MONTH(fecha) = MONTH(CURRENT_DATE())")->fetch_assoc()['total'];
$recetas         = $conexion->query("SELECT COUNT(*) as total FROM recetas")->fetch_assoc()['total'];
$doctores        = $conexion->query("SELECT COUNT(*) as total FROM doctores")->fetch_assoc()['total'];

// Devolvemos todo en un solo JSON
$datos = [
    'pacientes' => $total_pacientes,
    'citas'     => $citas_mes,
    'recetas'   => $recetas,
    'doctores'  => $doctores
];

echo json_encode($datos);
$conexion->close();
?>