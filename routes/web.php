<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Customer;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\InvitationPageController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\SeoController;
use App\Http\Controllers\WebhookController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SetLocale;
use App\Services\InvitationContentService;
use App\Services\SlugService;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/*
|--------------------------------------------------------------------------
| Public marketing site
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');
Route::post('/locale', LocaleController::class)->middleware('throttle:20,1')->name('locale.update');

Route::controller(PageController::class)->group(function () {
    Route::get('/about', 'about')->name('pages.about');
    Route::get('/templates', 'templates')->name('pages.templates');
    Route::get('/templates/{template:key}/demo', 'templateDemo')->middleware('throttle:60,1')->name('pages.template-demo');
    Route::get('/pricing', 'pricing')->name('pages.pricing');
    Route::get('/faq', 'faq')->name('pages.faq');
    Route::get('/contact', 'contact')->name('pages.contact');
    Route::get('/privacy', 'legal')->defaults('page', 'privacy')->name('pages.privacy');
    Route::get('/terms', 'legal')->defaults('page', 'terms')->name('pages.terms');
    Route::get('/refund-policy', 'legal')->defaults('page', 'refund')->name('pages.refund');
});

/*
|--------------------------------------------------------------------------
| Customer panel (authenticated). Every route that receives an {invitation}
| is guarded by InvitationPolicy via `can:` middleware (owner or admin only).
|--------------------------------------------------------------------------
*/
// 'self-service': in managed-service mode only admins may use this area.
Route::middleware(['auth', 'self-service'])->group(function () {
    Route::get('/dashboard', Customer\DashboardController::class)->name('dashboard');
    Route::get('/profile', [Customer\ProfileController::class, 'edit'])->name('profile.edit');

    Route::prefix('invitations')->name('invitations.')->group(function () {
        Route::get('/', [Customer\InvitationController::class, 'index'])->name('index');
        Route::get('/create', [Customer\InvitationController::class, 'create'])->name('create');
        Route::post('/', [Customer\InvitationController::class, 'store'])->middleware('throttle:20,1')->name('store');

        Route::middleware('can:update,invitation')->group(function () {
            Route::get('/{invitation}/builder/{step}', [Customer\InvitationBuilderController::class, 'show'])->name('builder');
            Route::put('/{invitation}/template', [Customer\InvitationBuilderController::class, 'updateTemplate'])->name('update.template');
            Route::put('/{invitation}/couple', [Customer\InvitationBuilderController::class, 'updateCouple'])->name('update.couple');
            Route::put('/{invitation}/details', [Customer\InvitationBuilderController::class, 'updateDetails'])->name('update.details');
            Route::put('/{invitation}/design', [Customer\InvitationBuilderController::class, 'updateDesign'])->name('update.design');
            Route::put('/{invitation}/slug', [Customer\InvitationBuilderController::class, 'updateSlug'])->name('update.slug');
            Route::get('/{invitation}/slug-check', Customer\SlugCheckController::class)->middleware('throttle:60,1')->name('slug.check');

            // Child content. scopeBindings(): {event}/{familyMember}/{galleryImage} must belong to {invitation}.
            Route::scopeBindings()->group(function () {
                Route::post('/{invitation}/events', [Customer\EventController::class, 'store'])->name('events.store');
                Route::put('/{invitation}/events/{event}', [Customer\EventController::class, 'update'])->name('events.update');
                Route::delete('/{invitation}/events/{event}', [Customer\EventController::class, 'destroy'])->name('events.destroy');
                Route::post('/{invitation}/events/{event}/move', [Customer\EventController::class, 'move'])->name('events.move');

                Route::put('/{invitation}/venue', [Customer\VenueController::class, 'update'])->name('venue.update');

                Route::post('/{invitation}/family', [Customer\FamilyMemberController::class, 'store'])->name('family.store');
                Route::put('/{invitation}/family/{familyMember}', [Customer\FamilyMemberController::class, 'update'])->name('family.update');
                Route::delete('/{invitation}/family/{familyMember}', [Customer\FamilyMemberController::class, 'destroy'])->name('family.destroy');
                Route::post('/{invitation}/family/{familyMember}/move', [Customer\FamilyMemberController::class, 'move'])->name('family.move');

                Route::post('/{invitation}/gallery', [Customer\GalleryController::class, 'store'])->middleware('throttle:uploads')->name('gallery.store');
                Route::put('/{invitation}/gallery-order', [Customer\GalleryController::class, 'reorder'])->name('gallery.reorder');
                Route::put('/{invitation}/gallery/{galleryImage}', [Customer\GalleryController::class, 'update'])->name('gallery.update');
                Route::delete('/{invitation}/gallery/{galleryImage}', [Customer\GalleryController::class, 'destroy'])->name('gallery.destroy');

                Route::post('/{invitation}/photos/{slot}', [Customer\PhotoController::class, 'store'])
                    ->whereIn('slot', array_keys(InvitationContentService::PHOTO_SLOTS))
                    ->middleware('throttle:uploads')->name('photos.store');
                Route::delete('/{invitation}/photos/{slot}', [Customer\PhotoController::class, 'destroy'])
                    ->whereIn('slot', array_keys(InvitationContentService::PHOTO_SLOTS))->name('photos.destroy');
            });

            // Music & video (plan-gated in InvitationMediaService).
            Route::post('/{invitation}/music', [Customer\MediaController::class, 'uploadMusic'])->middleware('throttle:uploads')->name('music.upload');
            Route::put('/{invitation}/music', [Customer\MediaController::class, 'selectMusic'])->name('music.select');
            // Tracks belong to the user, not the invitation: ownership is checked in the service.
            Route::delete('/{invitation}/music-tracks/{track}', [Customer\MediaController::class, 'deleteTrack'])->name('music.delete');
            Route::put('/{invitation}/video', [Customer\MediaController::class, 'updateVideo'])->name('video.update');
            Route::post('/{invitation}/hero-video', [Customer\MediaController::class, 'uploadHeroVideo'])->middleware('throttle:uploads')->name('hero-video.upload');

            // Sharing & QR.
            Route::get('/{invitation}/qr.png', [Customer\ShareController::class, 'qrPng'])->middleware('throttle:60,1')->name('qr.png');
            Route::get('/{invitation}/qr.svg', [Customer\ShareController::class, 'qrSvg'])->middleware('throttle:60,1')->name('qr.svg');
            Route::get('/{invitation}/qr-card', [Customer\ShareController::class, 'qrCard'])->name('qr.card');
            Route::put('/{invitation}/share-message', [Customer\ShareController::class, 'updateMessage'])->name('share.message');

            // Analytics & search visibility.
            Route::get('/{invitation}/stats', [Customer\StatsController::class, 'show'])->name('stats');
            Route::put('/{invitation}/visibility', [Customer\StatsController::class, 'visibility'])->name('visibility');
        });

        Route::get('/{invitation}/preview', Customer\InvitationPreviewController::class)
            ->middleware('can:view,invitation')->name('preview');
        Route::post('/{invitation}/publish', [Customer\InvitationPublishController::class, 'publish'])
            ->middleware('can:publish,invitation')->name('publish');
        Route::post('/{invitation}/unpublish', [Customer\InvitationPublishController::class, 'unpublish'])
            ->middleware('can:publish,invitation')->name('unpublish');
        Route::delete('/{invitation}', [Customer\InvitationController::class, 'destroy'])
            ->middleware('can:delete,invitation')->name('destroy');

        // Plan upgrade & checkout (prices always come from the plans table).
        Route::middleware(['online-payments', 'can:update,invitation'])->group(function () {
            Route::get('/{invitation}/upgrade', [Customer\BillingController::class, 'plans'])->name('upgrade');
            Route::post('/{invitation}/quote', [Customer\BillingController::class, 'quote'])->middleware('throttle:30,1')->name('quote');
            Route::post('/{invitation}/checkout', [Customer\BillingController::class, 'checkout'])->middleware('throttle:10,1')->name('checkout');
        });
    });

    // Orders (OrderPolicy: owner only, 404 for others). Only with online payments on.
    Route::middleware('online-payments')->group(function () {
        Route::get('/orders', [Customer\BillingController::class, 'orders'])->name('orders.index');
        Route::get('/orders/{order}', [Customer\BillingController::class, 'show'])->middleware('can:view,order')->name('orders.show');
        Route::get('/orders/{order}/pay', [Customer\BillingController::class, 'pay'])->middleware(['can:pay,order', 'throttle:10,1'])->name('orders.pay');
        Route::post('/orders/{order}/verify', [Customer\BillingController::class, 'verify'])->middleware(['can:pay,order', 'throttle:20,1'])->name('orders.verify');
    });
});

