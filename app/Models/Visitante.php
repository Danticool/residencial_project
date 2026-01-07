<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitante extends Model
{
    protected $fillable = ['nombre', 'cedula', 'fecha_ingreso', 'fecha_salida', 'apartamento_id'];

    public function apartamento()
    {
        return $this->belongsTo(Apartamento::class);
    }
}

