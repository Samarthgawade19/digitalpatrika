<?php

namespace App\Services;

use App\Enums\MediaKind;
use App\Models\MediaFile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Stores user uploads safely.
 *
 * Images are never stored as uploaded: they are decoded and re-encoded to WebP
 * (which strips EXIF/GPS metadata and any embedded payload), resized into
 * responsive variants, and saved under random names via the Storage
 * abstraction (local "public" disk now, S3/R2 later — no code change).
 */
class MediaService
{
    /** Responsive variants, largest first (each is derived from the previous). */
    public const IMAGE_SIZES = ['lg' => 1600, 'md' => 960, 'sm' => 480];

    /** Reject absurd pixel counts before decoding (decompression-bomb guard). */
    public const MAX_PIXELS = 30_000_000;

    private const WEBP_QUALITY = 80;

    public function storeImage(User $owner, UploadedFile $file, string $collection, string $errorField = 'photo'): MediaFile
    {
        $info = @getimagesize($file->getRealPath());
        if ($info === false || ! in_array($info['mime'] ?? null, config('nimantran.uploads.image_mimes'), true)) {
            throw ValidationException::withMessages([$errorField => __('media.invalid_image')]);
        }
        if ($info[0] * $info[1] > self::MAX_PIXELS) {
            throw ValidationException::withMessages([$errorField => __('media.too_large_dimensions')]);
        }

        $disk = config('nimantran.media_disk');
        $base = sprintf('media/%d/%s/%s', $owner->id, Str::slug($collection), Str::uuid());

        $image = (new ImageManager(new Driver))->read($file->getRealPath()); // auto-orients from EXIF
        $paths = [];

        try {
            foreach (self::IMAGE_SIZES as $name => $max) {
                $image->scaleDown(width: $max, height: $max);
                if ($name === 'lg') {
                    [$width, $height] = [$image->width(), $image->height()];
                }
                $paths[$name] = "{$base}-{$name}.webp";
                Storage::disk($disk)->put($paths[$name], (string) $image->toWebp(self::WEBP_QUALITY), ['visibility' => 'public']);
            }

            $media = new MediaFile([
                'kind' => MediaKind::Image,
                'collection' => $collection,
                'mime_type' => 'image/webp',
                'extension' => 'webp',
                'size_bytes' => Storage::disk($disk)->size($paths['lg']),
                'width' => $width,
                'height' => $height,
                'conversions' => $paths,
                'original_name' => $this->safeOriginalName($file),
            ]);
            $media->forceFill(['user_id' => $owner->id, 'disk' => $disk, 'path' => $paths['lg']])->save();

            return $media;
        } catch (\Throwable $e) {
            Storage::disk($disk)->delete(array_values($paths));
            throw $e;
        }
    }

    /** Permanently delete a media record and every stored variant. */
    public function delete(MediaFile $media): void
    {
        $files = array_unique(array_filter([$media->path, ...array_values($media->conversions ?? [])]));

        DB::transaction(fn () => $media->forceDelete());
        Storage::disk($media->disk)->delete($files);
    }

    /**
     * Audio (MP3). Stored byte-for-byte (no transcoding available), so the
     * file signature is checked in addition to extension + sniffed MIME type.
     */
    public function storeAudio(User $owner, UploadedFile $file, string $collection = 'music', string $errorField = 'music'): MediaFile
    {
        if ($this->detectSignature($file) !== 'mp3') {
            throw ValidationException::withMessages([$errorField => __('media.invalid_audio')]);
        }

        return $this->storeAsIs($owner, $file, $collection, MediaKind::Audio, 'mp3', 'audio/mpeg');
    }

    /** Short looping background video (MP4 / WebM), signature-checked. */
    public function storeVideo(User $owner, UploadedFile $file, string $collection = 'hero-video', string $errorField = 'video'): MediaFile
    {
        $type = $this->detectSignature($file);
        if (! in_array($type, ['mp4', 'webm'], true)) {
            throw ValidationException::withMessages([$errorField => __('media.invalid_video')]);
        }

        return $this->storeAsIs($owner, $file, $collection, MediaKind::Video, $type, $type === 'mp4' ? 'video/mp4' : 'video/webm');
    }

    /** Identify a file by its magic bytes (never by the client-supplied name). */
    public function detectSignature(UploadedFile $file): ?string
    {
        $handle = @fopen($file->getRealPath(), 'rb');
        $head = $handle ? (string) fread($handle, 16) : '';
        if ($handle) {
            fclose($handle);
        }

        return match (true) {
            str_starts_with($head, 'ID3'),
            strlen($head) >= 2 && ord($head[0]) === 0xFF && (ord($head[1]) & 0xE0) === 0xE0 => 'mp3',
            substr($head, 4, 4) === 'ftyp' => 'mp4',
            str_starts_with($head, "\x1A\x45\xDF\xA3") => 'webm',
            default => null,
        };
    }

    private function storeAsIs(User $owner, UploadedFile $file, string $collection, MediaKind $kind, string $extension, string $mime): MediaFile
    {
        $disk = config('nimantran.media_disk');
        $path = sprintf('media/%d/%s/%s.%s', $owner->id, Str::slug($collection), Str::uuid(), $extension);

        // putFileAs streams the file (no full read into memory) under our generated name.
        Storage::disk($disk)->putFileAs(dirname($path), $file, basename($path), ['visibility' => 'public']);

        $media = new MediaFile([
            'kind' => $kind,
            'collection' => $collection,
            'mime_type' => $mime,
            'extension' => $extension,
            'size_bytes' => $file->getSize(),
            'original_name' => $this->safeOriginalName($file),
        ]);
        $media->forceFill(['user_id' => $owner->id, 'disk' => $disk, 'path' => $path])->save();

        return $media;
    }

    /** Display-only original filename: no path, no control/special characters. */
    private function safeOriginalName(UploadedFile $file): string
    {
        $name = preg_replace('/[^\pL\pN._ -]/u', '', basename($file->getClientOriginalName())) ?? '';

        return Str::limit($name, 100, '');
    }
}
