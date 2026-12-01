@props(['title', 'description', 'actionUrl' => null, 'actionLabel' => null])
<div class="card-sacred p-10 text-center max-w-xl mx-auto my-8">
    <h2 class="font-display text-2xl font-bold text-[#231F20]">{{ $title }}</h2>
    <p class="text-sm text-[#5C534E] mt-2">{{ $description }}</p>
    @if($actionUrl && $actionLabel)
        <div class="mt-5">
            <a href="{{ $actionUrl }}" class="btn btn-secondary">{{ $actionLabel }}</a>
        </div>
    @endif
</div>

