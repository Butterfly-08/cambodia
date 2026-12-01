<x-layouts.app title="Admin Dashboard" :noindex="true">
    <x-admin-nav />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold text-[#231F20]">Operations Dashboard</h1>
                <p class="text-xs text-[#5C534E]">Role: {{ auth()->user()->role->label() }} • Showing verified server-side metrics</p>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-end gap-2 text-xs">
                <div>
                    <label for="from" class="block font-semibold mb-1">From</label>
                    <input type="date" id="from" name="from" value="{{ $from->toDateString() }}" class="input-field text-xs">
                </div>
                <div>
                    <label for="to" class="block font-semibold mb-1">To</label>
                    <input type="date" id="to" name="to" value="{{ $to->toDateString() }}" class="input-field text-xs">
                </div>
                <button type="submit" class="btn btn-primary text-xs">Apply</button>
            </form>
        </div>

        @if($failedWebhookCount > 0 || $failedReceiptCount > 0)
            <x-alert type="warning" message="Attention required: {{ $failedWebhookCount }} failed webhook event(s) and {{ $failedReceiptCount }} failed receipt(s)." />
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="card-sacred p-5">
                <p class="text-xs uppercase text-[#5C534E] font-semibold">Confirmed Total (Period)</p>
                <p class="font-display text-3xl font-bold text-[#5E1914] mt-1">₹{{ number_format($confirmedTotalPaise / 100, 2) }}</p>
            </div>
            <div class="card-sacred p-5">
                <p class="text-xs uppercase text-[#5C534E] font-semibold">Confirmed Donations</p>
                <p class="font-display text-3xl font-bold text-[#231F20] mt-1">{{ $confirmedCount }}</p>
            </div>
            <div class="card-sacred p-5">
                <p class="text-xs uppercase text-[#5C534E] font-semibold">Average Donation</p>
                <p class="font-display text-3xl font-bold text-[#231F20] mt-1">₹{{ number_format($averageDonationPaise / 100, 2) }}</p>
            </div>
            <div class="card-sacred p-5">
                <p class="text-xs uppercase text-[#5C534E] font-semibold">Pending Payments</p>
                <p class="font-display text-3xl font-bold text-[#9A5B13] mt-1">{{ $pendingCount }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card-sacred p-6">
                <h2 class="font-display text-2xl font-bold mb-4">Recent Donations</h2>
                @if($recentDonations->isEmpty())
                    <p class="text-sm text-[#5C534E]">No donations recorded yet.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead class="border-b border-[#E2D7C5] text-[#5C534E]">
                                <tr><th class="py-2">Ref</th><th class="py-2">Display</th><th class="py-2">Amount</th><th class="py-2">Status</th></tr>
                            </thead>
                            <tbody class="divide-y divide-[#F3ECE0]">
                                @foreach($recentDonations as $d)
                                    <tr>
                                        <td class="py-2 font-mono">{{ $d->reference }}</td>
                                        <td class="py-2">{{ $d->publicDonorLabel() }}</td>
                                        <td class="py-2 font-semibold">{{ $d->formattedAmount() }}</td>
                                        <td class="py-2">{{ $d->status->label() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="card-sacred p-6">
                <h2 class="font-display text-2xl font-bold mb-4">Recent Audit Activity</h2>
                @if($recentActivity->isEmpty())
                    <p class="text-sm text-[#5C534E]">No audit events recorded yet.</p>
                @else
                    <ul class="space-y-2 text-xs">
                        @foreach($recentActivity as $log)
                            <li class="border-b border-[#F3ECE0] pb-2 flex justify-between gap-2">
                                <span><strong>{{ $log->action }}</strong> by {{ $log->actor?->name ?? 'System' }}</span>
                                <span class="text-[#5C534E]">{{ $log->created_at?->diffForHumans() }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>

