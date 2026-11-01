<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Messages</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <x-flash />

            <p class="text-sm text-gray-600">
                You can message people once they accept your friend request.
                Find people on the <a href="{{ route('people.index') }}" class="text-[#10606F] underline">People</a> page.
            </p>

            @forelse ($friends as $friend)
                <a href="{{ route('messages.show', $friend) }}"
                   class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-5 flex justify-between items-center hover:bg-gray-50">
                    <div>
                        <div class="font-semibold text-gray-900">{{ $friend->name }}</div>
                        <div class="text-xs text-gray-500">{{ $friend->area?->name }}</div>
                    </div>
                    @if (($unread[$friend->id] ?? 0) > 0)
                        <span class="text-xs bg-red-500 text-white rounded-full px-2 py-0.5">{{ $unread[$friend->id] }} new</span>
                    @endif
                </a>
            @empty
                <div class="text-center text-gray-500">No friends yet. Send a friend request to start chatting.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
