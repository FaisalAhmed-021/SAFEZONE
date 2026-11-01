<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobListingController extends Controller
{
    public function index(Request $request): View
    {
        $scope = $request->query('scope', 'area');
        $q = trim((string) $request->query('q', ''));
        $type = in_array($request->query('type'), JobListing::TYPES, true) ? $request->query('type') : null;

        $jobs = JobListing::with(['user', 'area'])
            ->when($scope === 'area', fn ($query) => $query->where('area_id', $request->user()->area_id))
            ->when($type, fn ($query) => $query->where('job_type', $type))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")->orWhere('company', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('jobs.index', compact('jobs', 'scope', 'q', 'type'));
    }

    public function create(): View
    {
        return view('jobs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'job_type' => ['required', 'in:'.implode(',', JobListing::TYPES)],
            'salary' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:3000'],
            'contact' => ['required', 'string', 'max:150'],
        ]);

        JobListing::create($data + [
            'user_id' => $request->user()->id,
            'area_id' => $request->user()->area_id,
        ]);

        return redirect()->route('jobs.index')->with('status', 'Job posted in your area.');
    }

    public function destroy(Request $request, JobListing $job): RedirectResponse
    {
        abort_unless($job->user_id == $request->user()->id, 403);

        $job->delete();

        return back()->with('status', 'Job removed.');
    }
}
