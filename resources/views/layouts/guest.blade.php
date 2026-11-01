<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SafeZone') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center py-10 px-4 bg-gradient-to-br from-[#E2F4F0] via-white to-[#98D8D0]/60">
            <a href="/" class="mb-6 flex items-center gap-2">
                <span class="h-10 w-10 rounded-xl bg-gradient-to-br from-[#108B94] to-[#10606F] text-white flex items-center justify-center shadow-md">
                    <x-icon name="shield-check" class="h-6 w-6" />
                </span>
                <span class="text-2xl font-bold text-[#04222B]">SafeZone</span>
            </a>

            <div class="w-full sm:max-w-lg bg-white shadow-xl shadow-[#10606F]/10 rounded-3xl px-6 sm:px-8 py-8 border border-[#98D8D0]/50">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-[#10606F]"><x-copyright /></p>
        </div>
    </body>
</html>
