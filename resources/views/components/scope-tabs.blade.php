@props(['route', 'scope'])
<div class="flex gap-4 text-sm">
    <a href="{{ route($route, array_merge(request()->except(['scope', 'page']), ['scope' => 'area'])) }}"
       class="{{ $scope === 'area' ? 'font-bold text-[#10606F]' : 'text-gray-600' }}">My Area</a>
    <a href="{{ route($route, array_merge(request()->except(['scope', 'page']), ['scope' => 'all'])) }}"
       class="{{ $scope === 'all' ? 'font-bold text-[#10606F]' : 'text-gray-600' }}">All Areas</a>
</div>
