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
        Schema::table('prospectos', function (Blueprint $table) {
            $table->dropForeign(['id_asesor']);
            $table->foreign('id_asesor')->references('id')->on('users')->onDelete('restrict');
        });

        Schema::table('bitacoras', function (Blueprint $table) {
            $table->dropForeign(['prospecto_id']);
            $table->dropForeign(['asesor_id']);
            $table->foreign('prospecto_id')->references('id')->on('prospectos')->onDelete('restrict');
            $table->foreign('asesor_id')->references('id')->on('users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prospectos', function (Blueprint $table) {
            $table->dropForeign(['id_asesor']);
            $table->foreign('id_asesor')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::table('bitacoras', function (Blueprint $table) {
            $table->dropForeign(['prospecto_id']);
            $table->dropForeign(['asesor_id']);
            $table->foreign('prospecto_id')->references('id')->on('prospectos')->onDelete('cascade');
            $table->foreign('asesor_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
