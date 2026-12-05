<?php

use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DetailsController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\LinksController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ScreenshotController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\RedirectToPreferredLocale;
use App\Support\Locales;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
| "/" picks a language from the browser's Accept-Language header,
| every language has its own URL: /en, /ru.
*/

Route::get('/', RedirectToPreferredLocale::class)->name('home');

Route::prefix('{locale}')
    ->where(['locale' => implode('|', Locales::codes())])
    ->middleware('locale')
    ->group(function () {
        Route::get('/', LandingController::class)->name('landing');
        Route::get('news', [NewsController::class, 'index'])->name('news.index');
        Route::get('news/{post:slug}', [NewsController::class, 'show'])->name('news.show');
    });

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
| There is no public sign-up: admins are created with `php artisan admin:create`.
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->middleware('throttle:admin-login');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

        Route::redirect('/', '/admin/content')->name('dashboard');

        Route::get('content', [ContentController::class, 'edit'])->name('content.edit');
        Route::put('content', [ContentController::class, 'update'])->name('content.update');

        Route::resource('features', FeatureController::class)->except(['index', 'show']);
        Route::post('features/{feature}/move/{direction}', [FeatureController::class, 'move'])->name('features.move');

        Route::get('details', [DetailsController::class, 'edit'])->name('details.edit');
        Route::put('details', [DetailsController::class, 'update'])->name('details.update');

        Route::get('media', [MediaController::class, 'edit'])->name('media.edit');
        Route::put('media/trailer', [MediaController::class, 'updateTrailer'])->name('media.trailer');

        Route::post('screenshots', [ScreenshotController::class, 'store'])->name('screenshots.store');
        Route::put('screenshots/{screenshot}', [ScreenshotController::class, 'update'])->name('screenshots.update');
        Route::delete('screenshots/{screenshot}', [ScreenshotController::class, 'destroy'])->name('screenshots.destroy');
        Route::post('screenshots/{screenshot}/move/{direction}', [ScreenshotController::class, 'move'])->name('screenshots.move');

        Route::resource('posts', PostController::class)->except(['show']);

        Route::resource('faqs', FaqController::class)->except(['show']);
        Route::post('faqs/{faq}/move/{direction}', [FaqController::class, 'move'])->name('faqs.move');

        Route::get('links', [LinksController::class, 'edit'])->name('links.edit');
        Route::put('links', [LinksController::class, 'update'])->name('links.update');
    });
});
