<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Residente extends Model
{
    protected $fillable = ['nombre', 'cedula', 'celular', 'apartamento_id'];

    public function apartamento()
    {
        return $this->belongsTo(Apartamento::class);
    }
}

