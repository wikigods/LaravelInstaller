<?php

namespace Wikigods\LaravelInstaller\Support;

use Illuminate\Database\SQLiteConnection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Output\BufferedOutput;
use Throwable;

class DatabaseManager
{
    /**
     * Run the migrations and, when enabled, the seeders.
     *
     * @return array{status: string, message: string, dbOutputLog: string}
     */
    public function migrateAndSeed(bool $seed = true): array
    {
        $outputLog = new BufferedOutput;

        try {
            $this->prepareSqlite($outputLog);

            Artisan::call('migrate', ['--force' => true], $outputLog);

            if ($seed) {
                Artisan::call('db:seed', ['--force' => true], $outputLog);
            }
        } catch (Throwable $e) {
            return $this->error($e, $outputLog);
        }

        return [
            'status' => 'success',
            'message' => trans('installer::installer_messages.final.finished'),
            'dbOutputLog' => $outputLog->fetch(),
        ];
    }

    /**
     * Log the exception and only show its details when APP_DEBUG is enabled.
     *
     * @return array{status: string, message: string, dbOutputLog: string}
     */
    protected function error(Throwable $e, BufferedOutput $outputLog): array
    {
        Log::error('[laravel-installer] '.$e->getMessage(), ['exception' => $e]);

        $debug = (bool) config('app.debug');

        return [
            'status' => 'error',
            'message' => $debug ? $e->getMessage() : trans('installer::installer_messages.errors.database'),
            'dbOutputLog' => $debug ? $outputLog->fetch() : '',
        ];
    }

    /**
     * Create the SQLite database file when it does not exist yet.
     */
    protected function prepareSqlite(BufferedOutput $outputLog): void
    {
        $default = config('database.default');

        if (config("database.connections.$default.driver") !== 'sqlite') {
            return;
        }

        $database = (string) config("database.connections.$default.database");

        if ($database !== '' && $database !== ':memory:' && ! file_exists($database)) {
            if (! is_dir(dirname($database))) {
                mkdir(dirname($database), 0775, true);
            }

            touch($database);
            DB::purge($default);
        }

        if (DB::connection() instanceof SQLiteConnection) {
            $outputLog->writeln('Using SQLite database: '.$database);
        }
    }
}
