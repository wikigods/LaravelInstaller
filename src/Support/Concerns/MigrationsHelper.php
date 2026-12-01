<?php

namespace Wikigods\LaravelInstaller\Support\Concerns;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;
use Wikigods\LaravelInstaller\Support\MigrationTable;

trait MigrationsHelper
{
    /**
     * Migration names available to Laravel's migrator, including the paths
     * registered by packages such as nwidart/laravel-modules.
     *
     * @return array<int, string>
     */
    public function getMigrations(): array
    {
        $paths = [database_path('migrations')];

        if (app()->bound('migrator')) {
            $migrator = app('migrator');

            if (method_exists($migrator, 'paths')) {
                $paths = array_merge($paths, $migrator->paths());
            }
        }

        $migrations = [];

        foreach (array_unique($paths) as $path) {
            $files = glob(rtrim($path, '/\\').DIRECTORY_SEPARATOR.'*_*.php') ?: [];

            foreach ($files as $file) {
                $migrations[] = pathinfo($file, PATHINFO_FILENAME);
            }
        }

        $migrations = array_values(array_unique($migrations));
        sort($migrations);

        return $migrations;
    }

    /**
     * Migrations already executed. Empty when the table does not exist yet.
     */
    public function getExecutedMigrations(): Collection
    {
        $table = MigrationTable::name();

        try {
            if (! Schema::hasTable($table)) {
                return collect();
            }

            return DB::table($table)->pluck('migration');
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * @return array<int, string>
     */
    public function getPendingMigrations(): array
    {
        return array_values(array_diff($this->getMigrations(), $this->getExecutedMigrations()->all()));
    }
}
