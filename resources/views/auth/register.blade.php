<x-guest-layout>
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-[#04222B]">Join your community</h1>
        <p class="mt-1 text-sm text-gray-600">Create your SafeZone profile and pick your area</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="area_id" :value="__('Your Area')" />
            <select id="area_id" name="area_id" required
                class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                <option value="">Select your area</option>
                @foreach ($areas as $area)
                    <option value="{{ $area->id }}" @selected(old('area_id') == $area->id)>
                        {{ $area->name }} — {{ $area->district }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('area_id')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone (optional)')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="blood_group" :value="__('Blood Group (optional)')" />
            <select id="blood_group" name="blood_group"
                class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                <option value="">Prefer not to say</option>
                @foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                    <option value="{{ $bg }}" @selected(old('blood_group') === $bg)>{{ $bg }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('blood_group')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="bio" :value="__('Short Bio (optional)')" />
            <textarea id="bio" name="bio" rows="3" maxlength="500"
                class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">{{ old('bio') }}</textarea>
            <x-input-error :messages="$errors->get('bio')" class="mt-2" />
        </div>

        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

        <div class="mt-2">
            <button type="button" id="detect-location" class="text-sm text-[#10606F] underline">
                Also share my exact location (optional)
            </button>
            <span id="location-status" class="text-sm text-gray-500 ml-2"></span>
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4 !py-3 !px-6">
                {{ __('Create Account') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        document.getElementById('detect-location').addEventListener('click', function () {
            const status = document.getElementById('location-status');
            if (!navigator.geolocation) {
                status.textContent = 'Geolocation is not supported by your browser.';
                return;
            }
            status.textContent = 'Detecting...';
            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    document.getElementById('latitude').value = pos.coords.latitude.toFixed(7);
                    document.getElementById('longitude').value = pos.coords.longitude.toFixed(7);
                    status.textContent = 'Location captured.';
                },
                function () {
                    status.textContent = 'Could not get location.';
                }
            );
        });
    </script>
</x-guest-layout>
