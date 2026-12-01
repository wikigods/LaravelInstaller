<?php

namespace Wikigods\LaravelInstaller\Tests\Unit;

use Wikigods\LaravelInstaller\Support\EnvironmentManager;
use Wikigods\LaravelInstaller\Support\MigrationTable;
use Wikigods\LaravelInstaller\Support\PermissionsChecker;
use Wikigods\LaravelInstaller\Support\RequirementsChecker;
use Wikigods\LaravelInstaller\Tests\TestCase;

class SupportTest extends TestCase
{
    public function test_php_version_check_accepts_null(): void
    {
        $info = (new RequirementsChecker)->checkPHPversion(null);

        $this->assertSame(RequirementsChecker::DEFAULT_MIN_PHP_VERSION, $info['minimum']);
        $this->assertTrue($info['supported']);
    }

    public function test_missing_extension_is_an_error(): void
    {
        $result = (new RequirementsChecker)->check(['php' => ['pdo', 'definitely_missing_ext']]);

        $this->assertTrue($result['requirements']['php']['pdo']);
        $this->assertFalse($result['requirements']['php']['definitely_missing_ext']);
        $this->assertTrue($result['errors']);
    }

    public function test_missing_folder_is_reported_without_warnings(): void
    {
        $result = (new PermissionsChecker)->check(['does/not/exist/' => '775']);

        $this->assertFalse($result['permissions'][0]['isSet']);
        $this->assertTrue($result['errors']);
    }

    public function test_migration_table_name_supports_array_config(): void
    {
        config(['database.migrations' => ['table' => 'custom_migrations']]);
        $this->assertSame('custom_migrations', MigrationTable::name());

        config(['database.migrations' => 'legacy_migrations']);
        $this->assertSame('legacy_migrations', MigrationTable::name());
    }

    public function test_ensure_app_key_creates_env_from_example(): void
    {
        file_put_contents(base_path('.env.example'), "APP_NAME=Example\nAPP_KEY=\n");

        $key = app(EnvironmentManager::class)->ensureAppKey();

        $this->assertStringStartsWith('base64:', $key);
        $this->assertSame(32, strlen(base64_decode(substr($key, 7))));
        $this->assertSame("APP_NAME=Example\nAPP_KEY={$key}\n", file_get_contents(base_path('.env')));

        // A second call keeps the key.
        $this->assertSame($key, app(EnvironmentManager::class)->ensureAppKey());
    }

    public function test_custom_variables_skip_invalid_definitions(): void
    {
        config(['installer.environment.custom_variables' => [
            'GOOD_KEY' => ['type' => 'unknown'],
            'bad-key' => [],
            'DB_HOST' => [],
            'NOT_ARRAY' => 'x',
        ]]);

        $variables = app(EnvironmentManager::class)->getCustomVariables();

        $this->assertSame(['GOOD_KEY'], array_keys($variables));
        $this->assertSame('text', $variables['GOOD_KEY']['type']);
    }
}
