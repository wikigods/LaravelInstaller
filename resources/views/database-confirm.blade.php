@extends('installer::layouts.master')

@section('template_title')
    {{ trans('installer::installer_messages.database.templateTitle') }}
@endsection

@section('title')
    <i class="fa fa-database fa-fw" aria-hidden="true"></i>
    {{ trans('installer::installer_messages.database.title') }}
@endsection

@section('container')
    <p class="text-center">
        {{ trans('installer::installer_messages.database.message') }}
    </p>

    <form method="post" action="{{ route('LaravelInstaller::databaseRun') }}">
        @csrf
        <div class="buttons">
            <button class="button" type="submit">
                <i class="fa fa-check fa-fw" aria-hidden="true"></i>
                {{ trans('installer::installer_messages.database.run') }}
            </button>
        </div>
    </form>

    <div class="buttons">
        <a class="button button--light" href="{{ route('LaravelInstaller::environment') }}">
            <i class="fa fa-angle-left fa-fw" aria-hidden="true"></i>
            {{ trans('installer::installer_messages.back') }}
        </a>
    </div>
@endsection
