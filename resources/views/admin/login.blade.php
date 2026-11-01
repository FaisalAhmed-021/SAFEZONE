<x-guest-layout>
    <h2 class="text-lg font-semibold text-gray-800 mb-1">SafeZone Admin</h2>
    <p class="text-sm text-gray-600 mb-4">Sign in with the admin name and password.</p>

    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf

        <div>
            <x-input-label for="admin_username" value="Admin name" />
            <x-text-input id="admin_username" class="block mt-1 w-full" type="text" name="admin_username" :value="old('admin_username')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('admin_username')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('login') }}" class="text-sm text-gray-600 underline">Member login</a>
            <x-primary-button>Admin Log in</x-primary-button>
        </div>
    </form>
</x-guest-layout>
