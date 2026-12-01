<x-layouts.app title="Users & Roles" :noindex="true">
    <x-admin-nav />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
        <h1 class="font-display text-3xl font-bold">Users & Role Matrix</h1>
        <div class="card-sacred p-6 overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="uppercase text-[#5C534E] border-b border-[#E2D7C5]">
                    <tr><th class="py-2">Name</th><th class="py-2">Email</th><th class="py-2">Role</th><th class="py-2">Active</th><th class="py-2">Last Login</th></tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECE0]">
                    @foreach($users as $u)
                        <tr>
                            <td class="py-2 font-semibold">{{ $u->name }}</td>
                            <td class="py-2">{{ $u->email }}</td>
                            <td class="py-2">{{ $u->role->label() }}</td>
                            <td class="py-2">{{ $u->is_active ? 'Yes' : 'No' }}</td>
                            <td class="py-2">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-layouts.app>

