<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Imágenes - Museo Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
    <!-- SweetAlert2 CSS y JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

    @include('componentes.accesibilidad')
    @include('layouts.header-public')

    <div class="d-flex">
        @include('layouts.navbar')

        <div class="main-content-wrapper">
            <div class="container-fluid p-0">
            
                <!-- Aquí va el contenido de tu vista (Títulos, Alertas, Formularios y Tablas) -->
                <div class="row mb-4">
                    <div class="col-md-12 d-flex justify-content-between align-items-center">
                        <h2><i class="fa-solid fa-door-open text-primary"></i> Módulo de Gestión de Imágenes(Acervo histórico)</h2>
                    </div>
                </div>

                @if(session('success'))
                    <!-- Agregamos un ID llamado 'alerta-exito' -->
                    <div id="alerta-exito" class="alert alert-success shadow-sm">
                        {{ session('success') }}
                    </div>

                    <!-- Script para ocultar el mensaje a los 3 segundos -->
                    <script>
                        setTimeout(function() {
                            let alerta = document.getElementById('alerta-exito');
                            if (alerta) {
                                // Desvanece o elimina el elemento de la pantalla
                                alerta.style.transition = "opacity 0.5s ease";
                                alerta.style.opacity = "0";
                                setTimeout(() => alerta.remove(), 500); // Lo borra del DOM tras el desvanecimiento
                            }
                        }, 3000); // 3000 milisegundos = 3 segundos
                    </script>
                @endif
                @if(session('error'))
                    <div id="alerta-mensaje-logout" class="alert alert-success shadow-sm" style="transition: opacity 0.5s ease;">
                        {{ session('mensaje') }}
                    </div>

                    <script>
                        setTimeout(function() {
                            let alertaLogout = document.getElementById('alerta-mensaje-logout');
                            if (alertaLogout) {
                                alertaLogout.style.opacity = '0';
                                setTimeout(function() {
                                    alertaLogout.remove();
                                }, 500); 
                            }
                        }, 3000); // 3 segundos para el mensaje de cierre de sesión
                    </script>
                @endif

                <div class="row">
                    <!-- SECCIÓN IZQUIERDA: Formulario dinámico (Crear o Editar) -->
                    <div class="col-md-4">
                        <div class="card shadow-sm p-3">
                            <h4 class="mb-3">{{ isset($imagen) ? 'Editar Fotografía' : 'Cargar Nueva Fotografía' }}</h4>
                            
                            <form action="{{ isset($imagen) ? route('imagenes.update', $imagen->idImagen) : route('imagenes.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @if(isset($imagen))
                                    @method('PUT')
                                @endif

                                <div class="mb-3">
                                    <label class="form-label">Título de la Obra / Fotografía</label>
                                    <input type="text" name="titulo" class="form-control" value="{{ $imagen->titulo ?? old('titulo') }}" required placeholder="Ej. Fachada Antigua">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Descripción de la Imagen (Opcional)</label>
                                    <textarea name="descripcion" class="form-control" rows="3"
                                            placeholder="Historia, autor o contexto de esta fotografía...">{{ $imagen->descripcion ?? old('descripcion') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Asignación de Sala (Exposición)</label>
                                    <select name="idSala" class="form-select" required>
                                        <option value="">Seleccione una sala...</option>
                                        @foreach($salas as $sala)
                                            <option value="{{ $sala->idSala }}" {{ (isset($imagen) && $imagen->idSala == $sala->idSala) ? 'selected' : '' }}>
                                                {{ $sala->Nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Archivo Binario (Imagen)</label>
                                    <input type="file" name="archivo" class="form-control" accept=".jpg, .jpeg, .png, .webp" {{ isset($imagen) ? '' : 'required' }}>
                                    <small class="text-muted">{{ isset($imagen) ? 'Dejar en blanco para conservar la imagen actual.' : 'Formatos permitidos: JPG, PNG y WEBP.' }}</small>
                                    
                                    @if(isset($imagen) && $imagen->ruta)
                                        <div class="mt-2 text-center">
                                            <img src="{{ asset('storage/' . $imagen->ruta) }}" width="120" class="rounded border">
                                        </div>
                                    @endif
                                </div>

                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fa-solid fa-floppy-disk"></i> {{ isset($imagen) ? 'Actualizar Recurso' : 'Cargar y Comprimir' }}
                                </button>

                                @if(isset($imagen))
                                    <a href="{{ route('imagenes.index') }}" class="btn btn-secondary w-100 mt-2">Cancelar Edición</a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <!-- SECCIÓN DERECHA: Vista de Rejilla (Grid View) Interactiva -->
                    <div class="col-md-8">
                        <div class="card shadow-sm p-3">
                            <h4 class="mb-3">Acervo Multimedia Cargado</h4>
                            
                            <div class="row row-cols-1 row-cols-md-3 g-4">
                                @forelse($imagenes as $img)
                                <div class="col">
                                    <div class="card h-100 shadow-sm border">
                                        <img src="{{ asset('storage/' . $img->ruta) }}" class="card-img-top object-fit-cover" style="height: 140px;" alt="Miniatura">
                                        <div class="card-body p-2">
                                            <h6 class="card-title text-truncate mb-1" title="{{ $img->titulo }}"><strong>{{ $img->titulo }}</strong></h6>
                                            <p class="card-text small text-muted mb-1">
                                                <i class="fa-solid fa-fingerprint"></i> Hash: <span class="text-dark">{{ Str::limit($img->nombre, 12) }}</span><br>
                                                <i class="fa-solid fa-ruler-combined"></i> {{ $img->dimensiones }} | {{ $img->peso_mb }} MB<br>
                                                <i class="fa-solid fa-door-closed"></i> Sala: <strong>{{ $img->sala->Nombre ?? 'Sin Asignar' }}</strong>
                                            </p>
                                            <span class="badge {{ $img->estatus == 'Publicado' ? 'bg-success' : 'bg-secondary' }} mb-2">
                                                {{ $img->estatus }}
                                            </span>
                                        </div>
                                        <div class="card-footer bg-white border-top-0 p-2 d-flex gap-1">
                                            <!-- Botón Editar -->
                                            <a href="{{ route('imagenes.edit', $img->idImagen) }}" class="btn btn-warning btn-sm w-50">
                                                <i class="fa-solid fa-pen-to-square"></i> Editar
                                            </a>

                                            <!-- Botón Eliminar -->
                                            <form action="{{ route('imagenes.destroy', $img->idImagen) }}" method="POST" class="w-50">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm w-100 fw-semibold" onclick="confirmarEliminacion(this)">
                                                    <i class="fa-solid fa-trash"></i> Borrar
                                                </button>

                                                <!-- Formulario real que se enviará al confirmar -->
                                                <form action="{{ route('imagenes.destroy', $img->idImagen) }}" method="POST" class="w-50 d-none" id="form-delete-{{ $img->idImagen }}">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12 text-center py-4">
                                    <p class="text-muted">No hay fotografías históricas cargadas en el sistema todavía.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function confirmarEliminacion(button) {
            // Encontramos el formulario hermano oculto
            const form = button.closest('.card-footer').querySelector('form');
            
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡Esta acción eliminará el recurso gráfico del sistema permanentemente!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa-solid fa-trash"></i> Sí, eliminar',
                cancelButtonText: 'Cancelar',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-4 shadow-lg border-0'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Si acepta, envía el formulario de borrado
                }
            });
        }
    </script>
    
</body>
</html>