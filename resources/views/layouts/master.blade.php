@php
    $environmentRoutes = ['LaravelInstaller::environment', 'LaravelInstaller::environmentWizard', 'LaravelInstaller::environmentClassic'];
    $databaseRoutes = ['LaravelInstaller::database', 'LaravelInstaller::databaseRun'];
    $current = request()->route()?->getName();
    $reached = fn (array $routes) => in_array($current, $routes, true);
    $afterRequirements = array_merge(['LaravelInstaller::permissions'], $environmentRoutes, $databaseRoutes);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">
        <title>@if (trim($__env->yieldContent('template_title')))@yield('template_title') | @endif {{ trans('installer::installer_messages.title') }}</title>
        <link rel="icon" type="image/png" href="{{ installer_asset('img/favicon/favicon-16x16.png') }}" sizes="16x16"/>
        <link rel="icon" type="image/png" href="{{ installer_asset('img/favicon/favicon-32x32.png') }}" sizes="32x32"/>
        <link rel="icon" type="image/png" href="{{ installer_asset('img/favicon/favicon-96x96.png') }}" sizes="96x96"/>
        <link href="{{ installer_asset('css/style.min.css') }}" rel="stylesheet"/>
        @yield('style')
    </head>
    <body>
        <div class="master">
            <div class="box">
                <div class="header">
                    <h1 class="header__title">@yield('title')</h1>
                </div>
                <ul class="step">
                    <li class="step__divider"></li>
                    <li class="step__item {{ isActive($databaseRoutes) }}">
                        <i class="step__icon fa fa-server" aria-hidden="true"></i>
                    </li>
                    <li class="step__divider"></li>
                    <li class="step__item {{ isActive($environmentRoutes) }}">
                        @if ($reached(array_merge($environmentRoutes, $databaseRoutes)))
                            <a href="{{ route('LaravelInstaller::environment') }}">
                                <i class="step__icon fa fa-cog" aria-hidden="true"></i>
                            </a>
                        @else
                            <i class="step__icon fa fa-cog" aria-hidden="true"></i>
                        @endif
                    </li>
                    <li class="step__divider"></li>
                    <li class="step__item {{ isActive('LaravelInstaller::permissions') }}">
                        @if ($reached($afterRequirements))
                            <a href="{{ route('LaravelInstaller::permissions') }}">
                                <i class="step__icon fa fa-key" aria-hidden="true"></i>
                            </a>
                        @else
                            <i class="step__icon fa fa-key" aria-hidden="true"></i>
                        @endif
                    </li>
                    <li class="step__divider"></li>
                    <li class="step__item {{ isActive('LaravelInstaller::requirements') }}">
                        @if ($reached(array_merge(['LaravelInstaller::requirements'], $afterRequirements)))
                            <a href="{{ route('LaravelInstaller::requirements') }}">
                                <i class="step__icon fa fa-list" aria-hidden="true"></i>
                            </a>
                        @else
                            <i class="step__icon fa fa-list" aria-hidden="true"></i>
                        @endif
                    </li>
                    <li class="step__divider"></li>
                    <li class="step__item {{ isActive('LaravelInstaller::welcome') }}">
                        <a href="{{ route('LaravelInstaller::welcome') }}">
                            <i class="step__icon fa fa-home" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li class="step__divider"></li>
                </ul>
                <div class="main">
                    @include('installer::partials.messages')
                    @yield('container')
                </div>
            </div>
        </div>
        @yield('scripts')
        @include('installer::partials.alert-script')
    </body>
</html>
