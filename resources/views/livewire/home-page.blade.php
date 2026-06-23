<div>
    {{-- HERO SECTION --}}
    <section class="relative overflow-hidden min-h-[85vh] flex items-center">
        <div class="absolute inset-0 bg-gradient-to-b from-cyber-purple/10 via-transparent to-cyber-black"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(0,242,255,0.08),transparent_50%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_80%,rgba(188,19,254,0.08),transparent_50%)]"></div>

        {{-- Animated particles --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none" x-data="{ dots: Array.from({length: 20}, (_, i) => ({ x: Math.random()*100, y: Math.random()*100, s: Math.random()*3+1, d: Math.random()*8+4 })) }">
            <template x-for="(dot, i) in dots" :key="i">
                <div class="absolute rounded-full bg-cyber-purple/30"
                     :style="`left:${dot.x}%; top:${dot.y}%; width:${dot.s}px; height:${dot.s}px; animation: float ${dot.d}s ease-in-out infinite alternate`"></div>
            </template>
        </div>
        <style>@keyframes float { from { transform: translateY(0) scale(1); opacity:0.3; } to { transform: translateY(-40px) scale(1.5); opacity:0.8; } }</style>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-20">
            <div class="text-center max-w-4xl mx-auto">
                <div class="inline-flex items-center px-4 py-1.5 rounded-full glass-neon text-cyber-purple text-xs font-bold uppercase tracking-[0.2em] mb-8">
                    <span class="w-2 h-2 rounded-full bg-cyber-purple animate-pulse mr-2"></span>
                    Live Concerts & Festivals
                </div>

                <h1 class="text-5xl sm:text-7xl lg:text-8xl font-display font-black tracking-tighter leading-[0.9] mb-8">
                    <span class="text-white">FEEL THE</span><br>
                    <span class="gradient-text">MUSIC LIVE</span>
                </h1>

                <p class="text-xl text-gray-400 max-w-2xl mx-auto mb-12 leading-relaxed">
                    Book premium tickets to the hottest concerts, festivals, and live shows.
                    Secure your spot before they sell out.
                </p>

                {{-- Search Bar --}}
                <div class="max-w-xl mx-auto" x-data>
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-cyber-neon via-cyber-purple to-cyber-pink rounded-2xl opacity-20 group-focus-within:opacity-40 blur-lg transition-opacity"></div>
                        <div class="relative flex items-center">
                            <svg class="absolute left-5 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input wire:model.live.debounce.300ms="search" type="text"
                                   placeholder="Search artists, concerts, venues..."
                                   class="w-full pl-14 pr-6 py-5 bg-cyber-gray border border-cyber-border rounded-2xl text-white placeholder-gray-500 focus:outline-none focus:border-cyber-purple/50 focus:shadow-[0_0_30px_rgba(188,19,254,0.15)] transition-all text-lg">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CATEGORIES --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
        <div class="flex flex-wrap justify-center gap-3">
            <button wire:click="$set('category', '')"
                    class="px-6 py-2.5 rounded-xl text-sm font-bold uppercase tracking-widest transition-all
                           {{ $category === '' ? 'gradient-bg text-white shadow-[0_0_20px_rgba(188,19,254,0.3)]' : 'glass text-gray-400 hover:text-white hover:border-cyber-purple/30' }}">
                All
            </button>
            @foreach($categories as $cat)
                <button wire:click="$set('category', '{{ $cat }}')"
                        class="px-6 py-2.5 rounded-xl text-sm font-bold uppercase tracking-widest transition-all
                               {{ $category === $cat ? 'gradient-bg text-white shadow-[0_0_20px_rgba(188,19,254,0.3)]' : 'glass text-gray-400 hover:text-white hover:border-cyber-purple/30' }}">
                    @php
                        $icons = ['Pop' => '🎤', 'Rap' => '🎧', 'EDM' => '💿', 'Rock' => '🎸', 'Arabic' => '🌙', 'Festivals' => '🎪'];
                    @endphp
                    {{ $icons[$cat] ?? '🎵' }} {{ $cat }}
                </button>
            @endforeach
        </div>
    </section>

    {{-- FEATURED CONCERTS --}}
    @if($featuredEvents->isNotEmpty() && !$search && !$category)
    <section id="trending-artists" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20 scroll-mt-28">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-display font-black uppercase tracking-tight">
                    <span class="gradient-text">Featured</span> Shows
                </h2>
                <p class="text-gray-500 mt-1 text-sm uppercase tracking-widest">Don't miss these</p>
            </div>
        </div>

        <div x-data="{ current: 0, total: {{ $featuredEvents->count() }} }" class="relative">
            <div class="overflow-hidden rounded-3xl">
                <div class="flex transition-transform duration-700 ease-out" :style="`transform: translateX(-${current * 100}%)`">
                    @foreach($featuredEvents as $event)
                    <div class="w-full flex-shrink-0">
                        <div class="relative h-[450px] rounded-3xl overflow-hidden group">
                            @if($event->banner_url)
                                <img src="{{ $event->banner_url }}" alt="{{ $event->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-cyber-purple/40 to-cyber-blue/40"></div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-cyber-black via-cyber-black/50 to-transparent"></div>

                            <div class="absolute bottom-0 left-0 right-0 p-10">
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-cyber-purple/20 text-cyber-purple border border-cyber-purple/30">{{ $event->category }}</span>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">⚡ Featured</span>
                                </div>
                                <h3 class="text-4xl font-display font-black text-white mb-2">{{ $event->name }}</h3>
                                <div class="flex items-center gap-6 text-gray-300 text-sm mb-6">
                                    <span>📍 {{ $event->venue->name }}</span>
                                    <span>📅 {{ $event->start_time->format('M j, Y') }}</span>
                                    @if($event->artist)
                                        <span>🎤 {{ $event->artist->name }}</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-4">
                                    <a href="{{ route('events.show', $event) }}" class="px-8 py-3 gradient-bg rounded-xl font-bold uppercase tracking-widest text-sm shadow-[0_0_25px_rgba(188,19,254,0.4)] hover:shadow-[0_0_40px_rgba(188,19,254,0.6)] hover:scale-105 transition-all">
                                        Get Tickets
                                    </a>
                                    <span class="text-2xl font-bold text-white">from ${{ number_format($event->min_price, 0) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($featuredEvents->count() > 1)
            <div class="flex justify-center gap-2 mt-6">
                @for($i = 0; $i < $featuredEvents->count(); $i++)
                    <button @click="current = {{ $i }}" :class="current === {{ $i }} ? 'w-8 bg-cyber-purple' : 'w-3 bg-gray-700 hover:bg-gray-500'" class="h-3 rounded-full transition-all"></button>
                @endfor
            </div>
            @endif
        </div>
    </section>
    @endif

    {{-- TRENDING ARTISTS --}}
    @if($artists->isNotEmpty() && !$search && !$category)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20">
        <h2 class="text-3xl font-display font-black uppercase tracking-tight mb-10">
            Trending <span class="gradient-text">Artists</span>
        </h2>
        <div class="flex overflow-x-auto gap-6 pb-4 -mx-4 px-4 scrollbar-hide">
            @foreach($artists as $artist)
            <button type="button" wire:click="filterByArtist({{ $artist->id }})" class="flex-shrink-0 group text-center">
                <div class="w-28 h-28 rounded-full overflow-hidden border-2 border-cyber-border group-hover:border-cyber-purple group-hover:shadow-[0_0_30px_rgba(188,19,254,0.3)] transition-all mx-auto mb-3">
                    @if($artist->image_url)
                        <img src="{{ $artist->image_url }}" alt="{{ $artist->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full gradient-bg flex items-center justify-center text-3xl">🎤</div>
                    @endif
                </div>
                <p class="text-sm font-bold text-white group-hover:text-cyber-purple transition-colors">{{ $artist->name }}</p>
                <p class="text-xs text-gray-500">{{ $artist->genre }}</p>
            </button>
            @endforeach
        </div>
    </section>
    @endif

    {{-- UPCOMING CONCERTS --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20 pb-20">
        <div class="flex items-center justify-between mb-10">
            <h2 class="text-3xl font-display font-black uppercase tracking-tight">
                @if($search)
                    Results for "<span class="gradient-text">{{ $search }}</span>"
                @elseif($category)
                    <span class="gradient-text">{{ $category }}</span> Events
                @else
                    Upcoming <span class="gradient-text">Concerts</span>
                @endif
            </h2>
            <span class="text-gray-500 text-sm">{{ $upcomingEvents->count() }} events</span>
        </div>

        @if($upcomingEvents->isEmpty())
            <div class="text-center py-20 glass rounded-3xl">
                <p class="text-6xl mb-4">🎵</p>
                <h3 class="text-xl font-bold text-white mb-2">No events found</h3>
                <p class="text-gray-500">Try a different search or category</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($upcomingEvents as $event)
                <a href="{{ route('events.show', $event) }}" class="group">
                    <div class="glass rounded-2xl overflow-hidden hover:border-cyber-purple/30 hover:shadow-[0_0_30px_rgba(188,19,254,0.1)] transition-all duration-500 hover:-translate-y-1">
                        {{-- Event Image --}}
                        <div class="relative h-48 overflow-hidden">
                            @if($event->image_url)
                                <img src="{{ $event->image_url }}" alt="{{ $event->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-cyber-purple/30 to-cyber-blue/30 flex items-center justify-center">
                                    <span class="text-6xl opacity-50">🎵</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-cyber-gray to-transparent"></div>
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest bg-cyber-black/60 backdrop-blur-sm text-gray-300 border border-white/10">{{ $event->category }}</span>
                            </div>
                            @if($event->is_featured)
                                <div class="absolute top-3 right-3">
                                    <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase bg-cyber-purple/80 text-white">⚡ Featured</span>
                                </div>
                            @endif
                        </div>

                        {{-- Event Info --}}
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-white mb-2 group-hover:text-cyber-purple transition-colors">{{ $event->name }}</h3>

                            @if($event->artist)
                                <p class="text-sm text-cyber-purple font-medium mb-3">🎤 {{ $event->artist->name }}</p>
                            @endif

                            <div class="space-y-1.5 text-sm text-gray-400 mb-4">
                                <p>📍 {{ $event->venue->name }}</p>
                                <p>📅 {{ $event->start_time->format('M j, Y \a\t g:i a') }}</p>
                            </div>

                            {{-- Countdown --}}
                            <div x-data="{ 
                                target: new Date('{{ $event->start_time->toISOString() }}').getTime(),
                                days: 0, hours: 0, mins: 0,
                                init() {
                                    this.update();
                                    setInterval(() => this.update(), 60000);
                                },
                                update() {
                                    let diff = Math.max(0, this.target - Date.now());
                                    this.days = Math.floor(diff / 86400000);
                                    this.hours = Math.floor((diff % 86400000) / 3600000);
                                    this.mins = Math.floor((diff % 3600000) / 60000);
                                }
                            }" class="flex gap-2 mb-4">
                                <div class="flex-1 text-center py-2 rounded-lg bg-cyber-black/50 border border-cyber-border">
                                    <span x-text="days" class="text-lg font-bold text-white block"></span>
                                    <span class="text-[10px] text-gray-500 uppercase tracking-widest">Days</span>
                                </div>
                                <div class="flex-1 text-center py-2 rounded-lg bg-cyber-black/50 border border-cyber-border">
                                    <span x-text="hours" class="text-lg font-bold text-white block"></span>
                                    <span class="text-[10px] text-gray-500 uppercase tracking-widest">Hrs</span>
                                </div>
                                <div class="flex-1 text-center py-2 rounded-lg bg-cyber-black/50 border border-cyber-border">
                                    <span x-text="mins" class="text-lg font-bold text-white block"></span>
                                    <span class="text-[10px] text-gray-500 uppercase tracking-widest">Min</span>
                                </div>
                            </div>

                            {{-- Price & CTA --}}
                            <div class="flex items-center justify-between pt-4 border-t border-cyber-border">
                                <div>
                                    <span class="text-xs text-gray-500 uppercase tracking-widest">From</span>
                                    <span class="text-xl font-bold gradient-text ml-1">${{ number_format($event->min_price, 0) }}</span>
                                </div>
                                <span class="px-4 py-2 rounded-xl gradient-bg text-white text-xs font-bold uppercase tracking-widest group-hover:shadow-[0_0_20px_rgba(188,19,254,0.4)] transition-all">
                                    Book Now →
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        @endif
    </section>
</div>
