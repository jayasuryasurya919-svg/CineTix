<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

/**
 * Jadwal Model
 * 
 * Represents event schedules in the ticketing system.
 */
class Jadwal extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jadwals';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'event_id',
        'studio_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'harga_tiket',
        'max_tiket_regular',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Get the event associated with this schedule.
     *
     * @return BelongsTo
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the studio associated with this schedule.
     *
     * @return BelongsTo
     */
    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    /**
     * Get the bookings associated with this schedule.
     *
     * @return HasMany
     */
    public function pemesanans(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }

    /**
     * Get the booking details associated with this schedule.
     *
     * @return HasMany
     */
    public function detailPemesanans(): HasMany
    {
        return $this->hasMany(DetailPemesanan::class);
    }

    /**
     * Scope a query to only include future schedules.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFuture($query)
    {
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        return $query->where(function ($q) use ($today, $nowTime) {
            $q->whereDate('tanggal', '>', $today)
                ->orWhere(function ($sub) use ($today, $nowTime) {
                    $sub->whereDate('tanggal', $today)
                        ->whereTime('jam_mulai', '>=', $nowTime);
                });
        });
    }

    /**
     * Scope a query to only include schedules for a specific date.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $date
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForDate($query, string $date)
    {
        return $query->whereDate('tanggal', $date);
    }

    /**
     * Check if this schedule is in the past.
     *
     * @return bool
     */
    public function isPast(): bool
    {
        $sessionStart = Carbon::parse($this->tanggal->format('Y-m-d') . ' ' . $this->jam_mulai);
        return $sessionStart->isPast();
    }

    /**
     * Get the formatted datetime for the start of this schedule.
     *
     * @return string
     */
    public function getFormattedStartTimeAttribute(): string
    {
        return $this->tanggal->format('d M Y') . ' ' . $this->jam_mulai;
    }

    /**
     * Get the total booked tickets count.
     *
     * @return int
     */
    public function getBookedTicketsCount(): int
    {
        return $this->detailPemesanans()->count();
    }

    /**
     * Get the remaining available tickets count.
     *
     * @return int
     */
    public function getRemainingTicketsCount(): int
    {
        $quota = (int) ($this->max_tiket_regular ?? 0);
        $booked = $this->getBookedTicketsCount();
        return max(0, $quota - $booked);
    }

    /**
     * Check if this schedule is sold out.
     *
     * @return bool
     */
    public function isSoldOut(): bool
    {
        return $this->getRemainingTicketsCount() <= 0;
    }
}
