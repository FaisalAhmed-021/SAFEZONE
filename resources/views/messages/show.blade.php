<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('messages.index') }}" class="text-sm text-[#10606F] underline">&larr; All chats</a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $friend->name }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <x-flash />

            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6 space-y-3">
                @forelse ($messages as $message)
                    @php $mine = $message->sender_id == auth()->id(); @endphp
                    <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-xs sm:max-w-md px-4 py-2 rounded-lg {{ $mine ? 'bg-[#10606F] text-white' : 'bg-gray-100 text-gray-900' }}">
                            @if ($message->body !== '')
                                <p class="whitespace-pre-line break-words">{{ $message->body }}</p>
                            @endif
                            @if ($message->image_url)
                                <a href="{{ $message->image_url }}" target="_blank">
                                    <img src="{{ $message->image_url }}" alt="Photo" class="mt-1 rounded-md max-h-64 w-auto" loading="lazy">
                                </a>
                            @endif
                            <p class="text-xs opacity-70 mt-1">{{ $message->created_at->format('d M, h:i A') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500">No messages yet. Say hello!</div>
                @endforelse
            </div>

            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <form method="POST" action="{{ route('messages.store', $friend) }}" enctype="multipart/form-data">
                    @csrf
                    <textarea name="body" rows="2" maxlength="2000" placeholder="Write a message..."
                        class="w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">{{ old('body') }}</textarea>
                    <x-input-error :messages="$errors->get('body')" class="mt-2" />

                    <div class="mt-3">
                        <input type="file" name="image" accept="image/png,image/jpeg,image/webp"
                            class="block w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>
                    <div class="mt-3 flex justify-between items-center">
                        <a href="{{ route('messages.show', $friend) }}" class="text-xs text-gray-500 underline">Refresh</a>
                        <x-primary-button>Send</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>window.scrollTo(0, document.body.scrollHeight);</script>
</x-app-layout>
