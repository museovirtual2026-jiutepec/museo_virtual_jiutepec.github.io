<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audioteca extends Model
{
    protected $table = 'audioteca';
    protected $primaryKey = 'idAudio';

    protected $fillable = [
        'idSala',
        'titulo',
        'descripcion',
        'tipo_fuente',
        'archivo_ruta',
        'youtube_url',
    ];

    public function sala()
    {
        return $this->belongsTo(Sala::class, 'idSala', 'idSala');
    }

    // Extrae automáticamente el ID de cualquier link de YouTube (normal, corto o shorts)
    public function getYoutubeIdAttribute()
    {
        if (!$this->youtube_url) return null;
        preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $this->youtube_url, $matches);
        return $matches[1] ?? null;
    }
}