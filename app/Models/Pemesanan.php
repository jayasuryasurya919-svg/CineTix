<?php

namespace App\Models;

use App\Support\PublicAsset;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Pemesanan Model
 * 
 * Represents bookings/orders in the ticketing system.
 */
class Pemesanan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'bookings';

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'voucher_discount' => 'integer',
        'subtotal_tiket' => 'integer',
        'service_fee' => 'integer',
        'platform_fee' => 'integer',
        'vendor_payout' => 'integer',
        'grand_total' => 'integer',
        'vendor_settlement_processed_at' => 'datetime',
        'vendor_settlement_processed_by' => 'integer',
        'paid_at' => 'datetime',
        'payment_submitted_at' => 'datetime',
        'verified_at' => 'datetime',
        'verified_by' => 'integer',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'user_id',
        'jadwal_id',
        'nama_pemesan',
        'no_hp',
        'guest_email',
        'guest_identity_type',
        'guest_identity_number',
        'total_tiket',
        'subtotal_tiket',
        'total_harga',
        'service_fee',
        'platform_fee',
        'vendor_payout',
        'grand_total',
        'vendor_settlement_status',
        'vendor_settlement_reference',
        'vendor_settlement_note',
        'vendor_settlement_processed_at',
        'vendor_settlement_processed_by',
        'status',
        'payment_method',
        'payment_reference',
        'gateway_provider',
        'gateway_transaction_id',
        'gateway_token',
        'gateway_redirect_url',
        'gateway_status',
        'paid_at',
        'payment_submitted_at',
        'payment_proof_path',
        'verification_status',
        'verification_note',
        'verified_at',
        'verified_by',
        'voucher_code',
        'voucher_discount',
    ];

    /**
     * Get the schedule associated with this booking.
     *
     * @return BelongsTo
     */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    /**
     * Get the booking details associated with this booking.
     *
     * @return HasMany
     */
    public function detailPemesanans(): HasMany
    {
        return $this->hasMany(DetailPemesanan::class);
    }

    /**
     * Get the user who made this booking.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the review associated with this booking when booking_id is available.
     *
     * @return HasOne
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'booking_id');
    }

    /**
     * Scope a query to only include bookings with a specific status.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include paid bookings.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope a query to only include pending bookings.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        return PublicAsset::url($this->payment_proof_path);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match (strtolower((string) $this->payment_method)) {
            'undangan' => 'Undangan Tamu',
            'qris' => 'QRIS',
            'dana' => 'DANA',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'bank_transfer' => 'Transfer Bank',
            'midtrans' => 'Midtrans',
            default => 'Belum dipilih',
        };
    }

    public function getSubtotalTiketAmountAttribute(): int
    {
        if ($this->subtotal_tiket !== null) {
            return (int) $this->subtotal_tiket;
        }

        return (int) $this->total_harga + max(0, (int) $this->voucher_discount);
    }

    public function getServiceFeeAmountAttribute(): int
    {
        return max(0, (int) ($this->service_fee ?? 0));
    }

    public function getPlatformFeeAmountAttribute(): int
    {
        return max(0, (int) ($this->platform_fee ?? 0));
    }

    public function getGrandTotalAmountAttribute(): int
    {
        return $this->grand_total !== null ? (int) $this->grand_total : (int) $this->total_harga;
    }

    public function getNetTicketRevenueAmountAttribute(): int
    {
        return max(0, $this->subtotal_tiket_amount - max(0, (int) $this->voucher_discount));
    }

    public function getVendorPayoutAmountAttribute(): int
    {
        if ($this->vendor_payout !== null) {
            return max(0, (int) $this->vendor_payout);
        }

        return max(0, $this->net_ticket_revenue_amount - $this->platform_fee_amount);
    }

    public function getVendorSettlementStatusLabelAttribute(): string
    {
        return match (strtolower((string) $this->vendor_settlement_status)) {
            'not_applicable' => 'Tidak berlaku',
            'ready' => 'Siap diproses',
            'completed' => 'Selesai',
            'held' => 'Ditahan',
            default => 'Belum diproses',
        };
    }

    public function getVendorSettlementStatusBadgeClassAttribute(): string
    {
        return match (strtolower((string) $this->vendor_settlement_status)) {
            'not_applicable' => 'bg-secondary',
            'ready' => 'bg-info text-dark',
            'completed' => 'bg-success',
            'held' => 'bg-danger',
            default => 'bg-warning text-dark',
        };
    }

    public function isWeddingInvitation(): bool
    {
        return (bool) $this->jadwal?->event?->isWeddingEvent();
    }

    public function getGuestIdentityLabelAttribute(): string
    {
        return match (strtolower((string) $this->guest_identity_type)) {
            'ktp' => 'KTP',
            'sim' => 'SIM',
            'passport' => 'Paspor',
            default => $this->guest_identity_type ?: 'Identitas',
        };
    }
}
