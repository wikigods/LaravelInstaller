{{--
    Wizard field.
    $name, $label, $type (text|url|number|password|select), $default, $options (select), $placeholder, $help (URL)
    Password fields are never filled back.
--}}
@php
    $type = $type ?? 'text';
    $value = $type === 'password' ? '' : old($name, $default ?? '');
@endphp
<div class="form-group {{ $errors->has($name) ? 'has-error' : '' }}">
    <label for="{{ $name }}">
        {{ $label }}
        @isset($help)
            <sup>
                <a href="{{ $help }}" target="_blank" rel="noopener" title="{{ trans('installer::installer_messages.environment.wizard.form.app_tabs.more_info') }}">
                    <i class="fa fa-info-circle fa-fw" aria-hidden="true"></i>
                    <span class="sr-only">{{ trans('installer::installer_messages.environment.wizard.form.app_tabs.more_info') }}</span>
                </a>
            </sup>
        @endisset
    </label>
    @if ($type === 'select')
        <select name="{{ $name }}" id="{{ $name }}" @isset($onchange) onchange="{{ $onchange }}" @endisset>
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ $value }}" placeholder="{{ $placeholder ?? $label }}" @if ($type === 'password') autocomplete="new-password" @endif />
    @endif
    @if ($errors->has($name))
        <span class="error-block">
            <i class="fa fa-fw fa-exclamation-triangle" aria-hidden="true"></i>
            {{ $errors->first($name) }}
        </span>
    @endif
</div>
