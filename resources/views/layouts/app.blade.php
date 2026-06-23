<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="VenueTickets - Premium Concert Booking Platform">

        <title>@yield('title', $title ?? 'VenueTickets')</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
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
                            }
                        },
                        animation: {
                            'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                            'glow': 'glow 2s ease-in-out infinite alternate',
                        },
                        keyframes: {
                            glow: {
                                '0%': { boxShadow: '0 0 5px #bc13fe, 0 0 10px #bc13fe' },
                                '100%': { boxShadow: '0 0 20px #bc13fe, 0 0 30px #bc13fe' },
                            }
                        }
                    }
                }
            }
        </script>
        <style>
            [x-cloak] { display: none !important; }
            body { background-color: #050505; color: #ffffff; scroll-behavior: smooth; }
            .glass { background: rgba(18, 18, 18, 0.7); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.05); }
            .glass-neon { background: rgba(188, 19, 254, 0.05); backdrop-filter: blur(12px); border: 1px solid rgba(188, 19, 254, 0.2); }
            .neon-text { text-shadow: 0 0 10px rgba(188, 19, 254, 0.8), 0 0 20px rgba(188, 19, 254, 0.4); }
            .neon-border { border: 1px solid rgba(0, 242, 255, 0.3); box-shadow: 0 0 15px rgba(0, 242, 255, 0.1); }
            .gradient-text { background: linear-gradient(to right, #00f2ff, #bc13fe); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
            .gradient-bg { background: linear-gradient(135deg, #bc13fe 0%, #4d4dff 100%); }
            
            /* Custom Scrollbar */
            ::-webkit-scrollbar { width: 8px; }
            ::-webkit-scrollbar-track { background: #050505; }
            ::-webkit-scrollbar-thumb { background: #1f1f1f; border-radius: 4px; }
            ::-webkit-scrollbar-thumb:hover { background: #bc13fe; }
        </style>

        @livewireStyles
    </head>
    <body class="font-sans antialiased selection:bg-cyber-purple selection:text-white">
        <div class="fixed inset-0 -z-10 bg-[radial-gradient(circle_at_50%_-20%,#1a1a3a,transparent)] pointer-events-none"></div>
        <div class="fixed inset-0 -z-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10 pointer-events-none"></div>

        {{-- Navigation --}}
        <nav class="sticky top-0 z-50 glass border-b border-cyber-border">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <div class="flex items-center space-x-12">
                        <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                            <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center shadow-[0_0_20px_rgba(188,19,254,0.4)] group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                </svg>
                            </div>
                            <span class="text-2xl font-display font-black tracking-tighter uppercase group-hover:neon-text transition-all">Venue<span class="text-cyber-purple">Tickets</span></span>
                        </a>

                        <div class="hidden md:flex items-center space-x-8">
                            <a href="{{ route('home') }}" class="text-gray-400 hover:text-white font-medium transition-colors">Concerts</a>
                            <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-white font-medium transition-colors">Products</a>
                            <a href="{{ route('resale') }}" class="text-gray-400 hover:text-white font-medium transition-colors flex items-center">
                                Market
                                <span class="ml-2 px-1.5 py-0.5 rounded text-[10px] bg-cyber-purple/20 text-cyber-purple border border-cyber-purple/30 font-bold uppercase tracking-wider">Hot</span>
                            </a>
                            @auth
                                @if(auth()->user()->is_admin)
                                    <a href="{{ route('admin.dashboard') }}" class="text-cyber-neon hover:text-white font-bold transition-colors">Admin</a>
                                @endif
                            @endauth
                        </div>
                    </div>

                    <div class="flex items-center space-x-6">
                        @auth
                            <div class="hidden sm:flex flex-col items-end mr-2">
                                <span class="text-xs text-gray-500 font-bold uppercase tracking-widest">Collector</span>
                                <span class="text-sm font-semibold text-white">{{ Auth::user()->name }}</span>
                            </div>
                            <a href="{{ route('my-tickets') }}" class="p-2.5 rounded-xl glass hover:bg-cyber-purple/10 transition-colors group" title="My Tickets">
                                <svg class="w-6 h-6 text-gray-400 group-hover:text-cyber-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                </svg>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="text-sm font-bold text-gray-400 hover:text-white transition-colors">Profile</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm font-bold text-gray-500 hover:text-white transition-colors">
                                    Exit
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-400 hover:text-white font-bold text-sm transition-colors uppercase tracking-widest">Log In</a>
                            <a href="{{ route('register') }}" class="px-6 py-2.5 gradient-bg rounded-xl text-white font-bold text-sm uppercase tracking-widest shadow-[0_0_20px_rgba(188,19,254,0.3)] hover:shadow-[0_0_30px_rgba(188,19,254,0.5)] hover:scale-105 transition-all">Sign Up</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        {{-- Flash Messages --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="mb-4 p-4 glass-neon border-emerald-500/30 text-emerald-400 rounded-2xl flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="mb-4 p-4 glass border-red-500/30 text-red-400 rounded-2xl flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif
        </div>

        {{-- Main Content --}}
        <main>
            @isset($slot)
                {{ $slot }}
            @else
                @yield('content')
            @endisset
        </main>

        {{-- Footer --}}
        <footer class="mt-20 py-12 border-t border-cyber-border glass">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                    <div class="col-span-1 md:col-span-2">
                        <a href="{{ route('home') }}" class="flex items-center space-x-3 mb-6">
                            <span class="text-2xl font-display font-black tracking-tighter uppercase">Venue<span class="text-cyber-purple text-glow">Tickets</span></span>
                        </a>
                        <p class="text-gray-500 max-w-sm leading-relaxed">
                            The ultimate destination for music lovers. Secure your spot at the most exclusive concerts and festivals worldwide. Experience the music like never before.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-white font-bold uppercase tracking-widest text-sm mb-6">Explore</h4>
                        <ul class="space-y-4 text-gray-500 text-sm">
                            <li><a href="{{ route('home') }}" class="hover:text-cyber-purple transition-colors">Concerts</a></li>
                            <li><a href="{{ route('resale') }}" class="hover:text-cyber-purple transition-colors">Marketplace</a></li>
                            <li><a href="{{ route('products.index') }}" class="hover:text-cyber-purple transition-colors">Products</a></li>
                            <li><a href="{{ route('home') }}#trending-artists" class="hover:text-cyber-purple transition-colors">Trending Artists</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-bold uppercase tracking-widest text-sm mb-6">Support</h4>
                        <ul class="space-y-4 text-gray-500 text-sm">
                            <li><a href="{{ route('support.show', 'help-center') }}" class="hover:text-cyber-purple transition-colors">Help Center</a></li>
                            <li><a href="{{ route('support.show', 'ticket-protection') }}" class="hover:text-cyber-purple transition-colors">Ticket Protection</a></li>
                            <li><a href="{{ route('support.show', 'terms') }}" class="hover:text-cyber-purple transition-colors">Terms of Service</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-12 pt-8 border-t border-cyber-border flex flex-col md:flex-row justify-between items-center text-gray-600 text-xs">
                    <p>&copy; {{ date('Y') }} VenueTickets. Built for the next generation of live music.</p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="{{ route('support.show', 'privacy') }}" class="hover:text-white transition-colors">Privacy</a>
                        <a href="{{ route('support.show', 'cookies') }}" class="hover:text-white transition-colors">Cookies</a>
                    </div>
                </div>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        @livewireScripts
    </body>
</html>
