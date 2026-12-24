<?php

namespace App\Http\Controllers\Control;

use App\Actions\Media\DeleteMedia;
use App\Actions\Media\UpdateMediaAlt;
use App\Actions\Media\UploadMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreMediaRequest;
use App\Http\Requests\Control\UpdateMediaAltRequest;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->string('search'));

        $items = Media::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('file_name', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('mime_type', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(24)
            ->withQueryString()
            ->through(fn (Media $media) => [
                'id' => $media->id,
                'name' => $media->name,
                'file_name' => $media->file_name,
                'mime_type' => $media->mime_type,
                'size' => $media->size,
                'collection_name' => $media->collection_name,
                'alt' => (string) $media->getCustomProperty('alt', ''),
                'is_image' => str_starts_with((string) $media->mime_type, 'image/'),
                'in_use' => $media->collection_name !== 'library',
                'used_in' => $media->collection_name !== 'library'
                    ? ["{$media->model_type} ({$media->collection_name})"]
                    : [],
                'preview_url' => route('control.media.file', ['media' => $media->id]),
                'created_at' => $media->created_at?->timezone('Asia/Dhaka')->format('Y-m-d H:i'),
            ]);

        return Inertia::render('control/site/Media', [
            'media' => $items,
            'filters' => [
                'search' => $search,
            ],
            'canDelete' => $request->user()->can('delete-content'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreMediaRequest $request, UploadMedia $action): RedirectResponse
    {
        $profile = Profile::query()
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $profile) {
            return back()->withErrors([
                'file' => 'Create your profile first before uploading media.',
            ]);
        }

        $action->handle(
            $profile,
            $request->file('file'),
            (string) $request->string('alt'),
        );

        return back()->with('status', 'File uploaded to private media library.');
    }

    public function update(UpdateMediaAltRequest $request, Media $media, UpdateMediaAlt $action): RedirectResponse
    {
        $action->handle($media, (string) $request->string('alt'));

        return back()->with('status', 'Alt text updated.');
    }

    public function destroy(Media $media, DeleteMedia $action): RedirectResponse
    {
        $action->handle($media);

        return back()->with('status', 'Media item deleted.');
    }

    public function file(Media $media): StreamedResponse
    {
        $disk = Storage::disk($media->disk);
        abort_unless($disk->exists($media->getPathRelativeToRoot()), 404);

        return $disk->response($media->getPathRelativeToRoot(), $media->file_name, [
            'Content-Type' => $media->mime_type,
        ]);
    }
}
