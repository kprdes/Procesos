<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogEntry extends Model
{
    protected $fillable = [
        'request_id',
        'evento',
        'descripcion',
        'fecha'
    ];

    protected $casts = [
        'fecha' => 'datetime'
    ];

    public function request()
    {
        return $this->belongsTo(RequestModel::class, 'request_id');
    }
}
