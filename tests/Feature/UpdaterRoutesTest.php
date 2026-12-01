<?php

namespace Wikigods\LaravelInstaller\Tests\Feature;

use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Gate;
use Wikigods\LaravelInstaller\Tests\TestCase;

class UpdaterRoutesTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('installer.updaterEnabled', true);
    }

    private function admin(): User
    {
        Gate::define('p_admin.installer-updates.index', fn () => true);

        return (new User)->forceFill(['id' => 1]);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->markInstalled();

        $this->get('/update')->assertRedirect(route('login'));
    }

    public function test_users_without_the_ability_are_forbidden(): void
    {
        $this->markInstalled();
        Gate::define('p_admin.installer-updates.index', fn () => false);

        $this->actingAs((new User)->forceFill(['id' => 1]))->get('/update')->assertForbidden();
    }

    public function test_updater_is_disabled_by_default(): void
    {
        $this->markInstalled();
        config(['installer.updaterEnabled' => false]);

        $this->actingAs($this->admin())->get('/update')->assertNotFound();
    }

    public function test_not_installed_application_is_sent_to_the_installer(): void
    {
        $this->actingAs($this->admin())->get('/update')->assertRedirect(route('LaravelInstaller::welcome'));
    }

    public function test_pending_migrations_are_applied(): void
    {
        $this->markInstalled();
        $user = $this->admin();

        $this->actingAs($user)->get('/update/overview')->assertOk();
        $this->actingAs($user)->get('/update/database')->assertOk();

        $this->actingAs($user)->post('/update/database')
            ->assertOk()
            ->assertSee(trans('installer::installer_messages.updater.final.finished'));

        $this->assertStringContainsString(
            trans('installer::installer_messages.updater.log.success_message'),
            file_get_contents(storage_path('installed'))
        );

        // Nothing pending any more.
        $this->actingAs($user)->get('/update')->assertNotFound();
    }
}
