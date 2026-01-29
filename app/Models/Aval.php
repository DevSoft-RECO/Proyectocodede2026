<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aval extends Model
{
        use HasFactory;

    protected $table = 'avales';

    protected $fillable = ['proyecto_id', 'tipo_aval', 'estado_id', 'observaciones', 'archivo'];
    

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }


    public function estadoAval()
{
    return $this->belongsTo(EstadoAval::class, 'estado_id');
}



// App\Models\Aval.php
public function tipoAval()
{
    return $this->belongsTo(TipoAval::class, 'tipo_aval');
}



}
