<x-layouts.app title="Manage Temples" :noindex="true">
    <x-admin-nav />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="font-display text-3xl font-bold">Temples</h1>
            @if(auth()->user()->hasPermission('temples.create'))
                <a href="{{ route('admin.temples.create') }}" class="btn btn-primary text-sm">+ Add Temple</a>
            @endif
        </div>
        <div class="card-sacred p-6 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#5C534E] border-b border-[#E2D7C5]">
                    <tr><th class="py-2">Name</th><th class="py-2">Location</th><th class="py-2">Status</th><th class="py-2">Verified</th><th class="py-2">Action</th></tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECE0]">
                    @foreach($temples as $temple)
                        <tr>
                            <td class="py-3 font-semibold">{{ $temple->name }}</td>
                            <td class="py-3">{{ $temple->district }}, {{ $temple->state }}</td>
                            <td class="py-3">{{ $temple->status->label() }}</td>
                            <td class="py-3">{{ $temple->is_verified ? 'Yes' : 'No' }}</td>
                            <td class="py-3">
                                @if(auth()->user()->hasPermission('temples.update'))
                                    <a href="{{ route('admin.temples.edit', $temple) }}" class="text-xs font-semibold text-[#5E1914] hover:underline">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $temples->links() }}</div>
        </div>
    </div>
</x-layouts.app>

