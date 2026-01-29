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
        Schema::create('estado_avales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // Insertando los 4 estados por defecto
        DB::table('estado_avales')->insert([
            ['nombre' => 'No Aparece'],
            ['nombre' => 'No Ingresado'],
            ['nombre' => 'Analisis'],
            ['nombre' => 'Corrigiendo'],
            ['nombre' => 'Si'],
        ]);
    }

    public function down(): void {
        Schema::dropIfExists('estado_avales');
    }
};
