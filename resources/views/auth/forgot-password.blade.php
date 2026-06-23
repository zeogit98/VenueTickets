@extends('layouts.app')

@section('title', 'Forgot Password - VenueTickets')

@section('content')
<div class="container mx-auto px-4 py-5" style="max-width: 560px;">
    <div class="glass rounded-4 p-4 p-md-5">
        <h1 class="h3 fw-bold text-white mb-2">Forgot password</h1>
        <p class="text-secondary mb-4">Enter your email and a secure reset link will be logged or sent if the account exists.</p>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label text-white">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-info fw-bold w-100">Send reset link</button>
        </form>
    </div>
</div>
@endsection
