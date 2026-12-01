<x-layouts.app title="Forgot Password" :noindex="true">
    <div class="max-w-md mx-auto px-4 py-12">
        <div class="card-sacred p-6 sm:p-8">
            <h1 class="font-display text-3xl font-bold text-[#231F20]">Reset Password</h1>
            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold mb-1">Email Address</label>
                    <input type="email" id="email" name="email" required class="input-field text-sm" value="{{ old('email') }}">
                </div>
                <button type="submit" class="btn btn-primary w-full">Send Password Reset Link</button>
            </form>
        </div>
    </div>
</x-layouts.app>

