<x-layouts.app title="System Health" :noindex="true">
    <x-admin-nav />
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
        <h1 class="font-display text-3xl font-bold">System Health</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="card-sacred p-5">
                <p class="text-xs uppercase text-[#5C534E]">Database Connectivity</p>
                <p class="text-2xl font-bold mt-1 {{ $dbOk ? 'text-[#1B6B3A]' : 'text-[#9B1C1C]' }}">{{ $dbOk ? 'Healthy' : 'Error' }}</p>
            </div>
            <div class="card-sacred p-5">
                <p class="text-xs uppercase text-[#5C534E]">Pending Queued Jobs</p>
                <p class="text-2xl font-bold mt-1">{{ $pendingJobsCount }}</p>
            </div>
            <div class="card-sacred p-5">
                <p class="text-xs uppercase text-[#5C534E]">Failed Jobs</p>
                <p class="text-2xl font-bold mt-1 {{ $failedJobsCount > 0 ? 'text-[#9B1C1C]' : '' }}">{{ $failedJobsCount }}</p>
            </div>
            <div class="card-sacred p-5">
                <p class="text-xs uppercase text-[#5C534E]">Failed Payment Webhooks</p>
                <p class="text-2xl font-bold mt-1 {{ $failedWebhooksCount > 0 ? 'text-[#9B1C1C]' : '' }}">{{ $failedWebhooksCount }}</p>
            </div>
        </div>
    </div>
</x-layouts.app>

