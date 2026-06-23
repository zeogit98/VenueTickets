<x-admin-layout title="Pricing">
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-display font-black text-white">💰 Pricing Tiers</h1>
        <a href="{{ route('admin.pricing.create') }}" class="px-6 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">+ New Pricing</a>
    </div>
    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-[#1f1f1f]"><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Event</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Zone</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Tier</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Price</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Actions</th></tr></thead>
            <tbody>
            @foreach($tiers as $tier)
            <tr class="border-b border-[#0f0f0f] hover:bg-white/[0.02]">
                <td class="px-6 py-4 text-gray-300">{{ $tier->event->name ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-400">{{ $tier->zone->name ?? '—' }}</td>
                <td class="px-6 py-4"><span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase bg-purple-500/10 text-purple-400 border border-purple-500/20">{{ $tier->name }}</span></td>
                <td class="px-6 py-4 font-bold text-emerald-400">${{ number_format($tier->price, 2) }}</td>
                <td class="px-6 py-4"><div class="flex gap-2"><a href="{{ route('admin.pricing.edit', $tier) }}" class="px-3 py-1.5 glass rounded-lg text-xs font-bold text-gray-400 hover:text-white">Edit</a><form method="POST" action="{{ route('admin.pricing.destroy', $tier) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="px-3 py-1.5 glass rounded-lg text-xs font-bold text-red-400">Delete</button></form></div></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-admin-layout>
