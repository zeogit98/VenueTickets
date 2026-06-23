<x-admin-layout title="Promo Codes">
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-display font-black text-white">🏷️ Promo Codes</h1>
        <a href="{{ route('admin.promo-codes.create') }}" class="px-6 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">+ New Code</a>
    </div>
    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-[#1f1f1f]"><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Code</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Discount</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Uses</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Expires</th><th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-widest">Actions</th></tr></thead>
            <tbody>
            @foreach($codes as $code)
            <tr class="border-b border-[#0f0f0f] hover:bg-white/[0.02]">
                <td class="px-6 py-4 font-mono font-bold text-purple-400">{{ $code->code }}</td>
                <td class="px-6 py-4 text-gray-300">{{ $code->discount_type === 'percentage' ? $code->discount_amount . '%' : '$' . number_format($code->discount_amount, 2) }}</td>
                <td class="px-6 py-4 text-gray-400">{{ $code->times_used }} / {{ $code->max_uses }}</td>
                <td class="px-6 py-4 text-gray-400">{{ \Carbon\Carbon::parse($code->expiry_date)->format('M j, Y') }}</td>
                <td class="px-6 py-4"><div class="flex gap-2"><a href="{{ route('admin.promo-codes.edit', $code) }}" class="px-3 py-1.5 glass rounded-lg text-xs font-bold text-gray-400 hover:text-white">Edit</a><form method="POST" action="{{ route('admin.promo-codes.destroy', $code) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="px-3 py-1.5 glass rounded-lg text-xs font-bold text-red-400">Delete</button></form></div></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-admin-layout>
