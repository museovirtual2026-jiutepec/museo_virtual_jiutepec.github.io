<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReporteTriviaExport implements FromCollection, WithHeadings
{
    protected $idSala;
    protected $fechaInicio;
    protected $fechaFin;

    public function __construct($idSala = null, $fechaInicio = null, $fechaFin = null)
    {
        $this->idSala = $idSala;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
    }

    public function collection()
    {
        $query = DB::table('intento_trivia')
            ->join('sala', 'intento_trivia.idSala', '=', 'sala.idSala')
            ->leftJoin(
                'respuesta_trivia',
                'intento_trivia.idIntento',
                '=',
                'respuesta_trivia.idIntento'
            )
            ->select(
                'sala.Nombre as sala',
                DB::raw('COUNT(DISTINCT intento_trivia.idIntento) as total_trivias'),
                DB::raw('AVG(intento_trivia.puntaje_obtenido) as promedio_puntaje'),
                DB::raw('SUM(intento_trivia.estrellas_ganadas) as estrellas_acumuladas'),
                DB::raw('COUNT(respuesta_trivia.idRespuestaTrivia) as total_respuestas'),
                DB::raw('SUM(CASE WHEN respuesta_trivia.es_correcta = 1 THEN 1 ELSE 0 END) as total_aciertos'),
                DB::raw('SUM(CASE WHEN respuesta_trivia.es_correcta = 0 THEN 1 ELSE 0 END) as total_errores')
            );

        // Filtro por sala
        if ($this->idSala) {
            $query->where('intento_trivia.idSala', $this->idSala);
        }

        // Filtro por fecha inicial
        if ($this->fechaInicio) {
            $query->whereDate(
                'intento_trivia.fecha_intento',
                '>=',
                $this->fechaInicio
            );
        }

        // Filtro por fecha final
        if ($this->fechaFin) {
            $query->whereDate(
                'intento_trivia.fecha_intento',
                '<=',
                $this->fechaFin
            );
        }

        $resultados = $query
            ->groupBy('sala.idSala', 'sala.Nombre')
            ->get();

        // Calcular porcentaje de aciertos por sala
        return $resultados->map(function ($item) {

            $totalRespuestas = (int) $item->total_respuestas;
            $totalAciertos = (int) $item->total_aciertos;
            $totalErrores = (int) $item->total_errores;

            $porcentajeAciertos = $totalRespuestas > 0
                ? ($totalAciertos / $totalRespuestas) * 100
                : 0;

            return [
                'sala' => $item->sala,
                'total_trivias' => (int) $item->total_trivias,
                'promedio_puntaje' => round((float) $item->promedio_puntaje, 2),
                'estrellas_acumuladas' => (int) $item->estrellas_acumuladas,
                'total_respuestas' => $totalRespuestas,
                'total_aciertos' => $totalAciertos,
                'total_errores' => $totalErrores,
                'porcentaje_aciertos' => round($porcentajeAciertos, 2) . '%'
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Sala Temática',
            'Trivias Completadas',
            'Promedio de Puntuación',
            'Estrellas Acumuladas',
            'Total de Respuestas',
            'Total de Aciertos',
            'Total de Errores',
            'Porcentaje de Aciertos'
        ];
    }
}
