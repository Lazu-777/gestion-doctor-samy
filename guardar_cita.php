<?php
include 'conexion.php';

// 1. Verificamos que los datos realmente vengan del formulario para evitar errores
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Usamos $conexion->real_escape_string para mayor seguridad contra inyecciones SQL
    $id_paciente = $conexion->real_escape_string($_POST['id_paciente']);
    $id_doctor = $conexion->real_escape_string($_POST['id_doctor']);
    $id_habitacion = $conexion->real_escape_string($_POST['id_habitacion']);
    $estado = $conexion->real_escape_string($_POST['estado']);
    $motivo = $conexion->real_escape_string($_POST['motivo']);

    // Validamos que los campos obligatorios no estén vacíos
    if (empty($id_paciente) || empty($id_doctor) || empty($_POST['fecha']) || empty($_POST['hora'])) {
        die("<script>alert('❌ Error: Por favor llena todos los campos obligatorios.'); window.history.back();</script>");
    }

    // Fusionar fecha y hora
    $fecha_cruda = $_POST['fecha'];
    $hora_cruda = $_POST['hora'];
    $fecha_cita = $fecha_cruda . ' ' . $hora_cruda . ':00';

    // 2. Preparamos la consulta
    $sql = "INSERT INTO citas (id_paciente, id_doctor, id_habitacion, fecha_cita, motivo, estado) 
            VALUES ('$id_paciente', '$id_doctor', '$id_habitacion', '$fecha_cita', '$motivo', '$estado')";

    // 3. Ejecutar y verificar
    if ($conexion->query($sql) === TRUE) {
        echo "<script>alert('✅ Cita guardada correctamente'); window.location.href='citas.php';</script>";
    } else {
        // En lugar de die(), mostramos el error de forma más controlada
        echo "<script>alert('❌ Error al guardar: " . $conexion->error . "'); window.history.back();</script>";
    }
} else {
    // Si alguien intenta acceder a este archivo sin enviar el formulario
    header("Location: citas.php");
}
?>