<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes Analíticos - Museo Virtual</title>
    <link rel="icon" type="image/png" href="{{ asset('Logo_MV.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/659e177ab2.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f8f9fa; margin: 0; }
        .top-navbar { position: fixed; top: 0; left: 0; width: 100%; height: 75px; background-color: #0b2545; z-index: 1040; }
        .sidebar-wrapper { position: fixed; top: 75px; left: 0; width: 260px; height: calc(100vh - 75px); z-index: 1030; background: #fff; overflow-y: auto; }
        .main-content { margin-left: 260px; margin-top: 75px; padding: 20px 30px; }
    </style>
</head>
<body>

    @include('layouts.header-public')
    @include('layouts.navbar')

    <!-- CONTENIDO PRINCIPAL -->
    <div class="main-content-wrapper">
        <div class="container-fluid p-0">
            
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <h2><i class="fa-solid fa-chart-pie text-primary"></i> Reportes Generales y Analíticos</h2>
                    <p class="text-muted small mb-0">Auditoría de impacto pedagógico y afluencia de salas virtuales.</p>
                </div>
                <!-- 📌 Botones de exportación actualizados para conservar los filtros de fecha -->
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <div class="d-flex justify-content-md-end gap-2">
                        <!-- 📌 Formulario dinámico para exportar PDF con la gráfica convertida a imagen -->
                        <form id="pdfForm" action="{{ route('reportes.pdf') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="fecha_inicio" value="{{ request('fecha_inicio') }}">
                            <input type="hidden" name="fecha_fin" value="{{ request('fecha_fin') }}">
                            <input type="hidden" name="grafico_imagen" id="graficoImagenInput">
                            <button type="button" onclick="exportarPdfConGrafica()" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm">
                                <i class="fa-solid fa-file-pdf"></i> Exportar PDF
                            </button>
                        </form>

                        <a href="{{ route('reportes.excel', request()->all()) }}" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
                            <i class="fa-solid fa-file-excel"></i> Exportar Excel
                        </a>
                    </div>
                </div>
            </div>

            <!-- Filtros Cronológicos -->
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
                <form method="GET" action="{{ route('reportes.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Fecha de Inicio</label>
                        <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Fecha de Fin</label>
                        <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-sm fw-semibold shadow-sm py-1 px-3">
                            <i class="fa-solid fa-filter"></i> Aplicar Filtro
                        </button>
                        <a href="{{ route('reportes.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Limpiar</a>
                    </div>
                </form>
            </div>

            <!-- Gráfica o Mensaje Informativo si no hay registros -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-chart-column text-secondary"></i> Afluencia y Visitas por Sala</h5>
                
                @if(count($estadisticas) > 0)
                    <div style="position: relative; height: 350px; width: 100%;">
                        <canvas id="graficoVisitas"></canvas>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-folder-open fa-3x mb-3 opacity-50"></i>
                        <p class="fw-semibold mb-0">No se encontraron registros de visitas para el rango de fechas seleccionado.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    @if(count($estadisticas) > 0)
    <script>
        const ctx = document.getElementById('graficoVisitas').getContext('2d');
        const estadisticasData = @json($estadisticas);
        const labels = estadisticasData.map(item => item.sala);
        const data = estadisticasData.map(item => item.total_visitas);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Número de Interacciones',
                    data: data,
                    backgroundColor: 'rgba(18, 139, 252, 0.7)',
                    borderColor: 'rgba(18, 139, 252, 1)',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    </script>
    @endif

    <script>
    function exportarPdfConGrafica() {
        const canvas = document.getElementById('graficoVisitas');
        if (canvas) {
            // Convierte el gráfico de Chart.js a una imagen Base64 (PNG)
            const imageBase64 = canvas.toDataURL('image/png');
            document.getElementById('graficoImagenInput').value = imageBase64;
        }
        // Envía el formulario para generar el PDF
        document.getElementById('pdfForm').submit();
    }
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>