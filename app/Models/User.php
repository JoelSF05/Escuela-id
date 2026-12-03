<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'usuarios';

    protected $fillable = [
        'nombres',
        'apellidos',
        'email',
        'celular',
        'password',
        'rol',
        'participacion',
        'avatar',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    public function getNameAttribute(): string
    {
        return trim($this->nombres.' '.$this->apellidos);
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
