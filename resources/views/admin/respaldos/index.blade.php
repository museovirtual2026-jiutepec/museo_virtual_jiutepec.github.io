<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respaldo y Restauración - Museo Virtual</title>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <!-- SweetAlert2 CSS / JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #f8f9fa; margin: 0; }
        .top-navbar { position: fixed; top: 0; left: 0; width: 100%; height: 70px; background-color: #0b2545; z-index: 1040; }
        .sidebar-wrapper { position: fixed; top: 70px; left: 0; width: 260px; height: calc(100vh - 70px); z-index: 1030; background: #fff; overflow-y: auto; border-right: 1px solid #dee2e6; }
        .main-content { margin-left: 260px; margin-top: 75px; padding: 20px 30px; }
        .drop-zone { border: 2px dashed #128BFC; border-radius: 15px; padding: 30px; text-align: center; background: #f8f9fa; transition: 0.3s; cursor: pointer; }
        .drop-zone:hover { background: #eef7ff; border-color: #0b2545; }
    </style>
</head>
<body>

    @include('layouts.header-public')
    @include('layouts.navbar')

    <!-- CONTENIDO PRINCIPAL -->
    <div class="main-content-wrapper" style="margin-left: 260px; margin-top: 75px; padding: 25px;">
        <div class="container-fluid p-0">
            
            <!-- Encabezado -->
            <div class="row mb-4 align-items-center">
                <div class="col-md-12">
                    <h2><i class="fa-solid fa-database text-primary"></i> Respaldo y Restauración del Sistema</h2>
                    <p class="text-muted small mb-0">Salvaguarda de integridad de información y recuperación ante contingencias operativas.</p>
                </div>
            </div>

            <!-- Tablero de Métricas de Almacenamiento -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white border-start border-primary border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small fw-semibold">Tamaño Actual de la Base de Datos</span>
                                <h3 class="fw-bold text-dark mt-1 mb-0">{{ $tamanoDb }} MB</h3>
                            </div>
                            <i class="fa-solid fa-server fa-2x text-primary opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white border-start border-success border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small fw-semibold">Espacio Disponible en Servidor (Libre / Total)</span>
                                <h3 class="fw-bold text-success mt-1 mb-0">{{ $espacioLibre }} GB <small class="text-muted fs-6">/ {{ $espacioTotal }} GB</small></h3>
                            </div>
                            <i class="fa-solid fa-hard-drive fa-2x text-success opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel de Generación de Copia de Seguridad y Restauración -->
            <div class="row g-4">
                
                <!-- Columna Izquierda: Generar Copia Manual -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-download text-primary"></i> Copia de Seguridad Manual</h5>
                        <p class="text-secondary small mb-4">
                            Ejecuta un volcado completo de la base de datos relacional y compila los esquemas en un archivo descargable.
                        </p>
                        <div class="text-center py-4">
                            <!-- Conectado a la función SweetAlert de descarga -->
                            <a href="{{ route('admin.respaldos.generar') }}" id="btnRespaldo" class="btn btn-primary rounded-pill px-4 py-3 fw-bold shadow-sm" onclick="confirmarRespaldo(event)">
                                <i class="fa-solid fa-file-zipper me-2"></i> Generar y Descargar Respaldo (.sql)
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Columna Derecha: Restauración del Sistema -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-upload text-danger"></i> Restaurar Sistema</h5>
                        <p class="text-secondary small mb-3">
                            Carga un archivo de respaldo previo para sobreescribir esquemas y retornar a un estado consistente.
                        </p>
                        
                        <!-- Conectado a la validación de archivo vacío -->
                        <form action="{{ route('admin.respaldos.restaurar') }}" method="POST" enctype="multipart/form-data" onsubmit="validarRestauracion(event)">
                            @csrf
                            <div class="drop-zone" onclick="document.getElementById('fileInput').click()">
                                <i class="fa-solid fa-cloud-arrow-up fa-3x text-primary mb-2"></i>
                                <h6 class="fw-bold text-dark mb-1" id="fileNameDisplay">Arrastra tu archivo aquí o haz clic para buscar</h6>
                                <p class="text-muted small mb-0">Formatos admitidos: .sql</p>
                                <!-- ID añadido para validar en JS -->
                                <input type="file" id="fileInput" name="archivo_respaldo" class="d-none" accept=".sql,.txt" onchange="document.getElementById('fileNameDisplay').innerText = 'Archivo seleccionado: ' + this.files[0].name">
                            </div>
                            <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 fw-semibold shadow-sm mt-3">
                                <i class="fa-solid fa-rotate-left"></i> Ejecutar Restauración Atómica
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Scripts de Notificaciones Interactivas -->
    <script>
        // 1. Notificación y animación al generar el respaldo
        function confirmarRespaldo(event) {
            event.preventDefault();
            const urlDescarga = event.currentTarget.getAttribute('href');

            Swal.fire({
                title: 'Generando Respaldo',
                text: 'Por favor espere un momento mientras se procesa la base de datos...',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Disparamos la descarga y mostramos éxito
            setTimeout(() => {
                window.location.href = urlDescarga;
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: '¡Respaldo generado con éxito!',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
            }, 1200);
        }

        // 2. Validación de archivo obligatorio y confirmación antes de restaurar
        function validarRestauracion(event) {
            event.preventDefault();
            const inputArchivo = document.getElementById('fileInput');

            // Validación si no seleccionó ningún archivo
            if (!inputArchivo || inputArchivo.files.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Archivo requerido',
                    text: 'Debe seleccionar un archivo de respaldo (.sql) antes de ejecutar la restauración.',
                    confirmButtonColor: '#0b2545'
                });
                return false;
            }

            // Advertencia de seguridad antes de sobreescribir la BD
            Swal.fire({
                title: '¿Está seguro de restaurar?',
                text: 'Esta acción sobrescribirá la información actual de la base de datos.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, restaurar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Restaurando Sistema',
                        text: 'Aplicando esquemas y datos, por favor espere...',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => { Swal.showLoading(); }
                    });
                    event.target.submit();
                }
            });
        }
    </script>

    <!-- Notificación automática si el controlador devuelve una sesión de éxito o error -->
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: '¡Operación Exitosa!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#0b2545'
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error en la operación',
                text: "{{ session('error') }}",
                confirmButtonColor: '#dc3545'
            });
        </script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>