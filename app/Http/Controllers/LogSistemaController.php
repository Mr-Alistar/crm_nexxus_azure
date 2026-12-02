<?php

namespace App\Http\Controllers;

use App\Models\LogSistema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogSistemaController extends Controller
{
    public function index(Request $request)
    {
        // Solo el administrador puede ver los logs del sistema.
        if (Auth::user()->rol !== 'admin') {
            abort(403, 'No tienes permiso para ver los logs del sistema.');
        }

        $query = LogSistema::with('usuario')->latest();

        // Filtro de búsqueda por descripción o acción.
        if ($buscar = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($buscar) {
                $q->where('descripcion', 'like', "%{$buscar}%")
                    ->orWhere('accion', 'like', "%{$buscar}%")
                    ->orWhere('ruta', 'like', "%{$buscar}%");
            });
        }

        // Filtro por usuario.
        if ($userId = $request->query('user_id')) {
            $query->where('user_id', $userId);
        }

        // Filtro por fecha (un día específico).
        if ($fecha = $request->query('fecha')) {
            $query->whereDate('created_at', $fecha);
        }

        $logs = $query->paginate(20)->withQueryString();

        // Lista de usuarios para el filtro desplegable.
        $usuarios = \App\Models\User::orderBy('nombre')->get(['id', 'nombre', 'apellido1']);

        return view('logs', compact('logs', 'usuarios'));
    }
}
