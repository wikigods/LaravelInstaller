<?php

namespace Wikigods\LaravelInstaller\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class EnvironmentManager
{
    /**
     * Keys written by the wizard, including the names used by older Laravel
     * versions. Any other key of the current .env is preserved.
     */
    public const MANAGED_KEYS = [
        'APP_NAME', 'APP_ENV', 'APP_KEY', 'APP_DEBUG', 'LOG_LEVEL', 'APP_URL',
        'APP_LOCALE', 'APP_FALLBACK_LOCALE', 'APP_FAKER_LOCALE',
        'APP_MAINTENANCE_DRIVER', 'BCRYPT_ROUNDS', 'LOG_CHANNEL', 'LOG_STACK',
        'LOG_DEPRECATIONS_CHANNEL', 'DB_CONNECTION', 'DB_HOST', 'DB_PORT',
        'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD', 'BROADCAST_CONNECTION',
        'BROADCAST_DRIVER', 'CACHE_STORE', 'CACHE_DRIVER', 'SESSION_DRIVER',
        'SESSION_LIFETIME', 'SESSION_ENCRYPT', 'SESSION_PATH', 'SESSION_DOMAIN',
        'QUEUE_CONNECTION', 'QUEUE_DRIVER', 'FILESYSTEM_DISK', 'MEMCACHED_HOST',
        'REDIS_CLIENT', 'REDIS_HOST', 'REDIS_PASSWORD', 'REDIS_PORT', 'MAIL_MAILER',
        'MAIL_DRIVER', 'MAIL_SCHEME', 'MAIL_ENCRYPTION', 'MAIL_HOST', 'MAIL_PORT',
        'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_FROM_ADDRESS', 'MAIL_FROM_NAME',
        'PUSHER_APP_ID', 'PUSHER_APP_KEY', 'PUSHER_APP_SECRET', 'PUSHER_HOST',
        'PUSHER_PORT', 'PUSHER_SCHEME', 'PUSHER_APP_CLUSTER',
    ];

    private string $envPath;

    private string $envExamplePath;

    public function __construct()
    {
        $this->envPath = base_path('.env');
        $this->envExamplePath = base_path('.env.example');
    }

    public function getEnvPath(): string
    {
        return $this->envPath;
    }

    public function getEnvExamplePath(): string
    {
        return $this->envExamplePath;
    }

    /**
     * Content of the .env file, created from .env.example when missing.
     */
    public function getEnvContent(): string
    {
        $this->ensureEnvFile();

        return (string) file_get_contents($this->envPath);
    }

    /**
     * Make sure .env has an APP_KEY and return it.
     */
    public function ensureAppKey(): string
    {
        $values = $this->readValues();

        if (! empty($values['APP_KEY'])) {
            return $values['APP_KEY'];
        }

        $key = $this->generateKey();
        $content = $this->getEnvContent();

        $content = preg_match('/^APP_KEY=.*$/m', $content)
            ? preg_replace('/^APP_KEY=.*$/m', 'APP_KEY='.$key, $content)
            : 'APP_KEY='.$key.PHP_EOL.$content;

        file_put_contents($this->envPath, $content, LOCK_EX);

        return $key;
    }

    /**
     * Valid custom variable definitions from config('installer.environment.custom_variables').
     *
     * @return array<string, array<string, mixed>>
     */
    public function getCustomVariables(): array
    {
        $variables = [];

        foreach ((array) config('installer.environment.custom_variables', []) as $key => $definition) {
            if (! is_string($key)
                || ! preg_match('/^[A-Z_][A-Z0-9_]*$/', $key)
                || in_array($key, self::MANAGED_KEYS, true)
                || ! is_array($definition)) {
                continue;
            }

            if (! in_array($definition['type'] ?? 'text', ['text', 'password', 'number', 'boolean'], true)) {
                $definition['type'] = 'text';
            }

            $variables[$key] = $definition;
        }

        return $variables;
    }

    /**
     * Current .env values of the custom variables.
     *
     * @return array<string, string|null>
     */
    public function getCustomEnvironmentValues(): array
    {
        return array_intersect_key($this->readValues(), $this->getCustomVariables());
    }

    /**
     * Save the raw content posted by the classic editor.
     */
    public function saveFileClassic(Request $request): string
    {
        try {
            // TrimStrings removes the final newline of the textarea.
            $content = rtrim((string) $request->input('envConfig', ''))."
";

            file_put_contents($this->envPath, $content, LOCK_EX);
        } catch (Throwable) {
            return trans('installer::installer_messages.environment.errors');
        }

        return trans('installer::installer_messages.environment.success');
    }

