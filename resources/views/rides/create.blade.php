<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Post a Ride</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <form method="POST" action="{{ route('rides.store') }}" class="space-y-4" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="from_area_id" value="From area" />
                            <select id="from_area_id" name="from_area_id" required
                                class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                                <option value="">Select</option>
                                @foreach ($areas as $area)
                                    <option value="{{ $area->id }}" @selected(old('from_area_id', auth()->user()->area_id) == $area->id)>{{ $area->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('from_area_id')" />
                        </div>

                        <div>
                            <x-input-label for="to_area_id" value="To area" />
                            <select id="to_area_id" name="to_area_id" required
                                class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                                <option value="">Select</option>
                                @foreach ($areas as $area)
                                    <option value="{{ $area->id }}" @selected(old('to_area_id') == $area->id)>{{ $area->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('to_area_id')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="departs_at" value="Departure date & time" />
                            <x-text-input id="departs_at" name="departs_at" type="datetime-local" class="mt-1 block w-full" :value="old('departs_at')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('departs_at')" />
                        </div>

                        <div>
                            <x-input-label for="seats" value="Available seats" />
                            <x-text-input id="seats" name="seats" type="number" min="1" max="10" class="mt-1 block w-full" :value="old('seats', 1)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('seats')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="car_serial" value="Car serial / plate number" />
                        <x-text-input id="car_serial" name="car_serial" type="text" class="mt-1 block w-full" :value="old('car_serial')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('car_serial')" />
                    </div>

                    <div>
                        <x-input-label for="car_details" value="Car details (model, colour, etc.)" />
                        <x-text-input id="car_details" name="car_details" type="text" class="mt-1 block w-full" :value="old('car_details')" />
                        <x-input-error class="mt-2" :messages="$errors->get('car_details')" />
                    </div>

                    <div>
                        <x-input-label for="car_photo" value="Car photo (optional, helps riders recognise the car)" />
                        <input id="car_photo" type="file" name="car_photo" accept="image/png,image/jpeg,image/webp"
                            class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                        <x-input-error class="mt-2" :messages="$errors->get('car_photo')" />
                    </div>

                    <div>
                        <x-input-label for="notes" value="Notes (pickup point, cost sharing, etc.)" />
                        <textarea id="notes" name="notes" rows="3" maxlength="500"
                            class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">{{ old('notes') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                    </div>

                    <div class="flex justify-end gap-3">
                        <x-link-button :href="route('rides.index')" class="!bg-gray-400">Cancel</x-link-button>
                        <x-primary-button>Post Ride</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
