<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Audioguías - Museo Virtual</title>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f8f9fa; margin: 0; }
        .top-navbar { position: fixed; top: 0; left: 0; width: 100%; height: 70px; background-color: #0b2545; z-index: 1040; }
        .sidebar-wrapper { position: fixed; top: 70px; left: 0; width: 260px; height: calc(100vh - 70px); z-index: 1030; background: #fff; overflow-y: auto; border-right: 1px solid #dee2e6; }
        .main-content { margin-left: 260px; margin-top: 75px; padding: 20px 30px; }
    </style>
</head>
<body>

    @include('layouts.header-public')

   
    @include('layouts.navbar')
    

    <!-- CONTENIDO PRINCIPAL -->
    <div class="main-content-wrapper">
        <div class="container-fluid p-0">
            
            <!-- Encabezado y Botones de Exportación -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2><i class="fa-solid fa-headphones text-primary"></i> Reporte de Uso de Audioguías</h2>
                    <p class="text-muted mb-0">Adopción de herramientas inclusivas y síntesis de voz.</p>
                </div>
                <div>
                    <a href="{{ route('reportes.audioguias.pdf', request()->all()) }}" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fa-solid fa-file-pdf"></i> Exportar PDF
                    </a>
                    <a href="{{ route('reportes.audioguias.excel', request()->all()) }}" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
                        <i class="fa-solid fa-file-excel"></i> Exportar Excel
                    </a>
                </div>
            </div>

            <!-- Panel de Filtros Multidimensionales -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <form method="GET" action="{{ route('reportes.audioguias.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Sala Temática</label>
                        <select name="id_sala" class="form-select form-select-sm">
                            <option value="">-- Todas las salas --</option>
                            @foreach($salasFiltro as $sala)
                                <option value="{{ $sala->idSala }}" {{ ($idSala ?? '') == $sala->idSala ? 'selected' : '' }}>{{ $sala->Nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Mes</label>
                        <select name="mes" class="form-select form-select-sm">
                            <option value="">-- Todos los meses --</option>
                            @php
                                $mesesEspanol = [
                                    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                                    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                                    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                                ];
                            @endphp
                            @foreach($mesesEspanol as $num => $nombre)
                                <option value="{{ $num }}" {{ ($mes ?? '') == $num ? 'selected' : '' }}>{{ $nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Año</label>
                        <input type="number" name="anio" value="{{ $anio ?? date('Y') }}" max="{{ date('Y') }}" class="form-control form-control-sm" placeholder="Ej. 2026">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold shadow-sm py-1">
                            <i class="fa-solid fa-magnifying-glass"></i> Filtrar
                        </button>
                    </div>
                </form>
            </div>

            <!-- Gráfica de Tendencias Temporales -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-chart-line text-primary"></i> Tendencia Temporal de Reproducciones</h5>
                <canvas id="graficaTendencias" height="90"></canvas>
            </div>

            <!-- Tabla Analítica y Ranking -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-table-list text-primary"></i> Métricas y Porcentaje de Escucha</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sala</th>
                                        <th>Audios Iniciados</th>
                                        <th>Escucha Completa vs Pausada</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($analiticas as $an)
                                    @php
                                        $total = $an->audios_iniciados > 0 ? $an->audios_iniciados : 1;
                                        $porcentajeCompleta = round(($an->completas / $total) * 100, 1);
                                        $porcentajePausada = round(($an->interrumpidas / $total) * 100, 1);
                                    @endphp
                                    <tr>
                                        <td class="fw-bold">{{ $an->sala }}</td>
                                        <td>{{ $an->audios_iniciados }}</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" style="width: {{ $porcentajeCompleta }}%" title="Completas: {{ $porcentajeCompleta }}%">{{ $porcentajeCompleta }}% Comp.</div>
                                                <div class="progress-bar bg-warning text-dark" style="width: {{ $porcentajePausada }}%" title="Pausadas: {{ $porcentajePausada }}%">{{ $porcentajePausada }}% Paus.</div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="3" class="text-center text-muted py-4">No hay registros para este filtro.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-ranking-star text-warning"></i> Ranking de Salas</h5>
                        <ul class="list-group list-group-flush">
                            @foreach($rankingSalas as $index => $rk)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><strong>#{{ $index + 1 }}</strong> {{ $rk->sala }}</span>
                                <span class="badge bg-primary rounded-pill">{{ $rk->total }} reproducciones</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script de Chart.js para la gráfica de tendencias -->
    <script>
        const ctx = document.getElementById('graficaTendencias').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($tendencias->pluck('fecha')) !!},
                datasets: [{
                    label: 'Reproducciones',
                    data: {!! json_encode($tendencias->pluck('total')) !!},
                    borderColor: '#128BFC',
                    backgroundColor: 'rgba(18, 139, 252, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>