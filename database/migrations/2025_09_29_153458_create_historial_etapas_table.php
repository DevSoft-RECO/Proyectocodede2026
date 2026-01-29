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
        Schema::create('historial_etapas', function (Blueprint $table) {
            $table->id();
            // Relación con la etapa del proyecto
            $table->foreignId('proyecto_etapa_id')
                ->constrained('proyecto_etapa')
                ->onDelete('cascade');

            // Usuario que realizó el cambio
            $table->foreignId('usuario_id')
                ->constrained('users')
                ->onDelete('cascade');

            // Acción realizada
            $table->string('accion'); // Ej: "Cambio de estado", "Agregó observación"

            // Cambios realizados (JSON para flexibilidad)
            $table->json('cambios')->nullable(); // {"estado":"Pendiente → Aprobado","observacion":"Se corrigió"}

            // Timestamps
            $table->timestamps();

            // Índices para optimizar consultas
            $table->index('proyecto_etapa_id'); // filtrar historial por etapa
            $table->index('usuario_id');        // filtrar historial por usuario
            $table->index('created_at');        // ordenar timeline por fecha
            $table->index(['proyecto_etapa_id', 'created_at']); // consultas de historial por proyecto_etapa ordenadas
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_etapas');
    }
};
