<?php
// 1. Iniciar la sesión y llamar a la conexión
session_start();
include 'conexion.php';

// 2. Recibir los datos que el usuario escribió en index.php
$usuario = $_POST['usuario'];
$password = $_POST['password'];

// 3. Buscar en la base de datos (Asegúrate de que las columnas se llamen así en tu tabla 'usuarios')
$sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND password = '$password'";
$resultado = $conexion->query($sql);

// 4. Validar el resultado
if ($resultado->num_rows > 0) {
    // Si encontró al usuario, guardamos su nombre en la sesión y lo mandamos al panel principal
    $_SESSION['usuario_activo'] = $usuario;
    header("Location: principal.php");
    exit();
} else {
    // Si se equivocó, le mostramos una alerta y lo regresamos al login
    echo "<script>
            alert('❌ Usuario o contraseña incorrectos. Intenta de nuevo.');
            window.location.href = 'index.php';
          </script>";
}
?>