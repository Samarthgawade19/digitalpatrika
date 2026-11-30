<?php

namespace App\Console\Commands;

use App\Services\MediaService;
use App\Support\DemoMedia;
use Illuminate\Console\Command;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Converts demo photos (JPG/PNG/WebP) into the WebP sizes the template demos use.
 *
 *   php artisan demo:photos C:\path\to\photos
 *
 * File names decide the slot: bride, groom, couple, hero, gallery-1 … gallery-12,
 * or a per-template override like hero-chandani / couple-kokan. Only use photos
 * you have the right to publish (your own, or a licence that allows commercial use).
 */
class ImportDemoPhotos extends Command
{
    protected $signature = 'demo:photos {folder : Folder with the source photos}';

    protected $description = 'Convert demo photos for the public template demos (public/demo/photos)';

    private const NAME = '/^(bride|groom|couple|hero|gallery-(?:[1-9]|1[0-2]))(-[a-z]+)?$/';

    public function handle(): int
    {
        $folder = rtrim((string) $this->argument('folder'), '\\/');
        if (! is_dir($folder)) {
            $this->error("Folder not found: {$folder}");

            return self::FAILURE;
        }

        $target = DemoMedia::path('photos');
        if (! is_dir($target)) {
            mkdir($target, 0755, true);
        }

        $manager = new ImageManager(new Driver);
        $count = 0;

        foreach (glob($folder.DIRECTORY_SEPARATOR.'*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [] as $file) {
            $name = strtolower(pathinfo($file, PATHINFO_FILENAME));
            if (! preg_match(self::NAME, $name)) {
                $this->warn('Skipped (unknown name): '.basename($file));

                continue;
            }

            foreach (MediaService::IMAGE_SIZES as $size => $max) {
                $image = $manager->read($file);
                $image->scaleDown(width: $max, height: $max);
                $image->toWebp(80)->save("{$target}/{$name}-{$size}.webp");
            }
            $this->line("✓ {$name}");
            $count++;
        }

        $this->info("{$count} photo(s) ready in public/demo/photos.");

        return self::SUCCESS;
    }
}
