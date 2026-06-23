<x-admin-layout title="Seats">
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-display font-black text-white">💺 Seats</h1>
        <a href="{{ route('admin.seats.create') }}" class="px-6 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">+ Add Seats</a>
    </div>
    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-[#1f1f1f]"><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Venue</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Zone</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Row</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Number</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Actions</th></tr></thead>
            <tbody>
            @foreach($seats->take(100) as $seat)
            <tr class="border-b border-[#0f0f0f] hover:bg-white/[0.02]">
                <td class="px-6 py-3 text-gray-400">{{ $seat->zone->venue->name ?? '—' }}</td>
                <td class="px-6 py-3 font-semibold text-white">{{ $seat->zone->name ?? '—' }}</td>
                <td class="px-6 py-3 text-gray-400">{{ $seat->row }}</td>
                <td class="px-6 py-3 text-gray-400">{{ $seat->number }}</td>
                <td class="px-6 py-3"><form method="POST" action="{{ route('admin.seats.destroy', $seat) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="px-3 py-1.5 glass rounded-lg text-xs font-bold text-red-400">Delete</button></form></td>
            </tr>
            @endforeach
            </tbody>
        </table>
        @if($seats->count() > 100)<div class="p-4 text-center text-sm text-gray-500">Showing first 100 of {{ $seats->count() }} seats</div>@endif
    </div>
</div>
</x-admin-layout>
