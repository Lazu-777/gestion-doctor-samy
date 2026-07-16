<?php
// 1. Conectarnos a la base de datos
include 'conexion.php';

// 2. Recibir los datos del formulario (incluyendo el ID oculto)
$id_paciente = $_POST['id_paciente'];
$nombre = $_POST['nombre'];
$ap_paterno = $_POST['apellido_paterno'];
$ap_materno = $_POST['apellido_materno'];
$telefono = $_POST['telefono'];

// 3. Preparar la instrucción SQL para ACTUALIZAR
$sql = "UPDATE pacientes 
        SET nombre = '$nombre', 
            apellido_paterno = '$ap_paterno', 
            apellido_materno = '$ap_materno', 
            telefono = '$telefono' 
        WHERE id_paciente = $id_paciente";

// 4. Ejecutar y avisar al usuario
if ($conexion->query($sql) === TRUE) {
    echo "<script>
            alert('✅ ¡Datos actualizados correctamente!');
            window.location.href = 'pacientes.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Error al actualizar: " . $conexion->error . "');
            window.location.href = 'pacientes.php';
          </script>";
}
?>