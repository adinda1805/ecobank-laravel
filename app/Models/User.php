<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'no_hp', 'alamat', 'saldo', 'poin'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function setoran()
    {
        return $this->hasMany(TransaksiSetor::class, 'user_id');
    }

    public function penarikan()
    {
        return $this->hasMany(TransaksiTarik::class, 'user_id');
    }
}