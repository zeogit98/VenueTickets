<x-admin-layout title="Dashboard">
<div class="p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-display font-black text-white">Dashboard</h1>
        <p class="text-gray-500 mt-1">Overview of your platform</p>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">
        @php $statCards = [
            ['label' => 'Total Events', 'value' => $stats['total_events'], 'icon' => '🎵', 'color' => 'purple'],
            ['label' => 'Upcoming Events', 'value' => $stats['upcoming_events'], 'icon' => '📅', 'color' => 'cyan'],
            ['label' => 'Tickets Sold', 'value' => $stats['total_tickets_sold'], 'icon' => '🎫', 'color' => 'emerald'],
            ['label' => 'Total Revenue', 'value' => '$' . number_format($stats['total_revenue'], 2), 'icon' => '💰', 'color' => 'amber'],
            ['label' => 'Registered Users', 'value' => $stats['total_users'], 'icon' => '👥', 'color' => 'blue'],
            ['label' => 'Products', 'value' => $stats['total_products'], 'icon' => 'PR', 'color' => 'cyan'],
            ['label' => 'Resale Listings', 'value' => $stats['resale_listings'], 'icon' => '🏪', 'color' => 'pink'],
        ]; @endphp
        @foreach($statCards as $card)
        <div class="glass rounded-2xl p-6 hover:border-{{ $card['color'] }}-500/20 transition-all">
            <div class="flex items-center justify-between mb-4">
                <span class="text-2xl">{{ $card['icon'] }}</span>
                <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">{{ $card['label'] }}</span>
            </div>
            <p class="text-3xl font-black text-white">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Upcoming Events --}}
        <div class="glass rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">📅 Upcoming Events</h2>
            @forelse($upcomingEvents as $event)
            <div class="flex items-center gap-4 py-3 {{ !$loop->last ? 'border-b border-[#1f1f1f]' : '' }}">
                <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center text-sm">🎵</div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ $event->name }}</p>
                    <p class="text-xs text-gray-500">{{ $event->venue->name ?? '' }} • {{ $event->start_time->format('M j, Y') }}</p>
                </div>
                <a href="{{ route('admin.events.edit', $event) }}" class="text-xs text-purple-400 hover:text-white font-bold">Edit</a>
            </div>
            @empty
            <p class="text-gray-500 text-sm">No upcoming events.</p>
            @endforelse
        </div>

        {{-- Recent Orders --}}
        <div class="glass rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">💳 Recent Orders</h2>
            @forelse($recentOrders as $order)
            <div class="flex items-center gap-4 py-3 {{ !$loop->last ? 'border-b border-[#1f1f1f]' : '' }}">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-sm">💳</div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ $order->user->name ?? 'Guest' }}</p>
                    <p class="text-xs text-gray-500">{{ $order->event->name ?? '' }}</p>
                </div>
                <span class="text-sm font-bold text-emerald-400">${{ number_format($order->total, 2) }}</span>
            </div>
            @empty
            <p class="text-gray-500 text-sm">No orders yet.</p>
            @endforelse
        </div>
    </div>
</div>
</x-admin-layout>
