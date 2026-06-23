@extends('layouts.app')

@section('title', 'Ticket Verified - VenueTickets')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="glass rounded-2xl p-8 text-center">
            <div class="w-16 h-16 mx-auto rounded-full bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center mb-5">
                <svg class="w-9 h-9 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-sm uppercase tracking-widest text-emerald-400 font-bold">Ticket verified</p>
            <h1 class="text-3xl font-display font-black text-white mt-3">{{ $ticket->event->name }}</h1>
            <p class="text-gray-500 mt-2">{{ $ticket->event->venue->name }} | {{ $ticket->event->start_time->format('M j, Y g:i a') }}</p>

            <div class="grid sm:grid-cols-2 gap-4 mt-8 text-left">
                <div class="glass-neon rounded-xl p-4">
                    <p class="text-gray-500 font-bold uppercase tracking-widest text-xs">Ticket ID</p>
                    <p class="text-white font-bold mt-1">#{{ str_pad($ticket->id, 8, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div class="glass-neon rounded-xl p-4">
                    <p class="text-gray-500 font-bold uppercase tracking-widest text-xs">Attendee</p>
                    <p class="text-white font-bold mt-1">{{ $ticket->user->name ?? 'Guest' }}</p>
                </div>
                <div class="glass-neon rounded-xl p-4">
                    <p class="text-gray-500 font-bold uppercase tracking-widest text-xs">Zone</p>
                    <p class="text-white font-bold mt-1">{{ $ticket->seat->zone->name }}</p>
                </div>
                <div class="glass-neon rounded-xl p-4">
                    <p class="text-gray-500 font-bold uppercase tracking-widest text-xs">Seat</p>
                    <p class="text-white font-bold mt-1">Row {{ $ticket->seat->row }}, Seat {{ $ticket->seat->number }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
