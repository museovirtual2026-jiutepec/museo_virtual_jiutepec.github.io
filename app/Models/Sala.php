<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sala extends Model
{
    protected $table = 'sala';
    protected $primaryKey = 'idSala';
    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'Descripción',
        'Portada',
        'CodigoQR'
    ];

    // Relación con imágenes (1 a muchos)
    public function imagenes() {
        return $this->hasMany(Imagen::class, 'idSala', 'idSala');
    }

    // Relación con preguntas de trivia
    public function preguntas() {
        return $this->hasMany(PreguntaTrivia::class, 'idSala', 'idSala');
    }
}