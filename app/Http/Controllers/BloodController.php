<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BloodController extends Controller
{
    public function index(Request $request): View
    {
        $me = $request->user();
        $scope = $request->query('scope', 'area');
        $group = in_array($request->query('group'), BloodRequest::GROUPS, true) ? $request->query('group') : null;

        $requests = BloodRequest::with(['user', 'area'])
            ->where('status', 'open')
            ->when($scope === 'area', fn ($query) => $query->where('area_id', $me->area_id))
            ->when($group, fn ($query) => $query->where('blood_group', $group))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $donors = User::with('area')
            ->where('is_donor', true)
            ->whereNotNull('blood_group')
            ->where('id', '!=', $me->id)
            ->when($scope === 'area', fn ($query) => $query->where('area_id', $me->area_id))
            ->when($group, fn ($query) => $query->where('blood_group', $group))
            ->orderBy('name')
            ->limit(30)
            ->get();

        return view('blood.index', compact('requests', 'donors', 'scope', 'group'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'blood_group' => ['required', 'in:'.implode(',', BloodRequest::GROUPS)],
            'units_needed' => ['required', 'integer', 'min:1', 'max:10'],
            'hospital' => ['required', 'string', 'max:255'],
            'needed_by' => ['nullable', 'date', 'after_or_equal:today'],
            'contact' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        BloodRequest::create($data + [
            'user_id' => $request->user()->id,
            'area_id' => $request->user()->area_id,
            'status' => 'open',
        ]);

        return redirect()->route('blood.index')->with('status', 'Blood request posted in your area.');
    }

    public function fulfill(Request $request, BloodRequest $bloodRequest): RedirectResponse
    {
        abort_unless($bloodRequest->user_id == $request->user()->id, 403);

        $bloodRequest->update(['status' => 'fulfilled']);

        return back()->with('status', 'Marked as fulfilled. Thank you to everyone who helped!');
    }

    public function destroy(Request $request, BloodRequest $bloodRequest): RedirectResponse
    {
        abort_unless($bloodRequest->user_id == $request->user()->id, 403);

        $bloodRequest->delete();

        return back()->with('status', 'Request deleted.');
    }

    public function toggleDonor(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->blood_group) {
            return back()->with('error', 'Add your blood group in Profile > SafeZone Details first.');
        }

        $user->update(['is_donor' => ! $user->is_donor]);

        return back()->with('status', $user->is_donor
            ? 'You are now listed as an available donor in your area.'
            : 'You are no longer listed as a donor.');
    }
}
