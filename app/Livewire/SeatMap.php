<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Ticket;
use App\Services\SeatReservationService;
use Livewire\Component;

class SeatMap extends Component
{
    public Event $event;
    public $selectedSeats = [];

    public function mount(Event $event)
    {
        $this->event = $event;
    }

    public function toggleSeat($seatId)
    {
        if (in_array($seatId, $this->selectedSeats)) {
            $this->selectedSeats = array_values(array_diff($this->selectedSeats, [$seatId]));
        } else {
            $this->selectedSeats[] = $seatId;
        }
    }

    public function checkout(SeatReservationService $reservationService)
    {
        if (empty($this->selectedSeats)) {
            session()->flash('error', 'Please select at least one seat.');
            return;
        }

        $seatIds = array_values(array_unique(array_map('intval', $this->selectedSeats)));

        $soldSeatIds = Ticket::where('event_id', $this->event->id)
            ->whereIn('seat_id', $seatIds)
            ->whereIn('status', ['paid', 'reserved'])
            ->pluck('seat_id')
            ->all();

        if (!empty($soldSeatIds)) {
            session()->flash('error', 'Some selected seats are no longer available.');
            $this->selectedSeats = array_values(array_diff($seatIds, $soldSeatIds));
            return;
        }

        $sessionId = session()->getId();
        $reservedSeats = [];

        foreach ($seatIds as $seatId) {
            if ($reservationService->reserveSeat($seatId, $sessionId, eventId: $this->event->id)) {
                $reservedSeats[] = $seatId;
            }
        }

        if (count($reservedSeats) !== count($seatIds)) {
            foreach ($reservedSeats as $seatId) {
                $reservationService->releaseSeat($seatId, $this->event->id);
            }
            session()->flash('error', 'Some selected seats are no longer available.');
            $this->selectedSeats = [];
            return;
        }

        session(['reserved_seats' => $reservedSeats]);
        return redirect()->route('checkout', $this->event);
    }

    public function render()
    {
        $this->event->load(['venue.zones.seats', 'pricingTiers', 'artist']);

        $soldSeats = Ticket::where('event_id', $this->event->id)
            ->whereIn('status', ['paid', 'reserved'])
            ->pluck('seat_id')
            ->toArray();

        $reservationService = app(SeatReservationService::class);
        $reservedSeats = [];

        foreach ($this->event->venue->zones as $zone) {
            foreach ($zone->seats as $seat) {
                if (
                    $reservationService->isSeatHeld($seat->id, $this->event->id) &&
                    !$reservationService->isSeatHeldBy($seat->id, session()->getId(), $this->event->id)
                ) {
                    $reservedSeats[] = $seat->id;
                }
            }
        }

        return view('livewire.seat-map', [
            'unavailableSeats' => array_merge($soldSeats, $reservedSeats),
        ])->layout('layouts.app', ['title' => $this->event->name . ' - VenueTickets']);
    }
}
