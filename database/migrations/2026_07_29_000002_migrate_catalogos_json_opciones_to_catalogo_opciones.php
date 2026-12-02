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
        $catalogos = DB::table('catalogos')->get();

        foreach ($catalogos as $catalogo) {
            $opciones = json_decode($catalogo->opciones ?? '[]', true) ?: [];

            foreach ($opciones as $opcion) {
                $nombre = trim((string) $opcion);
                if ($nombre === '') {
                    continue;
                }

                DB::table('catalogo_opciones')->insert([
                    'catalogo_id' => $catalogo->id,
                    'nombre'      => $nombre,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }

        // La tabla catalogo_opciones ya es la fuente de verdad; el blob JSON
        // se elimina para no dejar dos representaciones que puedan desincronizarse.
        Schema::table('catalogos', function (Blueprint $table) {
            $table->dropColumn('opciones');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('catalogos', function (Blueprint $table) {
            $table->json('opciones')->nullable();
        });

        $catalogos = DB::table('catalogos')->get();

        foreach ($catalogos as $catalogo) {
            $opciones = DB::table('catalogo_opciones')
                ->where('catalogo_id', $catalogo->id)
                ->pluck('nombre')
                ->all();

            DB::table('catalogos')
                ->where('id', $catalogo->id)
                ->update(['opciones' => json_encode($opciones)]);
        }

        DB::table('catalogo_opciones')->truncate();
    }
};
