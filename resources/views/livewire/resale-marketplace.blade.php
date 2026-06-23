<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="mb-10 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <h1 class="text-4xl font-display font-black text-white">Resale <span class="gradient-text">Marketplace</span></h1>
            <p class="text-gray-500 mt-2">Browse {{ $totalListings }} ticket{{ $totalListings !== 1 ? 's' : '' }} listed for resale by other fans</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="px-4 py-2 glass rounded-xl text-center">
                <span class="text-2xl font-black gradient-text">{{ $totalListings }}</span>
                <span class="text-xs text-gray-500 block uppercase tracking-widest">Listings</span>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="glass rounded-2xl p-5 mb-8 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Search</label>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search events..."
                class="w-full px-4 py-3 bg-cyber-black border border-cyber-border rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-cyber-purple/50 transition-colors">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Filter by Event</label>
            <select wire:model.live="eventFilter" class="w-full px-4 py-3 bg-cyber-black border border-cyber-border rounded-xl text-white focus:outline-none focus:border-cyber-purple/50">
                <option value="">All Events</option>
                @foreach($events as $ev)<option value="{{ $ev->id }}">{{ $ev->name }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Sort by</label>
            <select wire:model.live="sortBy" class="w-full px-4 py-3 bg-cyber-black border border-cyber-border rounded-xl text-white focus:outline-none focus:border-cyber-purple/50">
                <option value="price_asc">Price: Low → High</option>
                <option value="price_desc">Price: High → Low</option>
                <option value="savings">Best Savings</option>
                <option value="newest">Newest First</option>
            </select>
        </div>
        <div class="flex items-end">
            <button wire:click="$set('search', ''); $set('eventFilter', ''); $set('sortBy', 'price_asc')"
                class="w-full px-4 py-3 glass rounded-xl text-sm font-bold text-gray-400 hover:text-white transition-colors">
                ✕ Clear Filters
            </button>
        </div>
    </div>

    @if($tickets->isEmpty())
        <div class="glass rounded-3xl p-20 text-center">
            <p class="text-7xl mb-6">🏪</p>
            <h3 class="text-2xl font-bold text-white mb-3">No resale tickets available</h3>
            <p class="text-gray-500 mb-8 max-w-md mx-auto">When fans list their tickets for resale, they'll appear here. Check back later or browse primary events.</p>
            <a href="{{ route('home') }}" class="inline-block px-8 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">Browse Concerts</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($tickets as $ticket)
            <div class="glass rounded-2xl overflow-hidden hover:border-cyber-purple/30 transition-all group">
                {{-- Event header --}}
                <div class="p-5 border-b border-cyber-border">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-cyber-purple/10 text-cyber-purple border border-cyber-purple/20 mb-2">{{ $ticket->event->category ?? 'Concert' }}</span>
                            <h3 class="text-lg font-bold text-white leading-tight">{{ $ticket->event->name }}</h3>
                        </div>
                    </div>
                    <div class="mt-3 space-y-1 text-sm text-gray-500">
                        <p>🎤 {{ $ticket->event->artist->name ?? 'TBA' }}</p>
                        <p>📍 {{ $ticket->event->venue->name }}</p>
                        <p>📅 {{ $ticket->event->start_time->format('M j, Y \a\t g:i a') }}</p>
                    </div>
                </div>

                {{-- Seat details --}}
                <div class="p-5 border-b border-cyber-border">
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="glass rounded-lg p-3 text-center">
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest block">Zone</span>
                            <span class="font-bold text-white">{{ $ticket->seat->zone->name }}</span>
                        </div>
                        <div class="glass rounded-lg p-3 text-center">
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest block">Seat</span>
                            <span class="font-bold text-white">Row {{ $ticket->seat->row }}, #{{ $ticket->seat->number }}</span>
                        </div>
                    </div>
                </div>

                {{-- Seller info --}}
                <div class="p-5 border-b border-cyber-border">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-cyan-500 flex items-center justify-center text-sm font-bold">
                            {{ strtoupper(substr($ticket->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-white">
                                {{ Str::of($ticket->user->name ?? 'User')->explode(' ')->first() }}
                                {{ strtoupper(substr(Str::of($ticket->user->name ?? 'U')->explode(' ')->last(), 0, 1)) }}.
                            </p>
                            <p class="text-xs text-gray-500">
                                Listed {{ $ticket->resale_listed_at ? $ticket->resale_listed_at->diffForHumans() : 'recently' }}
                            </p>
                        </div>
                        <div class="text-right">
                            @php $savings = (float)$ticket->price - (float)$ticket->resale_price; @endphp
                            @if($savings > 0)
                                <span class="inline-block px-2 py-1 rounded-lg text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                    Save ${{ number_format($savings, 2) }}
                                </span>
                            @elseif($savings < 0)
                                <span class="inline-block px-2 py-1 rounded-lg text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                    +${{ number_format(abs($savings), 2) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Price + Buy --}}
                <div class="p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-600 line-through">${{ number_format((float)$ticket->price, 2) }} original</p>
                        <span class="text-3xl font-black gradient-text">${{ number_format((float)$ticket->resale_price, 2) }}</span>
                    </div>
                    @auth
                        @if($ticket->user_id !== auth()->id())
                            <button wire:click="purchaseResaleTicket({{ $ticket->id }})" wire:confirm="Purchase this ticket for ${{ number_format((float)$ticket->resale_price, 2) }}?"
                                class="px-6 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 hover:shadow-[0_0_25px_rgba(188,19,254,0.4)] transition-all">
                                Buy Now
                            </button>
                        @else
                            <span class="px-4 py-2 rounded-xl text-xs text-gray-500 font-bold glass uppercase tracking-widest">Your listing</span>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-3 gradient-bg rounded-xl text-sm font-bold uppercase tracking-widest hover:scale-105 transition-all">Login to Buy</a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
