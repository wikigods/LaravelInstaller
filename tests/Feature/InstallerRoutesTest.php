<?php

namespace Wikigods\LaravelInstaller\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\DataProvider;
use Wikigods\LaravelInstaller\Events\LaravelInstallerFinished;
use Wikigods\LaravelInstaller\Tests\TestCase;

class InstallerRoutesTest extends TestCase
{
    public static function pages(): array
    {
        return [
            'welcome' => ['/install'],
            'requirements' => ['/install/requirements'],
            'permissions' => ['/install/permissions'],
            'environment menu' => ['/install/environment'],
            'wizard' => ['/install/environment/wizard'],
            'classic editor' => ['/install/environment/classic'],
            'database confirmation' => ['/install/database'],
        ];
    }

    #[DataProvider('pages')]
    public function test_installer_pages_render_without_publishing_anything(string $uri): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee(route('LaravelInstaller::asset', ['path' => 'css/style.min.css']), false);
    }

    public function test_pages_use_the_package_translations(): void
    {
        $this->get('/install')->assertSee('Laravel Installer')->assertDontSee('installer_messages.');
    }

    public function test_database_step_runs_migrations_and_shows_the_result(): void
    {
        Event::fake([LaravelInstallerFinished::class]);

        $this->post('/install/database')
            ->assertOk()
            ->assertSee(trans('installer::installer_messages.final.finished'));

        $this->assertFileExists(storage_path('installed'));
        $this->assertTrue(\Schema::hasTable('migrations'));
        Event::assertDispatched(LaravelInstallerFinished::class);
    }

    public function test_database_step_requires_post(): void
    {
        $this->get('/install/database')->assertOk();
        $this->assertFileDoesNotExist(storage_path('installed'));
    }

    public function test_failed_migration_goes_back_without_exception_details(): void
    {
        config(['app.debug' => false]);

        Artisan::command('migrate {--force}', function () {
            throw new \RuntimeException('secret dsn detail');
        });

        $this->post('/install/database')->assertRedirect(route('LaravelInstaller::database'));

        $this->get('/install/database')
            ->assertSee(trans('installer::installer_messages.errors.database'))
            ->assertDontSee('secret dsn detail');

        $this->assertFileDoesNotExist(storage_path('installed'));
    }

    public function test_installer_is_closed_once_installed(): void
    {
        $this->markInstalled();

        $this->get('/install')->assertNotFound();
        $this->get('/install/environment/classic')->assertNotFound();
        $this->post('/install/database')->assertNotFound();
    }

    public function test_installed_redirect_action(): void
    {
        $this->markInstalled();
        config(['installer.installedAlreadyAction' => 'route']);

        $this->get('/install')->assertRedirect(route('welcome'));
    }

    public function test_dump_action_is_a_404_without_debug(): void
    {
        $this->markInstalled();
        config(['installer.installedAlreadyAction' => 'dump', 'app.debug' => false]);

        $this->get('/install')->assertNotFound();
    }

    public function test_existing_installation_without_marker_is_detected(): void
    {
        Artisan::call('migrate', ['--force' => true]);

        $this->get('/install')->assertNotFound();
        $this->get('/install/environment/classic')->assertNotFound();
    }

    public function test_session_that_started_the_installation_can_retry(): void
    {
        Artisan::call('migrate', ['--force' => true]);

        $this->withSession(['installer.in_progress' => true])
            ->get('/install/database')
            ->assertOk();
    }

    public function test_detection_can_be_disabled(): void
    {
        config(['installer.detectExisting' => false]);
        Artisan::call('migrate', ['--force' => true]);

        $this->get('/install')->assertOk();
    }

    public function test_install_token_is_required_when_configured(): void
    {
        config(['installer.token' => 's3cret']);

        $this->get('/install')->assertForbidden();
        $this->get('/install?token=wrong')->assertForbidden();
        $this->get('/install?token=s3cret')->assertOk();
        $this->get('/install/requirements')->assertOk();
    }

    public function test_classic_editor_can_be_disabled(): void
    {
        config(['installer.classicEditor' => false]);

        $this->get('/install/environment')->assertOk()->assertDontSee(route('LaravelInstaller::environmentClassic'));
        $this->get('/install/environment/classic')->assertNotFound();
        $this->post('/install/environment/saveClassic', ['envConfig' => 'X=1'])->assertNotFound();
    }

    public function test_asset_route_serves_package_files_only(): void
    {
        $this->get(route('LaravelInstaller::asset', ['path' => 'css/style.min.css']))
            ->assertOk();

        $this->assertStringStartsWith('text/css', $this->get(route('LaravelInstaller::asset', ['path' => 'css/style.min.css']))->headers->get('Content-Type'));

        $this->get('/installer-assets/../../composer.json')->assertNotFound();
        $this->get('/installer-assets/..%2F..%2Fcomposer.json')->assertNotFound();
        $this->get('/installer-assets/css/missing.css')->assertNotFound();
    }
}
