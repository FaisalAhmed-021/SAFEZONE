<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $group->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <div class="flex justify-between items-start gap-4">
                    <div>
                        <div class="text-xs text-gray-500">
                            {{ $group->area->name }} · {{ $group->members_count }} {{ \Illuminate\Support\Str::plural('member', $group->members_count) }} · created by {{ $group->owner->name }}
                        </div>
                        @if ($group->description)
                            <p class="mt-3 text-gray-800 whitespace-pre-line">{{ $group->description }}</p>
                        @endif
                    </div>

                    <div class="shrink-0 flex gap-2">
                        @if (! $isMember)
                            <form method="POST" action="{{ route('groups.join', $group) }}">
                                @csrf
                                <x-primary-button>Join</x-primary-button>
                            </form>
                        @elseif ($group->owner_id != auth()->id())
                            <form method="POST" action="{{ route('groups.leave', $group) }}" onsubmit="return confirm('Leave this group?')">
                                @csrf
                                @method('DELETE')
                                <x-primary-button class="!bg-gray-500">Leave</x-primary-button>
                            </form>
                        @endif

                        @if ($group->owner_id == auth()->id())
                            <form method="POST" action="{{ route('groups.destroy', $group) }}" onsubmit="return confirm('Delete this group and all its posts?')">
                                @csrf
                                @method('DELETE')
                                <x-primary-button class="!bg-red-600">Delete</x-primary-button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="mt-4 text-sm text-gray-600">
                    <span class="font-semibold">Members:</span>
                    {{ $members->pluck('name')->implode(', ') }}@if ($group->members_count > $members->count()) and {{ $group->members_count - $members->count() }} more @endif
                </div>
            </div>

            @if ($isMember)
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                    <form method="POST" action="{{ route('groups.posts.store', $group) }}" enctype="multipart/form-data">
                        @csrf
                        <textarea name="body" rows="3" maxlength="1000" placeholder="Share something with the group..."
                            class="w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">{{ old('body') }}</textarea>
                        <x-input-error :messages="$errors->get('body')" class="mt-2" />

                        <div class="mt-3">
                            <label class="block text-sm text-gray-600 mb-1">Add a photo (optional, up to 4 MB)</label>
                            <input type="file" name="image" accept="image/png,image/jpeg,image/webp"
                                class="block w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>
                        <div class="mt-3 flex justify-end">
                            <x-primary-button>Post</x-primary-button>
                        </div>
                    </form>
                </div>
            @else
                <div class="text-center text-gray-500">Join this group to post and join the conversation.</div>
            @endif

            @forelse ($posts as $post)
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="font-semibold text-gray-900">
                                {{ $post->user->name }}
                                @if ($post->user->is_admin)
                                    <span class="ms-1 align-middle text-[10px] font-bold uppercase tracking-wider bg-[#10606F] text-white rounded px-1.5 py-0.5">Admin</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</div>
                        </div>
                        @if ($post->user_id == auth()->id() || $group->owner_id == auth()->id())
                            <form method="POST" action="{{ route('groups.posts.destroy', [$group, $post]) }}" onsubmit="return confirm('Delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Delete</button>
                            </form>
                        @endif
                    </div>
                    @if ($post->body !== '')
                        <p class="mt-3 text-gray-800 whitespace-pre-line">{{ $post->body }}</p>
                    @endif
                    @if ($post->image_url)
                        <a href="{{ $post->image_url }}" target="_blank">
                            <img src="{{ $post->image_url }}" alt="Group post photo" class="mt-3 rounded-lg max-h-96 w-auto" loading="lazy">
                        </a>
                    @endif
                </div>
            @empty
                <div class="text-center text-gray-500">No posts in this group yet.</div>
            @endforelse

            {{ $posts->links() }}
        </div>
    </div>
</x-app-layout>
