<?php

namespace Wikigods\LaravelInstaller\Support;

class InstalledFileManager
{
    public function __construct(private InstallationState $state)
    {
    }

    /**
     * Create the storage/installed marker, or append an update line to it.
     *
     * @return string The line written to the file.
     */
    public function create(): string
    {
        $path = $this->state->markerPath();
        $date = date('Y/m/d h:i:sa');

        if (! is_file($path)) {
            $message = trans('installer::installer_messages.installed.success_log_message').$date;
            file_put_contents($path, $message.PHP_EOL, LOCK_EX);
        } else {
            $message = trans('installer::installer_messages.updater.log.success_message').$date;
            file_put_contents($path, $message.PHP_EOL, FILE_APPEND | LOCK_EX);
        }

        $this->state->forget();

        return $message;
    }

    public function update(): string
    {
        return $this->create();
    }
}
