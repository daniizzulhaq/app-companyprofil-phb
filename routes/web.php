<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/portofolio/{portfolio:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::get('/lang/{locale}', LocaleController::class)->name('locale.switch');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::get('/media/{path}', [MediaController::class, 'show'])->where('path', '.*')->name('media');

/*
|--------------------------------------------------------------------------
| Panel admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');

    Route::get('appearance', [Admin\AppearanceController::class, 'edit'])->name('appearance.edit');
    Route::put('appearance', [Admin\AppearanceController::class, 'update'])->name('appearance.update');

    Route::get('about', [Admin\AboutController::class, 'edit'])->name('about.edit');
    Route::put('about', [Admin\AboutController::class, 'update'])->name('about.update');

    Route::resource('services', Admin\ServiceController::class)->except('show');
    Route::resource('pricing-plans', Admin\PricingPlanController::class)->except('show');
    Route::resource('portfolios', Admin\PortfolioController::class)->except('show');
    Route::delete('portfolio-images/{image}', [Admin\PortfolioController::class, 'destroyImage'])->name('portfolio-images.destroy');
    Route::resource('advantages', Admin\AdvantageController::class)->except('show');
    Route::resource('work-steps', Admin\WorkStepController::class)->except('show');
    Route::resource('testimonials', Admin\TestimonialController::class)->except('show');
    Route::resource('faqs', Admin\FaqController::class)->except('show');
    Route::resource('posts', Admin\PostController::class)->except('show');
    Route::post('uploads/editor', Admin\EditorUploadController::class)->name('uploads.editor');

    Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
    Route::patch('messages/{message}/read', [Admin\MessageController::class, 'toggleRead'])->name('messages.toggle-read');
    Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('account', [Admin\AccountController::class, 'edit'])->name('account.edit');
    Route::put('account/profile', [Admin\AccountController::class, 'updateProfile'])->name('account.profile');
    Route::put('account/password', [Admin\AccountController::class, 'updatePassword'])->name('account.password');
});

require __DIR__.'/auth.php';
