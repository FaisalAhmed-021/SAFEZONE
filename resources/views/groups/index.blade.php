<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Groups</h2>
            <x-link-button :href="route('groups.create')">New Group</x-link-button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="GET" action="{{ route('groups.index') }}" class="flex gap-2">
                <input type="hidden" name="scope" value="{{ $scope }}">
                <input type="text" name="q" value="{{ $q }}" placeholder="Search groups..."
                    class="flex-1 border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                <x-primary-button>Search</x-primary-button>
            </form>

            <x-scope-tabs route="groups.index" :scope="$scope" />

            @forelse ($groups as $group)
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6 flex justify-between items-start gap-4">
                    <div>
                        <a href="{{ route('groups.show', $group) }}" class="text-lg font-semibold text-[#0A3D4A] hover:underline">{{ $group->name }}</a>
                        <div class="text-xs text-gray-500 mt-1">
                            {{ $group->area->name }} · {{ $group->members_count }} {{ \Illuminate\Support\Str::plural('member', $group->members_count) }} · by {{ $group->owner->name }}
                        </div>
                        @if ($group->description)
                            <p class="mt-2 text-gray-700">{{ \Illuminate\Support\Str::limit($group->description, 160) }}</p>
                        @endif
                    </div>
                    <div class="shrink-0">
                        @if (in_array($group->id, $myGroupIds))
                            <span class="text-xs text-green-700 font-semibold">Joined</span>
                        @else
                            <form method="POST" action="{{ route('groups.join', $group) }}">
                                @csrf
                                <x-primary-button>Join</x-primary-button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center text-gray-500">No groups here yet. Create the first one for your area!</div>
            @endforelse

            {{ $groups->links() }}
        </div>
    </div>
</x-app-layout>
