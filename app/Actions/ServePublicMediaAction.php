<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Media;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\FilesystemException;
use Spatie\MediaLibrary\MediaCollections\Exceptions\InvalidConversion;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ServePublicMediaAction
{
    private const string WEBP_CONVERSION = 'webp';

    public static function make(Media $media, ?string $conversionName = null): StreamedResponse
    {
        if ($conversionName !== null) {
            abort_unless($conversionName === self::WEBP_CONVERSION, 404);
        }

        $cachePublicly = self::abortUnlessVisible($media);

        if ($conversionName !== null) {
            abort_unless($media->hasGeneratedConversion(self::WEBP_CONVERSION), 404);
        }

        $diskName = self::diskName($media, $conversionName);
        $configuredDisk = config('media-library.disk_name');

        abort_unless(is_string($configuredDisk) && $configuredDisk !== '' && $diskName === $configuredDisk, 404);

        $disk = Storage::disk($diskName);

        try {
            $path = $media->getPathRelativeToRoot($conversionName ?? '');
        } catch (InvalidConversion) {
            abort(404);
        }

        abort_if(self::pathEscapesDisk($path), 404);

        try {
            abort_unless($disk->exists($path), 404);

            $mimeType = self::imageMimeType($disk, $path, $conversionName !== null);
        } catch (FilesystemException) {
            abort(404);
        }

        abort_if($mimeType === null, 404);

        return $disk->response($path, self::downloadName($mimeType), [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'",
            'Cache-Control' => $cachePublicly ? 'public, max-age=86400' : 'private, no-store',
        ]);
    }

    private static function abortUnlessVisible(Media $media): bool
    {
        $owner = $media->model;

        if ($owner instanceof Article) {
            abort_unless($owner->isVisibleTo(user()), 404);

            return $owner->status === ArticleStatus::PUBLISHED;
        }

        if ($owner instanceof User && $media->collection_name === 'avatar') {
            return true;
        }

        abort(404);
    }

    private static function diskName(Media $media, ?string $conversionName): string
    {
        return $conversionName === null ? $media->disk : ($media->conversions_disk ?: $media->disk);
    }

    private static function pathEscapesDisk(string $path): bool
    {
        if ($path === '' || str_contains($path, "\0")) {
            return true;
        }

        $normalized = str_replace('\\', '/', $path);

        if (str_starts_with($normalized, '/') || preg_match('/^[A-Za-z]:/', $normalized) === 1) {
            return true;
        }

        return in_array('..', explode('/', $normalized), true);
    }

    private static function imageMimeType(FilesystemAdapter $disk, string $path, bool $webpOnly): ?string
    {
        $stream = $disk->readStream($path);

        if (! is_resource($stream)) {
            return null;
        }

        $header = fread($stream, 12);
        fclose($stream);

        if (! is_string($header)) {
            return null;
        }

        if (self::isWebp($header)) {
            return 'image/webp';
        }

        if ($webpOnly) {
            return null;
        }

        if (str_starts_with($header, "\xFF\xD8\xFF")) {
            return 'image/jpeg';
        }

        if (str_starts_with($header, "\x89PNG\r\n\x1A\n")) {
            return 'image/png';
        }

        if (str_starts_with($header, 'GIF87a') || str_starts_with($header, 'GIF89a')) {
            return 'image/gif';
        }

        if (str_starts_with($header, 'BM')) {
            return 'image/bmp';
        }

        if (mb_strlen($header) >= 12 && (mb_substr($header, 4, 8) === 'ftypavif' || mb_substr($header, 4, 8) === 'ftypavis')) {
            return 'image/avif';
        }

        return null;
    }

    private static function isWebp(string $header): bool
    {
        return mb_strlen($header) >= 12
            && str_starts_with($header, 'RIFF')
            && mb_substr($header, 8, 4) === 'WEBP';
    }

    private static function downloadName(string $mimeType): string
    {
        return match ($mimeType) {
            'image/jpeg' => 'image.jpg',
            'image/png' => 'image.png',
            'image/gif' => 'image.gif',
            'image/webp' => 'image.webp',
            'image/bmp' => 'image.bmp',
            'image/avif' => 'image.avif',
            default => 'image.bin',
        };
    }
}
