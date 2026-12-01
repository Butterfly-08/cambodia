<x-layouts.app :title="$post['title']" :description="$post['excerpt']">
    <article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <x-breadcrumb :items="['Blog' => route('blog.index'), $post['title'] => null]" />

        <header class="card-sacred p-6 sm:p-10">
            <p class="text-xs uppercase tracking-widest text-[#9A5B13] font-semibold">{{ $post['category'] }}</p>
            <h1 class="font-display text-3xl sm:text-5xl font-bold text-[#231F20] mt-3">{{ $post['title'] }}</h1>
            <p class="text-base text-[#5C534E] mt-4">{{ $post['excerpt'] }}</p>
            <div class="flex items-center gap-4 mt-6 text-xs text-[#5C534E]">
                <time datetime="{{ $post['published_at'] }}">{{ \Illuminate\Support\Carbon::parse($post['published_at'])->format('M j, Y') }}</time>
                <span>{{ $post['reading_time'] }}</span>
            </div>
        </header>

        <div class="mt-8 space-y-5 text-base leading-relaxed text-[#231F20]">
            @foreach($post['body'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        <a href="{{ route('blog.index') }}" class="mt-10 inline-flex items-center gap-2 text-sm font-semibold text-[#5E1914] hover:underline">
            <span aria-hidden="true">←</span> Back to the blog
        </a>
    </article>
</x-layouts.app>
