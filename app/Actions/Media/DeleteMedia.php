<?php

namespace App\Actions\Media;

use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class DeleteMedia
{
    /**
     * Delete a media item only when it is not actively attached to content collections.
     *
     * @throws ValidationException
     */
    public function handle(Media $media): void
    {
        $isInUse = $media->collection_name !== 'library';

        if ($isInUse) {
            throw ValidationException::withMessages([
                'media' => 'This media item is currently in use and cannot be deleted. Detach it from its record first.',
            ]);
        }

        $media->delete();
    }
}
