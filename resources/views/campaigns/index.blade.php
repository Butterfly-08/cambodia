<x-layouts.app :title="__('app.nav.donations')" description="Explore general temple donations, Annadanam, Pooja sponsorships, and renovation campaigns.">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-breadcrumb :items="[__('app.nav.donations') => null]" />

        <div class="mb-8">
            <h1 class="font-display text-4xl font-bold text-[#231F20]">{{ __('app.nav.donations') }}</h1>
            <p class="text-sm text-[#5C534E] mt-1">Select a category or campaign to contribute with full purpose clarity.</p>
        </div>

        <div class="flex flex-wrap gap-2 mb-8" role="navigation" aria-label="Donation Categories">
            <a href="{{ route('campaigns.index') }}"
               class="btn text-sm {{ $categorySlug === '' ? 'btn-primary' : 'btn-tertiary' }}">
                All Categories
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('campaigns.index', ['category' => $cat->slug]) }}"
                   class="btn text-sm {{ $categorySlug === $cat->slug ? 'btn-primary' : 'btn-tertiary' }}">
                    {{ $cat->localizedName() }}
                </a>
            @endforeach
        </div>

        @if($campaigns->isEmpty())
            <x-empty-state
                title="No campaigns in this category"
                description="Please check back soon or explore other active donation categories."
                :actionUrl="route('campaigns.index')"
                actionLabel="View All Campaigns" />
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($campaigns as $campaign)
                    <x-campaign-card :campaign="$campaign" />
                @endforeach
            </div>
            <div class="mt-8">{{ $campaigns->links() }}</div>
        @endif
    </div>
</x-layouts.app>

