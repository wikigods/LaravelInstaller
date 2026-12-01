<?php

namespace Wikigods\LaravelInstaller\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;
use Wikigods\LaravelInstaller\Support\PermissionsChecker;

class PermissionsController extends Controller
{
    public function __construct(private PermissionsChecker $permissions)
    {
    }

    public function permissions(): View
    {
        $permissions = $this->permissions->check((array) config('installer.permissions', []));

        return view('installer::permissions', compact('permissions'));
    }
}
