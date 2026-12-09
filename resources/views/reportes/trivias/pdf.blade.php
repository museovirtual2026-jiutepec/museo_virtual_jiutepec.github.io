<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de efectividad de trivias</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #222; font-size: 10px; }
        h1 { font-size: 19px; margin: 0 0 5px; }
        h2 { font-size: 13px; margin: 18px 0 8px; }
        .muted { color: #666; }
        .filters { margin: 12px 0; padding: 8px; background: #f1f3f5; }
        .kpis { width: 100%; border-collapse: collapse; margin: 12px 0; }
        .kpis td { width: 25%; border: 1px solid #ddd; padding: 9px; }
        .value { font-size: 16px; font-weight: bold; display: block; margin-top: 4px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data th { background: #263238; color: #fff; text-align: left; }
        table.data th, table.data td { border: 1px solid #ccc; padding: 6px; }
        .empty { text-align: center; color: #666; padding: 12px; }
    </style>
</head>
<body>
    <h1>Reporte de efectividad de visitas y trivias</h1>
    <div class="muted">Museo Virtual · Generado el {{ now()->format('d/m/Y H:i') }}</div>

    <div class="filters">
        <strong>Sala:</strong> {{ $rendimientoSalas['filtros']['salaNombre'] }}<br>
        <strong>Periodo:</strong>
        {{ $rendimientoSalas['filtros']['fechaInicio'] ?: 'Sin límite' }} al {{ $rendimientoSalas['filtros']['fechaFin'] ?: 'Sin límite' }}
    </div>

    <table class="kpis">
        <tr>
            <td>Porcentaje de aciertos <span class="value">{{ number_format($rendimientoSalas['kpis']['porcentajeAciertos'], 2) }}%</span></td>
            <td>Trivias completadas <span class="value">{{ $rendimientoSalas['kpis']['totalIntentos'] }}</span></td>
            <td>Estrellas acumuladas <span class="value">{{ $rendimientoSalas['kpis']['estrellasAcumuladas'] }}</span></td>
            <td>Puntaje promedio <span class="value">{{ number_format($rendimientoSalas['kpis']['promedioPuntaje'], 2) }}</span></td>
        </tr>
    </table>
    <p>
        <strong>Respuestas registradas:</strong> {{ $rendimientoSalas['kpis']['totalRespuestas'] }} ·
        <strong>Aciertos:</strong> {{ $rendimientoSalas['kpis']['totalAciertos'] }} ·
        <strong>Errores:</strong> {{ $rendimientoSalas['kpis']['totalErrores'] }}
    </p>

    <h2>Rendimiento por sala</h2>
    <table class="data">
        <thead>
            <tr><th>Sala</th><th>Trivias completadas</th><th>Puntaje promedio</th><th>Estrellas acumuladas</th></tr>
        </thead>
        <tbody>
            @forelse ($rendimientoSalas['rendimientoSalas'] as $fila)
                <tr>
                    <td>{{ $fila['sala'] }}</td>
                    <td>{{ $fila['total_intentos'] }}</td>
                    <td>{{ number_format($fila['promedio_puntaje'], 2) }}</td>
                    <td>{{ $fila['estrellas_acumuladas'] }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">No hay intentos registrados para los filtros seleccionados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Preguntas con mayor índice de error</h2>
    <table class="data">
        <thead>
            <tr><th>Pregunta</th><th>Sala</th><th>Respuestas</th><th>Errores</th><th>Índice de error</th></tr>
        </thead>
        <tbody>
            @forelse ($rendimientoSalas['preguntasError'] as $fila)
                <tr>
                    <td>{{ $fila['pregunta'] }}</td>
                    <td>{{ $fila['sala'] }}</td>
                    <td>{{ $fila['total_respuestas'] }}</td>
                    <td>{{ $fila['total_errores'] }}</td>
                    <td>{{ number_format($fila['porcentaje_error'], 2) }}%</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Aún no hay respuestas para calcular el índice de error.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
