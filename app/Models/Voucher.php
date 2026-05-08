<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'type',

        'value',
        'min_purchase',
        'max_discount',
        'usage_limit',
        'used_count',
        'valid_from',
        'valid_until',
        'is_active',
        'description'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_purchase' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function isValid(): bool
    {
        if (!$this->is_active) return false;
        if ($this->used_count >= $this->usage_limit) return false;
        
        $now = Carbon::now();
        if ($now < $this->valid_from || $now > $this->valid_until) return false;
        
        return true;
    }

    public function calculateDiscount(float $total): float
    {
        if (!$this->isValid()) return 0;
        if ($total < $this->min_purchase) return 0;

        $discount = 0;
        if ($this->type === 'percentage') {
            $discount = $total * ($this->value / 100);
        } else {
            $discount = $this->value;
        }

        if ($this->max_discount && $discount > $this->max_discount) {
            $discount = $this->max_discount;
        }

        return min($discount, $total);
    }

    public function incrementUsage(): void
    {
        $this->increment('used_count');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('valid_from', '<=', Carbon::now())
                     ->where('valid_until', '>=', Carbon::now());
    }

    public function scopeValid($query)
    {
        return $query->active()
                     ->whereColumn('used_count', '<', 'usage_limit');
    }
}
