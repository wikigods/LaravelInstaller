@extends('installer::layouts.master-update')

@section('title', trans('installer::installer_messages.database.updater.title'))

@section('container')
    <p class="paragraph text-center">
        {{ trans('installer::installer_messages.database.updater.message') }}
    </p>

    <form method="post" action="{{ route('LaravelUpdater::databaseRun') }}">
        @csrf
        <div class="buttons">
            <button class="button" type="submit">
                {{ trans('installer::installer_messages.database.updater.run') }}
            </button>
        </div>
    </form>
@stop
