@props(['items' => []])
<nav aria-label="Breadcrumb" class="text-xs text-[#5C534E] mb-4">
    <ol class="flex flex-wrap items-center gap-1.5">
        <li><a href="{{ route('home') }}" class="hover:underline">{{ __('app.nav.home') }}</a></li>
        @foreach($items as $label => $url)
            <li aria-hidden="true">/</li>
            @if($url)
                <li><a href="{{ $url }}" class="hover:underline">{{ $label }}</a></li>
            @else
                <li aria-current="page" class="text-[#231F20] font-semibold">{{ $label }}</li>
            @endif
        @endforeach
    </ol>
</nav>

