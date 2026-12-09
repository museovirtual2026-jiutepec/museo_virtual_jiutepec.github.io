<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Audioguías Inclusivas - Museo Virtual</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; margin: 30px; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #0b2545; padding-bottom: 10px; }
        .header img { width: 60px; height: 60px; object-fit: contain; }
        h2 { color: #0b2545; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #0b2545; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('Logo_MV.png') }}" alt="Logo">
        <h2>Ayuntamiento de Jiutepec - Secretaría de Desarrollo Humano</h2>
        <p>Informe Ejecutivo de Impacto y Adopción de Audioguías Inclusivas</p>
        <small>Fecha de emisión: {{ date('d/m/Y') }}</small>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Sala Virtual / Exposición</th>
                <th>Configuración de Voz / Idioma</th>
                <th>Total de Reproducciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($analiticas as $a)
            <tr>
                <td>{{ $a->sala }}</td>
                <td>{{ $a->idioma }}</td>
                <td>{{ $a->total_reproducciones }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>