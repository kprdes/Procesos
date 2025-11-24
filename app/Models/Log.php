<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $fillable = ['request_id', 'descripcion', 'fecha'];

    public function request()
    {
        return $this->belongsTo(Request::class);
    }
}
