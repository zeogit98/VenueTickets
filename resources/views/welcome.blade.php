<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VenueTickets - Live Concert Tickets</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { display: ['Outfit', 'sans-serif'] },
                    colors: { cyber: { black: '#050505', dark: '#0a0a0a', gray: '#121212', border: '#1f1f1f', neon: '#00f2ff', purple: '#bc13fe', pink: '#ff00ff', blue: '#4d4dff' } }
                }
            }
        }
    </script>
    <style>
        body { background: #050505; }
        .glass { background: rgba(18,18,18,0.7); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.05); }
        .gradient-bg { background: linear-gradient(135deg, #bc13fe 0%, #4d4dff 100%); }
        .gradient-text { background: linear-gradient(to right, #00f2ff, #bc13fe); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        @keyframes pulse-glow { 0%,100% { box-shadow: 0 0 20px rgba(188,19,254,0.3); } 50% { box-shadow: 0 0 40px rgba(188,19,254,0.6); } }
        .float { animation: float 6s ease-in-out infinite; }
        .pulse-glow { animation: pulse-glow 3s ease-in-out infinite; }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 0 40px rgba(188,19,254,0.2); border-color: rgba(188,19,254,0.4); }
    </style>
</head>
<body class="font-display text-white min-h-screen flex flex-col items-center justify-center relative overflow-hidden">
    <div class="fixed inset-0 -z-10 bg-[radial-gradient(circle_at_30%_20%,rgba(188,19,254,0.12),transparent_50%)]"></div>
    <div class="fixed inset-0 -z-10 bg-[radial-gradient(circle_at_70%_80%,rgba(0,242,255,0.08),transparent_50%)]"></div>
    <div class="absolute w-72 h-72 rounded-full bg-purple-500/5 blur-3xl top-10 -left-20 float"></div>
    <div class="absolute w-96 h-96 rounded-full bg-cyan-500/5 blur-3xl bottom-10 -right-20 float" style="animation-delay: -3s"></div>

    <div class="text-center mb-12 relative z-10 px-6">
        <div class="inline-flex items-center px-5 py-2 rounded-full glass text-purple-400 text-xs font-bold uppercase tracking-[0.25em] mb-8">
            <span class="w-2 h-2 rounded-full bg-purple-500 animate-pulse mr-3"></span>
            Feel The Music Live
        </div>
        <h1 class="text-6xl sm:text-8xl font-black tracking-tighter leading-[0.85] mb-6">
            VENUE<span class="gradient-text">TICKETS</span>
        </h1>
        <p class="text-xl text-gray-400 max-w-lg mx-auto leading-relaxed mb-10">
            Book premium tickets to the hottest concerts, festivals, and live shows. Secure your spot before they sell out.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('home') }}" class="px-10 py-4 gradient-bg rounded-2xl text-white font-bold text-lg uppercase tracking-widest shadow-[0_0_30px_rgba(188,19,254,0.4)] hover:shadow-[0_0_50px_rgba(188,19,254,0.6)] hover:scale-105 transition-all pulse-glow">
                🎵 Browse Concerts
            </a>
            <a href="{{ route('resale') }}" class="px-10 py-4 glass rounded-2xl text-white font-bold text-lg uppercase tracking-widest hover:border-purple-500/40 hover:scale-105 transition-all">
                🏪 Resale Market
            </a>
            <a href="{{ route('products.index') }}" class="px-10 py-4 glass rounded-2xl text-white font-bold text-lg uppercase tracking-widest hover:border-purple-500/40 hover:scale-105 transition-all">
                Products
            </a>
        </div>
    </div>

    <div class="flex flex-wrap gap-4 justify-center mt-8 relative z-10 px-6">
        @auth
            <a href="{{ route('my-tickets') }}" class="px-6 py-3 glass rounded-xl text-sm font-bold text-gray-300 hover:text-white transition-colors">
                🎫 My Tickets
            </a>
            <a href="{{ route('profile.edit') }}" class="px-6 py-3 glass rounded-xl text-sm font-bold text-gray-300 hover:text-white transition-colors">Profile</a>
            @if(auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 glass rounded-xl text-sm font-bold text-cyan-300 hover:text-white transition-colors">Admin Dashboard</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button class="px-6 py-3 glass rounded-xl text-sm font-bold text-gray-500 hover:text-white transition-colors">Exit</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="px-6 py-3 glass rounded-xl text-sm font-bold text-gray-300 hover:text-white transition-colors">Log In</a>
            <a href="{{ route('register') }}" class="px-6 py-3 glass rounded-xl text-sm font-bold text-purple-400 hover:text-white transition-colors border border-purple-500/20">Sign Up</a>
        @endauth
    </div>

    <p class="text-gray-600 text-xs mt-16 relative z-10 uppercase tracking-widest">
        &copy; {{ date('Y') }} VenueTickets &bull; Built for the next generation of live music
    </p>
</body>
</html>
