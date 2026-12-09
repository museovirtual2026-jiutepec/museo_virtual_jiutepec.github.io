<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreguntaTrivia extends Model
{
    protected $table = 'preguntas_trivia';
    protected $primaryKey = 'idPregunta';
    public $timestamps = false;

    protected $fillable = [
        'idSala',
        'pregunta',
        'opcion_a',
        'opcion_b',
        'opcion_c',
        'opcion_d',
        'correcta',
        'retroalimentacion'
    ];

    // Relación con la sala
    public function sala()
    {
        return $this->belongsTo(Sala::class, 'idSala', 'idSala');
    }
}