<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Customer;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\InvitationPageController;
use App\Services\InvitationContentService;
use App\Services\SlugService;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public marketing site
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');
Route::post('/locale', LocaleController::class)->middleware('throttle:20,1')->name('locale.update');

/*
|--------------------------------------------------------------------------
| Customer panel (authenticated). Every route that receives an {invitation}
| is guarded by InvitationPolicy via `can:` middleware (owner or admin only).
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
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
        });

        Route::get('/{invitation}/preview', Customer\InvitationPreviewController::class)
            ->middleware('can:view,invitation')->name('preview');
        Route::post('/{invitation}/publish', [Customer\InvitationPublishController::class, 'publish'])
            ->middleware('can:publish,invitation')->name('publish');
        Route::post('/{invitation}/unpublish', [Customer\InvitationPublishController::class, 'unpublish'])
            ->middleware('can:publish,invitation')->name('unpublish');
        Route::delete('/{invitation}', [Customer\InvitationController::class, 'destroy'])
            ->middleware('can:delete,invitation')->name('destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Admin panel (authenticated + admin role, enforced server-side)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Public invitation: https://domain/{slug}
| Registered last. The pattern only matches valid slugs, and reserved words
| (login, admin, …) can never be used as slugs, so app routes always win.
|--------------------------------------------------------------------------
*/
Route::get('/{slug}', InvitationPageController::class)
    ->where('slug', trim(SlugService::PATTERN, '/^$'))
    ->name('invitations.public.show');
