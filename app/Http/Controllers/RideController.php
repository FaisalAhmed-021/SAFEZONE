<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Ride;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RideController extends Controller
{
    public function index(Request $request): View
    {
        $areaId = $request->user()->area_id;
        $scope = $request->query('scope', 'area');
        $from = $request->integer('from');
        $to = $request->integer('to');

        $rides = Ride::with(['driver', 'fromArea', 'toArea'])
            ->withCount(['requests as accepted_count' => fn ($q) => $q->where('status', 'accepted')])
            ->where('departs_at', '>=', now())
            ->when($scope === 'area', function ($query) use ($areaId) {
                $query->where(function ($w) use ($areaId) {
                    $w->where('from_area_id', $areaId)->orWhere('to_area_id', $areaId);
                });
            })
            ->when($from, fn ($query) => $query->where('from_area_id', $from))
            ->when($to, fn ($query) => $query->where('to_area_id', $to))
            ->orderBy('departs_at')
            ->paginate(10)
            ->withQueryString();

        $areas = Area::orderBy('name')->get();

        return view('rides.index', compact('rides', 'areas', 'scope', 'from', 'to'));
    }

    public function create(Request $request): View
    {
        $areas = Area::orderBy('name')->get();

        return view('rides.create', compact('areas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'from_area_id' => ['required', 'exists:areas,id'],
            'to_area_id' => ['required', 'exists:areas,id', 'different:from_area_id'],
            'departs_at' => ['required', 'date', 'after:now'],
            'seats' => ['required', 'integer', 'min:1', 'max:10'],
            'car_serial' => ['required', 'string', 'max:50'],
            'car_details' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
            'car_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $photo = $request->hasFile('car_photo')
            ? $request->file('car_photo')->store('cars', config('safezone.media_disk'))
            : null;

        $ride = Ride::create(collect($data)->except('car_photo')->all() + [
            'driver_id' => $request->user()->id,
            'car_photo' => $photo,
        ]);

        return redirect()->route('rides.show', $ride)->with('status', 'Ride posted.');
    }

    public function show(Request $request, Ride $ride): View
    {
        $ride->load(['driver', 'fromArea', 'toArea']);

        $me = $request->user();
        $isDriver = $ride->driver_id == $me->id;
        $seatsLeft = $ride->seatsLeft();

        $requests = $isDriver
            ? $ride->requests()->with('user.area')->orderBy('created_at')->get()
            : collect();

        $myRequest = $isDriver ? null : $ride->requests()->where('user_id', $me->id)->first();

        return view('rides.show', compact('ride', 'isDriver', 'seatsLeft', 'requests', 'myRequest'));
    }

    public function destroy(Request $request, Ride $ride): RedirectResponse
    {
        abort_unless($ride->driver_id == $request->user()->id, 403);

        if ($ride->car_photo) {
            Storage::disk(config('safezone.media_disk'))->delete($ride->car_photo);
        }

        $ride->delete();

        return redirect()->route('rides.index')->with('status', 'Ride removed.');
    }
}
