<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuario';
    protected $primaryKey = 'idUsuario';
    public $timestamps = false; 

    protected $fillable = [
        'Nombre',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Correo',
        'Contrasena',
        'Estado',
        'idRol'
    ];

    protected $hidden = [
        'Contrasena',
    ];

    // Laravel por defecto busca 'password', le indicamos que use 'Contrasena'
    public function getAuthPassword()
    {
        return $this->Contrasena;
    }

    public function rol() {
        return $this->belongsTo(Rol::class, 'idRol', 'idRol');
    }
}