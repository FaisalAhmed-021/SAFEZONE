<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Post a Notice</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <x-admin-nav />

            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <div class="flex items-start gap-3 mb-4">
                    <span class="h-10 w-10 shrink-0 rounded-xl bg-[#E2F4F0] text-[#10606F] flex items-center justify-center">
                        <x-icon name="megaphone" class="h-5 w-5" />
                    </span>
                    <div>
                        <h3 class="font-semibold text-gray-900">Notice for all members</h3>
                        <p class="text-sm text-gray-600">
                            It appears at the top of every member's Community Feed, in every area, marked
                            <span class="font-semibold text-[#10606F]">Official notice · Admin</span>
                            so members can tell it comes from you.
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.announcements.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="body" value="Notice" />
                        <textarea id="body" name="body" rows="5" maxlength="1000" placeholder="Write your notice for the community..."
                            class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-lg shadow-sm">{{ old('body') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('body')" />
                    </div>

                    <div>
                        <x-input-label for="image" value="Photo (optional, up to 4 MB)" />
                        <input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp"
                            class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                        <x-input-error class="mt-2" :messages="$errors->get('image')" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>Post Notice</x-primary-button>
                    </div>
                </form>
            </div>

            @if ($recent->isNotEmpty())
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                    <h3 class="font-semibold text-gray-900 mb-3">Your latest notices</h3>
                    @foreach ($recent as $notice)
                        <div class="py-3 border-t first:border-t-0">
                            <p class="text-sm text-gray-800 whitespace-pre-line">{{ $notice->body !== '' ? \Illuminate\Support\Str::limit($notice->body, 200) : '(photo only)' }}</p>
                            <div class="text-xs text-gray-500 mt-1">{{ $notice->created_at->diffForHumans() }}</div>
                        </div>
                    @endforeach
                    <p class="mt-3 text-xs text-gray-500">To remove a notice, open Dashboard posts in the admin menu and delete it.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
