<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar Receta | Hospital SaMy</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .page-header { background: linear-gradient(135deg, #1a8a6b 0%, #0d5e4a 100%); color: white; padding: 20px 0; margin-bottom: 30px; }
        
        /* =========================================
           ESTILOS EXCLUSIVOS PARA LA IMPRESIÓN 
           ========================================= */
        @media print {
            /* 1. Ocultar absolutamente todo el contenido web normal */
            body > *:not(#areaImpresion) {
                display: none !important;
            }
            
            /* 2. Configurar el fondo de la página a blanco limpio */
            body { background: white !important; padding: 0; margin: 0; }
            
            /* 3. Mostrar nuestra plantilla oculta y darle formato de documento */
            #areaImpresion {
                display: block !important;
                width: 100%;
                color: black;
            }

            .receta-oficial {
                padding: 40px;
                max-width: 800px;
                margin: 0 auto;
                border: 2px solid #1a8a6b;
                border-radius: 10px;
            }

            .receta-header {
                text-align: center;
                border-bottom: 3px double #1a8a6b;
                padding-bottom: 20px;
                margin-bottom: 30px;
            }

            .receta-header h1 { color: #1a8a6b; font-weight: bold; font-size: 28px; margin: 0; }
            .receta-header p { font-size: 14px; color: #555; margin: 5px 0 0 0; }

            .receta-datos {
                display: flex;
                justify-content: space-between;
                margin-bottom: 30px;
                font-size: 16px;
            }

            .receta-datos-box { width: 48%; }
            .receta-datos p { margin: 5px 0; border-bottom: 1px dotted #ccc; padding-bottom: 2px; }

            .receta-cuerpo {
                min-height: 250px;
                margin-bottom: 50px;
            }

            .rx-simbolo { font-size: 40px; font-weight: bold; font-family: serif; color: #1a8a6b; margin-bottom: 20px;}
            
            .receta-indicaciones {
                margin-top: 30px;
                padding: 15px;
                background-color: #f9f9f9;
                border-radius: 5px;
                border-left: 4px solid #1a8a6b;
            }

            .receta-firma {
                text-align: center;
                margin-top: 80px;
                page-break-inside: avoid;
            }

            .linea-firma {
                width: 300px;
                border-top: 1px solid black;
                margin: 0 auto 10px auto;
                padding-top: 5px;
            }
        }
        
        /* Ocultar el área de impresión en la vista web normal */
        #areaImpresion { display: none; }
    </style>
</head>
<body>

<!-- Menú / Header web -->
<div class="page-header no-print">
    <div class="container d-flex justify-content-between align-items-center">
        <h2><i class="bi bi-file-medical"></i> Generar Receta Médica</h2>
        <button class="btn btn-light" onclick="window.location.href='index.php'"><i class="bi bi-arrow-left"></i> Volver al Inicio</button>
    </div>
</div>

<!-- Formulario Web Normal -->
<div class="container mt-4 no-print" id="formularioWeb">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <form id="formReceta">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Paciente *</label>
                            <select class="form-select" id="selPaciente" required>
                                <option value="">Seleccionar paciente...</option>
                                <?php
                                include 'conexion.php';
                                $res_pac = $conexion->query("SELECT id_paciente, nombre, apellido_paterno FROM pacientes");
                                if($res_pac){
                                    while($pac = $res_pac->fetch_assoc()) {
                                        echo "<option value='".$pac['id_paciente']."'>".$pac['nombre']." ".$pac['apellido_paterno']."</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Doctor *</label>
                            <select class="form-select" id="selDoctor" required>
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

                        <div class="mb-3">
                            <label class="form-label fw-bold">Medicamento(s) *</label>
                            <input type="text" class="form-control" id="txtMedicamentos" placeholder="Ej: Paracetamol 500mg" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Indicaciones *</label>
                            <textarea class="form-control" id="txtIndicaciones" rows="4" placeholder="Dosis, frecuencia, duración..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de emisión *</label>
                            <input type="date" class="form-control" id="txtFecha" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <!-- Nota: Cambiamos el onclick para llamar a nuestra función JavaScript -->
                            <button type="button" class="btn btn-success btn-lg" onclick="prepararImpresion()">
                                <i class="bi bi-printer"></i> Imprimir / Guardar PDF Oficial
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ====================================================================== -->
<!-- ================= PLANTILLA OCULTA PARA IMPRESIÓN ==================== -->
<!-- ====================================================================== -->
<div id="areaImpresion">
    <div class="receta-oficial">
        
<!-- Encabezado de la clínica -->
        <div class="receta-header">
            <h1>Doctor Sami</h1>
            <p><strong>Atención Médica Especializada de Excelencia</strong></p>
            <p>Dirección: Av. de la Salud #123, Consultorios Centrales | Tel: 555-019-2837</p>
        </div>
        <!-- Datos del paciente y doctor -->
        <div class="receta-datos">
            <div class="receta-datos-box">
                <p><strong>Paciente:</strong> <span id="printPaciente"></span></p>
                <p><strong>Fecha:</strong> <span id="printFecha"></span></p>
            </div>
            <div class="receta-datos-box">
                <p><strong>Médico Tratante:</strong> <span id="printDoctor"></span></p>
            </div>
        </div>

        <!-- Cuerpo médico -->
        <div class="receta-cuerpo">
            <div class="rx-simbolo">Rx</div>
            
            <div class="mt-2">
                <h5 class="fw-bold border-bottom border-dark pb-1">Medicamentos:</h5>
                <p id="printMedicamentos" class="fs-5"></p>
            </div>

            <div class="receta-indicaciones">
                <h6 class="fw-bold">Indicaciones Médicas:</h6>
                <p id="printIndicaciones" style="white-space: pre-line;"></p>
            </div>
        </div>

        <!-- Firma -->
        <div class="receta-firma">
            <div class="linea-firma"></div>
            <p class="mb-0 fw-bold">Firma del Médico</p>
            <p class="small text-muted">Cédula Profesional en Trámite</p>
        </div>

    </div>
</div>

<!-- ============================================================ -->
<!-- ===== SCRIPTS ============================================== -->
<!-- ============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function prepararImpresion() {
        // 1. Obtener los elementos 'select'
        let selPaciente = document.getElementById('selPaciente');
        let selDoctor = document.getElementById('selDoctor');

        // Validar que se haya seleccionado algo
        if(selPaciente.value === "" || selDoctor.value === "") {
            alert("Por favor selecciona un Paciente y un Doctor antes de imprimir.");
            return;
        }

        // 2. Extraer el TEXTO de los desplegables (no el ID numérico)
        let textoPaciente = selPaciente.options[selPaciente.selectedIndex].text;
        let textoDoctor = selDoctor.options[selDoctor.selectedIndex].text;

        // 3. Extraer el texto de los campos normales
        let medicamentos = document.getElementById('txtMedicamentos').value;
        let indicaciones = document.getElementById('txtIndicaciones').value;
        let fecha = document.getElementById('txtFecha').value;

        // 4. Inyectar estos textos en la plantilla oculta
        document.getElementById('printPaciente').innerText = textoPaciente;
        document.getElementById('printDoctor').innerText = textoDoctor;
        document.getElementById('printMedicamentos').innerText = medicamentos;
        document.getElementById('printIndicaciones').innerText = indicaciones;
        
        // Formatear la fecha para que se vea mejor (Opcional, pero se ve más pro)
        let fechaObj = new Date(fecha + "T00:00:00");
        let opcionesFecha = { year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('printFecha').innerText = fechaObj.toLocaleDateString('es-ES', opcionesFecha);

        // 5. ¡Llamar a la ventana de impresión!
        window.print();
    }
</script>

</body>
</html>