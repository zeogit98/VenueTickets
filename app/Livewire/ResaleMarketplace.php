<?php

namespace App\Livewire;

use App\Jobs\GenerateTicketPdf;
use App\Models\Event;
use App\Models\Ticket;
use DomainException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ResaleMarketplace extends Component
{
    public string $eventFilter = '';
    public string $sortBy = 'price_asc';
    public string $search = '';

    public function purchaseResaleTicket(int $ticketId)
    {
        if (!Auth::check()) return redirect()->route('login');

        try {
            $ticket = DB::transaction(function () use ($ticketId) {
                $ticket = Ticket::whereKey($ticketId)->lockForUpdate()->first();

                if (!$ticket || !$ticket->is_for_resale || $ticket->status !== 'paid') {
                    throw new DomainException('This ticket is no longer available for resale.');
                }
                if ($ticket->user_id === Auth::id()) {
                    throw new DomainException('You cannot purchase your own ticket.');
                }
                if (!$ticket->isResalePriceValid((float) $ticket->resale_price)) {
                    throw new DomainException('This listing exceeds the resale price cap.');
                }

                $ticket->update([
                    'user_id' => Auth::id(),
                    'is_for_resale' => false,
                    'resale_price' => null,
                    'resale_listed_at' => null,
                    'verification_token' => bin2hex(random_bytes(32)),
                ]);

                return $ticket->fresh();
            });
        } catch (DomainException $e) {
            session()->flash('error', $e->getMessage());
            return;
        }

        GenerateTicketPdf::dispatchSync($ticket);
        session()->flash('success', 'Ticket purchased successfully! Open My Tickets to view the QR code.');
    }

    public function render()
    {
        $query = Ticket::with(['event.venue', 'event.artist', 'seat.zone', 'user'])
            ->where('is_for_resale', true)
            ->where('status', 'paid');

        if ($this->eventFilter) $query->where('event_id', $this->eventFilter);

        if ($this->search) {
            $query->whereHas('event', fn($q) => $q->where('name', 'like', "%{$this->search}%"));
        }

        match ($this->sortBy) {
            'price_asc' => $query->orderBy('resale_price', 'asc'),
            'price_desc' => $query->orderBy('resale_price', 'desc'),
            'savings' => $query->orderByRaw('(price - resale_price) DESC'),
            default => $query->latest('resale_listed_at'),
        };

        $tickets = $query->get();
        $events = Event::whereHas('tickets', fn($q) => $q->where('is_for_resale', true))->get();
        $totalListings = $tickets->count();

        return view('livewire.resale-marketplace', compact('tickets', 'events', 'totalListings'))
            ->layout('layouts.app', ['title' => 'Resale Marketplace - VenueTickets']);
    }
}
