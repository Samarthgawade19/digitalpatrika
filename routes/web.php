<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Customer;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\InvitationPageController;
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
