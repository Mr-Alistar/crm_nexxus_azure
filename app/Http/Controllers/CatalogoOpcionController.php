<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Models\Genero;
use App\Models\Modalidad;
use App\Models\Preparatoria;
use App\Models\Prospecto;
use App\Models\Solicitudes;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CatalogoOpcionController extends Controller
{
    /**
     * Slug de catálogo (usado en la URL) => modelo Eloquent que lo respalda.
     */
    private const MODELOS = [
        'genero'        => Genero::class,
        'preparatorias' => Preparatoria::class,
        'carreras'      => Carrera::class,
        'modalidades'   => Modalidad::class,
    ];

    /**
     * Slug de catálogo => columna donde se guarda su FK en solicitudes/prospectos.
     */
    private const COLUMNA_EN_REGISTROS = [
        'genero'        => 'genero_id',
        'preparatorias' => 'preparatoria_id',
        'carreras'      => 'carrera_id',
        'modalidades'   => 'modalidad_id',
    ];

    public function store(Request $request, string $catalogo)
    {
        $modelo = $this->modelo($catalogo);
        $tabla = (new $modelo())->getTable();

        $request->validate([
            'nombre' => [
                'required', 'string', 'max:255',
                Rule::unique($tabla, 'nombre')->where(fn ($query) => $query->whereNull('deleted_at')),
            ],
        ], [
            'nombre.unique' => 'Esa opción ya existe en el catálogo "' . $catalogo . '".',
        ]);

        $modelo::create(['nombre' => $request->nombre]);

        return redirect()->route('catalogs')->with('success', 'Opción agregada correctamente.');
    }

    public function update(Request $request, string $catalogo, int $opcion)
    {
        $modelo = $this->modelo($catalogo);
        $registro = $modelo::findOrFail($opcion);
        $tabla = $registro->getTable();

        $request->validate([
            'nombre' => [
                'required', 'string', 'max:255',
                Rule::unique($tabla, 'nombre')
                    ->where(fn ($query) => $query->whereNull('deleted_at'))
                    ->ignore($registro->id),
            ],
        ], [
            'nombre.unique' => 'Esa opción ya existe en este catálogo.',
        ]);

        $registro->update(['nombre' => $request->nombre]);

        return redirect()->route('catalogs')->with('success', 'Opción actualizada correctamente.');
    }

    public function destroy(string $catalogo, int $opcion)
    {
        $modelo = $this->modelo($catalogo);
        $registro = $modelo::findOrFail($opcion);

        if ($this->opcionEnUso($catalogo, $registro->id)) {
            // Tiene registros históricos que la usan: se conserva (SoftDelete) para no romperlos.
            $registro->delete();
            return redirect()->route('catalogs')
                ->with('success', 'Opción eliminada. Se conserva en los registros que ya la usan.');
        }

        // Nunca fue usada: no hay nada que preservar, se borra definitivamente.
        $registro->forceDelete();

        return redirect()->route('catalogs')->with('success', 'Opción eliminada definitivamente.');
    }

    public function sincronizarModalidades(Request $request, string $catalogo, int $opcion)
    {
        if ($catalogo !== 'carreras') {
            abort(404);
        }

        $carrera = Carrera::findOrFail($opcion);
        $modalidadIdsValidos = Modalidad::pluck('id')->all();

        $request->validate([
            'modalidades'   => 'nullable|array',
            'modalidades.*' => ['integer', Rule::in($modalidadIdsValidos)],
        ]);

        $carrera->modalidadesDisponibles()->sync($request->modalidades ?? []);

        return redirect()->route('catalogs')->with('success', 'Disponibilidad actualizada para "' . $carrera->nombre . '".');
    }

    private function modelo(string $catalogo): string
    {
        return self::MODELOS[$catalogo] ?? abort(404, 'Catálogo no reconocido.');
    }

    private function opcionEnUso(string $catalogo, int $id): bool
    {
        $columna = self::COLUMNA_EN_REGISTROS[$catalogo] ?? abort(404, 'Catálogo no reconocido.');

        return Solicitudes::where($columna, $id)->exists()
            || Prospecto::where($columna, $id)->exists();
    }
}
