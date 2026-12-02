<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $buildMap = function (string $catalogoNombre) {
            return DB::table('catalogo_opciones')
                ->join('catalogos', 'catalogos.id', '=', 'catalogo_opciones.catalogo_id')
                ->where('catalogos.nombre', $catalogoNombre)
                ->select('catalogo_opciones.id', 'catalogo_opciones.nombre')
                ->get()
                ->mapWithKeys(fn ($r) => [strtolower(trim($r->nombre)) => $r->id])
                ->all();
        };

        $generoMap = $buildMap('genero');
        $carreraMap = $buildMap('carreras');
        $prepaMap = $buildMap('preparatorias');

        // Normalización histórica acordada: Masculino/Femenino -> Hombre/Mujer
        $sinonimosGenero = ['masculino' => 'hombre', 'femenino' => 'mujer'];

        foreach (['solicitudes', 'prospectos'] as $tabla) {
            foreach (DB::table($tabla)->select('id', 'genero', 'carrera', 'preparatoria')->get() as $row) {
                $generoKey = strtolower(trim((string) $row->genero));
                $generoKey = $sinonimosGenero[$generoKey] ?? $generoKey;
                $generoId = $generoMap[$generoKey] ?? null;

                $carreraKey = strtolower(trim((string) $row->carrera));
                $carreraId = $carreraMap[$carreraKey] ?? null;

                $prepaKey = strtolower(trim((string) $row->preparatoria));
                $prepaId = $prepaMap[$prepaKey] ?? null;

                DB::table($tabla)->where('id', $row->id)->update([
                    'genero_id'         => $generoId,
                    'carrera_id'        => $carreraId,
                    'preparatoria_id'   => $prepaId,
                    'preparatoria_otro' => $prepaId ? null : $row->preparatoria,
                ]);
            }
        }

        foreach (['solicitudes', 'prospectos'] as $tabla) {
            Schema::table($tabla, function (Blueprint $table) {
                $table->dropColumn(['genero', 'carrera', 'preparatoria']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['solicitudes', 'prospectos'] as $tabla) {
            Schema::table($tabla, function (Blueprint $table) {
                $table->string('genero')->nullable();
                $table->string('carrera')->nullable();
                $table->string('preparatoria')->nullable();
            });
        }

        foreach (['solicitudes', 'prospectos'] as $tabla) {
            $rows = DB::table($tabla)
                ->select('id', 'genero_id', 'carrera_id', 'preparatoria_id', 'preparatoria_otro')
                ->get();

            foreach ($rows as $row) {
                $generoNombre = $row->genero_id
                    ? DB::table('catalogo_opciones')->where('id', $row->genero_id)->value('nombre')
                    : null;
                $carreraNombre = $row->carrera_id
                    ? DB::table('catalogo_opciones')->where('id', $row->carrera_id)->value('nombre')
                    : null;
                $prepaNombre = $row->preparatoria_id
                    ? DB::table('catalogo_opciones')->where('id', $row->preparatoria_id)->value('nombre')
                    : $row->preparatoria_otro;

                DB::table($tabla)->where('id', $row->id)->update([
                    'genero'       => $generoNombre,
                    'carrera'      => $carreraNombre,
                    'preparatoria' => $prepaNombre,
                ]);
            }
        }

        // Nota: este rollback restaura el nombre oficial del catálogo, no el texto
        // histórico exacto (ej. "Masculino" queda como "Hombre" tras un revert) —
        // es un rollback de emergencia, no un revert bit-a-bit.
    }
};
