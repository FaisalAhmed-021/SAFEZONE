@php
    $pendingComplaints = \App\Models\Complaint::where('status', 'pending')->count();
    $sections = [
        'posts' => 'Dashboard posts',
        'group-posts' => 'Group posts',
        'groups' => 'Groups',
        'listings' => 'Buy & Sell',
        'jobs' => 'Jobs',
        'rides' => 'Rides',
        'blood' => 'Blood',
    ];
    $base = 'px-3 py-1.5 rounded-md';
    $on = 'bg-[#10606F] text-white';
    $off = 'bg-gray-100 text-gray-700 hover:bg-gray-200';
@endphp
<div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-3 flex flex-wrap gap-2 text-sm">
    <a href="{{ route('admin.announcements.create') }}"
       class="{{ $base }} font-semibold inline-flex items-center gap-1.5 {{ request()->routeIs('admin.announcements.*') ? 'bg-[#E4684F] text-white' : 'bg-[#E4684F]/10 text-[#E4684F] hover:bg-[#E4684F]/20' }}">
        <x-icon name="megaphone" class="h-4 w-4" /> Post notice
    </a>
    <a href="{{ route('admin.dashboard') }}" class="{{ $base }} {{ request()->routeIs('admin.dashboard') ? $on : $off }}">Overview</a>
    <a href="{{ route('admin.users.index') }}" class="{{ $base }} {{ request()->routeIs('admin.users.*') ? $on : $off }}">Users</a>

    @foreach ($sections as $key => $label)
        <a href="{{ route('admin.content.index', $key) }}"
           class="{{ $base }} {{ request()->routeIs('admin.content.*') && request()->route('type') === $key ? $on : $off }}">{{ $label }}</a>
    @endforeach

    <a href="{{ route('admin.complaints.index') }}" class="{{ $base }} {{ request()->routeIs('admin.complaints.*') ? $on : $off }}">
        Complaints @if ($pendingComplaints > 0)<span class="ms-1 text-xs bg-red-500 text-white rounded-full px-1.5">{{ $pendingComplaints }}</span>@endif
    </a>
    <a href="{{ route('emergency.index') }}" class="{{ $base }} {{ $off }}">Emergency contacts</a>
</div>
