<nav aria-label="Admin Navigation" class="bg-[#F3ECE0] border-b border-[#E2D7C5] mb-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap gap-2 text-xs font-semibold">
        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.dashboard') ? 'bg-[#5E1914] text-white' : 'bg-white text-[#231F20]' }}">Overview</a>
        @if(auth()->user()->hasPermission('temples.view'))
            <a href="{{ route('admin.temples.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.temples.*') ? 'bg-[#5E1914] text-white' : 'bg-white text-[#231F20]' }}">Temples</a>
        @endif
        @if(auth()->user()->hasPermission('campaigns.view'))
            <a href="{{ route('admin.campaigns.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.campaigns.*') ? 'bg-[#5E1914] text-white' : 'bg-white text-[#231F20]' }}">Campaigns</a>
        @endif
        @if(auth()->user()->hasPermission('donations.view') || auth()->user()->hasPermission('donations.view_limited'))
            <a href="{{ route('admin.donations.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.donations.*') ? 'bg-[#5E1914] text-white' : 'bg-white text-[#231F20]' }}">Donations</a>
        @endif
        @if(auth()->user()->hasPermission('finance.view'))
            <a href="{{ route('admin.finance.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.finance.*') ? 'bg-[#5E1914] text-white' : 'bg-white text-[#231F20]' }}">Finance & Reconciliation</a>
        @endif
        @if(auth()->user()->hasPermission('content.manage'))
            <a href="{{ route('admin.content.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.content.*') ? 'bg-[#5E1914] text-white' : 'bg-white text-[#231F20]' }}">Content</a>
        @endif
        @if(auth()->user()->hasPermission('support.view'))
            <a href="{{ route('admin.support.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.support.*') ? 'bg-[#5E1914] text-white' : 'bg-white text-[#231F20]' }}">Support</a>
        @endif
        @if(auth()->user()->hasPermission('users.manage'))
            <a href="{{ route('admin.users.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.users.*') ? 'bg-[#5E1914] text-white' : 'bg-white text-[#231F20]' }}">Users & Roles</a>
        @endif
        @if(auth()->user()->hasPermission('audit.view'))
            <a href="{{ route('admin.audit.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.audit.*') ? 'bg-[#5E1914] text-white' : 'bg-white text-[#231F20]' }}">Audit Logs</a>
        @endif
        @if(auth()->user()->hasPermission('system.health.view'))
            <a href="{{ route('admin.health') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.health') ? 'bg-[#5E1914] text-white' : 'bg-white text-[#231F20]' }}">System Health</a>
        @endif
    </div>
</nav>

