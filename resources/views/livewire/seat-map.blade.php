<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="glass rounded-3xl overflow-hidden mb-8">
        <div class="relative h-52 overflow-hidden">
            @if($event->banner_url)
                <img src="{{ $event->banner_url }}" alt="{{ $event->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-gradient-to-br from-cyber-purple/30 to-cyber-blue/30"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-cyber-gray to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-8">
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-cyber-purple/20 text-cyber-purple border border-cyber-purple/30 mb-3 inline-block">{{ $event->category }}</span>
                <h1 class="text-3xl font-display font-black text-white">{{ $event->name }}</h1>
                <div class="flex items-center gap-6 text-gray-300 text-sm mt-2">
                    <span>📍 {{ $event->venue->name }}</span>
                    <span>📅 {{ $event->start_time->format('M j, Y g:i a') }}</span>
                    @if($event->artist)<span>🎤 {{ $event->artist->name }}</span>@endif
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8" wire:poll.5s>
        <div class="w-full lg:w-2/3">
            <div class="glass rounded-3xl p-8">
                <h2 class="text-xl font-bold text-white mb-2">Select Your Seats</h2>
                <div class="flex flex-wrap gap-4 mb-6 text-xs">
                    <div class="flex items-center gap-2"><div class="w-4 h-4 rounded-full bg-gray-600"></div><span class="text-gray-400">Unavailable</span></div>
                    <div class="flex items-center gap-2"><div class="w-4 h-4 rounded-full bg-cyber-neon"></div><span class="text-gray-400">Selected</span></div>
                    @foreach($event->venue->zones as $zone)
                        <div class="flex items-center gap-2"><div class="w-4 h-4 rounded-full" style="background:{{ $zone->color_code }}"></div><span class="text-gray-400">{{ $zone->name }}</span></div>
                    @endforeach
                </div>

                <div class="relative w-full bg-cyber-black rounded-2xl border border-cyber-border overflow-auto p-4" style="min-height:400px">
                    <svg viewBox="0 0 800 {{ 120 + $event->venue->zones->count() * 160 }}" class="w-full">
                        <defs><linearGradient id="sg" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" style="stop-color:#bc13fe"/><stop offset="100%" style="stop-color:#4d4dff"/></linearGradient></defs>
                        <rect x="150" y="15" width="500" height="55" fill="url(#sg)" rx="12"/>
                        <text x="400" y="48" fill="white" font-size="18" text-anchor="middle" font-weight="bold">STAGE</text>

                        @foreach($event->venue->zones as $zone)
                            @php $price = $event->pricingTiers->where('zone_id', $zone->id)->first()?->price ?? 0; @endphp
                            <text x="400" y="{{ $loop->iteration * 160 - 10 }}" fill="{{ $zone->color_code }}" font-size="14" text-anchor="middle" font-weight="bold">{{ strtoupper($zone->name) }} — ${{ number_format($price, 0) }}</text>
                            @foreach($zone->seats as $index => $seat)
                                @php
                                    $cols = 20; $col = $index % $cols; $row = floor($index / $cols);
                                    $x = 100 + ($col * 30); $y = ($loop->parent->iteration * 160) + 20 + ($row * 30);
                                    $isUnavailable = in_array($seat->id, $unavailableSeats);
                                    $isSelected = in_array($seat->id, $selectedSeats);
                                    $color = $isUnavailable ? '#333' : ($isSelected ? '#00f2ff' : $zone->color_code);
                                @endphp
                                <circle cx="{{ $x }}" cy="{{ $y }}" r="10" fill="{{ $color }}" stroke="{{ $isSelected ? '#00f2ff' : '#1f1f1f' }}" stroke-width="{{ $isSelected ? 3 : 1 }}"
                                    @if(!$isUnavailable) wire:click="toggleSeat({{ $seat->id }})" @endif
                                    class="{{ $isUnavailable ? 'cursor-not-allowed opacity-30' : 'cursor-pointer hover:opacity-80' }}">
                                    <title>Row {{ $seat->row }} Seat {{ $seat->number }} — ${{ number_format($price, 2) }}</title>
                                </circle>
                            @endforeach
                        @endforeach
                    </svg>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/3">
            <div class="glass rounded-3xl p-6 sticky top-28">
                <h2 class="text-xl font-bold text-white mb-4">Your Selection</h2>
                @if(empty($selectedSeats))
                    <div class="text-center py-12"><p class="text-5xl mb-3">🎫</p><p class="text-gray-500">Select seats from the map</p></div>
                @else
                    <div class="space-y-3 mb-6 max-h-64 overflow-y-auto">
                        @php $total = 0; @endphp
                        @foreach($selectedSeats as $seatId)
                            @php
                                $seat = \App\Models\Seat::with('zone')->find($seatId);
                                $price = $event->pricingTiers->where('zone_id', $seat->zone_id)->first()?->price ?? 0;
                                $total += $price;
                            @endphp
                            <div class="flex justify-between items-center p-3 rounded-xl bg-cyber-black/50 border border-cyber-border">
                                <div><span class="text-sm font-bold text-white">{{ $seat->zone->name }}</span><span class="text-xs text-gray-500 block">Row {{ $seat->row }}, Seat {{ $seat->number }}</span></div>
                                <span class="font-bold text-cyber-neon">${{ number_format($price, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t border-cyber-border pt-4 mb-6">
                        <div class="flex justify-between items-center"><span class="text-lg font-bold text-gray-400">Total</span><span class="text-2xl font-black gradient-text">${{ number_format($total, 2) }}</span></div>
                    </div>
                    <button wire:click="checkout" class="w-full py-4 gradient-bg rounded-2xl font-bold text-lg uppercase tracking-widest shadow-[0_0_25px_rgba(188,19,254,0.4)] hover:shadow-[0_0_40px_rgba(188,19,254,0.6)] hover:scale-[1.02] transition-all">
                        <span wire:loading.remove wire:target="checkout">Checkout →</span>
                        <span wire:loading wire:target="checkout">Reserving...</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
