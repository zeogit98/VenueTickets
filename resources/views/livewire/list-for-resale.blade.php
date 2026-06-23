<div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <a href="{{ route('my-tickets') }}" class="text-cyber-purple hover:text-cyber-neon text-sm font-bold mb-6 inline-block">← Back to My Tickets</a>
    <div class="glass rounded-3xl p-8">
        <h1 class="text-2xl font-bold text-white mb-2">{{ $ticket->is_for_resale ? 'Edit Resale Listing' : 'List Ticket for Resale' }}</h1>
        <div class="rounded-xl bg-cyber-black/50 border border-cyber-border p-4 mb-6 text-sm text-gray-400 space-y-1">
            <p class="font-bold text-white">{{ $ticket->event->name }}</p>
            <p>{{ $ticket->seat->zone->name }} Zone — Row {{ $ticket->seat->row }}, Seat {{ $ticket->seat->number }}</p>
            <p>Original Price: <span class="font-bold text-white">${{ number_format($ticket->price, 2) }}</span></p>
            <p class="text-amber-400 font-medium">Max resale price (120% cap): ${{ number_format($this->maxResalePrice, 2) }}</p>
        </div>
        <form wire:submit.prevent="listForResale" class="space-y-5">
            <div>
                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Resale Price ($)</label>
                <input wire:model.defer="resalePrice" type="number" step="0.01" min="0.01" max="{{ $this->maxResalePrice }}" required
                    class="w-full px-4 py-3 bg-cyber-black border border-cyber-border rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-cyber-purple/50 transition-all"
                    placeholder="Max ${{ number_format($this->maxResalePrice, 2) }}">
                @error('resalePrice')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full py-4 gradient-bg rounded-2xl font-bold uppercase tracking-widest shadow-[0_0_25px_rgba(188,19,254,0.3)] hover:scale-[1.02] transition-all">
                {{ $ticket->is_for_resale ? 'Update Listing' : 'List for Resale' }}
            </button>
        </form>
        @if($ticket->is_for_resale)
        <div class="mt-4 pt-4 border-t border-cyber-border">
            <button wire:click="cancelResale" wire:confirm="Remove this ticket from resale?" class="w-full py-3 bg-red-500/10 text-red-400 font-bold rounded-xl border border-red-500/20 hover:bg-red-500/20 transition-all">Cancel Resale Listing</button>
        </div>
        @endif
    </div>
</div>
