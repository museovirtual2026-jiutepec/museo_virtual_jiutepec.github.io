<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReporteVisitasExport; // 📌 Importación correcta para reportes generales

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        $query = DB::table('metricas_visitas')
            ->join('sala', 'metricas_visitas.idSala', '=', 'sala.idSala')
            ->select('sala.Nombre as sala', DB::raw('count(*) as total_visitas'));

        if ($fechaInicio && $fechaFin) {
            $query->whereBetween('metricas_visitas.fecha_interaccion', [$fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59']);
        }

        $estadisticas = $query->groupBy('sala.Nombre')->get();

        return view('reportes.index', compact('estadisticas', 'fechaInicio', 'fechaFin'));
    }

    public function exportarPdf(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $graficoImagen = $request->input('grafico_imagen');

        $query = DB::table('metricas_visitas')
            ->join('sala', 'metricas_visitas.idSala', '=', 'sala.idSala')
            ->select('sala.Nombre as sala', DB::raw('count(*) as total_visitas'));

        if ($fechaInicio && $fechaFin) {
            $query->whereBetween('metricas_visitas.fecha_interaccion', [$fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59']);
        }

        $estadisticas = $query->groupBy('sala.Nombre')->get();

        $pdf = Pdf::loadView('reportes.pdf', compact('estadisticas', 'fechaInicio', 'fechaFin', 'graficoImagen'));
        return $pdf->download('reporte-analitico-museo.pdf');
    }

    public function exportarExcel(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        // 📌 Usamos ReporteVisitasExport en lugar de la clase escolar
        return Excel::download(new ReporteVisitasExport($fechaInicio, $fechaFin), 'matriz-metricas-museo.xlsx');
    }
}