<x-admin-layout title="Add Seats">
<div class="p-8 max-w-2xl">
    <a href="{{ route('admin.seats.index') }}" class="text-sm text-gray-500 hover:text-white">← Back</a>
    <h1 class="text-3xl font-display font-black text-white mt-2 mb-6">Add Seats (Bulk)</h1>
    <form method="POST" action="{{ route('admin.seats.store') }}" class="glass rounded-2xl p-8 space-y-5">
        @csrf
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Zone</label><select name="zone_id" required class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50">@foreach($zones as $z)<option value="{{ $z->id }}">{{ $z->venue->name }} — {{ $z->name }}</option>@endforeach</select></div>
        <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Row</label><input type="text" name="row" required placeholder="e.g. A, B, C" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">From Seat #</label><input type="number" name="number_start" required min="1" value="1" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
            <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">To Seat #</label><input type="number" name="number_end" required min="1" value="20" class="w-full px-4 py-3 bg-[#0a0a0a] border border-[#1f1f1f] rounded-xl text-white focus:outline-none focus:border-purple-500/50"></div>
        </div>
        <p class="text-xs text-gray-500">This will create seats from #start to #end in the specified row and zone.</p>
        <button type="submit" class="px-8 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">Create Seats</button>
    </form>
</div>
</x-admin-layout>
