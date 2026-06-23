<x-admin-layout title="{{ $code ? 'Edit Promo Code' : 'New Promo Code' }}">
<div class="p-8 max-w-2xl">
    <a href="{{ route('admin.promo-codes.index') }}" class="text-sm text-gray-500 hover:text-white">← Back</a>
    <h1 class="text-3xl font-display font-black text-white mt-2 mb-6">{{ $code ? 'Edit Promo Code' : 'New Promo Code' }}</h1>
    <form method="POST" action="{{ $code ? route('admin.promo-codes.update', $code) : route('admin.promo-codes.store') }}" class="glass rounded-2xl p-8 space-y-5">
        @csrf @if($code) @method('PUT') @endif
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Code</label><input type="text" name="code" value="{{ old('code', $code->code ?? '') }}" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white font-mono uppercase focus:outline-none focus:border-purple-500/50"></div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Amount</label><input type="number" name="discount_amount" value="{{ old('discount_amount', $code->discount_amount ?? '') }}" required min="0" step="0.01" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
            <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Type</label><select name="discount_type" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"><option value="percentage" {{ old('discount_type', $code->discount_type ?? '') === 'percentage' ? 'selected' : '' }}>Percentage (%)</option><option value="fixed" {{ old('discount_type', $code->discount_type ?? '') === 'fixed' ? 'selected' : '' }}>Fixed ($)</option></select></div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Max Uses</label><input type="number" name="max_uses" value="{{ old('max_uses', $code->max_uses ?? 100) }}" required min="1" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
            <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Expiry Date</label><input type="date" name="expiry_date" value="{{ old('expiry_date', $code ? \Carbon\Carbon::parse($code->expiry_date)->format('Y-m-d') : '') }}" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        </div>
        <button type="submit" class="px-8 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">{{ $code ? 'Update' : 'Create' }}</button>
    </form>
</div>
</x-admin-layout>
