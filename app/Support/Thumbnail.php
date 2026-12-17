<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Throwable;

class Thumbnail
{
    public const VARIANTS = [
        'shot' => [320, 180],
        'card' => [640, 360],
    ];

    private const EXTENSIONS = ['webp', 'jpg'];

    public static function path(string $path, string $variant, string $extension): string
    {
        $info = pathinfo($path);
        $dir = ($info['dirname'] ?? '.') === '.' ? '' : $info['dirname'].'/';

        return $dir.'thumbs/'.$variant.'/'.$info['filename'].'.'.$extension;
    }

    public static function url(?string $path, string $variant): ?string
    {
        if (blank($path)) {
            return null;
        }

        $disk = Storage::disk('public');

        foreach (self::EXTENSIONS as $extension) {
            $candidate = self::path($path, $variant, $extension);

            if ($disk->exists($candidate)) {
                return Storage::url($candidate);
            }
        }

        return Storage::url($path);
    }

    public static function make(?string $path, array $variants = ['shot']): void
    {
        if (blank($path) || ! function_exists('imagecreatefromstring')) {
            return;
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            return;
        }

        try {
            $source = @imagecreatefromstring($disk->get($path));

            if (! $source) {
                return;
            }

            foreach ($variants as $variant) {
                if (isset(self::VARIANTS[$variant])) {
                    self::render($source, $path, $variant);
                }
            }
        } catch (Throwable $e) {
            report($e);
        }
    }

    public static function delete(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $disk = Storage::disk('public');

        foreach (array_keys(self::VARIANTS) as $variant) {
            foreach (self::EXTENSIONS as $extension) {
                $disk->delete(self::path($path, $variant, $extension));
            }
        }
    }

    private static function render(\GdImage $source, string $path, string $variant): void
    {
        [$targetWidth, $targetHeight] = self::VARIANTS[$variant];

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);

        if ($sourceWidth <= $targetWidth || $sourceHeight <= $targetHeight) {
            return;
        }

        if ($sourceWidth / $sourceHeight > $targetWidth / $targetHeight) {
            $cropHeight = $sourceHeight;
            $cropWidth = (int) round($sourceHeight * $targetWidth / $targetHeight);
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = (int) round($sourceWidth * $targetHeight / $targetWidth);
        }

        $cropX = (int) floor(($sourceWidth - $cropWidth) / 2);
        $cropY = (int) floor(($sourceHeight - $cropHeight) / 2);

        $target = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($target, false);
        imagesavealpha($target, true);
        imagefill($target, 0, 0, imagecolorallocatealpha($target, 0, 0, 0, 127));
        imagecopyresampled($target, $source, 0, 0, $cropX, $cropY, $targetWidth, $targetHeight, $cropWidth, $cropHeight);

        $extension = function_exists('imagewebp') ? 'webp' : 'jpg';

        ob_start();
        $extension === 'webp' ? imagewebp($target, null, 82) : imagejpeg($target, null, 86);
        $binary = (string) ob_get_clean();

        if ($binary === '') {
            return;
        }

        Storage::disk('public')->put(self::path($path, $variant, $extension), $binary, 'public');
    }
}
