<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\Group;
use App\Models\GroupPost;
use App\Models\JobListing;
use App\Models\Listing;
use App\Models\Post;
use App\Models\Ride;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminContentController extends Controller
{
    /**
     * Every platform section the admin can moderate.
     */
    private function types(): array
    {
        return [
            'posts' => ['label' => 'Dashboard posts', 'model' => Post::class, 'search' => 'body', 'with' => ['user', 'area']],
            'group-posts' => ['label' => 'Group posts', 'model' => GroupPost::class, 'search' => 'body', 'with' => ['user', 'group']],
            'groups' => ['label' => 'Groups', 'model' => Group::class, 'search' => 'name', 'with' => ['owner', 'area']],
            'listings' => ['label' => 'Buy & Sell listings', 'model' => Listing::class, 'search' => 'title', 'with' => ['user', 'area']],
            'jobs' => ['label' => 'Job board', 'model' => JobListing::class, 'search' => 'title', 'with' => ['user', 'area']],
            'rides' => ['label' => 'Ride sharing', 'model' => Ride::class, 'search' => 'car_serial', 'with' => ['driver', 'fromArea', 'toArea']],
            'blood' => ['label' => 'Blood requests', 'model' => BloodRequest::class, 'search' => 'hospital', 'with' => ['user', 'area']],
        ];
    }

    public function index(Request $request, string $type): View
    {
        $types = $this->types();
        abort_unless(isset($types[$type]), 404);

        $config = $types[$type];
        $search = trim((string) $request->query('q', ''));

        $items = $config['model']::with($config['with'])
            ->when($search !== '', fn ($query) => $query->where($config['search'], 'like', "%{$search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $rows = $items->getCollection()->map(fn ($item) => $this->present($type, $item) + ['id' => $item->id]);

        return view('admin.content', [
            'type' => $type,
            'label' => $config['label'],
            'items' => $items,
            'rows' => $rows,
            'search' => $search,
        ]);
    }

    public function destroy(Request $request, string $type, int $id): RedirectResponse
    {
        $types = $this->types();
        abort_unless(isset($types[$type]), 404);

        $item = $types[$type]['model']::findOrFail($id);

        $this->deleteFiles($type, $item);
        $item->delete();

        return back()->with('status', 'Deleted.');
    }

    private function present(string $type, $item): array
    {
        switch ($type) {
            case 'posts':
                return [
                    'title' => ($item->is_announcement ? '[Announcement] ' : '').($item->body !== '' ? Str::limit($item->body, 160) : '(photo only)'),
                    'meta' => $item->area?->name,
                    'author' => $item->user?->name,
                    'image' => $item->image_url,
                    'when' => $item->created_at,
                ];
            case 'group-posts':
                return [
                    'title' => $item->body !== '' ? Str::limit($item->body, 160) : '(photo only)',
                    'meta' => 'Group: '.($item->group?->name ?? 'deleted'),
                    'author' => $item->user?->name,
                    'image' => $item->image_url,
                    'when' => $item->created_at,
                ];
            case 'groups':
                return [
                    'title' => $item->name,
                    'meta' => $item->area?->name,
                    'author' => $item->owner?->name,
                    'image' => null,
                    'when' => $item->created_at,
                ];
            case 'listings':
                return [
                    'title' => '['.($item->type === 'sell' ? 'For sale' : 'Wanted').'] '.$item->title,
                    'meta' => $item->area?->name.' · '.$item->status,
                    'author' => $item->user?->name,
                    'image' => $item->image_url,
                    'when' => $item->created_at,
                ];
            case 'jobs':
                return [
                    'title' => $item->title,
                    'meta' => $item->job_type.' · '.$item->area?->name,
                    'author' => $item->user?->name,
                    'image' => null,
                    'when' => $item->created_at,
                ];
            case 'rides':
                return [
                    'title' => ($item->fromArea?->name ?? '?').' → '.($item->toArea?->name ?? '?'),
                    'meta' => $item->departs_at->format('d M Y, h:i A').' · car '.$item->car_serial,
                    'author' => $item->driver?->name,
                    'image' => $item->car_photo_url,
                    'when' => $item->created_at,
                ];
            default: // blood
                return [
                    'title' => $item->blood_group.' · '.$item->units_needed.' unit(s) · '.$item->hospital,
                    'meta' => $item->area?->name.' · '.$item->status,
                    'author' => $item->user?->name,
                    'image' => null,
                    'when' => $item->created_at,
                ];
        }
    }

    private function deleteFiles(string $type, $item): void
    {
        $public = Storage::disk(config('safezone.media_disk'));

        if (in_array($type, ['posts', 'group-posts', 'listings'], true) && $item->image_path) {
            $public->delete($item->image_path);
        }

        if ($type === 'rides' && $item->car_photo) {
            $public->delete($item->car_photo);
        }

        if ($type === 'groups') {
            $item->posts()->whereNotNull('image_path')->pluck('image_path')
                ->each(fn ($path) => $public->delete($path));
        }
    }
}
