<x-admin-layout title="Users">
<div class="p-8">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-end mb-4">
        <div>
            <h1 class="text-3xl font-display font-black text-white">Users</h1>
            <p class="text-gray-500 mt-1">Manage normal users and admin accounts without exposing password hashes.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-info fw-bold">Add User</a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 mb-4">
        <div class="col-md-8">
            <input name="search" value="{{ $search }}" class="form-control bg-dark text-white border-secondary" placeholder="Search name or email">
        </div>
        <div class="col-md-2">
            <select name="role" class="form-select bg-dark text-white border-secondary">
                <option value="">All roles</option>
                <option value="admin" @selected($role === 'admin')>Admins</option>
                <option value="user" @selected($role === 'user')>Users</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-outline-info">Filter</button>
        </div>
    </form>

    <div class="glass rounded-4 overflow-hidden">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Verified</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $managedUser)
                    <tr>
                        <td>{{ $managedUser->name }}</td>
                        <td>{{ $managedUser->email }}</td>
                        <td>
                            <span class="badge {{ $managedUser->is_admin ? 'text-bg-info' : 'text-bg-secondary' }}">
                                {{ $managedUser->is_admin ? 'Admin' : 'User' }}
                            </span>
                        </td>
                        <td>{{ $managedUser->email_verified_at ? 'Yes' : 'No' }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.users.show', $managedUser) }}" class="btn btn-sm btn-outline-light">View</a>
                            <a href="{{ route('admin.users.edit', $managedUser) }}" class="btn btn-sm btn-outline-info">Edit</a>
                            <form method="POST" action="{{ route('admin.users.destroy', $managedUser) }}" class="d-inline" onsubmit="return confirm('Delete this user?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" @disabled(auth()->id() === $managedUser->id)>Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
</div>
</x-admin-layout>
