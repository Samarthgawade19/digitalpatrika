<?php

namespace App\Support;

use App\Enums\MediaKind;
use App\Models\GalleryImage;
use App\Models\MediaFile;
use App\Models\MusicTrack;
use Illuminate\Database\Eloquent\Collection;

/**
 * Photos and music for the public template demos, read from public/demo:
 *
 *   public/demo/photos/{name}-{lg|md|sm}.webp   (made by `php artisan demo:photos <folder>`)
 *       names: bride, groom, couple, hero, gallery-1 … gallery-12,
 *       and per-template overrides such as hero-chandani or couple-kokan
 *   public/demo/music/{track}.mp3               (manifest 'demo' => ['music' => track])
 *
 * Everything is built in memory (never saved), so demos never touch real customer media.
 * A missing file simply means that part of the demo is shown without media.
 */
final class DemoMedia
{
    public const DISK = 'demo';

    public const SIZES = ['lg', 'md', 'sm'];

    /** Image for a slot, preferring the template-specific variant (e.g. hero-chandani). */
    public static function photo(string $name, ?string $templateKey = null): ?MediaFile
    {
        foreach (array_filter([$templateKey ? "{$name}-{$templateKey}" : null, $name]) as $candidate) {
            if (is_file(self::path("photos/{$candidate}-lg.webp"))) {
                return self::image($candidate);
            }
        }

        return null;
    }

    /** @return Collection<int, GalleryImage> */
    public static function gallery(): Collection
    {
        $images = new Collection;
        for ($i = 1; $i <= 12; $i++) {
            if (! is_file(self::path("photos/gallery-{$i}-lg.webp"))) {
                continue;
            }
            $item = new GalleryImage(['sort_order' => $i]);
            $item->setRelation('mediaFile', self::image("gallery-{$i}"));
            $images->push($item);
        }

        return $images;
    }

    /** The template's demo track, or the first available one. */
    public static function music(?string $track = null): ?MusicTrack
    {
        $file = $track && is_file(self::path("music/{$track}.mp3"))
            ? "music/{$track}.mp3"
            : collect(glob(self::path('music/*.mp3')) ?: [])->map(fn ($f) => 'music/'.basename($f))->sort()->first();

        if (! $file) {
            return null;
        }

        $media = new MediaFile(['kind' => MediaKind::Audio, 'mime_type' => 'audio/mpeg', 'extension' => 'mp3']);
        $media->forceFill(['disk' => self::DISK, 'path' => $file]);

        $music = new MusicTrack(['title' => basename($file, '.mp3')]);
        $music->setRelation('mediaFile', $media);

        return $music;
    }

    private static function image(string $name): MediaFile
    {
        $conversions = [];
        foreach (self::SIZES as $size) {
            $conversions[$size] = "photos/{$name}-{$size}.webp";
        }
        [$width, $height] = @getimagesize(self::path($conversions['md'])) ?: [null, null];

        $media = new MediaFile([
            'kind' => MediaKind::Image, 'mime_type' => 'image/webp', 'extension' => 'webp',
            'width' => $width, 'height' => $height, 'conversions' => $conversions,
        ]);
        $media->forceFill(['disk' => self::DISK, 'path' => $conversions['lg']]);

        return $media;
    }

    /** Absolute path inside the demo folder (the `demo` disk root, public/demo by default). */
    public static function path(string $relative = ''): string
    {
        return rtrim((string) config('filesystems.disks.demo.root', public_path('demo')), '\/').'/'.$relative;
    }
}
