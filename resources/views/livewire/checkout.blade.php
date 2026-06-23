<div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="glass rounded-3xl p-8">
        <h1 class="text-3xl font-display font-black text-white mb-2">Checkout</h1>
        <p class="text-gray-500 mb-8">{{ $event->name }} — {{ $event->venue->name }}</p>

        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Your Tickets</h3>
        <div class="space-y-3 mb-8">
            @foreach($seats as $seat)
                @php $price = $event->pricingTiers->where('zone_id', $seat->zone_id)->first()?->price ?? 0; @endphp
                <div class="flex justify-between items-center p-4 rounded-xl bg-cyber-black/50 border border-cyber-border">
                    <div><span class="font-bold text-white">{{ $seat->zone->name }} Zone</span><span class="text-gray-500 block text-sm">Row {{ $seat->row }}, Seat {{ $seat->number }}</span></div>
                    <span class="font-bold text-lg text-white">${{ number_format($price, 2) }}</span>
                </div>
            @endforeach
        </div>

        {{-- Promo Code --}}
        <div class="mb-8 p-5 rounded-2xl bg-cyber-black/30 border border-cyber-border">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Promo Code</h3>
            @if($appliedPromoCode)
                <div class="flex items-center justify-between">
                    <div><span class="px-3 py-1 rounded-full text-sm font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">{{ $appliedPromoCode }}</span>
                    <span class="text-sm text-emerald-400 ml-2">{{ $promoSuccess }}</span></div>
                    <button wire:click="removePromoCode" class="text-sm text-red-400 hover:text-red-300 font-bold">Remove</button>
                </div>
            @else
                <div class="flex gap-3">
                    <input wire:model.defer="promo_code" type="text" placeholder="Enter promo code" class="flex-1 px-4 py-3 bg-cyber-black border border-cyber-border rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-cyber-purple/50">
                    <button wire:click="applyPromoCode" class="px-6 py-3 gradient-bg rounded-xl font-bold text-sm uppercase tracking-widest hover:scale-105 transition-all">Apply</button>
                </div>
                @if($promoError)<p class="mt-2 text-sm text-red-400">{{ $promoError }}</p>@endif
            @endif
        </div>

        {{-- Totals --}}
        <div class="border-t border-cyber-border pt-6 mb-8 space-y-3">
            <div class="flex justify-between text-gray-400"><span>Subtotal</span><span>${{ number_format($subtotal, 2) }}</span></div>
            @if($discount > 0)<div class="flex justify-between text-emerald-400"><span>Discount</span><span>-${{ number_format($discount, 2) }}</span></div>@endif
            <div class="flex justify-between text-gray-400"><span>Tax (5%)</span><span>${{ number_format($tax, 2) }}</span></div>
            <div class="flex justify-between text-2xl font-black pt-3 border-t border-cyber-border"><span class="text-white">Total</span><span class="gradient-text">${{ number_format($total, 2) }}</span></div>
        </div>

        @auth
            <button wire:click="processPayment" class="w-full py-5 gradient-bg rounded-2xl font-bold text-xl uppercase tracking-widest shadow-[0_0_30px_rgba(188,19,254,0.4)] hover:shadow-[0_0_50px_rgba(188,19,254,0.6)] hover:scale-[1.02] transition-all">
                <span wire:loading.remove wire:target="processPayment">💳 Pay & Confirm</span>
                <span wire:loading wire:target="processPayment">Processing Payment...</span>
            </button>
        @else
            <div class="glass-neon p-4 rounded-2xl text-center mb-4"><p class="text-cyber-purple font-medium">Please log in to complete your purchase.</p></div>
            <a href="{{ route('login') }}" class="block w-full py-5 gradient-bg rounded-2xl font-bold text-xl uppercase tracking-widest text-center">Login to Pay</a>
        @endauth
    </div>
</div>
