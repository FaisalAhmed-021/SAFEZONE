<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Community Feed</h2>
                <p class="text-xs text-gray-500">Stay connected with your neighbours</p>
            </div>
            @if (auth()->user()->is_admin)
                <x-link-button :href="route('admin.announcements.create')" class="!bg-[#E4684F] hover:!bg-[#d65a41]">Post notice</x-link-button>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-flash />

            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
                    @csrf
                    <textarea name="body" rows="3" maxlength="1000"
                        placeholder="What's happening in your area?"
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

            <div class="flex gap-4 text-sm">
                <a href="{{ route('dashboard', ['scope' => 'area']) }}"
                   class="{{ $scope === 'area' ? 'font-bold text-[#10606F]' : 'text-gray-600' }}">My Area</a>
                <a href="{{ route('dashboard', ['scope' => 'all']) }}"
                   class="{{ $scope === 'all' ? 'font-bold text-[#10606F]' : 'text-gray-600' }}">All Areas</a>
            </div>

            @forelse ($posts as $post)
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6 {{ $post->is_announcement ? 'border-l-4 !border-l-[#E4684F] bg-[#E4684F]/5' : '' }}">
                    @if ($post->is_announcement)
                        <div class="mb-2 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-[#E4684F]">
                            <x-icon name="megaphone" class="h-4 w-4" /> Official notice
                        </div>
                    @endif
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="font-semibold text-gray-900">
                                {{ $post->user->name }}
                                @if ($post->user->is_admin)
                                    <span class="ms-1 align-middle text-[10px] font-bold uppercase tracking-wider bg-[#10606F] text-white rounded px-1.5 py-0.5">Admin</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $post->is_announcement ? 'All areas' : $post->area->name }} · {{ $post->created_at->diffForHumans() }}
                            </div>
                        </div>
                        @if ($post->user_id == auth()->id())
                            <form method="POST" action="{{ route('posts.destroy', $post) }}"
                                  onsubmit="return confirm('Delete this post?')">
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
                            <img src="{{ $post->image_url }}" alt="Post photo" class="mt-3 rounded-lg max-h-96 w-auto" loading="lazy">
                        </a>
                    @endif
                </div>
            @empty
                <div class="text-center text-gray-500">No posts yet. Be the first to share something!</div>
            @endforelse

            {{ $posts->links() }}
        </div>
    </div>
</x-app-layout>
