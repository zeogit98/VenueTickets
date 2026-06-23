<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-10">
        <div><h1 class="text-3xl font-display font-black text-white">My <span class="gradient-text">Tickets</span></h1><p class="text-gray-500 mt-1">Your purchased tickets and resale options</p></div>
        <a href="{{ route('home') }}" class="text-cyber-purple hover:text-cyber-neon text-sm font-bold">← Browse Events</a>
    </div>

    @if($tickets->isEmpty())
        <div class="glass rounded-3xl p-16 text-center"><p class="text-6xl mb-4">🎫</p><h3 class="text-xl font-bold text-white mb-2">No tickets yet</h3><p class="text-gray-500 mb-6">Browse events and grab your first tickets!</p>
        <a href="{{ route('home') }}" class="px-8 py-3 gradient-bg rounded-xl font-bold uppercase tracking-widest inline-block">Browse Events</a></div>
    @else
        <div class="grid gap-4">
            @foreach($tickets as $ticket)
            <div class="glass rounded-2xl p-6 hover:border-cyber-purple/30 transition-all">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="text-lg font-bold text-white">{{ $ticket->event->name }}</h3>
                            @if($ticket->is_for_resale)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">Listed for Resale</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Active</span>
                            @endif
                        </div>
                        <div class="text-sm text-gray-400 space-y-1">
                            <p>{{ $ticket->event->venue->name }} | {{ $ticket->event->start_time->format('M j, Y g:i a') }}</p>
                            <p>{{ $ticket->seat->zone->name }} Zone — Row {{ $ticket->seat->row }}, Seat {{ $ticket->seat->number }}</p>
                            <p class="font-bold text-white">Paid: ${{ number_format($ticket->price, 2) }}</p>
                            @if($ticket->is_for_resale)<p class="text-amber-400 font-bold">Resale: ${{ number_format($ticket->resale_price, 2) }}</p>@endif
                        </div>
                    </div>
                    <div class="flex flex-col gap-2 sm:items-end">
                        @if($ticket->pdf_ticket_path)
                            <a href="{{ asset('storage/' . $ticket->pdf_ticket_path) }}" target="_blank" class="px-4 py-2 gradient-bg rounded-xl text-white text-sm font-bold hover:scale-105 transition-all text-center">Download PDF</a>
                        @endif
                        <a href="{{ route('tickets.qr', $ticket) }}" class="px-4 py-2 glass rounded-xl text-gray-300 text-sm font-bold hover:text-white transition-all text-center">View QR Code</a>
                        <a href="{{ route('ticket.resale', $ticket) }}" class="px-4 py-2 glass-neon rounded-xl text-cyber-purple text-sm font-bold hover:bg-cyber-purple/10 transition-all text-center">
                            {{ $ticket->is_for_resale ? '✏️ Edit Listing' : '💰 List for Resale' }}
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
