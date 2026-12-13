<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PublicUpload
{
    /**
     * Resolve an uploaded image file or fallback URL input, cleaning up any replaced local file.
     */
    public static function resolveImage(
        Request $request,
        string $fileField,
        string $urlField,
        string $directory,
        ?string $existingUrl = null,
    ): ?string {
        if ($request->hasFile($fileField)) {
            $file = $request->file($fileField);

            if (! $file instanceof UploadedFile) {
                return $existingUrl;
            }

            $newUrl = self::store($file, $directory);

            if (! empty($existingUrl)) {
                self::deleteIfLocal($existingUrl, $directory);
            }

            return $newUrl;
        }

        if ($request->has($urlField)) {
            $input = $request->input($urlField);

            return is_string($input) ? $input : null;
        }

        return $existingUrl;
    }

    /**
     * Store an uploaded image on the public disk and return its portable /storage URL path.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        $path = $file->store(trim($directory, '/'), 'public');

        return '/storage/'.ltrim((string) $path, '/');
    }

    /**
     * Safely remove a locally stored public disk file when replacing an image,
     * supporting both relative /storage/... paths and same-host full URLs.
     */
    public static function deleteIfLocal(string $url, string $directory): void
    {
        $parsedHost = parse_url($url, PHP_URL_HOST);

        if (is_string($parsedHost) && $parsedHost !== '') {
            $allowedHosts = array_filter([
                parse_url((string) config('app.url'), PHP_URL_HOST),
                parse_url((string) config('filesystems.disks.public.url'), PHP_URL_HOST),
            ]);

            if (! in_array(strtolower($parsedHost), array_map('strtolower', $allowedHosts), true)) {
                return;
            }
        }

        $path = parse_url($url, PHP_URL_PATH);

        if (! is_string($path)) {
            return;
        }

        $storagePrefix = '/storage/';

        if (! str_starts_with($path, $storagePrefix)) {
            return;
        }

        $relativePath = substr($path, strlen($storagePrefix));

        if (str_contains($relativePath, '..') || str_contains($relativePath, "\0")) {
            return;
        }

        $normalizedDirectory = trim($directory, '/').'/';

        if (str_starts_with($relativePath, $normalizedDirectory) && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
