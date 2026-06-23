<?php

namespace App\Livewire;

use App\Models\Artist;
use App\Models\Event;
use Livewire\Component;

class HomePage extends Component
{
    public string $search = '';
    public string $category = '';

    public function filterByArtist(int $artistId): void
    {
        $artist = Artist::find($artistId);

        if (!$artist) {
            return;
        }

        $this->search = $artist->name;
        $this->category = '';
    }

    public function render()
    {
        $featuredEvents = Event::with(['venue', 'artist', 'pricingTiers'])
            ->where('status', 'upcoming')
            ->where('is_featured', true)
            ->orderBy('start_time')
            ->take(6)
            ->get();

        $query = Event::with(['venue', 'artist', 'pricingTiers'])
            ->where('status', 'upcoming')
            ->orderBy('start_time');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhereHas('artist', fn($q) => $q->where('name', 'like', "%{$this->search}%"))
                  ->orWhereHas('venue', fn($q) => $q->where('name', 'like', "%{$this->search}%"));
            });
        }

        if ($this->category) {
            $query->where('category', $this->category);
        }

        $upcomingEvents = $query->take(12)->get();

        $artists = Artist::take(8)->get();

        $categories = ['Pop', 'Rap', 'EDM', 'Rock', 'Arabic', 'Festivals'];

        return view('livewire.home-page', [
            'featuredEvents' => $featuredEvents,
            'upcomingEvents' => $upcomingEvents,
            'artists' => $artists,
            'categories' => $categories,
        ])->layout('layouts.app', ['title' => 'VenueTickets - Live Concert Tickets']);
    }
}
