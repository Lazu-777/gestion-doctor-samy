<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital SaMy - Sistema de Gestión</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* ===== ESTILOS GLOBALES ===== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #f0f2f5;
        }
        
        /* ===== LOGIN ===== */
        .login-page {
            background: linear-gradient(135deg, #1a8a6b 0%, #0d5e4a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 440px;
            width: 100%;
        }
        .login-card .logo { text-align: center; margin-bottom: 30px; }
        .login-card .logo i { font-size: 60px; color: #1a8a6b; }
        .login-card .logo h3 { color: #333; font-weight: 700; margin-top: 10px; }
        .login-card .logo p { color: #888; font-size: 14px; }
        .btn-login {
            background: linear-gradient(135deg, #1a8a6b 0%, #0d5e4a 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(26,138,107,0.3); }
        .demo-credentials {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
            border: 1px dashed #dee2e6;
        }
        
        /* ===== SIDEBAR ===== */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #0d5e4a 0%, #1a3a2f 100%);
            padding-top: 20px;
            position: sticky;
            top: 0;
        }
        .sidebar .brand { text-align: center; margin-bottom: 30px; padding: 0 15px; }
        .sidebar .brand i { font-size: 40px; color: #1a8a6b; }
        .sidebar .brand h5 { color: white; margin-top: 10px; font-weight: 700; }
        .sidebar .brand small { color: rgba(255,255,255,0.6); font-size: 12px; }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 4px 8px;
            border-radius: 10px;
            transition: all 0.3s;
            cursor: pointer;
        }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.1); color: white; transform: translateX(5px); }
        .sidebar .nav-link.active { background: #1a8a6b; color: white; box-shadow: 0 4px 15px rgba(26,138,107,0.3); }
        .sidebar .nav-link i { margin-right: 10px; width: 20px; text-align: center; }
        .sidebar .logout-section {
            position: absolute;
            bottom: 20px;
            width: calc(100% - 30px);
            padding: 0 15px;
        }
        .sidebar .logout-section .nav-link {
            color: rgba(255,255,255,0.6);
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 15px;
        }
        .sidebar .logout-section .nav-link:hover { color: #dc3545; background: rgba(220,53,69,0.1); }
        
        /* ===== CONTENIDO ===== */
        .content-area {
            background: #f0f2f5;
            min-height: 100vh;
            padding: 20px 30px;
        }
        .top-bar {
            background: white;
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a8a6b 0%, #0d5e4a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
        }
        
        /* ===== SECCIONES ===== */
        .section { display: none; animation: fadeIn 0.5s ease; }
        .section.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        /* ===== TARJETAS DE ESTADÍSTICAS ===== */
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
            border-left: 4px solid #1a8a6b;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 5px 20px rgba(0,0,0,0.12); }
        .stat-card .number { font-size: 28px; font-weight: 700; color: #1a8a6b; }
        .stat-card .label { color: #666; font-size: 14px; }
        .stat-card .icon { font-size: 32px; color: #1a8a6b; opacity: 0.7; }
        
        /* ===== TABLAS ===== */
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .table-custom thead { background: #1a8a6b; color: white; }
        .table-custom thead th { border: none; padding: 12px 15px; }
        .table-custom tbody td { padding: 12px 15px; border-bottom: 1px solid #f0f0f0; }
        .table-custom tbody tr:hover { background: rgba(26,138,107,0.05); }
        .btn-action { padding: 5px 10px; margin: 0 2px; border-radius: 8px; font-size: 13px; }
        
        /* ===== FORMULARIOS ===== */
        .form-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .form-title { font-weight: 700; color: #333; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0; }
        .form-title i { color: #1a8a6b; margin-right: 10px; }
        .form-control, .form-select { border-radius: 10px; border: 2px solid #e0e0e0; padding: 10px 15px; }
        .form-control:focus, .form-select:focus { border-color: #1a8a6b; box-shadow: 0 0 0 0.2rem rgba(26,138,107,0.15); }
        .btn-success-custom { background: #1a8a6b; border: none; padding: 10px 25px; font-weight: 600; border-radius: 10px; }
        .btn-success-custom:hover { background: #0d5e4a; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(26,138,107,0.3); }
        
        /* ===== BADGES ===== */
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-badge.disponible { background: #d4edda; color: #155724; }
        .status-badge.ocupada { background: #f8d7da; color: #721c24; }
        .status-badge.pendiente { background: #cce5ff; color: #004085; }
        .status-badge.atendida { background: #d4edda; color: #155724; }
        .status-badge.cancelada { background: #f8d7da; color: #721c24; }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .sidebar { min-height: auto; position: relative; }
            .sidebar .logout-section { position: relative; bottom: auto; margin-top: 20px; width: 100%; }
            .content-area { padding: 15px; }
        }
        @media (max-width: 768px) {
            .stat-card .number { font-size: 22px; }
            .form-container { padding: 20px; }
        }
    </style>
</head>
<body>

<!-- ============================================================ -->
<!-- ====================== SECCIÓN LOGIN ======================== -->
<!-- ============================================================ -->
<div id="loginSection" class="login-page">
    <div class="container">
        <div class="login-card">
            <div class="logo">
                <i class="bi bi-heart-pulse"></i>
                <h3>Hospital SaMy</h3>
                <p>Salud Integral - Sistema de Gestión</p>
            </div>
            
            <form onsubmit="event.preventDefault(); document.getElementById('loginSection').style.display='none'; document.getElementById('mainSystem').style.display='block'">
                <div class="mb-3">
                    <label class="form-label fw-semibold"><i class="bi bi-envelope"></i> Correo Electrónico</label>
                    <input type="email" class="form-control" placeholder="admin@hospital.com" value="admin@hospital.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold"><i class="bi bi-lock"></i> Contraseña</label>
                    <input type="password" class="form-control" placeholder="••••••••" value="123456" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Recordarme</label>
                </div>
                <button type="submit" class="btn btn-login w-100 text-white">
                    <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                </button>
            </form>
            
            <div class="demo-credentials text-center">
                <i class="bi bi-info-circle"></i> Credenciales demo: <br>
                <strong>Email:</strong> admin@hospital.com | <strong>Contraseña:</strong> 123456
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ====================== SISTEMA PRINCIPAL ==================== -->
<!-- ============================================================ -->
<div id="mainSystem" style="display: none;">
    <div class="container-fluid p-0">
        <div class="row g-0">
            
            <!-- ===== SIDEBAR ===== -->
            <div class="col-md-2 sidebar d-none d-md-block">
                <div class="brand">
                    <i class="bi bi-heart-pulse"></i>
                    <h5>Hospital SaMy</h5>
                    <small>Salud Integral</small>
                </div>
                
                <nav class="nav flex-column">
                    <a class="nav-link active" onclick="showSection('dashboard')">
                        <i class="bi bi-house"></i> Inicio
                    </a>
                    <a class="nav-link" onclick="showSection('pacientes')">
                        <i class="bi bi-people"></i> Pacientes
                    </a>
                    <a class="nav-link" onclick="showSection('doctores')">
                        <i class="bi bi-person-badge"></i> Doctores
                    </a>
                    <a class="nav-link" onclick="showSection('habitaciones')">
                        <i class="bi bi-door-open"></i> Habitaciones
                    </a>
                    <a class="nav-link" onclick="showSection('citas')">
                        <i class="bi bi-calendar-event"></i> Citas
                    </a>
                    <a class="nav-link" onclick="showSection('recetas')">
                        <i class="bi bi-file-medical"></i> Recetas
                    </a>
                    <a class="nav-link" onclick="showSection('reportes')">
                        <i class="bi bi-bar-chart"></i> Reportes
                    </a>
                </nav>
                
                <div class="logout-section">
                    <a class="nav-link" onclick="handleLogout()">
                        <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                    </a>
                </div>
            </div>
            
            <!-- ===== CONTENIDO ===== -->
            <div class="col-md-10 content-area">
                
                <!-- Barra superior -->
                <div class="top-bar">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h5 id="sectionTitle" class="mb-0">
                                <i class="bi bi-grid-3x3-gap-fill text-success"></i> Panel de Control
                            </h5>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="text-muted"><i class="bi bi-bell"></i></span>
                            <span class="text-muted"><i class="bi bi-envelope"></i></span>
                            <div class="user-avatar">AD</div>
                            <span class="fw-bold d-none d-sm-inline">Admin General</span>
                        </div>
                    </div>
                </div>
                
                <!-- ============================================================ -->
                <!-- ===== VISTA: DASHBOARD (INICIO) ============================= -->
                <!-- ============================================================ -->
                <div id="section-dashboard" class="section active">
                    
                    <!-- Tarjetas de estadísticas -->
                    <div class="row g-3 mb-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="number">1,284</div>
                                        <div class="label">Pacientes Activos</div>
                                    </div>
                                    <div class="icon"><i class="bi bi-people"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="stat-card" style="border-left-color: #007bff;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="number" style="color: #007bff;">45</div>
                                        <div class="label">Citas Hoy</div>
                                    </div>
                                    <div class="icon" style="color: #007bff;"><i class="bi bi-calendar-check"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="stat-card" style="border-left-color: #ffc107;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="number" style="color: #ffc107;">12</div>
                                        <div class="label">Doctores Activos</div>
                                    </div>
                                    <div class="icon" style="color: #ffc107;"><i class="bi bi-person-badge"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="stat-card" style="border-left-color: #17a2b8;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="number" style="color: #17a2b8;">67%</div>
                                        <div class="label">Ocupación de Habitaciones</div>
                                    </div>
                                    <div class="icon" style="color: #17a2b8;"><i class="bi bi-door-open"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actividad reciente -->
                    <div class="table-container">
                        <div class="p-3 border-bottom">
                            <h5 class="mb-0"><i class="bi bi-activity text-success"></i> Actividad Reciente</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-custom">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Acción</th>
                                        <th>Doctor</th>
                                        <th>Hora</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>María Gómez</strong></td>
                                        <td><span class="badge bg-success">Registro</span></td>
                                        <td>Dra. Laura Fernández</td>
                                        <td>Hace 5 min</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Carlos Pérez</strong></td>
                                        <td><span class="badge bg-primary">Cita</span></td>
                                        <td>Dr. Juan López</td>
                                        <td>Hace 20 min</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Ana Martínez</strong></td>
                                        <td><span class="badge bg-warning">Receta</span></td>
                                        <td>Dr. Roberto Sánchez</td>
                                        <td>Hace 1 hora</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- ============================================================ -->
                <!-- ===== VISTA: PACIENTES (CRUD) =============================== -->
                <!-- ============================================================ -->
                <div id="section-pacientes" class="section">
                    <div class="form-container">
                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                            <div class="form-title">
                                <i class="bi bi-people"></i> Gestión de Pacientes
                            </div>
                            <button class="btn btn-success-custom text-white" data-bs-toggle="modal" data-bs-target="#modalPaciente">
                                <i class="bi bi-plus-circle"></i> Nuevo Paciente
                            </button>
                        </div>
                        
                        <!-- Buscador -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
                                    <input type="text" class="form-control" placeholder="Buscar por nombre, email o teléfono...">