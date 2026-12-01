<?php

namespace Wikigods\LaravelInstaller\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use RuntimeException;
use Wikigods\LaravelInstaller\Events\LaravelInstallerFinished;
use Wikigods\LaravelInstaller\Support\DatabaseManager;
use Wikigods\LaravelInstaller\Support\FinalInstallManager;
use Wikigods\LaravelInstaller\Support\InstalledFileManager;
use Wikigods\LaravelInstaller\Support\InstallLock;

class DatabaseController extends Controller
{
    public function __construct(private DatabaseManager $databaseManager)
    {
    }

    /**
     * Confirmation page: nothing runs until the form is posted.
     */
    public function database(): View
    {
        return view('installer::database-confirm');
    }

    /**
     * Run migrations, seeders and the final commands, then show the result
     * directly. The result is not kept in the session because "key:generate"
     * changes the key that encrypts the session cookie.
     */
    public function run(
        Request $request,
        FinalInstallManager $finalInstall,
        InstalledFileManager $fileManager,
        InstallLock $lock,
    ): View|RedirectResponse {
        try {
            $result = $lock->run(function () use ($finalInstall, $fileManager) {
                $response = $this->databaseManager->migrateAndSeed(
                    (bool) config('installer.database.seed.install', true)
                );

                if ($response['status'] !== 'success') {
                    return $response;
                }

                return $response + [
                    'finalMessages' => $finalInstall->runFinal(),
                    'finalStatusMessage' => $fileManager->create(),
                ];
            });
        } catch (RuntimeException $e) {
            $result = ['status' => 'error', 'message' => $e->getMessage(), 'dbOutputLog' => ''];
        }

        if ($result['status'] !== 'success') {
            return redirect()->route('LaravelInstaller::database')->with(['message' => $result]);
        }

        $request->session()->forget(['installer.in_progress', 'installer.token_verified']);

        event(new LaravelInstallerFinished);

        return view('installer::finished', [
            'databaseOutput' => $result['dbOutputLog'],
            'finalMessages' => $result['finalMessages'],
            'finalStatusMessage' => $result['finalStatusMessage'],
        ]);
    }
}
