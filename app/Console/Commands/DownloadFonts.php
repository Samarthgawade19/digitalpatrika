<?php

namespace App\Console\Commands;

use App\Services\InvitationCache;
use App\Support\Fonts;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

/**
 * Downloads every Google Font the app uses into public/fonts (WOFF2, split by
 * unicode-range so phones only fetch the Devanagari/Latin parts they need) and
 * writes local stylesheets. All fonts used are SIL Open Font License (OFL),
 * which allows self-hosting and redistribution.
 *
 * Run once (and again after changing fonts); commit public/fonts.
 */
class DownloadFonts extends Command
{
    protected $signature = 'fonts:download';

    protected $description = 'Self-host the Google Fonts used by the dashboard and invitation templates';

    /** A modern browser UA makes Google return WOFF2 with unicode-range subsets. */
    private const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36';

    public function handle(): int
    {
        $queries = collect(Fonts::APP_QUERIES);
        foreach (glob(resource_path('views/templates/*/manifest.php')) as $manifest) {
            $queries->push((require $manifest)['fonts']);
        }
        $queries = $queries->unique()->values();

        File::ensureDirectoryExists(public_path('fonts/css'));
        File::ensureDirectoryExists(public_path('fonts/files'));
        $bytes = 0;

        foreach ($queries as $query) {
            $css = Http::withHeaders(['User-Agent' => self::UA])->timeout(60)
                ->get('https://fonts.googleapis.com/css2?'.$query.'&display=swap')->throw()->body();

            $css = preg_replace_callback('#url\((https://fonts\.gstatic\.com/[^)]+\.woff2)\)#', function ($m) use (&$bytes) {
                $name = substr(hash('sha256', $m[1]), 0, 20).'.woff2';
                $path = public_path('fonts/files/'.$name);
                if (! is_file($path)) {
                    $data = Http::withHeaders(['User-Agent' => self::UA])->timeout(120)->get($m[1])->throw()->body();
                    file_put_contents($path, $data);
                    $bytes += strlen($data);
                }

                return 'url(../files/'.$name.')';
            }, $css);

            file_put_contents(public_path('fonts/css/'.Fonts::key($query).'.css'), "/* {$query} — self-hosted, SIL OFL fonts */\n".$css);
            $this->line("✓ {$query}");
        }

        // Cached invitation pages reference font URLs: rebuild them.
        app(InvitationCache::class)->forgetAll();

        $this->info(sprintf('Done: %d stylesheets, %.1f MB of new font files.', $queries->count(), $bytes / 1048576));

        return self::SUCCESS;
    }
}
