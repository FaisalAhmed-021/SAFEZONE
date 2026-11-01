@php
    $areas = \App\Models\Area::orderBy('name')->get();
    $bloodGroups = \App\Models\BloodRequest::GROUPS;
@endphp
<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">SafeZone Details</h2>
        <p class="mt-1 text-sm text-gray-600">
            Your area decides which posts, groups, rides, jobs, listings and blood requests you see by default.
        </p>
    </header>

    <form method="POST" action="{{ route('profile.details.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('PATCH')

        <div>
            <x-input-label for="area_id" value="Your Area" />
            <select id="area_id" name="area_id" required
                class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                @foreach ($areas as $area)
                    <option value="{{ $area->id }}" @selected(old('area_id', auth()->user()->area_id) == $area->id)>
                        {{ $area->name }} — {{ $area->district }}
                    </option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('area_id')" />
        </div>

        <div>
            <x-input-label for="phone" value="Phone" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', auth()->user()->phone)" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div>
            <x-input-label for="blood_group" value="Blood Group" />
            <select id="blood_group" name="blood_group"
                class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                <option value="">Prefer not to say</option>
                @foreach ($bloodGroups as $bg)
                    <option value="{{ $bg }}" @selected(old('blood_group', auth()->user()->blood_group) === $bg)>{{ $bg }}</option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('blood_group')" />
        </div>

        <div>
            <x-input-label for="bio" value="Short Bio" />
            <textarea id="bio" name="bio" rows="3" maxlength="500"
                class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">{{ old('bio', auth()->user()->bio) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Save</x-primary-button>

            @if (session('status') === 'details-updated')
                <p class="text-sm text-green-700">Saved.</p>
            @endif
        </div>
    </form>
</section>
