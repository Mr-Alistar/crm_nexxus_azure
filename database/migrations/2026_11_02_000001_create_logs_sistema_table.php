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
        Schema::create('logs_sistema', function (Blueprint $table) {
            $table->id();

            // Quién realizó la acción. Null para acciones anónimas (ej. el
            // formulario público de solicitudes). Si el usuario se elimina,
            // el log conserva el registro con user_id = null.
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('accion');          // identificador corto (nombre de ruta o metodo)
            $table->text('descripcion');       // texto legible en español
            $table->string('modelo')->nullable();     // entidad afectada (ej. Prospecto)
            $table->unsignedBigInteger('modelo_id')->nullable(); // id de la entidad
            $table->string('metodo', 10)->nullable(); // POST / PUT / DELETE
            $table->string('ruta')->nullable();       // URI de la acción
            $table->string('ip', 45)->nullable();     // IPv4/IPv6

            $table->timestamps();

            $table->index('user_id');
            $table->index('accion');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logs_sistema');
    }
};
