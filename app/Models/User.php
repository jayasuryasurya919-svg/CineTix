<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model
 * 
 * Represents users in the ticketing system.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<string>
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

    /**
     * Backward-compatible alias for older views that still expect "nama".
     */
    public function getNamaAttribute(): ?string
    {
        return $this->name;
    }

    /**
     * Get the bookings associated with this user.
     *
     * @return HasMany
     */
    public function pemesanans(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }

    public function routeNotificationForMail(): ?string
    {
        return $this->email;
    }
}
