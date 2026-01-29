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
        Schema::create('catalogo_etapas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');       // Nombre de la etapa
            $table->unsignedTinyInteger('orden'); // Orden de la etapa
            $table->text('descripcion')->nullable();
            $table->timestamps();

            $table->unique('orden'); // Evita duplicar el número de etapa
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalogo_etapas');
    }
};
