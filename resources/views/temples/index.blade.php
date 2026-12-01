<x-layouts.app :title="__('app.nav.temples')" description="Search and filter verified temples by state, district, deity, and supported donation category.">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-breadcrumb :items="[__('app.nav.temples') => null]" />

        <div class="mb-8">
            <h1 class="font-display text-4xl font-bold text-[#231F20]">{{ __('app.nav.temples') }}</h1>
            <p class="text-sm text-[#5C534E] mt-1">Browse published shrine records and active stewardship initiatives.</p>
        </div>

        <form method="GET" action="{{ route('temples.index') }}" class="card-sacred p-5 mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
            <div class="lg:col-span-2">
                <label for="q" class="block text-xs font-semibold text-[#231F20] mb-1">Search Temple or District</label>
                <input type="search" id="q" name="q" value="{{ $search }}" placeholder="e.g. Thanjavur, Shiva..." class="input-field text-sm">
            </div>
            <div>
                <label for="state" class="block text-xs font-semibold text-[#231F20] mb-1">State</label>
                <select id="state" name="state" class="input-field text-sm">
                    <option value="">All States</option>
                    @foreach($states as $s)
                        <option value="{{ $s }}" @selected($state === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="deity" class="block text-xs font-semibold text-[#231F20] mb-1">Deity</label>
                <select id="deity" name="deity" class="input-field text-sm">
                    <option value="">All Deities</option>
                    @foreach($deities as $d)
                        <option value="{{ $d }}" @selected($deity === $d)>{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="category" class="block text-xs font-semibold text-[#231F20] mb-1">Seva Category</label>
                <select id="category" name="category" class="input-field text-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>{{ $cat->localizedName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn btn-primary w-full text-sm">Filter</button>
                <a href="{{ route('temples.index') }}" class="btn btn-tertiary text-sm">Reset</a>
            </div>
        </form>

        @if($temples->isEmpty())
            <x-empty-state
                title="No matching temples found"
                description="Try clearing your search filters or exploring all published temples."
                :actionUrl="route('temples.index')"
                actionLabel="Show All Temples" />
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($temples as $temple)
                    <x-temple-card :temple="$temple" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $temples->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

