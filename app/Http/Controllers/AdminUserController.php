<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupPost;
use App\Models\Listing;
use App\Models\Message;
use App\Models\Post;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::with('area')
            ->withCount('posts')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($w) use ($search) {
                    $w->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_admin')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users', compact('users', 'search'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is_admin) {
            return back()->with('error', 'Admin accounts cannot be deleted from here.');
        }

        $public = Storage::disk(config('safezone.media_disk'));

        // Public images created by this user
        Post::where('user_id', $user->id)->whereNotNull('image_path')->pluck('image_path')
            ->each(fn ($path) => $public->delete($path));
        GroupPost::where('user_id', $user->id)->whereNotNull('image_path')->pluck('image_path')
            ->each(fn ($path) => $public->delete($path));
        Listing::where('user_id', $user->id)->whereNotNull('image_path')->pluck('image_path')
            ->each(fn ($path) => $public->delete($path));
        Ride::where('driver_id', $user->id)->whereNotNull('car_photo')->pluck('car_photo')
            ->each(fn ($path) => $public->delete($path));

        // Images inside groups this user owns (those groups are deleted with the user)
        $ownedGroupIds = Group::where('owner_id', $user->id)->pluck('id');
        GroupPost::whereIn('group_id', $ownedGroupIds)->whereNotNull('image_path')->pluck('image_path')
            ->each(fn ($path) => $public->delete($path));

        // Private chat images
        Message::where(function ($q) use ($user) {
            $q->where('sender_id', $user->id)->orWhere('receiver_id', $user->id);
        })->whereNotNull('image_path')->pluck('image_path')
            ->each(fn ($path) => Storage::disk(config('safezone.private_disk'))->delete($path));

        $name = $user->name;
        $user->delete(); // database rows are removed by the foreign-key cascades

        return back()->with('status', "User {$name} and all of their content were deleted.");
    }
}
