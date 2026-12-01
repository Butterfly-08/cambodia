<x-layouts.app title="Admin Sign In" :noindex="true">
    <div class="max-w-md mx-auto px-4 py-12">
        <div class="card-sacred p-6 sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#9A5B13]">Cambodia Admin Portal</p>
            <h1 class="font-display text-3xl font-bold text-[#231F20] mt-2">Admin Sign In</h1>
            <p class="text-sm text-[#5C534E] mt-1">Sign in with an authorized staff account to manage the portal.</p>

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold mb-1">Staff email address</label>
                    <input type="email" id="email" name="email" required autofocus autocomplete="username" class="input-field text-sm" value="{{ old('email') }}">
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold mb-1">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" class="input-field text-sm">
                </div>
                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" value="1">
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-[#5E1914] hover:underline">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-primary w-full">Sign In to Admin Portal</button>
            </form>

            <p class="text-xs text-center text-[#5C534E] mt-5">
                Donor account? <a href="{{ route('login') }}" class="text-[#5E1914] font-semibold hover:underline">Use regular sign in</a>
            </p>
        </div>
    </div>
</x-layouts.app>
