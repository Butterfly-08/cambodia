<x-layouts.app title="Sign In" :noindex="true">
    <div class="max-w-md mx-auto px-4 py-12">
        <div class="card-sacred p-6 sm:p-8">
            <h1 class="font-display text-3xl font-bold text-[#231F20]">Sign In</h1>
            <p class="text-sm text-[#5C534E] mt-1">Access your donor receipts, preferences, or stewardship portal.</p>

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold mb-1">Email Address</label>
                    <input type="email" id="email" name="email" required autofocus class="input-field text-sm" value="{{ old('email') }}">
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold mb-1">Password</label>
                    <input type="password" id="password" name="password" required class="input-field text-sm">
                </div>
                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember">
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-[#5E1914] hover:underline">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-primary w-full">Sign In</button>
            </form>

            <p class="text-xs text-center text-[#5C534E] mt-5">
                New devotee? <a href="{{ route('register') }}" class="text-[#5E1914] font-semibold hover:underline">Create an account</a>
            </p>
            <p class="text-xs text-center text-[#5C534E] mt-3">
                Staff member? <a href="{{ route('admin.login') }}" class="text-[#5E1914] font-semibold hover:underline">Admin sign in</a>
            </p>
        </div>
    </div>
</x-layouts.app>

