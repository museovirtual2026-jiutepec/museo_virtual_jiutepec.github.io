<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Analítico - Museo Virtual</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; margin: 30px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0b2545; padding-bottom: 10px; }
        h2 { color: #0b2545; margin: 5px 0; }
        .grafica-container { text-align: center; margin: 20px 0; }
        .grafica-container img { max-width: 90%; height: auto; border: 1px solid #ddd; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #0b2545; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Ayuntamiento de Jiutepec - Museo Virtual</h2>
        <p>Reporte Analítico de Afluencia y Visitas por Sala</p>
        <small>Fecha de emisión: {{ date('d/m/Y') }} @if($fechaInicio && $fechaFin) | Periodo: {{ $fechaInicio }} al {{ $fechaFin }} @endif</small>
    </div>
    
    <!-- 📌 Renderizar la Gráfica como Imagen en el PDF -->
    @if(isset($graficoImagen) && $graficoImagen)
    <div class="grafica-container">
        <h4 style="color: #0b2545; font-size: 14px; margin-bottom: 10px;">Gráfica de Afluencia</h4>
        <img src="{{ $graficoImagen }}" alt="Gráfica de Visitas">
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Sala Virtual</th>
                <th>Total de Entradas / Visitas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estadisticas as $est)
            <tr>
                <td>{{ $est->sala }}</td>
                <td>{{ $est->total_visitas }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>