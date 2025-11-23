<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'request_id',
        'vehicle_id',
        'fecha_asignacion'
    ];

    protected $casts = [
        'fecha_asignacion' => 'datetime'
    ];

    public function request()
    {
        return $this->belongsTo(Request::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
