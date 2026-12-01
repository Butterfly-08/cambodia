<x-layouts.app title="Verify Email" :noindex="true">
    <div class="max-w-md mx-auto px-4 py-12">
        <div class="card-sacred p-6 sm:p-8 space-y-4">
            <h1 class="font-display text-3xl font-bold text-[#231F20]">Verify Your Email</h1>
            <p class="text-sm text-[#5C534E]">
                Before accessing full account features, please check your email for a verification link.
            </p>
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary w-full">Resend Verification Email</button>
            </form>
        </div>
    </div>
</x-layouts.app>

