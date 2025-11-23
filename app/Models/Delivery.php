<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = [
        'request_id',
        'entregado',
        'metodo',
        'timestamp',
        'foto_entrega'
    ];

    protected $casts = [
        'entregado' => 'boolean',
        'timestamp' => 'datetime'
    ];

    public function request()
    {
        return $this->belongsTo(Request::class);
    }
}
