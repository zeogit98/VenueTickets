<x-admin-layout title="{{ $event ? 'Edit Event' : 'New Event' }}">
<div class="p-8 max-w-3xl">
    <div class="mb-8">
        <a href="{{ route('admin.events.index') }}" class="text-sm text-gray-500 hover:text-white transition-colors">← Back to Events</a>
        <h1 class="text-3xl font-display font-black text-white mt-2">{{ $event ? 'Edit Event' : 'New Event' }}</h1>
    </div>
    <form method="POST" action="{{ $event ? route('admin.events.update', $event) : route('admin.events.store') }}" class="glass rounded-2xl p-8 space-y-6">
        @csrf
        @if($event) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Event Name</label>
                <input type="text" name="name" value="{{ old('name', $event->name ?? '') }}" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Venue</label>
                <select name="venue_id" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">
                    <option value="">Select venue...</option>
                    @foreach($venues as $v)<option value="{{ $v->id }}" {{ old('venue_id', $event->venue_id ?? '') == $v->id ? 'selected' : '' }}>{{ $v->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Artist</label>
                <select name="artist_id" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">
                    <option value="">Select artist...</option>
                    @foreach($artists as $a)<option value="{{ $a->id }}" {{ old('artist_id', $event->artist_id ?? '') == $a->id ? 'selected' : '' }}>{{ $a->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Category</label>
                <select name="category" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">
                    @foreach(['Pop','Rap','EDM','Rock','Arabic','DJ','Latin','Country'] as $cat)
                    <option value="{{ $cat }}" {{ old('category', $event->category ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Status</label>
                <select name="status" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">
                    @foreach(['upcoming','ongoing','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ old('status', $event->status ?? 'upcoming') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Start Time</label>
                <input type="datetime-local" name="start_time" value="{{ old('start_time', $event ? $event->start_time->format('Y-m-d\TH:i') : '') }}" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">End Time</label>
                <input type="datetime-local" name="end_time" value="{{ old('end_time', $event ? $event->end_time->format('Y-m-d\TH:i') : '') }}" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">{{ old('description', $event->description ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Image URL</label>
                <input type="url" name="image_url" value="{{ old('image_url', $event->image_url ?? '') }}" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Banner URL</label>
                <input type="url" name="banner_url" value="{{ old('banner_url', $event->banner_url ?? '') }}" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">
            </div>
            <div class="md:col-span-2">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $event->is_featured ?? false) ? 'checked' : '' }} class="rounded border-gray-600">
                    <span class="text-sm font-medium text-gray-300">Featured Event</span>
                </label>
            </div>
        </div>
        <button type="submit" class="px-8 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">
            {{ $event ? 'Update Event' : 'Create Event' }}
        </button>
    </form>
</div>
</x-admin-layout>
