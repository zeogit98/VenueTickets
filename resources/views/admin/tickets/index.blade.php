<x-admin-layout title="Tickets">
<div class="p-8">
    <h1 class="text-3xl font-display font-black text-white mb-8">🎫 Sold Tickets</h1>
    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-[#1f1f1f]"><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">ID</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Event</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Buyer</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Seat</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Price</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Status</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Resale</th><th class="px-6 py-4 text-right text-[10px] font-bold text-gray-500 uppercase tracking-widest">Actions</th></tr></thead>
            <tbody>
            @foreach($tickets as $ticket)
            <tr class="border-b border-[#0f0f0f] hover:bg-white/[0.02]">
                <td class="px-6 py-3 text-gray-500">#{{ $ticket->id }}</td>
                <td class="px-6 py-3 text-gray-300">{{ Str::limit($ticket->event->name ?? '', 25) }}</td>
                <td class="px-6 py-3 text-gray-400">{{ $ticket->user->name ?? '—' }}</td>
                <td class="px-6 py-3 text-gray-400">{{ $ticket->seat->zone->name ?? '' }} Row {{ $ticket->seat->row ?? '' }} #{{ $ticket->seat->number ?? '' }}</td>
                <td class="px-6 py-3 font-bold text-emerald-400">${{ number_format((float)$ticket->price, 2) }}</td>
                <td class="px-6 py-3"><span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase {{ $ticket->status === 'paid' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-gray-500/10 text-gray-400 border border-gray-500/20' }}">{{ $ticket->status }}</span></td>
                <td class="px-6 py-3">@if($ticket->is_for_resale)<span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase bg-amber-500/10 text-amber-400 border border-amber-500/20">${{ number_format((float)$ticket->resale_price, 2) }}</span>@else<span class="text-gray-600">—</span>@endif</td>
                <td class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest text-right">
                    <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Refund this ticket?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-rose-400 hover:text-rose-300">Refund</button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $tickets->links() }}</div>
</div>
</x-admin-layout>
