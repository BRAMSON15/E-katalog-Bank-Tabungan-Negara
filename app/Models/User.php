<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['username', 'nama_bidang', 'lantai', 'role', 'password'];
    protected $hidden = ['password', 'remember_token'];

    public function permintaans()
    {
        return $this->hasMany(Permintaan::class);
    }

    public function isAdmin(): bool
    {                 
        return $this->role === 'admin';
    }
}
