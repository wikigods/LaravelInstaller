<?php

namespace Wikigods\LaravelInstaller\Http\Controllers;

use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Serves the installer CSS, fonts and images from the package when they have
 * not been published, so the installer works right after "composer require".
 */
class AssetController extends Controller
{
    private const TYPES = [
        'css' => 'text/css',
        'map' => 'application/json',
        'png' => 'image/png',
        'svg' => 'image/svg+xml',
        'eot' => 'application/vnd.ms-fontobject',
        'otf' => 'font/otf',
        'ttf' => 'font/ttf',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
    ];

    public function __invoke(string $path): BinaryFileResponse
    {
        $base = realpath(__DIR__.'/../../../resources/dist');
        $file = realpath($base.DIRECTORY_SEPARATOR.$path);
        $extension = strtolower(pathinfo((string) $file, PATHINFO_EXTENSION));

        if ($base === false
            || $file === false
            || ! str_starts_with($file, $base.DIRECTORY_SEPARATOR)
            || ! is_file($file)
            || ! isset(self::TYPES[$extension])) {
            abort(404);
        }

        return response()->file($file, [
            'Content-Type' => self::TYPES[$extension],
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
