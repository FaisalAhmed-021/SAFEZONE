<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Post a Job</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                <p class="text-sm text-gray-600 mb-4">
                    This job will be listed in your area: <strong>{{ auth()->user()->area?->name }}</strong>.
                </p>

                <form method="POST" action="{{ route('jobs.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="title" value="Job title" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>

                    <div>
                        <x-input-label for="company" value="Company / employer (optional)" />
                        <x-text-input id="company" name="company" type="text" class="mt-1 block w-full" :value="old('company')" />
                        <x-input-error class="mt-2" :messages="$errors->get('company')" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="job_type" value="Job type" />
                            <select id="job_type" name="job_type" required
                                class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                                @foreach (\App\Models\JobListing::TYPES as $t)
                                    <option value="{{ $t }}" @selected(old('job_type') === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('job_type')" />
                        </div>

                        <div>
                            <x-input-label for="salary" value="Salary / pay (optional)" />
                            <x-text-input id="salary" name="salary" type="text" class="mt-1 block w-full" :value="old('salary')" />
                            <x-input-error class="mt-2" :messages="$errors->get('salary')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="description" value="Description" />
                        <textarea id="description" name="description" rows="5" maxlength="3000" required
                            class="block mt-1 w-full border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">{{ old('description') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('description')" />
                    </div>

                    <div>
                        <x-input-label for="contact" value="How to apply (phone, email, etc.)" />
                        <x-text-input id="contact" name="contact" type="text" class="mt-1 block w-full" :value="old('contact')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('contact')" />
                    </div>

                    <div class="flex justify-end gap-3">
                        <x-link-button :href="route('jobs.index')" class="!bg-gray-400">Cancel</x-link-button>
                        <x-primary-button>Post Job</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