/*
|--------------------------------------------------------------------------
| Payment webhooks (CSRF-exempt; authenticated by the provider's HMAC signature)
|--------------------------------------------------------------------------
*/
Route::post('/webhooks/{provider}', WebhookController::class)
    ->whereIn('provider', ['razorpay'])
    ->middleware(['online-payments', 'throttle:120,1'])
    ->name('webhooks.payment');

/*
|--------------------------------------------------------------------------
| Admin panel (authenticated + admin role, enforced server-side)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/toggle', [Admin\UserController::class, 'toggleActive'])->name('users.toggle');

    Route::get('/invitations', [Admin\InvitationController::class, 'index'])->name('invitations.index');
    Route::get('/invitations/create', [Admin\InvitationController::class, 'create'])->name('invitations.create');
    Route::post('/invitations', [Admin\InvitationController::class, 'store'])->name('invitations.store');
    Route::put('/invitations/{invitation}/client', [Admin\InvitationController::class, 'updateClient'])->name('invitations.client');
    Route::get('/invitations/{invitation}', [Admin\InvitationController::class, 'show'])->name('invitations.show');
    Route::post('/invitations/{invitation}/suspend', [Admin\InvitationController::class, 'suspend'])->name('invitations.suspend');
    Route::post('/invitations/{invitation}/unsuspend', [Admin\InvitationController::class, 'unsuspend'])->name('invitations.unsuspend');
    Route::put('/invitations/{invitation}/plan', [Admin\InvitationController::class, 'updatePlan'])->name('invitations.plan');

    Route::get('/templates', [Admin\TemplateController::class, 'index'])->name('templates.index');
    Route::post('/templates', [Admin\TemplateController::class, 'store'])->name('templates.store');
    Route::get('/templates/{template}/edit', [Admin\TemplateController::class, 'edit'])->name('templates.edit');
    Route::put('/templates/{template}', [Admin\TemplateController::class, 'update'])->name('templates.update');

    Route::resource('plans', Admin\PlanController::class)->except('show');
    Route::resource('coupons', Admin\CouponController::class)->except('show');

    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/mark-paid', [Admin\OrderController::class, 'markPaid'])->name('orders.mark-paid');
    Route::post('/orders/{order}/cancel', [Admin\OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/payments', [Admin\OrderController::class, 'payments'])->name('payments.index');

    Route::get('/music', [Admin\MusicLibraryController::class, 'index'])->name('music.index');
    Route::post('/music', [Admin\MusicLibraryController::class, 'store'])->middleware('throttle:uploads')->name('music.store');
    Route::post('/music/{track}/toggle', [Admin\MusicLibraryController::class, 'toggle'])->name('music.toggle');
    Route::delete('/music/{track}', [Admin\MusicLibraryController::class, 'destroy'])->name('music.destroy');

    Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');

    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/activity', [Admin\ReportController::class, 'activity'])->name('activity.index');
});

/*
|--------------------------------------------------------------------------
| Public invitation: https://domain/{slug}
| Registered last. The pattern only matches valid slugs, and reserved words
| (login, admin, …) can never be used as slugs, so app routes always win.
|--------------------------------------------------------------------------
*/
// Guest-facing routes skip session/cookie/CSRF/locale middleware: no session row per
// guest, cacheable responses. (The pages contain no per-user content.)
$sessionless = [
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    ShareErrorsFromSession::class,
    ValidateCsrfToken::class,
    SetLocale::class,
    EnsureUserIsActive::class,
];

Route::get('/robots.txt', [SeoController::class, 'robots'])->withoutMiddleware($sessionless)->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->withoutMiddleware($sessionless)->name('sitemap');

Route::post('/{slug}/share', [InvitationPageController::class, 'share'])
    ->where('slug', trim(SlugService::PATTERN, '/^$'))
    ->withoutMiddleware($sessionless)
    ->middleware('throttle:30,1')
    ->name('invitations.public.share');

Route::get('/{slug}', InvitationPageController::class)
    ->where('slug', trim(SlugService::PATTERN, '/^$'))
    ->withoutMiddleware($sessionless)
    // Generous: a whole wedding hall may share one public IP.
    ->middleware('throttle:300,1')
    ->name('invitations.public.show');
