<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function index(Request $request): View
    {
        $scope = $request->query('scope', 'area');
        $q = trim((string) $request->query('q', ''));

        $groups = Group::with(['area', 'owner'])
            ->withCount('members')
            ->when($scope === 'area', fn ($query) => $query->where('area_id', $request->user()->area_id))
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $myGroupIds = $request->user()->groups()->pluck('groups.id')->all();

        return view('groups.index', compact('groups', 'scope', 'q', 'myGroupIds'));
    }

    public function create(): View
    {
        return view('groups.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        $group = Group::create([
            'owner_id' => $user->id,
            'area_id' => $user->area_id,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        $group->members()->attach($user->id);

        return redirect()->route('groups.show', $group)->with('status', 'Group created.');
    }

    public function show(Request $request, Group $group): View
    {
        $group->load(['area', 'owner'])->loadCount('members');

        $posts = $group->posts()->with('user')->latest()->paginate(10);
        $isMember = $group->members()->where('users.id', $request->user()->id)->exists();
        $members = $group->members()->orderBy('name')->limit(12)->get();

        return view('groups.show', compact('group', 'posts', 'isMember', 'members'));
    }

    public function join(Request $request, Group $group): RedirectResponse
    {
        $group->members()->syncWithoutDetaching([$request->user()->id]);

        return back()->with('status', 'You joined the group.');
    }

    public function leave(Request $request, Group $group): RedirectResponse
    {
        if ($group->owner_id == $request->user()->id) {
            return back()->with('error', 'The owner cannot leave. Delete the group instead.');
        }

        $group->members()->detach($request->user()->id);

        return redirect()->route('groups.index')->with('status', 'You left the group.');
    }

    public function destroy(Request $request, Group $group): RedirectResponse
    {
        abort_unless($group->owner_id == $request->user()->id, 403);

        $group->posts()->whereNotNull('image_path')->pluck('image_path')
            ->each(fn ($path) => Storage::disk(config('safezone.media_disk'))->delete($path));

        $group->delete();

        return redirect()->route('groups.index')->with('status', 'Group deleted.');
    }
}
