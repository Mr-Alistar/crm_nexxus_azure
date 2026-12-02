<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno;
use Illuminate\Support\Facades\Auth;

class AlumnoController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Alcance: admin ve todos los alumnos; el asesor solo los que él inscribió.
        $base = Alumno::query();
        if ($user->rol !== 'admin') {
            $base->where('id_asesor', $user->id);
        }

        $total = (clone $base)->count();

        $query = (clone $base)->with(['generoOpcion', 'carreraOpcion', 'preparatoriaOpcion', 'modalidadOpcion', 'asesor']);

        // Búsqueda por nombre, apellidos, correo o matrícula.
        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('nombre', 'like', "%{$q}%")
                    ->orWhere('apellido1', 'like', "%{$q}%")
                    ->orWhere('apellido2', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('matricula', 'like', "%{$q}%");
            });
        }

        $alumnos = $query->latest('fecha_inscripcion')->latest('id')->paginate(12)->withQueryString();

        return view('alumnos', compact('alumnos', 'total'));
    }
}
