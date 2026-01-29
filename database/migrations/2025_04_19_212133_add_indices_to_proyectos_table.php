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
        Schema::table('proyectos', function (Blueprint $table) {
            $table->index('titulo');
            $table->index('anio');
            $table->index('fondo_id');      // por si lo usas para filtrar
            $table->index('municipio_id');  // útil si también filtras por municipio
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proyectos', function (Blueprint $table) {
            $table->dropIndex(['titulo']);
            $table->dropIndex(['anio']);
            $table->dropIndex(['fondo_id']);
            $table->dropIndex(['municipio_id']);
        });
    }
};
