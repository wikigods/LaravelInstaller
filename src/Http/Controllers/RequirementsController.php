<?php

namespace Wikigods\LaravelInstaller\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;
use Wikigods\LaravelInstaller\Support\RequirementsChecker;

class RequirementsController extends Controller
{
    public function __construct(private RequirementsChecker $requirements)
    {
    }

    public function requirements(): View
    {
        $phpSupportInfo = $this->requirements->checkPHPversion(config('installer.core.minPhpVersion'));
        $requirements = $this->requirements->check((array) config('installer.requirements', []));

        return view('installer::requirements', compact('requirements', 'phpSupportInfo'));
    }
}