    /**
     * Write the wizard values to .env. Existing values of keys that the form
     * does not ask for (APP_KEY, SESSION_LIFETIME…) and unmanaged keys are kept.
     */
    public function saveFileWizard(Request $request): string
    {
        $this->ensureEnvFile();

        $current = $this->readValues();
        $laravel11 = version_compare(app()->version(), '11.0', '>=');

        $mailScheme = $request->input('mail_scheme');
        $mailScheme = $mailScheme === 'null' ? null : $mailScheme;

        if (! $laravel11) {
            $mailScheme = match ($mailScheme) {
                'smtps' => 'ssl',
                'smtp' => 'tls',
                default => null,
            };
        }

        $environment = $request->input('environment') === 'other'
            ? $request->input('environment_custom')
            : $request->input('environment');

        $keep = fn (string $key, ?string $default) => array_key_exists($key, $current) ? $current[$key] : $default;

        $sections = [
            [
                'APP_NAME' => $request->input('app_name'),
                'APP_ENV' => $environment,
                'APP_KEY' => ! empty($current['APP_KEY']) ? $current['APP_KEY'] : $this->generateKey(),
                'APP_DEBUG' => $request->input('app_debug'),
                'LOG_LEVEL' => $request->input('log_level'),
                'APP_URL' => $request->input('app_url'),
                'APP_LOCALE' => $keep('APP_LOCALE', config('app.locale', 'en')),
                'APP_FALLBACK_LOCALE' => $keep('APP_FALLBACK_LOCALE', config('app.fallback_locale', 'en')),
                'APP_FAKER_LOCALE' => $keep('APP_FAKER_LOCALE', config('app.faker_locale', 'en_US')),
                'APP_MAINTENANCE_DRIVER' => $keep('APP_MAINTENANCE_DRIVER', 'file'),
                'BCRYPT_ROUNDS' => $keep('BCRYPT_ROUNDS', '12'),
                'LOG_CHANNEL' => $keep('LOG_CHANNEL', 'stack'),
                'LOG_STACK' => $keep('LOG_STACK', 'single'),
                'LOG_DEPRECATIONS_CHANNEL' => $keep('LOG_DEPRECATIONS_CHANNEL', null),
            ],
            [
                'DB_CONNECTION' => $request->input('database_connection'),
                'DB_HOST' => $request->input('database_hostname'),
                'DB_PORT' => $request->input('database_port'),
                'DB_DATABASE' => $request->input('database_name'),
                'DB_USERNAME' => $request->input('database_username'),
                'DB_PASSWORD' => $request->input('database_password'),
            ],
            [
                ($laravel11 ? 'BROADCAST_CONNECTION' : 'BROADCAST_DRIVER') => $request->input('broadcast_connection'),
                ($laravel11 ? 'CACHE_STORE' : 'CACHE_DRIVER') => $request->input('cache_store'),
                'SESSION_DRIVER' => $request->input('session_driver'),
                'SESSION_LIFETIME' => $keep('SESSION_LIFETIME', '120'),
                'SESSION_ENCRYPT' => $keep('SESSION_ENCRYPT', 'false'),
                'SESSION_PATH' => $keep('SESSION_PATH', '/'),
                'SESSION_DOMAIN' => $keep('SESSION_DOMAIN', null),
                'QUEUE_CONNECTION' => $request->input('queue_connection'),
                'FILESYSTEM_DISK' => $keep('FILESYSTEM_DISK', 'local'),
            ],
            [
                'MEMCACHED_HOST' => $keep('MEMCACHED_HOST', '127.0.0.1'),
                'REDIS_CLIENT' => $keep('REDIS_CLIENT', 'phpredis'),
                'REDIS_HOST' => $request->input('redis_hostname'),
                'REDIS_PASSWORD' => $request->input('redis_password'),
                'REDIS_PORT' => $request->input('redis_port'),
            ],
            [
                'MAIL_MAILER' => $request->input('mail_mailer'),
                ($laravel11 ? 'MAIL_SCHEME' : 'MAIL_ENCRYPTION') => $mailScheme,
                'MAIL_HOST' => $request->input('mail_host'),
                'MAIL_PORT' => $request->input('mail_port'),
                'MAIL_USERNAME' => $request->input('mail_username'),
                'MAIL_PASSWORD' => $request->input('mail_password'),
                'MAIL_FROM_ADDRESS' => $keep('MAIL_FROM_ADDRESS', 'hello@example.com'),
                'MAIL_FROM_NAME' => '${APP_NAME}',
            ],
            [
                'PUSHER_APP_ID' => $request->input('pusher_app_id'),
                'PUSHER_APP_KEY' => $request->input('pusher_app_key'),
                'PUSHER_APP_SECRET' => $request->input('pusher_app_secret'),
                'PUSHER_HOST' => $keep('PUSHER_HOST', ''),
                'PUSHER_PORT' => $keep('PUSHER_PORT', '443'),
                'PUSHER_SCHEME' => $keep('PUSHER_SCHEME', 'https'),
                'PUSHER_APP_CLUSTER' => $keep('PUSHER_APP_CLUSTER', 'mt1'),
            ],
        ];

        $blocks = [];

        foreach ($sections as $section) {
            $lines = [];

            foreach ($section as $key => $value) {
                $lines[] = $key === 'MAIL_FROM_NAME'
                    ? 'MAIL_FROM_NAME="${APP_NAME}"'
                    : $this->envLine($key, $value);
            }

            $blocks[] = implode("\n", $lines);
        }

        $customKeys = [];
        $customLines = [];
        $customValues = (array) $request->input('custom_env', []);

        foreach ($this->getCustomVariables() as $key => $definition) {
            $customKeys[] = $key;

            $value = array_key_exists($key, $customValues)
                ? $customValues[$key]
                : ($current[$key] ?? ($definition['default'] ?? null));

            // An empty password field keeps the stored secret.
            if (($definition['type'] ?? 'text') === 'password'
                && ($value === null || $value === '')
                && array_key_exists($key, $current)) {
                $value = $current[$key];
            }

            $customLines[] = $this->envLine($key, $value);
        }

        $extra = array_merge($this->unmanagedLines($customKeys), $customLines);

        if ($extra) {
            $blocks[] = implode("\n", $extra);
        }

        try {
            file_put_contents($this->envPath, implode("\n\n", $blocks)."\n", LOCK_EX);
        } catch (Throwable) {
            return trans('installer::installer_messages.environment.errors');
        }

        return trans('installer::installer_messages.environment.success');
    }

