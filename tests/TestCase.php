<?php

namespace Wikigods\LaravelInstaller\Tests;

use Illuminate\Support\Facades\Route;
use Orchestra\Testbench\TestCase as Orchestra;
use Wikigods\LaravelInstaller\LaravelInstallerServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * Files of the Testbench skeleton that the installer writes.
     *
     * @var array<string, string|null>
     */
    private array $backups = [];

    protected function setUp(): void
    {
        parent::setUp();

        foreach ($this->managedFiles() as $file) {
            $this->backups[$file] = is_file($file) ? file_get_contents($file) : null;
            @unlink($file);
        }

        $this->app['migrator']->path(__DIR__.'/database/migrations');
    }

    protected function tearDown(): void
    {
        foreach ($this->backups as $file => $content) {
            @unlink($file);

            if ($content !== null) {
                file_put_contents($file, $content);
            }
        }

        parent::tearDown();
    }

    /**
     * @return array<int, string>
     */
    protected function managedFiles(): array
    {
        return [
            storage_path('installed'),
            base_path('.env'),
            base_path('.env.example'),
        ];
    }

    protected function getPackageProviders($app): array
    {
        return [LaravelInstallerServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('k', 32)));
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);
        $app['config']->set('installer.final.key', false);
        $app['config']->set('installer.database.seed.install', false);
    }

    protected function defineRoutes($router): void
    {
        Route::get('login', fn () => 'login')->name('login');
        Route::get('/', fn () => 'home')->name('welcome');
    }

    protected function markInstalled(): void
    {
        file_put_contents(storage_path('installed'), 'installed');
    }
}
