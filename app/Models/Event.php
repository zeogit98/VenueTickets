<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_featured' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Event $event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->name) . '-' . Str::random(5);
            }
        });
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function pricingTiers()
    {
        return $this->hasMany(PricingTier::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getRemainingSeatsAttribute(): int
    {
        $totalSeats = $this->venue?->zones()->withCount('seats')->get()->sum('seats_count') ?? 0;
        $soldSeats = $this->tickets()->whereIn('status', ['paid', 'reserved'])->count();
        return max(0, $totalSeats - $soldSeats);
    }

    public function getMinPriceAttribute(): float
    {
        return (float) ($this->pricingTiers()->min('price') ?? 0);
    }
}
