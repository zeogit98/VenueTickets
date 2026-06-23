<?php

namespace App\Livewire;

use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MyTickets extends Component
{
    public function render()
    {
        $tickets = Ticket::with(['event.venue', 'seat.zone', 'event.artist'])
            ->where('user_id', Auth::id())
            ->where('status', 'paid')
            ->latest()
            ->get();

        return view('livewire.my-tickets', ['tickets' => $tickets])
            ->layout('layouts.app', ['title' => 'My Tickets - VenueTickets']);
    }
}
