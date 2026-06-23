<x-admin-layout title="User: {{ $managedUser->name }}">
<div class="p-8">
    <a href="{{ route('admin.users.index') }}" class="text-info text-decoration-none fw-bold">Back to users</a>

    <div class="glass rounded-4 p-4 mt-4">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
            <div>
                <h1 class="text-3xl font-display font-black text-white">{{ $managedUser->name }}</h1>
                <p class="text-secondary mb-1">{{ $managedUser->email }}</p>
                <span class="badge {{ $managedUser->is_admin ? 'text-bg-info' : 'text-bg-secondary' }}">{{ $managedUser->is_admin ? 'Admin' : 'User' }}</span>
                <span class="badge {{ $managedUser->email_verified_at ? 'text-bg-success' : 'text-bg-warning' }}">{{ $managedUser->email_verified_at ? 'Verified email' : 'Unverified email' }}</span>
            </div>
            <a href="{{ route('admin.users.edit', $managedUser) }}" class="btn btn-info fw-bold align-self-start">Edit User</a>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="glass rounded-4 p-4">
                <h2 class="h5 fw-bold text-white mb-3">Recent orders</h2>
                @forelse($managedUser->orders->take(8) as $order)
                    <div class="border-bottom border-secondary-subtle py-2">
                        <div class="text-white">{{ $order->event->name ?? 'Event removed' }}</div>
                        <div class="small text-secondary">${{ number_format($order->total, 2) }} - {{ $order->status }}</div>
                    </div>
                @empty
                    <p class="text-secondary mb-0">No orders yet.</p>
                @endforelse
            </div>
        </div>
        <div class="col-lg-6">
            <div class="glass rounded-4 p-4">
                <h2 class="h5 fw-bold text-white mb-3">Tickets</h2>
                @forelse($managedUser->tickets->take(8) as $ticket)
                    <div class="border-bottom border-secondary-subtle py-2">
                        <div class="text-white">{{ $ticket->event->name ?? 'Event removed' }}</div>
                        <div class="small text-secondary">Ticket #{{ $ticket->id }} - {{ $ticket->status }}</div>
                    </div>
                @empty
                    <p class="text-secondary mb-0">No tickets yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
</x-admin-layout>
