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
        Schema::create('carrera_modalidad_disponible', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrera_opcion_id')->constrained('catalogo_opciones')->onDelete('cascade');
            $table->foreignId('modalidad_opcion_id')->constrained('catalogo_opciones')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['carrera_opcion_id', 'modalidad_opcion_id'], 'carrera_modalidad_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carrera_modalidad_disponible');
    }
};
