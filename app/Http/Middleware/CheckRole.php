<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Si no ha iniciado sesión, redirige al login
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        // Verificamos si el idRol del usuario está dentro de los permitidos en la ruta
        // Mapeamos los nombres de los roles a sus respectivos IDs en la base de datos:
        // Administrador = 1, Personal_Interno = 2, Supervisor_Municipal = 3
        $rolesMap = [
            'Administrador' => 1,
            'Personal_Interno' => 2,
            'Supervisor_Municipal' => 3,
        ];

        foreach ($roles as $role) {
            if (isset($rolesMap[$role]) && $user->idRol == $rolesMap[$role]) {
                return $next($request);
            }
        }

        // Si no tiene el rol autorizado, lo redirigimos a su panel correspondiente o prohibimos el acceso
        abort(403, 'No tienes autorización para acceder a este módulo.');
    }
}