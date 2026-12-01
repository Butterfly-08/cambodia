<x-layouts.app title="Donor Dashboard" :noindex="true">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#231F20]">Namaste, {{ $user->name }}</h1>
                <p class="text-sm text-[#5C534E]">Your personal donation history, official receipts, and privacy preferences.</p>
            </div>
            <a href="{{ route('campaigns.index') }}" class="btn btn-primary">Make a Contribution</a>
        </div>

        {{-- Summary Metrics --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="card-sacred p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#5C534E]">Confirmed Lifetime Total</p>
                <p class="font-display text-3xl font-bold text-[#5E1914] mt-1">₹{{ number_format($lifetimeConfirmedPaise / 100, 2) }}</p>
            </div>
            <div class="card-sacred p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#5C534E]">Confirmed Donations</p>
                <p class="font-display text-3xl font-bold text-[#231F20] mt-1">{{ $confirmedCount }}</p>
            </div>
            <div class="card-sacred p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#5C534E]">Need Help?</p>
                <p class="text-xs text-[#5C534E] mt-1">Missing receipt or duplicate charge?</p>
                <a href="{{ route('contact') }}" class="text-sm font-semibold text-[#5E1914] hover:underline mt-1 inline-block">Contact Support →</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Donation History --}}
            <div class="lg:col-span-8 card-sacred p-6">
                <h2 class="font-display text-2xl font-bold text-[#231F20] mb-4">Donation History</h2>
                @if($orders->isEmpty())
                    <x-empty-state title="No donations yet" description="Your confirmed and pending contributions will appear here." :actionUrl="route('campaigns.index')" actionLabel="Explore Campaigns" />
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs uppercase text-[#5C534E] border-b border-[#E2D7C5]">
                                <tr>
                                    <th class="py-2 pr-3">Reference</th>
                                    <th class="py-2 pr-3">Campaign</th>
                                    <th class="py-2 pr-3">Amount</th>
                                    <th class="py-2 pr-3">Status</th>
                                    <th class="py-2">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3ECE0]">
                                @foreach($orders as $order)
                                    <tr>
                                        <td class="py-3 pr-3 font-mono text-xs">{{ $order->reference }}</td>
                                        <td class="py-3 pr-3">
                                            <div class="font-semibold">{{ $order->campaign_title_snapshot }}</div>
                                            <div class="text-xs text-[#5C534E]">{{ $order->created_at->timezone('Asia/Kolkata')->format('d M Y') }}</div>
                                        </td>
                                        <td class="py-3 pr-3 font-semibold">{{ $order->formattedAmount() }}</td>
                                        <td class="py-3 pr-3">
                                            <span class="badge {{ $order->status === \App\Enums\DonationOrderStatus::Confirmed ? 'badge-verified' : ($order->status->isRetryable() ? 'badge-pending' : 'badge-danger') }}">
                                                {{ $order->status->label() }}
                                            </span>
                                        </td>
                                        <td class="py-3">
                                            @if($order->status === \App\Enums\DonationOrderStatus::Confirmed && $order->receipt)
                                                <a href="{{ route('receipts.download', $order->receipt) }}" class="text-xs font-semibold text-[#5E1914] hover:underline">PDF Receipt</a>
                                            @elseif($order->status->isRetryable())
                                                <form method="POST" action="{{ route('donations.retry', $order->reference) }}">
                                                    @csrf
                                                    <button type="submit" class="text-xs font-semibold text-[#9A5B13] hover:underline">Retry Payment</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">{{ $orders->links() }}</div>
                @endif
            </div>

            {{-- Profile & Preferences --}}
            <aside class="lg:col-span-4 space-y-6">
                <form method="POST" action="{{ route('donor.profile.update') }}" class="card-sacred p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <h2 class="font-display text-2xl font-bold text-[#231F20]">Profile & Preferences</h2>
                    <div>
                        <label for="legal_name" class="block text-xs font-semibold mb-1">Legal Name *</label>
                        <input type="text" id="legal_name" name="legal_name" required class="input-field text-sm" value="{{ old('legal_name', $profile->legal_name) }}">
                    </div>
                    <div>
                        <label for="phone" class="block text-xs font-semibold mb-1">Phone</label>
                        <input type="text" id="phone" name="phone" class="input-field text-sm" value="{{ old('phone', $profile->phone) }}">
                    </div>
                    <div>
                        <label for="preferred_locale" class="block text-xs font-semibold mb-1">Preferred Language</label>
                        <select id="preferred_locale" name="preferred_locale" class="input-field text-sm">
                            <option value="en" @selected($user->preferred_locale === 'en')>English</option>
                            <option value="ta" @selected($user->preferred_locale === 'ta')>தமிழ் (Tamil)</option>
                            <option value="km" @selected($user->preferred_locale === 'km')>ខ្មែរ (Khmer / Cambodia)</option>
                        </select>
                    </div>
                    <label class="flex items-start gap-2 text-xs cursor-pointer">
                        <input type="hidden" name="is_anonymous_by_default" value="0">
                        <input type="checkbox" name="is_anonymous_by_default" value="1" @checked($profile->is_anonymous_by_default)>
                        <span>Default to anonymous display on public lists</span>
                    </label>
                    <label class="flex items-start gap-2 text-xs cursor-pointer">
                        <input type="hidden" name="marketing_opt_in" value="0">
                        <input type="checkbox" name="marketing_opt_in" value="1" @checked($profile->marketing_opt_in)>
                        <span>Receive occasional temple festival updates</span>
                    </label>
                    <label class="flex items-start gap-2 text-xs cursor-pointer">
                        <input type="hidden" name="reduced_motion_preference" value="0">
                        <input type="checkbox" name="reduced_motion_preference" value="1" @checked($user->reduced_motion_preference)>
                        <span>Prefer reduced motion / static 3D scene</span>
                    </label>
                    <button type="submit" class="btn btn-primary w-full text-sm">Save Preferences</button>
                </form>

                <div class="card-sacred p-6 space-y-3">
                    <h3 class="text-sm font-bold text-[#9B1C1C]">Deactivate Account</h3>
                    <p class="text-xs text-[#5C534E]">Deactivating disables login while retaining legally required donation and receipt records.</p>
                    <form method="POST" action="{{ route('donor.deactivate') }}" onsubmit="return confirm('Deactivate your account?');">
                        @csrf
                        <button type="submit" class="btn btn-danger w-full text-xs">Deactivate Account</button>
                    </form>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>

