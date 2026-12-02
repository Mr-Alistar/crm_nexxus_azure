<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $catalogoId = DB::table('catalogos')->insertGetId([
            'nombre' => 'modalidades',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $modalidadIds = [];
        foreach (['Escolarizada', 'Mixta', 'PEESAD'] as $nombre) {
            $modalidadIds[] = DB::table('catalogo_opciones')->insertGetId([
                'catalogo_id' => $catalogoId,
                'nombre' => $nombre,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Bridge de despliegue: todas las carreras existentes quedan disponibles en
        // las 3 modalidades por defecto para no romper /form el día del deploy.
        // El admin afina esto desde el panel de disponibilidad en /catalogs.
        $carreraIds = DB::table('catalogo_opciones')
            ->join('catalogos', 'catalogos.id', '=', 'catalogo_opciones.catalogo_id')
            ->where('catalogos.nombre', 'carreras')
            ->pluck('catalogo_opciones.id');

        $filas = [];
        foreach ($carreraIds as $carreraId) {
            foreach ($modalidadIds as $modalidadId) {
                $filas[] = [
                    'carrera_opcion_id' => $carreraId,
                    'modalidad_opcion_id' => $modalidadId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        if ($filas) {
            DB::table('carrera_modalidad_disponible')->insert($filas);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $catalogo = DB::table('catalogos')->where('nombre', 'modalidades')->first();
        if (!$catalogo) {
            return;
        }
        $modalidadIds = DB::table('catalogo_opciones')->where('catalogo_id', $catalogo->id)->pluck('id');

        // Antes de borrar las modalidades hay que soltar las referencias que les
        // apuntan (FK con ON DELETE RESTRICT), si no el rollback falla cuando ya
        // existen solicitudes/prospectos sembrados.
        if (Schema::hasColumn('solicitudes', 'modalidad_id')) {
            DB::table('solicitudes')->whereIn('modalidad_id', $modalidadIds)->update(['modalidad_id' => null]);
        }
        if (Schema::hasColumn('prospectos', 'modalidad_id')) {
            DB::table('prospectos')->whereIn('modalidad_id', $modalidadIds)->update(['modalidad_id' => null]);
        }

        DB::table('carrera_modalidad_disponible')->whereIn('modalidad_opcion_id', $modalidadIds)->delete();
        DB::table('catalogo_opciones')->whereIn('id', $modalidadIds)->delete();
        DB::table('catalogos')->where('id', $catalogo->id)->delete();
    }
};
