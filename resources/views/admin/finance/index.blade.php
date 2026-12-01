<x-layouts.app title="Finance & Reconciliation" :noindex="true">
    <x-admin-nav />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="font-display text-3xl font-bold">Finance & Payment Reconciliation</h1>
            @if(auth()->user()->hasPermission('finance.export'))
                <a href="{{ route('admin.finance.export') }}" class="btn btn-secondary text-xs">Export CSV (IST)</a>
            @endif
        </div>

        <div class="card-sacred p-6 overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="uppercase text-[#5C534E] border-b border-[#E2D7C5]">
                    <tr>
                        <th class="py-2 pr-3">Order Ref</th>
                        <th class="py-2 pr-3">Gateway ID</th>
                        <th class="py-2 pr-3">Gross / Fee / Net</th>
                        <th class="py-2 pr-3">Status</th>
                        <th class="py-2 pr-3">Reconciliation</th>
                        <th class="py-2">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECE0]">
                    @foreach($payments as $payment)
                        <tr>
                            <td class="py-3 pr-3 font-mono">{{ $payment->donationOrder?->reference }}</td>
                            <td class="py-3 pr-3 font-mono">{{ $payment->provider_payment_id ?? $payment->provider_order_id }}</td>
                            <td class="py-3 pr-3">
                                ₹{{ number_format($payment->gross_amount_paise / 100, 2) }} /
                                ₹{{ number_format($payment->gateway_fee_paise / 100, 2) }} /
                                <strong>₹{{ number_format($payment->net_amount_paise / 100, 2) }}</strong>
                            </td>
                            <td class="py-3 pr-3">{{ $payment->status->label() }}</td>
                            <td class="py-3 pr-3">{{ $payment->reconciliation_status->label() }}</td>
                            <td class="py-3 space-y-2">
                                @if(auth()->user()->hasPermission('finance.reconcile'))
                                    <form method="POST" action="{{ route('admin.finance.reconcile', $payment) }}" class="flex gap-1">
                                        @csrf
                                        <select name="reconciliation_status" class="border rounded px-1 py-0.5 text-xs">
                                            <option value="matched">Matched</option>
                                            <option value="mismatch">Mismatch</option>
                                            <option value="resolved">Resolved</option>
                                        </select>
                                        <button type="submit" class="px-2 py-0.5 bg-[#5E1914] text-white rounded">Save</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $payments->links() }}</div>
        </div>
    </div>
</x-layouts.app>

