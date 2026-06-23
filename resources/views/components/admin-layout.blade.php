<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin' }} - VenueTickets</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        cyber: {
                            black: '#050505',
                            dark: '#0a0a0a',
                            gray: '#121212',
                            border: '#1f1f1f',
                            neon: '#00f2ff',
                            purple: '#bc13fe',
                            pink: '#ff00ff',
                            blue: '#4d4dff',
                        },
                    },
                },
            },
        };
    </script>
    <style>
        body { background: #050505; color: #fff; }
        .glass { background: rgba(18,18,18,.82); border: 1px solid rgba(255,255,255,.08); }
        .gradient-bg { background: linear-gradient(135deg, #bc13fe 0%, #4d4dff 100%); }
        .gradient-text { background: linear-gradient(to right, #00f2ff, #bc13fe); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .admin-shell { min-height: 100vh; display: flex; }
        .admin-sidebar { width: 16rem; position: fixed; inset: 0 auto 0 0; overflow-y: auto; }
        .admin-main { margin-left: 16rem; min-height: 100vh; width: calc(100% - 16rem); }
        .nav-link-admin { display: flex; align-items: center; gap: .75rem; padding: .75rem 1rem; border-radius: .75rem; color: #9ca3af; font-size: .875rem; font-weight: 700; text-decoration: none; transition: .15s ease; }
        .nav-link-admin:hover, .nav-link-admin.active { color: #fff; background: rgba(188,19,254,.12); border: 1px solid rgba(188,19,254,.25); }
        @media (max-width: 992px) {
            .admin-shell { display: block; }
            .admin-sidebar { position: static; width: 100%; }
            .admin-main { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="admin-shell">
        <aside class="admin-sidebar glass border-end border-dark">
            <div class="p-4 border-bottom border-dark">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-3 text-decoration-none text-white">
                    <span class="d-inline-flex align-items-center justify-content-center rounded gradient-bg" style="width: 42px; height: 42px;">VT</span>
                    <span>
                        <span class="d-block fw-bold text-uppercase">Venue<span class="text-info">Tickets</span></span>
                        <span class="d-block text-secondary small text-uppercase">Admin Panel</span>
                    </span>
                </a>
            </div>

            <nav class="p-3">
                <a href="{{ route('admin.dashboard') }}" class="nav-link-admin {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.events.index') }}" class="nav-link-admin {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">Events</a>
                <a href="{{ route('admin.products.index') }}" class="nav-link-admin {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products</a>
                <a href="{{ route('admin.users.index') }}" class="nav-link-admin {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
                <a href="{{ route('admin.artists.index') }}" class="nav-link-admin {{ request()->routeIs('admin.artists.*') ? 'active' : '' }}">Artists</a>
                <a href="{{ route('admin.venues.index') }}" class="nav-link-admin {{ request()->routeIs('admin.venues.*') ? 'active' : '' }}">Venues</a>
                <a href="{{ route('admin.zones.index') }}" class="nav-link-admin {{ request()->routeIs('admin.zones.*') ? 'active' : '' }}">Zones</a>
                <a href="{{ route('admin.seats.index') }}" class="nav-link-admin {{ request()->routeIs('admin.seats.*') ? 'active' : '' }}">Seats</a>
                <a href="{{ route('admin.pricing.index') }}" class="nav-link-admin {{ request()->routeIs('admin.pricing.*') ? 'active' : '' }}">Pricing</a>
                <a href="{{ route('admin.tickets.index') }}" class="nav-link-admin {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">Tickets</a>
                <a href="{{ route('admin.promo-codes.index') }}" class="nav-link-admin {{ request()->routeIs('admin.promo-codes.*') ? 'active' : '' }}">Promo Codes</a>
            </nav>

            <div class="p-4 border-top border-dark">
                <div class="small text-secondary">Signed in as</div>
                <div class="fw-bold text-white text-truncate">{{ auth()->user()->name }}</div>
                <div class="small text-secondary text-truncate mb-3">{{ auth()->user()->email }}</div>
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-info w-100 mb-2">Public Site</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light w-100">Logout</button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            <div class="px-4 px-lg-5 pt-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{ $slot }}
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
