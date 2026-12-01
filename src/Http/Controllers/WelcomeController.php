<?php

namespace Wikigods\LaravelInstaller\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;

class WelcomeController extends Controller
{
    public function welcome(): View
    {
        return view('installer::welcome');
    }
}
