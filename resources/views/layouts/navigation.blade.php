@php
    $unreadMessages = \App\Models\Message::where('receiver_id', auth()->id())->whereNull('read_at')->count();
    $pendingFriends = \App\Models\Friendship::where('addressee_id', auth()->id())->where('status', 'pending')->count();

    $groups = [
        'Community' => [
            ['Community Feed', 'dashboard', 'dashboard', 'home', 0],
            ['Groups', 'groups.index', 'groups.*', 'users', 0],
            ['People', 'people.index', 'people.*', 'user-plus', $pendingFriends],
            ['Messages', 'messages.index', 'messages.*', 'message', $unreadMessages],
            ['Ride Sharing', 'rides.index', 'rides.*', 'truck', 0],
            ['Job Board', 'jobs.index', 'jobs.*', 'briefcase', 0],
            ['Buy & Sell', 'market.index', 'market.*', 'bag', 0],
            ['Blood Donors', 'blood.index', 'blood.*', 'heart', 0],
        ],
        'Support' => [
            ['Complaints', 'complaints.index', 'complaints.*', 'flag', 0],
            ['My Profile', 'profile.edit', 'profile.*', 'user', 0],
        ],
    ];

    if (auth()->user()->is_admin) {
        $groups['Admin'] = [
            ['Admin Panel', 'admin.dashboard', 'admin.*', 'shield', 0],
        ];
    }
@endphp

{{-- dark backdrop on small screens --}}
<div x-show="sidebar" x-cloak x-transition.opacity @click="sidebar = false"
     class="fixed inset-0 z-40 bg-[#04222B]/60 lg:hidden"></div>

<aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col bg-gradient-to-b from-[#04222B] to-[#0A3D4A] text-white transition-transform duration-200 lg:translate-x-0">

    {{-- logo --}}
    <div class="flex items-center justify-between px-5 h-16 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <span class="h-9 w-9 rounded-xl bg-gradient-to-br from-[#4FB8B4] to-[#108B94] text-white flex items-center justify-center">
                <x-icon name="shield-check" class="h-5 w-5" />
            </span>
            <span class="leading-tight">
                <span class="block font-bold text-lg">SafeZone</span>
                <span class="block text-[10px] uppercase tracking-widest text-[#98D8D0]">Community platform</span>
            </span>
        </a>
        <button type="button" @click="sidebar = false" class="lg:hidden p-1 rounded text-[#98D8D0] hover:bg-white/10" aria-label="Close menu">
            <x-icon name="x" class="h-5 w-5" />
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 pb-4 space-y-5">
        <a href="{{ route('emergency.index') }}"
           class="flex items-center justify-center gap-2 rounded-xl bg-[#E4684F] hover:bg-[#d65a41] px-4 py-2.5 text-sm font-semibold text-white shadow-md">
            <x-icon name="alert" class="h-5 w-5" /> Emergency Help
        </a>

        @foreach ($groups as $title => $links)
            <div>
                <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-widest text-[#4FB8B4]">{{ $title }}</div>
                <div class="space-y-1">
                    @foreach ($links as $link)
                        @php
                            [$label, $route, $pattern, $icon, $badge] = $link;
                            $active = request()->routeIs($pattern);
                        @endphp
                        <a href="{{ route($route) }}"
                           class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ $active ? 'bg-[#10606F] text-white shadow-sm' : 'text-[#98D8D0] hover:bg-white/10 hover:text-white' }}">
                            <x-icon :name="$icon" class="h-5 w-5 shrink-0" />
                            <span>{{ $label }}</span>
                            @if ($badge > 0)
                                <span class="ms-auto text-xs bg-[#E4684F] text-white rounded-full px-2 py-0.5">{{ $badge }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    {{-- signed-in member --}}
    <div class="shrink-0 border-t border-white/10 p-4">
        <div class="flex items-center gap-3">
            <div class="h-10 w-10 shrink-0 rounded-full bg-gradient-to-br from-[#4FB8B4] to-[#108B94] flex items-center justify-center font-semibold">
                {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <div class="truncate text-sm font-semibold">{{ Auth::user()->name }}</div>
                <div class="truncate text-xs text-[#98D8D0]">
                    {{ Auth::user()->is_admin ? 'Administrator' : (Auth::user()->area?->name ?? 'Member') }}
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-lg bg-white/10 hover:bg-white/20 px-3 py-2 text-sm font-medium">
                <x-icon name="logout" class="h-4 w-4" /> Log Out
            </button>
        </form>
    </div>
</aside>
