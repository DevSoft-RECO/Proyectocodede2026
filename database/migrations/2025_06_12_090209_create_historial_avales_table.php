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
        Schema::create('historial_avales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aval_id')->constrained('avales')->onDelete('cascade');
            $table->foreignId('estado_id')->constrained('estado_avales');
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('usuario_id')->nullable(); // Quién hizo el cambio
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('historial_avales');
    }
};
