<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReporteTriviaExport;

class ReporteTriviaController extends Controller
{
    public function index(Request $request)
    {
        $datos = $this->obtenerDatosReporte($request);

        return view('reportes.trivias.index', [
            'rendimientoSalas' => $datos,
            'salasFiltro' => DB::table('sala')->get(),
            'idSala' => $request->input('id_sala'),
            'fechaInicio' => $request->input('fecha_inicio'),
            'fechaFin' => $request->input('fecha_fin')
        ]);
    }

    private function obtenerDatosReporte(Request $request)
    {
        $idSala = $request->input('id_sala');
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $hoy = now()->toDateString();

        // Evitar fechas futuras
        if ($fechaFin && $fechaFin > $hoy) {
            $fechaFin = $hoy;
        }

        if ($fechaInicio && $fechaInicio > $hoy) {
            $fechaInicio = $hoy;
        }

        // Consulta base de intentos
        $queryIntentos = DB::table('intento_trivia');

        if ($idSala) {
            $queryIntentos->where('idSala', $idSala);
        }

        if ($fechaInicio) {
            $queryIntentos->whereDate('fecha_intento', '>=', $fechaInicio);
        }

        if ($fechaFin) {
            $queryIntentos->whereDate('fecha_intento', '<=', $fechaFin);
        }

        // Indicadores generales
        $totalIntentos = (clone $queryIntentos)->count();

        $estrellasAcumuladas = (clone $queryIntentos)
            ->sum('estrellas_ganadas');

        $promedioPuntaje = (clone $queryIntentos)
            ->avg('puntaje_obtenido') ?? 0;

        // Respuestas relacionadas con los intentos filtrados
        $queryRespuestas = DB::table('respuesta_trivia')
            ->join(
                'intento_trivia',
                'respuesta_trivia.idIntento',
                '=',
                'intento_trivia.idIntento'
            );

        if ($idSala) {
            $queryRespuestas->where('intento_trivia.idSala', $idSala);
        }

        if ($fechaInicio) {
            $queryRespuestas->whereDate(
                'intento_trivia.fecha_intento',
                '>=',
                $fechaInicio
            );
        }

        if ($fechaFin) {
            $queryRespuestas->whereDate(
                'intento_trivia.fecha_intento',
                '<=',
                $fechaFin
            );
        }

        $totalRespuestas = (clone $queryRespuestas)->count();

        $totalAciertos = (clone $queryRespuestas)
            ->where('respuesta_trivia.es_correcta', 1)
            ->count();

        $totalErrores = $totalRespuestas - $totalAciertos;

        $porcentajeAciertos = $totalRespuestas > 0
            ? ($totalAciertos / $totalRespuestas) * 100
            : 0;

        // Rendimiento por sala
        $queryRendimiento = DB::table('intento_trivia')
            ->join(
                'sala',
                'intento_trivia.idSala',
                '=',
                'sala.idSala'
            )
            ->select(
                'sala.Nombre as sala',
                DB::raw('COUNT(intento_trivia.idIntento) as total_intentos'),
                DB::raw('AVG(intento_trivia.puntaje_obtenido) as promedio_puntaje'),
                DB::raw('SUM(intento_trivia.estrellas_ganadas) as estrellas_acumuladas')
            );

        if ($idSala) {
            $queryRendimiento->where('intento_trivia.idSala', $idSala);
        }

        if ($fechaInicio) {
            $queryRendimiento->whereDate(
                'intento_trivia.fecha_intento',
                '>=',
                $fechaInicio
            );
        }

        if ($fechaFin) {
            $queryRendimiento->whereDate(
                'intento_trivia.fecha_intento',
                '<=',
                $fechaFin
            );
        }

        $rendimientoSalas = $queryRendimiento
            ->groupBy('sala.idSala', 'sala.Nombre')
            ->get()
            ->map(function ($item) {
                return [
                    'sala' => $item->sala,
                    'total_intentos' => (int) $item->total_intentos,
                    'promedio_puntaje' => (float) ($item->promedio_puntaje ?? 0),
                    'estrellas_acumuladas' => (int) ($item->estrellas_acumuladas ?? 0)
                ];
            })
            ->toArray();

        // Preguntas con mayor índice de error
        $queryErrores = DB::table('respuesta_trivia')
            ->join(
                'intento_trivia',
                'respuesta_trivia.idIntento',
                '=',
                'intento_trivia.idIntento'
            )
            ->join(
                'preguntas_trivia',
                'respuesta_trivia.idPregunta',
                '=',
                'preguntas_trivia.idPregunta'
            )
            ->join(
                'sala',
                'preguntas_trivia.idSala',
                '=',
                'sala.idSala'
            )
            ->select(
                'preguntas_trivia.idPregunta',
                'preguntas_trivia.Pregunta as pregunta',
                'sala.Nombre as sala',
                DB::raw('COUNT(respuesta_trivia.idRespuestaTrivia) as total_respuestas'),
                DB::raw('SUM(CASE WHEN respuesta_trivia.es_correcta = 0 THEN 1 ELSE 0 END) as total_errores')
            );

        if ($idSala) {
            $queryErrores->where('intento_trivia.idSala', $idSala);
        }

        if ($fechaInicio) {
            $queryErrores->whereDate(
                'intento_trivia.fecha_intento',
                '>=',
                $fechaInicio
            );
        }

        if ($fechaFin) {
            $queryErrores->whereDate(
                'intento_trivia.fecha_intento',
                '<=',
                $fechaFin
            );
        }

        $preguntasError = $queryErrores
            ->groupBy(
                'preguntas_trivia.idPregunta',
                'preguntas_trivia.Pregunta',
                'sala.Nombre'
            )
            ->orderByDesc('total_errores')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $total = max((int) $item->total_respuestas, 1);

                return [
                    'pregunta' => $item->pregunta,
                    'sala' => $item->sala,
                    'total_respuestas' => (int) $item->total_respuestas,
                    'total_errores' => (int) $item->total_errores,
                    'porcentaje_error' => (
                        $item->total_errores / $total
                    ) * 100
                ];
            })
            ->toArray();

        // Nombre de la sala seleccionada
        $salaObj = $idSala
            ? DB::table('sala')->where('idSala', $idSala)->first()
            : null;

        $salaNombre = $salaObj
            ? $salaObj->Nombre
            : 'Todas las salas';

        // Estructura única utilizada por pantalla y PDF
        return [
            'filtros' => [
                'salaNombre' => $salaNombre,
                'fechaInicio' => $fechaInicio,
                'fechaFin' => $fechaFin,
                'idSala' => $idSala
            ],

            'kpis' => [
                'porcentajeAciertos' => $porcentajeAciertos,
                'totalAciertos' => $totalAciertos,
                'totalErrores' => $totalErrores,
                'totalRespuestas' => $totalRespuestas,
                'totalIntentos' => $totalIntentos,
                'estrellasAcumuladas' => $estrellasAcumuladas,
                'promedioPuntaje' => $promedioPuntaje
            ],

            'rendimientoSalas' => $rendimientoSalas,
            'preguntasError' => $preguntasError
        ];
    }

    public function exportarPdf(Request $request)
    {
        $datos = $this->obtenerDatosReporte($request);

        $pdf = Pdf::loadView('reportes.trivias.pdf', [
            'rendimientoSalas' => $datos,
            'salasFiltro' => DB::table('sala')->get()
        ]);

        return $pdf->download('reporte-efectividad-trivias.pdf');
    }

    public function exportarExcel(Request $request)
    {
        return Excel::download(
            new ReporteTriviaExport(
                $request->input('id_sala'),
                $request->input('fecha_inicio'),
                $request->input('fecha_fin')
            ),
            'matriz-rendimiento-trivias.xlsx'
        );
    }
}
