<?php
include 'conexion.php';

// 1. Recibimos el ID de la URL
$id_paciente = $_GET['id'];

// 2. Buscamos a ese paciente en específico
$sql = "SELECT * FROM pacientes WHERE id_paciente = $id_paciente";
$resultado = $conexion->query($sql);
$paciente = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Paciente | Hospital SaMy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark fw-bold">
                ✏️ Editar Datos del Paciente
            </div>
            <div class="card-body">
                <!-- Aquí enviaremos los datos actualizados a la Parte 2 -->
                <form action="actualizar_paciente.php" method="POST">
                    
                    <!-- Escondemos el ID para que no se pierda -->
                    <input type="hidden" name="id_paciente" value="<?php echo $paciente['id_paciente']; ?>">

                    <div class="mb-3">
                        <label>Nombre(s)</label>
                        <input type="text" name="nombre" class="form-control" value="<?php echo $paciente['nombre']; ?>">
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col">
                            <label>Apellido Paterno</label>
                            <input type="text" name="apellido_paterno" class="form-control" value="<?php echo $paciente['apellido_paterno']; ?>">
                        </div>
                        <div class="col">
                            <label>Apellido Materno</label>
                            <input type="text" name="apellido_materno" class="form-control" value="<?php echo $paciente['apellido_materno']; ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="<?php echo $paciente['telefono']; ?>">
                    </div>

                    <button type="submit" class="btn btn-success">💾 Guardar Cambios</button>
                    <a href="pacientes.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>