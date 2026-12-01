<x-layouts.app title="Manage Campaigns" :noindex="true">
    <x-admin-nav />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="font-display text-3xl font-bold">Donation Campaigns</h1>
            @if(auth()->user()->hasPermission('campaigns.create'))
                <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary text-sm">+ Add Campaign</a>
            @endif
        </div>
        <div class="card-sacred p-6 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#5C534E] border-b border-[#E2D7C5]">
                    <tr><th class="py-2">Title</th><th class="py-2">Category</th><th class="py-2">Temple</th><th class="py-2">Goal</th><th class="py-2">Status</th><th class="py-2">Action</th></tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECE0]">
                    @foreach($campaigns as $campaign)
                        <tr>
                            <td class="py-3 font-semibold">{{ $campaign->title }}</td>
                            <td class="py-3">{{ $campaign->category?->name }}</td>
                            <td class="py-3">{{ $campaign->temple?->name ?? 'General' }}</td>
                            <td class="py-3">₹{{ number_format($campaign->goal_amount_paise / 100, 0) }}</td>
                            <td class="py-3">{{ $campaign->status->label() }}</td>
                            <td class="py-3">
                                @if(auth()->user()->hasPermission('campaigns.update'))
                                    <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="text-xs font-semibold text-[#5E1914] hover:underline">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $campaigns->links() }}</div>
        </div>
    </div>
</x-layouts.app>

