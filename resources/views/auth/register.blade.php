<x-layouts.app title="Create Account" :noindex="true">
    <div class="max-w-md mx-auto px-4 py-12">
        <div class="card-sacred p-6 sm:p-8">
            <h1 class="font-display text-3xl font-bold text-[#231F20]">Create Donor Account</h1>
            <p class="text-sm text-[#5C534E] mt-1">Track your contributions and download verified receipts anytime.</p>

            <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold mb-1">Full Name *</label>
                    <input type="text" id="name" name="name" required class="input-field text-sm" value="{{ old('name') }}">
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold mb-1">Email Address *</label>
                    <input type="email" id="email" name="email" required class="input-field text-sm" value="{{ old('email') }}">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-semibold mb-1">Phone (Optional)</label>
                    <input type="text" id="phone" name="phone" class="input-field text-sm" value="{{ old('phone') }}">
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold mb-1">Password (min 8 chars, letters & numbers) *</label>
                    <input type="password" id="password" name="password" required class="input-field text-sm">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold mb-1">Confirm Password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required class="input-field text-sm">
                </div>
                <button type="submit" class="btn btn-primary w-full">Register</button>
            </form>
        </div>
    </div>
</x-layouts.app>

