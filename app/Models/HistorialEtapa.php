<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialEtapa extends Model
{
    use HasFactory;

    protected $table = 'historial_etapas';

    protected $fillable = [
        'proyecto_etapa_id',
        'usuario_id',
        'accion',
        'cambios',
    ];

    protected $casts = [
        'cambios' => 'array',
    ];

    public function proyectoEtapa()
    {
        return $this->belongsTo(ProyectoEtapa::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }
}
