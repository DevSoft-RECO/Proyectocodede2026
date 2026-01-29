<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EtapaProyecto extends Model
{
    use HasFactory;

    protected $table = 'etapas';

    protected $fillable = [
        'proyecto_id',
        'numero_etapa',
        'estado_id',
        'observacion',
        'usuario_id',
        'fecha_modificacion',
    ];

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function estadoEtapa()
    {
        return $this->belongsTo(EstadoEtapa::class, 'estado_id');
    }
}
