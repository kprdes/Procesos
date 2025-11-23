<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [
        'request_id',
        'categoria',
        'descripcion',
        'nivel'
    ];

    public function request()
    {
        return $this->belongsTo(Request::class);
    }
}
