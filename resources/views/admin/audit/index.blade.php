<x-layouts.app title="Audit Logs" :noindex="true">
    <x-admin-nav />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
        <h1 class="font-display text-3xl font-bold">Immutable Audit Logs</h1>
        <div class="card-sacred p-6 overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="uppercase text-[#5C534E] border-b border-[#E2D7C5]">
                    <tr><th class="py-2">Time (IST)</th><th class="py-2">Actor</th><th class="py-2">Action</th><th class="py-2">Target</th><th class="py-2">IP</th></tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECE0]">
                    @foreach($logs as $log)
                        <tr>
                            <td class="py-2">{{ $log->created_at?->timezone('Asia/Kolkata')->format('d M Y H:i:s') }}</td>
                            <td class="py-2">{{ $log->actor?->name ?? 'System' }}</td>
                            <td class="py-2 font-mono">{{ $log->action }}</td>
                            <td class="py-2">{{ class_basename((string) $log->target_type) }} #{{ $log->target_id }}</td>
                            <td class="py-2 font-mono">{{ $log->ip_address }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $logs->links() }}</div>
        </div>
    </div>
</x-layouts.app>

