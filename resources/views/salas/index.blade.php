<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Salas y QR - Museo Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <!-- CSS Externo Separado para el formulario y tarjetas -->
    <link rel="stylesheet" href="{{ asset('css/salas-form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
    <!-- SweetAlert2 CSS y JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
</head>
<body class="bg-light">

    <!-- 1. BARRA SUPERIOR INSTITUCIONAL (La misma del Welcome en todo momento) -->
    @include('layouts.header-public')

    <!-- Contenedor general que reparte el Sidebar y el Contenido -->
    <div class="d-flex">
        
        <!-- 2. BARRA LATERAL FLOTANTE DE ADMINISTRACIÓN (A la izquierda) -->
        @include('layouts.navbar')

        <!-- 3. CONTENEDOR PRINCIPAL CON DISEÑO DEL WELCOME Y MARGEN AJUSTADO -->
        <div class="main-content-wrapper">
            <div class="container-fluid p-0">
                
                <!-- Encabezado del Módulo -->
                <div class="row mb-4">
                    <div class="col-md-12 d-flex justify-content-between align-items-center">
                        <div>
                            <h2><i class="fa-solid fa-door-open text-primary"></i> Módulo de Gestión de Salas y Códigos QR</h2>
                            <p class="text-muted small mb-0">Panel administrativo con control de accesos institucionales.</p>
                        </div>
                    </div>
                </div>

                <!-- Alertas dinámicas -->
                @if(session('success'))
                    <div id="alerta-exito" class="alert alert-success shadow-sm">
                        {{ session('success') }}
                    </div>
                    <script>
                        setTimeout(function() {
                            let alerta = document.getElementById('alerta-exito');
                            if (alerta) {
                                alerta.style.transition = "opacity 0.5s ease";
                                alerta.style.opacity = "0";
                                setTimeout(() => alerta.remove(), 500);
                            }
                        }, 3000);
                    </script>
                @endif

                @if(session('error'))
                    <div id="alerta-error" class="alert alert-danger shadow-sm">
                        {{ session('error') }}
                    </div>
                    <script>
                        setTimeout(function() {
                            let alertaError = document.getElementById('alerta-error');
                            if (alertaError) {
                                alertaError.style.opacity = '0';
                                setTimeout(() => alertaError.remove(), 500);
                            }
                        }, 3000);
                    </script>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger shadow-sm small">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row g-4">
                    <!-- SECCIÓN IZQUIERDA: Formulario de captura con CSS separado -->
                    <div class="col-md-4">
                        <div class="card card-form-custom p-4">
                            <h4 class="mb-3 text-dark fw-bold">
                                <i class="fa-solid {{ isset($sala) ? 'fa-pen-to-square text-warning' : 'fa-plus text-success' }}"></i>
                                {{ isset($sala) ? 'Editar Sala Virtual' : 'Registrar Nueva Sala' }}
                            </h4>
                            
                            <form action="{{ isset($sala) ? route('salas.update', $sala->idSala) : route('salas.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @if(isset($sala))
                                    @method('PUT')
                                @endif

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Nombre Comercial / Histórico</label>
                                    <input type="text" name="Nombre" class="form-control" value="{{ $sala->Nombre ?? old('Nombre') }}" required placeholder="Ej. Sala Prehispánica">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Narrativa Descriptiva</label>
                                    <textarea name="Descripción" class="form-control" rows="3" placeholder="Descripción breve de la exposición...">{{ $sala->Descripción ?? old('Descripción') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Imagen de Portada (Subir desde el dispositivo)</label>
                                    <input type="file" name="Portada" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                                    <small class="text-muted">
                                        {{ isset($sala) ? 'Deja este campo vacío para conservar la portada actual.' : 'Opcional. Formatos JPG, PNG o WEBP (máx. 5 MB).' }}
                                    </small>
                                </div>

                                @if(isset($sala) && $sala->Portada)
                                    <div class="mt-2 text-center bg-light p-2 rounded border">
                                        <small class="text-muted d-block mb-1">Portada actual:</small>
                                        <img src="{{ asset('storage/' . $sala->Portada) }}" width="120" class="rounded border shadow-sm">
                                    </div>
                                @endif

                                <button type="submit" class="btn {{ isset($sala) ? 'btn-warning text-dark' : 'btn-success' }} w-100 rounded-pill py-2 fw-semibold shadow-sm mt-2">
                                    <i class="fa-solid fa-floppy-disk"></i> {{ isset($sala) ? 'Actualizar Sala' : 'Guardar y Generar QR' }}
                                </button>
                                
                                @if(isset($sala))
                                    <a href="{{ route('salas.index') }}" class="btn btn-secondary w-100 mt-2 rounded-pill btn-sm">Cancelar</a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <!-- SECCIÓN DERECHA: Catálogo interactivo de salas -->
                    <div class="col-md-8">
                        <div class="card border-0 bg-transparent p-0">
                            <h4 class="mb-3 text-dark fw-bold px-2">Catálogo de Salas y Códigos QR Generados</h4>
                            
                            <div class="row g-3">
                                @forelse($salas as $index => $s)
                                <div class="col-md-6">
                                    <div class="card sala-card h-100">
                                        
                                        <!-- Imagen de Portada -->
                                        @if($s->Portada)
                                            <img src="{{ asset('storage/' . $s->Portada) }}" class="card-header-custom" alt="Portada">
                                        @else
                                            <div class="card-header-custom bg-secondary d-flex align-items-center justify-content-center text-white">
                                                <i class="fa-solid fa-image fa-2x"></i>
                                            </div>
                                        @endif

                                        <div class="card-body d-flex flex-column p-4">

                                            <h5 class="fw-bold text-dark mb-2">{{ $s->Nombre }}</h5>
                                            <p class="text-muted small flex-grow-1">{{ Str::limit($s->Descripción, 60) }}</p>

                                            <!-- Sección del Código QR -->
                                            <div class="bg-light p-3 rounded-4 mt-3 d-flex align-items-center justify-content-between">
                                                <div>
                                                    <span class="d-block fw-semibold small text-dark mb-1"><i class="fa-solid fa-qrcode text-primary"></i> Código QR</span>
                                                    @if($s->CodigoQR)
                                                        <small class="text-muted d-block">Listo para imprimir</small>
                                                    @else
                                                        <span class="small text-muted">Pendiente</span>
                                                    @endif
                                                </div>
                                                <div>
                                                    @if($s->CodigoQR)
                                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($s->CodigoQR) }}" 
                                                            width="55" height="55" 
                                                            class="border p-1 bg-white rounded shadow-sm"
                                                            style="cursor: pointer; transition: transform 0.2s;"
                                                            title="Haz clic para ampliar el QR"
                                                            onmouseover="this.style.transform='scale(1.08)'" 
                                                            onmouseout="this.style.transform='scale(1)'"
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#modalQrZoom" 
                                                            data-qr="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($s->CodigoQR) }}"
                                                            data-nombre="{{ $s->Nombre }}"
                                                            data-id="{{ $s->idSala }}">
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Botón de Galería / Imágenes de la Sala -->
                                            <button type="button"
                                                    class="btn btn-outline-primary rounded-pill fw-semibold btn-sm mt-3 shadow-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalGaleriaSala{{ $s->idSala }}">
                                                <i class="fa-solid fa-images me-1"></i> Imágenes ({{ $s->imagenes->count() }})
                                            </button>

                                            <!-- Botones de Acción -->
                                            <div class="d-flex gap-2 mt-3 pt-2 border-top">
                                                <a href="{{ route('salas.edit', $s->idSala) }}" class="btn btn-warning text-dark flex-grow-1 rounded-pill fw-semibold btn-sm shadow-sm">
                                                    <i class="fa-solid fa-pen-to-square"></i> Editar
                                                </a>
                                                <form action="{{ route('salas.destroy', $s->idSala) }}" method="POST" class="d-inline flex-grow-1">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger w-100 rounded-pill fw-semibold btn-sm shadow-sm" onclick="return confirm('¿Está seguro de eliminar esta sala? El sistema validará que no existan imágenes asociadas.')">
                                                        <i class="fa-solid fa-trash"></i> Eliminar
                                                    </button>
                                                </form>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- MODAL DE GALERÍA / IMÁGENES DE LA SALA -->
                                <div class="modal fade" id="modalGaleriaSala{{ $s->idSala }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                        <div class="modal-content rounded-4 border-0 shadow">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">
                                                    <i class="fa-solid fa-images text-primary me-1"></i> Imágenes de {{ $s->Nombre }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <!-- Subir nueva imagen a la sala -->
                                                <form action="{{ route('salas.imagenes.store', $s->idSala) }}" method="POST" enctype="multipart/form-data" class="border rounded-3 p-3 mb-4 bg-light">
                                                    @csrf
                                                    <h6 class="fw-bold text-dark mb-2">Subir nueva imagen</h6>
                                                    <div class="row g-2">
                                                        <div class="col-md-6">
                                                            <input type="text" name="titulo" class="form-control form-control-sm" placeholder="Título (máx. 45)" maxlength="45" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <input type="file" name="archivo" class="form-control form-control-sm" accept="image/jpeg,image/png,image/jpg,image/webp" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <input type="text" name="descripcion" class="form-control form-control-sm" placeholder="Descripción para el carrusel">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <select name="estatus" class="form-select form-select-sm">
                                                                <option value="Publicado" selected>Publicado</option>
                                                                <option value="Borrador">Borrador</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                                                                <i class="fa-solid fa-upload me-1"></i> Subir
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>

                                                <!-- Editar o eliminar imágenes existentes -->
                                                @forelse($s->imagenes as $img)
                                                    <div class="border rounded-3 p-3 mb-3 bg-white">
                                                        <div class="row g-3 align-items-center">
                                                            <div class="col-md-3 text-center">
                                                                <img src="{{ asset('storage/' . $img->ruta) }}" class="img-fluid rounded border" alt="{{ $img->titulo }}">
                                                                <small class="text-muted d-block mt-1">{{ $img->dimensiones ?? '' }}</small>
                                                            </div>
                                                            <div class="col-md-9">
                                                                <form action="{{ route('salas.imagenes.update', [$s->idSala, $img->idImagen]) }}" method="POST" enctype="multipart/form-data">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="row g-2">
                                                                        <div class="col-md-5">
                                                                            <input type="text" name="titulo" class="form-control form-control-sm" value="{{ $img->titulo }}" maxlength="45" required>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <select name="estatus" class="form-select form-select-sm">
                                                                                <option value="Publicado" {{ $img->estatus === 'Publicado' ? 'selected' : '' }}>Publicado</option>
                                                                                <option value="Borrador" {{ $img->estatus === 'Borrador' ? 'selected' : '' }}>Borrador</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <input type="file" name="archivo" class="form-control form-control-sm" accept="image/jpeg,image/png,image/jpg,image/webp">
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <textarea name="descripcion" class="form-control form-control-sm" rows="2" placeholder="Descripción para el carrusel">{{ $img->descripcion }}</textarea>
                                                                        </div>
                                                                        <div class="col-12 d-flex flex-wrap gap-2">
                                                                            <button type="submit" class="btn btn-warning btn-sm fw-semibold text-dark">
                                                                                <i class="fa-solid fa-floppy-disk me-1"></i> Guardar cambios
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                                <form action="{{ route('salas.imagenes.destroy', [$s->idSala, $img->idImagen]) }}" method="POST" class="mt-2">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger btn-sm fw-semibold" onclick="return confirm('¿Eliminar esta imagen de la sala?')">
                                                                        <i class="fa-solid fa-trash me-1"></i> Eliminar
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <p class="text-muted text-center small mb-0">Esta sala aún no tiene imágenes en su galería.</p>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12 text-center py-4">
                                    <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                                        <p class="text-muted mb-0">No hay salas virtuales registradas en el sistema actualmente.</p>
                                    </div>
                                </div>
                                @endforelse
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- 📌 MODAL FLOTANTE SUPERPUESTO PARA AMPLIAR Y DESCARGAR EL CÓDIGO QR -->
    <div class="modal fade" id="modalQrZoom" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 text-center p-4" style="background-color: rgba(255, 255, 255, 0.98); backdrop-filter: blur(12px);">
                
                <div class="modal-header border-0 pb-0 justify-content-end">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-0">
                    <span class="badge bg-primary px-3 py-1 rounded-pill mb-2" id="modalSalaId">Sala</span>
                    <h4 class="fw-bold text-dark mb-3" id="modalSalaNombre">Nombre de la Sala</h4>
                    
                    <!-- Imagen Ampliada del QR -->
                    <div class="p-3 bg-white border rounded-4 shadow-sm d-inline-block mb-4">
                        <img id="imgQrAmpliada" src="" alt="Código QR Ampliado" width="220" height="220" class="img-fluid">
                    </div>

                    <p class="text-muted small mb-4">Haz clic en el botón inferior para descargar el archivo en alta resolución listo para su impresión física en el museo.</p>

                    <!-- Botón de Descarga Directa en PNG -->
                    <div class="d-grid gap-2">
                        <a id="btnDescargarQr" href="" download class="btn btn-success rounded-pill fw-semibold py-2 shadow-sm">
                            <i class="fa-solid fa-download me-1"></i> Descargar Código QR (.PNG)
                        </a>
                        <button type="button" class="btn btn-secondary rounded-pill py-2" data-bs-dismiss="modal">
                            Cerrar Ventana
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- 📌 SCRIPT CORREGIDO PARA FORZAR LA DESCARGA MEDIANTE BLOB Y EVITAR BLOQUEOS CORS -->
    <script>
        const modalQrZoom = document.getElementById('modalQrZoom');
        if (modalQrZoom) {
            modalQrZoom.addEventListener('show.bs.modal', function (event) {
                let button = event.relatedTarget;
                
                let qrUrl = button.getAttribute('data-qr');
                let nombreSala = button.getAttribute('data-nombre');
                let idSala = button.getAttribute('data-id');

                let modalImg = modalQrZoom.querySelector('#imgQrAmpliada');
                let modalTitle = modalQrZoom.querySelector('#modalSalaNombre');
                let modalBadge = modalQrZoom.querySelector('#modalSalaId');
                let btnDownload = modalQrZoom.querySelector('#btnDescargarQr');

                modalImg.src = qrUrl;
                modalTitle.textContent = nombreSala;
                modalBadge.textContent = 'Sala #' + idSala;

                btnDownload.onclick = function(e) {
                    e.preventDefault();
                    
                    let nombreArchivo = 'QR_Sala_' + idSala + '_' + nombreSala.replace(/\s+/g, '_') + '.png';

                    fetch(qrUrl)
                        .then(response => response.blob())
                        .then(blob => {
                            let blobUrl = window.URL.createObjectURL(blob);
                            let a = document.createElement('a');
                            a.href = blobUrl;
                            a.download = nombreArchivo;
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                            window.URL.revokeObjectURL(blobUrl);
                        })
                        .catch(error => {
                            console.error('Error al descargar el código QR:', error);
                            alert('No se pudo descargar la imagen automáticamente. Intente hacer clic derecho sobre la imagen y seleccionar "Guardar imagen como".');
                        });
                };
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>