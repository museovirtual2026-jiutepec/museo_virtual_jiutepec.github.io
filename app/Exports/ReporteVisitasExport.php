<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReporteVisitasExport implements FromCollection, WithHeadings
{
    protected $fechaInicio;
    protected $fechaFin;

    public function __construct($fechaInicio = null, $fechaFin = null)
    {
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
    }

    public function collection()
    {
        $query = DB::table('metricas_visitas')
            ->join('sala', 'metricas_visitas.idSala', '=', 'sala.idSala')
            ->select('sala.Nombre as sala', DB::raw('count(*) as total_visitas'));

        if ($this->fechaInicio && $this->fechaFin) {
            $query->whereBetween('metricas_visitas.fecha_interaccion', [$this->fechaInicio . ' 00:00:00', $this->fechaFin . ' 23:59:59']);
        }

        return $query->groupBy('sala.Nombre')->get();
    }

    public function headings(): array
    {
        return ["Sala Virtual", "Total de Entradas / Visitas"];
    }
}