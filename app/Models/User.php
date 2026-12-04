<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    
    use HasApiTokens, HasFactory, Notifiable;

    // Kolom yang boleh diisi melalui mass assignment
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
    ];

    // Data yang tidak boleh ditampilkan secara langsung
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Konversi tipe data
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relasi: User memiliki banyak Orders
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Relasi: User/Admin memiliki banyak histori perubahan status
    public function changedOrderStatusHistories(): HasMany
    {
        return $this->hasMany(
            OrderStatusHistory::class,
            'changed_by'
        );
    }
}
