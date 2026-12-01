<x-layouts.app :title="$page->localizedTitle()" :description="$page->meta_description ?? $page->localizedTitle()">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-breadcrumb :items="[$page->localizedTitle() => null]" />

        <article class="card-sacred p-6 sm:p-10">
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#231F20]">{{ $page->localizedTitle() }}</h1>
            <div class="mt-6 text-base text-[#231F20] whitespace-pre-line leading-relaxed">
                {{ $page->localizedBody() }}
            </div>
        </article>
    </div>
</x-layouts.app>

