<x-layouts.app title="Payment Status" :noindex="true">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="card-sacred p-6 sm:p-8 space-y-6">
            @php($status = $order->status)

            @if($status === \App\Enums\DonationOrderStatus::Confirmed)
                <span class="badge badge-verified">Payment Confirmed</span>
                <h1 class="font-display text-3xl font-bold text-[#231F20]">Thank You for Your Contribution</h1>
                <p class="text-sm text-[#5C534E]">
                    Your contribution of <strong>{{ $order->formattedAmount() }}</strong> has been verified by our server.
                </p>
            @elseif($status === \App\Enums\DonationOrderStatus::PendingPayment)
                <span class="badge badge-pending">Payment Pending</span>
                <h1 class="font-display text-3xl font-bold text-[#231F20]">Awaiting Bank or Gateway Confirmation</h1>
                <p class="text-sm text-[#5C534E]">
                    Bank or UPI confirmation may take a few minutes. Please do not make a duplicate payment yet. You can refresh this page or check your Donor Dashboard.
                </p>
            @else
                <span class="badge badge-danger">{{ $status->label() }}</span>
                <h1 class="font-display text-3xl font-bold text-[#231F20]">Payment Not Completed</h1>
                <p class="text-sm text-[#5C534E]">
                    {{ $order->latestPayment?->failure_reason ?? 'Your payment was not completed. No receipt has been issued.' }}
                </p>
            @endif

            <div class="bg-[#FAF6EE] border border-[#E2D7C5] rounded-lg p-4 text-sm space-y-1.5">
                <div class="flex justify-between"><span>Order Reference</span><strong>{{ $order->reference }}</strong></div>
                <div class="flex justify-between"><span>Campaign</span><strong>{{ $order->campaign_title_snapshot }}</strong></div>
                <div class="flex justify-between"><span>Amount</span><strong>{{ $order->formattedAmount() }}</strong></div>
                @if($order->receipt)
                    <div class="flex justify-between"><span>Receipt Number</span><strong>{{ $order->receipt->receipt_number }}</strong></div>
                @endif
            </div>

            <div class="flex flex-wrap gap-3">
                @if($status === \App\Enums\DonationOrderStatus::Confirmed && $order->receipt)
                    @auth
                        <a href="{{ route('receipts.download', $order->receipt) }}" class="btn btn-primary">Download Official Receipt (PDF)</a>
                    @else
                        <a href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('receipts.signed-download', now()->addHours(2), ['receipt' => $order->receipt->id]) }}" class="btn btn-primary">
                            Download Official Receipt (PDF)
                        </a>
                    @endauth
                @elseif($status->isRetryable())
                    <form method="POST" action="{{ route('donations.retry', $order->reference) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary">Try Again</button>
                    </form>
                @endif
                <a href="{{ route('contact') }}" class="btn btn-tertiary">Need Support?</a>
                <a href="{{ route('home') }}" class="btn btn-secondary">Return Home</a>
            </div>
        </div>
    </div>
</x-layouts.app>

