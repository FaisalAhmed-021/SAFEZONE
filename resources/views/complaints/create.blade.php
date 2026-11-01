<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Complaint</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <form method="POST" action="{{ route('complaints.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="category" value="What is it about?" />
                        <select id="category" name="category" required
                            class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                            @foreach (\App\Models\Complaint::CATEGORIES as $key => $label)
                                <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('category')" />
                    </div>

                    <div>
                        <x-input-label for="subject" value="Subject" />
                        <x-text-input id="subject" name="subject" type="text" class="mt-1 block w-full" :value="old('subject')" required maxlength="150" />
                        <x-input-error class="mt-2" :messages="$errors->get('subject')" />
                    </div>

                    <div>
                        <x-input-label for="message" value="Describe the problem (include names or where you saw it)" />
                        <textarea id="message" name="message" rows="6" maxlength="2000" required
                            class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">{{ old('message') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('message')" />
                    </div>

                    <div class="flex justify-end gap-3">
                        <x-link-button :href="route('complaints.index')" class="!bg-gray-400">Cancel</x-link-button>
                        <x-primary-button>Send to Admin</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
