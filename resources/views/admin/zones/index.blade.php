<x-admin-layout title="Zones">
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-display font-black text-white">🗺️ Zones</h1>
        <a href="{{ route('admin.zones.create') }}" class="px-6 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">+ New Zone</a>
    </div>
    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-[#1f1f1f]"><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Venue</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Zone</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Color</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Seats</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Actions</th></tr></thead>
            <tbody>
            @foreach($zones as $zone)
            <tr class="border-b border-[#0f0f0f] hover:bg-white/[0.02]">
                <td class="px-6 py-4 text-gray-400">{{ $zone->venue->name }}</td>
                <td class="px-6 py-4 font-semibold text-white">{{ $zone->name }}</td>
                <td class="px-6 py-4"><span class="inline-block w-4 h-4 rounded" style="background:{{ $zone->color_code }}"></span> {{ $zone->color_code }}</td>
                <td class="px-6 py-4 text-gray-400">{{ $zone->seats_count }}</td>
                <td class="px-6 py-4"><div class="flex gap-2"><a href="{{ route('admin.zones.edit', $zone) }}" class="px-3 py-1.5 glass rounded-lg text-xs font-bold text-gray-400 hover:text-white">Edit</a><form method="POST" action="{{ route('admin.zones.destroy', $zone) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="px-3 py-1.5 glass rounded-lg text-xs font-bold text-red-400">Delete</button></form></div></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-admin-layout>
