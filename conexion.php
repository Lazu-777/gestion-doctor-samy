<?php
// Configuración de la base de datos
$servidor = "localhost";
$usuario_db = "root";       // El usuario por defecto de XAMPP
$password_db = "";          // La contraseña por defecto está vacía
$nombre_db = "hospital_db"; // El nombre exacto de la base de datos que tú creaste

// Crear la conexión
$conexion = new mysqli($servidor, $usuario_db, $password_db, $nombre_db);

// Comprobar la conexión
if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}
// Si todo sale bien, este archivo conectará silenciosamente todas tus páginas
?>