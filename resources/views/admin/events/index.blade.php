<x-admin-layout title="Events">
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <div><h1 class="text-3xl font-display font-black text-white">🎵 Events</h1><p class="text-gray-500 mt-1">Manage your concerts and events</p></div>
        <a href="{{ route('admin.events.create') }}" class="px-6 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">+ New Event</a>
    </div>
    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-[#1f1f1f] text-left">
                <th class="px-6 py-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Event</th>
                <th class="px-6 py-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Artist</th>
                <th class="px-6 py-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Venue</th>
                <th class="px-6 py-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Date</th>
                <th class="px-6 py-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Status</th>
                <th class="px-6 py-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Actions</th>
            </tr></thead>
            <tbody>
            @foreach($events as $event)
                <tr class="border-b border-[#0f0f0f] hover:bg-white/[0.02] transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-white">{{ $event->name }}</p>
                        <p class="text-xs text-gray-600">{{ $event->category }}</p>
                    </td>
                    <td class="px-6 py-4 text-gray-400">{{ $event->artist->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-gray-400">{{ $event->venue->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-gray-400">{{ $event->start_time->format('M j, Y g:ia') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider
                            {{ $event->status === 'upcoming' ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20' : '' }}
                            {{ $event->status === 'cancelled' ? 'bg-red-500/10 text-red-400 border border-red-500/20' : '' }}
                            {{ $event->status === 'completed' ? 'bg-gray-500/10 text-gray-400 border border-gray-500/20' : '' }}
                        ">{{ $event->status }}</span>
                        @if($event->is_featured)<span class="ml-1 px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-purple-500/10 text-purple-400 border border-purple-500/20">Featured</span>@endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('admin.events.show', $event) }}" class="text-emerald-400 hover:text-emerald-300 font-bold">Manage</a>
                            <a href="{{ route('admin.events.edit', $event) }}" class="text-purple-400 hover:text-purple-300 font-bold text-xs uppercase tracking-widest">Edit</a>
                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Delete event?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300 font-bold text-xs uppercase tracking-widest">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-admin-layout>
