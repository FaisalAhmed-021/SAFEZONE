<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GroupPostController extends Controller
{
    public function store(Request $request, Group $group): RedirectResponse
    {
        $isMember = $group->members()->where('users.id', $request->user()->id)->exists();
        abort_unless($isMember, 403);

        $data = $request->validate([
            'body' => ['nullable', 'string', 'max:1000', 'required_without:image'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $path = $request->hasFile('image')
            ? $request->file('image')->store('group-posts', config('safezone.media_disk'))
            : null;

        $group->posts()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'] ?? '',
            'image_path' => $path,
        ]);

        return back()->with('status', 'Posted to the group.');
    }

    public function destroy(Request $request, Group $group, GroupPost $groupPost): RedirectResponse
    {
        abort_unless($groupPost->group_id == $group->id, 404);

        $userId = $request->user()->id;
        abort_unless($groupPost->user_id == $userId || $group->owner_id == $userId, 403);

        if ($groupPost->image_path) {
            Storage::disk(config('safezone.media_disk'))->delete($groupPost->image_path);
        }

        $groupPost->delete();

        return back()->with('status', 'Post deleted.');
    }
}
