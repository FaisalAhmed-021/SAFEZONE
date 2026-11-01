<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use App\Models\RideRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RideRequestController extends Controller
{
    public function store(Request $request, Ride $ride): RedirectResponse
    {
        $user = $request->user();

        if ($ride->driver_id == $user->id) {
            return back()->with('error', 'You cannot request your own ride.');
        }

        if ($ride->departs_at->isPast()) {
            return back()->with('error', 'This ride has already departed.');
        }

        if ($ride->seatsLeft() < 1) {
            return back()->with('error', 'No seats left on this ride.');
        }

        if ($ride->requests()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'You already requested this ride.');
        }

        $data = $request->validate([
            'message' => ['nullable', 'string', 'max:300'],
        ]);

        $ride->requests()->create([
            'user_id' => $user->id,
            'message' => $data['message'] ?? null,
        ]);

        return back()->with('status', 'Ride requested. The driver will review it.');
    }

    public function update(Request $request, RideRequest $rideRequest): RedirectResponse
    {
        $ride = $rideRequest->ride;
        abort_unless($ride->driver_id == $request->user()->id, 403);

        $data = $request->validate([
            'status' => ['required', 'in:accepted,declined'],
        ]);

        if ($data['status'] === 'accepted' && $rideRequest->status !== 'accepted' && $ride->seatsLeft() < 1) {
            return back()->with('error', 'No seats left to accept this request.');
        }

        $rideRequest->update(['status' => $data['status']]);

        return back()->with('status', 'Request '.$data['status'].'.');
    }

    public function destroy(Request $request, RideRequest $rideRequest): RedirectResponse
    {
        $id = $request->user()->id;
        abort_unless($rideRequest->user_id == $id || $rideRequest->ride->driver_id == $id, 403);

        $rideRequest->delete();

        return back()->with('status', 'Request removed.');
    }
}
