<?php

if (!function_exists('localized_url')) {
    /**
     * Get clean, reliable localized URL preserving current path, slug, and query string.
     *
     * @param string|null $targetLocale ('en' or 'ar')
     * @return string
     */
    function localized_url(?string $targetLocale = null): string
    {
        $currentLocale = app()->getLocale();
        $targetLocale = $targetLocale ?: ($currentLocale === 'ar' ? 'en' : 'ar');

        $path = request()->path();
        $query = request()->getQueryString() ? '?' . request()->getQueryString() : '';

        // Strip leading 'ar' or 'en' from path
        $cleanPath = preg_replace('#^(ar|en)(/|$)#', '', $path);
        $cleanPath = trim((string)$cleanPath, '/');

        if ($targetLocale === 'en') {
            return url('/en' . ($cleanPath !== '' ? '/' . $cleanPath : '')) . $query;
        }

        // Arabic explicit localized URL
        return url('/ar' . ($cleanPath !== '' ? '/' . $cleanPath : '')) . $query;
    }
}

if (!function_exists('current_locale_direction')) {
    function current_locale_direction(): string
    {
        return app()->getLocale() === 'ar' ? 'rtl' : 'ltr';
    }
}

if (!function_exists('loc_route')) {
    /**
     * Generate URL for a route preserving active locale.
     *
     * @param string $name
     * @param mixed $parameters
     * @return string
     */
    function loc_route(string $name, $parameters = []): string
    {
        $currentLocale = app()->getLocale();
        $isEn = ($currentLocale === 'en') || request()->is('en') || request()->is('en/*');

        if ($isEn) {
            $targetName = "{$name}.en";
            if (\Illuminate\Support\Facades\Route::has($targetName)) {
                return route($targetName, $parameters);
            }

            $base = route($name, $parameters);
            $parsed = parse_url($base);
            $path = ltrim($parsed['path'] ?? '', '/');
            $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
            return url('/en' . ($path !== '' ? '/' . $path : '')) . $query;
        }

        // Arabic locale (either under legacy /ar or clean default root)
        if ((request()->is('ar') || request()->is('ar/*')) && \Illuminate\Support\Facades\Route::has("{$name}.ar")) {
            return route("{$name}.ar", $parameters);
        }

        return route($name, $parameters);
    }
}
