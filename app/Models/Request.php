<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    protected $fillable = [
        'user_id',
        'origen',
        'destino',
        'peso',
        'dimensiones',
        'tipo',
        'estado',
        'horario',
        'qr_code_path',
        'pin_respaldo'
    ];

    protected $casts = [
        'horario' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignment()
    {
        return $this->hasOne(Assignment::class);
    }

    public function logs()
    {
        return $this->hasMany(LogEntry::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }
    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }
}
