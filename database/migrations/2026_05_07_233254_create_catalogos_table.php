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
    Schema::create('catalogos', function (Blueprint $table) {
     $table->id();
     $table->string('nombre'); // "genero", "preparatorias"
     $table->json('opciones');  // ["Hombre", "Mujer"] o ["CBTIS", "Eva Sámano"]
     $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalogos');
    }
};
