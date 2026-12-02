<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Models\Genero;
use App\Models\Modalidad;
use App\Models\Preparatoria;

class CatalogoController extends Controller
{
    public function index()
    {
        // Los 4 catálogos del sistema ahora son tablas fijas (generos, carreras,
        // preparatorias, modalidades) en vez de filas de una tabla genérica.
        // Se arma aquí la misma forma que consumía la vista (nombre + opciones)
        // para no tener que rehacerla.
        $catalogos = collect([
            (object) ['nombre' => 'genero', 'opciones' => Genero::orderBy('nombre')->get()],
            (object) ['nombre' => 'preparatorias', 'opciones' => Preparatoria::orderBy('nombre')->get()],
            (object) ['nombre' => 'carreras', 'opciones' => Carrera::with('modalidadesDisponibles')->orderBy('nombre')->get()],
            (object) ['nombre' => 'modalidades', 'opciones' => Modalidad::orderBy('nombre')->get()],
        ]);

        $todasLasModalidades = Modalidad::orderBy('nombre')->get();

        return view('catalogs', compact('catalogos', 'todasLasModalidades'));
    }

    /**
     * Las categorías (genero/carreras/preparatorias/modalidades) ya son tablas
     * fijas del sistema: crear una nueva requeriría una migración, no un
     * formulario. Se deja el botón visible mismo, pero explicando por qué no
     * pasa nada.
     */
    public function store()
    {
        return redirect()->route('catalogs')
            ->with('info', 'Las categorías del sistema (género, carreras, preparatorias, modalidades) son fijas y no se pueden crear nuevas desde aquí.');
    }

    public function update()
    {
        return redirect()->route('catalogs')
            ->with('info', 'Las categorías del sistema son fijas y no se pueden renombrar desde aquí.');
    }

    public function destroy()
    {
        return redirect()->route('catalogs')
            ->with('info', 'Las categorías del sistema son fijas y no se pueden eliminar desde aquí.');
    }
}
