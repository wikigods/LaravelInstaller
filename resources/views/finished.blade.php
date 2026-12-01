@extends('installer::layouts.master')

@section('template_title')
    {{ trans('installer::installer_messages.final.templateTitle') }}
@endsection

@section('title')
    <i class="fa fa-flag-checkered fa-fw" aria-hidden="true"></i>
    {{ trans('installer::installer_messages.final.title') }}
@endsection

@section('container')
    <p class="text-center">{{ trans('installer::installer_messages.final.finished') }}</p>

    @if (! empty($databaseOutput))
        <p><strong><small>{!! trans('installer::installer_messages.final.migration') !!}</small></strong></p>
        <pre><code>{{ $databaseOutput }}</code></pre>
    @endif

    @if (! empty($finalMessages))
        <p><strong><small>{{ trans('installer::installer_messages.final.console') }}</small></strong></p>
        <pre><code>{{ $finalMessages }}</code></pre>
    @endif

    @if (! empty($finalStatusMessage))
        <p><strong><small>{{ trans('installer::installer_messages.final.log') }}</small></strong></p>
        <pre><code>{{ $finalStatusMessage }}</code></pre>
    @endif

    <div class="buttons">
        <a href="{{ url('/') }}" class="button">{{ trans('installer::installer_messages.final.exit') }}</a>
    </div>
@endsection
