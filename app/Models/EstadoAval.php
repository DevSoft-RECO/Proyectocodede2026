<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoAval extends Model
{
    use HasFactory;

    protected $table = 'estado_avales';

    protected $fillable = ['nombre'];

    public function avales()
    {
        return $this->hasMany(Aval::class, 'estado_id');
    }
}
