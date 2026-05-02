<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ImageOptimizer
{
    public static function optimizePublic(?string $path, int $maxWidth = 1600, int $quality = 82): void
    {
        if (! extension_loaded('gd') || blank($path) || ! Storage::disk('public')->exists($path)) {
            return;
        }

        $fullPath = Storage::disk('public')->path($path);
        $info = @getimagesize($fullPath);

        if (! $info) {
            return;
        }

        [$width, $height, $type] = $info;

        if (! in_array($type, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return;
        }

        try {
            $source = match ($type) {
                IMAGETYPE_JPEG => imagecreatefromjpeg($fullPath),
                IMAGETYPE_PNG => imagecreatefrompng($fullPath),
                IMAGETYPE_WEBP => imagecreatefromwebp($fullPath),
            };

            if (! $source) {
                return;
            }

            $target = $source;

            if ($width > $maxWidth) {
                $newWidth = $maxWidth;
                $newHeight = (int) round($height * ($newWidth / $width));
                $target = imagecreatetruecolor($newWidth, $newHeight);

                if (in_array($type, [IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
                    imagealphablending($target, false);
                    imagesavealpha($target, true);
                    $transparent = imagecolorallocatealpha($target, 255, 255, 255, 127);
                    imagefilledrectangle($target, 0, 0, $newWidth, $newHeight, $transparent);
                }

                imagecopyresampled($target, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            }

            match ($type) {
                IMAGETYPE_JPEG => imagejpeg($target, $fullPath, $quality),
                IMAGETYPE_PNG => imagepng($target, $fullPath, 7),
                IMAGETYPE_WEBP => imagewebp($target, $fullPath, $quality),
            };

            if ($target !== $source) {
                imagedestroy($target);
            }

            imagedestroy($source);
        } catch (\Throwable $exception) {
            Log::warning('Image optimization failed.', [
                'path' => $path,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
