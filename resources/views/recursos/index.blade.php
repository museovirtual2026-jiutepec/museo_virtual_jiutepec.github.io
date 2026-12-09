<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recursos Educativos y Trivias - Museo Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
</head>
<body class="bg-light">

    @include('layouts.header-public')
    @include('layouts.navbar')

    <div class="main-content-wrapper" style="margin-left: 260px; margin-top: 75px; padding: 25px;">
        <div class="container-fluid p-0">
            
            <div class="row mb-4">
                <div class="col-md-12">
                    <h2><i class="fa-solid fa-shapes text-primary"></i>Módulo de Recursos Educativos</h2>
                    <p class="text-muted small">Gestión organizada de reactivos didácticos y opciones de aprendizaje escolar enlazados a las salas.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
            @endif

            <div class="row">
                <!-- Formulario Izquierda (Registro / Edición) -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                        <h4 class="mb-3 fw-bold text-dark">{{ isset($trivia) ? 'Editar Reactivo' : 'Registrar Nuevo Reactivo' }}</h4>
                        
                        <form action="{{ isset($trivia) ? route('recursos.update', $trivia->idPregunta) : route('recursos.store') }}" method="POST">
                            @csrf
                            @if(isset($trivia)) @method('PUT') @endif

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Sala Asociada (Identificador)</label>
                                <select name="idSala" class="form-select" required>
                                    <option value="">Seleccione una sala...</option>
                                    @foreach($salas as $sala)
                                        <option value="{{ $sala->idSala }}" {{ (isset($trivia) && $trivia->idSala == $sala->idSala) ? 'selected' : '' }}>
                                            {{ $sala->Nombre }} (ID: {{ $sala->idSala }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Pregunta / Reactivo Escolar</label>
                                <textarea name="pregunta" class="form-control" rows="2" required placeholder="Escribe el planteamiento...">{{ $trivia->pregunta ?? old('pregunta') }}</textarea>
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Opción A</label>
                                <input type="text" name="opcion_a" class="form-control form-control-sm" value="{{ $trivia->opcion_a ?? old('opcion_a') }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Opción B</label>
                                <input type="text" name="opcion_b" class="form-control form-control-sm" value="{{ $trivia->opcion_b ?? old('opcion_b') }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Opción C</label>
                                <input type="text" name="opcion_c" class="form-control form-control-sm" value="{{ $trivia->opcion_c ?? old('opcion_c') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Opción D</label>
                                <input type="text" name="opcion_d" class="form-control form-control-sm" value="{{ $trivia->opcion_d ?? old('opcion_d') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-success">Respuesta Correcta</label>
                                <select name="correcta" class="form-select border-success" required>
                                    <option value="">Seleccione la correcta...</option>
                                    <option value="A" {{ (isset($trivia) && $trivia->correcta == 'A') ? 'selected' : '' }}>Opción A</option>
                                    <option value="B" {{ (isset($trivia) && $trivia->correcta == 'B') ? 'selected' : '' }}>Opción B</option>
                                    <option value="C" {{ (isset($trivia) && $trivia->correcta == 'C') ? 'selected' : '' }}>Opción C</option>
                                    <option value="D" {{ (isset($trivia) && $trivia->correcta == 'D') ? 'selected' : '' }}>Opción D</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Retroalimentación / Explicación</label>
                                <textarea name="retroalimentacion" class="form-control" rows="2" placeholder="Mensaje pedagógico...">{{ $trivia->retroalimentacion ?? old('retroalimentacion') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold shadow-sm">
                                <i class="fa-solid fa-floppy-disk"></i> {{ isset($trivia) ? 'Actualizar Reactivo' : 'Guardar Recurso Educativo' }}
                            </button>
                            @if(isset($trivia))
                                <a href="{{ route('recursos.index') }}" class="btn btn-secondary w-100 rounded-pill py-2 mt-2">Cancelar</a>
                            @endif
                        </form>
                    </div>
                </div>

                <!-- Tabla Derecha (Catálogo Completo) -->
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                        <h4 class="mb-3 fw-bold text-dark">Catálogo de Reactivos y Recursos Didácticos</h4>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No. Registro</th>
                                        <th>Sala (ID)</th>
                                        <th>Reactivo / Pregunta</th>
                                        <th>Correcta</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($preguntas as $p)
                                    <tr>
                                        <td><strong>#{{ $p->idPregunta }}</strong></td>
                                        <td><span class="badge bg-secondary">{{ $p->sala->Nombre ?? 'Sin Sala' }} (ID: {{ $p->idSala }})</span></td>
                                        <td>{{ Str::limit($p->pregunta, 45) }}</td>
                                        <td><span class="badge bg-success">Opción {{ $p->correcta }}</span></td>
                                        <td>
                                            <a href="{{ route('recursos.edit', $p->idPregunta) }}" class="btn btn-warning btn-sm shadow-sm"><i class="fa-solid fa-pen"></i></a>
                                            <form action="{{ route('recursos.destroy', $p->idPregunta) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('¿Confirmar baja? Se romperá el vínculo relacional de este reactivo educativo.')"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No hay recursos educativos ni reactivos registrados en el sistema.</td>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>