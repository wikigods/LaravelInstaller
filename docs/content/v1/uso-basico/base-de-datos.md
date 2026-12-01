---
title: Base de datos
weight: 3
---

`GET /install/database` muestra una página de confirmación. Nada se ejecuta hasta enviar su formulario (`POST /install/database`, ruta `LaravelInstaller::databaseRun`).

Al enviarlo:

1. Si la conexión es SQLite y el archivo no existe, se crea.
2. `php artisan migrate --force`.
3. `php artisan db:seed --force`, si `installer.database.seed.install` es `true`.
4. `php artisan key:generate --force`, si `installer.final.key` es `true`.
5. `php artisan vendor:publish --all`, si `installer.final.publish` es `true`.
6. Se crea `storage/installed` y se lanza el evento `LaravelInstallerFinished`.
7. Se muestra la página final.

Todo se ejecuta con un bloqueo: si otra petición ya está instalando, se muestra un aviso.

## Si algo falla

Se vuelve a la confirmación con un mensaje. Con `APP_DEBUG=true` se ve el error y la salida de Artisan; si no, un mensaje genérico, y el detalle queda en `storage/logs`.

La sesión que empezó la instalación puede reintentar aunque algunas migraciones ya se hayan ejecutado.

## Migraciones de módulos

Las rutas de migraciones registradas en el migrador de Laravel también se tienen en cuenta. Mira [laravel-modules](../avanzado/laravel-modules.md).
