@props(['temple'])
@php($primary = $temple->primaryImage())
<article class="card-sacred temple-3d-card overflow-hidden flex flex-col" data-temple-3d-card>
    <div class="temple-3d-image aspect-[16/10] bg-[#F3ECE0] overflow-hidden">
        @if($primary)
            <img src="{{ $primary->file_path }}"
                 alt="{{ $primary->localizedAltText() }}"
                 width="640" height="400"
                 loading="lazy"
                 class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
        @else
            <img src="/images/samples/temple-1.svg"
                 alt="{{ $temple->localizedName() }}"
                 width="640" height="400"
                 loading="lazy"
                 class="w-full h-full object-cover">
        @endif
    </div>
    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-2">
                @if($temple->is_verified)
                    <span class="badge badge-verified">Verified</span>
                @endif
                <span class="text-xs text-[#5C534E]">{{ $temple->district }}, {{ $temple->state }}</span>
            </div>
            <h3 class="font-display text-2xl font-bold text-[#231F20] leading-snug">
                <a href="{{ route('temples.show', $temple->slug) }}" class="hover:text-[#5E1914]">
                    {{ $temple->localizedName() }}
                </a>
            </h3>
            <p class="text-xs font-medium text-[#5E1914] mt-1">{{ $temple->localizedDeity() }}</p>
            <p class="text-sm text-[#5C534E] mt-2 line-clamp-3">{{ $temple->localizedShortDescription() }}</p>
        </div>
        <div class="pt-2 border-t border-[#E2D7C5] flex items-center justify-between">
            <a href="{{ route('temples.show', $temple->slug) }}" class="text-sm font-semibold text-[#5E1914] hover:underline">
                View Shrine & Sevas →
            </a>
        </div>
    </div>
</article>

