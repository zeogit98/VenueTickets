<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id', 'seat_id', 'user_id', 'order_id', 'status', 'price',
        'stripe_payment_id', 'qr_code_path', 'pdf_ticket_path',
        'is_for_resale', 'resale_price', 'resale_listed_at', 'verification_token',
    ];

    protected $casts = [
        'is_for_resale' => 'boolean',
        'resale_price' => 'decimal:2',
        'resale_listed_at' => 'datetime',
        'price' => 'decimal:2',
    ];

    public const RESALE_CAP = 1.20;
    public const RESALE_CAP_PERCENTAGE = 20;

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getMaxResalePriceAttribute(): float
    {
        return round((float) $this->price * self::RESALE_CAP, 2);
    }

    public function isResalePriceValid(float $price): bool
    {
        return $price <= $this->max_resale_price;
    }

    public function generateVerificationToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $this->update(['verification_token' => $token]);
        return $token;
    }
}
