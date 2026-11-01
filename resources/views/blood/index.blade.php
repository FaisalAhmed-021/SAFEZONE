<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Blood Donors</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            {{-- Donor availability --}}
            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6 flex justify-between items-center gap-4">
                <div>
                    <div class="font-semibold text-gray-900">Donor availability</div>
                    <p class="text-sm text-gray-600">
                        @if (auth()->user()->is_donor)
                            You are listed as an available donor ({{ auth()->user()->blood_group }}) in {{ auth()->user()->area?->name }}. Your name and phone are visible to people searching for donors.
                        @else
                            List yourself as an available donor so people in your area can find you. Needs a blood group in your profile.
                        @endif
                    </p>
                </div>
                <form method="POST" action="{{ route('blood.donor') }}">
                    @csrf
                    <x-primary-button :class="auth()->user()->is_donor ? '!bg-gray-500' : ''">
                        {{ auth()->user()->is_donor ? 'Stop listing me' : 'List me as donor' }}
                    </x-primary-button>
                </form>
            </div>

            {{-- New request --}}
            <details class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6" @if ($errors->any()) open @endif>
                <summary class="font-semibold text-red-700 cursor-pointer">Need blood? Post a request</summary>

                <form method="POST" action="{{ route('blood.store') }}" class="mt-4 space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="blood_group" value="Blood group needed" />
                            <select id="blood_group" name="blood_group" required
                                class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                                <option value="">Select</option>
                                @foreach (\App\Models\BloodRequest::GROUPS as $bg)
                                    <option value="{{ $bg }}" @selected(old('blood_group') === $bg)>{{ $bg }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('blood_group')" />
                        </div>

                        <div>
                            <x-input-label for="units_needed" value="Units (bags) needed" />
                            <x-text-input id="units_needed" name="units_needed" type="number" min="1" max="10" class="mt-1 block w-full" :value="old('units_needed', 1)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('units_needed')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="hospital" value="Hospital / location" />
                        <x-text-input id="hospital" name="hospital" type="text" class="mt-1 block w-full" :value="old('hospital')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('hospital')" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="needed_by" value="Needed by (optional)" />
                            <x-text-input id="needed_by" name="needed_by" type="date" class="mt-1 block w-full" :value="old('needed_by')" />
                            <x-input-error class="mt-2" :messages="$errors->get('needed_by')" />
                        </div>

                        <div>
                            <x-input-label for="contact" value="Contact phone" />
                            <x-text-input id="contact" name="contact" type="text" class="mt-1 block w-full" :value="old('contact', auth()->user()->phone)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('contact')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="notes" value="Notes (optional)" />
                        <textarea id="notes" name="notes" rows="2" maxlength="500"
                            class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">{{ old('notes') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>Post Request</x-primary-button>
                    </div>
                </form>
            </details>

            {{-- Filters --}}
            <form method="GET" action="{{ route('blood.index') }}" class="flex flex-wrap gap-2 items-center">
                <input type="hidden" name="scope" value="{{ $scope }}">
                <select name="group" class="border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                    <option value="">All blood groups</option>
                    @foreach (\App\Models\BloodRequest::GROUPS as $bg)
                        <option value="{{ $bg }}" @selected($group === $bg)>{{ $bg }}</option>
                    @endforeach
                </select>
                <x-primary-button>Filter</x-primary-button>
            </form>

            <x-scope-tabs route="blood.index" :scope="$scope" />

            {{-- Open requests --}}
            <h3 class="font-semibold text-gray-900">Open blood requests</h3>

            @forelse ($requests as $bloodRequest)
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6 border-l-4 border-red-500">
                    <div class="flex justify-between items-start gap-4">
                        <div>
                            <div class="text-lg font-semibold text-gray-900">
                                <span class="text-red-600">{{ $bloodRequest->blood_group }}</span>
                                · {{ $bloodRequest->units_needed }} {{ \Illuminate\Support\Str::plural('unit', $bloodRequest->units_needed) }}
                            </div>
                            <div class="text-sm text-gray-700">{{ $bloodRequest->hospital }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $bloodRequest->area->name }} · requested by {{ $bloodRequest->user->name }} · {{ $bloodRequest->created_at->diffForHumans() }}
                                @if ($bloodRequest->needed_by) · needed by {{ $bloodRequest->needed_by->format('d M Y') }}@endif
                            </div>
                            @if ($bloodRequest->notes)
                                <p class="mt-2 text-sm text-gray-800 whitespace-pre-line">{{ $bloodRequest->notes }}</p>
                            @endif
                            <div class="mt-2 text-sm"><span class="font-semibold">Contact:</span> {{ $bloodRequest->contact }}</div>
                        </div>

                        @if ($bloodRequest->user_id == auth()->id())
                            <div class="shrink-0 flex flex-col gap-2 items-end">
                                <form method="POST" action="{{ route('blood.fulfill', $bloodRequest) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-primary-button>Mark fulfilled</x-primary-button>
                                </form>
                                <form method="POST" action="{{ route('blood.destroy', $bloodRequest) }}" onsubmit="return confirm('Delete this request?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-xs text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center text-gray-500">No open blood requests.</div>
            @endforelse

            {{ $requests->links() }}

            {{-- Available donors --}}
            <h3 class="font-semibold text-gray-900 pt-4">Available donors</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse ($donors as $donor)
                    <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-4 flex justify-between items-center">
                        <div>
                            <div class="font-medium text-gray-900">{{ $donor->name }}</div>
                            <div class="text-xs text-gray-500">{{ $donor->area?->name }}@if ($donor->phone) · {{ $donor->phone }}@endif</div>
                        </div>
                        <span class="text-lg font-bold text-red-600">{{ $donor->blood_group }}</span>
                    </div>
                @empty
                    <div class="sm:col-span-2 text-center text-gray-500">No donors listed yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
