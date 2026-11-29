<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use App\Payments\PaymentGateway;
use App\Support\Fonts;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Go-live checklist: `php artisan nimantran:check`.
 * Exits non-zero when a blocking (FAIL) problem is found, so it can gate deploys.
 */
class ProductionCheck extends Command
{
    protected $signature = 'nimantran:check';

    protected $description = 'Check configuration and environment for production readiness';

    private array $rows = [];

    public function handle(PaymentGateway $gateway): int
    {
        $prod = app()->isProduction();
        $https = str_starts_with((string) config('app.url'), 'https://');

        $this->check('APP_ENV is production', $prod, 'warn', 'Set APP_ENV=production on the live server.');
        $this->check('APP_DEBUG is off', ! config('app.debug'), $prod ? 'fail' : 'warn', 'Never run with APP_DEBUG=true in production (leaks secrets).');
        $this->check('APP_KEY is set', filled(config('app.key')), 'fail', 'Run php artisan key:generate.');
        $this->check('APP_URL uses https', $https, $prod ? 'fail' : 'warn', 'Public links, QR codes and OG images use APP_URL.');
        $this->check('Secure session cookie', ! $https || config('session.secure'), 'warn', 'Set SESSION_SECURE_COOKIE=true with HTTPS.');
        $this->check('Timezone Asia/Kolkata', config('app.timezone') === 'Asia/Kolkata', 'warn', 'Countdowns and dates assume IST.');

        try {
            DB::connection()->getPdo();
            $dbOk = true;
        } catch (\Throwable) {
            $dbOk = false;
        }
        $this->check('Database connection', $dbOk, 'fail', 'Check DB_* settings.');
        $this->check('utf8mb4 database charset', $dbOk && str_starts_with((string) config('database.connections.'.config('database.default').'.charset'), 'utf8mb4'), 'fail', 'Marathi text needs utf8mb4.');
        $this->check('Admin account exists', $dbOk && User::where('role', UserRole::Admin->value)->exists(), 'fail', 'Run php artisan db:seed --class=AdminUserSeeder (with ADMIN_PASSWORD).');

        $disk = config('nimantran.media_disk');
        // file_exists() also detects Windows junctions (is_link()/is_dir() report false for them).
        $this->check('Public storage link', $disk !== 'public' || file_exists(public_path('storage')), 'fail', 'Run php artisan storage:link.');
        try {
            $probe = '.healthcheck-'.Str::random(8);
            Storage::disk($disk)->put($probe, 'ok');
            Storage::disk($disk)->delete($probe);
            $writable = true;
        } catch (\Throwable) {
            $writable = false;
        }
        $this->check("Media disk \"{$disk}\" writable", $writable, 'fail', 'Uploads will fail.');
        $this->check('GD with WebP support', function_exists('imagewebp'), 'fail', 'Install/enable the PHP GD extension with WebP.');
        $this->check('PHP upload limit ≥ 32M', $this->bytes(ini_get('upload_max_filesize')) >= 32 * 1048576 && $this->bytes(ini_get('post_max_size')) >= 32 * 1048576, 'warn', 'Raise upload_max_filesize / post_max_size (videos up to 30 MB).');

        $this->check('Real mail transport', ! in_array(config('mail.default'), ['log', 'array'], true), $prod ? 'fail' : 'warn', 'Password resets and expiry reminders need SMTP/SES/etc.');
        $this->check('Cache store suitable', ! in_array(config('cache.default'), ['array', 'null'], true), 'fail', 'Page caching needs a persistent store (database/redis).');
        $this->check('Payment gateway configured', $gateway->isConfigured(), 'warn', 'Online payments disabled until RAZORPAY_KEY_ID / _SECRET are set (admin can still record offline payments).');
        $this->check('Webhook secret set', filled(config('nimantran.payments.razorpay.webhook_secret')), 'warn', 'Set RAZORPAY_WEBHOOK_SECRET and add the webhook in Razorpay.');
        $this->check('Fonts self-hosted', Fonts::isLocal(Fonts::APP_QUERIES[0]), 'warn', 'Run php artisan fonts:download for faster, private font loading.');
        $this->check('Frontend assets built', is_file(public_path('build/manifest.json')), 'fail', 'Run npm ci && npm run build.');
        $this->check('Content-Security-Policy on', (bool) config('nimantran.security.csp'), 'warn', 'Set SECURITY_CSP=true.');

        $this->table(['', 'Check', 'Fix'], $this->rows);
        $failures = collect($this->rows)->where(0, '✗ FAIL')->count();
        $this->line($failures ? "<error> {$failures} blocking problem(s) </error>" : '<info> No blocking problems. </info>');
        $this->line('Remember: cron for the scheduler and (optional) a queue worker — see docs/DEPLOYMENT.md.');

        return $failures ? self::FAILURE : self::SUCCESS;
    }

    private function check(string $label, bool $ok, string $severity, string $fix): void
    {
        $this->rows[] = [$ok ? '✓ OK' : ($severity === 'fail' ? '✗ FAIL' : '! WARN'), $label, $ok ? '' : $fix];
    }

    private function bytes(string|false $value): int
    {
        $value = trim((string) $value);
        $unit = strtolower(substr($value, -1));
        $number = (int) $value;

        return match ($unit) {
            'g' => $number * 1073741824,
            'm' => $number * 1048576,
            'k' => $number * 1024,
            default => $number,
        };
    }
}
