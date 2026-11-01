@php
    $styles = [
        'police' => ['border' => 'border-blue-500', 'title' => 'text-blue-700', 'button' => 'bg-blue-600 hover:bg-blue-500'],
        'ambulance' => ['border' => 'border-red-500', 'title' => 'text-red-700', 'button' => 'bg-red-600 hover:bg-red-500'],
        'fire' => ['border' => 'border-orange-500', 'title' => 'text-orange-700', 'button' => 'bg-orange-600 hover:bg-orange-500'],
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-700 leading-tight">Emergency Contacts</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3 rounded">
                If someone is in immediate danger, call your national emergency number right away.
                The contacts below are the ones added for your area ({{ auth()->user()->area?->name }}).
            </div>

            <x-scope-tabs route="emergency.index" :scope="$scope" />

            @foreach (\App\Models\EmergencyContact::SERVICES as $key => $label)
                @php $items = $contacts->get($key, collect()); @endphp

                <div>
                    <h3 class="text-lg font-bold {{ $styles[$key]['title'] }} mb-3">{{ $label }}</h3>

                    <div class="space-y-3">
                        @forelse ($items as $contact)
                            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-5 border-l-4 {{ $styles[$key]['border'] }} flex justify-between items-center gap-4">
                                <div>
                                    <div class="font-semibold text-gray-900">{{ $contact->name }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ $contact->area ? $contact->area->name : 'All areas' }}
                                        @if ($contact->address) · {{ $contact->address }}@endif
                                    </div>
                                    @if ($contact->notes)
                                        <p class="mt-1 text-sm text-gray-700">{{ $contact->notes }}</p>
                                    @endif
                                    <div class="mt-1 text-lg font-bold text-gray-900">{{ $contact->phone }}</div>
                                </div>

                                <div class="shrink-0 flex flex-col items-end gap-2">
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->phone) }}"
                                       class="inline-flex items-center px-4 py-2 rounded-md font-semibold text-xs text-white uppercase tracking-widest {{ $styles[$key]['button'] }}">
                                        Call
                                    </a>

                                    @if (auth()->user()->is_admin)
                                        <div class="flex gap-3 text-xs">
                                            <a href="{{ route('emergency.edit', $contact) }}" class="text-[#10606F] hover:underline">Edit</a>
                                            <form method="POST" action="{{ route('emergency.destroy', $contact) }}" onsubmit="return confirm('Remove this contact?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:underline">Delete</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-sm text-gray-500">No {{ strtolower($label) }} contact has been added for this area yet.</div>
                        @endforelse
                    </div>
                </div>
            @endforeach

            @if (auth()->user()->is_admin)
                <details class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6" @if ($errors->any()) open @endif>
                    <summary class="font-semibold text-[#0A3D4A] cursor-pointer">Admin: add an emergency contact</summary>

                    <form method="POST" action="{{ route('emergency.store') }}" class="mt-4 space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="service" value="Service" />
                                <select id="service" name="service" required
                                    class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                                    @foreach (\App\Models\EmergencyContact::SERVICES as $key => $label)
                                        <option value="{{ $key }}" @selected(old('service') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('service')" />
                            </div>

                            <div>
                                <x-input-label for="area_id" value="Area" />
                                <select id="area_id" name="area_id"
                                    class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                                    <option value="">All areas (e.g. a national helpline)</option>
                                    @foreach ($areas as $area)
                                        <option value="{{ $area->id }}" @selected(old('area_id') == $area->id)>{{ $area->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('area_id')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="name" value="Name (e.g. station or hospital)" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <x-input-label for="phone" value="Phone number" />
                                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="address" value="Address (optional)" />
                            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address')" />
                            <x-input-error class="mt-2" :messages="$errors->get('address')" />
                        </div>

                        <div>
                            <x-input-label for="notes" value="Notes (optional, e.g. open 24 hours)" />
                            <x-text-input id="notes" name="notes" type="text" class="mt-1 block w-full" :value="old('notes')" />
                            <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                        </div>

                        <div class="flex justify-end">
                            <x-primary-button>Add Contact</x-primary-button>
                        </div>
                    </form>
                </details>
            @endif
        </div>
    </div>
</x-app-layout>
