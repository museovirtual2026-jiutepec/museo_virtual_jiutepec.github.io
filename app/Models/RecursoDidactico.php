<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecursoDidactico extends Model
{
    protected $table = 'recursos_didacticos';
    protected $primaryKey = 'idRecursos';
    public $timestamps = false;

    protected $fillable = [
        'titulo_descripcion',
        'ruta',
        'idPregunta'
    ];

    // Relación con la pregunta de la trivia a la que está enlazado
    public function pregunta() {
        return $this->belongsTo(PreguntaTrivia::class, 'idPregunta', 'idPregunta');
    }
}