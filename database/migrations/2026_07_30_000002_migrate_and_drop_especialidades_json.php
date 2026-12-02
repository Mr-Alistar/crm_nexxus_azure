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
        $carreraMap = DB::table('catalogo_opciones')
            ->join('catalogos', 'catalogos.id', '=', 'catalogo_opciones.catalogo_id')
            ->where('catalogos.nombre', 'carreras')
            ->select('catalogo_opciones.id', 'catalogo_opciones.nombre')
            ->get()
            ->mapWithKeys(fn ($r) => [strtolower(trim($r->nombre)) => $r->id])
            ->all();

        // Sinónimos confirmados: texto histórico -> nombre oficial del catálogo
        $sinonimos = [
            'ingeniería mecatrónica' => 'ingeniería en mecatrónica',
            'licenciatura en negocios y mercadotecnia' => 'licenciatura en innovación de negocios y mercadotecnia',
        ];

        $asesores = DB::table('users')->where('rol', 'asesor')->whereNotNull('especialidades')->get(['id', 'especialidades']);

        $filas = [];
        foreach ($asesores as $asesor) {
            $especialidades = json_decode($asesor->especialidades ?? '[]', true) ?: [];
            foreach ($especialidades as $texto) {
                $key = strtolower(trim((string) $texto));
                $key = $sinonimos[$key] ?? $key;
                $carreraId = $carreraMap[$key] ?? null;
                if ($carreraId) {
                    $filas[] = [
                        'user_id' => $asesor->id,
                        'carrera_opcion_id' => $carreraId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        if ($filas) {
            DB::table('asesor_especialidad')->insertOrIgnore($filas);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('especialidades');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->json('especialidades')->nullable()->after('status');
        });

        $asesores = DB::table('asesor_especialidad')
            ->join('catalogo_opciones', 'catalogo_opciones.id', '=', 'asesor_especialidad.carrera_opcion_id')
            ->select('asesor_especialidad.user_id', 'catalogo_opciones.nombre')
            ->get()
            ->groupBy('user_id');

        foreach ($asesores as $userId => $filas) {
            DB::table('users')->where('id', $userId)->update([
                'especialidades' => json_encode($filas->pluck('nombre')->values()),
            ]);
        }

        DB::table('asesor_especialidad')->delete();
    }
};
