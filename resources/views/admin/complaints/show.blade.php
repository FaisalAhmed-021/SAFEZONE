@php
    $badge = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'solved' => 'bg-green-100 text-green-800',
        'not_solved' => 'bg-red-100 text-red-800',
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin: Complaint #{{ $complaint->id }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <x-admin-nav />

            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6 space-y-3">
                <div class="flex justify-between items-start gap-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $complaint->subject }}</h3>
                    <span class="shrink-0 text-xs font-semibold px-2 py-1 rounded {{ $badge[$complaint->status] ?? '' }}">
                        {{ \App\Models\Complaint::STATUSES[$complaint->status] ?? $complaint->status }}
                    </span>
                </div>

                <div class="text-sm text-gray-600">
                    From <strong>{{ $complaint->user->name }}</strong> ({{ $complaint->user->email }})
                    @if ($complaint->user->area) · {{ $complaint->user->area->name }}@endif
                </div>
                <div class="text-sm text-gray-600">
                    About: {{ \App\Models\Complaint::CATEGORIES[$complaint->category] ?? $complaint->category }}
                    · Sent {{ $complaint->created_at->format('d M Y, h:i A') }}
                    @if ($complaint->handled_at) · Handled {{ $complaint->handled_at->format('d M Y, h:i A') }}@endif
                </div>

                <p class="pt-2 text-gray-800 whitespace-pre-line">{{ $complaint->message }}</p>
            </div>

            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Update status</h3>

                <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="status" value="Status" />
                        <select id="status" name="status" required
                            class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                            @foreach (\App\Models\Complaint::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $complaint->status) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status')" />
                    </div>

                    <div>
                        <x-input-label for="admin_remark" value="Remark for the member (they can see this)" />
                        <textarea id="admin_remark" name="admin_remark" rows="4" maxlength="1000"
                            class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">{{ old('admin_remark', $complaint->admin_remark) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('admin_remark')" />
                    </div>

                    <div class="flex justify-between items-center">
                        <a href="{{ route('admin.complaints.index') }}" class="text-sm text-gray-600 underline">&larr; All complaints</a>
                        <x-primary-button>Save</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
