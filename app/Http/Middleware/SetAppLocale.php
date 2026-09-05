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
        $locale = in_array($segment, $supported) ? $segment : 'en';

        LaravelLocalization::setLocale($locale);
        app()->setLocale($locale);
        session(['locale' => $locale]);

        return $next($request);
    }
}
