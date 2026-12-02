<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospectos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido1');
            $table->string('apellido2')->nullable();
            $table->string('genero');
            $table->string('email')->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('tel_referencia', 20)->nullable();
            $table->string('tipo_zona');
            $table->string('carrera');
            $table->string('preparatoria');
            $table->string('medio_enterado');
            $table->string('status')->default('sin-contacto');
            $table->unsignedBigInteger('id_asesor'); // O foreignId('asesor')
            $table->foreign('id_asesor')->references('id')->on('users')->onDelete('restrict');
            $table->text('nota')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prospectos');
    }
};
