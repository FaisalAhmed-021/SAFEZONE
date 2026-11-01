<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $complaints = Complaint::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('complaints.index', compact('complaints'));
    }

    public function create(): View
    {
        return view('complaints.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys(Complaint::CATEGORIES))],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Complaint::create($data + [
            'user_id' => $request->user()->id,
            'status' => 'pending',
        ]);

        return redirect()->route('complaints.index')
            ->with('status', 'Your complaint was sent to the admin. You can follow its status here.');
    }
}
