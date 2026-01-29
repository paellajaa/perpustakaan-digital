<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // WAJIB ADA: Memberitahu Laravel nama tabel kamu adalah 'pengguna'
    protected $table = 'pengguna'; 

    // WAJIB ADA: Primary key kamu namanya 'pengenal' di phpMyAdmin
    protected $primaryKey = 'pengenal'; 

    protected $fillable = [
        'nisn',
        'nama',
        'e-mail',
        'peran',
        'kata sandi',
    ];

    protected $hidden = [
        'kata sandi',
        'remember_token',
    ];

    // Karena kolom password kamu namanya 'kata sandi', Laravel perlu diberi tahu
    public function getAuthPassword()
    {
        return $this->getAttribute('kata sandi');
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'kata sandi' => 'hashed',
        ];
    }
}