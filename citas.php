<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Citas | Hospital SaMy</title>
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
        
        .page-header h2 { margin: 0; font-weight: 700; }
        .page-header p { margin: 0; opacity: 0.9; }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            border-left: 4px solid #1a8a6b;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card .number { font-size: 28px; font-weight: 700; color: #1a8a6b; }
        .stat-card .label { color: #666; font-size: 14px; }
        .stat-card .icon { font-size: 30px; color: #1a8a6b; }
        
        .table-citas {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .table-citas thead { background: #1a8a6b; color: white; }
        .table-citas thead th { border: none; padding: 15px; }
        .table-citas tbody td { padding: 15px; vertical-align: middle; }
        .table-citas tbody tr:hover { background: rgba(26, 138, 107, 0.05); }
        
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
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-badge.pendiente { background: #cce5ff; color: #004085; }
        .status-badge.atendida { background: #d4edda; color: #155724; }
        .status-badge.cancelada { background: #f8d7da; color: #721c24; }
        
        .filter-btn {
            border-radius: 10px;
            padding: 8px 16px;
            transition: all 0.3s;
            border: 2px solid #e0e0e0;
            background: white;
            color: #666;
            cursor: pointer;
        }
        .filter-btn.active, .filter-btn:hover {
            border-color: #1a8a6b;
            background: #1a8a6b;
            color: white;
        }
        
        .modal-header.bg-success-custom {
            background: linear-gradient(135deg, #1a8a6b 0%, #0d5e4a 100%);
            color: white;
        }
        .btn-success-custom { background: #1a8a6b; border: none; color: white; }
        .btn-success-custom:hover { background: #0d5e4a; color: white; }
    </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2><i class="bi bi-calendar-event"></i> Gestión de Citas Médicas</h2>
                <p>Administra las citas de los pacientes</p>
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
                        <div class="number" id="totalCitas">0</div>
                        <div class="label">Total Citas</div>
                    </div>
                    <div class="icon"><i class="bi bi-calendar3"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #007bff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="pendientesCitas">0</div>
                        <div class="label">Pendientes</div>
                    </div>
                    <div class="icon"><i class="bi bi-clock" style="color: #007bff;"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #28a745;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="atendidasCitas">0</div>
                        <div class="label">Atendidas</div>
                    </div>
                    <div class="icon"><i class="bi bi-check-circle" style="color: #28a745;"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #dc3545;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="canceladasCitas">0</div>
                        <div class="label">Canceladas</div>
                    </div>
                    <div class="icon"><i class="bi bi-x-circle" style="color: #dc3545;"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== BARRA DE BÚSQUEDA Y FILTROS ===== -->
    <div class="row g-3 mb-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control search-box" id="searchCita" placeholder="Buscar por paciente, doctor o motivo...">
            </div>
        </div>
        <div class="col-md-7">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <button class="filter-btn active"><i class="bi bi-grid"></i> Todos</button>
                <button class="filter-btn"><i class="bi bi-clock" style="color: #007bff;"></i> Pendientes</button>
                <button class="filter-btn"><i class="bi bi-check-all" style="color: #28a745;"></i> Atendidas</button>
                <button class="btn btn-success-custom ms-auto" data-bs-toggle="modal" data-bs-target="#modalCita">
                    <i class="bi bi-plus-circle"></i> Nueva Cita
                </button>
            </div>
        </div>
    </div>

    <!-- ===== TABLA DE CITAS ===== -->
    <div class="table-citas">
        <div class="table-responsive">
            <table class="table mb-0" id="tablaCitas">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Paciente</th>
                        <th>Doctor</th>
                        <th>Fecha y Hora</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyCitas">
                    <?php
                    include 'conexion.php';
                    
                    $sql_citas = "SELECT c.id_cita, c.fecha_cita, c.motivo, c.estado, 
                                  p.nombre AS pac_nombre, p.apellido_paterno AS pac_apellido,
                                  d.d_nombre AS doc_nombre, d.d_apellido AS doc_apellido
                                  FROM citas c
                                  INNER JOIN pacientes p ON c.id_paciente = p.id_paciente
                                  INNER JOIN doctores d ON c.id_doctor = d.id_doctor";
                                  
                    $resultado = $conexion->query($sql_citas);

                    if ($resultado && $resultado->num_rows > 0) {
                        while($cita = $resultado->fetch_assoc()) {
                            $badge_class = ($cita['estado'] == 'Programada') ? 'pendiente' : (($cita['estado'] == 'Completada') ? 'atendida' : 'cancelada');
                            
                            echo "<tr>";
                            echo "<td>" . $cita['id_cita'] . "</td>";
                            echo "<td>" . $cita['pac_nombre'] . " " . $cita['pac_apellido'] . "</td>";
                            echo "<td>Dr. " . $cita['doc_nombre'] . " " . $cita['doc_apellido'] . "</td>";
                            echo "<td>" . $cita['fecha_cita'] . "</td>";
                            echo "<td>" . $cita['motivo'] . "</td>";
                            echo "<td><span class='status-badge " . $badge_class . "'>" . $cita['estado'] . "</span></td>";
                            echo "<td>
                                    <a href='borrar_cita.php?id=" . $cita['id_cita'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Eliminar cita?\");'>🗑️ Borrar</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center fw-bold py-4'>No hay citas programadas en este momento</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ===== MODAL PARA AGREGAR CITA ============================== -->
<!-- ============================================================ -->
<div class="modal fade" id="modalCita" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success-custom">
                <h5 class="modal-title" id="modalCitaTitle">
                    <i class="bi bi-calendar-plus"></i> Registrar Nueva Cita
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form action="guardar_cita.php" method="POST">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Paciente *</label>
                            <select class="form-select" name="id_paciente" required>
                                <option value="">Seleccionar paciente...</option>
                                <?php
                                $res_pac = $conexion->query("SELECT id_paciente, nombre, apellido_paterno FROM pacientes");
                                if($res_pac){
                                    while($pac = $res_pac->fetch_assoc()) {
                                        echo "<option value='".$pac['id_paciente']."'>".$pac['nombre']." ".$pac['apellido_paterno']."</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Doctor *</label>
                            <select class="form-select" name="id_doctor" required>
                                <option value="">Seleccionar doctor...</option>
                                <?php
                                $res_doc = $conexion->query("SELECT id_doctor, d_nombre, d_apellido, d_especialidad FROM doctores");
                                if($res_doc){
                                    while($doc = $res_doc->fetch_assoc()) {
                                        echo "<option value='".$doc['id_doctor']."'>Dr. ".$doc['d_nombre']." ".$doc['d_apellido']." (".$doc['d_especialidad'].")</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fecha *</label>
                            <input type="date" class="form-control" name="fecha" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Hora *</label>
                            <input type="time" class="form-control" name="hora" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">ID Habitación *</label>
                            <input type="number" class="form-control" name="id_habitacion" placeholder="Ej. 1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Estado</label>
                            <select class="form-select" name="estado">
                                <option value="Programada">Programada</option>
                                <option value="Completada">Completada</option>
                                <option value="Cancelada">Cancelada</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Motivo de la consulta *</label>
                            <textarea class="form-control" name="motivo" rows="3" placeholder="Describe brevemente el motivo de la cita" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success-custom">
                        <i class="bi bi-check-circle"></i> Guardar Cita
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