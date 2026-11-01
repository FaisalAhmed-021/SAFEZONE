<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Panel</h2>
            <x-link-button :href="route('admin.announcements.create')" class="!bg-[#E4684F] hover:!bg-[#d65a41]">Post notice</x-link-button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <x-admin-nav />

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($stats as $stat)
                    <a href="{{ $stat['route'] }}" class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-5 hover:bg-gray-50">
                        <div class="text-3xl font-bold text-gray-900">{{ $stat['value'] }}</div>
                        <div class="text-sm text-gray-600">{{ $stat['label'] }}</div>
                    </a>
                @endforeach
            </div>

            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-semibold text-gray-900">Complaints</h3>
                    <a href="{{ route('admin.complaints.index') }}" class="text-sm text-[#10606F] underline">Open all</a>
                </div>

                <div class="flex gap-6 text-sm mb-4">
                    <span class="text-yellow-700 font-semibold">Pending: {{ $complaintCounts['pending'] }}</span>
                    <span class="text-green-700 font-semibold">Solved: {{ $complaintCounts['solved'] }}</span>
                    <span class="text-red-700 font-semibold">Not solved: {{ $complaintCounts['not_solved'] }}</span>
                </div>

                @forelse ($latestComplaints as $complaint)
                    <a href="{{ route('admin.complaints.show', $complaint) }}" class="block py-2 border-t hover:bg-gray-50">
                        <div class="font-medium text-gray-900">{{ $complaint->subject }}</div>
                        <div class="text-xs text-gray-500">{{ $complaint->user->name }} · {{ $complaint->created_at->diffForHumans() }}</div>
                    </a>
                @empty
                    <div class="text-sm text-gray-500">No pending complaints.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
