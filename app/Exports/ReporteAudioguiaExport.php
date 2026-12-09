<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReporteAudioguiaExport implements FromCollection, WithHeadings
{
    protected $idSala;
    protected $mes;
    protected $anio;

    public function __construct($idSala = null, $mes = null, $anio = null)
    {
        $this->idSala = $idSala;
        $this->mes = $mes;
        $this->anio = $anio;
    }

    public function collection()
    {
        $query = DB::table('metricas_audioguia')
            ->join('sala', 'metricas_audioguia.idSala', '=', 'sala.idSala')
            ->select(
                'sala.Nombre as sala',
                'metricas_audioguia.idioma',
                'metricas_audioguia.estado_reproduccion',
                'metricas_audioguia.duracion_segundos',
                'metricas_audioguia.fecha_reproduccion'
            );

        if ($this->idSala) {
            $query->where('metricas_audioguia.idSala', $this->idSala);
        }
        if ($this->mes) {
            $query->whereMonth('metricas_audioguia.fecha_reproduccion', $this->mes);
        }
        if ($this->anio) {
            $query->whereYear('metricas_audioguia.fecha_reproduccion', $this->anio);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return ["Sala Virtual", "Idioma / Voz", "Estado", "Duración (Seg)", "Fecha y Hora"];
    }
}