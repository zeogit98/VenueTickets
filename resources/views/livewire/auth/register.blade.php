<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-10">
            <a href="{{ route('home') }}" class="text-3xl font-display font-black tracking-tighter uppercase inline-block">Venue<span class="text-cyber-purple">Tickets</span></a>
            <p class="text-gray-500 mt-2">Join the community</p>
        </div>
        <div class="glass rounded-3xl p-8">
            <h2 class="text-2xl font-bold text-white mb-6">Create Account</h2>
            <form wire:submit.prevent="register" class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Name</label>
                    <input wire:model="name" type="text" required class="w-full px-4 py-3 bg-cyber-black border border-cyber-border rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-cyber-purple/50 transition-all" placeholder="Your name">
                    @error('name')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Email</label>
                    <input wire:model="email" type="email" required class="w-full px-4 py-3 bg-cyber-black border border-cyber-border rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-cyber-purple/50 transition-all" placeholder="you@example.com">
                    @error('email')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Password</label>
                    <input wire:model="password" type="password" required class="w-full px-4 py-3 bg-cyber-black border border-cyber-border rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-cyber-purple/50 transition-all" placeholder="Min 8 characters">
                    @error('password')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Confirm Password</label>
                    <input wire:model="password_confirmation" type="password" required class="w-full px-4 py-3 bg-cyber-black border border-cyber-border rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-cyber-purple/50 transition-all" placeholder="••••••••">
                </div>
                <button type="submit" class="w-full py-4 gradient-bg rounded-2xl font-bold text-lg uppercase tracking-widest shadow-[0_0_25px_rgba(188,19,254,0.3)] hover:shadow-[0_0_40px_rgba(188,19,254,0.5)] hover:scale-[1.02] transition-all">Create Account</button>
            </form>
            <p class="text-center mt-6 text-gray-500 text-sm">Already have an account? <a href="{{ route('login') }}" class="text-cyber-purple font-bold hover:text-cyber-neon">Sign In</a></p>
        </div>
    </div>
</div>
