<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $me = $request->user();

        $friends = User::with('area')
            ->whereIn('id', $me->friendIds())
            ->orderBy('name')
            ->get();

        $unread = Message::where('receiver_id', $me->id)
            ->whereNull('read_at')
            ->selectRaw('sender_id, count(*) as total')
            ->groupBy('sender_id')
            ->pluck('total', 'sender_id');

        return view('messages.index', compact('friends', 'unread'));
    }

    public function show(Request $request, User $user): View
    {
        $me = $request->user();
        abort_unless($me->isFriendWith($user), 403);

        Message::where('sender_id', $user->id)
            ->where('receiver_id', $me->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = Message::where(function ($q) use ($me, $user) {
            $q->where('sender_id', $me->id)->where('receiver_id', $user->id);
        })->orWhere(function ($q) use ($me, $user) {
            $q->where('sender_id', $user->id)->where('receiver_id', $me->id);
        })->latest()->take(100)->get()->reverse()->values();

        return view('messages.show', ['friend' => $user, 'messages' => $messages]);
    }

    public function store(Request $request, User $user): RedirectResponse
    {
        $me = $request->user();
        abort_unless($me->isFriendWith($user), 403);

        $data = $request->validate([
            'body' => ['nullable', 'string', 'max:2000', 'required_without:image'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        // Message images go to the private disk (not publicly reachable).
        $path = $request->hasFile('image')
            ? $request->file('image')->store('messages', config('safezone.private_disk'))
            : null;

        Message::create([
            'sender_id' => $me->id,
            'receiver_id' => $user->id,
            'body' => $data['body'] ?? '',
            'image_path' => $path,
        ]);

        return redirect()->route('messages.show', $user);
    }

    public function image(Request $request, Message $message): StreamedResponse
    {
        $id = $request->user()->id;
        abort_unless($message->sender_id == $id || $message->receiver_id == $id, 403);
        abort_unless($message->image_path && Storage::disk(config('safezone.private_disk'))->exists($message->image_path), 404);

        return Storage::disk(config('safezone.private_disk'))->response($message->image_path, null, ['Cache-Control' => 'private, max-age=86400']);
    }
}
