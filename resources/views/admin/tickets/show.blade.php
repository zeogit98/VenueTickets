<x-admin-layout title="Ticket #{{ $ticket->id }}">
<div class="p-8 max-w-2xl">
    <a href="{{ route('admin.tickets.index') }}" class="text-sm text-gray-500 hover:text-white">← Back</a>
    <h1 class="text-3xl font-display font-black text-white mt-2 mb-6">Ticket #{{ $ticket->id }}</h1>
    <div class="glass rounded-2xl p-8 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div><span class="text-xs text-gray-500 uppercase tracking-widest block">Event</span><span class="font-bold text-white">{{ $ticket->event->name }}</span></div>
            <div><span class="text-xs text-gray-500 uppercase tracking-widest block">Venue</span><span class="text-gray-300">{{ $ticket->event->venue->name }}</span></div>
            <div><span class="text-xs text-gray-500 uppercase tracking-widest block">Buyer</span><span class="text-gray-300">{{ $ticket->user->name ?? '—' }} ({{ $ticket->user->email ?? '' }})</span></div>
            <div><span class="text-xs text-gray-500 uppercase tracking-widest block">Seat</span><span class="text-gray-300">{{ $ticket->seat->zone->name }} — Row {{ $ticket->seat->row }}, #{{ $ticket->seat->number }}</span></div>
            <div><span class="text-xs text-gray-500 uppercase tracking-widest block">Price</span><span class="font-bold text-emerald-400">${{ number_format((float)$ticket->price, 2) }}</span></div>
            <div><span class="text-xs text-gray-500 uppercase tracking-widest block">Status</span><span class="font-bold text-white">{{ ucfirst($ticket->status) }}</span></div>
            <div><span class="text-xs text-gray-500 uppercase tracking-widest block">Order ID</span><span class="text-gray-300">#{{ $ticket->order_id }}</span></div>
            <div><span class="text-xs text-gray-500 uppercase tracking-widest block">Resale</span><span class="text-gray-300">{{ $ticket->is_for_resale ? '$' . number_format((float)$ticket->resale_price, 2) : 'No' }}</span></div>
        </div>
    </div>
</div>
</x-admin-layout>
