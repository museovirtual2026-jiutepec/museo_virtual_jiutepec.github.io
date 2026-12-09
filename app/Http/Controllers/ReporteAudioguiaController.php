<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReporteAudioguiaExport;

class ReporteAudioguiaController extends Controller
{
    public function index(Request $request)
    {
        $idSala = $request->input('id_sala');
        $mes = $request->input('mes');
        $anio = $request->input('anio');

        $salasFiltro = DB::table('sala')->get();

        // Consulta de métricas y porcentajes de escucha
        $query = DB::table('metricas_audioguia')
            ->join('sala', 'metricas_audioguia.idSala', '=', 'sala.idSala')
            ->select(
                'sala.Nombre as sala',
                'metricas_audioguia.idioma',
                DB::raw('count(metricas_audioguia.idAudioguiaMetrica) as audios_iniciados'),
                DB::raw('sum(case when metricas_audioguia.estado_reproduccion = "Completa" then 1 else 0 end) as completas'),
                DB::raw('sum(case when metricas_audioguia.estado_reproduccion = "Interrumpida" then 1 else 0 end) as interrumpidas')
            );

        if ($idSala) {
            $query->where('metricas_audioguia.idSala', $idSala);
        }
        if ($mes) {
            $query->whereMonth('metricas_audioguia.fecha_reproduccion', $mes);
        }
        if ($anio) {
            $query->whereYear('metricas_audioguia.fecha_reproduccion', $anio);
        }

        $analiticas = $query->groupBy('sala.Nombre', 'metricas_audioguia.idioma')->get();

        // Ranking de salas con mayor consumo (reproducciones)
        $rankingSalas = DB::table('metricas_audioguia')
            ->join('sala', 'metricas_audioguia.idSala', '=', 'sala.idSala')
            ->select('sala.Nombre as sala', DB::raw('count(metricas_audioguia.idAudioguiaMetrica) as total'))
            ->groupBy('sala.Nombre')
            ->orderBy('total', 'DESC')
            ->get();

        // Datos para la gráfica de tendencias temporales (por fecha)
        $queryTendencias = DB::table('metricas_audioguia')
            ->select(DB::raw('DATE(fecha_reproduccion) as fecha'), DB::raw('count(*) as total'))
            ->groupBy('fecha')
            ->orderBy('fecha', 'ASC');

        if ($idSala) {
            $queryTendencias->where('idSala', $idSala);
        }
        $tendencias = $queryTendencias->get();

        return view('reportes.audioguias.index', compact('analiticas', 'rankingSalas', 'salasFiltro', 'tendencias', 'idSala', 'mes', 'anio'));
    }

    public function exportarPdf(Request $request)
    {
        $idSala = $request->input('id_sala');
        $mes = $request->input('mes');
        $anio = $request->input('anio');

        $query = DB::table('metricas_audioguia')
            ->join('sala', 'metricas_audioguia.idSala', '=', 'sala.idSala')
            ->select(
                'sala.Nombre as sala', 
                'metricas_audioguia.idioma', 
                DB::raw('count(metricas_audioguia.idAudioguiaMetrica) as total_reproducciones'),
                DB::raw('sum(case when metricas_audioguia.estado_reproduccion = "Completa" then 1 else 0 end) as completas'),
                DB::raw('sum(case when metricas_audioguia.estado_reproduccion = "Interrumpida" then 1 else 0 end) as interrumpidas')
            );

        if ($idSala) {
            $query->where('metricas_audioguia.idSala', $idSala);
        }
        if ($mes) {
            $query->whereMonth('metricas_audioguia.fecha_reproduccion', $mes);
        }
        if ($anio) {
            $query->whereYear('metricas_audioguia.fecha_reproduccion', $anio);
        }

        $analiticas = $query->groupBy('sala.Nombre', 'metricas_audioguia.idioma')->get();

        $pdf = Pdf::loadView('reportes.audioguias.pdf', compact('analiticas', 'mes', 'anio'));
        return $pdf->download('reporte-audioguias-inclusivas.pdf');
    }

    public function exportarExcel(Request $request)
    {
        return Excel::download(
            new ReporteAudioguiaExport(
                $request->input('id_sala'),
                $request->input('mes'),
                $request->input('anio')
            ), 
            'matriz-audioguias.xlsx'
        );
    }
}