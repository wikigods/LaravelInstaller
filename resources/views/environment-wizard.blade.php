@extends('installer::layouts.master')

@php
    $t = fn (string $key) => trans('installer::installer_messages.environment.wizard.form.'.$key);
    $docs = 'https://laravel.com/docs/';
@endphp

@section('template_title')
    {{ trans('installer::installer_messages.environment.wizard.templateTitle') }}
@endsection

@section('title')
    <i class="fa fa-magic fa-fw" aria-hidden="true"></i>
    {!! trans('installer::installer_messages.environment.wizard.title') !!}
@endsection

@section('container')
    <div class="tabs tabs-full">

        <input id="tab1" type="radio" name="tabs" class="tab-input" checked />
        <label for="tab1" class="tab-label">
            <i class="fa fa-cog fa-2x fa-fw" aria-hidden="true"></i>
            <br />
            {{ trans('installer::installer_messages.environment.wizard.tabs.environment') }}
        </label>

        <input id="tab2" type="radio" name="tabs" class="tab-input" />
        <label for="tab2" class="tab-label">
            <i class="fa fa-database fa-2x fa-fw" aria-hidden="true"></i>
            <br />
            {{ trans('installer::installer_messages.environment.wizard.tabs.database') }}
        </label>

        <input id="tab3" type="radio" name="tabs" class="tab-input" />
        <label for="tab3" class="tab-label">
            <i class="fa fa-cogs fa-2x fa-fw" aria-hidden="true"></i>
            <br />
            {{ trans('installer::installer_messages.environment.wizard.tabs.application') }}
        </label>

        <form method="post" action="{{ route('LaravelInstaller::environmentSaveWizard') }}" class="tabs-wrap">
            @csrf

            {{-- Tab 1: environment --}}
            <div class="tab" id="tab1content">
                @include('installer::partials.field', ['name' => 'app_name', 'label' => $t('app_name_label'), 'placeholder' => $t('app_name_placeholder'), 'default' => config('app.name')])

                @php $environment = old('environment', 'local'); @endphp
                <div class="form-group {{ $errors->has('environment') || $errors->has('environment_custom') ? 'has-error' : '' }}">
                    <label for="environment">{{ $t('app_environment_label') }}</label>
                    <select name="environment" id="environment" onchange="checkEnvironment(this.value);">
                        @foreach (['local' => 'local', 'development' => 'developement', 'qa' => 'qa', 'production' => 'production', 'other' => 'other'] as $value => $label)
                            <option value="{{ $value }}" @selected($environment === $value)>{{ $t('app_environment_label_'.$label) }}</option>
                        @endforeach
                    </select>
                    <div id="environment_text_input" style="{{ $environment === 'other' ? '' : 'display: none;' }}">
                        <input type="text" name="environment_custom" id="environment_custom" value="{{ old('environment_custom') }}" placeholder="{{ $t('app_environment_placeholder_other') }}"/>
                    </div>
                    @foreach (['environment', 'environment_custom'] as $field)
                        @if ($errors->has($field))
                            <span class="error-block">
                                <i class="fa fa-fw fa-exclamation-triangle" aria-hidden="true"></i>
                                {{ $errors->first($field) }}
                            </span>
                        @endif
                    @endforeach
                </div>

                @php $debug = old('app_debug', 'false'); @endphp
                <div class="form-group {{ $errors->has('app_debug') ? 'has-error' : '' }}">
                    <label>{{ $t('app_debug_label') }}</label>
                    <label for="app_debug_true">
                        <input type="radio" name="app_debug" id="app_debug_true" value="true" @checked($debug === 'true') />
                        {{ $t('app_debug_label_true') }}
                    </label>
                    <label for="app_debug_false">
                        <input type="radio" name="app_debug" id="app_debug_false" value="false" @checked($debug !== 'true') />
                        {{ $t('app_debug_label_false') }}
                    </label>
                    @if ($errors->has('app_debug'))
                        <span class="error-block">
                            <i class="fa fa-fw fa-exclamation-triangle" aria-hidden="true"></i>
                            {{ $errors->first('app_debug') }}
                        </span>
                    @endif
                </div>

                @include('installer::partials.field', [
                    'name' => 'log_level', 'type' => 'select', 'label' => $t('app_log_level_label'), 'default' => 'debug',
                    'options' => collect(['debug', 'info', 'notice', 'warning', 'error', 'critical', 'alert', 'emergency'])
                        ->mapWithKeys(fn ($level) => [$level => $t('app_log_level_label_'.$level)])->all(),
                ])

                @include('installer::partials.field', ['name' => 'app_url', 'type' => 'url', 'label' => $t('app_url_label'), 'placeholder' => $t('app_url_placeholder'), 'default' => request()->getSchemeAndHttpHost()])

                <div class="buttons">
                    <button class="button" type="button" onclick="showTab(2)">
                        {{ $t('buttons.setup_database') }}
                        <i class="fa fa-angle-right fa-fw" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            {{-- Tab 2: database --}}
            <div class="tab" id="tab2content">
                @include('installer::partials.field', [
                    'name' => 'database_connection', 'type' => 'select', 'label' => $t('db_connection_label'),
                    'default' => in_array('mysql', $databaseDrivers, true) ? 'mysql' : ($databaseDrivers[0] ?? ''),
                    'options' => array_combine($databaseDrivers, $databaseDrivers),
                ])
                @include('installer::partials.field', ['name' => 'database_hostname', 'label' => $t('db_host_label'), 'placeholder' => $t('db_host_placeholder'), 'default' => '127.0.0.1'])
                @include('installer::partials.field', ['name' => 'database_port', 'type' => 'number', 'label' => $t('db_port_label'), 'placeholder' => $t('db_port_placeholder'), 'default' => '3306'])
                @include('installer::partials.field', ['name' => 'database_name', 'label' => $t('db_name_label'), 'placeholder' => $t('db_name_placeholder')])
                @include('installer::partials.field', ['name' => 'database_username', 'label' => $t('db_username_label'), 'placeholder' => $t('db_username_placeholder')])
                @include('installer::partials.field', ['name' => 'database_password', 'type' => 'password', 'label' => $t('db_password_label'), 'placeholder' => $t('db_password_placeholder')])

                <div class="buttons">
                    <button class="button" type="button" onclick="showTab(3)">
                        {{ $t('buttons.setup_application') }}
                        <i class="fa fa-angle-right fa-fw" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            {{-- Tab 3: application --}}
            <div class="tab" id="tab3content">
                <div class="block">
                    <input type="radio" name="appSettingsTabs" id="appSettingsTab1" value="null" checked />
                    <label for="appSettingsTab1"><span>{!! $t('app_tabs.broadcasting_title') !!}</span></label>
                    <div class="info">
                        @include('installer::partials.field', ['name' => 'broadcast_connection', 'label' => $t('app_tabs.broadcasting_label'), 'placeholder' => $t('app_tabs.broadcasting_placeholder'), 'default' => 'log', 'help' => $docs.'broadcasting'])
                        @include('installer::partials.field', ['name' => 'cache_store', 'label' => $t('app_tabs.cache_label'), 'placeholder' => $t('app_tabs.cache_placeholder'), 'default' => 'file', 'help' => $docs.'cache'])
                        @include('installer::partials.field', ['name' => 'session_driver', 'label' => $t('app_tabs.session_label'), 'placeholder' => $t('app_tabs.session_placeholder'), 'default' => 'file', 'help' => $docs.'session'])
                        @include('installer::partials.field', ['name' => 'queue_connection', 'label' => $t('app_tabs.queue_label'), 'placeholder' => $t('app_tabs.queue_placeholder'), 'default' => 'sync', 'help' => $docs.'queues'])
                    </div>
                </div>

                <div class="block">
                    <input type="radio" name="appSettingsTabs" id="appSettingsTab2" value="null"/>
                    <label for="appSettingsTab2"><span>{{ $t('app_tabs.redis_label') }}</span></label>
                    <div class="info">
                        @include('installer::partials.field', ['name' => 'redis_hostname', 'label' => $t('app_tabs.redis_host'), 'default' => '127.0.0.1', 'help' => $docs.'redis'])
                        @include('installer::partials.field', ['name' => 'redis_password', 'type' => 'password', 'label' => $t('app_tabs.redis_password')])
                        @include('installer::partials.field', ['name' => 'redis_port', 'type' => 'number', 'label' => $t('app_tabs.redis_port'), 'default' => '6379'])
                    </div>
                </div>

                <div class="block">
                    <input type="radio" name="appSettingsTabs" id="appSettingsTab3" value="null"/>
                    <label for="appSettingsTab3"><span>{{ $t('app_tabs.mail_label') }}</span></label>
                    <div class="info">
                        @include('installer::partials.field', ['name' => 'mail_mailer', 'label' => $t('app_tabs.mail_driver_label'), 'placeholder' => $t('app_tabs.mail_driver_placeholder'), 'default' => 'log', 'help' => $docs.'mail'])
                        @include('installer::partials.field', ['name' => 'mail_host', 'label' => $t('app_tabs.mail_host_label'), 'placeholder' => $t('app_tabs.mail_host_placeholder'), 'default' => '127.0.0.1'])
                        @include('installer::partials.field', ['name' => 'mail_port', 'type' => 'number', 'label' => $t('app_tabs.mail_port_label'), 'placeholder' => $t('app_tabs.mail_port_placeholder'), 'default' => '2525'])
                        @include('installer::partials.field', ['name' => 'mail_username', 'label' => $t('app_tabs.mail_username_label'), 'placeholder' => $t('app_tabs.mail_username_placeholder')])
                        @include('installer::partials.field', ['name' => 'mail_password', 'type' => 'password', 'label' => $t('app_tabs.mail_password_label'), 'placeholder' => $t('app_tabs.mail_password_placeholder')])
                        @include('installer::partials.field', [
                            'name' => 'mail_scheme', 'type' => 'select', 'label' => $t('app_tabs.mail_encryption_label'), 'default' => 'null',
                            'options' => ['null' => $t('app_tabs.mail_scheme_default'), 'smtp' => $t('app_tabs.mail_scheme_smtp'), 'smtps' => $t('app_tabs.mail_scheme_smtps')],
                        ])
                    </div>
                </div>

                <div class="block margin-bottom-2">
                    <input type="radio" name="appSettingsTabs" id="appSettingsTab4" value="null"/>
                    <label for="appSettingsTab4"><span>{{ $t('app_tabs.pusher_label') }}</span></label>
                    <div class="info">
                        @include('installer::partials.field', ['name' => 'pusher_app_id', 'label' => $t('app_tabs.pusher_app_id_label'), 'placeholder' => $t('app_tabs.pusher_app_id_palceholder'), 'help' => 'https://pusher.com/docs/channels/server_api/overview/'])
                        @include('installer::partials.field', ['name' => 'pusher_app_key', 'label' => $t('app_tabs.pusher_app_key_label'), 'placeholder' => $t('app_tabs.pusher_app_key_palceholder')])
                        @include('installer::partials.field', ['name' => 'pusher_app_secret', 'type' => 'password', 'label' => $t('app_tabs.pusher_app_secret_label'), 'placeholder' => $t('app_tabs.pusher_app_secret_palceholder')])
                    </div>
                </div>

                @foreach ($customEnvironmentVariables as $key => $definition)
                    @php
                        $fieldType = $definition['type'] ?? 'text';
                        $fieldValue = $fieldType === 'password'
                            ? ''
                            : old('custom_env.'.$key, $customEnvironmentValues[$key] ?? ($definition['default'] ?? ''));
                    @endphp
                    <div class="form-group {{ $errors->has('custom_env.'.$key) ? 'has-error' : '' }}">
                        <label for="custom_env_{{ $key }}">{{ $definition['label'] ?? $key }}</label>
                        @if ($fieldType === 'boolean')
                            <select name="custom_env[{{ $key }}]" id="custom_env_{{ $key }}">
                                <option value="true" @selected((string) $fieldValue === 'true')>true</option>
                                <option value="false" @selected((string) $fieldValue !== 'true')>false</option>
                            </select>
                        @else
                            <input type="{{ $fieldType }}" name="custom_env[{{ $key }}]" id="custom_env_{{ $key }}" value="{{ $fieldValue }}" @if ($fieldType === 'password') autocomplete="new-password" @endif />
                        @endif
                        @if ($errors->has('custom_env.'.$key))
                            <span class="error-block">
                                <i class="fa fa-fw fa-exclamation-triangle" aria-hidden="true"></i>
                                {{ $errors->first('custom_env.'.$key) }}
                            </span>
                        @endif
                    </div>
                @endforeach

                <div class="buttons">
                    <button class="button" type="submit">
                        {{ $t('buttons.install') }}
                        <i class="fa fa-angle-right fa-fw" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        function checkEnvironment(value) {
            document.getElementById('environment_text_input').style.display = value === 'other' ? 'block' : 'none';
        }

        function showTab(number) {
            document.getElementById('tab' + number).checked = true;
        }

        // After a validation error, open the first tab that has an error.
        (function () {
            for (var number = 1; number <= 3; number++) {
                var tab = document.getElementById('tab' + number + 'content');

                if (tab && tab.querySelector('.has-error')) {
                    showTab(number);

                    var block = tab.querySelector('.has-error').closest('.block');
                    if (block) {
                        block.querySelector('input[name="appSettingsTabs"]').checked = true;
                    }

                    break;
                }
            }
        })();
    </script>
@endsection