    protected function ensureEnvFile(): void
    {
        if (file_exists($this->envPath)) {
            return;
        }

        if (file_exists($this->envExamplePath)) {
            copy($this->envExamplePath, $this->envPath);
        } else {
            touch($this->envPath);
        }
    }

    protected function generateKey(): string
    {
        return 'base64:'.base64_encode(random_bytes(32));
    }

    /**
     * Format a value as a quoted dotenv assignment.
     */
    protected function envLine(string $key, mixed $value): string
    {
        if ($value === null || $value === 'null') {
            return $key.'=null';
        }

        if (is_bool($value)) {
            $value = $value ? 'true' : 'false';
        }

        $value = str_replace(
            ['\\', '"', '$', "\r", "\n"],
            ['\\\\', '\\"', '\\$', '\\r', '\\n'],
            (string) $value
        );

        return $key.'="'.$value.'"';
    }

    /**
     * Lines of the current .env whose key is not written by the wizard.
     *
     * @param  array<int, string>  $customKeys
     * @return array<int, string>
     */
    protected function unmanagedLines(array $customKeys): array
    {
        if (! file_exists($this->envPath)) {
            return [];
        }

        $managed = array_merge(self::MANAGED_KEYS, $customKeys);
        $lines = [];

        foreach (file($this->envPath, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
            if (preg_match('/^\s*(?:export\s+)?([A-Za-z_][A-Za-z0-9_]*)\s*=/', $line, $m)
                && ! in_array($m[1], $managed, true)) {
                $lines[] = $line;
            }
        }

        return $lines;
    }

    /**
     * Parse KEY=value pairs of the current .env file.
     *
     * @return array<string, string|null>
     */
    protected function readValues(): array
    {
        if (! file_exists($this->envPath)) {
            return [];
        }

        $values = [];

        foreach (file($this->envPath, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
            if (preg_match('/^\s*(?:export\s+)?([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(.*?)\s*$/', $line, $m)) {
                $values[$m[1]] = $this->parseValue($m[2]);
            }
        }

        return $values;
    }

    protected function parseValue(string $value): ?string
    {
        if ($value === 'null') {
            return null;
        }

        if (strlen($value) >= 2 && $value[0] === '"' && str_ends_with($value, '"')) {
            return str_replace(
                ['\\\\', '\\"', '\\$', '\\r', '\\n'],
                ['\\', '"', '$', "\r", "\n"],
                substr($value, 1, -1)
            );
        }

        if (strlen($value) >= 2 && $value[0] === "'" && str_ends_with($value, "'")) {
            return substr($value, 1, -1);
        }

        // Unquoted value: drop an inline comment.
        return trim((string) preg_replace('/\s+#.*$/', '', $value));
    }
}
