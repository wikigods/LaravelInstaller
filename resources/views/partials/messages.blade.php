@if (session('message'))
    @php $message = session('message'); @endphp
    <div class="alert text-center">
        <strong>{{ is_array($message) ? ($message['message'] ?? '') : $message }}</strong>
        @if (is_array($message) && ! empty($message['dbOutputLog']))
            <pre><code>{{ $message['dbOutputLog'] }}</code></pre>
        @endif
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger" id="error_alert">
        <button type="button" class="close" id="close_alert" aria-label="Close">
            <i class="fa fa-close" aria-hidden="true"></i>
        </button>
        <h4>
            <i class="fa fa-fw fa-exclamation-triangle" aria-hidden="true"></i>
            {{ trans('installer::installer_messages.forms.errorTitle') }}
        </h4>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
