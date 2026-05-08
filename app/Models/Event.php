<?php

namespace App\Models;

use App\Support\PublicAsset;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Event Model
 * 
 * Represents events in the ticketing system.
 * Previously named Film for backward compatibility with database table 'events'.
 */
class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'judul',
        'genre',
        'durasi',
        'rating',
        'deskripsi',
        'poster',
        'is_active',
        'admin_id',
        'ticket_primary_color',
        'ticket_secondary_color',
        'ticket_accent_color',
        'ticket_text_color',
        'ticket_template',
        'ticket_logo_url',
        'ticket_custom_css',
        'ticket_footer_text',
        'invitation_password',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'durasi' => 'integer',
        'invitation_password' => 'hashed',
    ];

    /**
     * Get the schedules for the event.
     */
    public function jadwals()
    {
        return $this->hasMany(\App\Models\Jadwal::class);
    }

    /**
     * Get all booking details for the event through schedules.
     */
    public function detailPemesanans()
    {
        return $this->hasManyThrough(\App\Models\DetailPemesanan::class, \App\Models\Jadwal::class);
    }

    /**
     * Get the reviews for the event.
     */
    public function reviews()
    {
        return $this->hasMany(\App\Models\Review::class, 'event_id');
    }

    /**
     * Get the wishlists for the event.
     */
    public function wishlists()
    {
        return $this->hasMany(\App\Models\Wishlist::class, 'event_id');
    }

    /**
     * Get the admin who created this event.
     */
    public function admin()
    {
        return $this->belongsTo(\App\Models\Admin::class);
    }

    /**
     * Scope a query to only include events owned by specific admin.
     */
    public function scopeOwnedByAdmin($query, int $adminId)
    {
        return $query->where('admin_id', $adminId);
    }

    /**
     * Scope a query to include events owned by admin or all events for owner admin.
     */
    public function scopeForAdmin($query, int $adminId, bool $isOwner = false)
    {
        if ($isOwner) {
            return $query; // Owner can see all events
        }
        return $query->where('admin_id', $adminId);
    }

    /**
     * Get the poster URL.
     */
    public function getPosterUrlAttribute(): ?string
    {
        return PublicAsset::url($this->poster);
    }

    public function getTicketLogoAssetUrlAttribute(): ?string
    {
        return PublicAsset::url($this->ticket_logo_url);
    }

    /**
     * Scope a query to only include active events.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to search by title, genre, or rating.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('judul', 'like', "%{$search}%")
                ->orWhere('genre', 'like', "%{$search}%")
                ->orWhere('rating', 'like', "%{$search}%");
        });
    }

    public function isWeddingEvent(): bool
    {
        $haystack = strtolower(trim(implode(' ', array_filter([
            (string) $this->genre,
            (string) $this->judul,
            (string) $this->deskripsi,
        ]))));

        foreach (['pernikahan', 'wedding', 'nikah', 'resepsi', 'akad'] as $keyword) {
            if (str_contains($haystack, $keyword)) {
                return true;
            }
        }

        return false;
    }
}
