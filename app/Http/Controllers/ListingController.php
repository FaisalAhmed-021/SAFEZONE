<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        $scope = $request->query('scope', 'area');
        $q = trim((string) $request->query('q', ''));
        $type = in_array($request->query('type'), ['sell', 'buy'], true) ? $request->query('type') : null;

        $listings = Listing::with(['user', 'area'])
            ->where('status', 'active')
            ->when($scope === 'area', fn ($query) => $query->where('area_id', $request->user()->area_id))
            ->when($type, fn ($query) => $query->where('type', $type))
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('market.index', compact('listings', 'scope', 'q', 'type'));
    }

    public function create(): View
    {
        return view('market.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:sell,buy'],
            'title' => ['required', 'string', 'max:150'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'description' => ['required', 'string', 'max:2000'],
            'contact' => ['required', 'string', 'max:150'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $path = $request->hasFile('image')
            ? $request->file('image')->store('listings', config('safezone.media_disk'))
            : null;

        Listing::create(collect($data)->except('image')->all() + [
            'user_id' => $request->user()->id,
            'area_id' => $request->user()->area_id,
            'status' => 'active',
            'image_path' => $path,
        ]);

        return redirect()->route('market.index')->with('status', 'Listing posted in your area.');
    }

    public function close(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($listing->user_id == $request->user()->id, 403);

        $listing->update(['status' => 'closed']);

        return back()->with('status', 'Listing marked as closed.');
    }

    public function destroy(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($listing->user_id == $request->user()->id, 403);

        if ($listing->image_path) {
            Storage::disk(config('safezone.media_disk'))->delete($listing->image_path);
        }

        $listing->delete();

        return back()->with('status', 'Listing deleted.');
    }
}
