<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (['solicitudes', 'prospectos'] as $tabla) {
            Schema::table($tabla, function (Blueprint $table) {
                $table->foreignId('modalidad_id')->nullable()->after('carrera_id')
                    ->constrained('catalogo_opciones')->onDelete('restrict');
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
                $table->dropForeign(['modalidad_id']);
                $table->dropColumn('modalidad_id');
            });
        }
    }
};
