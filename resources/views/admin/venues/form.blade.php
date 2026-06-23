<x-admin-layout title="{{ $venue ? 'Edit Venue' : 'New Venue' }}">
<div class="p-8 max-w-2xl">
    <a href="{{ route('admin.venues.index') }}" class="text-sm text-gray-500 hover:text-white">← Back</a>
    <h1 class="text-3xl font-display font-black text-white mt-2 mb-6">{{ $venue ? 'Edit Venue' : 'New Venue' }}</h1>
    <form method="POST" action="{{ $venue ? route('admin.venues.update', $venue) : route('admin.venues.store') }}" class="glass rounded-2xl p-8 space-y-5">
        @csrf @if($venue) @method('PUT') @endif
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Name</label><input type="text" name="name" value="{{ old('name', $venue->name ?? '') }}" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Location</label><input type="text" name="location" value="{{ old('location', $venue->location ?? '') }}" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Capacity</label><input type="number" name="capacity" value="{{ old('capacity', $venue->capacity ?? '') }}" required min="1" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        <button type="submit" class="px-8 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">{{ $venue ? 'Update' : 'Create' }}</button>
    </form>
</div>
</x-admin-layout>
