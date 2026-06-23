<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-10">
            <a href="{{ route('home') }}" class="text-3xl font-display font-black tracking-tighter uppercase inline-block">Venue<span class="text-cyber-purple">Tickets</span></a>
            <p class="text-gray-500 mt-2">Welcome back</p>
        </div>
        <div class="glass rounded-3xl p-8">
            <h2 class="text-2xl font-bold text-white mb-6">Sign In</h2>
            <form wire:submit.prevent="login" class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Email</label>
                    <input wire:model="email" type="email" required class="w-full px-4 py-3 bg-cyber-black border border-cyber-border rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-cyber-purple/50 transition-all" placeholder="you@example.com">
                    @error('email')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Password</label>
                    <input wire:model="password" type="password" required class="w-full px-4 py-3 bg-cyber-black border border-cyber-border rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-cyber-purple/50 transition-all" placeholder="••••••••">
                    @error('password')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center"><input wire:model="remember" type="checkbox" class="rounded border-cyber-border bg-cyber-black text-cyber-purple mr-2"><span class="text-sm text-gray-400">Remember me</span></label>
                    <a href="{{ route('password.request') }}" class="text-sm text-cyber-purple font-bold hover:text-cyber-neon">Forgot password?</a>
                </div>
                <button type="submit" class="w-full py-4 gradient-bg rounded-2xl font-bold text-lg uppercase tracking-widest shadow-[0_0_25px_rgba(188,19,254,0.3)] hover:shadow-[0_0_40px_rgba(188,19,254,0.5)] hover:scale-[1.02] transition-all">Sign In</button>
            </form>
            <a href="{{ route('certificate.login') }}" class="block text-center mt-4 text-xs text-gray-500 hover:text-white uppercase tracking-widest">Certificate login</a>
            <p class="text-center mt-6 text-gray-500 text-sm">Don't have an account? <a href="{{ route('register') }}" class="text-cyber-purple font-bold hover:text-cyber-neon">Sign Up</a></p>
        </div>
    </div>
</div>
