<?php

return [

    /*
     *
     * Traducciones compartidas.
     *
     */
    'title' => 'Instalador de Laravel',
    'next' => 'Siguiente',
    'back' => 'Anterior',
    'finish' => 'Instalar',
    'forms' => [
        'errorTitle' => 'Se produjeron los siguientes errores:',
    ],

    /*
     *
     * Página de bienvenida.
     *
     */
    'welcome' => [
        'templateTitle' => 'Bienvenido',
        'title' => 'Instalador de Laravel',
        'message' => 'Asistente de instalación y configuración.',
        'next' => 'Comprobar requisitos',
    ],

    /*
     *
     * Página de requisitos.
     *
     */
    'requirements' => [
        'templateTitle' => 'Paso 1 | Requisitos del servidor',
        'title' => 'Requisitos del servidor',
        'next' => 'Comprobar permisos',
    ],

    /*
     *
     * Página de permisos.
     *
     */
    'permissions' => [
        'templateTitle' => 'Paso 2 | Permisos',
        'title' => 'Permisos',
        'next' => 'Configurar entorno',
    ],

    /*
     *
     * Página de entorno.
     *
     */
    'environment' => [
        'menu' => [
            'templateTitle' => 'Paso 3 | Configuración del entorno',
            'title' => 'Configuración del entorno',
            'desc' => 'Elige cómo quieres configurar el archivo <code>.env</code> de la aplicación.',
            'wizard-button' => 'Asistente con formulario',
            'classic-button' => 'Editor de texto clásico',
        ],
        'wizard' => [
            'templateTitle' => 'Paso 3 | Configuración del entorno | Asistente',
            'title' => 'Asistente del <code>.env</code>',
            'tabs' => [
                'environment' => 'Entorno',
                'database' => 'Base de datos',
                'application' => 'Aplicación',
            ],
            'form' => [
                'name_required' => 'El nombre del entorno es obligatorio.',
                'app_name_label' => 'Nombre de la aplicación',
                'app_name_placeholder' => 'Nombre de la aplicación',
                'app_environment_label' => 'Entorno de la aplicación',
                'app_environment_label_local' => 'Local',
                'app_environment_label_developement' => 'Desarrollo',
                'app_environment_label_qa' => 'QA',
                'app_environment_label_production' => 'Producción',
                'app_environment_label_other' => 'Otro',
                'app_environment_placeholder_other' => 'Escribe el entorno...',
                'app_debug_label' => 'Modo depuración',
                'app_debug_label_true' => 'Sí',
                'app_debug_label_false' => 'No',
                'app_log_level_label' => 'Nivel de log',
                'app_log_level_label_debug' => 'debug',
                'app_log_level_label_info' => 'info',
                'app_log_level_label_notice' => 'notice',
                'app_log_level_label_warning' => 'warning',
                'app_log_level_label_error' => 'error',
                'app_log_level_label_critical' => 'critical',
                'app_log_level_label_alert' => 'alert',
                'app_log_level_label_emergency' => 'emergency',
                'app_url_label' => 'URL de la aplicación',
                'app_url_placeholder' => 'URL de la aplicación',
                'db_connection_failed' => 'No se pudo conectar a la base de datos.',
                'db_connection_label' => 'Conexión de base de datos',
                'db_connection_label_mysql' => 'mysql',
                'db_connection_label_sqlite' => 'sqlite',
                'db_connection_label_pgsql' => 'pgsql',
                'db_connection_label_sqlsrv' => 'sqlsrv',
                'db_host_label' => 'Host',
                'db_host_placeholder' => 'Host de la base de datos',
                'db_port_label' => 'Puerto',
                'db_port_placeholder' => 'Puerto de la base de datos',
                'db_name_label' => 'Base de datos',
                'db_name_placeholder' => 'Nombre (o ruta del archivo SQLite)',
                'db_username_label' => 'Usuario',
                'db_username_placeholder' => 'Usuario de la base de datos',
                'db_password_label' => 'Contraseña',
                'db_password_placeholder' => 'Contraseña de la base de datos',

                'app_tabs' => [
                    'more_info' => 'Más información',
                    'broadcasting_title' => 'Broadcasting, caché, sesión y colas',
                    'broadcasting_label' => 'Conexión de broadcast',
                    'broadcasting_placeholder' => 'Conexión de broadcast',
                    'cache_label' => 'Almacén de caché',
                    'cache_placeholder' => 'Almacén de caché',
                    'session_label' => 'Driver de sesión',
                    'session_placeholder' => 'Driver de sesión',
                    'queue_label' => 'Conexión de colas',
                    'queue_placeholder' => 'Conexión de colas',
                    'redis_label' => 'Redis',
                    'redis_host' => 'Host de Redis',
                    'redis_password' => 'Contraseña de Redis',
                    'redis_port' => 'Puerto de Redis',

                    'mail_label' => 'Correo',
                    'mail_driver_label' => 'Mailer',
                    'mail_driver_placeholder' => 'Mailer',
                    'mail_host_label' => 'Host de correo',
                    'mail_host_placeholder' => 'Host de correo',
                    'mail_port_label' => 'Puerto de correo',
                    'mail_port_placeholder' => 'Puerto de correo',
                    'mail_username_label' => 'Usuario de correo',
                    'mail_username_placeholder' => 'Usuario de correo',
                    'mail_password_label' => 'Contraseña de correo',
                    'mail_password_placeholder' => 'Contraseña de correo',
                    'mail_encryption_label' => 'Esquema de correo',
                    'mail_encryption_placeholder' => 'Esquema (null, smtp, smtps)',
                    'mail_scheme_default' => 'Por defecto',
                    'mail_scheme_smtp' => 'SMTP',
                    'mail_scheme_smtps' => 'SMTPS',

                    'pusher_label' => 'Pusher',
                    'pusher_app_id_label' => 'Pusher App Id',
                    'pusher_app_id_palceholder' => 'Pusher App Id',
                    'pusher_app_key_label' => 'Pusher App Key',
                    'pusher_app_key_palceholder' => 'Pusher App Key',
                    'pusher_app_secret_label' => 'Pusher App Secret',
                    'pusher_app_secret_palceholder' => 'Pusher App Secret',
                ],
                'buttons' => [
                    'setup_database' => 'Configurar base de datos',
                    'setup_application' => 'Configurar aplicación',
                    'install' => 'Instalar',
                ],
            ],
        ],
        'classic' => [
            'templateTitle' => 'Paso 3 | Configuración del entorno | Editor clásico',
            'title' => 'Editor clásico del entorno',
            'save' => 'Guardar .env',
            'back' => 'Usar el asistente',
            'install' => 'Guardar e instalar',
        ],
        'success' => 'Los cambios del archivo .env se han guardado.',
        'errors' => 'No se pudo guardar el archivo .env. Créalo manualmente.',
    ],

    'install' => 'Instalar',

    /*
     *
     * Confirmación de la base de datos.
     *
     */
    'database' => [
        'templateTitle' => 'Paso 4 | Base de datos',
        'title' => 'Instalar base de datos',
        'message' => 'Se ejecutarán las migraciones en la base de datos configurada. También los seeders, si están activados en config/installer.php.',
        'run' => 'Ejecutar migraciones y finalizar',
        'updater' => [
            'title' => 'Aplicar actualizaciones',
            'message' => 'Se ejecutarán las migraciones pendientes en la base de datos de la aplicación. Haz una copia de seguridad antes.',
            'run' => 'Ejecutar migraciones pendientes',
        ],
    ],

    /*
     *
     * Mensajes de error.
     *
     */
    'errors' => [
        'database' => 'Falló el paso de base de datos. Revisa storage/logs para ver el detalle.',
        'command' => 'el comando falló, revisa storage/logs para ver el detalle.',
        'locked' => 'Ya hay una instalación o actualización en curso. Inténtalo de nuevo en un momento.',
    ],

    /*
     *
     * Registro de instalación.
     *
     */
    'installed' => [
        'success_log_message' => 'Laravel Installer INSTALÓ la aplicación correctamente el ',
    ],

    /*
     *
     * Página final.
     *
     */
    'final' => [
        'title' => 'Instalación finalizada',
        'templateTitle' => 'Instalación finalizada',
        'finished' => 'La aplicación se instaló correctamente.',
        'migration' => 'Salida de migraciones y seeders:',
        'console' => 'Salida de la consola:',
        'log' => 'Registro de la instalación:',
        'exit' => 'Salir',
    ],

    /*
     *
     * Actualizador.
     *
     */
    'updater' => [
        'title' => 'Actualizador de Laravel',

        'welcome' => [
            'title' => 'Bienvenido al actualizador',
            'message' => 'Bienvenido al asistente de actualización.',
        ],

        'overview' => [
            'title' => 'Resumen',
            'message' => 'Hay 1 actualización.|Hay :number actualizaciones.',
            'install_updates' => 'Instalar actualizaciones',
        ],

        'final' => [
            'title' => 'Finalizado',
            'finished' => 'La base de datos de la aplicación se actualizó correctamente.',
            'exit' => 'Salir',
        ],

        'log' => [
            'success_message' => 'Laravel Installer ACTUALIZÓ la aplicación correctamente el ',
        ],
    ],
];
