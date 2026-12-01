<x-layouts.app :title="__('app.nav.home')" description="Discover verified heritage temples, sponsor daily Annadanam and Pooja sevas, and receive official receipts.">
    @if($heroNotice)
        <div class="bg-[#F3ECE0] border-b border-[#E2D7C5] text-center text-xs text-[#5E1914] py-2 px-4 font-medium">
            {{ $heroNotice }}
        </div>
    @endif

    {{-- 3D Temple Hero with WebGL Fallback & Poster --}}
    <section class="relative overflow-hidden bg-[#43100C] text-[#FAF6EE] min-h-[480px] lg:min-h-[540px] flex items-center">
        @php($heroTempleImage = $featuredTemples->first()?->primaryImage())
        <img src="/images/samples/hero-poster.svg"
             alt=""
             aria-hidden="true"
             id="hero-poster"
             class="absolute inset-0 w-full h-full object-cover opacity-30 pointer-events-none">

        <canvas id="temple-hero-canvas"
                data-temple-image="{{ $heroTempleImage?->file_path }}"
                aria-hidden="true"
                tabindex="-1"
                class="absolute inset-0 w-full h-full pointer-events-none"></canvas>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 grid grid-cols-1 md:grid-cols-[minmax(0,1.05fr)_minmax(0,.95fr)] gap-6 lg:gap-8 items-center">
            <div class="bg-[#231F20]/65 backdrop-blur-[2px] p-5 sm:p-7 lg:p-8 rounded-2xl border border-[#C59B27]/35 min-w-0">
                <p class="text-[11px] sm:text-xs leading-relaxed uppercase tracking-wider sm:tracking-widest text-[#E8D59E] font-semibold break-words">
                    {{ __('app.hero.eyebrow') }}
                </p>
                <h1 class="hero-heading font-display text-3xl sm:text-4xl md:text-3xl lg:text-4xl xl:text-5xl font-bold text-white mt-3 leading-[1.12] sm:leading-[1.08] break-words">
                    {{ __('app.hero.title') }}
                </h1>
                <p class="hero-subtitle mt-4 text-sm sm:text-base lg:text-lg leading-relaxed text-[#F3ECE0] max-w-2xl break-words">
                    {{ __('app.hero.subtitle') }}
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('campaigns.index') }}" class="btn btn-primary bg-[#C59B27] border-[#C59B27] text-[#231F20] hover:bg-[#E8D59E]">
                        {{ __('app.hero.primary_cta') }}
                    </a>
                    <a href="{{ route('temples.index') }}" class="btn btn-secondary bg-transparent text-white border-[#E8D59E] hover:bg-white/10">
                        {{ __('app.hero.secondary_cta') }}
                    </a>
                </div>
            </div>
            <div>
                <video id="temple-hero-video"
                       class="block w-full aspect-video object-cover rounded-2xl border border-[#E8D59E]/50 shadow-2xl"
                       autoplay muted loop playsinline preload="metadata"
                       data-motion-video
                       poster="/images/samples/hero-poster.svg"
                       aria-hidden="true"
                       tabindex="-1">
                    <source src="{{ asset('videos/gemini-generated-video.mp4') }}" type="video/mp4">
                </video>
            </div>
        </div>
    </section>

    {{-- Featured Temples --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14" data-reveal>
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#231F20]">{{ __('app.sections.featured_temples') }}</h2>
                <p class="text-sm text-[#5C534E] mt-1">{{ __('app.sections.featured_temples_desc') }}</p>
            </div>
            <a href="{{ route('temples.index') }}" class="text-sm font-semibold text-[#5E1914] hover:underline">View All Temples →</a>
        </div>
        @if($featuredTemples->isEmpty())
            <x-empty-state title="No temples published yet" description="Published temple profiles will appear here once approved by content administrators." />
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($featuredTemples as $temple)
                    <x-temple-card :temple="$temple" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Temple Story Video --}}
    <section class="bg-[#231F20] text-[#FAF6EE] py-14 sm:py-18" data-reveal>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-5">
                <p class="text-xs uppercase tracking-widest text-[#E8D59E] font-semibold">{{ __('app.sections.temple_story_eyebrow') }}</p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold mt-3">{{ __('app.sections.temple_story_title') }}</h2>
                <p class="mt-4 text-sm sm:text-base text-[#E2D7C5]">{{ __('app.sections.temple_story_desc') }}</p>
            </div>
            <div class="lg:col-span-7 overflow-hidden rounded-2xl border border-[#C59B27]/40 shadow-2xl">
                <video class="block w-full aspect-video bg-[#120D0D] object-cover"
                       autoplay muted loop playsinline preload="metadata"
                       data-motion-video
                       aria-hidden="true"
                       tabindex="-1">
                    <source src="{{ asset('videos/gemini-generated-video.mp4') }}" type="video/mp4">
                </video>
            </div>
        </div>
    </section>

    {{-- Donation Categories --}}
    <section class="bg-[#F3ECE0] border-y border-[#E2D7C5] py-14" data-reveal>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-8">
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#231F20]">{{ __('app.sections.donation_categories') }}</h2>
                <p class="text-sm text-[#5C534E] mt-1">{{ __('app.sections.donation_categories_desc') }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach($categories as $category)
                    <a href="{{ route('campaigns.index', ['category' => $category->slug]) }}" class="card-sacred p-5 flex flex-col justify-between hover:border-[#C59B27]">
                        <div>
                            <span class="badge {{ $category->is_restricted ? 'badge-active' : 'badge-verified' }} mb-3">
                                {{ $category->is_restricted ? 'Earmarked' : 'General' }}
                            </span>
                            <h3 class="font-display text-xl font-bold text-[#231F20]">{{ $category->localizedName() }}</h3>
                            <p class="text-xs text-[#5C534E] mt-2">{{ $category->localizedDescription() }}</p>
                        </div>
                        <span class="text-xs font-semibold text-[#5E1914] mt-4">Explore →</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Active Campaigns --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14" data-reveal>
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#231F20]">{{ __('app.sections.active_campaigns') }}</h2>
            </div>
            <a href="{{ route('campaigns.index') }}" class="text-sm font-semibold text-[#5E1914] hover:underline">All Campaigns →</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($featuredCampaigns as $campaign)
                <x-campaign-card :campaign="$campaign" />
            @endforeach
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-14" data-reveal>
        <div class="bg-[#5E1914] text-[#FAF6EE] rounded-2xl p-8 sm:p-12 text-center shadow-md">
            <h2 class="font-display text-3xl sm:text-4xl font-bold">{{ __('app.sections.final_cta_title') }}</h2>
            <p class="mt-3 text-sm sm:text-base text-[#F3ECE0] max-w-2xl mx-auto">{{ __('app.sections.final_cta_desc') }}</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('campaigns.index') }}" class="btn bg-[#C59B27] text-[#231F20] hover:bg-[#E8D59E]">{{ __('app.hero.primary_cta') }}</a>
                <a href="{{ route('pages.show', 'faq') }}" class="btn border border-[#E8D59E] text-white hover:bg-white/10">{{ __('app.footer.faq') }}</a>
            </div>
        </div>
    </section>
</x-layouts.app>

