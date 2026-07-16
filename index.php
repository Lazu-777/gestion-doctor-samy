<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema | Doctor Sami</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            /* Fondo gris claro que hemos usado en el sistema */
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* Centrar todo en la pantalla */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 400px; /* Tamaño perfecto para un login */
        }
        
        .login-header {
            /* El degradado verde característico de tu proyecto */
            background: linear-gradient(135deg, #1a8a6b 0%, #0d5e4a 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        
        .login-header i {
            font-size: 3.5rem;
            margin-bottom: 10px;
        }
        
        .btn-success-custom {
            background: #1a8a6b;
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .btn-success-custom:hover {
            background: #0d5e4a;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(26, 138, 107, 0.3);
        }
        
        .input-group-text {
            border-right: none;
            background-color: transparent;
        }
        
        .form-control {
            border-left: none;
        }
        
        .form-control:focus {
            border-color: #dee2e6;
            box-shadow: none;
        }
        
        /* Efecto de foco en todo el input group */
        .input-group:focus-within {
            box-shadow: 0 0 0 0.2rem rgba(26, 138, 107, 0.25);
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <i class="bi bi-hospital"></i>
        <h3 class="mb-0 fw-bold">Doctor Sami</h3>
        <p class="mb-0 text-light opacity-75 mt-1">Acceso al Sistema</p>
    </div>
    
    <div class="p-4">
        <form action="validar_login.php" method="POST">
            <div class="mb-3">
                <label class="form-label text-muted fw-semibold small text-uppercase">Usuario</label>
                <div class="input-group">
                    <span class="input-group-text text-muted"><i class="bi bi-person"></i></span>
                    <!-- Verifica que el 'name' coincida con lo que espera tu validar_login.php -->
                    <input type="text" name="usuario" class="form-control" placeholder="Ingresa tu usuario" required>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label text-muted fw-semibold small text-uppercase">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text text-muted"><i class="bi bi-lock"></i></span>
<input type="password" name="password" class="form-control" placeholder="••••••••" required>                </div>
            </div>
            
            <div class="d-grid mt-2">
                <button type="submit" class="btn btn-success-custom text-white">
                    Iniciar Sesión <i class="bi bi-box-arrow-in-right ms-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>