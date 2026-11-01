<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $scope = $request->query('scope', 'area');

        $posts = Post::with(['user', 'area'])
            ->when($scope === 'area', function ($q) use ($request) {
                // my area's posts, plus official admin announcements (shown everywhere)
                $q->where(function ($w) use ($request) {
                    $w->where('area_id', $request->user()->area_id)->orWhere('is_announcement', true);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard', compact('posts', 'scope'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'body' => ['nullable', 'string', 'max:1000', 'required_without:image'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $path = $request->hasFile('image')
            ? $request->file('image')->store('posts', config('safezone.media_disk'))
            : null;

        Post::create([
            'user_id' => $request->user()->id,
            'area_id' => $request->user()->area_id,
            'body' => $data['body'] ?? '',
            'image_path' => $path,
        ]);

        return redirect()->route('dashboard')->with('status', 'Post shared in your area.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->user_id == $request->user()->id, 403);

        if ($post->image_path) {
            Storage::disk(config('safezone.media_disk'))->delete($post->image_path);
        }

        $post->delete();

        return back()->with('status', 'Post deleted.');
    }
}
