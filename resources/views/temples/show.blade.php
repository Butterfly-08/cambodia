<x-layouts.app :title="$temple->localizedName()" :description="$temple->localizedShortDescription()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-breadcrumb :items="[__('app.nav.temples') => route('temples.index'), $temple->localizedName() => null]" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-6">
                <div class="card-sacred overflow-hidden">
                    @php($primary = $temple->primaryImage())
                    <img src="{{ $primary?->file_path ?? '/images/samples/temple-1.svg' }}"
                         alt="{{ $primary?->localizedAltText() ?? $temple->localizedName() }}"
                         width="960" height="540"
                         class="w-full h-72 sm:h-96 object-cover bg-[#F3ECE0]">
                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            @if($temple->is_verified)
                                <span class="badge badge-verified">Administrator Verified</span>
                            @endif
                            <span class="badge badge-active">{{ $temple->localizedDeity() }}</span>
                            <span class="text-xs text-[#5C534E]">{{ $temple->district }}, {{ $temple->state }}</span>
                        </div>
                        <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#231F20]">{{ $temple->localizedName() }}</h1>
                        <p class="mt-3 text-base text-[#5C534E]">{{ $temple->localizedShortDescription() }}</p>

                        @if($temple->localizedHistory())
                            <div class="mt-6 pt-6 border-t border-[#E2D7C5]">
                                <h2 class="font-display text-2xl font-bold text-[#231F20]">Heritage & Overview</h2>
                                <p class="mt-2 text-sm text-[#5C534E] whitespace-pre-line">{{ $temple->localizedHistory() }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Associated Donation Campaigns --}}
                <div>
                    <h2 class="font-display text-3xl font-bold text-[#231F20] mb-4">Seva & Donation Campaigns</h2>
                    @if($temple->campaigns->isEmpty())
                        <x-empty-state title="No active campaigns" description="There are currently no active donation campaigns for this temple." />
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($temple->campaigns as $campaign)
                                <x-campaign-card :campaign="$campaign" />
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sidebar: Verified Timings, Rituals, Address, Report Issue --}}
            <aside class="lg:col-span-4 space-y-6">
                <div class="card-sacred p-6 space-y-4">
                    <h2 class="font-display text-2xl font-bold text-[#231F20]">Shrine Information</h2>
                    @if($temple->is_verified && $temple->address)
                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#5C534E]">Verified Address</h3>
                            <p class="text-sm text-[#231F20] mt-1">{{ $temple->address }}</p>
                            @if($temple->map_url)
                                <a href="{{ $temple->map_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-[#5E1914] hover:underline mt-1 inline-block">Open Map →</a>
                            @endif
                        </div>
                    @endif

                    @if($temple->is_verified && $temple->timings)
                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#5C534E]">Darshan Timings</h3>
                            <p class="text-sm text-[#231F20] mt-1">{{ $temple->timings }}</p>
                        </div>
                    @endif

                    @if(!empty($temple->ritual_schedule))
                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-[#5C534E]">Daily Ritual Schedule (IST)</h3>
                            <ul class="mt-2 space-y-2 text-sm">
                                @foreach($temple->ritual_schedule as $ritual)
                                    <li class="flex justify-between border-b border-[#F3ECE0] pb-1">
                                        <span>{{ $ritual['name'] ?? '' }}</span>
                                        <span class="font-semibold text-[#5E1914]">{{ $ritual['time'] ?? '' }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                {{-- Report Incorrect Info --}}
                <div class="card-sacred p-6">
                    <h2 class="font-display text-xl font-bold text-[#231F20]">Report Incorrect Information</h2>
                    <p class="text-xs text-[#5C534E] mt-1">Notice outdated timings or address details? Let our content team know.</p>
                    <form method="POST" action="{{ route('temples.report', $temple->slug) }}" class="mt-4 space-y-3">
                        @csrf
                        <div>
                            <label for="report_name" class="block text-xs font-semibold mb-1">Your Name</label>
                            <input type="text" id="report_name" name="name" required class="input-field text-sm" value="{{ old('name', auth()->user()?->name) }}">
                        </div>
                        <div>
                            <label for="report_email" class="block text-xs font-semibold mb-1">Email</label>
                            <input type="email" id="report_email" name="email" required class="input-field text-sm" value="{{ old('email', auth()->user()?->email) }}">
                        </div>
                        <div>
                            <label for="report_message" class="block text-xs font-semibold mb-1">Correction Details</label>
                            <textarea id="report_message" name="message" rows="3" required class="input-field text-sm"></textarea>
                        </div>
                        <button type="submit" class="btn btn-tertiary w-full text-sm">Submit Report</button>
                    </form>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>

