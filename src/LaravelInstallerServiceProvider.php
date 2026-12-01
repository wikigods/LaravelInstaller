<?php

namespace Wikigods\LaravelInstaller;

use Illuminate\Routing\Router;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Wikigods\LaravelInstaller\Http\Middleware\CanInstall;
use Wikigods\LaravelInstaller\Http\Middleware\CanUpdate;
use Wikigods\LaravelInstaller\Support\EnvironmentManager;
use Wikigods\LaravelInstaller\Support\InstallationState;

class LaravelInstallerServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laravel-installer')
            ->hasConfigFile('installer')
            ->hasViews('installer')
            ->hasTranslations()
            ->hasAssets()
            ->hasRoute('web');
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(InstallationState::class);
    }

    public function packageBooted(): void
    {
        /** @var Router $router */
        $router = $this->app->make(Router::class);

        $router->aliasMiddleware('installer.can-install', CanInstall::class);
        $router->aliasMiddleware('installer.can-update', CanUpdate::class);

        // Kept for applications that reference the 4.x middleware groups.
        $router->middlewareGroup('install', [CanInstall::class]);
        $router->middlewareGroup('update', [CanUpdate::class]);

        if (! $this->app->runningInConsole()) {
            $this->ensureApplicationKey();
        }
    }

    /**
     * A copied .env.example has no APP_KEY and Laravel cannot encrypt the
     * session cookie without one, so the installer could not even open.
     * Generate one before the first installer request resolves the encrypter.
     */
    protected function ensureApplicationKey(): void
    {
        if (! empty(config('app.key'))) {
            return;
        }

        $request = $this->app['request'];

        if (! $request->is('install', 'install/*')) {
            return;
        }

        if ($this->app->make(InstallationState::class)->isInstalled()) {
            return;
        }

        $key = $this->app->make(EnvironmentManager::class)->ensureAppKey();

        config(['app.key' => $key]);
    }
}
