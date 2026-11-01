<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin: {{ $label }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <x-admin-nav />

            <form method="GET" action="{{ route('admin.content.index', $type) }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Search {{ strtolower($label) }}..."
                    class="flex-1 border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                <x-primary-button>Search</x-primary-button>
            </form>

            @forelse ($rows as $row)
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-5 flex justify-between items-start gap-4">
                    <div class="flex gap-4">
                        @if ($row['image'])
                            <a href="{{ $row['image'] }}" target="_blank" class="shrink-0">
                                <img src="{{ $row['image'] }}" alt="" class="h-20 w-20 rounded-md object-cover" loading="lazy">
                            </a>
                        @endif
                        <div>
                            <div class="font-semibold text-gray-900 break-words">{{ $row['title'] }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                by {{ $row['author'] ?? 'unknown' }}
                                @if ($row['meta']) · {{ $row['meta'] }}@endif
                                · {{ $row['when']->diffForHumans() }}
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.content.destroy', [$type, $row['id']]) }}"
                          onsubmit="return confirm('Delete this item permanently?')" class="shrink-0">
                        @csrf
                        @method('DELETE')
                        <x-primary-button class="!bg-red-600 hover:!bg-red-500">Delete</x-primary-button>
                    </form>
                </div>
            @empty
                <div class="text-center text-gray-500">Nothing here.</div>
            @endforelse

            {{ $items->links() }}
        </div>
    </div>
</x-app-layout>
