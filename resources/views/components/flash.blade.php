@if (session('status') && session('status') !== 'details-updated')
    <div class="bg-green-100 text-green-800 px-4 py-2 rounded">{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="bg-red-100 text-red-800 px-4 py-2 rounded">{{ session('error') }}</div>
@endif
