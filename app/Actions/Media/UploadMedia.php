<?php

namespace App\Actions\Media;

use App\Models\Profile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class UploadMedia
{
    /**
     * Upload a validated file to the private media library with a random filename.
     */
    public function handle(Profile $ownerProfile, UploadedFile $file, string $alt = ''): Media
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');

        return $ownerProfile->addMedia($file)
            ->usingFileName(Str::random(32).'.'.$extension)
            ->withCustomProperties([
                'alt' => trim($alt),
            ])
            ->toMediaCollection('library', 'local');
    }
}
