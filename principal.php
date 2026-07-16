<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal - SaMy Salud Integral</title>
    <!-- CSS de Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- AQUÍ LLAMAMOS A TU MENÚ MÁGICO -->
    <?php include 'menu.php'; ?>

    <!-- CONTENIDO DE BIENVENIDA -->
    <div class="container mt-5">
        <div class="row justify-content-center text-center">
            <div class="col-md-8">
                <h2 class="text-primary mb-3">Panel de Administración Hospitalaria</h2>
                <p class="text-muted fs-5">Selecciona un módulo en el menú superior para gestionar la información.</p>
                <img src="https://cdn-icons-png.flaticon.com/512/3063/3063206.png" alt="Hospital Icon" width="150" class="mt-4">
            </div>
        </div>
    </div>

    <!-- JS de Bootstrap (Necesario para que funcione el menú en celulares) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>