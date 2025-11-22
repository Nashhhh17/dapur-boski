<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    /**
     * Daftar kolom yang boleh diisi ke database.
     * Harus sama persis dengan nama kolom di Migration/Database.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',    // Kita pakai 'role' (isinya: admin / user)
        'phone',   // Kita pakai 'phone'
        'address', 
        'avatar',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Fungsi otomatis saat User baru dibuat.
     */
    protected static function boot()
    {
        parent::boot();

        self::creating(function ($model) {
            // Set Default Role jadi 'user' (Pelanggan) jika kosong
            if (empty($model->role)) {
                $model->role = 'user';
            }

        });
    }
}