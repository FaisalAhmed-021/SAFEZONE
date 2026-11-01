<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\EmergencyContact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmergencyContactController extends Controller
{
    public function index(Request $request): View
    {
        $me = $request->user();
        $scope = $request->query('scope', 'area');

        $contacts = EmergencyContact::with('area')
            ->when($scope === 'area', function ($query) use ($me) {
                // contacts for my area, plus contacts that apply everywhere
                $query->where(function ($w) use ($me) {
                    $w->where('area_id', $me->area_id)->orWhereNull('area_id');
                });
            })
            ->orderBy('name')
            ->get()
            ->groupBy('service');

        $areas = $me->is_admin ? Area::orderBy('name')->get() : collect();

        return view('emergency.index', compact('contacts', 'areas', 'scope'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        EmergencyContact::create($this->validated($request));

        return redirect()->route('emergency.index')->with('status', 'Emergency contact added.');
    }

    public function edit(Request $request, EmergencyContact $emergencyContact): View
    {
        $this->authorizeAdmin($request);

        $areas = Area::orderBy('name')->get();

        return view('emergency.edit', compact('emergencyContact', 'areas'));
    }

    public function update(Request $request, EmergencyContact $emergencyContact): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $emergencyContact->update($this->validated($request));

        return redirect()->route('emergency.index')->with('status', 'Emergency contact updated.');
    }

    public function destroy(Request $request, EmergencyContact $emergencyContact): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $emergencyContact->delete();

        return redirect()->route('emergency.index')->with('status', 'Emergency contact removed.');
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()->is_admin, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'service' => ['required', Rule::in(array_keys(EmergencyContact::SERVICES))],
            'area_id' => ['nullable', 'exists:areas,id'],
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
