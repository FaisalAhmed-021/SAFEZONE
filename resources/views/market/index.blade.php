<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buy &amp; Sell</h2>
            <x-link-button :href="route('market.create')">New Listing</x-link-button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="GET" action="{{ route('market.index') }}" class="flex flex-wrap gap-2">
                <input type="hidden" name="scope" value="{{ $scope }}">
                <input type="text" name="q" value="{{ $q }}" placeholder="Search items..."
                    class="flex-1 min-w-[12rem] border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                <select name="type" class="border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                    <option value="">Selling &amp; wanted</option>
                    <option value="sell" @selected($type === 'sell')>For sale</option>
                    <option value="buy" @selected($type === 'buy')>Wanted</option>
                </select>
                <x-primary-button>Search</x-primary-button>
            </form>

            <x-scope-tabs route="market.index" :scope="$scope" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse ($listings as $listing)
                    <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6 flex flex-col">
                        <div class="flex justify-between items-start">
                            <span class="text-xs font-semibold px-2 py-0.5 rounded {{ $listing->type === 'sell' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $listing->type === 'sell' ? 'For sale' : 'Wanted' }}
                            </span>
                            @if ($listing->price !== null)
                                <span class="font-bold text-gray-900">{{ number_format($listing->price, 2) }}</span>
                            @endif
                        </div>
                        @if ($listing->image_url)
                            <a href="{{ $listing->image_url }}" target="_blank">
                                <img src="{{ $listing->image_url }}" alt="{{ $listing->title }}" class="mt-3 rounded-lg h-48 w-full object-cover" loading="lazy">
                            </a>
                        @endif
                        <div class="mt-2 text-lg font-semibold text-gray-900">{{ $listing->title }}</div>
                        <p class="mt-1 text-sm text-gray-700 whitespace-pre-line">{{ \Illuminate\Support\Str::limit($listing->description, 200) }}</p>
                        <div class="mt-3 text-xs text-gray-500">
                            {{ $listing->area->name }} · {{ $listing->user->name }}
                            @if ($listing->user->is_admin)
                                <span class="align-middle text-[10px] font-bold uppercase tracking-wider bg-[#10606F] text-white rounded px-1.5 py-0.5">Admin</span>
                            @endif
                            · {{ $listing->created_at->diffForHumans() }}
                        </div>
                        <div class="mt-1 text-sm"><span class="font-semibold">Contact:</span> {{ $listing->contact }}</div>

                        @if ($listing->user_id == auth()->id())
                            <div class="mt-3 flex gap-3 text-xs">
                                <form method="POST" action="{{ route('market.close', $listing) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="text-[#10606F] hover:underline">Mark as {{ $listing->type === 'sell' ? 'sold' : 'found' }}</button>
                                </form>
                                <form method="POST" action="{{ route('market.destroy', $listing) }}" onsubmit="return confirm('Delete this listing?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="sm:col-span-2 text-center text-gray-500">No listings found.</div>
                @endforelse
            </div>

            {{ $listings->links() }}
        </div>
    </div>
</x-app-layout>
