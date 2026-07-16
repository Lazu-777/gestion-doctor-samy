<?php
// 1. Conectarnos a la base de datos
include 'conexion.php';

// 2. Recibir los datos del formulario modal
$nombre = $_POST['d_nombre'];
$apellido = $_POST['d_apellido'];
$especialidad = $_POST['d_especialidad'];
$telefono = $_POST['d_telefono'];
$email = $_POST['d_email'];
$estado = $_POST['d_estado'];

// 3. Preparar la instrucción SQL para insertar
$sql = "INSERT INTO doctores (d_nombre, d_apellido, d_especialidad, d_telefono, d_email, d_estado) 
        VALUES ('$nombre', '$apellido', '$especialidad', '$telefono', '$email', '$estado')";

// 4. Ejecutar y avisar
if ($conexion->query($sql) === TRUE) {
    echo "<script>
            alert('✅ ¡Doctor registrado con éxito en el sistema!');
            window.location.href = 'doctores.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Error al registrar doctor: " . $conexion->error . "');
            window.location.href = 'doctores.php';
          </script>";
}
?>