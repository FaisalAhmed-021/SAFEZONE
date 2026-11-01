<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAnnouncementController extends Controller
{
    public function create(): View
    {
        $recent = Post::where('is_announcement', true)->latest()->limit(5)->get();

        return view('admin.announcements.create', compact('recent'));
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

        $admin = $request->user();

        Post::create([
            'user_id' => $admin->id,
            'area_id' => $admin->area_id ?? Area::orderBy('id')->value('id'),
            'body' => $data['body'] ?? '',
            'image_path' => $path,
            'is_announcement' => true,
        ]);

        return redirect()->route('admin.announcements.create')
            ->with('status', 'Notice posted. Every member now sees it on their Community Feed, marked as an official admin notice.');
    }
}
