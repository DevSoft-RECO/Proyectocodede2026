<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProyectoEtapa extends Model
{
    use HasFactory;

    protected $table = 'proyecto_etapa';

    protected $fillable = [
        'proyecto_id',
        'catalogo_etapa_id',
        'estado_id',
        'observacion',
        'usuario_id',
        'fecha_modificacion',
    ];
       public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con proyecto
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }

    // Relación con etapa maestra
    public function catalogoEtapa()
    {
        return $this->belongsTo(CatalogoEtapa::class, 'catalogo_etapa_id');
    }

    // Relación con estado
    public function estado()
    {
        return $this->belongsTo(EstadoEtapa::class, 'estado_id');
    }
 

    // Relación con historial
    public function historial()
    {
        return $this->hasMany(HistorialEtapa::class, 'proyecto_etapa_id');
    }
}
