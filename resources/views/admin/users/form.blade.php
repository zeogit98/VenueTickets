<x-admin-layout title="{{ $managedUser ? 'Edit User' : 'Add User' }}">
<div class="p-8">
    <a href="{{ route('admin.users.index') }}" class="text-info text-decoration-none fw-bold">Back to users</a>
    <h1 class="text-3xl font-display font-black text-white mt-3 mb-4">{{ $managedUser ? 'Edit User' : 'Add User' }}</h1>

    <form method="POST" action="{{ $managedUser ? route('admin.users.update', $managedUser) : route('admin.users.store') }}" class="glass rounded-4 p-4">
        @csrf
        @if($managedUser)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-white" for="name">Name</label>
                <input id="name" name="name" value="{{ old('name', $managedUser->name ?? '') }}" class="form-control bg-dark text-white border-secondary @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label text-white" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $managedUser->email ?? '') }}" class="form-control bg-dark text-white border-secondary @error('email') is-invalid @enderror" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label text-white" for="password">Password {{ $managedUser ? '(leave blank to keep current)' : '' }}</label>
                <input id="password" type="password" name="password" class="form-control bg-dark text-white border-secondary @error('password') is-invalid @enderror" @required(!$managedUser)>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label text-white" for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control bg-dark text-white border-secondary" @required(!$managedUser)>
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input type="hidden" name="is_admin" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_admin" name="is_admin" value="1" @checked(old('is_admin', $managedUser->is_admin ?? false)) @disabled($managedUser && auth()->id() === $managedUser->id)>
                    <label class="form-check-label text-white" for="is_admin">Admin role</label>
                    @if($managedUser && auth()->id() === $managedUser->id)
                        <div class="form-text text-secondary">You cannot remove your own admin role while editing yourself.</div>
                    @endif
                    @error('is_admin')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-info fw-bold mt-4">{{ $managedUser ? 'Update User' : 'Create User' }}</button>
    </form>
</div>
</x-admin-layout>
