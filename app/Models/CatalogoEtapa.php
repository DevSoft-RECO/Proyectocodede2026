<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogoEtapa extends Model
{
        use HasFactory;

    protected $table = 'catalogo_etapas';

    protected $fillable = [
        'nombre',
        'orden',
        'descripcion',
    ];
}
