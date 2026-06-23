<?php

namespace App\Livewire;

use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ListForResale extends Component
{
    public Ticket $ticket;
    public $resalePrice = '';

    public function mount(Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id()) abort(403);
        if ($ticket->status !== 'paid') abort(403, 'Only paid tickets can be listed for resale.');
        $this->ticket = $ticket;
        $this->resalePrice = $ticket->is_for_resale ? $ticket->resale_price : '';
    }

    public function getMaxResalePriceProperty(): float
    {
        return round($this->ticket->price * Ticket::RESALE_CAP, 2);
    }

    public function listForResale()
    {
        $this->validate([
            'resalePrice' => ['required', 'numeric', 'min:0.01', 'max:' . $this->maxResalePrice],
        ], [
            'resalePrice.max' => "Resale price cannot exceed \${$this->maxResalePrice} (120% of original).",
        ]);

        $this->ticket->update([
            'is_for_resale' => true,
            'resale_price' => $this->resalePrice,
            'resale_listed_at' => now(),
        ]);

        session()->flash('success', 'Ticket listed for resale at $' . number_format($this->resalePrice, 2));
        return redirect()->route('my-tickets');
    }

    public function cancelResale()
    {
        $this->ticket->update([
            'is_for_resale' => false,
            'resale_price' => null,
            'resale_listed_at' => null,
        ]);

        session()->flash('success', 'Ticket removed from resale marketplace.');
        return redirect()->route('my-tickets');
    }

    public function render()
    {
        return view('livewire.list-for-resale')
            ->layout('layouts.app', ['title' => 'List for Resale - VenueTickets']);
    }
}
