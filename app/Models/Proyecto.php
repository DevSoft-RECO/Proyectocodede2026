<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $fillable = [
        'numero_expediente',
        'titulo',
        'descripcion',
        'municipio_id',
        'fondo_id',
        'anio',
    ];

    public function municipio()
    {
        return $this->belongsTo(Municipio::class);
    }

    public function fondo()
    {
        return $this->belongsTo(Fondo::class);
    }

    public function etapas()
    {
        return $this->hasMany(ProyectoEtapa::class, 'proyecto_id')
                    ->with(['catalogoEtapa', 'estado', 'usuario']);
    }
        public function avales()
    {
        return $this->hasMany(Aval::class);
    }



}
