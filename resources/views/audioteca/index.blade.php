<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Audioteca - Museo Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
</head>
<body class="bg-light">

    @include('layouts.header-public')
    @include('layouts.navbar')

    <div class="main-content-wrapper" style="margin-left: 260px; margin-top: 75px; padding: 25px;">
        <div class="container-fluid p-0">
            
            <div class="row mb-4">
                <div class="col-md-12">
                    <h2><i class="fa-solid fa-headphones text-primary"></i> Módulo de Gestión de Audioteca</h2>
                    <p class="text-muted small mb-0">Administra audios grabados (.mp3, .wav, .ogg) o canciones y pistas desde YouTube.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row g-4">
                <!-- Formulario Izquierda -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                        <h5 class="mb-3 fw-bold text-dark">
                            {{ isset($audioteca) ? 'Editar Audio' : 'Registrar Nuevo Audio' }}
                        </h5>

                        <form action="{{ isset($audioteca) ? route('audioteca.update', $audioteca->idAudio) : route('audioteca.store') }}" 
                              method="POST" enctype="multipart/form-data">
                            @csrf
                            @if(isset($audioteca)) @method('PUT') @endif

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Título del Audio / Canción</label>
                                <input type="text" name="titulo" class="form-control" 
                                       value="{{ $audioteca->titulo ?? old('titulo') }}" required placeholder="Ej. Música tradicional tlahuica">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Sala Asociada (Opcional)</label>
                                <select name="idSala" class="form-select">
                                    <option value="">-- Audio General de la Audioteca --</option>
                                    @foreach($salas as $sala)
                                        <option value="{{ $sala->idSala }}" {{ (isset($audioteca) && $audioteca->idSala == $sala->idSala) ? 'selected' : '' }}>
                                            {{ $sala->Nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Origen del Audio</label>
                                <select name="tipo_fuente" id="tipoFuente" class="form-select" onchange="cambiarFuente()" required>
                                    <option value="archivo" {{ (isset($audioteca) && $audioteca->tipo_fuente == 'archivo') ? 'selected' : '' }}>
                                        Subir archivo de audio grabado
                                    </option>
                                    <option value="youtube" {{ (isset($audioteca) && $audioteca->tipo_fuente == 'youtube') ? 'selected' : '' }}>
                                        Enlace de YouTube
                                    </option>
                                </select>
                            </div>

                            <!-- Bloque Archivo Local -->
                            <div class="mb-3" id="bloqueArchivo">
                                <label class="form-label small fw-semibold">Archivo de Audio (.mp3, .wav, .ogg, .m4a)</label>
                                <input type="file" name="archivo_audio" class="form-control" accept=".mp3,.wav,.ogg,.m4a">
                                @if(isset($audioteca) && $audioteca->archivo_ruta)
                                    <small class="text-muted d-block mt-1">Deja vacío para conservar el archivo actual.</small>
                                @endif
                            </div>

                            <!-- Bloque YouTube -->
                            <div class="mb-3 d-none" id="bloqueYoutube">
                                <label class="form-label small fw-semibold">URL de YouTube</label>
                                <input type="url" name="youtube_url" class="form-control" 
                                       value="{{ $audioteca->youtube_url ?? old('youtube_url') }}" 
                                       placeholder="https://www.youtube.com/watch?v=...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Descripción (Opcional)</label>
                                <textarea name="descripcion" class="form-control" rows="2" placeholder="Breve reseña o contexto...">{{ $audioteca->descripcion ?? old('descripcion') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold shadow-sm">
                                <i class="fa-solid fa-floppy-disk me-1"></i> {{ isset($audioteca) ? 'Actualizar Audio' : 'Guardar en Audioteca' }}
                            </button>

                            @if(isset($audioteca))
                                <a href="{{ route('audioteca.index') }}" class="btn btn-secondary w-100 rounded-pill py-2 mt-2">Cancelar</a>
                            @endif
                        </form>
                    </div>
                </div>

                <!-- Tabla Derecha con Reproductor -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                        <h5 class="mb-3 fw-bold text-dark">Catálogo de la Audioteca</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Título</th>
                                        <th>Sala</th>
                                        <th>Fuente</th>
                                        <th>Reproductor</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($audios as $audio)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $audio->titulo }}</div>
                                            @if($audio->descripcion)
                                                <small class="text-muted">{{ Str::limit($audio->descripcion, 45) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $audio->sala->Nombre ?? 'General' }}</span>
                                        </td>
                                        <td>
                                            @if($audio->tipo_fuente === 'youtube')
                                                <span class="badge bg-danger"><i class="fa-brands fa-youtube me-1"></i> YouTube</span>
                                            @else
                                                <span class="badge bg-primary"><i class="fa-solid fa-file-audio me-1"></i> Archivo</span>
                                            @endif
                                        </td>
                                        <td style="min-width: 240px;">
                                            @if($audio->tipo_fuente === 'archivo' && $audio->archivo_ruta)
                                                <audio controls style="height: 36px; width: 100%;">
                                                    <source src="{{ asset('storage/' . $audio->archivo_ruta) }}">
                                                    Tu navegador no soporta audio HTML5.
                                                </audio>
                                            @elseif($audio->tipo_fuente === 'youtube' && $audio->youtube_id)
                                                <iframe width="220" height="124" class="rounded-3 border-0 shadow-sm"
                                                    src="https://www.youtube.com/embed/{{ $audio->youtube_id }}"
                                                    allowfullscreen></iframe>
                                            @else
                                                <span class="text-muted small">Sin vista previa</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('audioteca.edit', $audio->idAudio) }}" class="btn btn-warning btn-sm">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <form action="{{ route('audioteca.destroy', $audio->idAudio) }}" method="POST" class="d-inline ms-1">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este audio de la audioteca?')">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Aún no hay audios registrados en la audioteca.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function cambiarFuente() {
            const tipo = document.getElementById('tipoFuente').value;
            const bloqueArchivo = document.getElementById('bloqueArchivo');
            const bloqueYoutube = document.getElementById('bloqueYoutube');

            if (tipo === 'youtube') {
                bloqueArchivo.classList.add('d-none');
                bloqueYoutube.classList.remove('d-none');
            } else {
                bloqueArchivo.classList.remove('d-none');
                bloqueYoutube.classList.add('d-none');
            }
        }
        document.addEventListener('DOMContentLoaded', cambiarFuente);
    </script>

    @if(session('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3500,
                timerProgressBar: true
            });
        </script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>