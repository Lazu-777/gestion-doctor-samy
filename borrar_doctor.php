<?php
// 1. Conexión
include 'conexion.php';

// 2. Atrapar el ID
$id_doctor = $_GET['id'];

// 3. Ejecutar la instrucción
$sql = "DELETE FROM doctores WHERE id_doctor = $id_doctor";

if ($conexion->query($sql) === TRUE) {
    echo "<script>
            alert('✅ Doctor eliminado correctamente del sistema.');
            window.location.href = 'doctores.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Error al eliminar.');
            window.location.href = 'doctores.php';
          </script>";
}
?>