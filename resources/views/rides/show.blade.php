<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $ride->fromArea->name }} &rarr; {{ $ride->toArea->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <div class="flex justify-between items-start gap-4">
                    <div class="space-y-1">
                        <div class="text-lg font-semibold text-gray-900">{{ $ride->departs_at->format('D, d M Y · h:i A') }}</div>
                        <div class="text-sm text-gray-700">Driver: <strong>{{ $ride->driver->name }}</strong></div>
                        <div class="text-sm text-gray-700">Car serial / plate: <strong>{{ $ride->car_serial }}</strong></div>
                        @if ($ride->car_details)
                            <div class="text-sm text-gray-700">Car details: {{ $ride->car_details }}</div>
                        @endif
                        @if ($ride->car_photo_url)
                            <a href="{{ $ride->car_photo_url }}" target="_blank">
                                <img src="{{ $ride->car_photo_url }}" alt="Car photo" class="mt-2 rounded-lg max-h-64 w-auto" loading="lazy">
                            </a>
                        @endif
                        <div class="text-sm font-semibold {{ $seatsLeft > 0 ? 'text-green-700' : 'text-red-600' }}">
                            {{ $seatsLeft }} of {{ $ride->seats }} {{ \Illuminate\Support\Str::plural('seat', $ride->seats) }} left
                        </div>
                        @if ($ride->notes)
                            <p class="pt-2 text-gray-800 whitespace-pre-line">{{ $ride->notes }}</p>
                        @endif
                    </div>

                    @if ($isDriver)
                        <form method="POST" action="{{ route('rides.destroy', $ride) }}" onsubmit="return confirm('Remove this ride?')">
                            @csrf
                            @method('DELETE')
                            <x-primary-button class="!bg-red-600">Remove</x-primary-button>
                        </form>
                    @endif
                </div>
            </div>

            @if ($isDriver)
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                    <h3 class="font-semibold text-gray-900 mb-3">Ride requests</h3>

                    @forelse ($requests as $rideRequest)
                        <div class="py-3 border-t first:border-t-0 flex justify-between items-start gap-4">
                            <div>
                                <div class="font-medium text-gray-900">{{ $rideRequest->user->name }}
                                    <span class="text-xs text-gray-500">· {{ $rideRequest->user->area?->name }}</span>
                                </div>
                                @if ($rideRequest->message)
                                    <p class="text-sm text-gray-700 mt-1">{{ $rideRequest->message }}</p>
                                @endif
                                @if ($rideRequest->status === 'accepted' && $rideRequest->user->phone)
                                    <p class="text-xs text-gray-500 mt-1">Phone: {{ $rideRequest->user->phone }}</p>
                                @endif
                                <p class="text-xs mt-1 font-semibold
                                    {{ $rideRequest->status === 'accepted' ? 'text-green-700' : ($rideRequest->status === 'declined' ? 'text-red-600' : 'text-gray-500') }}">
                                    {{ ucfirst($rideRequest->status) }}
                                </p>
                            </div>

                            <div class="shrink-0 flex gap-2">
                                @if ($rideRequest->status !== 'accepted')
                                    <form method="POST" action="{{ route('ride-requests.update', $rideRequest) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="accepted">
                                        <x-primary-button>Accept</x-primary-button>
                                    </form>
                                @endif
                                @if ($rideRequest->status !== 'declined')
                                    <form method="POST" action="{{ route('ride-requests.update', $rideRequest) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="declined">
                                        <x-primary-button class="!bg-gray-500">Decline</x-primary-button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-gray-500 text-sm">No requests yet.</div>
                    @endforelse
                </div>
            @else
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                    @if ($myRequest)
                        <div class="flex justify-between items-center">
                            <div>
                                <div class="font-semibold text-gray-900">Your request:
                                    <span class="{{ $myRequest->status === 'accepted' ? 'text-green-700' : ($myRequest->status === 'declined' ? 'text-red-600' : 'text-gray-600') }}">
                                        {{ ucfirst($myRequest->status) }}
                                    </span>
                                </div>
                                @if ($myRequest->status === 'accepted' && $ride->driver->phone)
                                    <div class="text-sm text-gray-700 mt-1">Driver phone: {{ $ride->driver->phone }}</div>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('ride-requests.destroy', $myRequest) }}" onsubmit="return confirm('Cancel your request?')">
                                @csrf
                                @method('DELETE')
                                <x-primary-button class="!bg-gray-500">Cancel request</x-primary-button>
                            </form>
                        </div>
                    @elseif ($seatsLeft > 0 && $ride->departs_at->isFuture())
                        <form method="POST" action="{{ route('rides.requests.store', $ride) }}" class="space-y-3">
                            @csrf
                            <x-input-label for="message" value="Message to the driver (optional)" />
                            <textarea id="message" name="message" rows="2" maxlength="300"
                                class="block w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm"
                                placeholder="Where will you join? Any luggage?">{{ old('message') }}</textarea>
                            <x-input-error :messages="$errors->get('message')" />
                            <div class="flex justify-end">
                                <x-primary-button>Request this ride</x-primary-button>
                            </div>
                        </form>
                    @else
                        <div class="text-gray-500 text-sm">This ride is full or has already departed.</div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
