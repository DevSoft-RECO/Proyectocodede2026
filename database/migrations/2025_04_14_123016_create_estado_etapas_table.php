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
        Schema::create('estado_etapas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique(); // Ej: Corregir, Falta Documentos, Aprobado
            $table->timestamps();
        });

        // Insertar los 3 estados por defecto
        DB::table('estado_etapas')->insert([
            ['nombre' => 'Corregir'],
            ['nombre' => 'Faltan Documentos'],
            ['nombre' => 'Aprobado'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estado_etapas');
    }
};
