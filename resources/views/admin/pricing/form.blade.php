<x-admin-layout title="{{ $tier ? 'Edit Pricing' : 'New Pricing' }}">
<div class="p-8 max-w-2xl">
    <a href="{{ route('admin.pricing.index') }}" class="text-sm text-gray-500 hover:text-white">← Back</a>
    <h1 class="text-3xl font-display font-black text-white mt-2 mb-6">{{ $tier ? 'Edit Pricing' : 'New Pricing Tier' }}</h1>
    <form method="POST" action="{{ $tier ? route('admin.pricing.update', $tier) : route('admin.pricing.store') }}" class="glass rounded-2xl p-8 space-y-5">
        @csrf @if($tier) @method('PUT') @endif
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Event</label><select name="event_id" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">@foreach($events as $e)<option value="{{ $e->id }}" {{ old('event_id', $tier->event_id ?? '') == $e->id ? 'selected' : '' }}>{{ $e->name }}</option>@endforeach</select></div>
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Zone</label><select name="zone_id" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">@foreach($zones as $z)<option value="{{ $z->id }}" {{ old('zone_id', $tier->zone_id ?? '') == $z->id ? 'selected' : '' }}>{{ $z->venue->name }} — {{ $z->name }}</option>@endforeach</select></div>
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Tier Name</label><input type="text" name="name" value="{{ old('name', $tier->name ?? '') }}" required placeholder="e.g. VIP, Standard" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Price ($)</label><input type="number" name="price" value="{{ old('price', $tier->price ?? '') }}" required min="0" step="0.01" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        <button type="submit" class="px-8 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">{{ $tier ? 'Update' : 'Create' }}</button>
    </form>
</div>
</x-admin-layout>
