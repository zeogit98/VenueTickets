<x-admin-layout title="Venues">
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <div><h1 class="text-3xl font-display font-black text-white">🏟️ Venues</h1></div>
        <a href="{{ route('admin.venues.create') }}" class="px-6 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">+ New Venue</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($venues as $venue)
        <div class="glass rounded-2xl p-6">
            <h3 class="text-lg font-bold text-white">{{ $venue->name }}</h3>
            <p class="text-sm text-gray-500 mt-1">📍 {{ $venue->location }}</p>
            <p class="text-sm text-gray-500">💺 Capacity: {{ $venue->capacity }}</p>
            <p class="text-sm text-gray-500">🗺️ Zones: {{ $venue->zones_count }}</p>
            <div class="flex gap-2 mt-4">
                <a href="{{ route('admin.venues.edit', $venue) }}" class="px-3 py-1.5 glass rounded-lg text-xs font-bold text-gray-400 hover:text-white">Edit</a>
                <form method="POST" action="{{ route('admin.venues.destroy', $venue) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="px-3 py-1.5 glass rounded-lg text-xs font-bold text-red-400">Delete</button></form>
            </div>
        </div>
        @endforeach
    </div>
</div>
</x-admin-layout>
