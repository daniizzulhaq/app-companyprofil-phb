<?php

namespace App\Providers;

use App\Models\Message;
use App\Models\Service;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Tangkap query N+1 & atribut salah ketik saat development.
        Model::shouldBeStrict(! $this->app->isProduction());

        Paginator::defaultView('vendor.pagination.site');

        // Rate limit form kontak: 5 pesan / menit / IP, 20 / hari.
        RateLimiter::for('contact', fn (Request $request) => [
            Limit::perMinute(5)->by($request->ip()),
            Limit::perDay(20)->by($request->ip()),
        ]);

        // Daftar layanan di footer publik.
        View::composer('partials.footer', function ($view) {
            $view->with('footerServices', Service::active()->ordered()->get(['id', 'title_id', 'title_en', 'title_zh']));
        });

        // Badge pesan belum dibaca di sidebar admin.
        View::composer('layouts.admin', function ($view) {
            $view->with('unreadMessages', Message::unread()->count());
        });
    }
}
