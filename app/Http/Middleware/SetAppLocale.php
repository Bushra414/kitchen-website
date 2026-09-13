<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SetAppLocale
{
    /**
     * Handle an incoming request and set/remember current locale.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $segment = $request->segment(1);
        $supported = ['ar', 'en'];

        // 1. Determine user's previously remembered preference across session, user model, cookie
        $userPreferred = Auth::check() && in_array(Auth::user()->preferred_locale, $supported)
            ? Auth::user()->preferred_locale
            : null;

        $rememberedLocale = session('locale')
            ?? $userPreferred
            ?? $request->cookie('app_locale')
            ?? config('app.locale', 'ar');

        if (!in_array($rememberedLocale, $supported)) {
            $rememberedLocale = 'ar';
        }

        if ($request->is('admin') || $request->is('admin/*')) {
            // Admin panel uses the remembered locale
            $locale = $rememberedLocale;
            session(['locale' => $locale]);
            Cookie::queue('app_locale', $locale, 60 * 24 * 365);

            if (Auth::check() && Auth::user()->preferred_locale !== $locale) {
                Auth::user()->update(['preferred_locale' => $locale]);
            }
        } elseif ($segment === 'en') {
            // Explicit English URL (/en or /en/...)
            $locale = 'en';
            session(['locale' => 'en']);
            Cookie::queue('app_locale', 'en', 60 * 24 * 365);

            if (Auth::check() && Auth::user()->preferred_locale !== 'en') {
                Auth::user()->update(['preferred_locale' => 'en']);
            }
        } elseif ($segment === 'ar') {
            // Explicit Arabic URL (/ar or /ar/...)
            $locale = 'ar';
            session(['locale' => 'ar']);
            Cookie::queue('app_locale', 'ar', 60 * 24 * 365);

            if (Auth::check() && Auth::user()->preferred_locale !== 'ar') {
                Auth::user()->update(['preferred_locale' => 'ar']);
            }
        } else {
            // Non-prefixed storefront request
            if ($request->isMethod('GET')) {
                $locale = 'ar';
                session(['locale' => 'ar']);
                Cookie::queue('app_locale', 'ar', 60 * 24 * 365);

                if (Auth::check() && Auth::user()->preferred_locale !== 'ar') {
                    Auth::user()->update(['preferred_locale' => 'ar']);
                }
            } else {
                // For non-GET requests without prefix, preserve the remembered locale
                $locale = $rememberedLocale;
            }
        }

        LaravelLocalization::setLocale($locale);
        app()->setLocale($locale);

        return $next($request);
    }
}
