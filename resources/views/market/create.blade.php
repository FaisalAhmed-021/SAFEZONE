<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Listing</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <p class="text-sm text-gray-600 mb-4">
                    This listing will appear in your area: <strong>{{ auth()->user()->area?->name }}</strong>.
                </p>

                <form method="POST" action="{{ route('market.store') }}" class="space-y-4" enctype="multipart/form-data">
                    @csrf

                    <div>
                        <x-input-label for="type" value="I want to" />
                        <select id="type" name="type" required
                            class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                            <option value="sell" @selected(old('type', 'sell') === 'sell')>Sell something</option>
                            <option value="buy" @selected(old('type') === 'buy')>Buy something (wanted)</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('type')" />
                    </div>

                    <div>
                        <x-input-label for="title" value="Title" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>

                    <div>
                        <x-input-label for="price" value="Price / budget (optional)" />
                        <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('price')" />
                        <x-input-error class="mt-2" :messages="$errors->get('price')" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Description" />
                        <textarea id="description" name="description" rows="4" maxlength="2000" required
                            class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">{{ old('description') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('description')" />
                    </div>

                    <div>
                        <x-input-label for="contact" value="Contact (phone, email, etc.)" />
                        <x-text-input id="contact" name="contact" type="text" class="mt-1 block w-full" :value="old('contact', auth()->user()->phone)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('contact')" />
                    </div>

                    <div>
                        <x-input-label for="image" value="Photo (optional, up to 4 MB)" />
                        <input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp"
                            class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                        <x-input-error class="mt-2" :messages="$errors->get('image')" />
                    </div>

                    <div class="flex justify-end gap-3">
                        <x-link-button :href="route('market.index')" class="!bg-gray-400">Cancel</x-link-button>
                        <x-primary-button>Post Listing</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
