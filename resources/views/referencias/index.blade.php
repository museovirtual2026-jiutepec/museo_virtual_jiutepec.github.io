<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Referencias - Museo Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
</head>
<body class="bg-light">

    @include('layouts.header-public')
    @include('layouts.navbar')

    <div class="main-content-wrapper">
        <div class="container-fluid p-0">

            <div class="row mb-4">
                <div class="col-md-12">
                    <h2><i class="fa-solid fa-book-bookmark text-primary"></i> Módulo de Gestión de Referencias</h2>
                    <p class="text-muted small mb-0">Registra y administra las fuentes documentales, archivos históricos y enlaces de donde se obtuvo la información.</p>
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
                            {{ isset($referencia) ? 'Editar Referencia' : 'Registrar Nueva Referencia' }}
                        </h5>

                        <form action="{{ isset($referencia) ? route('referencias.update', $referencia->idReferencia) : route('referencias.store') }}" method="POST">
                            @csrf
                            @if(isset($referencia)) @method('PUT') @endif

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Título de la Fuente / Documento</label>
                                <input type="text" name="titulo" class="form-control"
                                       value="{{ $referencia->titulo ?? old('titulo') }}" required
                                       placeholder="Ej. Crónicas de Jiutepec">
                            </div>

                            <div class="row">
                                <div class="col-md-7 mb-3">
                                    <label class="form-label small fw-semibold">Autor o Institución</label>
                                    <input type="text" name="autor_institucion" class="form-control"
                                           value="{{ $referencia->autor_institucion ?? old('autor_institucion') }}"
                                           placeholder="Ej. Dirección de Cultura">
                                </div>
                                <div class="col-md-5 mb-3">
                                    <label class="form-label small fw-semibold">Año</label>
                                    <input type="text" name="anio" class="form-control"
                                           value="{{ $referencia->anio ?? old('anio') }}"
                                           placeholder="Ej. 2024">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Tipo de Fuente</label>
                                <select name="tipo_fuente" class="form-select" required>
                                    @php $tipoActual = $referencia->tipo_fuente ?? old('tipo_fuente', 'libro'); @endphp
                                    <option value="libro" {{ $tipoActual === 'libro' ? 'selected' : '' }}>Libro</option>
                                    <option value="archivo_historico" {{ $tipoActual === 'archivo_historico' ? 'selected' : '' }}>Archivo histórico</option>
                                    <option value="sitio_web" {{ $tipoActual === 'sitio_web' ? 'selected' : '' }}>Sitio web</option>
                                    <option value="entrevista" {{ $tipoActual === 'entrevista' ? 'selected' : '' }}>Entrevista</option>
                                    <option value="otro" {{ $tipoActual === 'otro' ? 'selected' : '' }}>Otro</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Sala Asociada (Opcional)</label>
                                <select name="idSala" class="form-select">
                                    <option value="">-- Referencia General --</option>
                                    @foreach($salas as $sala)
                                        <option value="{{ $sala->idSala }}" {{ (isset($referencia) && $referencia->idSala == $sala->idSala) ? 'selected' : '' }}>
                                            {{ $sala->Nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Enlace / URL (Opcional)</label>
                                <input type="url" name="url_referencia" class="form-control"
                                       value="{{ $referencia->url_referencia ?? old('url_referencia') }}"
                                       placeholder="https://...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Descripción / Notas</label>
                                <textarea name="descripcion" class="form-control" rows="3"
                                          placeholder="Contexto o apartado consultado...">{{ $referencia->descripcion ?? old('descripcion') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold shadow-sm">
                                <i class="fa-solid fa-floppy-disk me-1"></i> {{ isset($referencia) ? 'Actualizar Referencia' : 'Guardar Referencia' }}
                            </button>

                            @if(isset($referencia))
                                <a href="{{ route('referencias.index') }}" class="btn btn-secondary w-100 rounded-pill py-2 mt-2">Cancelar</a>
                            @endif
                        </form>
                    </div>
                </div>

                <!-- Tabla Derecha -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                        <h5 class="mb-3 fw-bold text-dark">Catálogo de Referencias Registradas</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Título y Fuente</th>
                                        <th>Sala</th>
                                        <th>Tipo</th>
                                        <th>Enlace</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($referencias as $ref)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $ref->titulo }}</div>
                                            <small class="text-muted">
                                                {{ $ref->autor_institucion ?: 'Autor no especificado' }}
                                                @if($ref->anio) · {{ $ref->anio }} @endif
                                            </small>
                                            @if($ref->descripcion)
                                                <div class="small text-secondary mt-1">{{ Str::limit($ref->descripcion, 80) }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $ref->sala->Nombre ?? 'General' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark text-capitalize">
                                                {{ str_replace('_', ' ', $ref->tipo_fuente) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($ref->url_referencia)
                                                <a href="{{ $ref->url_referencia }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm rounded-pill">
                                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Abrir
                                                </a>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('referencias.edit', $ref->idReferencia) }}" class="btn btn-warning btn-sm">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <form action="{{ route('referencias.destroy', $ref->idReferencia) }}" method="POST" class="d-inline ms-1">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta referencia?')">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Aún no hay referencias registradas.</td>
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