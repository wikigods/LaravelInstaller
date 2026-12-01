<?php

namespace Wikigods\LaravelInstaller\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;
use Wikigods\LaravelInstaller\Events\EnvironmentSaved;
use Wikigods\LaravelInstaller\Support\EnvironmentManager;

class EnvironmentController extends Controller
{
    /**
     * Inputs never flashed back to the session after a validation error.
     */
    private const SECRET_INPUTS = [
        'database_password', 'redis_password', 'mail_password', 'pusher_app_secret',
    ];

    public function __construct(private EnvironmentManager $environmentManager)
    {
    }

    public function environmentMenu(): View
    {
        return view('installer::environment', [
            'classicEditor' => (bool) config('installer.classicEditor', true),
        ]);
    }

    public function environmentWizard(): View
    {
        $this->environmentManager->getEnvContent();

        return view('installer::environment-wizard', [
            'databaseDrivers' => $this->databaseDrivers(),
            'customEnvironmentVariables' => $this->environmentManager->getCustomVariables(),
            'customEnvironmentValues' => $this->environmentManager->getCustomEnvironmentValues(),
        ]);
    }

    public function environmentClassic(): View
    {
        abort_unless(config('installer.classicEditor', true), 404);

        return view('installer::environment-classic', [
            'envConfig' => $this->environmentManager->getEnvContent(),
        ]);
    }

    public function saveClassic(Request $request): RedirectResponse
    {
        abort_unless(config('installer.classicEditor', true), 404);

        $message = $this->environmentManager->saveFileClassic($request);

        event(new EnvironmentSaved($request));

        return redirect()->route('LaravelInstaller::environmentClassic')->with(['message' => $message]);
    }

    public function saveWizard(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), [
            'environment_custom.required_if' => trans('installer::installer_messages.environment.wizard.form.name_required'),
        ]);

        if ($validator->fails()) {
            return $this->backToWizard($request, $validator->errors()->toArray());
        }

        if (! $this->checkDatabaseConnection($request)) {
            return $this->backToWizard($request, [
                'database_connection' => trans('installer::installer_messages.environment.wizard.form.db_connection_failed'),
            ]);
        }

        $results = $this->environmentManager->saveFileWizard($request);

        event(new EnvironmentSaved($request));

        return redirect()->route('LaravelInstaller::database')->with(['message' => $results]);
    }

    /**
     * @param  array<string, mixed>  $errors
     */
    protected function backToWizard(Request $request, array $errors): RedirectResponse
    {
        $secret = self::SECRET_INPUTS;

        foreach ($this->environmentManager->getCustomVariables() as $key => $definition) {
            if (($definition['type'] ?? 'text') === 'password') {
                $secret[] = 'custom_env.'.$key;
            }
        }

        return redirect()
            ->route('LaravelInstaller::environmentWizard')
            ->withInput(Arr::except($request->all(), array_merge($secret, ['_token'])))
            ->withErrors($errors);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        $rules = (array) config('installer.environment.form.rules', []);
        $rules['database_connection'] = ['required', 'string', Rule::in($this->databaseDrivers())];
        $rules['custom_env'] = 'sometimes|array';

        foreach ($this->environmentManager->getCustomVariables() as $key => $definition) {
            $rules['custom_env.'.$key] = $definition['rules'] ?? match ($definition['type'] ?? 'text') {
                'boolean' => 'required|in:true,false',
                'number' => 'nullable|numeric',
                default => 'nullable|string|max:4096',
            };
        }

        return $rules;
    }

    /**
     * Drivers accepted by the wizard: allowed in the installer config and
     * defined in config/database.php.
     *
     * @return array<int, string>
     */
    protected function databaseDrivers(): array
    {
        return array_values(array_filter(
            (array) config('installer.database.drivers', []),
            fn ($driver) => is_array(config("database.connections.$driver"))
        ));
    }

    /**
     * Try the submitted credentials on a temporary connection, without
     * touching the application's own connections.
     */
    protected function checkDatabaseConnection(Request $request): bool
    {
        $driver = (string) $request->input('database_connection');
        $settings = (array) config("database.connections.$driver", []);

        if ($driver === 'sqlite') {
            $database = (string) $request->input('database_name');

            // The SQLite file is created on the database step.
            return $database !== '' && is_dir(dirname($this->sqlitePath($database)));
        }

        $name = 'installer_check';

        config(["database.connections.$name" => array_merge($settings, [
            'host' => $request->input('database_hostname'),
            'port' => $request->input('database_port'),
            'database' => $request->input('database_name'),
            'username' => $request->input('database_username'),
            'password' => $request->input('database_password'),
            'options' => ($settings['options'] ?? []) + [\PDO::ATTR_TIMEOUT => 5],
        ])]);

        try {
            DB::connection($name)->getPdo();

            return true;
        } catch (Throwable) {
            return false;
        } finally {
            DB::purge($name);
            config(["database.connections.$name" => null]);
        }
    }

    protected function sqlitePath(string $database): string
    {
        $absolute = preg_match('#^([A-Za-z]:)?[\\\\/]#', $database) === 1;

        return $absolute ? $database : base_path($database);
    }
}
