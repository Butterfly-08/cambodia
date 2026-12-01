<x-layouts.app :title="$campaign->localizedTitle()" :description="$campaign->localizedDescription()">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-breadcrumb :items="[__('app.nav.donations') => route('campaigns.index'), $campaign->localizedTitle() => null]" />

        <div class="card-sacred p-6 sm:p-10 space-y-6">
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge badge-active">{{ $campaign->category?->localizedName() }}</span>
                <span class="badge {{ $campaign->is_restricted ? 'badge-pending' : 'badge-verified' }}">
                    {{ $campaign->is_restricted ? 'Restricted / Earmarked Purpose' : 'General Temple Fund' }}
                </span>
                <span class="text-xs text-[#5C534E]">Status: {{ $campaign->status->label() }}</span>
            </div>

            <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#231F20]">{{ $campaign->localizedTitle() }}</h1>

            @if($campaign->temple)
                <p class="text-sm font-medium text-[#5E1914]">
                    Beneficiary Shrine:
                    <a href="{{ route('temples.show', $campaign->temple->slug) }}" class="underline">{{ $campaign->temple->localizedName() }}</a>
                </p>
            @endif

            <p class="text-base text-[#231F20] whitespace-pre-line">{{ $campaign->localizedDescription() }}</p>

            @if($campaign->localizedImpactDetails())
                <div class="bg-[#FAF6EE] border border-[#E2D7C5] rounded-lg p-4">
                    <h2 class="text-sm font-bold text-[#5E1914]">How Funds Are Used</h2>
                    <p class="text-sm text-[#5C534E] mt-1">{{ $campaign->localizedImpactDetails() }}</p>
                </div>
            @endif

            @php($raised = $campaign->confirmedRaisedPaise())
            @php($progress = $campaign->progressPercentage())
            @if($campaign->goal_amount_paise > 0)
                <div class="bg-white border border-[#E2D7C5] rounded-lg p-4">
                    <div class="flex justify-between text-sm font-semibold mb-2">
                        <span>Verified Raised: ₹{{ number_format($raised / 100, 2) }}</span>
                        <span>Goal: ₹{{ number_format($campaign->goal_amount_paise / 100, 2) }} ({{ $progress }}%)</span>
                    </div>
                    <div class="w-full h-3 bg-[#F3ECE0] rounded-full overflow-hidden">
                        <div class="h-full bg-[#C59B27]" style="width: {{ $progress }}%"></div>
                    </div>
                </div>
            @endif

            @if($campaign->isAcceptingDonations())
                <div class="pt-4 border-t border-[#E2D7C5]">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#5C534E] mb-3">Quick Suggested Amounts</p>
                    <div class="flex flex-wrap gap-3">
                        @foreach($campaign->suggested_amounts ?? [251, 501, 1001, 2501] as $amt)
                            <a href="{{ route('donations.checkout', ['campaign' => $campaign->slug, 'amount' => $amt]) }}" class="btn btn-secondary">
                                ₹{{ number_format($amt) }}
                            </a>
                        @endforeach
                        <a href="{{ route('donations.checkout', $campaign->slug) }}" class="btn btn-primary">
                            Custom Amount / {{ __('app.hero.primary_cta') }}
                        </a>
                    </div>
                </div>
            @else
                <x-alert type="warning" message="{{ __('donations.campaign_closed') }}" />
            @endif
        </div>
    </div>
</x-layouts.app>

