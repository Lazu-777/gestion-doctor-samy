<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Doctores | Hospital SaMy</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .page-header {
            background: linear-gradient(135deg, #1a8a6b 0%, #0d5e4a 100%);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
            border-radius: 0 0 20px 20px;
        }
        
        .page-header h2 {
            margin: 0;
            font-weight: 700;
        }
        
        .page-header p {
            margin: 0;
            opacity: 0.9;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            border-left: 4px solid #1a8a6b;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card .number {
            font-size: 28px;
            font-weight: 700;
            color: #1a8a6b;
        }
        
        .stat-card .label {
            color: #666;
            font-size: 14px;
        }
        
        .stat-card .icon {
            font-size: 30px;
            color: #1a8a6b;
        }
        
        .table-doctor {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .table-doctor thead {
            background: #1a8a6b;
            color: white;
        }
        
        .table-doctor thead th {
            border: none;
            padding: 15px;
        }
        
        .table-doctor tbody td {
            padding: 15px;
            vertical-align: middle;
        }
        
        .table-doctor tbody tr:hover {
            background: rgba(26, 138, 107, 0.05);
        }
        
        .btn-action {
            padding: 6px 12px;
            margin: 0 3px;
            border-radius: 8px;
            font-size: 13px;
        }
        
        .search-box {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 10px 15px;
            transition: all 0.3s;
        }
        
        .search-box:focus {
            border-color: #1a8a6b;
            box-shadow: 0 0 0 0.2rem rgba(26, 138, 107, 0.25);
        }
        
        .badge-especialidad {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .avatar-doctor {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #1a8a6b;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
        }
        
        .pagination .page-item.active .page-link {
            background: #1a8a6b;
            border-color: #1a8a6b;
        }
        
        .pagination .page-link {
            color: #1a8a6b;
        }
        
        .pagination .page-link:hover {
            color: #0d5e4a;
        }
        
        .modal-header.bg-success-custom {
            background: linear-gradient(135deg, #1a8a6b 0%, #0d5e4a 100%);
            color: white;
        }
        
        .btn-success-custom {
            background: #1a8a6b;
            border: none;
        }
        
        .btn-success-custom:hover {
            background: #0d5e4a;
        }
        
        .btn-outline-success-custom {
            border-color: #1a8a6b;
            color: #1a8a6b;
        }
        
        .btn-outline-success-custom:hover {
            background: #1a8a6b;
            color: white;
        }
        
        @media (max-width: 768px) {
            .stat-card .number {
                font-size: 22px;
            }
            .table-doctor {
                font-size: 14px;
            }
            .btn-action {
                padding: 4px 8px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2><i class="bi bi-person-badge"></i> Lista de Doctores</h2>
                <p>Gestión completa del personal médico</p>
            </div>
            <button class="btn btn-light" onclick="window.location.href='index.php'">
                <i class="bi bi-arrow-left"></i> Volver al Inicio
            </button>
        </div>
    </div>
</div>

<div class="container mb-5">
    <!-- ===== TARJETAS DE ESTADÍSTICAS ===== -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="totalDoctores">12</div>
                        <div class="label">Total Doctores</div>
                    </div>
                    <div class="icon"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #28a745;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="activosDoctores">9</div>
                        <div class="label">Activos</div>
                    </div>
                    <div class="icon"><i class="bi bi-check-circle" style="color: #28a745;"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #ffc107;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="vacacionesDoctores">2</div>
                        <div class="label">En Vacaciones</div>
                    </div>
                    <div class="icon"><i class="bi bi-clock" style="color: #ffc107;"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #dc3545;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="inactivosDoctores">1</div>
                        <div class="label">Inactivos</div>
                    </div>
                    <div class="icon"><i class="bi bi-x-circle" style="color: #dc3545;"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== BARRA DE BÚSQUEDA Y ACCIONES ===== -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control search-box" id="searchDoctor" placeholder="Buscar por nombre, especialidad o email..." onkeyup="filtrarDoctores()">
            </div>
        </div>
        <div class="col-md-6 text-end">
            <button class="btn btn-success-custom" data-bs-toggle="modal" data-bs-target="#modalDoctor">
                <i class="bi bi-plus-circle"></i> Nuevo Doctor
            </button>
            <button class="btn btn-outline-success-custom" onclick="exportarDoctores()">
                <i class="bi bi-download"></i> Exportar
            </button>
        </div>
    </div>

    <!-- ===== TABLA DE DOCTORES ===== -->
    <div class="table-doctor">
        <div class="table-responsive">
            <table class="table mb-0" id="tablaDoctores">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Especialidad</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
               <tbody id="tbodyDoctores">
    <?php
    // 1. Llamar a la conexión
    include 'conexion.php';

    // 2. Pedir los registros a la tabla doctores
    $sql_doctores = "SELECT * FROM doctores";
    $resultado = $conexion->query($sql_doctores);

    // 3. Hacer el ciclo para pintar las filas
    if ($resultado->num_rows > 0) {
        while($doctor = $resultado->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $doctor['id_doctor'] . "</td>";
            
            // Usamos tus nombres exactos con "d_"
            echo "<td>" . $doctor['d_nombre'] . " " . $doctor['d_apellido'] . "</td>"; 
            echo "<td>" . $doctor['d_especialidad'] . "</td>";
            
            // Ya conectadas a tus nuevas columnas
            echo "<td>" . $doctor['d_telefono'] . "</td>";
            echo "<td>" . $doctor['d_email'] . "</td>";
            echo "<td><span class='badge bg-success'>" . $doctor['d_estado'] . "</span></td>";
            
            // Botones de acción
            echo "<td>
                    <a href='editar_doctor.php?id=" . $doctor['id_doctor'] . "' class='btn btn-warning btn-sm'>✏️ Editar</a>
                    <a href='borrar_doctor.php?id=" . $doctor['id_doctor'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"⚠️ ¿Estás seguro de que deseas eliminar a este doctor?\");'>🗑️ Borrar</a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='7' class='text-center fw-bold'>No hay doctores registrados en el sistema</td></tr>";
    }
    ?>
</tbody>
            </table>
        </div>
    </div>

    <!-- ===== PAGINACIÓN ===== -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <span class="text-muted small" id="infoPaginacion">Mostrando 1-5 de 12 doctores</span>
        <nav>
            <ul class="pagination mb-0" id="paginationControls">
                <li class="page-item disabled"><a class="page-link" href="#" onclick="cambiarPagina('prev')">Anterior</a></li>
                <li class="page-item active"><a class="page-link" href="#" onclick="cambiarPagina(1)">1</a></li>
                <li class="page-item"><a class="page-link" href="#" onclick="cambiarPagina(2)">2</a></li>
                <li class="page-item"><a class="page-link" href="#" onclick="cambiarPagina(3)">3</a></li>
                <li class="page-item"><a class="page-link" href="#" onclick="cambiarPagina('next')">Siguiente</a></li>
            </ul>
        </nav>
    </div>
</div>

<!-- ============================================================ -->
<!-- ===== MODAL PARA AGREGAR/EDITAR DOCTOR ===================== -->
<!-- ============================================================ -->
<div class="modal fade" id="modalDoctor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success-custom">
                <h5 class="modal-title" id="modalDoctorTitle">
                    <i class="bi bi-person-plus"></i> Registrar Nuevo Doctor
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <!-- FORMULARIO ENVUELVE TODO EL CUERPO Y EL BOTÓN -->
            <form action="guardar_doctor.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" id="doctorId" value="">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nombre *</label>
                            <input type="text" class="form-control" id="doctorNombre" name="d_nombre" placeholder="Nombre..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Apellido *</label>
                            <input type="text" class="form-control" id="doctorApellido" name="d_apellido" placeholder="Apellido..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Especialidad *</label>
                            <!-- Etiqueta select corregida y limpia -->
                            <select class="form-select" id="doctorEspecialidad" name="d_especialidad" required>
                                <option value="">Seleccionar...</option>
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
                            <label class="form-label fw-semibold">Teléfono *</label>
                            <!-- Agregado el name="d_telefono" -->
                            <input type="tel" class="form-control" id="doctorTelefono" name="d_telefono" placeholder="Teléfono" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email *</label>
                            <!-- Agregado el name="d_email" -->
                            <input type="email" class="form-control" id="doctorEmail" name="d_email" placeholder="Email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Estado</label>
                            <!-- Agregado el name="d_estado" -->
                            <select class="form-select" id="doctorEstado" name="d_estado">
                                <option value="Activo">Activo</option>
                                <option value="Vacaciones">Vacaciones</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <!-- Botón convertido a submit para que no dependa de JavaScript -->
                    <button type="submit" class="btn btn-success-custom">
                        <i class="bi bi-check-circle"></i> <span id="btnGuardarTexto">Guardar Doctor</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ===== SCRIPTS ============================================== -->
<!-- ============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>