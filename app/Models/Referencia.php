<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referencia extends Model
{
    protected $table = 'referencia';
    protected $primaryKey = 'idReferencia';

    protected $fillable = [
        'idSala',
        'titulo',
        'autor_institucion',
        'anio',
        'tipo_fuente',
        'url_referencia',
        'descripcion',
    ];

    public function sala()
    {
        return $this->belongsTo(Sala::class, 'idSala', 'idSala');
    }
}