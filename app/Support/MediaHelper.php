<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Throwable;

class MediaHelper
{
    /**
     * Build an explicit image payload with optional WebP URL and real pixel dimensions.
     *
     * @return array{url: string, webp_url: ?string, alt: string, width: int, height: int}
     */
    public static function imagePayload(
        Media $media,
        string $fallbackAlt,
        int $defaultWidth = 1200,
        int $defaultHeight = 750,
    ): array {
        $width = $defaultWidth;
        $height = $defaultHeight;

        try {
            $disk = Storage::disk($media->disk);
            $relativePath = $media->getPathRelativeToRoot();
            if ($disk->exists($relativePath)) {
                $fullPath = $disk->path($relativePath);
                if (is_file($fullPath)) {
                    $size = @getimagesize($fullPath);
                    if (is_array($size) && ! empty($size[0]) && ! empty($size[1])) {
                        $width = (int) $size[0];
                        $height = (int) $size[1];
                    }
                }
            }
        } catch (Throwable) {
            // Keep safe fallback dimensions if disk does not expose local filesystem paths.
        }

        return [
            'url' => $media->getUrl(),
            'webp_url' => $media->hasGeneratedConversion('webp') ? $media->getUrl('webp') : null,
            'alt' => (string) $media->getCustomProperty('alt', $fallbackAlt),
            'width' => $width,
            'height' => $height,
        ];
    }
}
