<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoEtapa extends Model
{
    protected $table = 'estado_etapas'; // explícito, aunque Laravel lo deduce bien
    protected $fillable = ['nombre']; // para asignación masiva si lo usas
}
