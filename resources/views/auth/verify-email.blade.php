@extends('layouts.app')

@section('title', 'Verify Email - VenueTickets')

@section('content')
<div class="container mx-auto px-4 py-5" style="max-width: 720px;">
    <div class="glass rounded-4 p-4 p-md-5">
        <h1 class="h3 fw-bold text-white mb-3">Verify your email</h1>
        <p class="text-secondary">A verification link is sent using the configured mail driver. For local testing, set <code>MAIL_MAILER=log</code> and open <code>storage/logs/laravel.log</code>.</p>

        @if(auth()->user()->hasVerifiedEmail())
            <div class="alert alert-success">Your email address is already verified.</div>
            <a href="{{ route('profile.edit') }}" class="btn btn-info fw-bold">Go to profile</a>
        @else
            <form method="POST" action="{{ route('verification.send') }}" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-info fw-bold">Resend verification link</button>
            </form>
        @endif
    </div>
</div>
@endsection
