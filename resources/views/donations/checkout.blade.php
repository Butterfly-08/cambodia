<x-layouts.app title="Donation Checkout" :noindex="true">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        {{-- Accessible Step Progress Indicator --}}
        <nav aria-label="Checkout Progress" class="mb-8">
            <ol class="flex items-center gap-3 text-xs sm:text-sm font-semibold">
                <li class="px-3 py-1.5 rounded-full bg-[#5E1914] text-white" aria-current="step">1. Details & Amount</li>
                <li aria-hidden="true" class="text-[#5C534E]">→</li>
                <li class="px-3 py-1.5 rounded-full bg-[#F3ECE0] text-[#5C534E]">2. Payment Gateway</li>
                <li aria-hidden="true" class="text-[#5C534E]">→</li>
                <li class="px-3 py-1.5 rounded-full bg-[#F3ECE0] text-[#5C534E]">3. Receipt</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8">
                <form method="POST" action="{{ route('donations.store', $campaign->slug) }}" class="card-sacred p-6 sm:p-8 space-y-6" id="donation-checkout-form">
                    @csrf
                    <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $idempotencyKey) }}">

                    <div>
                        <h1 class="font-display text-3xl font-bold text-[#231F20]">Complete Your Contribution</h1>
                        <p class="text-xs text-[#5C534E] mt-1">All fields marked * are required for issuing your official donation receipt.</p>
                    </div>

                    {{-- Amount Selector --}}
                    <fieldset class="space-y-3">
                        <legend class="text-sm font-bold text-[#231F20]">Select Contribution Amount (INR) *</legend>
                        <div class="flex flex-wrap gap-2">
                            @foreach($campaign->suggested_amounts ?? [251, 501, 1001, 2501, 5001] as $amt)
                                <button type="button"
                                        data-suggested-amount="{{ $amt }}"
                                        class="btn btn-tertiary text-sm suggested-amount-btn">
                                    ₹{{ number_format($amt) }}
                                </button>
                            @endforeach
                        </div>
                        <div>
                            <label for="amount_inr" class="block text-xs font-semibold text-[#231F20] mb-1">
                                Amount in ₹ (Min ₹{{ number_format($campaign->min_amount_paise / 100, 0) }} — Max ₹{{ number_format($campaign->max_amount_paise / 100, 0) }})
                            </label>
                            <input type="number"
                                   id="amount_inr"
                                   name="amount_inr"
                                   min="{{ (int) ($campaign->min_amount_paise / 100) }}"
                                   max="{{ (int) ($campaign->max_amount_paise / 100) }}"
                                   step="1"
                                   required
                                   value="{{ old('amount_inr', $prefillAmount ?? ($campaign->suggested_amounts[1] ?? 501)) }}"
                                   class="input-field text-lg font-bold text-[#5E1914]">
                        </div>
                    </fieldset>

                    {{-- Donor Legal Receipt Details --}}
                    <div class="pt-4 border-t border-[#E2D7C5] space-y-4">
                        <h2 class="font-display text-2xl font-bold text-[#231F20]">Receipt Details (Private Accounting Record)</h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="donor_legal_name" class="block text-xs font-semibold mb-1">Legal Full Name *</label>
                                <input type="text" id="donor_legal_name" name="donor_legal_name" required class="input-field text-sm"
                                       value="{{ old('donor_legal_name', $profile?->legal_name ?? $user?->name) }}">
                            </div>
                            <div>
                                <label for="donor_email" class="block text-xs font-semibold mb-1">Email for Receipt Delivery *</label>
                                <input type="email" id="donor_email" name="donor_email" required class="input-field text-sm"
                                       value="{{ old('donor_email', $user?->email) }}">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="donor_phone" class="block text-xs font-semibold mb-1">Phone Number (Optional)</label>
                                <input type="text" id="donor_phone" name="donor_phone" class="input-field text-sm"
                                       value="{{ old('donor_phone', $profile?->phone ?? $user?->phone) }}">
                                <p class="text-[11px] text-[#5C534E] mt-1">Used only if payment gateway or receipt support needs to contact you.</p>
                            </div>
                            <div>
                                <label for="donor_pan" class="block text-xs font-semibold mb-1">PAN (Optional, only if required)</label>
                                <input type="text" id="donor_pan" name="donor_pan" maxlength="10" placeholder="ABCDE1234F" class="input-field text-sm uppercase"
                                       value="{{ old('donor_pan', $profile?->pan_number) }}">
                            </div>
                        </div>

                        <div>
                            <label for="donor_address" class="block text-xs font-semibold mb-1">Address (Optional)</label>
                            <input type="text" id="donor_address" name="donor_address" class="input-field text-sm"
                                   value="{{ old('donor_address', $profile?->address_line) }}">
                        </div>
                    </div>

                    {{-- Sankalpa & Privacy Preferences --}}
                    <div class="pt-4 border-t border-[#E2D7C5] space-y-4">
                        <h2 class="font-display text-2xl font-bold text-[#231F20]">Sankalpa & Privacy Preferences</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="sankalpa_name" class="block text-xs font-semibold mb-1">Sankalpa Name (Optional)</label>
                                <input type="text" id="sankalpa_name" name="sankalpa_name" class="input-field text-sm" value="{{ old('sankalpa_name') }}">
                            </div>
                            <div>
                                <label for="sankalpa_gotra" class="block text-xs font-semibold mb-1">Gotra (Optional)</label>
                                <input type="text" id="sankalpa_gotra" name="sankalpa_gotra" class="input-field text-sm" value="{{ old('sankalpa_gotra') }}">
                            </div>
                        </div>

                        <div class="bg-[#FAF6EE] p-4 rounded-lg border border-[#E2D7C5] space-y-3">
                            <label class="flex items-start gap-2.5 text-sm cursor-pointer">
                                <input type="hidden" name="is_anonymous" value="0">
                                <input type="checkbox" name="is_anonymous" value="1" class="mt-1" @checked(old('is_anonymous', $profile?->is_anonymous_by_default ?? true))>
                                <span>Keep my name anonymous in public donor displays (recommended; your legal receipt remains private and unaffected).</span>
                            </label>
                            <div>
                                <label for="public_display_name" class="block text-xs font-semibold mb-1">Public Display Name (if not anonymous)</label>
                                <input type="text" id="public_display_name" name="public_display_name" class="input-field text-sm"
                                       value="{{ old('public_display_name', $profile?->public_display_name) }}">
                            </div>
                        </div>
                    </div>

                    {{-- Consents --}}
                    <div class="pt-4 border-t border-[#E2D7C5] space-y-3">
                        <label class="flex items-start gap-2.5 text-sm cursor-pointer">
                            <input type="checkbox" name="marketing_opt_in" value="1" class="mt-1" @checked(old('marketing_opt_in', false))>
                            <span>Optional: Send me occasional updates about temple festivals and completed projects.</span>
                        </label>
                        <label class="flex items-start gap-2.5 text-sm font-medium cursor-pointer">
                            <input type="checkbox" name="policy_acknowledged" value="1" required class="mt-1">
                            <span>
                                I acknowledge the
                                <a href="{{ route('pages.show', 'donation-policy') }}" target="_blank" class="underline text-[#5E1914]">Donation Policy</a>,
                                <a href="{{ route('pages.show', 'privacy-policy') }}" target="_blank" class="underline text-[#5E1914]">Privacy Policy</a>, and
                                <a href="{{ route('pages.show', 'refund-policy') }}" target="_blank" class="underline text-[#5E1914]">Refund Policy</a>. *
                            </span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="btn btn-primary w-full sm:w-auto text-base px-8">
                            Continue to Payment →
                        </button>
                    </div>
                </form>
            </div>

            {{-- Order Summary Sidebar --}}
            <aside class="lg:col-span-4">
                <div class="card-sacred p-6 space-y-4 sticky top-24">
                    <h2 class="font-display text-2xl font-bold text-[#231F20]">Donation Summary</h2>
                    <div class="text-sm space-y-2 border-b border-[#E2D7C5] pb-4">
                        <p><span class="text-[#5C534E]">Campaign:</span><br><strong>{{ $campaign->localizedTitle() }}</strong></p>
                        @if($campaign->temple)
                            <p><span class="text-[#5C534E]">Temple:</span><br><strong>{{ $campaign->temple->localizedName() }}</strong></p>
                        @endif
                        <p><span class="text-[#5C534E]">Purpose:</span><br><strong>{{ $campaign->category?->localizedName() }}</strong>
                            ({{ $campaign->is_restricted ? 'Restricted' : 'General' }})
                        </p>
                    </div>
                    <div class="flex justify-between items-center text-lg font-bold text-[#5E1914]">
                        <span>Total</span>
                        <span id="checkout-summary-amount">₹{{ number_format((float) old('amount_inr', $prefillAmount ?? ($campaign->suggested_amounts[1] ?? 501)), 2) }}</span>
                    </div>
                    <p class="text-xs text-[#5C534E]">
                        Receiving Organization: {{ config('temple.brand.legal_name') }}. We never store card numbers, CVV, or UPI PINs.
                    </p>
                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('amount_inr');
            const summary = document.getElementById('checkout-summary-amount');
            const buttons = document.querySelectorAll('.suggested-amount-btn');

            const updateSummary = () => {
                const val = parseFloat(input.value || '0');
                summary.textContent = '₹' + (isNaN(val) ? '0.00' : val.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
            };

            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    input.value = btn.dataset.suggestedAmount;
                    updateSummary();
                });
            });
            input?.addEventListener('input', updateSummary);
        });
    </script>
    @endpush
</x-layouts.app>

