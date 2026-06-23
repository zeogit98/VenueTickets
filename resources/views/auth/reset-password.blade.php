@extends('layouts.app')

@section('title', 'Reset Password - VenueTickets')

@section('content')
<div class="container mx-auto px-4 py-5" style="max-width: 560px;">
    <div class="glass rounded-4 p-4 p-md-5">
        <h1 class="h3 fw-bold text-white mb-4">Reset password</h1>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label for="email" class="form-label text-white">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label text-white">New password</label>
                <input id="password" type="password" name="password" class="form-control bg-dark text-white border-secondary @error('password') is-invalid @enderror" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label text-white">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control bg-dark text-white border-secondary" required>
            </div>

            <button type="submit" class="btn btn-info fw-bold w-100">Reset password</button>
        </form>
    </div>
</div>
@endsection
