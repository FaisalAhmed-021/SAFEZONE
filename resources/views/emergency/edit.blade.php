<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Emergency Contact</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <form method="POST" action="{{ route('emergency.update', $emergencyContact) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="service" value="Service" />
                            <select id="service" name="service" required
                                class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                                @foreach (\App\Models\EmergencyContact::SERVICES as $key => $label)
                                    <option value="{{ $key }}" @selected(old('service', $emergencyContact->service) === $key)>{{ $label }}</option>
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
                                    <option value="{{ $area->id }}" @selected(old('area_id', $emergencyContact->area_id) == $area->id)>{{ $area->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('area_id')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="name" value="Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $emergencyContact->name)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="phone" value="Phone number" />
                            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $emergencyContact->phone)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="address" value="Address (optional)" />
                        <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $emergencyContact->address)" />
                        <x-input-error class="mt-2" :messages="$errors->get('address')" />
                    </div>

                    <div>
                        <x-input-label for="notes" value="Notes (optional)" />
                        <x-text-input id="notes" name="notes" type="text" class="mt-1 block w-full" :value="old('notes', $emergencyContact->notes)" />
                        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                    </div>

                    <div class="flex justify-end gap-3">
                        <x-link-button :href="route('emergency.index')" class="!bg-gray-400">Cancel</x-link-button>
                        <x-primary-button>Save</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
