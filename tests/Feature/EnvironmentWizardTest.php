<?php

namespace Wikigods\LaravelInstaller\Tests\Feature;

use Illuminate\Support\Facades\Event;
use Wikigods\LaravelInstaller\Events\EnvironmentSaved;
use Wikigods\LaravelInstaller\Tests\TestCase;

class EnvironmentWizardTest extends TestCase
{
    /**
     * @return array<string, string>
     */
    private function validInput(array $overrides = []): array
    {
        return array_merge([
            'app_name' => 'My App',
            'environment' => 'production',
            'app_debug' => 'false',
            'log_level' => 'error',
            'app_url' => 'https://example.test',
            'database_connection' => 'sqlite',
            'database_name' => storage_path('installer-test.sqlite'),
            'database_password' => '',
            'broadcast_connection' => 'log',
            'cache_store' => 'file',
            'session_driver' => 'file',
            'queue_connection' => 'sync',
            'mail_mailer' => 'log',
            'mail_scheme' => 'null',
        ], $overrides);
    }

    public function test_wizard_writes_env_and_keeps_existing_values(): void
    {
        Event::fake([EnvironmentSaved::class]);

        file_put_contents(base_path('.env'), implode("\n", [
            'APP_KEY=base64:'.base64_encode(str_repeat('a', 32)),
            'SESSION_LIFETIME=480',
            'STRIPE_KEY="pk_test"',
        ]));

        $this->post('/install/environment/saveWizard', $this->validInput(['app_name' => 'My "quoted" $App']))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('LaravelInstaller::database'));

        $env = file_get_contents(base_path('.env'));

        $this->assertStringContainsString('APP_KEY="base64:'.base64_encode(str_repeat('a', 32)).'"', $env);
        $this->assertStringContainsString('SESSION_LIFETIME="480"', $env);
        $this->assertStringContainsString('STRIPE_KEY="pk_test"', $env);
        $this->assertStringContainsString('APP_NAME="My \"quoted\" \$App"', $env);
        $this->assertStringContainsString('APP_DEBUG="false"', $env);
        $this->assertStringContainsString('DB_CONNECTION="sqlite"', $env);
        Event::assertDispatched(EnvironmentSaved::class);
    }

    public function test_validation_errors_do_not_flash_passwords(): void
    {
        $this->post('/install/environment/saveWizard', $this->validInput([
            'app_url' => 'not-a-url',
            'mail_password' => 'mail-secret',
            'database_password' => 'db-secret',
        ]))
            ->assertRedirect(route('LaravelInstaller::environmentWizard'))
            ->assertSessionHasErrors('app_url');

        $old = session()->getOldInput();

        $this->assertSame('My App', $old['app_name']);
        $this->assertArrayNotHasKey('mail_password', $old);
        $this->assertArrayNotHasKey('database_password', $old);
    }

    public function test_unknown_database_driver_is_rejected(): void
    {
        $this->post('/install/environment/saveWizard', $this->validInput(['database_connection' => 'not-configured']))
            ->assertSessionHasErrors('database_connection');

        $this->assertFileDoesNotExist(base_path('.env'));
    }

    public function test_failed_database_connection_is_reported(): void
    {
        config(['database.connections.mysql' => [
            'driver' => 'mysql', 'host' => '127.0.0.1', 'port' => 1, 'database' => 'x', 'username' => 'x', 'password' => '',
        ]]);

        $this->post('/install/environment/saveWizard', $this->validInput([
            'database_connection' => 'mysql',
            'database_hostname' => '127.0.0.1',
            'database_port' => '1',
            'database_name' => 'nothing',
            'database_username' => 'nobody',
        ]))->assertSessionHasErrors('database_connection');

        $this->assertNull(config('database.connections.installer_check'));
    }

    public function test_custom_variables_are_written(): void
    {
        config(['installer.environment.custom_variables' => [
            'ALLOW_SUBSCRIBE' => ['label' => 'Allow', 'type' => 'boolean', 'default' => 'false'],
            'APP_NAME' => ['label' => 'ignored, managed key'],
        ]]);

        $this->post('/install/environment/saveWizard', $this->validInput(['custom_env' => ['ALLOW_SUBSCRIBE' => 'true']]))
            ->assertSessionHasNoErrors();

        $this->assertStringContainsString('ALLOW_SUBSCRIBE="true"', file_get_contents(base_path('.env')));
    }

    public function test_classic_editor_saves_raw_content(): void
    {
        $this->post('/install/environment/saveClassic', ['envConfig' => "APP_NAME=Raw\n"])
            ->assertRedirect(route('LaravelInstaller::environmentClassic'));

        $this->assertSame("APP_NAME=Raw\n", file_get_contents(base_path('.env')));
    }
}
