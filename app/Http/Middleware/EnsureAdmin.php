<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Permite el paso solo a usuarios autenticados con rol 'admin'.
     * Las rutas administrativas (asesores, solicitudes, catálogos, logs) no
     * deben depender únicamente de que el menú las oculte.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || Auth::user()->rol !== 'admin') {
            abort(403, 'Esta sección es solo para administradores.');
        }

        return $next($request);
    }
}
