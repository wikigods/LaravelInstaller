<?php

namespace Wikigods\LaravelInstaller\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Decides whether the application is already installed.
 */
class InstallationState
{
    private ?bool $existingInstallation = null;

    public function markerPath(): string
    {
        return storage_path('installed');
    }

    public function hasMarker(): bool
    {
        return is_file($this->markerPath());
    }

    public function isInstalled(): bool
    {
        if ($this->hasMarker()) {
            return true;
        }

        if (! config('installer.detectExisting', true)) {
            return false;
        }

        return $this->existingInstallation ??= $this->detectExistingInstallation();
    }

    /**
     * An application deployed without storage/installed (it is git-ignored)
     * but with an APP_KEY and executed migrations is treated as installed,
     * so the installer is not reopened to the public.
     */
    protected function detectExistingInstallation(): bool
    {
        if (empty(config('app.key'))) {
            return false;
        }

        try {
            $table = MigrationTable::name();

            return Schema::hasTable($table) && DB::table($table)->exists();
        } catch (Throwable) {
            return false;
        }
    }

    public function forget(): void
    {
        $this->existingInstallation = null;
    }
}
