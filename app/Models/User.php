<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // AÑADIDO: Campo 'role'
        'phone', // AÑADIDO: Campo 'phone'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    // ========================================================
    // MÉTODOS Y RELACIONES AÑADIDAS PARA LA LÓGICA DE NEGOCIO
    // ========================================================

    /**
     * Relación uno a muchos: un usuario puede tener muchas solicitudes (requests).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function requests()
    {
        // NOTA: Asume que tienes un modelo llamado "Request"
        return $this->hasMany(Request::class);
    }

    /**
     * Verifica si el usuario tiene el rol de 'admin'.
     *
     * @return bool
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Verifica si el usuario tiene el rol de 'operario'.
     *
     * @return bool
     */
    public function isOperario()
    {
        return $this->role === 'operario';
    }

    /**
     * Verifica si el usuario tiene el rol de 'usuario'.
     *
     * @return bool
     */
    public function isUsuario()
    {
        return $this->role === 'usuario';
    }
}