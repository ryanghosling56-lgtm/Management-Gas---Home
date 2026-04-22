<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;



class User extends Authenticatable
{


    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];


    # Fungsi untuk memeriksa apakah pengguna memiliki peran admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    # Fungsi untuk memeriksa apakah pengguna memiliki peran kasir
    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }


}
