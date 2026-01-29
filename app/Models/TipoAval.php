<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoAval extends Model
{
    use HasFactory;
     protected $table = 'tipo_avales';

    protected $fillable = ['nombre'];
}
