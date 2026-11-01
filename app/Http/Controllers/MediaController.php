<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    /**
     * Serve uploaded community images to logged-in users only.
     * (No "storage:link" needed, and only known folders can be read.)
     */
    public function show(string $path): StreamedResponse
    {
        abort_unless(
            preg_match('#^(posts|group-posts|listings|cars)/[A-Za-z0-9._-]+$#', $path) === 1,
            404
        );

        $disk = Storage::disk(config('safezone.media_disk'));
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, null, ['Cache-Control' => 'private, max-age=86400']);
    }
}
