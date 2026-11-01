<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ride Sharing</h2>
            <x-link-button :href="route('rides.create')">Post a Ride</x-link-button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="GET" action="{{ route('rides.index') }}" class="flex flex-wrap gap-2 items-end">
                <input type="hidden" name="scope" value="{{ $scope }}">
                <div>
                    <label class="block text-xs text-gray-600">From</label>
                    <select name="from" class="border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                        <option value="">Any area</option>
                        @foreach ($areas as $area)
                            <option value="{{ $area->id }}" @selected($from == $area->id)>{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-600">To</label>
                    <select name="to" class="border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                        <option value="">Any area</option>
                        @foreach ($areas as $area)
                            <option value="{{ $area->id }}" @selected($to == $area->id)>{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>
                <x-primary-button>Filter</x-primary-button>
            </form>

            <x-scope-tabs route="rides.index" :scope="$scope" />

            @forelse ($rides as $ride)
                @php $left = max(0, $ride->seats - $ride->accepted_count); @endphp
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6 flex justify-between items-start gap-4">
                    <div>
                        <a href="{{ route('rides.show', $ride) }}" class="text-lg font-semibold text-[#0A3D4A] hover:underline">
                            {{ $ride->fromArea->name }} &rarr; {{ $ride->toArea->name }}
                        </a>
                        <div class="text-sm text-gray-700 mt-1">{{ $ride->departs_at->format('D, d M Y · h:i A') }}</div>
                        <div class="text-xs text-gray-500 mt-1">
                            Driver: {{ $ride->driver->name }} · Car: {{ $ride->car_serial }}@if ($ride->car_details) ({{ $ride->car_details }})@endif
                        </div>
                    </div>
                    <div class="shrink-0 text-right">
                        <div class="text-sm font-semibold {{ $left > 0 ? 'text-green-700' : 'text-red-600' }}">
                            {{ $left }} {{ \Illuminate\Support\Str::plural('seat', $left) }} left
                        </div>
                        <x-link-button :href="route('rides.show', $ride)" class="mt-2">View</x-link-button>
                    </div>
                </div>
            @empty
                <div class="text-center text-gray-500">No upcoming rides found.</div>
            @endforelse

            {{ $rides->links() }}
        </div>
    </div>
</x-app-layout>
