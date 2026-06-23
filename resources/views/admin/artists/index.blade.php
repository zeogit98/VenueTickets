<x-admin-layout title="Artists">
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-display font-black text-white">🎤 Artists</h1>
        <a href="{{ route('admin.artists.create') }}" class="px-6 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">+ New Artist</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($artists as $artist)
        <div class="glass rounded-2xl p-6 text-center">
            <div class="w-16 h-16 mx-auto rounded-full bg-gradient-to-br from-purple-500 to-cyan-500 flex items-center justify-center text-2xl font-bold mb-3">{{ strtoupper(substr($artist->name, 0, 1)) }}</div>
            <h3 class="font-bold text-white">{{ $artist->name }}</h3>
            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-purple-500/10 text-purple-400 border border-purple-500/20 mt-1">{{ $artist->genre }}</span>
            <div class="flex gap-2 justify-center mt-4">
                <a href="{{ route('admin.artists.edit', $artist) }}" class="px-3 py-1.5 glass rounded-lg text-xs font-bold text-gray-400 hover:text-white">Edit</a>
                <form method="POST" action="{{ route('admin.artists.destroy', $artist) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="px-3 py-1.5 glass rounded-lg text-xs font-bold text-red-400">Delete</button></form>
            </div>
        </div>
        @endforeach
    </div>
</div>
</x-admin-layout>
