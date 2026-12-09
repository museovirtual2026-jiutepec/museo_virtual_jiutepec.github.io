<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de efectividad de trivias - Museo Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
    <style>
        body { background: #f5f7fb; }
        .main-content-wrapper { margin-left: 260px; margin-top: 75px; padding: 25px; }
        .kpi-card { border: 0; border-radius: 18px; box-shadow: 0 4px 18px rgba(0,0,0,.06); height: 100%; }
        .kpi-value { font-size: 1.8rem; font-weight: 800; }
        .chart-card { border: 0; border-radius: 18px; box-shadow: 0 4px 18px rgba(0,0,0,.06); }
        .chart-container { position: relative; min-height: 300px; }
        @media (max-width: 768px) {
            .main-content-wrapper { margin-left: 0; padding: 15px; }
        }
    </style>
</head>
<body>
    @include('layouts.header-public')
    @include('layouts.navbar')

    <main class="main-content-wrapper">
        <div class="container-fluid p-0">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="fw-bold mb-1"><i class="fa-solid fa-chart-line text-primary"></i> Reportes de efectividad de trivias</h2>
                    <p class="text-muted mb-0">Consulta el desempeño de las trivias, los aciertos, los errores y las estrellas obtenidas.</p>
                </div>
                <div class="d-flex justify-content-md-end gap-2">
                    <a href="{{ route('reportes.trivias.pdf', request()->all()) }}" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fa-solid fa-file-pdf"></i> Exportar PDF
                    </a>
                    <a href="{{ route('reportes.trivias.excel', request()->all()) }}" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fa-solid fa-file-excel"></i> Exportar Excel
                    </a>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Los filtros se envían automáticamente al cambiar sala o fechas. --}}
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-4">
                <form method="GET" action="{{ route('reportes.trivias.index') }}" id="filtrosReporte">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="id_sala" class="form-label fw-semibold">Filtrar por sala</label>
                            <select name="id_sala" id="id_sala" class="form-select" onchange="this.form.submit()">
                                <option value="">Todas las salas</option>
                                @foreach ($salasFiltro as $sala)
                                    <option value="{{ $sala->idSala }}" {{ (string) ($idSala ?? '') === (string) $sala->idSala ? 'selected' : '' }}>
                                        {{ $sala->Nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="fecha_inicio" class="form-label fw-semibold">Desde</label>
                            <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control"
                                value="{{ $fechaInicio ?? '' }}" max="{{ now()->toDateString() }}"
                                onchange="this.form.submit()">
                        </div>
                        <div class="col-md-3">
                            <label for="fecha_fin" class="form-label fw-semibold">Hasta</label>
                            <input type="date" name="fecha_fin" id="fecha_fin" class="form-control"
                                   value="{{ $fechaFin ?? '' }}" max="{{ now()->toDateString() }}"
                                   onchange="this.form.submit()">
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('reportes.trivias.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="fa-solid fa-rotate-left me-1"></i> Limpiar
                            </a>
                        </div>
                    </div>
                </form>
                <div class="small text-muted mt-3">
                    <i class="fa-solid fa-filter me-1"></i>
                    Mostrando: <strong>{{ $rendimientoSalas['filtros']['salaNombre'] }}</strong>
                    @if ($rendimientoSalas['filtros']['fechaInicio'] || $rendimientoSalas['filtros']['fechaFin'])
                        · Periodo: <strong>{{ $rendimientoSalas['filtros']['fechaInicio'] ?: 'Sin límite' }}</strong>
                        al <strong>{{ $rendimientoSalas['filtros']['fechaFin'] ?: 'Sin límite' }}</strong>
                    @else
                        · Periodo: <strong>Todos los registros</strong>
                    @endif
                </div>
            </div>

            {{-- Indicadores principales --}}
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card kpi-card p-3">
                        <div class="text-muted small">Porcentaje de aciertos</div>
                        <div class="kpi-value text-success">{{ number_format($rendimientoSalas['kpis']['porcentajeAciertos'], 2) }}%</div>
                        <div class="small text-muted">{{ $rendimientoSalas['kpis']['totalAciertos'] }} de {{ $rendimientoSalas['kpis']['totalRespuestas'] }} respuestas correctas</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card kpi-card p-3">
                        <div class="text-muted small">Trivias completadas</div>
                        <div class="kpi-value text-primary">{{ number_format($rendimientoSalas['kpis']['totalIntentos']) }}</div>
                        <div class="small text-muted">Intentos registrados en el periodo</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card kpi-card p-3">
                        <div class="text-muted small">Estrellas acumuladas</div>
                        <div class="kpi-value text-warning"><i class="fa-solid fa-star"></i> {{ number_format($rendimientoSalas['kpis']['estrellasAcumuladas']) }}</div>
                        <div class="small text-muted">Suma de estrellas obtenidas</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card kpi-card p-3">
                        <div class="text-muted small">Puntaje promedio</div>
                        <div class="kpi-value text-dark">{{ number_format($rendimientoSalas['kpis']['promedioPuntaje'], 2) }}</div>
                        <div class="small text-muted">Promedio por trivia completada</div>
                    </div>
                </div>
            </div>

            {{-- Gráficas --}}
            <div class="row g-3 mb-4">
                <div class="col-lg-6">
                    <div class="card chart-card p-3 p-md-4 h-100">
                        <h5 class="fw-bold mb-3">Trivias completadas por sala</h5>
                        <div class="chart-container"><canvas id="graficaSalas"></canvas></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card chart-card p-3 p-md-4 h-100">
                        <h5 class="fw-bold mb-3">Preguntas con mayor índice de error</h5>
                        <div class="chart-container"><canvas id="graficaErrores"></canvas></div>
                    </div>
                </div>
            </div>

            {{-- Detalle por sala --}}
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-4">
                <h5 class="fw-bold mb-3">Rendimiento por sala</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Sala</th>
                                <th>Trivias completadas</th>
                                <th>Puntaje promedio</th>
                                <th>Estrellas acumuladas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rendimientoSalas['rendimientoSalas'] as $fila)
                                <tr>
                                    <td>{{ $fila['sala'] }}</td>
                                    <td>{{ $fila['total_intentos'] }}</td>
                                    <td>{{ number_format($fila['promedio_puntaje'], 2) }}</td>
                                    <td><span class="text-warning"><i class="fa-solid fa-star"></i></span> {{ $fila['estrellas_acumuladas'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No hay intentos registrados para los filtros seleccionados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Preguntas con mayor error --}}
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4">
                <h5 class="fw-bold mb-3">Preguntas con mayor índice de error</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Pregunta</th>
                                <th>Sala</th>
                                <th>Respuestas registradas</th>
                                <th>Errores</th>
                                <th>Índice de error</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rendimientoSalas['preguntasError'] as $fila)
                                <tr>
                                    <td>{{ $fila['pregunta'] }}</td>
                                    <td>{{ $fila['sala'] }}</td>
                                    <td>{{ $fila['total_respuestas'] }}</td>
                                    <td>{{ $fila['total_errores'] }}</td>
                                    <td>
                                        <span class="badge {{ $fila['porcentaje_error'] >= 50 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                            {{ number_format($fila['porcentaje_error'], 2) }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Aún no hay respuestas registradas para calcular errores.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const rendimientoSalas = @json($rendimientoSalas['rendimientoSalas']);
        const preguntasError = @json($rendimientoSalas['preguntasError']);

        new Chart(document.getElementById('graficaSalas'), {
            type: 'bar',
            data: {
                labels: rendimientoSalas.map(item => item.sala),
                datasets: [{
                    label: 'Trivias completadas',
                    data: rendimientoSalas.map(item => item.total_intentos),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        new Chart(document.getElementById('graficaErrores'), {
            type: 'bar',
            data: {
                labels: preguntasError.map(item => item.pregunta.length > 45 ? item.pregunta.substring(0, 45) + '…' : item.pregunta),
                datasets: [{
                    label: 'Índice de error (%)',
                    data: preguntasError.map(item => item.porcentaje_error),
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: { x: { beginAtZero: true, max: 100 } }
            }
        });
    </script>
</body>
</html>
