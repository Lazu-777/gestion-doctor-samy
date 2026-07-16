<?php
// 1. Conectarnos a la base de datos
include 'conexion.php';

// 2. Recibir los datos del formulario verde
$nombre = $_POST['nombre'];
$ap_paterno = $_POST['apellido_paterno'];
$ap_materno = $_POST['apellido_materno'];
$fecha_nac = $_POST['fecha_nacimiento'];
$genero = $_POST['genero'];
$telefono = $_POST['telefono'];
$email = $_POST['email'];

// 3. Preparar la instrucción de SQL para insertar el registro
$sql = "INSERT INTO pacientes (nombre, apellido_paterno, apellido_materno, fecha_nacimiento, genero, telefono, email) 
        VALUES ('$nombre', '$ap_paterno', '$ap_materno', '$fecha_nac', '$genero', '$telefono', '$email')";

// 4. Ejecutar la instrucción y avisarle al usuario
if ($conexion->query($sql) === TRUE) {
    echo "<script>
            alert('✅ ¡Paciente guardado con éxito!');
            window.location.href = 'pacientes.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Error al guardar: " . $conexion->error . "');
            window.location.href = 'pacientes.php';
          </script>";
}
?>