<?php
// Conexión a tu base de datos
$conexion = mysqli_connect("localhost", "root", "", "hospital_db");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

echo "<h3>Inyectando datos masivos...</h3>";

// 1. Generar 10 Doctores
for($i = 1; $i <= 10; $i++) {
    $conexion->query("INSERT INTO doctores (d_nombre, d_apellido, d_especialidad) VALUES ('Doctor $i', 'Especialista', 'Medicina General')");
}
echo "<p>✅ 10 Doctores generados.</p>";

// 2. Generar 20 Habitaciones (Empezando del cuarto 300)
for($i = 1; $i <= 20; $i++) {
    $num_cuarto = 300 + $i;
    $conexion->query("INSERT INTO habitaciones (id_habitacion, tipo, estado) VALUES ('$num_cuarto', 'Individual', 'Disponible')");
}
echo "<p>✅ 20 Habitaciones generadas.</p>";

// 3. Generar 250 Pacientes
for($i = 1; $i <= 250; $i++) {
    $conexion->query("INSERT INTO pacientes (nombre, apellido_paterno, apellido_materno, fecha_nacimiento, genero, telefono, email) 
    VALUES ('Paciente $i', 'Prueba', 'Demo', '1990-05-20', 'Otro', '5500000000', 'paciente$i@samy.com')");
}
echo "<p>✅ 250 Pacientes generados.</p>";

// 4. Generar 25 Citas
for($i = 1; $i <= 25; $i++) {
    // Asignamos los primeros 25 pacientes al Doctor 1 en la Habitación 301
    $conexion->query("INSERT INTO citas (id_paciente, id_doctor, id_habitacion, fecha_cita, motivo, estado) 
    VALUES ('$i', '1', '301', '2026-08-15 09:00:00', 'Revisión médica general automatizada', 'Programada')");
}
echo "<p>✅ 25 Citas generadas.</p>";

echo "<h2>¡Base de datos poblada con éxito para la evaluación! 🚀</h2>";
?>