<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Server Requirements
    |--------------------------------------------------------------------------
    |
    | Minimum PHP version and the PHP extensions / Apache modules checked on the
    | "Requirements" step. Apache modules are only checked when PHP runs as an
    | Apache module (apache_get_modules() is available).
    |
    */

    'core' => [
        'minPhpVersion' => '8.3.0',
    ],

    'requirements' => [
        'php' => [
            'ctype',
            'curl',
            'dom',
            'fileinfo',
            'filter',
            'hash',
            'mbstring',
            'openssl',
            'pcre',
            'pdo',
            'session',
            'tokenizer',
            'xml',
        ],
        'apache' => [
            'mod_rewrite',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Folders Permissions
    |--------------------------------------------------------------------------
    |
    | Folders (relative to the project root) and the minimum octal permission
    | each one needs. A folder that does not exist is reported as an error.
    |
    */

    'permissions' => [
        'storage/framework/' => '775',
        'storage/logs/' => '775',
        'bootstrap/cache/' => '775',
    ],

    /*
    |--------------------------------------------------------------------------
    | Installer Access
    |--------------------------------------------------------------------------
    |
    | token: when set, every /install page requires ?token=<value> once per
    |        session. Strongly recommended on public servers.
    | detectExisting: also treat the application as installed when it has an
    |        APP_KEY and a populated migrations table, even if the
    |        storage/installed file is missing (e.g. after a fresh deploy).
    | classicEditor: show the raw .env editor ("Classic" mode).
    |
    */

    'token' => env('INSTALLER_TOKEN'),

    'detectExisting' => true,

    'classicEditor' => true,

    /*
    |--------------------------------------------------------------------------
    | Database Step
    |--------------------------------------------------------------------------
    |
    | Database drivers accepted by the wizard and whether "db:seed" runs after
    | the migrations on install and on update.
    |
    */

    'database' => [
        'drivers' => ['mysql', 'mariadb', 'pgsql', 'sqlite', 'sqlsrv'],
        'seed' => [
            'install' => true,
            'update' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Final Step
    |--------------------------------------------------------------------------
    |
    | key: run "key:generate" when the installation finishes.
    | publish: run "vendor:publish --all" when the installation finishes.
    |
    */

    'final' => [
        'key' => true,
        'publish' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Environment Wizard
    |--------------------------------------------------------------------------
    |
    | Validation rules of the wizard form and extra variables shown in it.
    | https://laravel.com/docs/validation#available-validation-rules
    |
    */

    'environment' => [

        /*
        | Application-specific variables shown in the wizard. Keys must be
        | unique and use uppercase letters, numbers and underscores. Supported
        | types: text, password, number, boolean.
        */
        'custom_variables' => [
            // 'ALLOW_SUBSCRIBE' => [
            //     'label' => 'Allow subscriptions',
            //     'type' => 'boolean',
            //     'default' => 'false',
            //     'rules' => 'required|in:true,false',
            // ],
        ],

        'form' => [
            'rules' => [
                'app_name' => 'required|string|max:50',
                'environment' => 'required|string|max:50',
                'environment_custom' => 'required_if:environment,other|nullable|string|max:50',
                'app_debug' => 'required|in:true,false',
                'log_level' => 'required|in:debug,info,notice,warning,error,critical,alert,emergency',
                'app_url' => 'required|url',
                'database_connection' => 'required|string|max:50',
                'database_hostname' => 'required_unless:database_connection,sqlite|nullable|string|max:255',
                'database_port' => 'required_unless:database_connection,sqlite|nullable|integer|between:1,65535',
                'database_name' => 'required|string|max:255',
                'database_username' => 'required_unless:database_connection,sqlite|nullable|string|max:255',
                'database_password' => 'nullable|string|max:255',
                'broadcast_connection' => 'required|string|max:50',
                'cache_store' => 'required|string|max:50',
                'session_driver' => 'required|string|max:50',
                'queue_connection' => 'required|string|max:50',
                'redis_hostname' => 'nullable|string|max:255',
                'redis_password' => 'nullable|string|max:255',
                'redis_port' => 'nullable|integer|between:1,65535',
                'mail_mailer' => 'required|string|max:50',
                'mail_host' => 'nullable|string|max:255',
                'mail_port' => 'nullable|integer|between:1,65535',
                'mail_username' => 'nullable|string|max:255',
                'mail_password' => 'nullable|string|max:255',
                'mail_scheme' => 'nullable|in:null,smtp,smtps',
                'pusher_app_id' => 'nullable|string|max:255',
                'pusher_app_key' => 'nullable|string|max:255',
                'pusher_app_secret' => 'nullable|string|max:255',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Already Installed Action
    |--------------------------------------------------------------------------
    |
    | What /install does once the application is installed:
    | 'route' (redirect), 'abort' (HTTP error), 'dump' (only with APP_DEBUG,
    | otherwise 404), '404' or '' (default: 404).
    |
    */

    'installedAlreadyAction' => '',

    'installed' => [
        'redirectOptions' => [
            'route' => [
                'name' => 'welcome',
                'data' => [],
            ],
            'abort' => [
                'type' => 404,
            ],
            'dump' => [
                'data' => 'Dumping a not found message.',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Updater
    |--------------------------------------------------------------------------
    |
    | The /update routes run pending migrations. They require an authenticated
    | user allowed by the Gate ability below and are disabled by default.
    |
    */

    'updaterEnabled' => env('INSTALLER_UPDATER_ENABLED', false),

    'updaterPermission' => 'p_admin.installer-updates.index',

];
