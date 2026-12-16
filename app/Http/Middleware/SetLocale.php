<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Bahasa diambil dari ?lang= (untuk link SEO/hreflang) lalu disimpan di session.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('site.locales'));
        $requested = $request->query('lang');

        if (is_string($requested) && in_array($requested, $supported, true)) {
            $request->session()->put('locale', $requested);
        }

        $locale = $request->session()->get('locale', config('site.default_locale'));
        app()->setLocale(in_array($locale, $supported, true) ? $locale : config('site.default_locale'));

        return $next($request);
    }
}
