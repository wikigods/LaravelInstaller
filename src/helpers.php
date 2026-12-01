<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

if (! function_exists('isActive')) {
    /**
     * Return $className when the current route matches $route.
     *
     * @param  string|array<int, string>  $route
     */
    function isActive(string|array $route, string $className = 'active'): string
    {
        $current = Route::currentRouteName();

        if (is_array($route)) {
            return in_array($current, $route, true) ? $className : '';
        }

        if ($current === $route || str_contains(URL::current(), $route)) {
            return $className;
        }

        return '';
    }
}

if (! function_exists('installer_asset')) {
    /**
     * URL of an installer asset: the published copy in public/vendor/installer
     * when it exists, otherwise the copy served from the package.
     */
    function installer_asset(string $path): string
    {
        $path = ltrim($path, '/');

        if (file_exists(public_path('vendor/installer/'.$path))) {
            return asset('vendor/installer/'.$path);
        }

        return route('LaravelInstaller::asset', ['path' => $path]);
    }
}
