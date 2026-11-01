@php
    $badge = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'solved' => 'bg-green-100 text-green-800',
        'not_solved' => 'bg-red-100 text-red-800',
    ];
    $totalAll = $counts->sum();
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin: Complaints</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <x-admin-nav />

            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ route('admin.complaints.index', array_filter(['q' => $search])) }}"
                   class="px-3 py-1.5 rounded-md {{ $status === null ? 'bg-[#10606F] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    All ({{ $totalAll }})
                </a>
                @foreach (\App\Models\Complaint::STATUSES as $key => $label)
                    <a href="{{ route('admin.complaints.index', array_filter(['status' => $key, 'q' => $search])) }}"
                       class="px-3 py-1.5 rounded-md {{ $status === $key ? 'bg-[#10606F] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        {{ $label }} ({{ $counts[$key] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.complaints.index') }}" class="flex gap-2">
                @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
                <input type="text" name="q" value="{{ $search }}" placeholder="Search complaints..."
                    class="flex-1 border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                <x-primary-button>Search</x-primary-button>
            </form>

            @forelse ($complaints as $complaint)
                <a href="{{ route('admin.complaints.show', $complaint) }}" class="block bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-5 hover:bg-gray-50">
                    <div class="flex justify-between items-start gap-4">
                        <div>
                            <div class="font-semibold text-gray-900">{{ $complaint->subject }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $complaint->user->name }} · {{ \App\Models\Complaint::CATEGORIES[$complaint->category] ?? $complaint->category }} · {{ $complaint->created_at->diffForHumans() }}
                            </div>
                            <p class="mt-2 text-sm text-gray-700">{{ \Illuminate\Support\Str::limit($complaint->message, 140) }}</p>
                        </div>
                        <span class="shrink-0 text-xs font-semibold px-2 py-1 rounded {{ $badge[$complaint->status] ?? '' }}">
                            {{ \App\Models\Complaint::STATUSES[$complaint->status] ?? $complaint->status }}
                        </span>
                    </div>
                </a>
            @empty
                <div class="text-center text-gray-500">No complaints found.</div>
            @endforelse

            {{ $complaints->links() }}
        </div>
    </div>
</x-app-layout>
