<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * catalogos.nombre => tabla dedicada que lo reemplaza.
     */
    private array $mapa = [
        'genero'        => 'generos',
        'preparatorias' => 'preparatorias',
        'carreras'      => 'carreras',
        'modalidades'   => 'modalidades',
    ];

    /**
     * Run the migrations.
     *
     * Cada paso comprueba el estado real antes de actuar: si esta migración se
     * interrumpe a la mitad (se vio en la práctica: un corte de conexión con
     * MySQL a mitad de un ALTER), puede volver a correrse y termina desde
     * donde se quedó en vez de fallar por "la tabla ya existe" o "la FK ya existe".
     */
    public function up(): void
    {
        foreach ($this->mapa as $tablaNueva) {
            if (!Schema::hasTable($tablaNueva)) {
                Schema::create($tablaNueva, function (Blueprint $table) {
                    $table->id();
                    $table->string('nombre');
                    $table->timestamps();
                    $table->softDeletes();
                });
            }
        }

        // Copiamos cada catalogo_opciones a su tabla nueva preservando el id
        // original: así solicitudes.*_id, prospectos.*_id, carrera_modalidad_disponible
        // y asesor_especialidad siguen apuntando a filas válidas sin reescribir nada.
        // insertOrIgnore: si ya se copió en un intento anterior, no falla por duplicado.
        if (Schema::hasTable('catalogos') && Schema::hasTable('catalogo_opciones')) {
            foreach ($this->mapa as $catalogoNombre => $tablaNueva) {
                $catalogo = DB::table('catalogos')->where('nombre', $catalogoNombre)->first();
                if (!$catalogo) {
                    continue;
                }

                $filas = DB::table('catalogo_opciones')
                    ->where('catalogo_id', $catalogo->id)
                    ->get(['id', 'nombre', 'created_at', 'updated_at', 'deleted_at']);

                $maxId = 0;
                foreach ($filas as $fila) {
                    DB::table($tablaNueva)->insertOrIgnore([
                        'id'         => $fila->id,
                        'nombre'     => $fila->nombre,
                        'created_at' => $fila->created_at,
                        'updated_at' => $fila->updated_at,
                        'deleted_at' => $fila->deleted_at,
                    ]);
                    $maxId = max($maxId, $fila->id);
                }

                if ($maxId > 0) {
                    DB::statement("ALTER TABLE `{$tablaNueva}` AUTO_INCREMENT = " . ($maxId + 1));
                }
            }
        }

        // Repuntamos las FK de solicitudes/prospectos hacia las tablas nuevas.
        foreach (['solicitudes', 'prospectos'] as $tabla) {
            $this->repuntarForeignKey($tabla, 'genero_id', 'generos', 'restrict');
            $this->repuntarForeignKey($tabla, 'carrera_id', 'carreras', 'restrict');
            $this->repuntarForeignKey($tabla, 'preparatoria_id', 'preparatorias', 'restrict');
            $this->repuntarForeignKey($tabla, 'modalidad_id', 'modalidades', 'restrict');
        }

        // Repuntamos carrera_modalidad_disponible (carrera <-> modalidad).
        // Los nombres de columna (carrera_opcion_id / modalidad_opcion_id) se
        // conservan tal cual para no tener que tocar más código del necesario;
        // ahora referencian carreras/modalidades en vez de catalogo_opciones.
        $this->repuntarForeignKey('carrera_modalidad_disponible', 'carrera_opcion_id', 'carreras', 'cascade');
        $this->repuntarForeignKey('carrera_modalidad_disponible', 'modalidad_opcion_id', 'modalidades', 'cascade');

        // Repuntamos asesor_especialidad (asesor <-> carrera).
        $this->repuntarForeignKey('asesor_especialidad', 'carrera_opcion_id', 'carreras', 'cascade');

        // catalogo_opciones depende de catalogos (catalogo_id): se elimina primero.
        Schema::dropIfExists('catalogo_opciones');
        Schema::dropIfExists('catalogos');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('catalogos')) {
            Schema::create('catalogos', function (Blueprint $table) {
                $table->id();
                $table->string('nombre');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('catalogo_opciones')) {
            Schema::create('catalogo_opciones', function (Blueprint $table) {
                $table->id();
                $table->foreignId('catalogo_id')->constrained('catalogos')->onDelete('restrict');
                $table->string('nombre');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        $maxOpcionId = 0;

        foreach ($this->mapa as $catalogoNombre => $tablaNueva) {
            if (!Schema::hasTable($tablaNueva)) {
                continue;
            }

            $catalogo = DB::table('catalogos')->where('nombre', $catalogoNombre)->first();
            $catalogoId = $catalogo->id ?? DB::table('catalogos')->insertGetId([
                'nombre'     => $catalogoNombre,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $filas = DB::table($tablaNueva)->get(['id', 'nombre', 'created_at', 'updated_at', 'deleted_at']);

            foreach ($filas as $fila) {
                DB::table('catalogo_opciones')->insertOrIgnore([
                    'id'          => $fila->id,
                    'catalogo_id' => $catalogoId,
                    'nombre'      => $fila->nombre,
                    'created_at'  => $fila->created_at,
                    'updated_at'  => $fila->updated_at,
                    'deleted_at'  => $fila->deleted_at,
                ]);
                $maxOpcionId = max($maxOpcionId, $fila->id);
            }
        }

        if ($maxOpcionId > 0) {
            DB::statement('ALTER TABLE `catalogo_opciones` AUTO_INCREMENT = ' . ($maxOpcionId + 1));
        }

        foreach (['solicitudes', 'prospectos'] as $tabla) {
            $this->repuntarForeignKey($tabla, 'genero_id', 'catalogo_opciones', 'restrict');
            $this->repuntarForeignKey($tabla, 'carrera_id', 'catalogo_opciones', 'restrict');
            $this->repuntarForeignKey($tabla, 'preparatoria_id', 'catalogo_opciones', 'restrict');
            $this->repuntarForeignKey($tabla, 'modalidad_id', 'catalogo_opciones', 'restrict');
        }

        $this->repuntarForeignKey('carrera_modalidad_disponible', 'carrera_opcion_id', 'catalogo_opciones', 'cascade');
        $this->repuntarForeignKey('carrera_modalidad_disponible', 'modalidad_opcion_id', 'catalogo_opciones', 'cascade');
        $this->repuntarForeignKey('asesor_especialidad', 'carrera_opcion_id', 'catalogo_opciones', 'cascade');

        foreach (array_reverse($this->mapa) as $tablaNueva) {
            Schema::dropIfExists($tablaNueva);
        }
    }

    /**
     * Deja la columna $tabla.$columna apuntando (FK) a $tablaDestino.id.
     * Comprueba el estado real en information_schema antes de actuar, para que
     * sea seguro volver a llamarla sin importar en qué punto se haya quedado
     * un intento anterior de esta migración.
     */
    private function repuntarForeignKey(string $tabla, string $columna, string $tablaDestino, string $onDelete): void
    {
        $actual = DB::selectOne(
            "SELECT REFERENCED_TABLE_NAME AS tabla
             FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND COLUMN_NAME = ?
               AND REFERENCED_TABLE_NAME IS NOT NULL",
            [$tabla, $columna]
        );

        if ($actual && $actual->tabla === $tablaDestino) {
            return; // ya apunta a donde debe, nada que hacer
        }

        if ($actual) {
            Schema::table($tabla, fn (Blueprint $table) => $table->dropForeign([$columna]));
        }

        Schema::table($tabla, function (Blueprint $table) use ($columna, $tablaDestino, $onDelete) {
            $table->foreign($columna)->references('id')->on($tablaDestino)->onDelete($onDelete);
        });
    }
};
