<x-admin-layout title="{{ $zone ? 'Edit Zone' : 'New Zone' }}">
<div class="p-8 max-w-2xl">
    <a href="{{ route('admin.zones.index') }}" class="text-sm text-gray-500 hover:text-white">← Back</a>
    <h1 class="text-3xl font-display font-black text-white mt-2 mb-6">{{ $zone ? 'Edit Zone' : 'New Zone' }}</h1>
    <form method="POST" action="{{ $zone ? route('admin.zones.update', $zone) : route('admin.zones.store') }}" class="glass rounded-2xl p-8 space-y-5">
        @csrf @if($zone) @method('PUT') @endif
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Venue</label><select name="venue_id" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">@foreach($venues as $v)<option value="{{ $v->id }}" {{ old('venue_id', $zone->venue_id ?? '') == $v->id ? 'selected' : '' }}>{{ $v->name }}</option>@endforeach</select></div>
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Zone Name</label><input type="text" name="name" value="{{ old('name', $zone->name ?? '') }}" required placeholder="e.g. VIP, General" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Color Code (hex)</label><input type="text" name="color_code" value="{{ old('color_code', $zone->color_code ?? '#6366f1') }}" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        <button type="submit" class="px-8 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">{{ $zone ? 'Update' : 'Create' }}</button>
    </form>
</div>
</x-admin-layout>
