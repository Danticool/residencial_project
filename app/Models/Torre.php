<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Torre extends Model
{
    protected $fillable = ['nombre'];

    public function apartamentos()
    {
        return $this->hasMany(Apartamento::class);
    }
}

