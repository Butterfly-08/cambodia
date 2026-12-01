@props([
    'title' => config('temple.brand.name'),
    'description' => 'Transparent temple stewardship, daily sevas, and verified donation receipts.',
    'noindex' => false,
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — {{ config('temple.brand.name') }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/cambodia-india-vishnu-logo.jpeg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/cambodia-india-vishnu-logo.jpeg') }}">
    @if($noindex)
        <meta name="robots" content="noindex, nofollow">
    @endif
    <meta property="og:title" content="{{ $title }} — {{ config('temple.brand.name') }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Noto+Sans+Tamil:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen flex flex-col {{ auth()->user()?->reduced_motion_preference ? 'reduce-motion' : '' }}">
    <a href="#main-content" class="skip-link">{{ __('app.skip_to_content') }}</a>

    {{-- Top Utility Bar --}}
    <div class="bg-[#231F20] text-[#FAF6EE] text-xs py-2 px-4">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                <span>{{ config('temple.brand.name') }}</span>
                <span aria-hidden="true">•</span>
                <a href="{{ route('contact') }}" class="underline hover:text-[#E8D59E]">{{ config('temple.brand.support_email') }}</a>
            </div>
            <div class="flex items-center gap-3" aria-label="Language and motion preferences">
                <a href="{{ route('locale.switch', 'en') }}"
                   class="px-2 py-0.5 rounded {{ app()->getLocale() === 'en' ? 'bg-[#C59B27] text-[#231F20] font-semibold' : 'hover:underline' }}">
                    English
                </a>
                <a href="{{ route('locale.switch', 'ta') }}"
                   class="px-2 py-0.5 rounded {{ app()->getLocale() === 'ta' ? 'bg-[#C59B27] text-[#231F20] font-semibold' : 'hover:underline' }}">
                    தமிழ்
                </a>
                <a href="{{ route('locale.switch', 'km') }}"
                   class="px-2 py-0.5 rounded {{ app()->getLocale() === 'km' ? 'bg-[#C59B27] text-[#231F20] font-semibold' : 'hover:underline' }}">
                    Khmer
                </a>
                <button type="button" id="motion-toggle-btn" class="px-2 py-0.5 rounded border border-[#5C534E] hover:border-[#C59B27]">
                    {{ __('app.hero.reduce_motion') }}
                </button>
            </div>
        </div>
    </div>

    {{-- Primary Navigation --}}
    <header class="bg-white border-b border-[#E2D7C5] sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-[#5E1914] font-display text-2xl font-bold tracking-tight">
                <img src="{{ asset('images/cambodia-india-vishnu-logo.jpeg') }}"
                     alt="{{ config('temple.brand.name') }} logo"
                     class="h-12 w-12 shrink-0 object-contain"
                     width="48"
                     height="48">
                <span>{{ config('temple.brand.name') }}</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium" aria-label="Primary">
                <a href="{{ route('home') }}" class="hover:text-[#5E1914] {{ request()->routeIs('home') ? 'text-[#5E1914] font-semibold' : '' }}">{{ __('app.nav.home') }}</a>
                <a href="{{ route('campaigns.index') }}" class="hover:text-[#5E1914] {{ request()->routeIs('campaigns.*') ? 'text-[#5E1914] font-semibold' : '' }}">{{ __('app.nav.donations') }}</a>
                <a href="{{ route('blog.index') }}" class="hover:text-[#5E1914] {{ request()->routeIs('blog.*') ? 'text-[#5E1914] font-semibold' : '' }}">{{ __('app.nav.blog') }}</a>
                <a href="{{ route('pages.show', 'about') }}" class="hover:text-[#5E1914]">{{ __('app.nav.about') }}</a>
                <a href="{{ route('pages.show', 'transparency') }}" class="hover:text-[#5E1914]">{{ __('app.nav.transparency') }}</a>
                <a href="{{ route('contact') }}" class="hover:text-[#5E1914]">{{ __('app.nav.support') }}</a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                @auth
                    @if(auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-tertiary text-xs">{{ __('app.nav.admin_dashboard') }}</a>
                    @endif
                    <a href="{{ route('donor.dashboard') }}" class="btn btn-secondary text-xs">{{ __('app.nav.donor_dashboard') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-[#5C534E] hover:text-[#5E1914] px-2 py-2 cursor-pointer">{{ __('app.nav.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-[#5C534E] hover:text-[#5E1914] px-2 py-2">{{ __('app.nav.login') }}</a>
                    <a href="{{ route('campaigns.index') }}" class="btn btn-primary text-sm">{{ __('app.hero.primary_cta') }}</a>
                @endauth
            </div>

            <button type="button"
                    id="mobile-menu-open"
                    class="md:hidden inline-flex items-center justify-center p-2.5 rounded-md border border-[#E2D7C5] text-[#231F20]"
                    aria-controls="mobile-drawer"
                    aria-expanded="false"
                    aria-label="Open navigation menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </header>

    {{-- Mobile Navigation Drawer --}}
    <div id="mobile-drawer" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-label="Mobile Navigation">
        <div class="fixed inset-0 bg-black/50" id="mobile-drawer-backdrop"></div>
        <div class="fixed inset-y-0 right-0 w-72 max-w-full bg-[#FAF6EE] shadow-xl p-6 flex flex-col gap-4 overflow-y-auto">
            <div class="flex items-center justify-between border-b border-[#E2D7C5] pb-3">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-xl font-bold text-[#5E1914]">
                    <img src="{{ asset('images/cambodia-india-vishnu-logo.jpeg') }}"
                         alt=""
                         class="h-10 w-10 object-contain"
                         width="40"
                         height="40">
                    <span>{{ config('temple.brand.name') }}</span>
                </a>
                <button type="button" id="mobile-menu-close" class="p-2 rounded border border-[#E2D7C5]" aria-label="Close navigation menu">✕</button>
            </div>
            <nav class="flex flex-col gap-3 text-base font-medium">
                <a href="{{ route('home') }}" class="py-1.5">{{ __('app.nav.home') }}</a>
                <a href="{{ route('campaigns.index') }}" class="py-1.5">{{ __('app.nav.donations') }}</a>
                <a href="{{ route('blog.index') }}" class="py-1.5">{{ __('app.nav.blog') }}</a>
                <a href="{{ route('pages.show', 'about') }}" class="py-1.5">{{ __('app.nav.about') }}</a>
                <a href="{{ route('pages.show', 'transparency') }}" class="py-1.5">{{ __('app.nav.transparency') }}</a>
                <a href="{{ route('contact') }}" class="py-1.5">{{ __('app.nav.support') }}</a>
                <hr class="border-[#E2D7C5]">
                @auth
                    @if(auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-tertiary">{{ __('app.nav.admin_dashboard') }}</a>
                    @endif
                    <a href="{{ route('donor.dashboard') }}" class="btn btn-secondary">{{ __('app.nav.donor_dashboard') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-tertiary w-full">{{ __('app.nav.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">{{ __('app.nav.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">{{ __('app.nav.register') }}</a>
                @endauth
            </nav>
        </div>
    </div>

    <main id="main-content" class="flex-1">
        @if(session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <x-alert type="success" :message="session('status')" />
            </div>
        @endif

        @if($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <x-alert type="error" :message="$errors->first()" />
            </div>
        @endif

        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-[#231F20] text-[#FAF6EE] mt-16 border-t border-[#43100C]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/cambodia-india-vishnu-logo.jpeg') }}"
                         alt=""
                         class="h-16 w-16 rounded-full bg-white p-1 object-contain"
                         width="64"
                         height="64"
                         loading="lazy">
                    <h2 class="font-display text-2xl font-bold text-[#E8D59E]">{{ config('temple.brand.name') }}</h2>
                </div>
                <p class="mt-2 text-sm text-[#E2D7C5]">{{ config('temple.brand.legal_name') }}</p>
                <p class="mt-1 text-xs text-[#C5B9AE]">{{ config('temple.brand.address') }}</p>
                <p class="mt-1 text-xs text-[#C5B9AE]">Reg: {{ config('temple.brand.registration_number') }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-[#E8D59E]">Explore</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('temples.index') }}" class="hover:underline">{{ __('app.nav.temples') }}</a></li>
                    <li><a href="{{ route('campaigns.index') }}" class="hover:underline">{{ __('app.nav.donations') }}</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:underline">{{ __('app.nav.blog') }}</a></li>
                    <li><a href="{{ route('pages.show', 'transparency') }}" class="hover:underline">{{ __('app.nav.transparency') }}</a></li>
                    <li><a href="{{ route('pages.show', 'faq') }}" class="hover:underline">{{ __('app.footer.faq') }}</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:underline">{{ __('app.nav.support') }}</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-[#E8D59E]">Governance & Policies</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('pages.show', 'privacy-policy') }}" class="hover:underline">{{ __('app.footer.privacy') }}</a></li>
                    <li><a href="{{ route('pages.show', 'terms') }}" class="hover:underline">{{ __('app.footer.terms') }}</a></li>
                    <li><a href="{{ route('pages.show', 'refund-policy') }}" class="hover:underline">{{ __('app.footer.refund') }}</a></li>
                    <li><a href="{{ route('pages.show', 'donation-policy') }}" class="hover:underline">{{ __('app.footer.donation_policy') }}</a></li>
                    <li><a href="{{ route('pages.show', 'cookie-notice') }}" class="hover:underline">{{ __('app.footer.cookie') }}</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-[#3A3334] py-4 px-4 text-center text-xs text-[#C5B9AE]">
            &copy; {{ date('Y') }} {{ config('temple.brand.name') }}. All rights reserved.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

