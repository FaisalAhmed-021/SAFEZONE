<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">People</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            @if ($incoming->isNotEmpty())
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                    <h3 class="font-semibold text-gray-900 mb-3">Friend requests</h3>
                    <div class="space-y-3">
                        @foreach ($incoming as $request)
                            <div class="flex justify-between items-center">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $request->requester->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $request->requester->area?->name }}</div>
                                </div>
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('friendships.accept', $request) }}">
                                        @csrf
                                        @method('PATCH')
                                        <x-primary-button>Accept</x-primary-button>
                                    </form>
                                    <form method="POST" action="{{ route('friendships.destroy', $request) }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-primary-button class="!bg-gray-500">Decline</x-primary-button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="GET" action="{{ route('people.index') }}" class="flex gap-2">
                <input type="hidden" name="scope" value="{{ $scope }}">
                <input type="text" name="q" value="{{ $q }}" placeholder="Search people by name..."
                    class="flex-1 border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                <x-primary-button>Search</x-primary-button>
            </form>

            <x-scope-tabs route="people.index" :scope="$scope" />

            @forelse ($people as $person)
                @php $friendship = $friendships->get($person->id); @endphp
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6 flex justify-between items-center gap-4">
                    <div>
                        <div class="font-semibold text-gray-900">{{ $person->name }}</div>
                        <div class="text-xs text-gray-500">{{ $person->area?->name }}</div>
                        @if ($person->bio)
                            <p class="mt-1 text-sm text-gray-700">{{ \Illuminate\Support\Str::limit($person->bio, 120) }}</p>
                        @endif
                    </div>

                    <div class="shrink-0 flex items-center gap-2">
                        @if (! $friendship)
                            <form method="POST" action="{{ route('friends.store', $person) }}">
                                @csrf
                                <x-primary-button>Add Friend</x-primary-button>
                            </form>
                        @elseif ($friendship->status === 'accepted')
                            <x-link-button :href="route('messages.show', $person)">Message</x-link-button>
                            <form method="POST" action="{{ route('friendships.destroy', $friendship) }}" onsubmit="return confirm('Remove this friend?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Unfriend</button>
                            </form>
                        @elseif ($friendship->requester_id == auth()->id())
                            <span class="text-xs text-gray-500">Request sent</span>
                            <form method="POST" action="{{ route('friendships.destroy', $friendship) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Cancel</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('friendships.accept', $friendship) }}">
                                @csrf
                                @method('PATCH')
                                <x-primary-button>Accept</x-primary-button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center text-gray-500">No people found.</div>
            @endforelse

            {{ $people->links() }}
        </div>
    </div>
</x-app-layout>
