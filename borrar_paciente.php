<?php
// 1. Conectarnos a la base de datos
include 'conexion.php';

// 2. Atrapar el ID que viene en la URL
$id_paciente = $_GET['id'];

// 3. Preparar la guillotina (Instrucción SQL)
$sql = "DELETE FROM pacientes WHERE id_paciente = $id_paciente";

// 4. Ejecutar y avisar
if ($conexion->query($sql) === TRUE) {
    echo "<script>
            alert('✅ Paciente eliminado del sistema.');
            window.location.href = 'pacientes.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Error al eliminar: " . $conexion->error . "');
            window.location.href = 'pacientes.php';
          </script>";
}
?>