<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nik',
        'name',
        'email',
        'password',
        'role',
        'alamat',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function surats()
    {
        return $this->hasMany(Surat::class);
    }
}
