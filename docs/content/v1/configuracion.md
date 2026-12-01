---
title: Configuración
weight: 4
---

Publica el archivo con `php artisan vendor:publish --tag=installer-config`. Estas son sus opciones.

## Acceso al instalador

| Clave | Por defecto | |
|---|---|---|
| `token` | `env('INSTALLER_TOKEN')` | Si tiene valor, `/install` exige `?token=<valor>` una vez por sesión |
| `detectExisting` | `true` | Considera instalada una aplicación con `APP_KEY` y migraciones ejecutadas, aunque falte `storage/installed` |
| `classicEditor` | `true` | Muestra el editor de texto del `.env` |
| `installedAlreadyAction` | `''` | Qué hace `/install` si ya está instalado: `route`, `abort`, `dump`, `404` o `''` (404) |
| `installed.redirectOptions` | | Ruta de `route`, código de `abort` y dato de `dump` |

`dump` solo vuelca el dato con `APP_DEBUG=true`; en otro caso responde 404.

## Requisitos y permisos

| Clave | |
|---|---|
| `core.minPhpVersion` | Versión mínima de PHP. Por defecto `8.3.0` |
| `requirements.php` | Extensiones de PHP |
| `requirements.apache` | Módulos de Apache |
| `permissions` | Carpetas y permiso mínimo (`'storage/logs/' => '775'`). Una carpeta que no existe es un error |

## Base de datos

| Clave | Por defecto | |
|---|---|---|
| `database.drivers` | `mysql`, `mariadb`, `pgsql`, `sqlite`, `sqlsrv` | Drivers del asistente. Solo se muestran los que existen en `config/database.php` |
| `database.seed.install` | `true` | Ejecuta `db:seed` al instalar |
| `database.seed.update` | `false` | Ejecuta `db:seed` al actualizar |

## Paso final

| Clave | Por defecto | |
|---|---|---|
| `final.key` | `true` | Ejecuta `key:generate` al terminar |
| `final.publish` | `false` | Ejecuta `vendor:publish --all` al terminar |

## Asistente del entorno

| Clave | |
|---|---|
| `environment.form.rules` | Reglas de validación de cada campo |
| `environment.custom_variables` | [Variables propias](avanzado/variables-personalizadas.md) en el formulario |

## Actualizador

| Clave | Por defecto | |
|---|---|---|
| `updaterEnabled` | `env('INSTALLER_UPDATER_ENABLED', false)` | Activa `/update` |
| `updaterPermission` | `p_admin.installer-updates.index` | Gate que debe cumplir el usuario |
