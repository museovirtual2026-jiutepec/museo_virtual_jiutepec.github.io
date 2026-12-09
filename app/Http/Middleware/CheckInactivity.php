<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckInactivity
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $inactiveLimit = 600; // 10 minutos en segundos
            $lastActivity = session('last_activity');

            // Si existe un registro previo de actividad y supera los 10 minutos
            if ($lastActivity && (time() - $lastActivity > $inactiveLimit)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->with('error', 'Sesión cerrada automáticamente por inactividad prolongada (10 minutos).');
            }

            // Actualizamos la marca de tiempo de la última actividad del usuario
            session(['last_activity' => time()]);
        }

        return $next($request);
    }
}