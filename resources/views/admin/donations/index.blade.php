<x-layouts.app title="Donations Ledger" :noindex="true">
    <x-admin-nav />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
        <h1 class="font-display text-3xl font-bold">Donations</h1>
        <div class="card-sacred p-6 overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="uppercase text-[#5C534E] border-b border-[#E2D7C5]">
                    <tr><th class="py-2">Reference</th><th class="py-2">Campaign</th><th class="py-2">Donor</th><th class="py-2">Amount</th><th class="py-2">Status</th><th class="py-2">Receipt</th></tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECE0]">
                    @foreach($orders as $order)
                        <tr>
                            <td class="py-3 font-mono">{{ $order->reference }}</td>
                            <td class="py-3">{{ $order->campaign_title_snapshot }}</td>
                            <td class="py-3">{{ $order->publicDonorLabel() }}</td>
                            <td class="py-3 font-semibold">{{ $order->formattedAmount() }}</td>
                            <td class="py-3">{{ $order->status->label() }}</td>
                            <td class="py-3">
                                @if($order->receipt && auth()->user()->hasPermission('donations.resend_receipt'))
                                    <form method="POST" action="{{ route('admin.receipts.resend', $order->receipt) }}">
                                        @csrf
                                        <button type="submit" class="text-[#5E1914] underline">Resend {{ $order->receipt->receipt_number }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $orders->links() }}</div>
        </div>
    </div>
</x-layouts.app>

