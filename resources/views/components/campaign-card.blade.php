@props(['campaign'])
@php($raised = $campaign->confirmedRaisedPaise())
@php($progress = $campaign->progressPercentage())
<article class="card-sacred p-5 flex flex-col justify-between gap-4">
    <div>
        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
            <span class="badge badge-active">{{ $campaign->category?->localizedName() }}</span>
            <span class="text-xs font-medium text-[#5C534E]">{{ $campaign->status->label() }}</span>
        </div>
        <h3 class="font-display text-2xl font-bold text-[#231F20] leading-snug">
            <a href="{{ route('campaigns.show', $campaign->slug) }}" class="hover:text-[#5E1914]">
                {{ $campaign->localizedTitle() }}
            </a>
        </h3>
        @if($campaign->temple)
            <p class="text-xs text-[#5E1914] font-medium mt-1">{{ $campaign->temple->localizedName() }}</p>
        @endif
        <p class="text-sm text-[#5C534E] mt-2 line-clamp-3">{{ $campaign->localizedDescription() }}</p>
    </div>

    <div class="space-y-3">
        @if($campaign->goal_amount_paise > 0)
            <div>
                <div class="flex justify-between text-xs font-medium text-[#231F20] mb-1">
                    <span>Verified Raised: ₹{{ number_format($raised / 100, 0) }}</span>
                    <span>Goal: ₹{{ number_format($campaign->goal_amount_paise / 100, 0) }} ({{ $progress }}%)</span>
                </div>
                <div class="w-full h-2 bg-[#F3ECE0] rounded-full overflow-hidden">
                    <div class="h-full bg-[#C59B27]" style="width: {{ $progress }}%"></div>
                </div>
            </div>
        @endif

        <div class="flex items-center justify-between gap-2 pt-2 border-t border-[#E2D7C5]">
            <a href="{{ route('campaigns.show', $campaign->slug) }}" class="text-sm font-medium text-[#5C534E] hover:text-[#5E1914]">
                Details
            </a>
            @if($campaign->isAcceptingDonations())
                <a href="{{ route('donations.checkout', $campaign->slug) }}" class="btn btn-primary text-sm">
                    {{ __('app.hero.primary_cta') }}
                </a>
            @else
                <span class="text-xs text-[#5C534E]">Closed</span>
            @endif
        </div>
    </div>
</article>

