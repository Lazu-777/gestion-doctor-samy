<?php
include 'conexion.php';

// Buscar los datos actuales del doctor
$id_doctor = $_GET['id'];
$sql = "SELECT * FROM doctores WHERE id_doctor = $id_doctor";
$resultado = $conexion->query($sql);
$doctor = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Doctor | Hospital SaMy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark fw-bold">
                ✏️ Editar Datos del Doctor
            </div>
            <div class="card-body">
                <form action="actualizar_doctor.php" method="POST">
                    <!-- ID Oculto -->
                    <input type="hidden" name="id_doctor" value="<?php echo $doctor['id_doctor']; ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="d_nombre" class="form-control" value="<?php echo $doctor['d_nombre']; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apellido</label>
                            <input type="text" name="d_apellido" class="form-control" value="<?php echo $doctor['d_apellido']; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Especialidad</label>
                            <select name="d_especialidad" class="form-select" required>
                                <option value="<?php echo $doctor['d_especialidad']; ?>"><?php echo $doctor['d_especialidad']; ?> (Actual)</option>
                                <option value="Cardiología">Cardiología</option>
                                <option value="Pediatría">Pediatría</option>
                                <option value="Traumatología">Traumatología</option>
                                <option value="Neurología">Neurología</option>
                                <option value="Dermatología">Dermatología</option>
                                <option value="Ginecología">Ginecología</option>
                                <option value="Oftalmología">Oftalmología</option>
                                <option value="Psiquiatría">Psiquiatría</option>
                                <option value="Odontología">Odontología</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="tel" name="d_telefono" class="form-control" value="<?php echo $doctor['d_telefono']; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="d_email" class="form-control" value="<?php echo $doctor['d_email']; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Estado</label>
                            <select name="d_estado" class="form-select">
                                <option value="<?php echo $doctor['d_estado']; ?>"><?php echo $doctor['d_estado']; ?> (Actual)</option>
                                <option value="Activo">Activo</option>
                                <option value="Vacaciones">Vacaciones</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">💾 Guardar Cambios</button>
                        <a href="doctores.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>