<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Board</h2>
            <x-link-button :href="route('jobs.create')">Post a Job</x-link-button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="GET" action="{{ route('jobs.index') }}" class="flex flex-wrap gap-2">
                <input type="hidden" name="scope" value="{{ $scope }}">
                <input type="text" name="q" value="{{ $q }}" placeholder="Search by title or company..."
                    class="flex-1 min-w-[12rem] border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                <select name="type" class="border-gray-300 focus:border-[#108B94] focus:ring-[#108B94] rounded-md shadow-sm">
                    <option value="">All types</option>
                    @foreach (\App\Models\JobListing::TYPES as $t)
                        <option value="{{ $t }}" @selected($type === $t)>{{ $t }}</option>
                    @endforeach
                </select>
                <x-primary-button>Search</x-primary-button>
            </form>

            <x-scope-tabs route="jobs.index" :scope="$scope" />

            @forelse ($jobs as $job)
                <div class="bg-white shadow-sm rounded-2xl border border-[#98D8D0]/50 p-6">
                    <div class="flex justify-between items-start gap-4">
                        <div>
                            <div class="text-lg font-semibold text-gray-900">{{ $job->title }}</div>
                            <div class="text-sm text-gray-600">
                                @if ($job->company){{ $job->company }} · @endif{{ $job->job_type }}@if ($job->salary) · {{ $job->salary }}@endif
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $job->area->name }} · posted by {{ $job->user->name }} · {{ $job->created_at->diffForHumans() }}
                            </div>
                        </div>
                        @if ($job->user_id == auth()->id())
                            <form method="POST" action="{{ route('jobs.destroy', $job) }}" onsubmit="return confirm('Remove this job?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Delete</button>
                            </form>
                        @endif
                    </div>
                    <p class="mt-3 text-gray-800 whitespace-pre-line">{{ $job->description }}</p>
                    <div class="mt-3 text-sm"><span class="font-semibold">Apply / contact:</span> {{ $job->contact }}</div>
                </div>
            @empty
                <div class="text-center text-gray-500">No jobs found.</div>
            @endforelse

            {{ $jobs->links() }}
        </div>
    </div>
</x-app-layout>
