<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pacientes - SaMy Salud Integral</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- MENÚ DE NAVEGACIÓN -->
   <?php include 'menu.php'; ?>

    <!-- CONTENEDOR PRINCIPAL DEL CRUD -->
    <div class="container-fluid px-4 mt-4">
        <div class="row">
            
            
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white fw-bold">
                        Registrar Nuevo Paciente
                    </div>
                    <div class="card-body">
                        <!-- El formulario apunta al futuro archivo PHP -->
                        <form action="guardar_paciente.php" method="POST">
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nombre(s)</label>
                                <input type="text" name="nombre" class="form-control form-control-sm" required>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label small fw-bold">Apellido Paterno</label>
                                    <input type="text" name="apellido_paterno" class="form-control form-control-sm" required>
                                </div>
                                <div class="col">
                                    <label class="form-label small fw-bold">Apellido Materno</label>
                                    <input type="text" name="apellido_materno" class="form-control form-control-sm">
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label small fw-bold">Fecha de Nacimiento</label>
                                    <input type="date" name="fecha_nacimiento" class="form-control form-control-sm" required>
                                </div>
                                <div class="col">
                                    <label class="form-label small fw-bold">Género</label>
                                    <select name="genero" class="form-select form-select-sm" required>
                                        <option value="">Seleccione...</option>
                                        <option value="Masculino">Masculino</option>
                                        <option value="Femenino">Femenino</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col">
                                    <label class="form-label small fw-bold">Teléfono</label>
                                    <input type="text" name="telefono" class="form-control form-control-sm">
                                </div>
                                <div class="col">
                                    <label class="form-label small fw-bold">Correo Electrónico</label>
                                    <input type="email" name="email" class="form-control form-control-sm">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 fw-bold">Guardar Paciente</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- COLUMNA DERECHA: TABLA DE DATOS (READ, UPDATE, DELETE) -->
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
                        <span>Directorio de Pacientes</span>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-hover table-striped mb-0 text-center align-middle">
                            <thead class="table-dark">
    <tr>
        <th>ID</th>
        <th>Nombre Completo</th>
        <th>Fecha Nacimiento</th>
        <th>Género</th>
        <th>Teléfono</th>
        <th>Correo</th>
        <th>Acciones</th>
    </tr>
</thead>
                            <tbody>
    <?php
    // 1. Llamar al puente de la base de datos
    include 'conexion.php';

    // 2. Pedirle a MySQL que traiga TODOS los registros de la tabla pacientes
    $sql_pacientes = "SELECT * FROM pacientes";
    $resultado = $conexion->query($sql_pacientes);

    // 3. Revisar si hay datos y hacer un ciclo (bucle) para pintar las filas automáticamente
    if ($resultado->num_rows > 0) {
        while($paciente = $resultado->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $paciente['id_paciente'] . "</td>";
            // Juntamos nombre y apellidos en una sola columna
            echo "<td>" . $paciente['nombre'] . " " . $paciente['apellido_paterno'] . " " . $paciente['apellido_materno'] . "</td>"; 
            echo "<td>" . $paciente['fecha_nacimiento'] . "</td>";
            echo "<td>" . $paciente['genero'] . "</td>";
            echo "<td>" . $paciente['telefono'] . "</td>";
            echo "<td>" . $paciente['email'] . "</td>";
            
            // Botones de acción (solo de adorno por ahora)
            echo "<td>
        <a href='editar_paciente.php?id=" . $paciente['id_paciente'] . "' class='btn btn-warning btn-sm'>✏️ Editar</a>
        <a href='borrar_paciente.php?id=" . $paciente['id_paciente'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"⚠️ ¿Estás totalmente seguro de que deseas eliminar a este paciente? Esta acción no se puede deshacer.\");'>🗑️ Borrar</a>
      </td>";
            echo "</tr>";
        }
    } else {
        // Si la tabla está vacía, mostramos este mensaje
        echo "<tr><td colspan='7' class='text-center fw-bold'>No hay pacientes registrados en el sistema</td></tr>";
    }
    ?>
</tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>