<?php

namespace Wikigods\LaravelInstaller\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Wikigods\LaravelInstaller\Support\InstallationState;

class CanInstall
{
    public function __construct(private InstallationState $state)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->alreadyInstalled($request)) {
            return $this->installedResponse();
        }

        if (! $this->tokenIsValid($request)) {
            abort(403);
        }

        $request->session()->put('installer.in_progress', true);

        return $next($request);
    }

    /**
     * The marker file always closes the installer. An installation detected
     * from the database stays open only for the session that started it, so
     * a failed migration can be retried.
     */
    public function alreadyInstalled(?Request $request = null): bool
    {
        if ($this->state->hasMarker()) {
            return true;
        }

        if (! $this->state->isInstalled()) {
            return false;
        }

        return ! ($request?->hasSession() && $request->session()->get('installer.in_progress', false));
    }

    protected function tokenIsValid(Request $request): bool
    {
        $token = (string) config('installer.token');

        if ($token === '') {
            return true;
        }

        if ($request->session()->get('installer.token_verified', false)) {
            return true;
        }

        if (hash_equals($token, (string) $request->query('token', ''))) {
            $request->session()->put('installer.token_verified', true);

            return true;
        }

        return false;
    }

    protected function installedResponse(): Response
    {
        switch (config('installer.installedAlreadyAction')) {
            case 'route':
                return redirect()
                    ->route(config('installer.installed.redirectOptions.route.name'))
                    ->with(['data' => config('installer.installed.redirectOptions.route.data', [])]);

            case 'abort':
                abort((int) config('installer.installed.redirectOptions.abort.type', 404));

            case 'dump':
                if (config('app.debug')) {
                    dd(config('installer.installed.redirectOptions.dump.data'));
                }

                abort(404);

            default:
                abort(404);
        }
    }
}
