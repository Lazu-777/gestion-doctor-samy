<?php
include 'conexion.php';

$tipo   = $_POST['tipo'];
$estado = $_POST['estado'];

// Insertamos solo las columnas que no son llaves primarias
$sql = "INSERT INTO habitaciones (tipo, estado) VALUES ('$tipo', '$estado')";

if ($conexion->query($sql) === TRUE) {
    echo "<script>
            alert('¡Habitación registrada exitosamente!');
            window.location.href = 'habitaciones.php';
          </script>";
} else {
    // Si sigue fallando, esto nos dirá si es por el tipo de dato ENUM
    echo "Error: " . $conexion->error;
}
$conexion->close();
?>