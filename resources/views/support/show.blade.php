@extends('layouts.app')

@section('title', $title . ' - VenueTickets')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <a href="{{ route('home') }}" class="text-cyber-purple hover:text-cyber-neon text-sm font-bold">
            Back to Concerts
        </a>

        <div class="glass rounded-2xl p-8 mt-6">
            <p class="text-xs uppercase tracking-widest text-cyber-purple font-bold">VenueTickets Support</p>
            <h1 class="text-3xl font-display font-black text-white mt-3">{{ $title }}</h1>
            <p class="text-gray-400 mt-3">{{ $description }}</p>

            <div class="grid gap-4 mt-8">
                @foreach($items as $item)
                    <div class="glass-neon rounded-xl p-4 text-gray-200">
                        {{ $item }}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
