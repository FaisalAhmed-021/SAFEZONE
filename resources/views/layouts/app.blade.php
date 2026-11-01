<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SafeZone') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <style>[x-cloak] { display: none !important; }</style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#E2F4F0]/60 text-gray-800">
        <div x-data="{ sidebar: false }" class="min-h-screen">
            @include('layouts.navigation')

            <div class="lg:pl-64 min-h-screen flex flex-col">
                <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-[#98D8D0]/60">
                    <div class="flex items-center gap-3 px-4 sm:px-6 lg:px-8 min-h-16 py-2">
                        <button type="button" @click="sidebar = true"
                                class="lg:hidden p-2 -ms-2 rounded-lg text-[#10606F] hover:bg-[#E2F4F0]" aria-label="Open menu">
                            <x-icon name="menu" class="h-6 w-6" />
                        </button>

                        <div class="flex-1 min-w-0 [&_h2]:text-[#04222B] [&_h2]:font-bold">
                            @isset($header)
                                {{ $header }}
                            @endisset
                        </div>

                        @if (Auth::user()->area)
                            <span class="hidden sm:inline-flex items-center gap-1 text-xs font-medium text-[#0A3D4A] bg-[#E2F4F0] border border-[#98D8D0] rounded-full px-3 py-1">
                                <x-icon name="pin" class="h-3.5 w-3.5" /> {{ Auth::user()->area->name }}
                            </span>
                        @endif

                        <a href="{{ route('profile.edit') }}" title="{{ Auth::user()->name }}"
                           class="h-9 w-9 shrink-0 rounded-full bg-gradient-to-br from-[#108B94] to-[#10606F] text-white font-semibold flex items-center justify-center">
                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </a>
                    </div>
                </header>

                <main class="flex-1">
                    {{ $slot }}
                </main>

                <footer class="border-t border-[#98D8D0]/60 bg-white/70 py-4 px-4 text-center text-xs text-[#10606F]">
                    <x-copyright />
                </footer>
            </div>
        </div>
    </body>
</html>
