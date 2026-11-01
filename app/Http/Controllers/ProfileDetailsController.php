<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileDetailsController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'area_id' => ['required', 'exists:areas,id'],
            'phone' => ['nullable', 'string', 'max:20'],
            'blood_group' => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'bio' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();
        $user->fill($data);

        // A donor listing needs a blood group.
        if (empty($data['blood_group'])) {
            $user->is_donor = false;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('status', 'details-updated');
    }
}
