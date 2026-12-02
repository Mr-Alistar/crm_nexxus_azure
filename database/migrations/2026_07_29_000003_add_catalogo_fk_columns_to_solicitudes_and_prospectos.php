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
                $table->foreignId('genero_id')->nullable()->after('genero')
                    ->constrained('catalogo_opciones')->onDelete('restrict');
                $table->foreignId('carrera_id')->nullable()->after('carrera')
                    ->constrained('catalogo_opciones')->onDelete('restrict');
                $table->foreignId('preparatoria_id')->nullable()->after('preparatoria')
                    ->constrained('catalogo_opciones')->onDelete('restrict');
                $table->string('preparatoria_otro')->nullable()->after('preparatoria_id');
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
                $table->dropForeign(['genero_id']);
                $table->dropForeign(['carrera_id']);
                $table->dropForeign(['preparatoria_id']);
                $table->dropColumn(['genero_id', 'carrera_id', 'preparatoria_id', 'preparatoria_otro']);
            });
        }
    }
};
