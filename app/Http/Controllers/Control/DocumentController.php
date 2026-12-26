<?php

namespace App\Http\Controllers\Control;

use App\Enums\RoleName;
use App\Enums\Visibility;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function index(Request $request): Response
    {
        $isOwner = $request->user()?->hasRole(RoleName::Owner->value) ?? false;

        $documents = Document::query()
            ->when(! $isOwner, fn ($q) => $q->where('visibility', '!=', Visibility::Private->value))
            ->latest('id')
            ->get()
            ->map(fn (Document $doc) => [
                'id' => $doc->id,
                'title' => $doc->title,
                'type' => $doc->type,
                'visibility' => $doc->visibility->value,
                'original_name' => $doc->original_name,
                'size_kb' => (int) round($doc->size_bytes / 1024),
                'created_at' => $doc->created_at?->timezone('Asia/Dhaka')->format('M j, Y'),
            ])
            ->values()
            ->all();

        return Inertia::render('control/content/Documents', [
            'hasProfile' => Profile::query()->exists(),
            'documents' => $documents,
            'types' => Document::TYPES,
            'canDelete' => $request->user()?->can('delete-content') ?? false,
            'status' => session('status'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $profile = Profile::query()->first();
        if (! $profile) {
            return back()->withErrors(['file' => 'Please create your profile first.']);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'type' => ['required', 'string', Rule::in(array_keys(Document::TYPES))],
            'visibility' => ['sometimes', Rule::enum(Visibility::class)],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,txt,png,jpg,jpeg,webp', 'max:15360'],
        ]);

        $file = $validated['file'];
        $storedName = Str::random(32).'.'.strtolower($file->getClientOriginalExtension() ?: 'bin');
        $path = $file->storeAs('documents', $storedName, 'local');

        Document::query()->create([
            'profile_id' => $profile->id,
            'title' => $validated['title'],
            'type' => $validated['type'],
            'visibility' => $validated['visibility'] ?? Visibility::Private->value,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size_bytes' => (int) $file->getSize(),
        ]);

        return back()->with('status', 'Document uploaded privately.');
    }

    public function download(Request $request, Document $document): StreamedResponse
    {
        abort_if(
            $document->visibility === Visibility::Private && ! ($request->user()?->hasRole(RoleName::Owner->value) ?? false),
            403
        );
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroy(Document $document): RedirectResponse
    {
        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('status', 'Document deleted.');
    }
}
