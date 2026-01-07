<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apartamento extends Model
{
    protected $fillable = ['numero', 'torre_id'];

    public function torre()
    {
        return $this->belongsTo(Torre::class);
    }

    public function residentes()
    {
        return $this->hasMany(Residente::class);
    }

    public function visitantes()
    {
        return $this->hasMany(Visitante::class);
    }
}

