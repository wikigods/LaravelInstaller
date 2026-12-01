<?php

namespace Wikigods\LaravelInstaller\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Wikigods\LaravelInstaller\Support\Concerns\MigrationsHelper;
use Wikigods\LaravelInstaller\Support\InstallationState;

class CanUpdate
{
    use MigrationsHelper;

    public function __construct(private InstallationState $state)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! filter_var(config('installer.updaterEnabled'), FILTER_VALIDATE_BOOLEAN)) {
            abort(404);
        }

        if (! $this->state->isInstalled()) {
            return redirect()->route('LaravelInstaller::welcome');
        }

        // The confirmation POST must still run when it is the request that
        // applies the last pending migrations.
        if (! $request->isMethod('post') && $this->alreadyUpdated()) {
            abort(404);
        }

        return $next($request);
    }

    public function alreadyUpdated(): bool
    {
        return count($this->getPendingMigrations()) === 0;
    }
}
