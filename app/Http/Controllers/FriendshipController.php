<?php

namespace App\Http\Controllers;

use App\Models\Friendship;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FriendshipController extends Controller
{
    public function index(Request $request): View
    {
        $me = $request->user();
        $scope = $request->query('scope', 'area');
        $q = trim((string) $request->query('q', ''));

        $people = User::with('area')
            ->where('id', '!=', $me->id)
            ->when($scope === 'area', fn ($query) => $query->where('area_id', $me->area_id))
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $friendships = Friendship::where('requester_id', $me->id)
            ->orWhere('addressee_id', $me->id)
            ->get()
            ->keyBy(fn ($f) => $f->requester_id == $me->id ? $f->addressee_id : $f->requester_id);

        $incoming = Friendship::with('requester.area')
            ->where('addressee_id', $me->id)
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('people.index', compact('people', 'friendships', 'incoming', 'scope', 'q'));
    }

    public function store(Request $request, User $user): RedirectResponse
    {
        $me = $request->user();

        if ($user->id == $me->id) {
            return back()->with('error', 'You cannot add yourself.');
        }

        if ($me->friendshipWith($user) !== null) {
            return back()->with('error', 'There is already a request or friendship with this person.');
        }

        Friendship::create([
            'requester_id' => $me->id,
            'addressee_id' => $user->id,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Friend request sent.');
    }

    public function accept(Request $request, Friendship $friendship): RedirectResponse
    {
        abort_unless($friendship->addressee_id == $request->user()->id, 403);
        abort_unless($friendship->status === 'pending', 404);

        $friendship->update(['status' => 'accepted']);

        return back()->with('status', 'Friend request accepted. You can now message each other.');
    }

    public function destroy(Request $request, Friendship $friendship): RedirectResponse
    {
        $id = $request->user()->id;
        abort_unless($friendship->requester_id == $id || $friendship->addressee_id == $id, 403);

        $friendship->delete();

        return back()->with('status', 'Done.');
    }
}
