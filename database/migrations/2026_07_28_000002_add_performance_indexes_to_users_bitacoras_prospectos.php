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
        Schema::table('users', function (Blueprint $table) {
            $table->index(['rol', 'status'], 'users_rol_status_index');
        });

        Schema::table('bitacoras', function (Blueprint $table) {
            $table->index(['prospecto_id', 'created_at'], 'bitacoras_prospecto_id_created_at_index');
        });

        Schema::table('prospectos', function (Blueprint $table) {
            $table->index('status', 'prospectos_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_rol_status_index');
        });

        Schema::table('bitacoras', function (Blueprint $table) {
            $table->index('prospecto_id', 'bitacoras_prospecto_id_index');
            $table->dropIndex('bitacoras_prospecto_id_created_at_index');
        });

        Schema::table('prospectos', function (Blueprint $table) {
            $table->dropIndex('prospectos_status_index');
        });
    }
};
