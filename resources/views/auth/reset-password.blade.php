<x-layouts.app title="Choose New Password" :noindex="true">
    <div class="max-w-md mx-auto px-4 py-12">
        <div class="card-sacred p-6 sm:p-8">
            <h1 class="font-display text-3xl font-bold text-[#231F20]">Set New Password</h1>
            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div>
                    <label for="email" class="block text-xs font-semibold mb-1">Email Address</label>
                    <input type="email" id="email" name="email" required class="input-field text-sm" value="{{ old('email', $email) }}">
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold mb-1">New Password</label>
                    <input type="password" id="password" name="password" required class="input-field text-sm">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold mb-1">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required class="input-field text-sm">
                </div>
                <button type="submit" class="btn btn-primary w-full">Update Password</button>
            </form>
        </div>
    </div>
</x-layouts.app>

