<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'discount_amount', 'discount_type', 'expiry_date', 'max_uses', 'times_used',
    ];

    protected $casts = [
        'discount_amount' => 'decimal:2',
        'expiry_date' => 'datetime',
        'max_uses' => 'integer',
        'times_used' => 'integer',
    ];

    public static function normalizeCode(string $code): string
    {
        return strtoupper(trim($code));
    }

    public function isExpired(): bool
    {
        return $this->expiry_date !== null && $this->expiry_date->isPast();
    }

    public function hasUsesRemaining(): bool
    {
        return $this->max_uses === null || $this->times_used < $this->max_uses;
    }

    public function isRedeemable(): bool
    {
        return !$this->isExpired() && $this->hasUsesRemaining();
    }

    public function discountFor(float $subtotal): float
    {
        if ($this->discount_type === 'percentage') {
            $discount = $subtotal * ((float) $this->discount_amount / 100);
        } else {
            $discount = (float) $this->discount_amount;
        }
        return round(min($discount, $subtotal), 2);
    }
}
