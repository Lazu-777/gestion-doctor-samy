<?php
session_start();
session_destroy();
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerrar Sesión | Hospital SaMy</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logout-container {
            max-width: 500px;
            width: 100%;
            padding: 20px;
        }
        
        .logout-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            padding: 40px;
            text-align: center;
            animation: fadeInUp 0.6s ease;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .logout-icon {
            font-size: 80px;
            color: #dc3545;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }
        
        .logout-card h3 {
            color: #333;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .logout-card p {
            color: #666;
            margin-bottom: 30px;
        }
        
        .user-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 25px;
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a8a6b 0%, #0d5e4a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: 700;
            margin: 0 auto 10px;
        }
        
        .btn-logout {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-logout:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        
        .btn-cancel {
            background: #6c757d;
            border: none;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-cancel:hover {
            background: #5a6268;
        }
        
        .btn-group-logout {
            display: flex;
            gap: 10px;
        }
        
        .btn-group-logout .btn {
            flex: 1;
        }
        
        .options {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }
        
        .options .form-check {
            text-align: left;
        }
        
        /* ===== TEMPORIZADOR ===== */
        .timer-container {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .timer-container .timer {
            font-size: 32px;
            font-weight: 700;
            color: #1a8a6b;
        }
        
        .timer-container .timer-label {
            color: #666;
            font-size: 14px;
        }
        
        /* ===== SPINNER DE CARGA ===== */
        .spinner-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }
        
        .spinner-overlay.active {
            display: flex;
        }
        
        .spinner-box {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
        }
        
        .spinner-box .spinner-border {
            width: 50px;
            height: 50px;
        }
        
        .spinner-box p {
            margin-top: 15px;
            color: #333;
            font-weight: 600;
        }
        
        @media (max-width: 576px) {
            .logout-card {
                padding: 25px;
            }
            .logout-icon {
                font-size: 60px;
            }
            .btn-group-logout {
                flex-direction: column;
            }
            .timer-container .timer {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<!-- ===== SPINNER DE CARGA ===== -->
<div class="spinner-overlay" id="spinnerOverlay">
    <div class="spinner-box">
        <div class="spinner-border text-success" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
        <p>Cerrando sesión...</p>
    </div>
</div>

<!-- ===== CONTENEDOR PRINCIPAL ===== -->
<div class="logout-container">
    <div class="logout-card">
        <!-- Icono -->
        <div class="logout-icon">
            <i class="bi bi-box-arrow-right"></i>
        </div>
        
        <!-- Título -->
        <h3>¿Cerrar Sesión?</h3>
        <p>Estás a punto de salir del sistema. ¿Estás seguro?</p>
        
        <!-- Información del usuario -->
        <div class="user-info">
            <div class="user-avatar">AD</div>
            <div class="fw-bold">Admin General</div>
            <div class="text-muted small">admin@hospital.com</div>
            <div class="text-muted small">Último acceso: 2026-07-13 10:30</div>
        </div>
        
        <!-- Temporizador de inactividad -->
        <div class="timer-container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="timer-label"><i class="bi bi-clock"></i> Tiempo de inactividad</div>
                    <div class="timer" id="timer">05:00</div>
                </div>
                <div>
                    <button class="btn btn-sm btn-outline-secondary" onclick="reiniciarTimer()">
                        <i class="bi bi-arrow-repeat"></i> Reiniciar
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Opciones -->
        <div class="options">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="recordarDecision">
                <label class="form-check-label" for="recordarDecision">
                    No preguntar de nuevo en esta sesión
                </label>
            </div>
        </div>
        
        <!-- Botones -->
        <div class="btn-group-logout mt-3">
            <button class="btn btn-cancel" onclick="cancelarCierre()">
                <i class="bi bi-x-circle"></i> Cancelar
            </button>
            <button class="btn btn-logout" onclick="confirmarCierre()">
                <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
            </button>
        </div>
        
        <!-- Mensaje de ayuda -->
        <div class="mt-3">
            <small class="text-muted">
                <i class="bi bi-info-circle"></i> 
                Al cerrar sesión, perderás el acceso a todas las funcionalidades del sistema.
            </small>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ===== SCRIPTS ============================================== -->
<!-- ============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // ===== VARIABLES =====
    let tiempoInactividad = 300; // 5 minutos en segundos
    let timerInterval = null;
    let sesionCerrada = false;
    
    // ===== INICIALIZAR TEMPORIZADOR =====
    function iniciarTimer() {
        if (timerInterval) return;
        
        timerInterval = setInterval(() => {
            tiempoInactividad--;
            
            // Actualizar display
            const minutos = Math.floor(tiempoInactividad / 60);
            const segundos = tiempoInactividad % 60;
            document.getElementById('timer').textContent = 
                `${String(minutos).padStart(2, '0')}:${String(segundos).padStart(2, '0')}`;
            
            // Cambiar color según tiempo restante
            const timerElement = document.getElementById('timer');
            if (tiempoInactividad <= 60) {
                timerElement.style.color = '#dc3545';
            } else if (tiempoInactividad <= 120) {
                timerElement.style.color = '#ffc107';
            } else {
                timerElement.style.color = '#1a8a6b';
            }
            
            // Si llega a 0, cerrar sesión automáticamente
            if (tiempoInactividad <= 0) {
                clearInterval(timerInterval);
                timerInterval = null;
                cerrarSesionAutomatica();
            }
        }, 1000);
    }
    
    // ===== REINICIAR TEMPORIZADOR =====
    function reiniciarTimer() {
        tiempoInactividad = 300;
        document.getElementById('timer').textContent = '05:00';
        document.getElementById('timer').style.color = '#1a8a6b';
        
        if (timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
        iniciarTimer();
        
        Swal.fire({
            icon: 'info',
            title: 'Temporizador reiniciado',
            text: 'El tiempo de inactividad se ha reiniciado a 5 minutos',
            timer: 1500,
            showConfirmButton: false
        });
    }
    
    // ===== CONFIRMAR CIERRE DE SESIÓN =====
    function confirmarCierre() {
        const recordar = document.getElementById('recordarDecision').checked;
        
        // Mostrar spinner
        document.getElementById('spinnerOverlay').classList.add('active');
        
        // Simular proceso de cierre
        setTimeout(() => {
            // Ocultar spinner
            document.getElementById('spinnerOverlay').classList.remove('active');
            
            // Mostrar confirmación
            Swal.fire({
                icon: 'success',
                title: '¡Sesión Cerrada!',
                text: 'Has cerrado sesión exitosamente. ¡Hasta pronto!',
                timer: 3000,
                showConfirmButton: false,
                didClose: () => {
                    // Redirigir al login
                    window.location.href = 'index.php';
                }
            });
            
            // Si no se redirige automáticamente, redirigir después de 3 segundos
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 3000);
            
            sesionCerrada = true;
            
            // Guardar preferencia
            if (recordar) {
                localStorage.setItem('noPreguntarCerrar', 'true');
            }
            
            // Detener timer
            if (timerInterval) {
                clearInterval(timerInterval);
                timerInterval = null;
            }
        }, 2000);
    }
    
    // ===== CIERRE AUTOMÁTICO POR INACTIVIDAD =====
    function cerrarSesionAutomatica() {
        Swal.fire({
            icon: 'warning',
            title: 'Sesión expirada',
            text: 'Tu sesión ha expirado por inactividad. Serás redirigido al login.',
            timer: 3000,
            showConfirmButton: false,
            didClose: () => {
                window.location.href = 'index.php';
            }
        });
        
        setTimeout(() => {
            window.location.href = 'index.php';
        }, 3000);
    }
    
    // ===== CANCELAR CIERRE =====
    function cancelarCierre() {
        Swal.fire({
            icon: 'info',
            title: 'Acción cancelada',
            text: 'Has cancelado el cierre de sesión. Continúa usando el sistema.',
            timer: 2000,
            showConfirmButton: false
        });
        
        // Reiniciar timer
        reiniciarTimer();
    }
    
    // ===== CIERRE RÁPIDO (Botón externo) =====
    function cerrarSesionRapido() {
        Swal.fire({
            title: '¿Cerrar sesión rápidamente?',
            text: 'Serás redirigido al login sin confirmación adicional',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, cerrar sesión',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('spinnerOverlay').classList.add('active');
                
                setTimeout(() => {
                    document.getElementById('spinnerOverlay').classList.remove('active');
                    window.location.href = 'index.php';
                }, 1500);
            }
        });
    }
    
    // ===== DETECTAR INACTIVIDAD DEL USUARIO =====
    let timeoutInactividad = null;
    
    function resetearInactividad() {
        if (timeoutInactividad) {
            clearTimeout(timeoutInactividad);
        }
        
        timeoutInactividad = setTimeout(() => {
            // Si el usuario está en la página de cierre de sesión y no hace nada
            if (!sesionCerrada) {
                Swal.fire({
                    icon: 'warning',
                    title: '¿Sigues ahí?',
                    text: 'Parece que no estás activo. ¿Quieres continuar?',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cerrar sesión',
                    timer: 30000
                }).then((result) => {
                    if (result.isConfirmed) {
                        reiniciarTimer();
                    } else if (result.isDismissed) {
                        cerrarSesionAutomatica();
                    }
                });
            }
        }, 120000); // 2 minutos de inactividad
    }
    
    // ===== EVENTOS DE ACTIVIDAD =====
    document.addEventListener('mousemove', resetearInactividad);
    document.addEventListener('keydown', resetearInactividad);
    document.addEventListener('click', resetearInactividad);
    document.addEventListener('scroll', resetearInactividad);
    
    // ===== INICIALIZACIÓN =====
    document.addEventListener('DOMContentLoaded', function() {
        // Verificar si se debe preguntar
        const noPreguntar = localStorage.getItem('noPreguntarCerrar');
        if (noPreguntar === 'true') {
            // Si no se pregunta, mostrar opción directa
            document.querySelector('.logout-card p').textContent = 
                'Estás a punto de cerrar sesión. Haz clic en el botón para continuar.';
        }
        
        // Iniciar temporizador
        iniciarTimer();
        
        // Iniciar detección de inactividad
        resetearInactividad();
        
        // Efecto de entrada
        document.querySelector('.logout-card').style.opacity = '0';
        document.querySelector('.logout-card').style.transform = 'scale(0.95)';
        
        setTimeout(() => {
            document.querySelector('.logout-card').style.transition = 'all 0.6s ease';
            document.querySelector('.logout-card').style.opacity = '1';
            document.querySelector('.logout-card').style.transform = 'scale(1)';
        }, 100);
    });
    

    window.cerrarSesionGlobal = function() {
        // Limpiar datos de sesión
        sessionStorage.clear();
        localStorage.removeItem('token');
        localStorage.removeItem('usuario');
        
        
        window.location.href = 'index.php';
    };
    
   
    window.addEventListener('beforeunload', function(e) {
        if (!sesionCerrada && document.getElementById('mainSystem')) {
            // Solo si está en el sistema principal
            e.preventDefault();
            e.returnValue = '¿Estás seguro de que quieres salir?';
        }
    });
    
    console.log('🚪 Sistema de cierre de sesión inicializado correctamente');
    console.log('⏱️  Temporizador de inactividad: 5 minutos');
    console.log('💡 Consejo: No te olvides de cerrar sesión al terminar');
</script>

</body>
</html>