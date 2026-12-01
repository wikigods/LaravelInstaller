<?php

namespace Wikigods\LaravelInstaller\Support;

final class MigrationTable
{
    /**
     * Name of the migrations repository table. Laravel 11+ allows an array
     * (['table' => 'migrations', 'update_date_on_publish' => true]).
     */
    public static function name(): string
    {
        $config = config('database.migrations', 'migrations');

        if (is_array($config)) {
            return $config['table'] ?? 'migrations';
        }

        return $config ?: 'migrations';
    }
}
