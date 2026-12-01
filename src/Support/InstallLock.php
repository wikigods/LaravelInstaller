<?php

namespace Wikigods\LaravelInstaller\Support;

use Closure;
use RuntimeException;

/**
 * File lock that stops two installations or updates from running at the same
 * time. A file is used because the cache or database may not be ready yet.
 */
class InstallLock
{
    /**
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     *
     * @throws RuntimeException when another process holds the lock
     */
    public function run(Closure $callback): mixed
    {
        $path = storage_path('framework/installer.lock');

        if (! is_dir(dirname($path))) {
            @mkdir(dirname($path), 0775, true);
        }

        $handle = @fopen($path, 'c');

        if ($handle === false) {
            return $callback();
        }

        try {
            if (! flock($handle, LOCK_EX | LOCK_NB)) {
                throw new RuntimeException(trans('installer::installer_messages.errors.locked'));
            }

            try {
                return $callback();
            } finally {
                flock($handle, LOCK_UN);
            }
        } finally {
            fclose($handle);
        }
    }
}
