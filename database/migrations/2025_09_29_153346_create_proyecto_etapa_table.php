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
        Schema::create('proyecto_etapa', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->foreignId('proyecto_id')->constrained()->onDelete('cascade');
            $table->foreignId('catalogo_etapa_id')->constrained()->onDelete('cascade');
            $table->foreignId('estado_id')->constrained('estado_etapas')->onDelete('restrict');
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();

            // Datos adicionales
            $table->text('observacion')->nullable();
            $table->timestamp('fecha_modificacion')->nullable();
            $table->timestamps();

            // Evitar duplicados de etapa en el mismo proyecto
            $table->unique(['proyecto_id', 'catalogo_etapa_id']);

            // Índices para optimizar consultas
            $table->index('proyecto_id');         // filtrar todas las etapas de un proyecto
            $table->index('catalogo_etapa_id');   // filtrar por etapa global
            $table->index('usuario_id');          // filtrar cambios por usuario
            $table->index('estado_id');           // filtrar por estado actual
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyecto_etapa');
    }
};
