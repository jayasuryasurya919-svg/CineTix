<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Venue Model
 * 
 * Represents venues/locations where events are held.
 */
class Venue extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'venues';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'nama',
        'kota',
        'alamat',
        'latitude',
        'longitude',
        'is_active',
        'admin_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'is_active' => 'boolean',
    ];

    /**
     * Get the studios associated with this venue.
     *
     * @return HasMany
     */
    public function studios(): HasMany
    {
        return $this->hasMany(Studio::class, 'venue_id');
    }

    public function admin()
    {
        return $this->belongsTo(\App\Models\Admin::class);
    }

    /**
     * Scope a query to only include active venues.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to filter by city.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $kota
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInCity($query, string $kota)
    {
        return $query->where('kota', $kota);
    }
}
