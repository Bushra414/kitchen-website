<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SetAppLocale
{
    /**
     * Handle an incoming request and set current locale.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $segment = $request->segment(1);
        $supported = ['ar', 'en'];

        if ($request->is('admin') || $request->is('admin/*')) {
            // Admin panel inherits storefront locale from session
            $locale = session('locale', config('app.locale', 'en'));
            if (!in_array($locale, $supported)) {
                $locale = 'en';
            }
        } elseif ($segment === 'ar') {
            $locale = 'ar';
            session(['locale' => 'ar']);
        } else {
            $locale = 'en';
            session(['locale' => 'en']);
        }

        LaravelLocalization::setLocale($locale);
        app()->setLocale($locale);

        return $next($request);
    }
}
