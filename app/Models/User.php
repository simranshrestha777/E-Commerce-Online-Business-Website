<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'profile_image',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Correct way to cast
    protected $casts = [
        'email_verified_at' => 'datetime',
       // 'password' => 'hashed', // optional, remove if you use bcrypt manually
    ];
}
