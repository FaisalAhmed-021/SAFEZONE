@php
    $members = rescue(fn () => \App\Models\User::where('is_admin', false)->count(), 0, false);
    $areasCount = rescue(fn () => \App\Models\Area::count(), 0, false);
    $groupsCount = rescue(fn () => \App\Models\Group::count(), 0, false);
    $postsCount = rescue(fn () => \App\Models\Post::count(), 0, false);

    $features = [
        ['message', 'Community Feed', 'Stay connected with your neighbours and share what is happening in your area, with photos.'],
        ['alert', 'Emergency Help', 'Police, ambulance and fire service contacts for your area, one tap away.'],
        ['bag', 'Local Marketplace', 'Buy and sell safely with people who live close to you.'],
        ['truck', 'Ride Sharing', 'Share rides between areas with car details people can recognise.'],
        ['briefcase', 'Job Board', 'Find and post local job opportunities in your area.'],
        ['heart', 'Blood Donors', 'Request blood and find willing donors in your area quickly.'],
    ];

    $safety = [
        'Emergency contacts organised by area',
        'Admin-moderated posts, listings and rides',
        'Private messages only between accepted friends',
        'A complaint desk with Pending, Solved and Not solved tracking',
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'SafeZone') }} — Community Platform</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-white text-gray-800">

        {{-- top navigation --}}
        <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-[#98D8D0]/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="/" class="flex items-center gap-2">
                    <span class="h-10 w-10 rounded-full bg-[#04222B] text-[#4FB8B4] flex items-center justify-center">
                        <x-icon name="shield-check" class="h-6 w-6" />
                    </span>
                    <span class="text-xl font-extrabold text-[#04222B]">SafeZone</span>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
                    <a href="#features" class="hover:text-[#10606F]">Features</a>
                    <a href="#community" class="hover:text-[#10606F]">Community</a>
                    <a href="#safety" class="hover:text-[#10606F]">Safety</a>
                </nav>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.login') }}" class="hidden sm:inline-flex px-4 py-2 rounded-full text-sm font-semibold text-[#0A3D4A] bg-[#E2F4F0] hover:bg-[#98D8D0]/60">Admin</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-5 py-2 rounded-full text-sm font-semibold text-white bg-[#0A3D4A] hover:bg-[#04222B]">Open SafeZone</a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2 rounded-full text-sm font-semibold text-white bg-[#0A3D4A] hover:bg-[#04222B]">Log In</a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex px-5 py-2 rounded-full text-sm font-semibold text-white bg-[#108B94] hover:bg-[#10606F]">Sign Up</a>
                    @endauth
                </div>
            </div>
        </header>

        {{-- hero --}}
        <section class="relative overflow-hidden bg-gradient-to-b from-white via-[#E2F4F0]/50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="inline-block rounded-full bg-[#E2F4F0] px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-[#10606F]">
                        Community platform
                    </span>

                    <h1 class="mt-6 text-5xl sm:text-6xl font-extrabold leading-[1.05] text-[#04222B]">
                        Connect. Collaborate.
                        <span class="block bg-gradient-to-r from-[#10606F] via-[#108B94] to-[#4FB8B4] bg-clip-text text-transparent">Build Safer Communities.</span>
                    </h1>

                    <p class="mt-6 max-w-xl text-lg text-gray-600">
                        SafeZone brings your neighbourhood together through trusted connections,
                        emergency support and everyday help — all organised by area.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-base font-semibold text-white bg-[#0A3D4A] hover:bg-[#04222B] shadow-lg shadow-[#10606F]/20">
                                Open your feed <x-icon name="arrow-right" class="h-5 w-5" />
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-base font-semibold text-white bg-[#0A3D4A] hover:bg-[#04222B] shadow-lg shadow-[#10606F]/20">
                                Start Building Community <x-icon name="arrow-right" class="h-5 w-5" />
                            </a>
                        @endauth
                        <a href="#features" class="inline-flex items-center px-7 py-3.5 rounded-full text-base font-semibold text-[#0A3D4A] bg-white border border-[#98D8D0] hover:bg-[#E2F4F0]">
                            Explore Features
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm text-gray-600">
                        <span class="inline-flex items-center gap-1.5"><x-icon name="check" class="h-4 w-4 text-[#108B94]" /> Area-based community</span>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="check" class="h-4 w-4 text-[#108B94]" /> Admin-moderated</span>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="check" class="h-4 w-4 text-[#108B94]" /> Private messaging</span>
                    </div>
                </div>

                {{-- tilted preview card --}}
                <div class="relative hidden lg:block">
                    <div class="absolute -top-4 -right-2 z-10 h-14 w-14 rounded-2xl bg-[#E4684F] text-white flex items-center justify-center shadow-lg rotate-6">
                        <x-icon name="alert" class="h-7 w-7" />
                    </div>

                    <div class="rotate-2 rounded-[2.5rem] bg-white border border-[#98D8D0]/60 shadow-2xl shadow-[#10606F]/20 p-8">
                        <div class="h-6 w-32 rounded-full bg-[#E2F4F0]"></div>

                        <div class="mt-5 grid grid-cols-2 gap-4">
                            <div class="rounded-2xl border border-[#98D8D0]/60 bg-white p-4">
                                <div class="flex items-center gap-2">
                                    <span class="h-8 w-8 rounded-full bg-[#98D8D0]"></span>
                                    <span class="h-3 w-20 rounded-full bg-[#E2F4F0]"></span>
                                </div>
                                <div class="mt-3 h-3 w-full rounded-full bg-[#E2F4F0]"></div>
                                <div class="mt-2 h-3 w-2/3 rounded-full bg-[#E2F4F0]"></div>
                            </div>
                            <div class="rounded-2xl bg-gradient-to-br from-[#108B94] to-[#10606F] p-4 text-white">
                                <x-icon name="megaphone" class="h-7 w-7" />
                                <div class="mt-3 text-sm font-semibold">Notice from the admin</div>
                                <div class="mt-1 h-3 w-3/4 rounded-full bg-white/30"></div>
                            </div>
                        </div>

                        <div class="mt-4 rounded-2xl border border-[#98D8D0]/60 bg-white p-4">
                            <div class="flex items-center gap-2">
                                <span class="h-8 w-8 rounded-full bg-[#4FB8B4]"></span>
                                <span class="h-3 w-24 rounded-full bg-[#E2F4F0]"></span>
                            </div>
                            <div class="mt-3 h-3 w-full rounded-full bg-[#E2F4F0]"></div>
                            <div class="mt-2 h-3 w-5/6 rounded-full bg-[#E2F4F0]"></div>
                            <div class="mt-4 h-24 rounded-xl bg-[#E2F4F0]"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- live numbers --}}
        <section id="community" class="border-y border-[#98D8D0]/50 bg-white">
            <div class="max-w-5xl mx-auto px-4 py-12 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                @foreach ([[$members, 'Members'], [$areasCount, 'Areas covered'], [$groupsCount, 'Groups'], [$postsCount, 'Posts shared']] as [$value, $label])
                    <div>
                        <div class="text-4xl font-extrabold text-[#10606F]">{{ number_format($value) }}</div>
                        <div class="mt-1 text-sm text-gray-600">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- features --}}
        <section id="features" class="bg-[#E2F4F0]/50">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div class="text-center max-w-2xl mx-auto">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#04222B]">One Platform, Endless Possibilities</h2>
                    <p class="mt-3 text-gray-600">
                        From emergency help to everyday conveniences, SafeZone brings everything your community needs into one place.
                    </p>
                </div>

                <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($features as [$icon, $title, $text])
                        <div class="rounded-2xl bg-white border border-[#98D8D0]/50 p-6 shadow-sm hover:shadow-md transition">
                            <span class="h-11 w-11 rounded-xl flex items-center justify-center {{ $icon === 'alert' ? 'bg-[#E4684F]/10 text-[#E4684F]' : 'bg-[#E2F4F0] text-[#10606F]' }}">
                                <x-icon :name="$icon" class="h-6 w-6" />
                            </span>
                            <h3 class="mt-4 text-lg font-bold text-[#04222B]">{{ $title }}</h3>
                            <p class="mt-1 text-sm text-gray-600">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- safety --}}
        <section id="safety" class="bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20 grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E4684F]/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-[#E4684F]">
                        <x-icon name="alert" class="h-4 w-4" /> Emergency ready
                    </span>
                    <h2 class="mt-5 text-3xl sm:text-4xl font-extrabold text-[#04222B]">Built for Safety, Designed for Trust</h2>
                    <p class="mt-3 text-gray-600">
                        Every feature puts the safety and privacy of your neighbours first.
                    </p>

                    <ul class="mt-6 space-y-3">
                        @foreach ($safety as $item)
                            <li class="flex items-start gap-3 text-gray-700">
                                <span class="mt-0.5 h-6 w-6 shrink-0 rounded-full bg-[#E2F4F0] text-[#10606F] flex items-center justify-center">
                                    <x-icon name="check" class="h-4 w-4" />
                                </span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-3xl bg-gradient-to-br from-[#04222B] to-[#10606F] p-10 text-white">
                    <x-icon name="shield-check" class="h-12 w-12 text-[#4FB8B4]" />
                    <h3 class="mt-4 text-2xl font-bold">Ready to join your area?</h3>
                    <p class="mt-2 text-[#98D8D0]">Create your profile, choose your area and meet the people around you.</p>
                    @guest
                        <a href="{{ route('register') }}" class="mt-6 inline-flex items-center gap-2 px-6 py-3 rounded-full font-semibold bg-white text-[#0A3D4A] hover:bg-[#E2F4F0]">
                            Create your account <x-icon name="arrow-right" class="h-5 w-5" />
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="mt-6 inline-flex items-center gap-2 px-6 py-3 rounded-full font-semibold bg-white text-[#0A3D4A] hover:bg-[#E2F4F0]">
                            Go to your feed <x-icon name="arrow-right" class="h-5 w-5" />
                        </a>
                    @endguest
                </div>
            </div>
        </section>

        <footer class="bg-[#04222B] text-[#98D8D0]">
            <div class="max-w-6xl mx-auto px-4 py-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm">
                <div class="flex items-center gap-2 font-semibold text-white">
                    <x-icon name="shield-check" class="h-5 w-5 text-[#4FB8B4]" /> SafeZone
                </div>
                <div class="text-center sm:text-right">
                    <div>Community platform for safer neighbourhoods.</div>
                    <x-copyright class="text-xs text-[#98D8D0]/80" />
                </div>
            </div>
        </footer>
    </body>
</html>
