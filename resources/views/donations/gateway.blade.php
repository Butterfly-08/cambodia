<x-layouts.app title="Payment Gateway Handoff" :noindex="true">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <nav aria-label="Checkout Progress" class="mb-8">
            <ol class="flex items-center gap-3 text-xs sm:text-sm font-semibold">
                <li class="px-3 py-1.5 rounded-full bg-[#E8F5EE] text-[#14532D]">1. Details</li>
                <li aria-hidden="true">→</li>
                <li class="px-3 py-1.5 rounded-full bg-[#5E1914] text-white" aria-current="step">2. Payment Gateway</li>
                <li aria-hidden="true">→</li>
                <li class="px-3 py-1.5 rounded-full bg-[#F3ECE0] text-[#5C534E]">3. Receipt</li>
            </ol>
        </nav>

        <div class="card-sacred p-6 sm:p-8 space-y-6">
            <div>
                <span class="badge badge-pending">Awaiting Gateway Confirmation</span>
                <h1 class="font-display text-3xl font-bold text-[#231F20] mt-2">Secure Payment Handoff</h1>
                <p class="text-sm text-[#5C534E] mt-1">
                    Order Reference: <strong>{{ $order->reference }}</strong> • Gateway Order: <strong>{{ $order->latestPayment?->provider_order_id }}</strong>
                </p>
            </div>

            <div class="bg-[#FAF6EE] border border-[#E2D7C5] rounded-lg p-4 text-sm space-y-1.5">
                <div class="flex justify-between"><span>Campaign</span><strong>{{ $order->campaign_title_snapshot }}</strong></div>
                <div class="flex justify-between"><span>Donor (Receipt Name)</span><strong>{{ $order->donor_legal_name }}</strong></div>
                <div class="flex justify-between text-lg font-bold text-[#5E1914] pt-2 border-t border-[#E2D7C5]">
                    <span>Amount</span>
                    <span>{{ $order->formattedAmount() }} ({{ $order->currency }})</span>
                </div>
            </div>

            @if(app()->environment(['local', 'testing']))
                <div class="border border-[#C59B27] bg-[#FEF3C7]/40 rounded-lg p-5 space-y-4">
                    <h2 class="text-sm font-bold text-[#78350F]">Sandbox Payment Simulator (Local/Test Only)</h2>
                    <p class="text-xs text-[#5C534E]">
                        In production, this step hands off to the configured payment gateway (UPI / Cards / NetBanking).
                        Choose a simulated gateway webhook outcome below to test server-side verification, idempotency, and receipt PDF generation:
                    </p>
                    <form method="POST" action="{{ route('donations.sandbox-simulate', $order->reference) }}" class="flex flex-wrap gap-3">
                        @csrf
                        <button type="submit" name="outcome" value="succeeded" class="btn btn-primary text-sm">
                            Simulate Confirmed Payment
                        </button>
                        <button type="submit" name="outcome" value="pending" class="btn btn-tertiary text-sm">
                            Simulate Pending
                        </button>
                        <button type="submit" name="outcome" value="failed" class="btn btn-danger text-sm">
                            Simulate Failed
                        </button>
                        <button type="submit" name="outcome" value="cancelled" class="btn btn-secondary text-sm">
                            Simulate Cancelled
                        </button>
                    </form>
                </div>
            @else
                <x-alert type="info" message="Live payment gateway widget should be mounted here using the server-created provider_order_id." />
            @endif
        </div>
    </div>
</x-layouts.app>

