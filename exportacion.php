<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generación de Recetas | Hospital SaMy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- html2pdf para exportar a PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #0d5e4a 0%, #1a3a2f 100%);
            padding-top: 20px;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 4px 8px;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.1); color: white; }
        .sidebar .nav-link.active { background: #1a8a6b; color: white; }
        .sidebar .nav-link i { margin-right: 10px; }
        .sidebar .brand { text-align: center; margin-bottom: 30px; color: white; }
        .sidebar .brand i { font-size: 40px; color: #1a8a6b; }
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
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #1a8a6b;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
        }
        .form-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .form-title {
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        .form-title i { color: #1a8a6b; margin-right: 10px; }
        .btn-success-custom {
            background: #1a8a6b;
            border: none;
            padding: 10px 25px;
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-success-custom:hover { background: #0d5e4a; transform: translateY(-2px); }
        .btn-pdf {
            background: #dc3545;
            border: none;
            padding: 10px 25px;
            font-weight: 600;
            border-radius: 10px;
            color: white;
        }
        .btn-pdf:hover { background: #c82333; transform: translateY(-2px); color: white; }
        .btn-print {
            background: #007bff;
            border: none;
            padding: 10px 25px;
            font-weight: 600;
            border-radius: 10px;
            color: white;
        }
        .btn-print:hover { background: #0069d9; transform: translateY(-2px); color: white; }
        .logout-section {
            position: absolute;
            bottom: 20px;
            width: 100%;
            padding: 0 15px;
        }
        .logout-section .nav-link {
            color: rgba(255,255,255,0.6);
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 15px;
        }
        .logout-section .nav-link:hover { color: #dc3545; background: rgba(220,53,69,0.1); }

        /* Estilos para la receta - se usan para el PDF */
        #recetaContainer {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-top: 20px;
            border: 1px solid #ddd;
        }
        .receta-header {
            text-align: center;
            border-bottom: 2px solid #1a8a6b;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .receta-header h2 { color: #1a8a6b; font-weight: 700; }
        .receta-header p { color: #666; margin: 0; }
        .receta-info { margin-bottom: 20px; }
        .receta-info .row { margin-bottom: 8px; }
        .receta-info .label { font-weight: 600; color: #555; }
        .receta-medicamentos { margin: 20px 0; }
        .receta-medicamentos table { width: 100%; border-collapse: collapse; }
        .receta-medicamentos th {
            background: #1a8a6b;
            color: white;
            padding: 10px;
            text-align: left;
        }
        .receta-medicamentos td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .receta-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
        }
        .receta-footer .firma { text-align: center; }
        .receta-footer .firma .linea {
            width: 200px;
            border-bottom: 1px solid #333;
            margin-top: 40px;
        }
        @media (max-width: 768px) {
            .sidebar { min-height: auto; }
            .logout-section { position: relative; bottom: auto; margin-top: 20px; }
            .content-area { padding: 15px; }
            .form-container { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar d-none d-md-block">
            <div class="brand">
                <i class="bi bi-heart-pulse"></i>
                <h5>Hospital SaMy</h5>
                <small style="color: rgba(255,255,255,0.6);">Salud Integral</small>
            </div>
           <?php include 'menu.php'; ?>
            <div class="logout-section">
                <a class="nav-link" href="index.php"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
            </div>
        </div>

        <!-- Contenido -->
        <div class="col-md-10 content-area">
            <div class="top-bar">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-file-medical text-success"></i> Generación de Recetas</h5>
                    <div class="d-flex align-items-center gap-3">
                        <div class="user-avatar">AD</div>
                        <span class="fw-bold d-none d-sm-inline">Admin General</span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="form-container">
                        <div class="form-title">
                            <i class="bi bi-file-earmark-plus"></i> Datos de la Receta
                        </div>
                        
                        <form id="formReceta" onsubmit="generarReceta(event)">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Paciente *</label>
                                    <select class="form-select" id="pacienteSelect" required>
                                        <option value="">Seleccionar paciente...</option>
                                        <option value="María Gómez">María Gómez</option>
                                        <option value="Carlos Pérez">Carlos Pérez</option>
                                        <option value="Ana Martínez">Ana Martínez</option>
                                        <option value="Luis Torres">Luis Torres</option>
                                        <option value="Elena Castro">Elena Castro</option>
                                        <option value="Roberto Sánchez">Roberto Sánchez</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Doctor *</label>
                                    <select class="form-select" id="doctorSelect" required>
                                        <option value="">Seleccionar doctor...</option>
                                        <option value="Dr. Juan López">Dr. Juan López - Cardiología</option>
                                        <option value="Dra. Laura Fernández">Dra. Laura Fernández - Pediatría</option>
                                        <option value="Dr. Roberto Sánchez">Dr. Roberto Sánchez - Traumatología</option>
                                        <option value="Dra. María Ramírez">Dra. María Ramírez - Neurología</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Fecha de Emisión *</label>
                                    <input type="date" class="form-control" id="fechaEmision" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Válido hasta</label>
                                    <input type="date" class="form-control" id="fechaVencimiento">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Medicamento(s) *</label>
                                    <input type="text" class="form-control" id="medicamentos" 
                                           placeholder="Ej: Paracetamol 500mg, Amoxicilina 250mg" required>
                                    <small class="text-muted">Separa varios medicamentos con comas</small>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Indicaciones y Dosis *</label>
                                    <textarea class="form-control" id="indicaciones" rows="3" 
                                              placeholder="Dosis, frecuencia, duración del tratamiento..." required></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Observaciones</label>
                                    <textarea class="form-control" id="observaciones" rows="2" 
                                              placeholder="Observaciones adicionales..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success-custom w-100 text-white">
                                        <i class="bi bi-file-earmark-medical"></i> Generar Receta
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="form-container">
                        <div class="form-title">
                            <i class="bi bi-eye"></i> Vista Previa de la Receta
                            <div class="float-end">
                                <button class="btn btn-sm btn-pdf" onclick="exportarPDF()">
                                    <i class="bi bi-file-pdf"></i> PDF
                                </button>
                                <button class="btn btn-sm btn-print" onclick="imprimirReceta()">
                                    <i class="bi bi-printer"></i> Imprimir
                                </button>
                            </div>
                        </div>
                        
                        <!-- Contenedor de la receta generada -->
                        <div id="recetaContainer">
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-file-earmark-medical" style="font-size: 60px;"></i>
                                <p class="mt-3">Complete el formulario y haga clic en "Generar Receta"</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    // ===== GENERAR RECETA =====
    function generarReceta(event) {
        event.preventDefault();
        
        const paciente = document.getElementById('pacienteSelect').value;
        const doctor = document.getElementById('doctorSelect').value;
        const fecha = document.getElementById('fechaEmision').value;
        const vencimiento = document.getElementById('fechaVencimiento').value || 'No especificada';
        const medicamentos = document.getElementById('medicamentos').value.split(',').map(m => m.trim());
        const indicaciones = document.getElementById('indicaciones').value;
        const observaciones = document.getElementById('observaciones').value || '---';
        
        if (!paciente || !doctor || !fecha || medicamentos.length === 0 || !indicaciones) {
            alert('Por favor completa todos los campos obligatorios');
            return;
        }
        
        // Generar número de receta
        const numReceta = 'REC-' + Date.now().toString().slice(-6);
        
        // Crear HTML de la receta
        const recetaHTML = `
            <div class="receta-header">
                <h2><i class="bi bi-heart-pulse"></i> Hospital SaMy</h2>
                <p>Salud Integral - Receta Médica</p>
                <p><strong>N° Receta:</strong> ${numReceta}</p>
            </div>
            
            <div class="receta-info">
                <div class="row">
                    <div class="col-4 label">Paciente:</div>
                    <div class="col-8"><strong>${paciente}</strong></div>
                </div>
                <div class="row">
                    <div class="col-4 label">Doctor:</div>
                    <div class="col-8"><strong>${doctor}</strong></div>
                </div>
                <div class="row">
                    <div class="col-4 label">Fecha Emisión:</div>
                    <div class="col-8">${fecha}</div>
                </div>
                <div class="row">
                    <div class="col-4 label">Válido hasta:</div>
                    <div class="col-8">${vencimiento}</div>
                </div>
            </div>
            
            <div class="receta-medicamentos">
                <h6 class="fw-bold">Medicamentos Recetados:</h6>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 60%;">Medicamento</th>
                            <th style="width: 40%;">Cantidad / Dosis</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${medicamentos.map((med, index) => `
                            <tr>
                                <td>${med}</td>
                                <td>Según indicación</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
            
            <div class="receta-indicaciones mt-3">
                <h6 class="fw-bold">Indicaciones:</h6>
                <p style="background: #f8f9fa; padding: 10px; border-radius: 5px;">${indicaciones}</p>
            </div>
            
            ${observaciones !== '---' ? `
            <div class="receta-observaciones mt-2">
                <h6 class="fw-bold">Observaciones:</h6>
                <p style="background: #fff3cd; padding: 10px; border-radius: 5px;">${observaciones}</p>
            </div>
            ` : ''}
            
            <div class="receta-footer">
                <div class="firma">
                    <div class="linea"></div>
                    <p>Firma del Doctor</p>
                    <small>Dr. ${doctor.split(' - ')[0]}</small>
                </div>
                <div class="firma">
                    <div class="linea"></div>
                    <p>Firma del Paciente</p>
                    <small>${paciente}</small>
                </div>
                <div class="text-end">
                    <p><strong>Fecha:</strong> ${fecha}</p>
                    <small class="text-muted">Sello del Hospital</small>
                </div>
            </div>
            
            <div class="text-center mt-3 text-muted" style="font-size: 12px; border-top: 1px solid #ddd; padding-top: 10px;">
                Esta receta es válida solo con la firma y sello del médico tratante.
            </div>
        `;
        
        // Actualizar contenedor
        document.getElementById('recetaContainer').innerHTML = recetaHTML;
        
        // Guardar referencia para exportar
        window.recetaActual = recetaHTML;
        
        // Mostrar notificación
        Swal.fire({
            icon: 'success',
            title: '¡Receta Generada!',
            text: 'La receta se ha generado correctamente',
            timer: 2000,
            showConfirmButton: false
        });
    }
    
    // ===== EXPORTAR A PDF =====
    function exportarPDF() {
        const element = document.getElementById('recetaContainer');
        
        // Verificar que haya contenido
        if (element.querySelector('.text-muted')) {
            Swal.fire({
                icon: 'warning',
                title: 'Sin receta',
                text: 'Primero genera una receta antes de exportar',
                timer: 2000,
                showConfirmButton: false
            });
            return;
        }
        
        // Opciones de PDF
        const opt = {
            margin: 10,
            filename: 'receta_medica.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2, useCORS: true },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };
        
        // Generar PDF
        html2pdf().set(opt).from(element).save();
        
        Swal.fire({
            icon: 'success',
            title: '¡PDF Generado!',
            text: 'El archivo PDF se ha descargado correctamente',
            timer: 2000,
            showConfirmButton: false
        });
    }
    
    // ===== IMPRIMIR RECETA =====
    function imprimirReceta() {
        const element = document.getElementById('recetaContainer');
        
        if (element.querySelector('.text-muted')) {
            Swal.fire({
                icon: 'warning',
                title