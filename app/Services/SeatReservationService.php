<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class SeatReservationService
{
    public const DEFAULT_TTL_SECONDS = 300; // 5 minutes
    public const LOCK_TTL_SECONDS = 5;

    public function reserveSeat(int $seatId, string $ownerId, int $ttlSeconds = self::DEFAULT_TTL_SECONDS, ?int $eventId = null): bool
    {
        $statusKey = $this->statusKey($seatId, $eventId);
        $lock = Cache::lock($this->processingLockKey($seatId, $eventId), self::LOCK_TTL_SECONDS);
        $acquired = false;

        try {
            $acquired = (bool) $lock->get();
            if (!$acquired) return false;

            $currentOwner = Cache::get($statusKey);
            if ($currentOwner !== null && $currentOwner !== $ownerId) return false;

            Cache::put($statusKey, $ownerId, now()->addSeconds($ttlSeconds));
            return true;
        } finally {
            if ($acquired) $lock->release();
        }
    }

    public function releaseSeat(int $seatId, ?int $eventId = null): void
    {
        Cache::forget($this->statusKey($seatId, $eventId));
        Cache::lock($this->holdLockKey($seatId, $eventId))->forceRelease();
    }

    public function isSeatHeld(int $seatId, ?int $eventId = null): bool
    {
        return Cache::has($this->statusKey($seatId, $eventId));
    }

    public function isSeatHeldBy(int $seatId, string $ownerId, ?int $eventId = null): bool
    {
        return Cache::get($this->statusKey($seatId, $eventId)) === $ownerId;
    }

    private function statusKey(int $seatId, ?int $eventId = null): string
    {
        return $eventId === null ? 'seat_status_' . $seatId : "seat_status_{$eventId}_{$seatId}";
    }

    private function processingLockKey(int $seatId, ?int $eventId = null): string
    {
        return $eventId === null ? 'seat_lock_' . $seatId : "seat_lock_{$eventId}_{$seatId}";
    }

    private function holdLockKey(int $seatId, ?int $eventId = null): string
    {
        return $eventId === null ? 'seat_hold_' . $seatId : "seat_hold_{$eventId}_{$seatId}";
    }
}
