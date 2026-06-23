<x-admin-layout title="{{ $artist ? 'Edit Artist' : 'New Artist' }}">
<div class="p-8 max-w-2xl">
    <a href="{{ route('admin.artists.index') }}" class="text-sm text-gray-500 hover:text-white">← Back</a>
    <h1 class="text-3xl font-display font-black text-white mt-2 mb-6">{{ $artist ? 'Edit Artist' : 'New Artist' }}</h1>
    <form method="POST" action="{{ $artist ? route('admin.artists.update', $artist) : route('admin.artists.store') }}" class="glass rounded-2xl p-8 space-y-5">
        @csrf @if($artist) @method('PUT') @endif
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Name</label><input type="text" name="name" value="{{ old('name', $artist->name ?? '') }}" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Genre</label>
            <select name="genre" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">
                @foreach(['Pop','Rap','EDM','Rock','Arabic','DJ','Latin','Country'] as $g)<option value="{{ $g }}" {{ old('genre', $artist->genre ?? '') === $g ? 'selected' : '' }}>{{ $g }}</option>@endforeach
            </select>
        </div>
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Bio</label><textarea name="bio" rows="3" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">{{ old('bio', $artist->bio ?? '') }}</textarea></div>
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Image URL</label><input type="url" name="image_url" value="{{ old('image_url', $artist->image_url ?? '') }}" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        <button type="submit" class="px-8 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">{{ $artist ? 'Update' : 'Create' }}</button>
    </form>
</div>
</x-admin-layout>
