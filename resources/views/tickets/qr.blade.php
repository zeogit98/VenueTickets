@extends('layouts.app')

@section('title', 'Ticket QR Code - VenueTickets')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8">
            <a href="{{ route('my-tickets') }}" class="text-cyber-purple hover:text-cyber-neon text-sm font-bold">
                Back to My Tickets
            </a>
            <h1 class="text-3xl font-display font-black text-white mt-4">Ticket QR Code</h1>
            <p class="text-gray-500 mt-2">Scan this code at the venue entrance to verify the ticket.</p>
        </div>

        <div class="grid lg:grid-cols-[360px_1fr] gap-6">
            <div class="glass rounded-2xl p-6 text-center">
                <div class="bg-white rounded-2xl p-5 inline-flex">
                    <img
                        src="{{ $qrDataUri }}"
                        alt="Ticket QR code for {{ $ticket->event->name }}"
                        class="w-64 h-64"
                    >
                </div>
                <p class="text-xs text-gray-500 mt-4 break-all">{{ $verificationUrl }}</p>
            </div>

            <div class="glass rounded-2xl p-6">
                <div class="flex items-start justify-between gap-4 mb-6">
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gray-500 font-bold">Verified Ticket</p>
                        <h2 class="text-2xl font-display font-black text-white mt-1">{{ $ticket->event->name }}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        {{ ucfirst($ticket->status) }}
                    </span>
                </div>

                <dl class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div class="glass-neon rounded-xl p-4">
                        <dt class="text-gray-500 font-bold uppercase tracking-widest text-xs">Ticket ID</dt>
                        <dd class="text-white font-bold mt-1">#{{ str_pad($ticket->id, 8, '0', STR_PAD_LEFT) }}</dd>
                    </div>
                    <div class="glass-neon rounded-xl p-4">
                        <dt class="text-gray-500 font-bold uppercase tracking-widest text-xs">Attendee</dt>
                        <dd class="text-white font-bold mt-1">{{ $ticket->user->name ?? 'Guest' }}</dd>
                    </div>
                    <div class="glass-neon rounded-xl p-4">
                        <dt class="text-gray-500 font-bold uppercase tracking-widest text-xs">Venue</dt>
                        <dd class="text-white font-bold mt-1">{{ $ticket->event->venue->name }}</dd>
                    </div>
                    <div class="glass-neon rounded-xl p-4">
                        <dt class="text-gray-500 font-bold uppercase tracking-widest text-xs">Date</dt>
                        <dd class="text-white font-bold mt-1">{{ $ticket->event->start_time->format('M j, Y g:i a') }}</dd>
                    </div>
                    <div class="glass-neon rounded-xl p-4">
                        <dt class="text-gray-500 font-bold uppercase tracking-widest text-xs">Zone</dt>
                        <dd class="text-white font-bold mt-1">{{ $ticket->seat->zone->name }}</dd>
                    </div>
                    <div class="glass-neon rounded-xl p-4">
                        <dt class="text-gray-500 font-bold uppercase tracking-widest text-xs">Seat</dt>
                        <dd class="text-white font-bold mt-1">Row {{ $ticket->seat->row }}, Seat {{ $ticket->seat->number }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
