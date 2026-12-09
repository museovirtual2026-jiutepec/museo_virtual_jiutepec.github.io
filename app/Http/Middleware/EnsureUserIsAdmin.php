<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restringe el acceso a las secciones administrativas a usuarios con rol de
 * administrador (RBAC). Impide que un usuario autenticado sin privilegios
 * acceda al panel de gestion de personal.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->esAdministrador()) {
            return $next($request);
        }

        abort(403, 'No autorizado: se requieren privilegios de administrador.');
    }
}
