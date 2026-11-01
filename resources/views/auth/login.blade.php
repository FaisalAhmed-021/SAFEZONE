<x-guest-layout>
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-[#04222B]">Welcome back</h1>
        <p class="mt-1 text-sm text-gray-600">Sign in to your SafeZone community account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#10606F] shadow-sm focus:ring-[#108B94]" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-[#10606F] hover:underline" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full mt-6 !py-3">
            {{ __('Sign In') }}
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        New to SafeZone?
        <a href="{{ route('register') }}" class="font-semibold text-[#10606F] hover:underline">Create an account</a>
    </p>
    <p class="mt-2 text-center text-xs text-gray-500">
        <a href="{{ route('admin.login') }}" class="hover:underline">Admin login</a>
    </p>
</x-guest-layout>
