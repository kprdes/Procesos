<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'nombre',
        'tipo',
        'capacidad',
        'estado',
        'bateria',
        'ubicacion'
    ];

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}
