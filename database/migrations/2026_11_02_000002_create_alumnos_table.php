<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();

            // Prospecto de origen (al marcarlo "inscrito" se genera el alumno).
            // nullOnDelete: si el prospecto se elimina, el alumno queda como registro histórico.
            $table->foreignId('prospecto_id')->nullable()->constrained('prospectos')->nullOnDelete();

            // Matrícula institucional generada automáticamente al inscribir.
            $table->string('matricula', 30)->unique();

            // Datos personales (copiados del prospecto al momento de inscribir).
            $table->string('nombre');
            $table->string('apellido1');
            $table->string('apellido2')->nullable();
            $table->string('email')->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('tel_referencia', 20)->nullable();
            $table->string('tipo_zona')->nullable();

            // Vínculos a catálogos (los catálogos usan SoftDeletes, por eso restrict/sin cascada).
            $table->foreignId('genero_id')->nullable()->constrained('generos')->nullOnDelete();
            $table->foreignId('carrera_id')->nullable()->constrained('carreras')->nullOnDelete();
            $table->foreignId('preparatoria_id')->nullable()->constrained('preparatorias')->nullOnDelete();
            $table->string('preparatoria_otro')->nullable();
            $table->foreignId('modalidad_id')->nullable()->constrained('modalidades')->nullOnDelete();

            // Asesor que dio seguimiento hasta la inscripción.
            $table->foreignId('id_asesor')->nullable()->constrained('users')->nullOnDelete();

            $table->date('fecha_inscripcion');
            $table->text('nota')->nullable();

            $table->timestamps();

            $table->index('carrera_id');
            $table->index('id_asesor');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};
