<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imagen extends Model
{
    protected $table = 'imagen';
    protected $primaryKey = 'idImagen';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'titulo',
        'descripcion', 
        'ruta',
        'peso_mb',
        'dimensiones',
        'estatus',
        'idSala',
        'idUsuario',
    ];

    // Relación con la sala virtual
    public function sala() {
        return $this->belongsTo(Sala::class, 'idSala', 'idSala');
    }

    // Relación con el usuario que la subió
    public function usuario() {
        return $this->belongsTo(User::class, 'idUsuario', 'idUsuario');
    }
}