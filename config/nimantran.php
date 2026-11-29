<?php

/*
|--------------------------------------------------------------------------
| Digital Nimantran application configuration
|--------------------------------------------------------------------------
|
| Product-level settings. Environment specific values come from .env.
| Business content (prices, template text) lives in the database, not here.
|
*/

return [

    // Disk used for all user uploads (gallery, photos, music, video).
    // "public" locally; "s3" for AWS S3 / Cloudflare R2 in production.
    'media_disk' => env('MEDIA_DISK', 'public'),

    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator'),
        'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'uploads' => [
        'max_image_kb' => (int) env('UPLOAD_MAX_IMAGE_KB', 8192),
        'max_audio_kb' => (int) env('UPLOAD_MAX_AUDIO_KB', 12288),
        'max_video_kb' => (int) env('UPLOAD_MAX_VIDEO_KB', 30720),

        // SVG is intentionally NOT allowed anywhere (can carry scripts).
        'image_mimes' => ['image/jpeg', 'image/png', 'image/webp'],
        'image_extensions' => ['jpg', 'jpeg', 'png', 'webp'],
        'audio_mimes' => ['audio/mpeg', 'audio/mp3'],
        'audio_extensions' => ['mp3'],
        // Some MIME databases report genuine MP4s as application/mp4; the file's
        // "ftyp" signature is verified separately in MediaService::storeVideo().
        'video_mimes' => ['video/mp4', 'application/mp4', 'video/webm'],
        'video_extensions' => ['mp4', 'webm'],
    ],

    'invitations' => [
        'default_timezone' => 'Asia/Kolkata',
        'slug_min_length' => 3,
        'slug_max_length' => 80,

        // Slugs that can never be used for invitations because they collide
        // with application routes or are misleading.
        'reserved_slugs' => [
            'admin', 'api', 'app', 'dashboard', 'login', 'logout', 'register',
            'password', 'forgot-password', 'reset-password', 'email', 'user',
            'profile', 'settings', 'invitations', 'invitation', 'templates',
            'template', 'pricing', 'plans', 'faq', 'contact', 'about', 'home',
            'storage', 'build', 'assets', 'css', 'js', 'images', 'img', 'media',
            'sitemap', 'sitemap.xml', 'robots.txt', 'favicon.ico', 'up', 'webhooks',
            'payment', 'payments', 'checkout', 'orders', 'billing', 'support',
            'help', 'terms', 'privacy', 'refund', 'refund-policy', 'locale', 'lang', 'preview',
            'fonts', 'demo', 'robots', 'up',
            'qr', 'share', 'static', 'public', 'vendor', 'test', 'www', 'mail',
        ],
    ],

    // Limits used when an invitation has no plan attached (should not normally happen).
    'fallback_limits' => [
        'max_events' => 3,
        'max_gallery_images' => 3,
        'max_family_members' => 40,
    ],

    // Fixed icon set for wedding events (rendered from templates/_shared/icons).
    'event_icons' => [
        'ganesh', 'haldi', 'mehendi', 'sangeet', 'sakharpuda', 'wedding', 'varat', 'reception', 'puja', 'default',
    ],

    'google_maps' => [
        'api_key' => env('GOOGLE_MAPS_API_KEY'),
    ],

    'payments' => [
        'provider' => env('PAYMENT_PROVIDER', 'razorpay'),
        'currency' => env('PAYMENT_CURRENCY', 'INR'),
        'razorpay' => [
            'key_id' => env('RAZORPAY_KEY_ID'),
            'key_secret' => env('RAZORPAY_KEY_SECRET'),
            'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
        ],
    ],

    'support' => [
        'phone' => env('SUPPORT_PHONE'),
        'email' => env('SUPPORT_EMAIL'),
        'whatsapp' => env('SUPPORT_WHATSAPP'),
    ],

    'locales' => ['mr', 'en'],

    /*
    |--------------------------------------------------------------------------
    | Business mode
    |--------------------------------------------------------------------------
    | Defaults = "managed service": customers only browse the website and order
    | a template on WhatsApp; the admin builds the invitation in the admin panel
    | and collects payment offline. Every switch can be turned back on later.
    */
    'features' => [
        // Customer registration, customer login and the customer dashboard.
        'self_service' => (bool) env('SELF_SERVICE', false),
        // Razorpay checkout, upgrade pages, orders and payments.
        'online_payments' => (bool) env('ONLINE_PAYMENTS', false),
        // Plan limits/features/validity. When off every invitation gets every
        // feature (music, video, cover video) and never expires automatically.
        'plan_limits' => (bool) env('PLAN_LIMITS', false),
        // "Expiring soon" reminder emails.
        'expiry_reminders' => (bool) env('EXPIRY_REMINDERS', false),
    ],

    // Generous safety caps used when plan limits are off (protects the server).
    'unlimited_caps' => [
        'max_events' => 50,
        'max_gallery_images' => 200,
    ],

    // Load balancer / Cloudflare / reverse proxy IPs to trust for X-Forwarded-* headers
    // ("*" = trust all, only when the app is reachable exclusively through the proxy).
    'trusted_proxies' => env('TRUSTED_PROXIES'),

    'security' => [
        // Content-Security-Policy (see App\Http\Middleware\SecurityHeaders).
        'csp' => (bool) env('SECURITY_CSP', true),
        // Set true to roll out changes in report-only mode first.
        'csp_report_only' => (bool) env('SECURITY_CSP_REPORT_ONLY', false),
    ],

    // Record page views on the queue (needs `php artisan queue:work`). When false they are
    // written right after the response is sent (works on any hosting, no worker needed).
    'analytics_queue' => (bool) env('ANALYTICS_QUEUE', false),

    // Days before expiry when the customer gets a reminder email.
    'expiry_reminder_days' => (int) env('EXPIRY_REMINDER_DAYS', 7),
];
