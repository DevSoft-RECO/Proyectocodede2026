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
        Schema::create('tipo_avals', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ejemplo: MARN, EDUCACION, SALUD, etc.
            $table->timestamps();
        });

                // Insertando los 4 estados por defecto
        DB::table('tipo_avals')->insert([
            ['nombre' => 'EDUCACIÓN'],
            ['nombre' => 'SALUD'],
            ['nombre' => 'CIV'],
            ['nombre' => 'MARN'],
            ['nombre' => 'CONRED'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_avals');
    }
};
