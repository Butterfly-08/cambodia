<x-layouts.app title="Official Receipt {{ $receipt->receipt_number }}" :noindex="true">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="card-sacred p-6 sm:p-10 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#E2D7C5] pb-4">
                <div>
                    <p class="text-xs uppercase tracking-wider text-[#5C534E]">Official Donation Receipt</p>
                    <h1 class="font-display text-3xl font-bold text-[#5E1914]">{{ $receipt->receipt_number }}</h1>
                </div>
                <a href="{{ route('receipts.download', $receipt) }}" class="btn btn-primary text-sm">Download PDF</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-[#5C534E]">Receiving Organization</p>
                    <p class="font-semibold">{{ config('temple.brand.legal_name') }}</p>
                    <p class="text-xs text-[#5C534E]">{{ config('temple.brand.address') }}</p>
                </div>
                <div>
                    <p class="text-xs text-[#5C534E]">Donor (Legal Receipt Name)</p>
                    <p class="font-semibold">{{ $receipt->donationOrder->donor_legal_name }}</p>
                    <p class="text-xs text-[#5C534E]">{{ $receipt->donationOrder->donor_email }}</p>
                </div>
            </div>

            <div class="bg-[#FAF6EE] border border-[#E2D7C5] rounded-lg p-4 text-sm space-y-2">
                <div class="flex justify-between"><span>Purpose / Campaign</span><strong>{{ $receipt->donationOrder->campaign_title_snapshot }}</strong></div>
                <div class="flex justify-between"><span>Order Reference</span><strong>{{ $receipt->donationOrder->reference }}</strong></div>
                <div class="flex justify-between"><span>Gateway Payment ID</span><strong>{{ $receipt->payment?->provider_payment_id ?? 'Verified' }}</strong></div>
                <div class="flex justify-between"><span>Issued Date (IST)</span><strong>{{ $receipt->issued_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}</strong></div>
                <div class="flex justify-between text-lg font-bold text-[#5E1914] pt-2 border-t border-[#E2D7C5]">
                    <span>Amount Received</span>
                    <span>{{ $receipt->donationOrder->formattedAmount() }}</span>
                </div>
            </div>

            <p class="text-xs text-[#5C534E]">{{ $receipt->tax_disclaimer }}</p>
        </div>
    </div>
</x-layouts.app>

