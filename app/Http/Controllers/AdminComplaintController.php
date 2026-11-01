<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $status = array_key_exists($status, Complaint::STATUSES) ? $status : null;
        $search = trim((string) $request->query('q', ''));

        $counts = Complaint::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $complaints = Complaint::with('user')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($w) use ($search) {
                    $w->where('subject', 'like', "%{$search}%")->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.complaints.index', compact('complaints', 'counts', 'status', 'search'));
    }

    public function show(Complaint $complaint): View
    {
        $complaint->load('user.area');

        return view('admin.complaints.show', compact('complaint'));
    }

    public function update(Request $request, Complaint $complaint): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Complaint::STATUSES))],
            'admin_remark' => ['nullable', 'string', 'max:1000'],
        ]);

        $complaint->update([
            'status' => $data['status'],
            'admin_remark' => $data['admin_remark'] ?? null,
            'handled_at' => $data['status'] === 'pending' ? null : now(),
        ]);

        return redirect()->route('admin.complaints.show', $complaint)->with('status', 'Complaint updated.');
    }
}
