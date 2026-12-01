@extends('installer::layouts.master-update')

@section('title', trans('installer::installer_messages.updater.final.title'))

@section('container')
    <p class="paragraph text-center">{{ $updateMessage ?? trans('installer::installer_messages.updater.final.finished') }}</p>

    @if (! empty($databaseOutput))
        <pre><code>{{ $databaseOutput }}</code></pre>
    @endif

    <div class="buttons">
        <a href="{{ url('/') }}" class="button">{{ trans('installer::installer_messages.updater.final.exit') }}</a>
    </div>
@stop
