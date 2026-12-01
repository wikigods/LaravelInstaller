<?php

namespace Wikigods\LaravelInstaller\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use RuntimeException;
use Wikigods\LaravelInstaller\Support\Concerns\MigrationsHelper;
use Wikigods\LaravelInstaller\Support\DatabaseManager;
use Wikigods\LaravelInstaller\Support\InstalledFileManager;
use Wikigods\LaravelInstaller\Support\InstallLock;

class UpdateController extends Controller
{
    use MigrationsHelper;

    public function welcome(): View
    {
        return view('installer::update.welcome');
    }

    public function overview(): View
    {
        return view('installer::update.overview', [
            'numberOfUpdatesPending' => count($this->getPendingMigrations()),
        ]);
    }

    public function database(): View
    {
        return view('installer::update.database-confirm');
    }

    /**
     * Run the pending migrations (and seeders when enabled) and show the result.
     */
    public function run(
        DatabaseManager $databaseManager,
        InstalledFileManager $fileManager,
        InstallLock $lock,
    ): View|RedirectResponse {
        try {
            $response = $lock->run(fn () => $databaseManager->migrateAndSeed(
                (bool) config('installer.database.seed.update', false)
            ));
        } catch (RuntimeException $e) {
            $response = ['status' => 'error', 'message' => $e->getMessage(), 'dbOutputLog' => ''];
        }

        if ($response['status'] !== 'success') {
            return redirect()->route('LaravelUpdater::database')->with(['message' => $response]);
        }

        $fileManager->update();

        return view('installer::update.finished', [
            'updateMessage' => trans('installer::installer_messages.updater.final.finished'),
            'databaseOutput' => $response['dbOutputLog'],
        ]);
    }
}
