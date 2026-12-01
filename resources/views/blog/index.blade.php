<x-layouts.app title="Blog" description="Stories and practical guides on temple heritage, community seva, and giving with confidence.">
    <section class="bg-[#43100C] text-[#FAF6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
            <p class="text-xs uppercase tracking-widest text-[#E8D59E] font-semibold">Cambodia Journal</p>
            <h1 class="font-display text-4xl sm:text-5xl font-bold mt-3">Stories of seva and heritage</h1>
            <p class="mt-4 max-w-2xl text-sm sm:text-base text-[#E2D7C5]">
                Read practical guides and community stories about caring for sacred places and supporting meaningful seva.
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
                <article class="card-sacred p-6 sm:p-7 flex flex-col">
                    <p class="text-xs uppercase tracking-widest text-[#9A5B13] font-semibold">{{ $post['category'] }}</p>
                    <h2 class="font-display text-2xl font-bold text-[#231F20] mt-3">{{ $post['title'] }}</h2>
                    <p class="text-sm text-[#5C534E] mt-3 flex-1">{{ $post['excerpt'] }}</p>
                    <div class="flex items-center justify-between gap-3 mt-6 text-xs text-[#5C534E]">
                        <time datetime="{{ $post['published_at'] }}">{{ \Illuminate\Support\Carbon::parse($post['published_at'])->format('M j, Y') }}</time>
                        <span>{{ $post['reading_time'] }}</span>
                    </div>
                    <a href="{{ route('blog.show', $post['slug']) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#5E1914] hover:underline">
                        Read more <span aria-hidden="true">→</span>
                    </a>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.app>
