<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialAval extends Model
{
    use HasFactory;

    protected $table = 'historial_avales';

    protected $fillable = ['aval_id', 'estado_id', 'observaciones', 'usuario_id'];

    public function aval()
    {
        return $this->belongsTo(Aval::class);
    }

    public function estado()
    {
        return $this->belongsTo(EstadoAval::class, 'estado_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
