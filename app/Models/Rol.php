<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    protected $table = 'rol';

    protected $primaryKey = 'idRol';

    public $timestamps = false;

    protected $fillable = [
        'NombreRol',
        'Descripcion',
    ];

    /**
     * Usuarios que pertenecen a este rol.
     */
    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class, 'idRol', 'idRol');
    }
}
