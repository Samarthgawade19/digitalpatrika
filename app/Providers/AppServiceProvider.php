<?php

namespace App\Providers;

use App\Payments\PaymentGateway;
use App\Payments\Razorpay\RazorpayGateway;
use App\Templates\TemplateRegistry;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Manifests are parsed once per request.
        $this->app->singleton(TemplateRegistry::class);

        // Payment provider is chosen by config (PAYMENT_PROVIDER); add more drivers here.
        $this->app->bind(PaymentGateway::class, function () {
            $cfg = config('nimantran.payments');

            return match ($cfg['provider']) {
                'razorpay' => new RazorpayGateway(
                    $cfg['razorpay']['key_id'],
                    $cfg['razorpay']['key_secret'],
                    $cfg['razorpay']['webhook_secret'],
                ),
                default => throw new \InvalidArgumentException("Unsupported payment provider [{$cfg['provider']}]."),
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Image uploads are CPU-heavy (decode + 3 WebP variants): cap per user.
        RateLimiter::for('uploads', fn (Request $request) => Limit::perMinute(30)->by($request->user()?->id ?: $request->ip()));
    }
}
