<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin: Users</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <x-admin-nav />

            <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Search by name or email..."
                    class="flex-1 border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                <x-primary-button>Search</x-primary-button>
            </form>

            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Area</th>
                            <th class="px-4 py-3">Posts</th>
                            <th class="px-4 py-3">Joined</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="border-t">
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    {{ $user->name }}
                                    @if ($user->is_admin)
                                        <span class="ms-1 text-xs bg-[#E2F4F0] text-[#0A3D4A] rounded px-1.5 py-0.5">Admin</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-700">{{ $user->email }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $user->area?->name }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $user->posts_count }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-right">
                                    @unless ($user->is_admin)
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                              onsubmit="return confirm('Delete {{ addslashes($user->name) }} and ALL of their content? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-xs text-red-600 hover:underline">Delete user</button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
