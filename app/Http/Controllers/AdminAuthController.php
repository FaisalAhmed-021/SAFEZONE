<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user() && $request->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'admin_username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $attempt = Auth::attempt([
            'admin_username' => $credentials['admin_username'],
            'password' => $credentials['password'],
            'is_admin' => true,
        ]);

        if (! $attempt) {
            throw ValidationException::withMessages([
                'admin_username' => 'The admin name or password is incorrect.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }
}
