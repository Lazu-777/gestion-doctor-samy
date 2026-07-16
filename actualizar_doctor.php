<?php
include 'conexion.php';

// 1. Recibir los datos actualizados
$id = $_POST['id_doctor'];
$nombre = $_POST['d_nombre'];
$apellido = $_POST['d_apellido'];
$especialidad = $_POST['d_especialidad'];
$telefono = $_POST['d_telefono'];
$email = $_POST['d_email'];
$estado = $_POST['d_estado'];

// 2. Preparar el UPDATE
$sql = "UPDATE doctores 
        SET d_nombre = '$nombre', 
            d_apellido = '$apellido', 
            d_especialidad = '$especialidad', 
            d_telefono = '$telefono', 
            d_email = '$email', 
            d_estado = '$estado' 
        WHERE id_doctor = $id";

// 3. Ejecutar y redirigir
if ($conexion->query($sql) === TRUE) {
    echo "<script>
            alert('✅ Datos del doctor actualizados con éxito.');
            window.location.href = 'doctores.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Error al actualizar: " . $conexion->error . "');
            window.location.href = 'doctores.php';
          </script>";
}
?>