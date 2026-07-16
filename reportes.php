<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes y Estadísticas | Hospital SaMy</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Chart.js para gráficos -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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
        
        .card-reporte {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: all 0.3s;
        }
        
        .card-reporte:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }
        
        .card-reporte .card-header {
            background: linear-gradient(135deg, #1a8a6b 0%, #0d5e4a 100%);
            color: white;
            padding: 15px 20px;
            border: none;
        }
        
        .card-reporte .card-header h5 {
            margin: 0;
            font-weight: 600;
        }
        
        .card-reporte .card-body {
            padding: 20px;
        }
        
        .filter-btn {
            border-radius: 10px;
            padding: 8px 16px;
            transition: all 0.3s;
            border: 2px solid #e0e0e0;
            background: white;
            color: #666;
            cursor: pointer;
        }
        
        .filter-btn.active {
            border-color: #1a8a6b;
            background: #1a8a6b;
            color: white;
        }
        
        .filter-btn:hover {
            border-color: #1a8a6b;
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
        
        .table-reporte {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .table-reporte thead {
            background: #1a8a6b;
            color: white;
        }
        
        .table-reporte thead th {
            border: none;
            padding: 12px 15px;
        }
        
        .table-reporte tbody td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        
        .table-reporte tbody tr:hover {
            background: rgba(26, 138, 107, 0.05);
        }
        
        .progress {
            height: 20px;
            border-radius: 10px;
            background: #e9ecef;
        }
        
        .progress-bar {
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            line-height: 20px;
        }
        
        .trend-up {
            color: #28a745;
        }
        
        .trend-down {
            color: #dc3545;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        @media (max-width: 768px) {
            .stat-card .number {
                font-size: 22px;
            }
            .chart-container {
                height: 200px;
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
                <h2><i class="bi bi-bar-chart"></i> Reportes y Estadísticas</h2>
                <p>Análisis completo del hospital</p>
            </div>
            <button class="btn btn-light" onclick="window.location.href='index.php'">
                <i class="bi bi-arrow-left"></i> Volver al Inicio
            </button>
        </div>
    </div>
</div>

<div class="container mb-5">
    <!-- ===== FILTROS DE TIEMPO ===== -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-reporte">
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <span class="fw-bold me-2"><i class="bi bi-funnel"></i> Periodo:</span>
                        <button class="filter-btn active" onclick="cambiarPeriodo('hoy')">
                            <i class="bi bi-calendar-day"></i> Hoy
                        </button>
                        <button class="filter-btn" onclick="cambiarPeriodo('semana')">
                            <i class="bi bi-calendar-week"></i> Esta Semana
                        </button>
                        <button class="filter-btn" onclick="cambiarPeriodo('mes')">
                            <i class="bi bi-calendar-month"></i> Este Mes
                        </button>
                        <button class="filter-btn" onclick="cambiarPeriodo('trimestre')">
                            <i class="bi bi-calendar3"></i> Trimestre
                        </button>
                        <button class="filter-btn" onclick="cambiarPeriodo('anio')">
                            <i class="bi bi-calendar-year"></i> Año
                        </button>
                        <div class="ms-auto">
                            <button class="btn btn-outline-success-custom" onclick="exportarReporte()">
                                <i class="bi bi-download"></i> Exportar PDF
                            </button>
                            <button class="btn btn-success-custom" onclick="generarReporteCompleto()">
                                <i class="bi bi-arrow-repeat"></i> Actualizar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TARJETAS DE ESTADÍSTICAS ===== -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="totalPacientes">1,284</div>
                        <div class="label">Total Pacientes</div>
                    </div>
                    <div class="icon"><i class="bi bi-people"></i></div>
                </div>
                <div class="mt-2">
                    <small class="trend-up"><i class="bi bi-arrow-up"></i> +12% vs mes anterior</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #007bff;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="totalCitas">342</div>
                        <div class="label">Citas este mes</div>
                    </div>
                    <div class="icon"><i class="bi bi-calendar-check" style="color: #007bff;"></i></div>
                </div>
                <div class="mt-2">
                    <small class="trend-up"><i class="bi bi-arrow-up"></i> +8% vs mes anterior</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #ffc107;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="totalRecetas">156</div>
                        <div class="label">Recetas emitidas</div>
                    </div>
                    <div class="icon"><i class="bi bi-file-medical" style="color: #ffc107;"></i></div>
                </div>
                <div class="mt-2">
                    <small class="trend-down"><i class="bi bi-arrow-down"></i> -3% vs mes anterior</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card" style="border-left-color: #17a2b8;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" id="ocupacionHabitaciones">67%</div>
                        <div class="label">Ocupación de habitaciones</div>
                    </div>
                    <div class="icon"><i class="bi bi-door-open" style="color: #17a2b8;"></i></div>
                </div>
                <div class="mt-2">
                    <small class="trend-up"><i class="bi bi-arrow-up"></i> +5% vs mes anterior</small>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== GRÁFICOS ===== -->
    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <div class="card-reporte">
                <div class="card-header">
                    <h5><i class="bi bi-graph-up"></i> Evolución de Pacientes</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="graficoEvolucion"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-reporte">
                <div class="card-header">
                    <h5><i class="bi bi-pie-chart"></i> Distribución por Especialidad</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="graficoEspecialidades"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== GRÁFICOS ADICIONALES ===== -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card-reporte">
                <div class="card-header">
                    <h5><i class="bi bi-calendar-check"></i> Citas por Día</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="graficoCitasDiarias"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-reporte">
                <div class="card-header">
                    <h5><i class="bi bi-door-open"></i> Ocupación de Habitaciones</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="graficoOcupacion"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TABLA DE RESÚMENES ===== -->
    <div class="row g-3">
        <div class="col-12">
            <div class="card-reporte">
                <div class="card-header">
                    <h5><i class="bi bi-table"></i> Resumen General del Hospital</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-reporte mb-0">
                            <thead>
                                <tr>
                                    <th>Indicador</th>
                                    <th>Valor</th>
                                    <th>Tendencia</th>
                                    <th>Progreso</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><i class="bi bi-people text-primary"></i> Total Pacientes</td>
                                    <td><span class="fw-bold">1,284</span></td>
                                    <td><span class="badge bg-success"><i class="bi bi-arrow-up"></i> +12%</span></td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar bg-primary" style="width: 85%">85%</div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><i class="bi bi-calendar-check text-success"></i> Citas este mes</td>
                                    <td><span class="fw-bold">342</span></td>
                                    <td><span class="badge bg-success"><i class="bi bi-arrow-up"></i> +8%</span></td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar bg-success" style="width: 68%">68%</div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><i class="bi bi-file-medical text-warning"></i> Recetas emitidas</td>
                                    <td><span class="fw-bold">156</span></td>
                                    <td><span class="badge bg-danger"><i class="bi bi-arrow-down"></i> -3%</span></td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar bg-warning" style="width: 52%">52%</div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><i class="bi bi-door-open text-info"></i> Ocupación de habitaciones</td>
                                    <td><span class="fw-bold">67%</span></td>
                                    <td><span class="badge bg-success"><i class="bi bi-arrow-up"></i> +5%</span></td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar bg-info" style="width: 67%">67%</div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><i class="bi bi-person-badge text-danger"></i> Doctores activos</td>
                                    <td><span class="fw-bold">9</span></td>
                                    <td><span class="badge bg-success"><i class="bi bi-arrow-up"></i> +2%</span></td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar bg-danger" style="width: 75%">75%</div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== REPORTES DETALLADOS ===== -->
    <div class="row g-3 mt-3">
        <div class="col-md-4">
            <div class="card-reporte">
                <div class="card-header">
                    <h5><i class="bi bi-trophy"></i> Top 5 Doctores</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-warning rounded-pill me-2">1</span>
                                <span class="fw-bold">Dr. Juan López</span>
                            </div>
                            <span class="badge bg-primary">45 citas</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-secondary rounded-pill me-2">2</span>
                                <span class="fw-bold">Dra. Laura Fernández</span>
                            </div>
                            <span class="badge bg-primary">38 citas</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-secondary rounded-pill me-2">3</span>
                                <span class="fw-bold">Dr. Roberto Sánchez</span>
                            </div>
                            <span class="badge bg-primary">32 citas</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-secondary rounded-pill me-2">4</span>
                                <span class="fw-bold">Dra. María Ramírez</span>
                            </div>
                            <span class="badge bg-primary">28 citas</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-secondary rounded-pill me-2">5</span>
                                <span class="fw-bold">Dr. Carlos Mendoza</span>
                            </div>
                            <span class="badge bg-primary">24 citas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-reporte">
                <div class="card-header">
                    <h5><i class="bi bi-people"></i> Pacientes Frecuentes</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <script>
    fetch('obtener_estadisticas.php')
        .then(response => response.json())
        .then(data => {
            // Asumiendo que tus tarjetas tienen IDs como 'totalPacientes', 'citasMes', etc.
            document.getElementById('totalPacientes').innerText = data.pacientes;
            document.getElementById('citasEsteMes').innerText = data.citas;
            document.getElementById('recetasEmitidas').innerText = data.recetas;
            // Haz lo mismo para cada ID que necesites actualizar
        });
</script>