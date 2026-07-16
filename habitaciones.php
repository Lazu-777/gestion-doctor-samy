<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Habitaciones | Hospital SaMy</title>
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
        
        .room-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
            height: 100%;
            cursor: pointer;
        }
        
        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .room-card .room-header {
            padding: 20px;
            color: white;
            position: relative;
        }
        
        .room-card .room-header .room-icon {
            font-size: 40px;
            opacity: 0.9;
        }
        
        .room-card .room-header .room-number {
            font-size: 24px;
            font-weight: 700;
        }
        
        .room-card .room-header .room-status {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            background: rgba(255,255,255,0.2);
            color: white;
        }
        
        .room-card .room-body {
            padding: 20px;
        }
        
        .room-card .room-body .room-detail {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .room-card .room-body .room-detail:last-child {
            border-bottom: none;
        }
        
        .room-card .room-body .room-detail .label {
            color: #888;
            font-size: 13px;
        }
        
        .room-card .room-body .room-detail .value {
            font-weight: 600;
            font-size: 14px;
        }
        
        .room-card .room-footer {
            padding: 15px 20px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
        }
        
        .room-card .room-footer .btn {
            font-size: 13px;
            padding: 4px 12px;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-badge.disponible {
            background: #d4edda;
            color: #155724;
        }
        
        .status-badge.ocupada {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-badge.mantenimiento {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-badge.reservada {
            background: #cce5ff;
            color: #004085;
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
        
        .filter-btn {
            border-radius: 10px;
            padding: 8px 16px;
            transition: all 0.3s;
            border: 2px solid #e0e0e0;
            background: white;
            color: #666;
        }
        
        .filter-btn.active {
            border-color: #1a8a6b;
            background: #1a8a6b;
            color: white;
        }
        
        .filter-btn:hover {
            border-color: #1a8a6b;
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
        
        .pagination .page-item.active .page-link {
            background: #1a8a6b;
            border-color: #1a8a6b;
        }
        
        .pagination .page-link {
            color: #1a8a6b;
        }
        
        @media (max-width: 768px) {
            .stat-card .number {
                font-size: 22px;
            }
            .room-card .room-header .room-number {
                font-size: 20px;
            }
            .room-card .room-header .room-icon {
                font-size: 30px;
            }
            .filter-btn {
                font-size: 12px;
                padding: 6px 12px;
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
                <h2><i class="bi bi-door-open"></i> Gestión de Habitaciones</h2>
                <p>Administra las habitaciones del hospital</p>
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
                        <div class="number" id="totalHabitaciones">0</div>
                        <div class="label">Total Habitaciones</div>
                    </div>
                    <div class="icon"><i class="bi bi-door-open"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #28a745;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="disponiblesHabitaciones">0</div>
                        <div class="label">Disponibles</div>
                    </div>
                    <div class="icon"><i class="bi bi-check-circle" style="color: #28a745;"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #dc3545;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="ocupadasHabitaciones">0</div>
                        <div class="label">Ocupadas</div>
                    </div>
                    <div class="icon"><i class="bi bi-person" style="color: #dc3545;"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #ffc107;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="mantenimientoHabitaciones">0</div>
                        <div class="label">En Mantenimiento</div>
                    </div>
                    <div class="icon"><i class="bi bi-tools" style="color: #ffc107;"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== BARRA DE BÚSQUEDA Y FILTROS ===== -->
    <div class="row g-3 mb-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control search-box" id="searchHabitacion" placeholder="Buscar por número, piso o tipo..." onkeyup="filtrarHabitaciones()">
            </div>
        </div>
        <div class="col-md-7">
            <div class="d-flex flex-wrap gap-2">
                <button class="filter-btn active" onclick="filtrarPorEstado('todos')">
                    <i class="bi bi-grid"></i> Todos
                </button>
                <button class="filter-btn" onclick="filtrarPorEstado('Disponible')">
                    <i class="bi bi-check-circle" style="color: #28a745;"></i> Disponibles
                </button>
                <button class="filter-btn" onclick="filtrarPorEstado('Ocupada')">
                    <i class="bi bi-person" style="color: #dc3545;"></i> Ocupadas
                </button>
                <button class="filter-btn" onclick="filtrarPorEstado('Mantenimiento')">
                    <i class="bi bi-tools" style="color: #ffc107;"></i> Mantenimiento
                </button>
                <button class="filter-btn" onclick="filtrarPorEstado('Reservada')">
                    <i class="bi bi-clock" style="color: #004085;"></i> Reservadas
                </button>
                <button class="btn btn-success-custom ms-auto" data-bs-toggle="modal" data-bs-target="#modalHabitacion">
                    <i class="bi bi-plus-circle"></i> Nueva Habitación
                </button>
            </div>
        </div>
    </div>

    <!-- ===== GRID DE HABITACIONES ===== -->
    <div class="row g-3" id="gridHabitaciones">
        <!-- Las habitaciones se cargan dinámicamente con JavaScript -->
    </div>

    <!-- ===== PAGINACIÓN ===== -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <span class="text-muted small" id="infoPaginacion">Mostrando 1-6 de 0 habitaciones</span>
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
<!-- ===== MODAL PARA AGREGAR/EDITAR HABITACIÓN ================= -->
<!-- ============================================================ -->
<!-- ============================================================ -->
<!-- ===== MODAL PARA AGREGAR/EDITAR HABITACIÓN ================= -->
<!-- ============================================================ -->
<div class="modal fade" id="modalHabitacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success-custom">
                <h5 class="modal-title" id="modalHabitacionTitle">
                    <i class="bi bi-door-open"></i> Registrar Nueva Habitación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- AQUÍ EMPIEZAN LOS CAMBIOS IMPORTANTES -->
                <form id="formHabitacion" action="guardar_habitacion.php" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Número de Habitación *</label>
                        <input type="text" class="form-control" name="numero" id="habitacionNumero" placeholder="Ej: 101, 202, A-301" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Piso</label>
                        <select class="form-select" name="piso" id="habitacionPiso">
                            <option value="1">Piso 1</option>
                            <option value="2">Piso 2</option>
                            <option value="3">Piso 3</option>
                            <option value="4">Piso 4</option>
                            <option value="5">Piso 5</option>
                            <option value="Sótano">Sótano</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipo de Habitación *</label>
                        <select class="form-select" name="tipo" id="habitacionTipo" required>
                            <option value="">Seleccionar tipo...</option>
                            <option value="Privada">Privada</option>
                            <option value="Semi-privada">Semi-privada</option>
                            <option value="Compartida">Compartida</option>
                            <option value="Suite">Suite</option>
                            <option value="UCI">UCI</option>
                            <option value="Aislamiento">Aislamiento</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Estado</label>
                        <select class="form-select" name="estado" id="habitacionEstado">
                            <option value="Disponible">Disponible</option>
                            <option value="Ocupada">Ocupada</option>
                            <option value="Mantenimiento">Mantenimiento</option>
                            <option value="Reservada">Reservada</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Capacidad</label>
                        <input type="number" class="form-control" name="capacidad" id="habitacionCapacidad" placeholder="Número de camas" value="1" min="1">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Precio por día ($)</label>
                        <input type="number" class="form-control" name="precio" id="habitacionPrecio" placeholder="Ej: 1500" step="100" value="1000">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Equipamiento</label>
                        <textarea class="form-control" name="equipamiento" id="habitacionEquipamiento" rows="2" placeholder="Ej: Aire acondicionado, TV, baño privado, oxígeno..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Observaciones</label>
                        <textarea class="form-control" name="observaciones" id="habitacionObservaciones" rows="2" placeholder="Observaciones adicionales..."></textarea>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <!-- Botón corregido para que sea un submit real -->
                <button type="submit" class="btn btn-success-custom">
                    <i class="bi bi-check-circle"></i> Guardar Habitación
                </button>
            </div>
                </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ===== MODAL PARA VER DETALLES DE HABITACIÓN ================ -->
<!-- ============================================================ -->
<div class="modal fade" id="modalVerHabitacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="bi bi-door-open"></i> Detalles de la Habitación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-door-open" style="font-size: 60px; color: #1a8a6b;"></i>
                </div>
                <div class="row g-2">
                    <div class="col-5 fw-bold">Número:</div>
                    <div class="col-7" id="detalleNumero">101</div>
                    
                    <div class="col-5 fw-bold">Piso:</div>
                    <div class="col-7" id="detallePiso">1</div>
                    
                    <div class="col-5 fw-bold">Tipo:</div>
                    <div class="col-7" id="detalleTipo">Privada</div>
                    
                    <div class="col-5 fw-bold">Estado:</div>
                    <div class="col-7" id="detalleEstado"><span class="status-badge disponible">Disponible</span></div>
                    
                    <div class="col-5 fw-bold">Capacidad:</div>
                    <div class="col-7" id="detalleCapacidad">1 cama</div>
                    
                    <div class="col-5 fw-bold">Precio/día:</div>
                    <div class="col-7" id="detallePrecio">$1,000</div>
                    
                    <div class="col-5 fw-bold">Equipamiento:</div>
                    <div class="col-7" id="detalleEquipamiento">Aire acondicionado, TV</div>
                    
                    <div class="col-5 fw-bold">Observaciones:</div>
                    <div class="col-7" id="detalleObservaciones">---</div>
                    
                    <div class="col-5 fw-bold">Paciente:</div>
                    <div class="col-7" id="detallePaciente">---</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ===== SCRIPTS ============================================== -->
<!-- ============================================================ -->
<!-- ============================================================ -->
<!-- ===== SCRIPTS ============================================== -->
<!-- ============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 1. Traemos los datos de la base de datos de forma segura
    let habitaciones = <?php 
        include 'conexion.php';
        $res = $conexion->query("SELECT * FROM habitaciones");
        $datos = array();
        while($fila = $res->fetch_assoc()) { $datos[] = $fila; }
        echo json_encode($datos);
        $conexion->close();
    ?>;

    // 2. Función para pintar las tarjetas en pantalla
    function renderizarHabitaciones(lista) {
        const contenedor = document.getElementById('gridHabitaciones');
        contenedor.innerHTML = ''; // Limpiamos antes de dibujar

        lista.forEach(hab => {
            const card = `
                <div class="col-md-4">
                    <div class="room-card">
                        <div class="room-header bg-success">
                            <div class="room-number">Habitación #${hab.id_habitacion}</div>
                            <div class="room-status">${hab.estado}</div>
                        </div>
                        <div class="room-body">
                            <div class="room-detail">
                                <span class="label">Tipo:</span>
                                <span class="value">${hab.tipo}</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            contenedor.innerHTML += card;
        });
    }

 // 3. Ejecutamos las funciones al cargar
renderizarHabitaciones(habitaciones);
actualizarEstadisticas();

// Función para calcular y mostrar los números de arriba
function actualizarEstadisticas() {
    // Usamos .trim() por si hay espacios extra y comparamos sin importar mayúsculas
    document.getElementById('totalHabitaciones').innerText = habitaciones.length;
    
    document.getElementById('disponiblesHabitaciones').innerText = habitaciones.filter(h => 
        h.estado.trim().toLowerCase() === 'disponible').length;
        
    document.getElementById('ocupadasHabitaciones').innerText = habitaciones.filter(h => 
        h.estado.trim().toLowerCase() === 'ocupada').length;
        
    document.getElementById('mantenimientoHabitaciones').innerText = habitaciones.filter(h => 
        h.estado.trim().toLowerCase() === 'mantenimiento').length;
}
</script>