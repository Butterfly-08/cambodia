<x-layouts.app title="Support Tickets" :noindex="true">
    <x-admin-nav />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
        <h1 class="font-display text-3xl font-bold">Support Tickets</h1>
        <div class="space-y-4">
            @foreach($tickets as $ticket)
                <div class="card-sacred p-5 space-y-3">
                    <div class="flex flex-wrap justify-between text-xs text-[#5C534E]">
                        <span><strong>{{ $ticket->ticket_number }}</strong> • {{ $ticket->category }}</span>
                        <span>Status: <strong>{{ $ticket->status->label() }}</strong></span>
                    </div>
                    <h2 class="font-bold text-base">{{ $ticket->subject }}</h2>
                    <p class="text-sm text-[#231F20]">{{ $ticket->message }}</p>
                    <p class="text-xs text-[#5C534E]">From: {{ $ticket->name }} ({{ $ticket->email }})</p>
                    @if(auth()->user()->hasPermission('support.manage'))
                        <form method="POST" action="{{ route('admin.support.update', $ticket) }}" class="flex flex-wrap gap-2 pt-2 border-t border-[#F3ECE0]">
                            @csrf
                            @method('PUT')
                            <select name="status" class="border rounded px-2 py-1 text-xs">
                                @foreach(\App\Enums\SupportTicketStatus::cases() as $st)
                                    <option value="{{ $st->value }}" @selected($ticket->status === $st)>{{ $st->label() }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="resolution_note" value="{{ $ticket->resolution_note }}" placeholder="Resolution note..." class="border rounded px-2 py-1 text-xs flex-1">
                            <button type="submit" class="btn btn-primary text-xs">Update</button>
                        </form>
                    @endif
                </div>
            @endforeach
            {{ $tickets->links() }}
        </div>
    </div>
</x-layouts.app>

