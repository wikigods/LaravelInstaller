<?php

namespace Wikigods\LaravelInstaller\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Output\BufferedOutput;
use Throwable;

class FinalInstallManager
{
    /**
     * Run the final Artisan commands and return their console output.
     * A failing command is logged and reported in the output instead of
     * being silently discarded.
     */
    public function runFinal(): string
    {
        $outputLog = new BufferedOutput;

        if (config('installer.final.key')) {
            $this->call('key:generate', ['--force' => true], $outputLog);
        }

        if (config('installer.final.publish')) {
            $this->call('vendor:publish', ['--all' => true], $outputLog);
        }

        return $outputLog->fetch();
    }

    protected function call(string $command, array $parameters, BufferedOutput $outputLog): void
    {
        try {
            Artisan::call($command, $parameters, $outputLog);
        } catch (Throwable $e) {
            Log::error("[laravel-installer] {$command}: ".$e->getMessage(), ['exception' => $e]);

            $outputLog->writeln("{$command}: ".(config('app.debug')
                ? $e->getMessage()
                : trans('installer::installer_messages.errors.command')));
        }
    }
}
