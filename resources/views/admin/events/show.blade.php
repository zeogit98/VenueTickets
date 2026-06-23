<x-admin-layout title="Manage Event: {{ $event->name }}">
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-display font-black text-white">{{ $event->name }}</h1>
            <p class="text-gray-500 uppercase tracking-widest text-[10px] font-bold mt-1">{{ $event->venue->name }} — {{ $event->start_time->format('M d, Y @ H:i') }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.events.edit', $event) }}" class="px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-white/10 transition-colors">Edit Event</a>
            <a href="{{ route('admin.seats.create') }}" class="px-4 py-2 bg-emerald-500 rounded-xl text-xs font-bold uppercase tracking-widest text-black hover:bg-emerald-400 transition-colors">Add Seats to Venue</a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="glass p-6 rounded-2xl">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Total Capacity</p>
            <p class="text-2xl font-black text-white">{{ $stats['total_seats'] }}</p>
        </div>
        <div class="glass p-6 rounded-2xl">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Tickets Sold</p>
            <p class="text-2xl font-black text-emerald-400">{{ $stats['sold_seats'] }}</p>
        </div>
        <div class="glass p-6 rounded-2xl">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Remaining</p>
            <p class="text-2xl font-black text-amber-400">{{ $stats['total_seats'] - $stats['sold_seats'] }}</p>
        </div>
        <div class="glass p-6 rounded-2xl">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Total Revenue</p>
            <p class="text-2xl font-black text-white">${{ number_format($stats['revenue'], 2) }}</p>
        </div>
    </div>

    <!-- Seat Management -->
    @foreach($zones as $zone)
    <div class="mb-10">
        <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
            <span class="w-3 h-3 rounded-full" style="background-color: {{ $zone->color_code }}"></span>
            {{ $zone->name }} Zone
        </h2>
        <div class="glass rounded-2xl overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#1f1f1f] bg-white/[0.02]">
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Seat</th>
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Status</th>
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Details</th>
                        <th class="px-6 py-4 text-right text-[10px] font-bold text-gray-500 uppercase tracking-widest">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($zone->seats as $seat)
                    @php
                        $ticket = $event->tickets->where('seat_id', $seat->id)->first();
                        $isSold = $ticket && in_array($ticket->status, ['paid', 'reserved']);
                    @endphp
                    <tr class="border-b border-[#0f0f0f] hover:bg-white/[0.01]">
                        <td class="px-6 py-4 text-gray-300">Row {{ $seat->row }} #{{ $seat->number }}</td>
                        <td class="px-6 py-4">
                            @if($isSold)
                                <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">{{ $ticket->status }}</span>
                            @else
                                <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase bg-white/5 text-gray-500 border border-white/10">Available</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-xs">
                            @if($isSold)
                                Sold to {{ $ticket->user->name ?? 'User #'.$ticket->user_id }}
                            @else
                                Ready for sale
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                @if($isSold)
                                    <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Refund this ticket? This seat will become available immediately.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-400 hover:text-rose-300 text-xs font-bold uppercase">Refund</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.tickets.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                                        <input type="hidden" name="seat_id" value="{{ $seat->id }}">
                                        <input type="hidden" name="status" value="paid">
                                        <button type="submit" class="text-emerald-400 hover:text-emerald-300 text-xs font-bold uppercase">Block Seat</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>
</x-admin-layout>
