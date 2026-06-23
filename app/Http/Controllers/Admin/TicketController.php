<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function index() {
        $tickets = Ticket::with(['event', 'seat.zone', 'user', 'order'])->latest()->paginate(50);
        return view('admin.tickets.index', compact('tickets'));
    }
    public function show(Ticket $ticket) {
        $ticket->load(['event.venue', 'seat.zone', 'user', 'order']);
        return view('admin.tickets.show', compact('ticket'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'event_id' => 'required|exists:events,id',
            'seat_id' => 'required|exists:seats,id',
            'status' => 'required|in:paid,reserved,available,cancelled',
        ]);

        // Check if ticket already exists
        $ticket = Ticket::where('event_id', $data['event_id'])->where('seat_id', $data['seat_id'])->first();
        if ($ticket) {
            $ticket->update(['status' => $data['status']]);
        } else {
            Ticket::create($data);
        }

        return back()->with('success', 'Seat status updated!');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return back()->with('success', 'Ticket refunded/released. Seat is now available.');
    }
}
