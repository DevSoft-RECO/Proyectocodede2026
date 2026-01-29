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
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_expediente')->unique();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->foreignId('municipio_id')->constrained()->onDelete('cascade');
            $table->foreignId('fondo_id')->constrained()->onDelete('cascade');
            $table->year('anio');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
