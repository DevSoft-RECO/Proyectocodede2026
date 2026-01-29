<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('avales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->onDelete('cascade');
            $table->tinyInteger('tipo_aval'); // 1 a 5
            $table->foreignId('estado_id')->constrained('estado_avales');
            $table->text('observaciones')->nullable();
            $table->string('archivo')->nullable(); // Ruta archivo adjunto futuro
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('avales');
    }
};
