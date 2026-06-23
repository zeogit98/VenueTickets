@extends('layouts.app')

@section('title', 'Profile - VenueTickets')

@section('content')
<div class="container mx-auto px-4 py-5">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="glass rounded-4 p-4 h-100">
                <h1 class="h3 fw-bold text-white mb-2">Profile</h1>
                <p class="text-secondary mb-4">Manage your account details and email verification.</p>

                @if(!$user->hasVerifiedEmail())
                    <div class="alert alert-warning">
                        Your email is not verified.
                        <a href="{{ route('verification.notice') }}" class="alert-link">Open verification page</a>.
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label text-white">Name</label>
                        <input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control bg-dark text-white border-secondary @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label text-white">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-info fw-bold">Save profile</button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="glass rounded-4 p-4">
                <h2 class="h4 fw-bold text-white mb-4">Change password</h2>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label text-white">Current password</label>
                        <input id="current_password" type="password" name="current_password" class="form-control bg-dark text-white border-secondary @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label text-white">New password</label>
                        <input id="password" type="password" name="password" class="form-control bg-dark text-white border-secondary @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label text-white">Confirm new password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control bg-dark text-white border-secondary" required>
                    </div>

                    <button type="submit" class="btn btn-outline-info fw-bold">Change password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
