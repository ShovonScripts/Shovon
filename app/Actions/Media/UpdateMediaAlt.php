<?php

namespace App\Actions\Media;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

class UpdateMediaAlt
{
    public function handle(Media $media, string $alt): Media
    {
        $media->setCustomProperty('alt', trim($alt));
        $media->save();

        return $media->fresh();
    }
}
