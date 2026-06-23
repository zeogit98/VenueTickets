<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Artist;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with(['venue', 'artist'])->latest()->get();
        return view('admin.events.index', compact('events'));
    }

    public function show(Event $event)
    {
        $event->load(['venue.zones.seats', 'tickets', 'artist']);
        
        // Group seats by zone
        $zones = $event->venue->zones;
        $soldTicketIds = $event->tickets->whereIn('status', ['paid', 'reserved'])->pluck('seat_id')->toArray();
        
        $stats = [
            'total_seats' => $event->venue->zones->sum(fn($z) => $z->seats->count()),
            'sold_seats' => count($soldTicketIds),
            'revenue' => $event->tickets->where('status', 'paid')->sum('price'),
        ];

        return view('admin.events.show', compact('event', 'zones', 'soldTicketIds', 'stats'));
    }

    public function create()
    {
        $venues = Venue::all();
        $artists = Artist::all();
        return view('admin.events.form', ['event' => null, 'venues' => $venues, 'artists' => $artists]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'venue_id' => 'required|exists:venues,id',
            'artist_id' => 'required|exists:artists,id',
            'category' => 'required|max:100',
            'description' => 'nullable',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'status' => 'required|in:upcoming,ongoing,completed,cancelled',
            'is_featured' => 'boolean',
            'image_url' => 'nullable|url',
            'banner_url' => 'nullable|url',
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
        $data['is_featured'] = $request->boolean('is_featured');

        Event::create($data);
        return redirect()->route('admin.events.index')->with('success', 'Event created successfully!');
    }

    public function edit(Event $event)
    {
        $venues = Venue::all();
        $artists = Artist::all();
        return view('admin.events.form', compact('event', 'venues', 'artists'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'venue_id' => 'required|exists:venues,id',
            'artist_id' => 'required|exists:artists,id',
            'category' => 'required|max:100',
            'description' => 'nullable',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'status' => 'required|in:upcoming,ongoing,completed,cancelled',
            'is_featured' => 'boolean',
            'image_url' => 'nullable|url',
            'banner_url' => 'nullable|url',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $event->update($data);
        return redirect()->route('admin.events.index')->with('success', 'Event updated!');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event deleted.');
    }
}
