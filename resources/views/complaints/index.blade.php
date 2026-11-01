@php
    $badge = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'solved' => 'bg-green-100 text-green-800',
        'not_solved' => 'bg-red-100 text-red-800',
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Complaints</h2>
            <x-link-button :href="route('complaints.create')">New Complaint</x-link-button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <p class="text-sm text-gray-600">
                Send a complaint to the admin about a post, a user, a ride, a listing or anything else.
                The status and the admin's remark appear here.
            </p>

            @forelse ($complaints as $complaint)
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                    <div class="flex justify-between items-start gap-4">
                        <div>
                            <div class="font-semibold text-gray-900">{{ $complaint->subject }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ \App\Models\Complaint::CATEGORIES[$complaint->category] ?? $complaint->category }} · {{ $complaint->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <span class="shrink-0 text-xs font-semibold px-2 py-1 rounded {{ $badge[$complaint->status] ?? '' }}">
                            {{ \App\Models\Complaint::STATUSES[$complaint->status] ?? $complaint->status }}
                        </span>
                    </div>

                    <p class="mt-3 text-gray-800 whitespace-pre-line">{{ $complaint->message }}</p>

                    @if ($complaint->admin_remark)
                        <div class="mt-3 bg-gray-50 border-l-4 border-[#4FB8B4] px-4 py-2 text-sm text-gray-800">
                            <div class="font-semibold text-gray-900">Admin remark</div>
                            <p class="whitespace-pre-line">{{ $complaint->admin_remark }}</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center text-gray-500">You have not sent any complaints.</div>
            @endforelse

            {{ $complaints->links() }}
        </div>
    </div>
</x-app-layout>
