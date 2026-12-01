<?php

use Illuminate\Support\Facades\Route;
use Wikigods\LaravelInstaller\Http\Controllers\AssetController;
use Wikigods\LaravelInstaller\Http\Controllers\DatabaseController;
use Wikigods\LaravelInstaller\Http\Controllers\EnvironmentController;
use Wikigods\LaravelInstaller\Http\Controllers\PermissionsController;
use Wikigods\LaravelInstaller\Http\Controllers\RequirementsController;
use Wikigods\LaravelInstaller\Http\Controllers\UpdateController;
use Wikigods\LaravelInstaller\Http\Controllers\WelcomeController;
use Wikigods\LaravelInstaller\Http\Middleware\CanInstall;
use Wikigods\LaravelInstaller\Http\Middleware\CanUpdate;

Route::get('installer-assets/{path}', AssetController::class)
    ->where('path', '.*')
    ->name('LaravelInstaller::asset');

Route::group([
    'prefix' => 'install',
    'as' => 'LaravelInstaller::',
    'middleware' => ['web', CanInstall::class],
], function () {
    Route::get('/', [WelcomeController::class, 'welcome'])->name('welcome');
    Route::get('requirements', [RequirementsController::class, 'requirements'])->name('requirements');
    Route::get('permissions', [PermissionsController::class, 'permissions'])->name('permissions');
    Route::get('environment', [EnvironmentController::class, 'environmentMenu'])->name('environment');
    Route::get('environment/wizard', [EnvironmentController::class, 'environmentWizard'])->name('environmentWizard');
    Route::post('environment/saveWizard', [EnvironmentController::class, 'saveWizard'])
        ->middleware('throttle:10,1')
        ->name('environmentSaveWizard');
    Route::get('environment/classic', [EnvironmentController::class, 'environmentClassic'])->name('environmentClassic');
    Route::post('environment/saveClassic', [EnvironmentController::class, 'saveClassic'])
        ->middleware('throttle:10,1')
        ->name('environmentSaveClassic');
    Route::get('database', [DatabaseController::class, 'database'])->name('database');
    Route::post('database', [DatabaseController::class, 'run'])
        ->middleware('throttle:5,1')
        ->name('databaseRun');
});

Route::group([
    'prefix' => 'update',
    'as' => 'LaravelUpdater::',
    'middleware' => ['web', 'auth', 'can:'.config('installer.updaterPermission', 'p_admin.installer-updates.index'), CanUpdate::class],
], function () {
    Route::get('/', [UpdateController::class, 'welcome'])->name('welcome');
    Route::get('overview', [UpdateController::class, 'overview'])->name('overview');
    Route::get('database', [UpdateController::class, 'database'])->name('database');
    Route::post('database', [UpdateController::class, 'run'])
        ->middleware('throttle:5,1')
        ->name('databaseRun');
});
