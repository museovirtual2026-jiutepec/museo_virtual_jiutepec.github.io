<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $rolAdmin = Rol::firstOrCreate(
            ['NombreRol' => 'Administrador'],
            ['Descripcion' => 'Acceso total al panel de gestión del Museo Virtual.'],
        );

        Rol::firstOrCreate(
            ['NombreRol' => 'Editor'],
            ['Descripcion' => 'Gestión de contenido sin acceso a usuarios.'],
        );

        if (! User::where('Correo', 'admin@museovirtual.gob.mx')->exists()) {
            User::create([
                'Nombre' => 'Administrador',
                'ApellidoPaterno' => 'Museo',
                'ApellidoMaterno' => 'Virtual',
                'Correo' => 'admin@museovirtual.gob.mx',
                'Contrasena' => Hash::make('password'),
                'Estado' => 'Activo',
                'idRol' => $rolAdmin->idRol,
            ]);
        }
    }
}
